@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop', ['category' => $product->category->slug ?? '']) }}" class="text-muted text-decoration-none">{{ $product->category->name ?? 'Kategori' }}</a></li>
            <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <!-- Main Product Row -->
    <div class="row gy-4 gx-lg-5">
        <!-- Left: Product Main Image -->
        <div class="col-lg-6">
            <div class="card card-figma border-0 overflow-hidden mb-3">
                <x-product-image :product="$product" class="w-100" style="height: clamp(300px, 40vw, 440px); object-fit: cover;" />
            </div>
        </div>

        <!-- Right: Badges, Title, Price, Description, Nutrition, Allergen, Add to Cart -->
        <div class="col-lg-6">
            <!-- Title & Price -->
            <h1 class="font-serif fw-bold text-primary display-6 mb-2">{{ $product->name }}</h1>
            <h3 class="font-serif fw-bold text-primary mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>

            <!-- Description -->
            <p class="text-muted small mb-4" style="line-height: 1.8;">
                {{ $product->description }}
            </p>

            <!-- Allergen Notice -->
            <div class="small text-muted mb-4 p-2">
                <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> <strong>Alergen:</strong>
                {{ $product->allergens ?: 'Belum ada informasi. Jika Anda memiliki alergi, tanyakan ke toko sebelum memesan.' }}
            </div>

            <!-- Form Add to Cart -->
            @if($product->is_available && $product->stock > 0)
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="d-flex gap-3 align-items-center mb-3">
                        <!-- Quantity Selector -->
                        <div class="input-group" style="width: 130px; height: 48px;">
                            <button class="btn btn-outline-secondary border-secondary-subtle" type="button" onclick="changeQty(-1)">-</button>
                            <input type="number" id="quantity" name="quantity" class="form-control text-center bg-white border-secondary-subtle fw-semibold" value="1" min="1" max="{{ $product->stock }}" readonly>
                            <button class="btn btn-outline-secondary border-secondary-subtle" type="button" onclick="changeQty(1)">+</button>
                        </div>

                        <!-- Add Button -->
                        <button type="submit" class="btn btn-caramel flex-grow-1 py-3 h-100 gap-2">
                            <i class="fa-solid fa-bag-shopping me-1"></i> Tambah ke Keranjang
                        </button>
                    </div>

                    <!-- Custom Notes optional area -->
                    <div class="mb-3">
                        <input type="text" name="notes" class="form-control form-control-figma" placeholder="Catatan kustom (contoh: Tolong dipotong rapi...)">
                    </div>

                    <div class="text-muted small" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-circle-check text-success me-1"></i> Stok tersedia.
                    </div>
                </form>
            @else
                <div class="alert alert-warning text-center small" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> Maaf, produk ini saat ini kehabisan stok.
                </div>
            @endif
        </div>
    </div>

    <!-- Ulasan -->
    @php
        $reviews = $product->reviews;
        $myReview = $reviews->firstWhere('user_id', auth()->id());
    @endphp
    <section id="ulasan" class="mt-5 pt-4 border-top border-light" style="scroll-margin-top: 100px;">
        <h2 class="font-serif fw-bold text-primary fs-3 mb-1">Ulasan Produk</h2>
        <p class="text-muted small mb-4">
            @if($reviews->isEmpty())
                Belum ada ulasan untuk produk ini.
            @else
                <i class="fa-solid fa-star text-warning" aria-hidden="true"></i>
                {{ number_format($reviews->avg('rating'), 1, ',', '.') }} dari 5 ({{ $reviews->count() }} ulasan)
            @endif
        </p>

        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-5 order-lg-2">
                @if(auth()->guest())
                    <p class="text-muted small mb-0"><a href="{{ route('login') }}" class="fw-semibold text-decoration-underline">Masuk</a> untuk menulis ulasan.</p>
                @elseif($product->canBeReviewedBy(auth()->user()))
                    <form action="{{ route('products.review', $product->id) }}" method="POST" class="card card-figma border-0 shadow-sm p-4">
                        @csrf
                        <h3 class="font-serif fw-bold text-primary fs-5 mb-3">{{ $myReview ? 'Ubah Ulasan Anda' : 'Tulis Ulasan' }}</h3>
                        @if($errors->any())
                            <div class="alert alert-danger small py-2 px-3" role="alert">{{ $errors->first() }}</div>
                        @endif
                        <label for="rating" class="form-label fw-semibold text-primary small">Nilai</label>
                        <select id="rating" name="rating" class="form-select form-control-figma mb-3" required>
                            <option value="">Pilih nilai</option>
                            @foreach([5 => 'Sangat suka', 4 => 'Suka', 3 => 'Biasa saja', 2 => 'Kurang suka', 1 => 'Tidak suka'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('rating', $myReview?->rating) == $value)>{{ $value }} - {{ $label }}</option>
                            @endforeach
                        </select>
                        <label for="comment" class="form-label fw-semibold text-primary small">Ulasan (Opsional)</label>
                        <textarea id="comment" name="comment" class="form-control form-control-figma mb-3" rows="3" maxlength="1000">{{ old('comment', $myReview?->comment) }}</textarea>
                        <button type="submit" class="btn btn-caramel">{{ $myReview ? 'Simpan Perubahan' : 'Kirim Ulasan' }}</button>
                    </form>
                @else
                    <p class="text-muted small mb-0">Ulasan bisa ditulis setelah pesanan Anda untuk produk ini selesai.</p>
                @endif
            </div>
            <div class="col-lg-7 order-lg-1">
                @foreach($reviews as $review)
                    <article class="pb-3 mb-3 border-bottom border-light">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            {{-- Hanya nama depan, halaman ini bisa dilihat siapa saja --}}
                            <span class="fw-bold text-primary small">{{ Str::before($review->user->name, ' ') }}</span>
                            <span role="img" aria-label="{{ $review->rating }} dari 5 bintang" style="font-size: 0.75rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $review->rating ? 'fa-solid text-warning' : 'fa-regular text-muted' }} fa-star"></i>
                                @endfor
                            </span>
                            <span class="text-muted small">{{ $review->updated_at->format('d/m/Y') }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-muted small mb-0 text-break" style="line-height: 1.7; white-space: pre-line;">{{ $review->comment }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Related Products "Mungkin Anda Juga Suka" -->
    <div class="mt-5 pt-4 border-top border-light">
        <h3 class="font-serif fw-bold text-primary text-center mb-4">Mungkin Anda Juga Suka</h3>

        <div class="row g-3 g-lg-4">
            @forelse($relatedProducts as $rel)
                <div class="col-6 col-md-3">
                    <a href="{{ route('shop.show', $rel->slug) }}" class="text-decoration-none">
                        <div class="product-card-figma h-100 p-2 position-relative">
                            <div class="rounded overflow-hidden mb-2" style="height: 180px;">
                                <x-product-image :product="$rel" class="w-100 h-100" style="object-fit: cover;" />
                            </div>
                            <div class="p-2">
                                <h6 class="font-serif fw-bold text-primary mb-1 small">{{ $rel->name }}</h6>
                                <span class="fw-semibold text-muted small">Rp {{ number_format($rel->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted small py-3">Tidak ada rekomendasi tambahan.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
function changeQty(amount) {
    var input = document.getElementById('quantity');
    var val = parseInt(input.value) + amount;
    var min = parseInt(input.getAttribute('min'));
    var max = parseInt(input.getAttribute('max'));
    if(val >= min && val <= max) {
        input.value = val;
    }
}
</script>
@endsection
