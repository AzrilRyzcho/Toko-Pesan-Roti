@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<style>
    @media print {
        /* Hide sidebar, topbar, filter buttons, and any SweetAlert popups completely */
        aside,
        header,
        nav,
        .admin-sidebar,
        .admin-topbar,
        .no-print,
        .swal2-container,
        .swal2-backdrop-show,
        .swal2-popup,
        button {
            display: none !important;
            visibility: hidden !important;
            width: 0 !important;
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Make main container fill 100% print width cleanly */
        html, body {
            background-color: #FFFFFF !important;
            background: #FFFFFF !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            font-size: 11pt !important;
            color: #000000 !important;
        }
        
        body > div.d-flex {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .admin-main {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: #FFFFFF !important;
        }

        .container-fluid {
            padding: 0 !important;
            width: 100% !important;
        }

        /* Ensure 3 columns sit side by side in print */
        .row {
            display: flex !important;
            flex-wrap: nowrap !important;
            width: 100% !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .col-4 {
            width: 33.333333% !important;
            flex: 0 0 33.333333% !important;
            max-width: 33.333333% !important;
        }

        /* Clean card styles for PDF print */
        .card-figma, .card {
            box-shadow: none !important;
            border: 1px solid var(--tk-line) !important;
            page-break-inside: avoid;
            break-inside: avoid;
            margin-bottom: 1rem !important;
        }

        /* Clean table for print */
        .table {
            width: 100% !important;
        }

        /* Ensure chart canvas fits cleanly */
        canvas#revenueLineChart {
            max-width: 100% !important;
            width: 100% !important;
            height: 220px !important;
        }
    }
</style>

<div class="container-fluid p-0">
    <!-- Top Header Row -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif fw-bold text-primary mb-1 d-none d-print-block">Laporan Penjualan</h3>
            <p class="text-muted small mb-0">Ringkasan performa penjualan dan produk terlaris.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap no-print">
            <!-- Interactive Filter Tabs (Harian, Mingguan, Bulanan) -->
            <div class="d-flex gap-1 p-1 bg-white rounded-3 border border-secondary-subtle shadow-sm">
                @foreach(['harian' => 'Hari Ini', 'mingguan' => '7 Hari', 'bulanan' => '4 Minggu'] as $key => $label)
                    <a href="{{ route('admin.reports.index', ['period' => $key]) }}" class="btn btn-sm px-3 py-1.5 border-0 {{ $period === $key ? 'fw-bold rounded-2 text-primary' : 'text-muted' }}" @if($period === $key) style="background-color: var(--tk-input);" aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>

            <!-- Print Button (Cetak) -->
            <button type="button" class="btn btn-white bg-white border border-secondary-subtle btn-sm px-3 py-2 text-primary shadow-sm" onclick="window.print()">
                <i class="fa-solid fa-print me-1.5 text-caramel"></i> Cetak
            </button>

            <!-- Export PDF Button -->
            <button type="button" class="btn btn-caramel btn-sm px-3 py-2 text-white shadow-sm" onclick="exportPDF()">
                <i class="fa-solid fa-file-pdf me-1.5"></i> Ekspor PDF
            </button>
        </div>
    </div>

    <!-- Top 3 Metrics Cards -->
    <div class="row g-3 mb-4">
        <!-- Card 1: TOTAL PENDAPATAN -->
        <div class="col-4">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">TOTAL PENDAPATAN</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-money-bill-wave" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 id="metric-pendapatan" class="fw-bold text-primary mb-0 text-nowrap" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.3rem; line-height: 1.25;">
                        Rp {{ number_format($report['revenue'], 0, ',', '.') }}
                    </h4>
                </div>
                <div class="mt-1.5">
                    @include('admin.reports.change', ['change' => $report['revenueChange']])
                </div>
            </div>
        </div>

        <!-- Card 2: PESANAN BERHASIL -->
        <div class="col-4">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">PESANAN BERHASIL</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-cart-shopping" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 id="metric-pesanan" class="fw-bold text-primary mb-0" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.35rem; line-height: 1.25;">{{ $report['orders'] }}</h4>
                </div>
                <div class="mt-1.5">
                    @include('admin.reports.change', ['change' => $report['ordersChange']])
                </div>
            </div>
        </div>

        <!-- Card 3: RATA-RATA TRANSAKSI -->
        <div class="col-4">
            <div class="card card-figma border-0 p-3 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;">RATA-RATA TRANSAKSI</span>
                    <div class="rounded-3 p-1.5 text-caramel d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: var(--tk-input); width: 34px; height: 34px;">
                        <i class="fa-solid fa-receipt" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div>
                    <h4 id="metric-rata" class="fw-bold text-primary mb-0 text-nowrap" style="font-family: 'Plus Jakarta Sans Variable', sans-serif; font-size: 1.3rem; line-height: 1.25;">
                        Rp {{ number_format($report['average'], 0, ',', '.') }}
                    </h4>
                </div>
                <div class="mt-1.5">
                    @include('admin.reports.change', ['change' => $report['averageChange']])
                </div>
            </div>
        </div>
    </div>

    <!-- Main Chart: Tren Pendapatan -->
    <div class="card card-figma border-0 p-4 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-serif fw-bold text-primary mb-0">Tren Pendapatan</h5>
        </div>
        <div style="height: 260px;">
            <canvas id="revenueLineChart"></canvas>
        </div>
    </div>

    <!-- Bottom Table: Produk Terlaris -->
    <div class="card card-figma border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-serif fw-bold text-primary mb-0">Produk Terlaris</h5>
            <a href="{{ route('admin.products.index') }}" class="text-caramel small fw-bold text-decoration-none no-print">Lihat Semua</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="bg-bakery-cream text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-3 py-2.5">PRODUK</th>
                        <th class="py-2.5">KATEGORI</th>
                        <th class="py-2.5">TERJUAL</th>
                        <th class="text-end pe-3 py-2.5">PENDAPATAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-top-0">
                    @forelse($report['topProducts'] as $item)
                        <tr>
                            <td class="ps-3 py-2.5 fw-bold text-primary small">{{ $item->product_name }}</td>
                            <td class="py-2.5 text-muted small">{{ $item->product->category->name ?? '-' }}</td>
                            <td class="py-2.5 fw-bold text-primary small">{{ $item->sold }} Pcs</td>
                            <td class="text-end pe-3 py-2.5 fw-bold text-caramel">Rp {{ number_format($item->revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada penjualan lunas pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function exportPDF() {
    const originalTitle = document.title;
    const dateStr = new Date().toISOString().split('T')[0];
    document.title = `Laporan_Penjualan_Toko_Pesan_Roti_${dateStr}`;
    window.print();
    setTimeout(() => {
        document.title = originalTitle;
    }, 1500);
}

document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('revenueLineChart').getContext('2d');
    
    const gradient = ctx.createLinearGradient(0, 0, 0, 240);
    gradient.addColorStop(0, 'rgba(200, 157, 124, 0.45)');
    gradient.addColorStop(1, 'rgba(200, 157, 124, 0.02)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($report['labels']),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($report['values']),
                borderColor: '#B07B52',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                backgroundColor: gradient,
                pointBackgroundColor: '#B07B52',
                pointRadius: 4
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
                    ticks: { color: '#8F7860', callback: val => 'Rp ' + val.toLocaleString('id-ID') },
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
