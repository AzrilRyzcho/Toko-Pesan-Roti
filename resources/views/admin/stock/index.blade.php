@extends('layouts.admin')

@section('title', 'Stok')

@section('content')
@php $isLow = request('filter') === 'low'; @endphp
<div class="card card-figma border-0 shadow-sm p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex gap-2">
            @foreach([
                ['Semua', $totalProductsCount, null, !$isLow],
                ['Menipis (≤ ' . \App\Models\Product::LOW_STOCK . ')', $lowStockProductsCount, 'low', $isLow],
            ] as [$label, $count, $filter, $active])
                <a href="{{ route('admin.stock.index', array_filter(['filter' => $filter, 'search' => request('search')])) }}" class="btn-pill-filter {{ $active ? 'active' : '' }}" @if($active) aria-current="true" @endif>
                    {{ $label }} <span class="ms-1 opacity-75">{{ $count }}</span>
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.stock.index') }}" method="GET" role="search" class="d-flex gap-2">
            @if($isLow)
                <input type="hidden" name="filter" value="low">
            @endif
            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama roti" aria-label="Cari nama roti" style="width: 220px;">
            <button type="submit" class="btn btn-caramel">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted" style="font-size: 0.78rem;">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Sisa stok</th>
                    <th>Status</th>
                    <th class="text-end">Ubah stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <x-product-image :product="$product" class="rounded flex-shrink-0" style="width: 44px; height: 44px; object-fit: cover;" />
                                <span class="fw-bold text-primary small">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $product->category->name ?? '-' }}</td>
                        <td class="text-end fw-bold text-primary fs-5" style="font-variant-numeric: tabular-nums;">{{ $product->stock }}</td>
                        <td>
                            @if($product->stock <= 0)
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #FCE4D6; color: #A5440B;">Habis</span>
                            @elseif($product->stock <= $product::LOW_STOCK)
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #FFF2CC; color: #7F6000;">Menipis</span>
                            @else
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #E2F0D9; color: #385723;">Aman</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.stock.update', $product) }}" method="POST" class="d-flex gap-2 justify-content-end">
                                @csrf
                                <input type="number" name="quantity" value="10" min="1" max="1000" required class="form-control form-control-sm text-center" aria-label="Jumlah untuk {{ $product->name }}" style="width: 70px;">
                                <button type="submit" name="action" value="add" class="btn btn-caramel btn-sm px-3">Tambah</button>
                                <button type="submit" name="action" value="reduce" class="btn btn-caramel-outline btn-sm px-3">Kurangi</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            {{ $isLow && !request('search') ? 'Tidak ada stok yang menipis.' : 'Tidak ada produk yang cocok.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
