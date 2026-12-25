@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-roti">
    <img src="{{ asset('images/hero-sudut.svg') }}" class="hero-sudut hero-sudut-kiri" alt="">
    <img src="{{ asset('images/hero-sudut.svg') }}" class="hero-sudut hero-sudut-kanan" alt="">
    <div class="container position-relative">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <h1 class="font-serif fw-bold display-4 text-primary mb-3 animate-fade-in-up animate-delay-1">
                    Kehangatan di Setiap Gigitan.
                </h1>
                <p class="mb-4 animate-fade-in-up animate-delay-2" style="max-width: 440px; line-height: 1.8;">
                    Pilih roti, pastry, dan kue di katalog, lalu ambil di toko atau minta kami antar.
                </p>
                <a href="{{ route('shop') }}" class="btn btn-caramel rounded-pill px-4 py-3 animate-fade-in-up animate-delay-3">
                    <i class="fa-solid fa-cart-shopping me-2"></i> Pesan Sekarang
                </a>
            </div>
            <div class="col-lg-6 text-center animate-fade-in-up animate-delay-2">
                <img src="{{ asset('images/hero-roti.svg') }}" class="img-fluid" alt="Ilustrasi croissant, roti tawar, baguette, dan cinnamon roll">
            </div>
        </div>
    </div>
</section>

<!-- Section: Jelajahi Rasa -->
<div class="container pt-5 pb-4 mb-5">
    <div class="text-center mb-4 animate-fade-in-up animate-delay-1">
        <h3 class="font-serif fw-bold text-primary mb-1">Jelajahi Rasa</h3>
        <p class="text-muted small mb-0">Pilih kategori untuk mulai memesan.</p>
    </div>

    <!-- Category Cards Row (3 Cards with Hover Zoom, Shimmer Beam & Dynamic Content) -->
    <div class="row g-4 justify-content-center">
        <!-- Card 1: Roti Manis -->
        <div class="col-md-4 animate-fade-in-up animate-delay-2">
            <a href="{{ route('shop', ['category' => 'roti-manis']) }}" class="text-decoration-none d-block">
                <div class="category-card-overlay">
                    <img src="{{ asset('images/kategori/roti-manis.jpg') }}" alt="Roti Manis">
                    <div class="overlay-content">
                        <h4 class="category-title">Roti Manis</h4>
                        <span class="category-link-text">Lihat Pilihan <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 2: Roti Tawar -->
        <div class="col-md-4 animate-fade-in-up animate-delay-3">
            <a href="{{ route('shop', ['category' => 'roti-tawar']) }}" class="text-decoration-none d-block">
                <div class="category-card-overlay">
                    <img src="{{ asset('images/kategori/roti-tawar.jpg') }}" alt="Roti Tawar">
                    <div class="overlay-content">
                        <h4 class="category-title">Roti Tawar</h4>
                        <span class="category-link-text">Lihat Pilihan <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 3: Kue Premium -->
        <div class="col-md-4 animate-fade-in-up animate-delay-4">
            <a href="{{ route('shop', ['category' => 'premium-cakes']) }}" class="text-decoration-none d-block">
                <div class="category-card-overlay">
                    <img src="{{ asset('images/kategori/kue-premium.jpg') }}" alt="Kue Premium">
                    <div class="overlay-content">
                        <h4 class="category-title">Kue Premium</h4>
                        <span class="category-link-text">Lihat Pilihan <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

@php $store = \App\Services\SettingService::all(); @endphp
<!-- Section: Tentang Kami -->
<section class="container py-4" id="tentang-kami" style="scroll-margin-top: 100px;">
    <div class="row gy-4 gx-lg-5">
        <div class="col-lg-6">
            <h2 class="font-serif fw-bold text-primary mb-3">Tentang {{ $store['store_name'] }}</h2>
            <p class="text-muted mb-0" style="line-height: 1.8;">{{ $store['store_description'] }}</p>
            @if($store['opening_hours'])
                <h3 class="font-serif fw-bold text-primary fs-5 mt-4 mb-2">Jam Buka</h3>
                <dl class="row g-1 text-muted small mb-0" style="max-width: 280px;">
                    @foreach(\App\Services\SettingService::DAYS as $day)
                        <dt class="col-4 fw-semibold">{{ $day }}</dt>
                        <dd class="col-8 mb-0">
                            @if(!empty($store['opening_hours'][$day]['open']))
                                {{ $store['opening_hours'][$day]['open'] }} - {{ $store['opening_hours'][$day]['close'] }}
                            @else
                                Tutup
                            @endif
                        </dd>
                    @endforeach
                </dl>
            @endif
        </div>
        <div class="col-lg-6">
            <h3 class="font-serif fw-bold text-primary fs-5 mb-2">Alamat Toko</h3>
            <p class="text-muted small mb-4" style="line-height: 1.8;">{{ $store['store_address'] }}</p>
            @if($store['shipping_notes'])
                <h3 class="font-serif fw-bold text-primary fs-5 mb-2">Pengiriman</h3>
                <p class="text-muted small mb-0" style="line-height: 1.8;">{{ $store['shipping_notes'] }}</p>
            @endif
        </div>
    </div>
</section>
@endsection
