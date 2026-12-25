# Toko Pesan Roti - E-Commerce & Management System

Aplikasi E-Commerce Pemesanan Roti & Sistem Manajemen Toko berbasis web menggunakan **Laravel 13**, **PHP 8.3+**, **Bootstrap 5**, dan **SQLite** (bisa diganti lewat `DB_CONNECTION` di `.env`).

## 🌟 Fitur Utama

### Sisi Pelanggan (Customer):
- **Katalog Roti Modern**: Pencarian, filter kategori, dan detail produk.
- **Keranjang Belanja & Wishlist**: Manajemen keranjang belanja dan produk favorit.
- **Checkout & Transfer Bank**: Kirim atau ambil di toko, bayar lewat transfer atau QRIS, lalu unggah bukti.
- **Status Pesanan**: *Menunggu*, *Diproses*, *Selesai*, atau *Dibatalkan*. Pesanan yang belum dibayar bisa dibatalkan sendiri.
- **Review Produk**: Rating dan ulasan dari pelanggan yang pesanannya sudah selesai.

### Sisi Administrator:
- **Dashboard Analytics**: Ringkasan omset, total pesanan, dan statistik pelanggan.
- **Manajemen Kategori & Produk (CRUD)**: Kelola roti, harga, foto, dan status ketersediaan.
- **Manajemen Stok**: Peringatan otomatis stok menipis (*Low Stock Alert* <= 10).
- **Verifikasi Pembayaran**: Peninjauan foto resi transfer bank dan persetujuan transaksi.
- **Laporan Penjualan & Ekspor Pelanggan**: Rekapitulasi penjualan lunas dan ekspor data ke CSV.



## 🚀 Panduan Instalasi & Menjalankan Proyek

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/AzrilRyzcho/Toko-Pesan-Roti.git
   cd Toko-Pesan-Roti
   ```

2. **Install Dependensi**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi Database & Seed Data**:
   ```bash
   php artisan migrate --seed
   ```
   Di komputer sendiri, akun admin memakai password `password`. Di server online, isi `APP_ENV=production` dan `ADMIN_PASSWORD` di `.env` dulu; tanpa password itu seeding dihentikan.

5. **Bangun Tampilan & Jalankan Server Lokal**:
   ```bash
   npm run build
   php artisan storage:link
   php artisan serve
   ```

6. **Jalankan Tes**:
   ```bash
   php artisan test
   ```

