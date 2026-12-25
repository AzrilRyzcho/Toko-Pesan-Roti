@extends('layouts.app')
@section('title', 'Status Pesanan')

@section('hide_navbar', true)

@section('content')
<div class="min-vh-100 d-flex flex-column align-items-center justify-content-center py-5 bg-bakery-cream">
    <!-- Header Icon & Title -->
    <div class="text-center mb-4 pt-2">
        <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm" style="width: 56px; height: 56px;">
            <i class="fa-solid fa-receipt text-caramel fs-3"></i>
        </div>
        <h2 class="font-serif fw-bold text-primary mb-1">Status Pesanan Anda</h2>
        <span class="text-muted small font-monospace">Pesanan #{{ $order->order_code }}</span>
    </div>

    <div class="w-100" style="max-width: 780px;">
        @if($order->status === 'cancelled')
            <div class="alert alert-danger text-center mb-4" role="alert">Pesanan ini telah dibatalkan.</div>
        @else
        <!-- Card 1: Status & Stepper -->
        <div class="card card-figma border-0 p-4 p-md-5 mb-4 shadow-sm">
            <span class="text-muted small d-block mb-1" style="font-size: 0.75rem;">Status Saat Ini</span>
            <h3 class="font-serif fw-bold text-primary mb-4">{{ $order->progress_label }}</h3>

            <div class="order-horizontal-stepper align-items-start my-3">
                <div class="step-item active">
                    <div class="step-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="step-label">Pesanan Diterima</div>
                    <div class="step-time">{{ $order->created_at->format('d/m/Y H:i') }} WIB</div>
                </div>

                <div class="step-item {{ in_array($order->status, ['processing', 'completed']) ? 'active' : '' }}">
                    <div class="step-icon">
                        <i class="fa-solid fa-fire-burner"></i>
                    </div>
                    <div class="step-label">Diproses</div>
                </div>

                <div class="step-item {{ $order->status === 'completed' ? 'active' : '' }}">
                    <div class="step-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>
        </div>

        @endif

        <div class="card card-figma bg-bakery-cream border-0 p-4 mb-4 shadow-sm">
            <div class="fw-bold text-primary small mb-2 d-flex align-items-center gap-2">
                <i class="fa-solid fa-location-dot text-caramel"></i> {{ $order->is_pickup ? 'Lokasi Pengambilan' : 'Alamat Pengiriman' }}
            </div>
            <p class="text-muted small mb-0" style="line-height: 1.6;">{{ $order->shipping_address }}</p>
        </div>

        <!-- Center Action Button -->
        <div class="text-center mt-2">
            <a href="{{ route('home') }}" class="btn btn-caramel px-5 py-3">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
