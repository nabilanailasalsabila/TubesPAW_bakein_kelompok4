# Alur Git Kelompok 4

Repo memakai tiga lapis branch supaya `main` selalu bersih dan siap dinilai.

```text
main                      hanya berisi versi yang sudah diperiksa bersama
  ▲  Pull Request rilis (setelah semua modul lolos di develop)
develop                   tempat mengumpulkan semua fitur dan mengujinya
  ▲  Pull Request per anggota
  ├── feature/abiyyu-akun
  ├── feature/galih-katalog
  ├── feature/nabila-pesanan
  └── feature/davina-pembayaran
```

## Aturan utama

1. **Tidak ada yang push langsung ke `main` atau `develop`.** Semua perubahan masuk lewat Pull Request.
2. Setiap anggota bekerja di branch `feature/...` miliknya dan hanya mengubah file modulnya sendiri (daftar file ada di panduan modul masing-masing).
3. File fondasi (model, migrasi, layout, `tokens.css`, `base.css`, `components.css`, `ui.js`, `RoleMiddleware`, `routes/web.php`, `routes/api.php`) diubah lewat branch `fix/fondasi-<topik>` setelah disepakati di grup.
4. Commit kecil dan sering. Satu langkah panduan sama dengan satu commit. Target nilai A: lebih dari 10 commit per anggota.
5. Pesan commit memakai pola `jenis(modul): keterangan`, contoh `feat(pesanan): form pesan custom cake`. Jenis yang dipakai: `feat`, `fix`, `style`, `test`, `docs`, `refactor`.

## Mengapa tidak bentrok

`routes/web.php` dan `routes/api.php` hanya memuat file per modul lewat `file_exists()`:

```php
foreach (['akun', 'katalog', 'pesanan', 'pembayaran'] as $modul) {
    $file = __DIR__."/web/{$modul}.php";
    if (file_exists($file)) {
        require $file;
    }
}
```

CSS juga dipisah per modul (`auth.css`, `katalog.css`, `pesanan.css`, `pembayaran.css`, dan seterusnya) dan dimuat otomatis oleh `resources/views/partials/styles.blade.php` hanya jika filenya ada. Tautan ke modul lain memakai helper `safe_route()` yang menghasilkan `#` selama modul tersebut belum digabung. Dengan begitu tiap orang menulis di file yang berbeda dan aplikasi tetap bisa dijalankan walau modul teman belum masuk.

## Urutan penggabungan ke develop

| Urutan | Branch | Alasan |
|---|---|---|
| 1 | `feature/abiyyu-akun` | Seeder akun dipakai semua modul dan semua test |
| 2 | `feature/galih-katalog` | Rasa, ukuran, dan produk dipakai Pesanan dan Kasir |
| 3 | `feature/nabila-pesanan` | `OrderPolicy` dipakai Pembayaran |
| 4 | `feature/davina-pembayaran` | Memakai pesanan dan policy |

Semua anggota boleh mulai bersamaan. Urutan di atas hanya untuk urutan merge Pull Request. Setelah sebuah modul masuk `develop`, anggota lain menarik perubahan itu ke branch masing-masing:

```bash
git checkout develop
git pull origin develop
git checkout feature/nama-modul
git merge develop
```

## Checklist review Pull Request ke develop

Reviewer (anggota lain) memeriksa:

- [ ] `php artisan test` lulus semua.
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa galat.
- [ ] Halaman modul bisa dibuka di desktop dan mode HP (lebar 390 px) tanpa geser ke samping.
- [ ] Tidak ada em-dash, `alert()`, `confirm()`, CDN, Tailwind, Bootstrap, React, atau Vue.
- [ ] Hanya file milik modul tersebut yang berubah (lihat tab **Files changed**).
- [ ] Teks tampilan memakai Bahasa Indonesia yang wajar.

## Rilis ke main

Setelah keempat modul masuk `develop` dan diperiksa bersama:

1. Satu orang membuat Pull Request `develop` ke `main` dengan judul `Rilis Bake In v1.0`.
2. Semua anggota mencoba alur lengkap di `develop`: daftar, pesan kue, bayar QRIS, approve, produksi, lacak, kasir POS, laporan, ekspor CSV.
3. Jika lolos, Pull Request di-merge. `main` sekarang berisi versi final untuk dinilai.

## Melindungi branch di GitHub

Pemilik repo membuka **Settings > Branches > Add branch ruleset** untuk `main` dan `develop`, lalu aktifkan:

- Require a pull request before merging (minimal 1 approval).
- Block force pushes.
