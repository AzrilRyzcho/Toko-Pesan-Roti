<x-guest-layout>
<div class="auth-split-wrapper">
    <x-auth-side />

    <div class="auth-right-form">
        <div class="auth-form-inner">
            <a href="{{ route('login') }}" class="d-inline-block text-muted small mb-4"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Login</a>
            <h2 class="font-serif fw-bold text-primary mb-1" style="font-size: 1.85rem;">Buat Password Baru</h2>
            <p class="text-muted small mb-4">Pakai minimal 8 karakter, lalu masuk dengan password baru ini.</p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                @foreach([
                    ['email', 'Email', 'email', 'fa-regular fa-envelope', 'username'],
                    ['password', 'Password Baru', 'password', 'fa-solid fa-lock', 'new-password'],
                    ['password_confirmation', 'Ulangi Password Baru', 'password', 'fa-solid fa-shield-halved', 'new-password'],
                ] as [$field, $label, $type, $icon, $autocomplete])
                    <div class="mb-3">
                        <label for="{{ $field }}" class="form-label fw-semibold text-primary small">{{ $label }}</label>
                        <div class="input-icon-group">
                            <i class="{{ $icon }} input-icon-start"></i>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" class="form-control form-control-figma @error($field) is-invalid @enderror" @if($field === 'email') value="{{ old('email', $request->email) }}" @endif required autocomplete="{{ $autocomplete }}">
                        </div>
                        @error($field)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach

                <button type="submit" class="btn btn-caramel rounded-pill w-100 py-3 mt-2">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>
</x-guest-layout>
