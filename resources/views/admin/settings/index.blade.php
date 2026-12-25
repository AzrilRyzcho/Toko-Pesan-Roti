@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid p-0">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Top Header & Save Button -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <p class="text-muted small mb-0">Kelola informasi umum dan preferensi operasional toko Anda.</p>
            </div>

            <button type="submit" class="btn btn-caramel px-4 py-2.5 rounded-3">
                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
            </button>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small py-3 px-4 mb-4 rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2 fs-5 align-middle"></i> {{ session('success') }}
                <button type="button" class="btn-close py-3" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Mode Maintenance Card -->
        <div class="card card-figma border-0 p-4 mb-4 shadow-sm" style="background-color: {{ !empty($settings['maintenance_mode']) ? 'var(--bs-danger-bg-subtle)' : 'var(--tk-input)' }}; transition: all 0.3s ease;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 {{ !empty($settings['maintenance_mode']) ? 'text-danger bg-white' : 'text-caramel bg-white' }} shadow-sm d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="fa-solid fa-screwdriver-wrench fs-4"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h6 class="fw-bold text-primary mb-0">Mode Maintenance</h6>
                            @if(!empty($settings['maintenance_mode']))
                                <span class="badge bg-danger px-2.5 py-1">AKTIF (PELANGGAN DIBLOKIR)</span>
                            @else
                                <span class="badge bg-secondary px-2.5 py-1">NONAKTIF (NORMAL)</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-0" style="font-size: 0.78rem; max-width: 620px; line-height: 1.5;">
                            Aktifkan untuk menyembunyikan website dari pelanggan sementara Anda melakukan perbaikan atau pembaruan besar. Admin tetap dapat mengakses dashboard secara normal.
                        </p>
                    </div>
                </div>

                <div class="form-check form-switch fs-3 me-2">
                    <input class="form-check-input cursor-pointer" type="checkbox" role="switch" id="maintenance_mode" name="maintenance_mode" value="1" {{ !empty($settings['maintenance_mode']) ? 'checked' : '' }}>
                </div>
            </div>
        </div>

        <!-- Main Settings 2 Columns -->
        <div class="row g-4 mb-4">
            <!-- Left Column: Informasi Umum -->
            <div class="col-lg-7">
                <div class="card card-figma border-0 p-4 shadow-sm h-100">
                    <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-store text-caramel"></i> Informasi Umum
                    </h5>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary small">Nama Toko</label>
                        <input type="text" name="store_name" class="form-control form-control-figma" value="{{ old('store_name', $settings['store_name'] ?? 'Toko Pesan Roti') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary small">Deskripsi Singkat</label>
                        <textarea name="store_description" class="form-control form-control-figma" rows="2" style="height: 70px;">{{ old('store_description', $settings['store_description'] ?? '') }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-primary small">Email Kontak</label>
                            <input type="email" name="contact_email" class="form-control form-control-figma" value="{{ old('contact_email', $settings['contact_email'] ?? 'halo@tokopesanroti.com') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-primary small">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp_number" class="form-control form-control-figma" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '+62 812-3456-7890') }}" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-primary small">Alamat Lengkap Toko</label>
                        <textarea name="store_address" class="form-control form-control-figma" rows="3" style="height: 80px;" required>{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Jam Operasional -->
            <div class="col-lg-5">
                <div class="card card-figma border-0 p-4 shadow-sm h-100">
                    <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2 d-flex align-items-center gap-2">
                        <i class="fa-regular fa-clock text-caramel"></i> Jam Operasional
                    </h5>

                    @php
                        // Saran awal, baru tampil ke pelanggan setelah disimpan
                        $hours = old('opening_hours', $settings['opening_hours'] ?: array_merge(
                            array_fill_keys(\App\Services\SettingService::DAYS, ['open' => '08:00', 'close' => '20:00']),
                            ['Sabtu' => ['open' => '09:00', 'close' => '21:00'], 'Minggu' => ['open' => '09:00', 'close' => '18:00']]
                        ));
                    @endphp

                    <p class="text-muted small">Kosongkan kedua jam jika toko libur.</p>
                    <div class="d-flex flex-column gap-2">
                        @foreach(\App\Services\SettingService::DAYS as $day)
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="fw-bold text-primary small" style="width: 70px;">{{ $day }}</span>
                                <div class="d-flex gap-1" style="flex: 1 1 210px;">
                                    @foreach(['open' => 'Jam buka', 'close' => 'Jam tutup'] as $key => $label)
                                        <input type="time" name="opening_hours[{{ $day }}][{{ $key }}]" aria-label="{{ $label }} {{ $day }}" class="form-control form-control-sm px-1 text-center border-secondary-subtle bg-bakery-cream fw-semibold" style="min-width: 0;" value="{{ $hours[$day][$key] ?? '' }}">
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Rekening & QRIS yang ditampilkan ke pelanggan -->
        <div class="card card-figma border-0 p-4 mb-4 shadow-sm">
            <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2 d-flex align-items-center gap-2">
                <i class="fa-solid fa-building-columns text-caramel"></i> Pembayaran
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="bank_name" class="form-label fw-bold text-primary small">Nama Bank</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control form-control-figma" value="{{ old('bank_name', $settings['bank_name']) }}" placeholder="Contoh: BCA">
                </div>
                <div class="col-md-4">
                    <label for="bank_account_number" class="form-label fw-bold text-primary small">Nomor Rekening</label>
                    <input type="text" id="bank_account_number" name="bank_account_number" class="form-control form-control-figma" value="{{ old('bank_account_number', $settings['bank_account_number']) }}">
                </div>
                <div class="col-md-4">
                    <label for="bank_account_name" class="form-label fw-bold text-primary small">Atas Nama</label>
                    <input type="text" id="bank_account_name" name="bank_account_name" class="form-control form-control-figma" value="{{ old('bank_account_name', $settings['bank_account_name']) }}">
                </div>
                <div class="col-12">
                    <label for="qris_image" class="form-label fw-bold text-primary small">Gambar QRIS Resmi</label>
                    @if($settings['qris_image'])
                        <img src="{{ asset('storage/' . $settings['qris_image']) }}" alt="QRIS saat ini" class="d-block rounded border mb-2" style="height: 120px;">
                    @endif
                    <input type="file" id="qris_image" name="qris_image" class="form-control form-control-figma" accept="image/*">
                    <span class="text-muted small d-block mt-1" style="font-size: 0.7rem;">Unggah QRIS merchant dari bank atau penyedia pembayaran Anda. Maksimal 2MB.</span>
                </div>
            </div>
        </div>

        <!-- Bottom Card: Biaya Pengiriman -->
        <div class="card card-figma border-0 p-4 shadow-sm">
            <h5 class="font-serif fw-bold text-primary mb-4 border-bottom border-light pb-2 d-flex align-items-center gap-2">
                <i class="fa-solid fa-truck text-caramel"></i> Biaya Pengiriman
            </h5>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-primary small">Biaya Pengiriman (Rp)</label>
                    <input type="number" name="shipping_fee" class="form-control form-control-figma" value="{{ old('shipping_fee', $settings['shipping_fee'] ?? 15000) }}" required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label fw-bold text-primary small">Catatan Pengiriman</label>
                <textarea name="shipping_notes" class="form-control form-control-figma" rows="2" style="height: 70px;">{{ old('shipping_notes', $settings['shipping_notes'] ?? '') }}</textarea>
            </div>
        </div>
    </form>

    @include('profile.partials.update-password-form')
</div>
@endsection
