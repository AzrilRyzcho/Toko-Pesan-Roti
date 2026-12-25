@php $passwordErrors = $errors->updatePassword; @endphp
<form method="POST" action="{{ route('password.update') }}" id="ganti-password" class="card card-figma border-0 p-4 mt-4 shadow-sm">
    @csrf
    @method('PUT')
    <h5 class="font-serif fw-bold text-primary mb-3 border-bottom border-light pb-2">Ganti Password</h5>

    <div class="row g-3 mb-3">
        @foreach([
            ['current_password', 'Password Saat Ini', 'current-password', ''],
            ['password', 'Password Baru', 'new-password', 'Minimal 8 karakter'],
            ['password_confirmation', 'Ulangi Password Baru', 'new-password', ''],
        ] as [$field, $label, $autocomplete, $placeholder])
            <div class="col-md-4">
                <label for="change_{{ $field }}" class="form-label fw-semibold text-primary small">{{ $label }}</label>
                <input type="password" id="change_{{ $field }}" name="{{ $field }}" class="form-control form-control-figma {{ $passwordErrors->has($field) ? 'is-invalid' : '' }}" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" required>
                @if($passwordErrors->has($field))
                    <div class="invalid-feedback">{{ $passwordErrors->first($field) }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <div>
        <button type="submit" class="btn btn-caramel">Ganti Password</button>
    </div>
</form>

@if($passwordErrors->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => document.getElementById('ganti-password').scrollIntoView({ block: 'center', behavior: 'instant' }));
    </script>
@endif
