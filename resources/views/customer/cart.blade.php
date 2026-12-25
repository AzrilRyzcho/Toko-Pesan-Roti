@extends('layouts.app')
@section('title', 'Keranjang')

@section('hide_navbar', true)

@section('content')
<div class="container py-4">
    <!-- Top Header Row -->
    <div class="position-relative d-flex align-items-center justify-content-center mb-4 pt-2">
        <a href="{{ route('shop') }}" class="position-absolute start-0 text-muted small text-decoration-none py-2 pe-3" aria-label="Kembali Belanja">
            <i class="fa-solid fa-arrow-left me-1"></i> <span class="d-none d-md-inline">Kembali Belanja</span>
        </a>
        <h2 class="font-serif fw-bold text-primary mb-0 text-center">{{ \App\Services\SettingService::get('store_name') }}</h2>
    </div>

    <!-- Main Heading -->
    <div class="mb-4">
        <h3 class="font-serif fw-bold text-primary mb-1">Keranjang Belanja</h3>
        <p class="text-muted small mb-0">Anda memiliki {{ $totalItems }} produk dalam keranjang.</p>
    </div>

    @if($items->isEmpty())
        <div class="card card-figma p-5 text-center my-4">
            <i class="fa-solid fa-cart-shopping text-caramel fs-1 mb-3"></i>
            <h4 class="font-serif fw-bold text-primary">Keranjang Belanja Kosong</h4>
            <p class="text-muted small mb-4">Anda belum memasukkan roti favorit Anda ke dalam keranjang.</p>
            <a href="{{ route('shop') }}" class="btn btn-caramel px-4 py-3 align-self-center">Belanja Sekarang</a>
        </div>
    @else
        <div class="row g-4">
            <!-- Left Column: Individual Cart Item Cards -->
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3">
                    @foreach($items as $item)
                        <div class="card card-figma border-0 p-3 shadow-sm position-relative">
                            <div class="d-flex gap-3 align-items-center">
                                <!-- Image -->
                                <div class="rounded overflow-hidden flex-shrink-0" style="width: 100px; height: 100px;">
                                     <x-product-image :product="$item->product" class="w-100 h-100" style="object-fit: cover;" />
                                </div>

                                <!-- Middle Details -->
                                <div class="flex-grow-1">
                                    <span class="badge text-dark mb-1" style="background-color: var(--tk-soft); color: var(--tk-ink-2); font-size: 0.65rem;">
                                        {{ $item->product->category->name ?? 'Kategori' }}
                                    </span>
                                    <h6 class="fw-bold text-primary mb-1">{{ $item->product->name }}</h6>
                                    <p class="text-muted small mb-2 text-truncate-2" style="font-size: 0.78rem;">
                                        {{ $item->notes ?: $item->product->description }}
                                    </p>

                                    <!-- Quantity selector -->
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm" style="width: 110px;">
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="this.parentNode.querySelector('input').stepDown(); this.form.submit();">-</button>
                                            <input type="number" name="quantity" class="form-control text-center bg-white border-secondary-subtle fw-semibold" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" readonly>
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="this.parentNode.querySelector('input').stepUp(); this.form.submit();">+</button>
                                        </div>
                                    </form>
                                    <!-- HP: harga di bawah jumlah, kolom kanan terlalu sempit -->
                                    <div class="d-sm-none fw-bold text-primary fs-5 text-nowrap mt-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                </div>

                                <!-- Right: Price & Delete Button -->
                                <div class="text-end d-flex flex-column justify-content-between align-items-end h-100">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-muted p-0 border-0 mb-3"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                    <span class="d-none d-sm-inline fw-bold text-primary fs-5 text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Column: Ringkasan Pesanan Card -->
            <div class="col-lg-4">
                <div class="card card-figma border-0 p-4 shadow-sm">
                    <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2">Ringkasan Pesanan</h5>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal ({{ $totalItems }} item)</span>
                        <span class="fw-bold text-primary text-nowrap">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span class="text-muted fst-italic text-nowrap">Dihitung di Checkout</span>
                    </div>

                    <hr class="border-light my-3">

                    <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                        <span class="fw-bold text-primary">Total sebelum ongkir</span>
                        <span class="fw-bold text-caramel fs-4 text-nowrap">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-caramel w-100 py-3 mb-3">
                        Lanjut ke Checkout <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>

                    <div class="text-center text-muted small my-2" style="font-size: 0.75rem;">ATAU</div>

                    <a href="{{ route('shop') }}" class="btn btn-caramel-outline w-100 py-2 text-center text-decoration-none small mb-4">
                        Tambah Produk Lain
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
