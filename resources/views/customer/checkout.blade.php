@extends('layouts.app')
@section('title', 'Checkout')

@section('hide_navbar', true)

@section('content')
<div class="container py-4">
    <!-- Header with Back Button -->
    <div class="mb-4 pt-2">
        <a href="{{ route('cart.index') }}" class="text-muted small text-decoration-none d-inline-block mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Keranjang
        </a>
        <h2 class="font-serif fw-bold text-primary mb-1">Checkout</h2>
        <p class="text-muted small mb-0">Selesaikan pesanan Anda dengan mengisi detail di bawah ini.</p>
    </div>

    <div class="row g-4">
        <!-- Left Column: Opsi Penerimaan & Forms -->
        <div class="col-lg-7">
            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                @csrf
                @if($errors->any())
                    <div class="alert alert-danger small py-2 px-3 mb-3 rounded-3" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <input type="hidden" name="delivery_type" id="delivery_type" value="delivery">

                <!-- Opsi Penerimaan Card -->
                <div class="card card-figma border-0 p-4 mb-4 shadow-sm">
                    <h5 class="font-serif fw-bold text-primary mb-3">Opsi Penerimaan</h5>

                    <!-- Delivery Tabs (Interactive Pickup / Delivery Toggle) -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div id="option-delivery" class="card p-3 border-caramel bg-bakery-cream cursor-pointer text-center" onclick="selectDeliveryOption('delivery')">
                                <i class="fa-solid fa-truck text-caramel mb-1 fs-5"></i>
                                <span class="fw-bold text-primary small d-block">Kirim ke Alamat</span>
                                <span class="text-muted" style="font-size: 0.7rem;">Diantar oleh kurir kami</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div id="option-pickup" class="card p-3 border-light bg-light cursor-pointer text-center opacity-75" onclick="selectDeliveryOption('pickup')">
                                <i class="fa-solid fa-store text-muted mb-1 fs-5"></i>
                                <span class="fw-semibold text-muted small d-block">Ambil di Toko</span>
                                <span class="text-muted" style="font-size: 0.7rem;">Ambil sendiri di toko kami</span>
                            </div>
                        </div>
                    </div>

                    <fieldset id="address-section">
                        <h6 class="font-serif fw-bold text-primary mb-3">Alamat Pengiriman</h6>

                        <!-- First & Last Name -->
                        @php
                            $nameParts = explode(' ', $user->name, 2);
                            $firstName = $nameParts[0] ?? '';
                            $lastName = $nameParts[1] ?? '';
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold text-primary small">Nama Depan</label>
                                <input type="text" id="first_name" name="first_name" class="form-control form-control-figma" value="{{ old('first_name', $firstName) }}" maxlength="100" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold text-primary small">Nama Belakang</label>
                                <input type="text" id="last_name" name="last_name" class="form-control form-control-figma" value="{{ old('last_name', $lastName) }}" maxlength="100">
                            </div>
                        </div>

                        <!-- Full Address -->
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label fw-semibold text-primary small">Alamat Lengkap</label>
                            <textarea id="shipping_address" name="shipping_address" class="form-control form-control-figma" rows="3" placeholder="Jl. Sudirman No. 123, RT 01/RW 02..." style="height: 90px;" required>{{ old('shipping_address', $user->address) }}</textarea>
                        </div>

                        <!-- City & Zip -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="city" class="form-label fw-semibold text-primary small">Kota / Kabupaten</label>
                                <input type="text" id="city" name="city" class="form-control form-control-figma" value="{{ old('city') }}" maxlength="100" required>
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label fw-semibold text-primary small">Kode Pos</label>
                                <input type="text" id="postal_code" name="postal_code" class="form-control form-control-figma" value="{{ old('postal_code') }}" inputmode="numeric" maxlength="5" required>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-2">
                            <label for="phone" class="form-label fw-semibold text-primary small">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" class="form-control form-control-figma" value="{{ old('phone', $user->phone) }}" inputmode="tel" placeholder="08xxxxxxxxxx" required>
                        </div>
                    </fieldset>
                </div>

                <!-- Catatan Card -->
                <div class="card card-figma border-0 p-4 shadow-sm mb-4">
                    <h5 class="font-serif fw-bold text-primary mb-3">Catatan (Opsional)</h5>
                    <textarea name="notes" class="form-control form-control-figma" rows="2" placeholder="Contoh: Tolong potong rotinya, atau ucapkan selamat ulang tahun..." style="height: 80px;">{{ old('notes') }}</textarea>
                </div>
            </form>
        </div>

        <!-- Right Column: Ringkasan Pesanan Card -->
        <div class="col-lg-5">
            <div class="card card-figma border-0 p-4 shadow-sm">
                <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2">Ringkasan Pesanan</h5>

                <!-- Mini item list -->
                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach($items as $item)
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded overflow-hidden flex-shrink-0" style="width: 50px; height: 50px;">
                                     <x-product-image :product="$item->product" class="w-100 h-100" style="object-fit: cover;" />
                                </div>
                                <div>
                                    <h6 class="fw-bold text-primary mb-0 small">{{ $item->product->name ?? 'Produk' }}</h6>
                                    <span class="text-muted" style="font-size: 0.72rem;">{{ $item->quantity }} x Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <span class="fw-bold text-primary small">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                @php
                    $grandTotal = $totalAmount + $shippingFee;
                @endphp

                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>

                <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-muted">Biaya Pengiriman</span>
                    <span id="shipping-fee-text" class="fw-bold text-primary">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                </div>

                <hr class="border-light my-3">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-primary">Total</span>
                    <span id="grand-total-text" class="fw-bold text-caramel fs-3">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-caramel w-100 py-3 mb-3">
                    Lanjut ke Pembayaran <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function selectDeliveryOption(type) {
    const deliveryCard = document.getElementById('option-delivery');
    const pickupCard = document.getElementById('option-pickup');
    const deliveryTypeInput = document.getElementById('delivery_type');
    const shippingFeeText = document.getElementById('shipping-fee-text');
    const grandTotalText = document.getElementById('grand-total-text');
    const addressSection = document.getElementById('address-section');

    const subtotal = @json((float) $totalAmount);

    if (type === 'pickup') {
        pickupCard.className = 'card p-3 border-caramel bg-bakery-cream cursor-pointer text-center';
        pickupCard.querySelector('i').className = 'fa-solid fa-store text-caramel mb-1 fs-5';
        pickupCard.querySelector('span.small').className = 'fw-bold text-primary small d-block';

        deliveryCard.className = 'card p-3 border-light bg-light cursor-pointer text-center opacity-75';
        deliveryCard.querySelector('i').className = 'fa-solid fa-truck text-muted mb-1 fs-5';
        deliveryCard.querySelector('span.small').className = 'fw-semibold text-muted small d-block';

        deliveryTypeInput.value = 'pickup';
        shippingFeeText.innerText = 'Gratis (Ambil di Toko)';
        grandTotalText.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');

        addressSection.style.display = 'none';
        addressSection.disabled = true;
    } else {
        deliveryCard.className = 'card p-3 border-caramel bg-bakery-cream cursor-pointer text-center';
        deliveryCard.querySelector('i').className = 'fa-solid fa-truck text-caramel mb-1 fs-5';
        deliveryCard.querySelector('span.small').className = 'fw-bold text-primary small d-block';

        pickupCard.className = 'card p-3 border-light bg-light cursor-pointer text-center opacity-75';
        pickupCard.querySelector('i').className = 'fa-solid fa-store text-muted mb-1 fs-5';
        pickupCard.querySelector('span.small').className = 'fw-semibold text-muted small d-block';

        deliveryTypeInput.value = 'delivery';
        const shippingFee = @json($shippingFee);
        shippingFeeText.innerText = 'Rp ' + shippingFee.toLocaleString('id-ID');
        grandTotalText.innerText = 'Rp ' + (subtotal + shippingFee).toLocaleString('id-ID');

        addressSection.style.display = 'block';
        addressSection.disabled = false;
    }
}

@if(old('delivery_type') === 'pickup')
    selectDeliveryOption('pickup');
@endif
</script>
@endsection
