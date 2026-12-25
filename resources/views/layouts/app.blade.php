@php $store = \App\Services\SettingService::all(); @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}?v=roti">
    <title>@yield('title', 'Kehangatan di Setiap Gigitan') - {{ $store['store_name'] }}</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $store['store_name'] }} - Pesan roti, pastry, dan kue online. Ambil di toko atau diantar.">

    <!-- Scripts & Styles -->
    <x-theme-init />
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @unless(View::hasSection('hide_navbar'))
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-glass py-3 sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <span class="font-serif fw-bold fs-3 text-primary text-truncate" style="max-width: min(calc(100vw - 190px), 340px);">{{ $store['store_name'] }}</span>
            </a>

            @php
                $cartCount = auth()->user()?->cart?->items->sum('quantity') ?? 0;
            @endphp
            <!-- Cart Icon (HP: di luar menu) -->
            <a href="{{ route('cart.index') }}" class="d-lg-none ms-auto me-1 p-2 text-primary fs-5 text-decoration-none" aria-label="Keranjang, {{ $cartCount }} barang">
                <span class="position-relative">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">{{ $cartCount }}</span>
                    @endif
                </span>
            </a>

            <x-theme-toggle class="d-lg-none" />

            <button class="navbar-toggler border-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarFigma" aria-controls="navbarFigma" aria-expanded="false" aria-label="Buka menu">
                <i class="fa-solid fa-bars text-primary fs-4"></i>
            </button>

            <!-- Center Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarFigma">
                <ul class="navbar-nav mx-auto align-items-center gap-2 gap-lg-4 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-primary {{ request()->routeIs('home') ? 'active border-bottom border-2 border-warning text-dark' : 'opacity-75' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-primary {{ request()->routeIs('shop*') ? 'active border-bottom border-2 border-warning text-dark' : 'opacity-75' }}" href="{{ route('shop') }}">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-primary opacity-75" href="{{ route('home') }}#tentang-kami">Tentang Kami</a>
                    </li>
                </ul>

                <!-- Right Action Icons / Auth -->
                <div class="d-flex align-items-center gap-3">
                    <x-theme-toggle class="d-none d-lg-inline-flex" />
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-caramel btn-sm py-2 px-3">
                                <i class="fa-solid fa-gauge me-1"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('orders.index') }}" class="text-primary text-decoration-none small fw-semibold me-2">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Pesanan Saya
                            </a>
                        @endif

                        <!-- Cart Icon -->
                        <a href="{{ route('cart.index') }}" class="d-none d-lg-inline text-primary position-relative fs-5 text-decoration-none" aria-label="Keranjang, {{ $cartCount }} barang">
                            <i class="fa-solid fa-cart-shopping"></i>
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <!-- User Profile Dropdown -->
                        <div class="dropdown">
                            <a href="#" class="text-primary text-decoration-none dropdown-toggle d-flex align-items-center" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user fs-5 me-1"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" aria-labelledby="userMenu">
                                <li class="px-3 py-2 border-bottom">
                                    <span class="d-block fw-bold small text-primary">{{ auth()->user()->name }}</span>
                                    <span class="d-block text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</span>
                                </li>
                                <li><a class="dropdown-item small py-2" href="{{ route('profile.edit') }}"><i class="fa-solid fa-user me-2 text-muted"></i> Profil Saya</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item small py-2 text-danger" type="submit"><i class="fa-solid fa-sign-out-alt me-2"></i> Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-primary text-decoration-none fs-5 me-1" title="Masuk">
                            <i class="fa-regular fa-user"></i>
                        </a>
                        <a href="{{ route('cart.index') }}" class="d-none d-lg-inline text-primary fs-5 text-decoration-none" title="Keranjang">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-caramel btn-sm px-3 py-2 ms-2">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    @else
    <x-theme-toggle class="position-absolute top-0 end-0 m-3 z-3" />
    @endunless

    <!-- Page Body -->
    <main>
        @yield('content')
    </main>

    @unless(View::hasSection('hide_footer'))
    <!-- Footer -->
    <footer class="bg-bakery-footer py-5 mt-5 border-top border-light">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-6">
                    <h5 class="font-serif fw-bold text-primary mb-2">{{ $store['store_name'] }}</h5>
                    <address class="text-muted small mb-0" style="max-width: 380px; line-height: 1.7;">
                        {{ $store['store_address'] }}<br>
                        WhatsApp: <a href="{{ \App\Services\SettingService::whatsappUrl() }}" target="_blank" rel="noopener">{{ $store['whatsapp_number'] }}</a><br>
                        Email: <a href="mailto:{{ $store['contact_email'] }}">{{ $store['contact_email'] }}</a>
                    </address>
                </div>
                <div class="col-md-6 text-md-end d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-md-end gap-4 text-muted small">
                        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
                        <a href="{{ route('shop') }}" class="text-decoration-none text-muted">Katalog</a>
                        <a href="{{ route('home') }}#tentang-kami" class="text-decoration-none text-muted">Tentang Kami</a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary opacity-15 my-4"></div>
            <div class="text-muted small" style="font-size: 0.78rem;">
                &copy; {{ date('Y') }} {{ $store['store_name'] }}. Kehangatan di Setiap Gigitan.
            </div>
        </div>
    </footer>
    @endunless

    <!-- Bootstrap & SweetAlert Integration -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                window.showAlert('Berhasil', "{{ session('success') }}", 'success');
            @endif

            @if(session('error'))
                window.showAlert('Gagal', "{{ session('error') }}", 'error');
            @endif

            // Form di modal atau tabel tidak punya tempat pesan sendiri
            @if($errors->any())
                if (!document.querySelector('.is-invalid, .invalid-feedback, main .alert-danger')) {
                    window.showAlert('Gagal', @json(implode("\n", $errors->all())), 'error');
                }
            @endif

            @if(session('info'))
                window.showAlert('Informasi', "{{ session('info') }}", 'info');
            @endif
        });
    </script>
</body>
</html>
