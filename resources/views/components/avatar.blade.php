@props(['user', 'size' => 72])
@if($user->profile_photo)
    <img src="{{ asset('storage/' . $user->profile_photo) }}" {{ $attributes->merge(['class' => 'rounded-circle border border-light']) }} alt="" style="width: {{ $size }}px; height: {{ $size }}px; object-fit: cover;">
@else
    <span {{ $attributes->merge(['class' => 'rounded-circle border border-light d-flex align-items-center justify-content-center fw-bold text-caramel flex-shrink-0']) }} aria-hidden="true" style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ $size * 0.4 }}px; background-color: var(--tk-soft);">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
@endif
