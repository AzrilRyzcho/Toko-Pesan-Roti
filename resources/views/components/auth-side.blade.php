@props(['text' => 'Pesan roti, pastry, dan kue, lalu ambil di toko atau minta kami antar.'])
<div class="auth-side d-none d-lg-flex">
    <img src="{{ asset('images/hero-sudut.svg') }}" class="hero-sudut hero-sudut-kiri" alt="">
    <img src="{{ asset('images/hero-sudut.svg') }}" class="hero-sudut hero-sudut-kanan" alt="">
    <img src="{{ asset('images/hero-roti.svg') }}" class="auth-side-art" alt="">
    <h1 class="font-serif fw-bold text-primary mb-2">{{ \App\Services\SettingService::get('store_name') }}</h1>
    <p class="mb-0" style="max-width: 360px; line-height: 1.7;">{{ $text }}</p>
</div>
