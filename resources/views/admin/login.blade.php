<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=roti">
    <title>Admin Portal - {{ \App\Services\SettingService::get('store_name') }}</title>
    <x-theme-init />
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <x-theme-toggle class="position-absolute top-0 end-0 m-3 z-3" />
    <div class="auth-split-wrapper">
        <x-auth-side text="Panel untuk mengelola produk, stok, dan pesanan toko." />

        <div class="auth-right-form">
            <div class="auth-form-inner">
                <a href="{{ route('home') }}" class="d-inline-block text-muted small mb-4"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                <h2 class="font-serif fw-bold text-primary mb-1" style="font-size: 1.85rem;">Masuk sebagai Admin</h2>
                <p class="text-muted small mb-4">Khusus pengelola toko. Pelanggan masuk lewat <a href="{{ route('login') }}" class="fw-semibold text-decoration-underline">halaman ini</a>.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-primary small">Email</label>
                        <div class="input-icon-group">
                            <i class="fa-regular fa-envelope input-icon-start"></i>
                            <input type="email" id="email" name="email" class="form-control form-control-figma @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus autocomplete="username">
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-primary small">Password</label>
                        <div class="input-icon-group">
                            <i class="fa-solid fa-lock input-icon-start"></i>
                            <input type="password" id="password" name="password" class="form-control form-control-figma @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                            <i class="fa-regular fa-eye input-icon-end" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.classList.toggle('fa-eye'); this.classList.toggle('fa-eye-slash');"></i>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                            <label class="form-check-label text-muted small" for="remember_me">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-muted small">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn btn-caramel rounded-pill w-100 py-3">
                        Masuk <i class="fa-solid fa-arrow-right ms-2 fs-6"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
