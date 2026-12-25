<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderService
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    // $shippingAddress null = ambil di toko, tanpa ongkir
    public function createOrder(?string $shippingAddress, ?string $notes = null): Order
    {
        $cartData = $this->cartService->getCartData();
        $cartItems = $cartData['items'];

        if ($cartItems->isEmpty()) {
            throw new \Exception("Keranjang belanja Anda kosong.");
        }

        return DB::transaction(function () use ($cartItems, $cartData, $shippingAddress, $notes) {
            // 1. Verify stock for all items
            foreach ($cartItems as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (!$product->is_available || $product->stock < $item->quantity) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi untuk checkout.");
                }
            }

            // 2. Decrement stock
            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);
                $product->decrement('stock', $item->quantity);
            }

            // 3. Generate Order Code
            $orderCode = 'TR-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            // 4. Create Order
            $shippingFee = $shippingAddress === null ? 0 : (float) SettingService::get('shipping_fee');
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => $orderCode,
                'total_amount' => $cartData['totalAmount'] + $shippingFee,
                'shipping_fee' => $shippingFee,
                'shipping_address' => $shippingAddress ?? 'Ambil di toko: ' . SettingService::get('store_address'),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'bank_transfer',
                'notes' => $notes
            ]);

            // 5. Create Order Items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'notes' => $item->notes
                ]);
            }

            // 6. Clear Cart
            $this->cartService->clearCart();

            return $order;
        });
    }

    public function uploadPaymentProof(int $orderId, UploadedFile $file): Order
    {
        return DB::transaction(function () use ($orderId, $file) {
            $order = Order::lockForUpdate()->findOrFail($orderId);

            if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
                throw new \Exception("Anda tidak memiliki akses ke pesanan ini.");
            }
            if ($order->status === 'cancelled' || $order->payment_status === 'paid') {
                throw new \Exception("Pesanan ini sudah lunas atau dibatalkan, bukti pembayaran tidak bisa diunggah lagi.");
            }

            $oldProof = $order->payment_proof;
            $order->update([
                'payment_proof' => $file->store('payment_proofs', 'public'),
                'payment_status' => 'waiting_verification'
            ]);
            if ($oldProof) {
                Storage::disk('public')->delete($oldProof);
            }

            return $order;
        });
    }

    public function verifyPayment(int $orderId, string $action, ?string $rejectReason = null): Order
    {
        return DB::transaction(function () use ($orderId, $action, $rejectReason) {
            $order = Order::lockForUpdate()->findOrFail($orderId);

            if ($order->payment_status !== 'waiting_verification') {
                throw new \Exception("Pembayaran pesanan ini tidak sedang menunggu verifikasi.");
            }

            if ($action === 'approve') {
                if ($order->status === 'cancelled') {
                    throw new \Exception("Pesanan ini sudah dibatalkan dan stoknya dikembalikan. Aktifkan lagi pesanannya sebelum menyetujui pembayaran.");
                }
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing'
                ]);
            } elseif ($action === 'reject') {
                $order->update([
                    'payment_status' => 'unpaid',
                    'notes' => $order->notes . "\n[System: Pembayaran ditolak karena " . ($rejectReason ?: 'bukti tidak valid') . "]"
                ]);
            } else {
                throw new \Exception("Aksi tidak dikenal.");
            }

            return $order;
        });
    }

    public function cancelByCustomer(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId) {
            if (!Order::lockForUpdate()->findOrFail($orderId)->is_cancellable) {
                throw new \Exception("Pesanan ini tidak bisa dibatalkan sendiri. Hubungi toko untuk bantuan.");
            }

            return $this->updateOrderStatus($orderId, 'cancelled');
        });
    }

    public function updateOrderStatus(int $orderId, string $status): Order
    {
        return DB::transaction(function () use ($orderId, $status) {
            $order = Order::lockForUpdate()->findOrFail($orderId);
            $oldStatus = $order->status;

            if ($oldStatus === $status) {
                return $order;
            }

            // If transition is to cancelled, return stock to products
            if ($status === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            // If transition is from cancelled to something else, subtract stock again
            if ($oldStatus === 'cancelled' && $status !== 'cancelled') {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        if ($product->stock < $item->quantity) {
                            throw new \Exception("Stok untuk produk '{$product->name}' tidak cukup untuk memulihkan pesanan ini.");
                        }
                        $product->decrement('stock', $item->quantity);
                    }
                }
            }

            $order->update(['status' => $status]);
            return $order;
        });
    }
}
