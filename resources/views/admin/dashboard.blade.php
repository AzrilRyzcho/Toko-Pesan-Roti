@extends('layouts.admin')

@section('title', 'Ringkasan Hari Ini')

@section('content')
<div class="container-fluid p-0">
    <!-- Top 4 Metric Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- Card 1: TOTAL PENJUALAN -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">TOTAL PENJUALAN</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-money-bill-wave" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 class="fw-bold text-primary mb-0 text-nowrap" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.3rem; line-height: 1.25;">
                        Rp {{ number_format($totalSales, 0, ',', '.') }}
                    </h4>
                </div>
                <div class="mt-1.5">
                    <span class="text-muted" style="font-size: 0.72rem;">
                        Rp {{ number_format($week['revenue'], 0, ',', '.') }} dalam 7 hari terakhir
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 2: PESANAN BARU -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">PESANAN BARU</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-bag-shopping" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 class="fw-bold text-primary mb-0" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.35rem; line-height: 1.25;">
                        {{ $newOrdersCount }}
                    </h4>
                </div>
                <div class="mt-1.5">
                    <span class="text-muted" style="font-size: 0.72rem;">
                        <strong class="text-primary">{{ $unverifiedCount }}</strong> perlu diverifikasi
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 3: STOK MENIPIS -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">STOK MENIPIS</span>
                    <div class="rounded-3 p-1.5 text-danger bg-danger-subtle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 class="fw-bold text-primary mb-0 text-nowrap" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.35rem; line-height: 1.25;">
                        {{ $lowStockCount }} <span class="fs-6 text-muted fw-normal" style="font-size: 0.85rem !important;">Item</span>
                    </h4>
                </div>
                <div class="mt-1.5">
                    <span class="text-muted text-truncate d-block" style="font-size: 0.72rem;">
                        {{ $lowStockNames ?: 'Semua stok aman' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 4: PELANGGAN BARU -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">PELANGGAN BARU</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-user-plus" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 class="fw-bold text-primary mb-0" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.35rem; line-height: 1.25;">
                        {{ $newCustomersCount }}
                    </h4>
                </div>
                <div class="mt-1.5">
                    <span class="text-muted" style="font-size: 0.72rem;">
                        30 hari terakhir
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Orders Row -->
    <div class="row g-4">
        <!-- Left: Tren Penjualan Bar Chart -->
        <div class="col-lg-8">
            <div class="card card-figma border-0 p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-serif fw-bold text-primary mb-0">Tren Penjualan (7 Hari Terakhir)</h5>
                    <a href="{{ route('admin.reports.index') }}" class="text-caramel small fw-bold text-decoration-none">Lihat Detail &gt;</a>
                </div>
                <div style="height: 280px;">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Right: Pesanan Perlu Diproses List -->
        <div class="col-lg-4">
            <div class="card card-figma border-0 p-4 shadow-sm h-100 d-flex flex-column">
                <h5 class="font-serif fw-bold text-primary mb-3">Pesanan Perlu Diproses</h5>

                <div class="table-responsive mb-3">
                    <table class="table align-middle table-borderless small mb-0">
                        <thead>
                            <tr class="text-muted border-bottom" style="font-size: 0.72rem;">
                                <th class="ps-0">ID</th>
                                <th>PELANGGAN</th>
                                <th class="text-end pe-0">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                                <tr>
                                    <td class="ps-0 fw-bold text-primary small">#{{ Str::limit($order->order_code, 9, '') }}</td>
                                    <td>{{ $order->user->name ?? 'Pelanggan' }}</td>
                                    <td class="text-end pe-0">
                                        @if($order->payment_status === 'waiting_verification')
                                            <span class="badge py-1.5 px-2.5 rounded-pill" style="background-color: var(--tk-input); color: var(--tk-ink-2);">Menunggu</span>
                                        @elseif($order->status === 'processing')
                                            <span class="badge py-1.5 px-2.5 rounded-pill" style="background-color: #E2F0D9; color: #385723;">Dikemas</span>
                                        @else
                                            <span class="badge py-1.5 px-2.5 rounded-pill bg-light text-dark">{{ $order->status_label }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada pesanan yang perlu diproses.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="btn btn-caramel-outline w-100 py-2.5 text-center text-decoration-none mt-auto">
                    Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($week['labels']),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($week['values']),
                backgroundColor: '#B07B52',
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 32
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#8F7860',
                        callback: function(val) {
                            if(val >= 1000000) return (val/1000000) + 'M';
                            return val;
                        }
                    },
                    grid: { color: 'rgba(150, 100, 63, 0.2)' }
                },
                x: {
                    ticks: { color: '#8F7860' },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>
@endsection
