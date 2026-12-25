@extends('layouts.admin')

@section('title', 'Ulasan')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <p class="text-muted small mb-0">Hapus ulasan yang kasar atau spam. Ulasan yang dihapus tidak bisa dikembalikan.</p>
    </div>

    <div class="card card-figma border-0 shadow-sm p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="bg-bakery-cream text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4 py-3">PRODUK</th>
                        <th class="py-3">PELANGGAN</th>
                        <th class="py-3">NILAI</th>
                        <th class="py-3">ULASAN</th>
                        <th class="text-end pe-4 py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($reviews as $review)
                        <tr>
                            <td class="ps-4 py-3 fw-bold text-primary small">{{ $review->product->name }}</td>
                            <td class="py-3 small">
                                {{ $review->user->name }}<br>
                                <span class="text-muted">{{ $review->user->email }}</span>
                            </td>
                            <td class="py-3 small text-nowrap"><i class="fa-solid fa-star text-warning" aria-hidden="true"></i> {{ $review->rating }}/5<br><span class="text-muted">{{ $review->updated_at->format('d/m/Y') }}</span></td>
                            <td class="py-3 small text-muted text-break" style="min-width: 160px; white-space: pre-line;">{{ $review->comment ?: '-' }}</td>
                            <td class="text-end pe-4 py-3">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini? Tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-1 border-0" aria-label="Hapus ulasan {{ $review->user->name }} untuk {{ $review->product->name }}">
                                        <i class="fa-regular fa-trash-can fs-6"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada ulasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="p-3 border-top border-light">{{ $reviews->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
