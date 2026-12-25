@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="container py-5">
    <!-- Header Title & Category Pill Filters -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="font-serif fw-bold text-primary mb-1">Katalog Produk</h2>
            <p class="text-muted small mb-0">Temukan berbagai pilihan roti segar yang dipanggang setiap hari.</p>
        </div>

        <!-- Filter Pill Buttons Wrapper (Responsive Flex Wrap on Desktop + Arrow Controls on Mobile) -->
        <div class="category-filter-wrapper">
            <button class="scroll-arrow-btn d-lg-none" id="scrollLeftBtn" title="Geser Kiri">
                <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i>
            </button>

            <div class="category-filter-scroll" id="categoryScrollContainer">
                <a href="{{ route('shop', request()->only('search', 'sort')) }}" class="btn-pill-filter {{ !request('category') ? 'active' : '' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('shop', ['category' => $cat->slug] + request()->only('search', 'sort')) }}" class="btn-pill-filter {{ request('category') === $cat->slug ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <button class="scroll-arrow-btn d-lg-none" id="scrollRightBtn" title="Geser Kanan">
                <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
            </button>
        </div>
    </div>

    <!-- Search & Sort -->
    <form action="{{ route('shop') }}" method="GET" role="search" class="row g-2 mb-5">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <div class="col-12 col-md">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-figma" placeholder="Cari roti atau kue" aria-label="Cari produk">
        </div>
        <div class="col col-md-auto">
            <select name="sort" class="form-select form-control-figma" aria-label="Urutkan produk" onchange="this.form.submit()">
                <option value="">Terbaru</option>
                <option value="price_low" @selected(request('sort') === 'price_low')>Harga terendah</option>
                <option value="price_high" @selected(request('sort') === 'price_high')>Harga tertinggi</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-caramel h-100">Cari</button>
        </div>
    </form>

    <!-- Product Grid 4-Columns -->
    @if($products->isEmpty())
        <div class="card card-figma p-5 text-center my-4">
            <i class="fa-solid fa-cookie text-caramel fs-1 mb-3"></i>
            <h4 class="font-serif fw-bold text-primary">Tidak Ada Produk</h4>
            @if(request('search'))
                <p class="text-muted small">Tidak ada produk yang cocok dengan "{{ request('search') }}".</p>
                <a href="{{ route('shop') }}" class="fw-semibold small text-decoration-underline">Lihat semua produk</a>
            @else
                <p class="text-muted small">Maaf, belum ada produk untuk kategori yang dipilih saat ini.</p>
            @endif
        </div>
    @else
        <div class="row g-3 g-lg-4">
            @foreach($products as $prod)
                <div class="col-6 col-lg-3">
                    <div class="catalog-item-figma h-100 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Image Box with Favorite Button -->
                            <div class="catalog-image-box mb-1 position-relative">
                                @auth
                                    @php
                                        $isFav = auth()->user()->favorites()->where('product_id', $prod->id)->exists();
                                    @endphp
                                    <form action="{{ route('favorites.toggle', $prod->id) }}" method="POST" class="position-absolute top-0 end-0 m-2 z-2">
                                        @csrf
                                        <button type="submit" class="btn btn-white bg-white rounded-circle p-2 shadow-sm border-0 {{ $isFav ? 'text-danger' : 'text-muted' }}" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}">
                                            <i class="fa-solid fa-heart"></i>
                                        </button>
                                    </form>
                                @endauth

                                <x-product-image :product="$prod" />
                            </div>

                            <!-- Category Pill Tag -->
                            <span class="catalog-category-pill">
                                {{ $prod->category->name ?? 'Kategori' }}
                            </span>

                            <!-- Product Title -->
                            <h6 class="catalog-item-title">{{ $prod->name }}</h6>

                            <!-- Product Price -->
                            <div class="catalog-item-price">
                                Rp {{ number_format($prod->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Button "Lihat Detail" -->
                        <div>
                            <a href="{{ route('shop.show', $prod->slug) }}" class="btn-caramel-outline w-100 text-decoration-none text-center d-block">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>

<!-- Category Filter Scroll JS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('categoryScrollContainer');
        const leftBtn = document.getElementById('scrollLeftBtn');
        const rightBtn = document.getElementById('scrollRightBtn');

        if (container && leftBtn && rightBtn) {
            leftBtn.addEventListener('click', function () {
                container.scrollBy({ left: -220, behavior: 'smooth' });
            });

            rightBtn.addEventListener('click', function () {
                container.scrollBy({ left: 220, behavior: 'smooth' });
            });

            // Convert mouse wheel vertical scroll to horizontal scroll
            container.addEventListener('wheel', function (e) {
                if (e.deltaY !== 0 && container.scrollWidth > container.clientWidth) {
                    e.preventDefault();
                    container.scrollLeft += e.deltaY;
                }
            });
        }
    });
</script>
@endsection
