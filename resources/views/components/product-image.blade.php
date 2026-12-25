@props(['product'])
@php
    $placeholder = asset('images/produk-kosong.svg');
    $image = $product?->image;
    $src = match (true) {
        !$image => $placeholder,
        str_starts_with($image, 'http') => $image,
        str_starts_with($image, 'images/') => asset($image),
        default => asset('storage/' . $image),
    };
@endphp
<img src="{{ $src }}" {{ $attributes->merge(['alt' => $product?->name ?? 'Produk']) }} onerror="this.onerror=null; this.src='{{ $placeholder }}';">
