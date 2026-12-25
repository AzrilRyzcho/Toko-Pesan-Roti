# Toko Pesan Roti

Website pemesanan roti untuk pelanggan, lengkap dengan panel admin untuk mengelola produk, stok, pesanan, dan laporan penjualan.

Dibuat dengan **Laravel 13**, **PHP 8.3**, **Bootstrap 5**, dan **SQLite**.

![Beranda Toko Pesan Roti](docs/screenshots/beranda.jpg)

## Daftar Isi

- [Tampilan](#tampilan)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Cara Menjalankan](#cara-menjalankan)
- [Akun Contoh](#akun-contoh)
- [Menjalankan Tes](#menjalankan-tes)
- [Memasang di Server Online](#memasang-di-server-online)

## Tampilan

Nama pelanggan, pesanan, dan angka penjualan pada gambar adalah data contoh.

### Pelanggan

| Katalog produk | Tema gelap |
| :---: | :---: |
| ![Katalog produk dengan pencarian dan kategori](docs/screenshots/katalog.jpg) | ![Beranda dengan tema gelap](docs/screenshots/beranda-gelap.jpg) |
| **Keranjang belanja** | **Checkout** |
| ![Keranjang belanja dan ringkasan pesanan](docs/screenshots/keranjang.jpg) | ![Checkout dengan pilihan kirim atau ambil di toko](docs/screenshots/checkout.jpg) |
| **Halaman masuk** | **Tampilan di HP** |
| ![Halaman masuk](docs/screenshots/login.jpg) | <img src="docs/screenshots/katalog-hp.jpg" alt="Katalog produk di layar HP" width="200"> |

### Admin

![Dashboard admin dengan ringkasan dan grafik penjualan](docs/screenshots/admin-dashboard.jpg)

| Kelola pesanan | Stok |
| :---: | :---: |
| ![Daftar pesanan beserta statusnya](docs/screenshots/admin-pesanan.jpg) | ![Halaman stok untuk menambah dan mengurangi jumlah](docs/screenshots/admin-stok.jpg) |
| **Katalog produk** | **Laporan penjualan** |
| ![Daftar produk di panel admin](docs/screenshots/admin-produk.jpg) | ![Laporan penjualan dengan grafik pendapatan](docs/screenshots/admin-laporan.jpg) |

## Fitur

### Pelanggan

- **Katalog:** cari produk, saring menurut kategori, dan lihat detail beserta informasi alergen.
- **Keranjang dan favorit:** simpan produk yang ingin dibeli atau disukai.
- **Checkout:** pilih dikirim atau ambil di toko, lalu bayar lewat transfer bank atau QRIS dan unggah buktinya.
- **Status pesanan:** pantau pesanan dari *Menunggu*, *Diproses*, sampai *Selesai*. Pesanan yang belum dibayar bisa dibatalkan sendiri.
- **Ulasan:** beri nilai dan komentar setelah pesanan selesai.
- **Tema terang dan gelap**, serta tampilan yang menyesuaikan layar HP.

### Admin

- **Dashboard:** total penjualan, pesanan baru, stok menipis, dan grafik 7 hari terakhir.
- **Produk dan kategori:** tambah, ubah, dan hapus, termasuk foto dan harga.
- **Stok:** tambah atau kurangi jumlah, dengan penanda untuk stok 10 ke bawah.
- **Pesanan:** periksa bukti transfer, terima atau tolak pembayaran, dan ubah status.
- **Pelanggan dan ulasan:** lihat riwayat pesanan, blokir akun, dan hapus ulasan yang tidak pantas.
- **Laporan:** pendapatan dan produk terlaris, bisa dicetak atau disimpan sebagai PDF. Data pesanan dan pelanggan bisa diekspor ke CSV.
- **Pengaturan:** profil toko, jam buka, rekening, QRIS, ongkir, dan mode pemeliharaan.

## Teknologi

| Bagian | Yang dipakai |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 atau lebih baru |
| Tampilan | Blade, Bootstrap 5, Sass, Vite |
| Grafik dan notifikasi | Chart.js, SweetAlert2 |
| Database | SQLite (bisa diganti lewat `DB_CONNECTION` di `.env`) |
| Tes | PHPUnit |

## Cara Menjalankan

Yang perlu terpasang: PHP 8.3 atau lebih baru, Composer, Node.js, dan Git.

1. Unduh proyek:

   ```bash
   git clone https://github.com/AzrilRyzcho/Toko-Pesan-Roti.git
   cd Toko-Pesan-Roti
   ```

2. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

3. Siapkan konfigurasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database beserta data contohnya. Jawab `yes` kalau ditanya soal membuat file database:

   ```bash
   php artisan migrate --seed
   ```

5. Bangun tampilan dan jalankan server:

   ```bash
   npm run build
   php artisan storage:link
   php artisan serve
   ```

6. Buka <http://127.0.0.1:8000>.

## Akun Contoh

Akun ini hanya untuk mencoba di komputer sendiri.

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@tokopesanroti.com` | `password` |
| Pelanggan | `customer@tokopesanroti.com` | `password` |

## Menjalankan Tes

```bash
php artisan test
```

## Memasang di Server Online

Tersedia `Dockerfile` yang memakai port 8080. Sebelum dipakai:

1. Isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, dan `ADMIN_PASSWORD` di pengaturan server. Tanpa `ADMIN_PASSWORD`, pengisian data awal akan dihentikan.
2. Jalankan migrasi sendiri, karena `Dockerfile` tidak menjalankannya otomatis. Kalau sudah ada data, cadangkan dulu:

   ```bash
   php artisan migrate --force
   ```

3. Untuk pemasangan pertama saja, isi data awal:

   ```bash
   php artisan db:seed --force
   ```

4. Masuk sebagai admin, lalu lengkapi alamat, jam buka, rekening atau QRIS, dan ongkir di menu Pengaturan.
