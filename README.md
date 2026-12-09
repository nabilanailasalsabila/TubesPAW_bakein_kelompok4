# Bake In: Sistem Pemesanan Custom Cake dan Monitoring Pembayaran

Tugas Besar Pengembangan Aplikasi Web, Kelompok 4 (09-REG-02).

Bake In adalah toko custom cake di Purwokerto. Pelanggan memesan kue lewat web, membayar dengan QRIS atau transfer lalu mengunggah bukti, dan memantau status pesanan. Kasir memverifikasi pembayaran, memperbarui produksi, melayani pembelian langsung lewat Kasir POS, dan membuat laporan.

| Anggota | NIM | Modul |
|---|---|---|
| Abiyyu Wahyu Adji | 109062500125 | Akun dan manajemen user |
| Galih Irgy Fachridza | 109062500042 | Katalog dan stok |
| Nabila Naila Salsabila | 109062500152 | Pesanan, approval, produksi, lacak |
| Davina Farodisa | 109062500068 | Pembayaran, kasir POS, laporan |

## Teknologi

Laravel 13, PHP 8.3, MySQL, Blade, Eloquent, Laravel Sanctum untuk REST API `/api/v1`, PHPUnit Feature Test. Tampilan memakai CSS murni dengan variabel `:root` dan JavaScript tanpa framework. Font DM Sans dan DM Serif Display disimpan lokal, tanpa CDN, sehingga web berjalan 100% offline.

## Menjalankan di Laragon

1. Buat database `db_bakein`.
2. Di folder proyek jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

3. Buka `http://127.0.0.1:8000`.

## Akun contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@bakein.id | bakein123 |
| Kasir | kasir@bakein.id | bakein123 |
| Pelanggan | nadia@contoh.id | password123 |
| Pelanggan | amanda@contoh.id | password123 |

## Fitur utama

- Pelanggan: katalog, pesan custom cake dengan harga otomatis, ubah dan batal sebelum bayar, bayar QRIS (gambar QR) atau transfer, unggah bukti, riwayat dan timeline status, struk.
- Publik: lacak pesanan dengan kode dan nomor WhatsApp.
- Kasir dan admin: ringkasan penjualan, verifikasi pembayaran (setujui atau tolak dengan alasan), papan produksi, Kasir POS dengan pajak 10% dan kembalian, cetak struk, laporan dengan ekspor CSV.
- Admin: kelola pengguna dan metode pembayaran.
- Keamanan: `RoleMiddleware` untuk web dan API (JSON 401/403), `OrderPolicy` anti IDOR, validasi server lewat FormRequest, pembatasan percobaan login.

## REST API

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/v1/login` | Publik, mengembalikan token |
| GET | `/api/v1/me` | Token |
| GET | `/api/v1/users`, `/api/v1/users/{id}` | Token admin |
| GET | `/api/v1/products`, `/api/v1/products/{slug}` | Publik |
| GET | `/api/v1/categories`, `/api/v1/categories/{id}` | Publik |
| GET | `/api/v1/orders`, `/api/v1/orders/{kode}`, `/api/v1/orders/{kode}/status-logs` | Token, pelanggan hanya miliknya |
| GET | `/api/v1/payment-methods`, `/api/v1/payment-methods/{id}` | Publik |
| GET | `/api/v1/payments`, `/api/v1/payments/{id}` | Token, pelanggan hanya miliknya |

Kirim header `Accept: application/json` dan `Authorization: Bearer <token>`.

## Test

```bash
php artisan test
```

## Alur kerja tim

Lihat [docs/README.md](docs/README.md) untuk skema branch dan panduan langkah demi langkah per anggota.
