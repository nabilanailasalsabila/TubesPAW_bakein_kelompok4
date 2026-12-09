# Modul 3: Pesanan, Approval, Produksi, dan Lacak

**Pemilik:** Nabila Naila Salsabila (109062500152)  
**Branch kerja:** `feature/nabila-pesanan`  
**Jumlah langkah:** 15 commit

Panduan ini membangun ulang modul milikmu langkah demi langkah sampai hasilnya sama persis dengan web Bake In yang sudah jadi. Satu langkah sama dengan satu commit. Kerjakan berurutan, jalankan bagian **Cek** di setiap langkah, lalu commit dengan pesan yang sudah disediakan.

> Penting: commit harus dibuat dari laptop dan akun GitHub kamu sendiri. Penilaian Git dihitung per anggota dari riwayat commit, jadi jangan minta teman meng-commit untukmu.

## 1. Cakupan modul

**Use case APSI yang kamu kerjakan:**

- Memesan Custom Cake: mengisi nama dan nomor HP, memilih rasa dan ukuran, mengisi ucapan kue dan jadwal diambil
- Melacak Status Pesanan (halaman publik kode + nomor WA)
- Menyetujui Pesanan: melihat detail lalu approve atau tolak
- Memperbarui Produksi: mengubah status pesanan berurutan
- Kelola pilihan rasa dan ukuran custom cake

**CRUD utama:** Pesanan (tabel `orders` + `order_items`): pelanggan membuat, melihat riwayat dan detail, mengubah (selama belum bayar), membatalkan. Admin bisa menghapus. Setiap perubahan status dicatat di `status_logs`. Ditambah CRUD rasa dan ukuran yang menjadi pilihan di form pesan.

**REST API GET (JSON):**

- `GET /api/v1/orders` daftar pesanan (pelanggan hanya miliknya, staf semua)
- `GET /api/v1/orders/{kode}` detail pesanan (403 jika milik orang lain)
- `GET /api/v1/orders/{kode}/status-logs` riwayat status

**File milikmu** (hanya file ini yang kamu buat atau ubah):

````text
tests/Feature/Pesanan/RasaUkuranCrudTest.php
app/Http/Controllers/Api/Pesanan/OrderApiController.php
app/Http/Controllers/Pesanan/LacakController.php
app/Http/Controllers/Pesanan/PesanController.php
app/Http/Controllers/Pesanan/PesananAdminController.php
app/Http/Controllers/Pesanan/PesananController.php
app/Http/Controllers/Pesanan/ProduksiController.php
app/Http/Controllers/Pesanan/RasaController.php
app/Http/Controllers/Pesanan/UkuranController.php
app/Http/Requests/Pesanan/CakeSizeRequest.php
app/Http/Requests/Pesanan/FlavorRequest.php
app/Http/Requests/Pesanan/LacakRequest.php
app/Http/Requests/Pesanan/RejectOrderRequest.php
app/Http/Requests/Pesanan/StoreOrderRequest.php
app/Http/Requests/Pesanan/UpdateOrderRequest.php
app/Http/Requests/Pesanan/UpdateStatusRequest.php
app/Http/Resources/OrderResource.php
app/Http/Resources/StatusLogResource.php
app/Policies/OrderPolicy.php
database/seeders/PesananSeeder.php
public/css/pesanan.css
public/css/produksi.css
public/js/pesanan.js
resources/views/pesanan/_timeline.blade.php
resources/views/pesanan/admin/index.blade.php
resources/views/pesanan/admin/show.blade.php
resources/views/pesanan/form.blade.php
resources/views/pesanan/index.blade.php
resources/views/pesanan/lacak.blade.php
resources/views/pesanan/produksi.blade.php
resources/views/pesanan/rasa/form.blade.php
resources/views/pesanan/rasa/index.blade.php
resources/views/pesanan/show.blade.php
resources/views/pesanan/ukuran/form.blade.php
resources/views/pesanan/ukuran/index.blade.php
routes/api/pesanan.php
routes/web/pesanan.php
tests/Feature/Pesanan/ApprovalTest.php
tests/Feature/Pesanan/LacakTest.php
tests/Feature/Pesanan/OrderCrudTest.php
tests/Feature/Pesanan/OrderIdorTest.php
tests/Feature/Pesanan/OrderTestHelpers.php
````

**File fondasi** (milik tim, sudah ada di `develop`) seperti model, migrasi, layout, `tokens.css`, `base.css`, `components.css`, `ui.js`, dan `RoleMiddleware` **jangan diubah sendiri**. Jika butuh perubahan, diskusikan di grup lalu satu orang membuat branch `fix/fondasi-...` agar tidak bentrok.

## 2. Persiapan (sekali saja)

1. Pasang Laragon (PHP 8.3, MySQL) dan Composer. Buat database kosong bernama `db_bakein` lewat HeidiSQL atau menu Database di Laragon.
2. Clone repo dan masuk ke foldernya:

````bash
git clone https://github.com/nabilanailasalsabila/TubesPAW_bakein_kelompok4.git
cd TubesPAW_bakein_kelompok4
````

3. Atur identitas Git dengan nama dan email akun GitHub kamu sendiri:

````bash
git config user.name "Nama Lengkap Kamu"
git config user.email "email-github-kamu@contoh.com"
````

4. Pasang dependensi dan siapkan aplikasi:

````bash
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
````

Pengguna Git Bash atau macOS memakai `cp .env.example .env` sebagai pengganti `copy`.

5. Buat branch kerja dari `develop` yang terbaru:

````bash
git checkout develop
git pull origin develop
git checkout -b feature/nabila-pesanan
````

## 3. Ketergantungan dengan modul lain

Modul ini memakai data atau fitur dari modul Akun (Abiyyu), Katalog (Galih). Kamu tetap boleh mulai mengerjakan langkah awal kapan saja. Sebelum menjalankan **Cek** yang membutuhkan data modul tersebut, pastikan modul itu sudah digabung ke `develop`, lalu tarik ke branch kamu:

````bash
git checkout develop
git pull origin develop
git checkout feature/nabila-pesanan
git merge develop
````

## 4. Langkah pengerjaan

Pola setiap langkah:

````bash
# 1. buat atau ubah file sesuai langkah
# 2. jalankan perintah Cek
# 3. simpan ke Git
git add <daftar file langkah ini>
git commit -m "<pesan commit langkah ini>"
git push -u origin feature/nabila-pesanan
````

### Langkah 1: OrderPolicy

**Pesan commit:** `feat(pesanan): policy anti IDOR untuk pesanan`

Inti proteksi data: pelanggan hanya boleh melihat, mengubah, membatalkan, dan membayar pesanan miliknya. Admin dan kasir boleh melihat semua dan menyetujui pesanan yang menunggu verifikasi. Laravel menemukan policy ini otomatis karena namanya `OrderPolicy` untuk model `Order`. Modul Pembayaran (Davina) juga memakai policy ini.

**`app/Policies/OrderPolicy.php`**

````php
<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Proteksi anti-IDOR: pelanggan hanya boleh mengakses pesanan miliknya.
 * Pemilik: Nabila Naila Salsabila
 */
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isInternal() || ($order->user_id !== null && $order->user_id === $user->id);
    }

    public function update(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->isEditableByCustomer();
    }

    public function cancel(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }

    public function pay(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === 'menunggu_pembayaran';
    }

    public function approve(User $user, Order $order): bool
    {
        return $user->isInternal() && $order->status === 'menunggu_verifikasi';
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->role === 'admin';
    }
}
````

**Cek:**

````bash
php artisan tinker --execute "echo Gate::getPolicyFor(App\Models\Order::class)::class;"
````

Hasil yang diharapkan: `App\Policies\OrderPolicy`.

**Commit:**

````bash
git add app/Policies/OrderPolicy.php
git commit -m "feat(pesanan): policy anti IDOR untuk pesanan"
git push
````

### Langkah 2: CRUD rasa

**Pesan commit:** `feat(pesanan): CRUD rasa kue`

Rasa adalah pilihan di form pesan custom cake, lengkap dengan harga tambahan dan warna penanda (validasi format `#RRGGBB`). Rasa yang sudah dipakai di pesanan tidak bisa dihapus, cukup dinonaktifkan agar riwayat pesanan tetap utuh.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\RasaController;
use Illuminate\Support\Facades\Route;

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
});
````

**`app/Http/Requests/Pesanan/FlavorRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlavorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('flavors', 'name')->ignore($this->route('rasa'))],
            'description' => ['nullable', 'string', 'max:160'],
            'extra_price' => ['required', 'integer', 'min:0', 'max:1000000'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Rasa dengan nama ini sudah ada.',
            'color.regex' => 'Pilih warna dari pemilih warna.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'extra_price' => $this->extra_price !== null ? (int) preg_replace('/\D/', '', (string) $this->extra_price) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
````

**`app/Http/Controllers/Pesanan/RasaController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\FlavorRequest;
use App\Models\Flavor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD Rasa kue. Pemilik: Nabila Naila Salsabila
 */
class RasaController extends Controller
{
    public function index(): View
    {
        return view('pesanan.rasa.index', ['flavors' => Flavor::withCount('orderItems')->orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('pesanan.rasa.form', ['flavor' => new Flavor(['color' => '#8b5e3c', 'is_active' => true, 'extra_price' => 0])]);
    }

    public function store(FlavorRequest $request): RedirectResponse
    {
        Flavor::create($request->validated());

        return redirect()->route('rasa.index')->with('success', 'Rasa baru berhasil ditambahkan.');
    }

    public function show(Flavor $rasa): RedirectResponse
    {
        return redirect()->route('rasa.edit', $rasa);
    }

    public function edit(Flavor $rasa): View
    {
        return view('pesanan.rasa.form', ['flavor' => $rasa]);
    }

    public function update(FlavorRequest $request, Flavor $rasa): RedirectResponse
    {
        $rasa->update($request->validated());

        return redirect()->route('rasa.index')->with('success', 'Rasa berhasil diperbarui.');
    }

    public function destroy(Flavor $rasa): RedirectResponse
    {
        if ($rasa->orderItems()->exists()) {
            return back()->with('error', 'Rasa ini sudah dipakai di pesanan. Nonaktifkan saja agar tidak muncul di form pesan.');
        }

        $rasa->delete();

        return redirect()->route('rasa.index')->with('success', 'Rasa berhasil dihapus.');
    }
}
````

**`resources/views/pesanan/rasa/index.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Rasa Kue')
@section('page_title', 'Rasa Kue')
@section('page_subtitle', 'Pilihan rasa di form pesan custom cake')

@section('content')
<div class="content-head">
    <div><h2>Daftar rasa</h2><p>Rasa aktif tampil di form pemesanan pelanggan.</p></div>
    <a href="{{ route('rasa.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah rasa</a>
</div>
<div class="card">
    @if ($flavors->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="palette" class="icon-lg"/></span><h3>Belum ada rasa</h3><p>Tambahkan rasa agar pelanggan bisa memesan.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Rasa</th><th>Tambahan harga</th><th>Dipakai</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($flavors as $flavor)
                    <tr>
                        <td><div class="product-cell"><span class="dot" style="width:28px;height:28px;background: {{ $flavor->color }}"></span><div><strong>{{ $flavor->name }}</strong><span>{{ $flavor->description }}</span></div></div></td>
                        <td class="money">{{ $flavor->extra_price ? '+'.rupiah($flavor->extra_price) : 'Tanpa tambahan' }}</td>
                        <td>{{ $flavor->order_items_count }} pesanan</td>
                        <td>@if ($flavor->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('rasa.edit', $flavor) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('rasa.destroy', $flavor) }}" data-confirm="Hapus rasa {{ $flavor->name }}?" data-confirm-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $flavor->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">{{ $flavors->links() }}</div>
    @endif
</div>
@endsection
````

**`resources/views/pesanan/rasa/form.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', $flavor->exists ? 'Ubah Rasa' : 'Tambah Rasa')
@section('page_title', 'Rasa Kue')
@section('page_subtitle', $flavor->exists ? 'Ubah '.$flavor->name : 'Tambah rasa baru')

@section('content')
<a href="{{ route('rasa.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar rasa</a>
<form method="POST" action="{{ $flavor->exists ? route('rasa.update', $flavor) : route('rasa.store') }}" class="card form-card">
    @csrf
    @if ($flavor->exists) @method('PUT') @endif
    <div class="card-head"><h2>{{ $flavor->exists ? 'Ubah rasa' : 'Tambah rasa' }}</h2></div>
    <div class="card-body form">
        <div class="grid-2">
            <div class="field @error('name') has-error @enderror">
                <label class="label" for="name">Nama rasa</label>
                <input class="input" id="name" name="name" value="{{ old('name', $flavor->name) }}" required maxlength="80" placeholder="Contoh: Red Velvet">
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('extra_price') has-error @enderror">
                <label class="label" for="extra_price">Tambahan harga</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="extra_price" name="extra_price" value="{{ old('extra_price', $flavor->extra_price) }}" min="0" step="1000" required inputmode="numeric"></div>
                @error('extra_price')<p class="error">{{ $message }}</p>@else<p class="help">Isi 0 jika tidak ada tambahan biaya.</p>@enderror
            </div>
        </div>
        <div class="field @error('description') has-error @enderror">
            <label class="label" for="description">Deskripsi singkat <span class="opt">(opsional)</span></label>
            <input class="input" id="description" name="description" value="{{ old('description', $flavor->description) }}" maxlength="160" placeholder="Contoh: Lembut dengan cream cheese">
            @error('description')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="grid-2">
            <div class="field @error('color') has-error @enderror">
                <label class="label" for="color">Warna penanda</label>
                <input class="color-input" type="color" id="color" name="color" value="{{ old('color', $flavor->color) }}">
                @error('color')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <span class="label">Status</span>
                <input type="hidden" name="is_active" value="0">
                <label class="check" style="min-height:46px"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flavor->is_active))> Tampilkan di form pemesanan</label>
            </div>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('rasa.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
    </div>
</form>
@endsection
````

**Cek:**

````bash
php artisan route:list --name=rasa
````

Hasil yang diharapkan: Masuk sebagai admin, buka `/dashboard/rasa`. Daftar masih kosong sampai seeder di langkah 4.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Requests/Pesanan/FlavorRequest.php app/Http/Controllers/Pesanan/RasaController.php resources/views/pesanan/rasa/index.blade.php resources/views/pesanan/rasa/form.blade.php
git commit -m "feat(pesanan): CRUD rasa kue"
git push
````

### Langkah 3: CRUD ukuran

**Pesan commit:** `feat(pesanan): CRUD ukuran kue`

Ukuran menyimpan diameter, jumlah porsi, dan harga dasar yang dipakai untuk menghitung total pesanan. Diameter tidak boleh ganda, dan ukuran yang sudah dipakai pesanan tidak bisa dihapus.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**`app/Http/Requests/Pesanan/CakeSizeRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CakeSizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'diameter_cm' => ['required', 'integer', 'min:10', 'max:60', Rule::unique('cake_sizes', 'diameter_cm')->ignore($this->route('ukuran'))],
            'portions' => ['required', 'integer', 'min:1', 'max:200'],
            'price' => ['required', 'integer', 'min:10000', 'max:20000000'],
            'is_popular' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['diameter_cm.unique' => 'Ukuran dengan diameter ini sudah ada.'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => $this->price !== null ? (int) preg_replace('/\D/', '', (string) $this->price) : null,
            'is_popular' => $this->boolean('is_popular'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
````

**`app/Http/Controllers/Pesanan/UkuranController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\CakeSizeRequest;
use App\Models\CakeSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD Ukuran kue. Pemilik: Nabila Naila Salsabila
 */
class UkuranController extends Controller
{
    public function index(): View
    {
        return view('pesanan.ukuran.index', ['sizes' => CakeSize::withCount('orderItems')->orderBy('diameter_cm')->paginate(10)]);
    }

    public function create(): View
    {
        return view('pesanan.ukuran.form', ['size' => new CakeSize(['is_active' => true])]);
    }

    public function store(CakeSizeRequest $request): RedirectResponse
    {
        CakeSize::create($request->validated());

        return redirect()->route('ukuran.index')->with('success', 'Ukuran baru berhasil ditambahkan.');
    }

    public function show(CakeSize $ukuran): RedirectResponse
    {
        return redirect()->route('ukuran.edit', $ukuran);
    }

    public function edit(CakeSize $ukuran): View
    {
        return view('pesanan.ukuran.form', ['size' => $ukuran]);
    }

    public function update(CakeSizeRequest $request, CakeSize $ukuran): RedirectResponse
    {
        $ukuran->update($request->validated());

        return redirect()->route('ukuran.index')->with('success', 'Ukuran berhasil diperbarui.');
    }

    public function destroy(CakeSize $ukuran): RedirectResponse
    {
        if ($ukuran->orderItems()->exists()) {
            return back()->with('error', 'Ukuran ini sudah dipakai di pesanan. Nonaktifkan saja agar tidak muncul di form pesan.');
        }

        $ukuran->delete();

        return redirect()->route('ukuran.index')->with('success', 'Ukuran berhasil dihapus.');
    }
}
````

**`resources/views/pesanan/ukuran/index.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Ukuran Kue')
@section('page_title', 'Ukuran Kue')
@section('page_subtitle', 'Pilihan ukuran dan harga dasar custom cake')

@section('content')
<div class="content-head">
    <div><h2>Daftar ukuran</h2><p>Harga custom cake dihitung dari harga ukuran ditambah tambahan harga rasa.</p></div>
    <a href="{{ route('ukuran.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah ukuran</a>
</div>
<div class="card">
    @if ($sizes->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="ruler" class="icon-lg"/></span><h3>Belum ada ukuran</h3><p>Tambahkan ukuran agar pelanggan bisa memesan.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Diameter</th><th>Porsi</th><th>Harga dasar</th><th>Dipakai</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($sizes as $size)
                    <tr>
                        <td><strong>{{ $size->diameter_cm }} cm</strong> @if ($size->is_popular)<span class="badge badge-amber">Paling laris</span>@endif</td>
                        <td>{{ $size->portions }} porsi</td>
                        <td class="money">{{ rupiah($size->price) }}</td>
                        <td>{{ $size->order_items_count }} pesanan</td>
                        <td>@if ($size->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('ukuran.edit', $size) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('ukuran.destroy', $size) }}" data-confirm="Hapus ukuran {{ $size->diameter_cm }} cm?" data-confirm-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus ukuran {{ $size->diameter_cm }} cm"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">{{ $sizes->links() }}</div>
    @endif
</div>
@endsection
````

**`resources/views/pesanan/ukuran/form.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', $size->exists ? 'Ubah Ukuran' : 'Tambah Ukuran')
@section('page_title', 'Ukuran Kue')
@section('page_subtitle', $size->exists ? 'Ubah ukuran '.$size->diameter_cm.' cm' : 'Tambah ukuran baru')

@section('content')
<a href="{{ route('ukuran.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar ukuran</a>
<form method="POST" action="{{ $size->exists ? route('ukuran.update', $size) : route('ukuran.store') }}" class="card form-card">
    @csrf
    @if ($size->exists) @method('PUT') @endif
    <div class="card-head"><h2>{{ $size->exists ? 'Ubah ukuran' : 'Tambah ukuran' }}</h2></div>
    <div class="card-body form">
        <div class="grid-3">
            <div class="field @error('diameter_cm') has-error @enderror">
                <label class="label" for="diameter_cm">Diameter (cm)</label>
                <input class="input" type="number" id="diameter_cm" name="diameter_cm" value="{{ old('diameter_cm', $size->diameter_cm) }}" min="10" max="60" required inputmode="numeric">
                @error('diameter_cm')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('portions') has-error @enderror">
                <label class="label" for="portions">Jumlah porsi</label>
                <input class="input" type="number" id="portions" name="portions" value="{{ old('portions', $size->portions) }}" min="1" max="200" required inputmode="numeric">
                @error('portions')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('price') has-error @enderror">
                <label class="label" for="price">Harga dasar</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="price" name="price" value="{{ old('price', $size->price) }}" min="10000" step="5000" required inputmode="numeric"></div>
                @error('price')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid-2">
            <div class="field">
                <input type="hidden" name="is_popular" value="0">
                <label class="check"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $size->is_popular))> Tandai sebagai paling laris</label>
            </div>
            <div class="field">
                <input type="hidden" name="is_active" value="0">
                <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $size->is_active))> Tampilkan di form pemesanan</label>
            </div>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('ukuran.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
    </div>
</form>
@endsection
````

**Cek:**

````bash
php artisan route:list --name=ukuran
````

Hasil yang diharapkan: Halaman `/dashboard/ukuran` tampil.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Requests/Pesanan/CakeSizeRequest.php app/Http/Controllers/Pesanan/UkuranController.php resources/views/pesanan/ukuran/index.blade.php resources/views/pesanan/ukuran/form.blade.php
git commit -m "feat(pesanan): CRUD ukuran kue"
git push
````

### Langkah 4: Seeder pesanan

**Pesan commit:** `feat(pesanan): seeder rasa, ukuran, dan pesanan contoh`

Mengisi 4 rasa dan 3 ukuran sesuai laporan APSI, lalu membuat 5 pesanan online di berbagai status beserta log statusnya, ditambah transaksi kasir 7 hari terakhir. Bagian yang butuh metode bayar otomatis dilewati jika modul Pembayaran belum digabung.

**`database/seeders/PesananSeeder.php`**

````php
<?php

namespace Database\Seeders;

use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // Master data rasa dan ukuran custom cake (CRUD milik modul Pesanan).
        $flavors = [
            ['Belgian Chocolate', 'Cokelat pekat dan lembut', 0, '#6b3b26'],
            ['Vanilla Berry', 'Ringan dan segar', 15000, '#e8a0b4'],
            ['Red Velvet', 'Lembut dengan cream cheese', 20000, '#b4372b'],
            ['Earl Grey', 'Harum teh, manisnya pas', 25000, '#9aa77c'],
        ];
        foreach ($flavors as [$name, $desc, $extra, $color]) {
            Flavor::updateOrCreate(['name' => $name], ['description' => $desc, 'extra_price' => $extra, 'color' => $color, 'is_active' => true]);
        }

        $sizes = [[18, 8, 350000, false], [20, 12, 450000, true], [22, 16, 550000, false]];
        foreach ($sizes as [$d, $p, $price, $popular]) {
            CakeSize::updateOrCreate(['diameter_cm' => $d], ['portions' => $p, 'price' => $price, 'is_popular' => $popular, 'is_active' => true]);
        }

        if (Order::count() > 0) {
            return;
        }

        $kasir = User::where('role', 'kasir')->first();
        $qris = PaymentMethod::where('type', 'qris')->first();
        $bca = PaymentMethod::where('name', 'Transfer BCA')->first();
        $tunai = PaymentMethod::where('type', 'tunai')->first();

        // Pesanan custom cake online dengan status yang berbeda-beda.
        $online = [
            ['nadia@contoh.id', 'Sage Garden', 'Belgian Chocolate', 20, 'Happy 27th, Ara', 2, 'menunggu_verifikasi', $bca],
            ['amanda@contoh.id', 'Pink Drip Birthday', 'Vanilla Berry', 18, 'Selamat Ulang Tahun Mama', 3, 'diproses', $qris],
            ['raka@contoh.id', 'Choco Bloom', 'Red Velvet', 22, 'Congrats Dimas', 1, 'siap_diambil', $bca],
            ['nadia@contoh.id', 'Minimalis Putih', 'Earl Grey', 18, 'Happy Anniversary', 5, 'selesai', $qris],
            ['amanda@contoh.id', 'Sage Garden', 'Earl Grey', 20, 'Barakallah Hafiz', 4, 'menunggu_pembayaran', null],
        ];

        $flow = ['menunggu_pembayaran', 'menunggu_verifikasi', 'disetujui', 'diproses', 'siap_diambil', 'selesai'];

        foreach ($online as $i => [$email, $design, $flavorName, $diameter, $text, $pickupInDays, $status, $method]) {
            $user = User::where('email', $email)->first();
            $product = Product::where('name', $design)->first();
            $flavor = Flavor::where('name', $flavorName)->first();
            $size = CakeSize::where('diameter_cm', $diameter)->first();
            $price = $size->price + $flavor->extra_price;
            $createdAt = Carbon::now()->subDays(6 - $i)->setTime(9 + $i, 15);

            $order = Order::create([
                'channel' => 'online',
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'customer_phone' => $user->phone,
                'pickup_at' => Carbon::now()->addDays($pickupInDays)->setTime(16, 0),
                'subtotal' => $price,
                'total' => $price,
                'status' => 'menunggu_pembayaran',
            ]);
            $order->forceFill(['created_at' => $createdAt])->save();
            $order->items()->create([
                'product_id' => $product->id,
                'flavor_id' => $flavor->id,
                'cake_size_id' => $size->id,
                'item_name' => 'Custom Cake '.$design,
                'qty' => 1,
                'unit_price' => $price,
                'subtotal' => $price,
                'cake_text' => $text,
                'decoration_notes' => 'Dominan warna lembut, tanpa fondant.',
            ]);
            $order->statusLogs()->create(['to_status' => 'menunggu_pembayaran', 'changed_by' => $user->id, 'note' => 'Pesanan dibuat oleh pelanggan.']);

            $target = array_search($status, $flow, true);
            for ($step = 1; $step <= $target; $step++) {
                $next = $flow[$step];
                if ($next === 'menunggu_verifikasi' && $method) {
                    $order->payments()->create([
                        'payment_method_id' => $method->id,
                        'amount' => $order->total,
                        'status' => $target > 1 ? 'terverifikasi' : 'menunggu',
                        'verified_by' => $target > 1 ? $kasir->id : null,
                        'verified_at' => $target > 1 ? now() : null,
                    ]);
                }
                $order->changeStatus($next, $next === 'menunggu_verifikasi' ? $user : $kasir, $next === 'menunggu_verifikasi' ? 'Bukti pembayaran diunggah.' : null);
            }
        }

        // Transaksi POS tujuh hari terakhir untuk grafik dan laporan.
        // Butuh metode bayar dari Modul Pembayaran; dilewati bila modul itu belum digabung.
        if (! $tunai || ! $qris) {
            return;
        }

        $posProducts = Product::where('is_custom_design', false)->get();
        for ($day = 6; $day >= 0; $day--) {
            $count = 2 + (($day * 3) % 4);
            for ($n = 0; $n < $count; $n++) {
                $picked = $posProducts->shuffle()->take(2);
                $subtotal = 0;
                $items = [];
                foreach ($picked as $p) {
                    $qty = 1 + ($n % 2);
                    $subtotal += $p->price * $qty;
                    $items[] = ['product_id' => $p->id, 'item_name' => $p->name, 'qty' => $qty, 'unit_price' => $p->price, 'subtotal' => $p->price * $qty];
                }
                $tax = (int) round($subtotal * 0.1);
                $total = $subtotal + $tax;
                $order = Order::create([
                    'channel' => 'pos',
                    'cashier_id' => $kasir->id,
                    'customer_name' => 'Pelanggan Outlet',
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total,
                    'status' => 'selesai',
                ]);
                $order->forceFill(['created_at' => Carbon::now()->subDays($day)->setTime(10 + $n, 5 * $n)])->save();
                $order->items()->createMany($items);
                $method = $n % 2 === 0 ? $tunai : $qris;
                $cash = $method->type === 'tunai' ? (int) (ceil($total / 50000) * 50000) : $total;
                $order->payments()->create([
                    'payment_method_id' => $method->id,
                    'amount' => $total,
                    'cash_received' => $cash,
                    'change_amount' => $cash - $total,
                    'status' => 'terverifikasi',
                    'verified_by' => $kasir->id,
                    'verified_at' => $order->created_at,
                ]);
                $order->statusLogs()->create(['to_status' => 'selesai', 'changed_by' => $kasir->id, 'note' => 'Transaksi kasir POS.']);
            }
        }
    }
}
````

**Cek:**

````bash
php artisan migrate:fresh --seed
php artisan tinker --execute "echo App\Models\Flavor::count();"
````

Hasil yang diharapkan: Angka `4` muncul.

**Commit:**

````bash
git add database/seeders/PesananSeeder.php
git commit -m "feat(pesanan): seeder rasa, ukuran, dan pesanan contoh"
git push
````

### Langkah 5: FormRequest pesanan

**Pesan commit:** `feat(pesanan): validasi form pesan custom cake`

Sesuai use case APSI: nama (tidak boleh email) dan nomor WA, rasa dan ukuran wajib aktif, tulisan kue maksimal 40 karakter, gambar referensi maksimal 2 MB, jadwal ambil minimal 2 hari dan maksimal 60 hari ke depan pada jam 08.00 sampai 21.00. `UpdateOrderRequest` memakai policy `update` di `authorize()`.

**`app/Http/Requests/Pesanan/StoreOrderRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form "Memesan Custom Cake" (include: nama & no HP, rasa & ukuran, ucapan & jadwal).
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pelanggan';
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'customer_phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('is_custom_design', true)->where('is_active', true)->whereNull('deleted_at')],
            'flavor_id' => ['required', 'integer', Rule::exists('flavors', 'id')->where('is_active', true)],
            'cake_size_id' => ['required', 'integer', Rule::exists('cake_sizes', 'id')->where('is_active', true)],
            'cake_text' => ['nullable', 'string', 'max:40'],
            'pickup_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now()->addDays(2)->toDateString(), 'before_or_equal:'.now()->addDays(60)->toDateString()],
            'pickup_time' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:21:00'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'decoration_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.not_regex' => 'Nama pemesan tidak boleh diisi alamat email.',
            'customer_name.regex' => 'Nama pemesan hanya boleh berisi huruf dan spasi.',
            'customer_phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62, contoh 081234567890.',
            'pickup_date.after_or_equal' => 'Jadwal ambil paling cepat 2 hari dari hari ini, yaitu '.now()->addDays(2)->locale('id')->translatedFormat('j F Y').'.',
            'pickup_date.before_or_equal' => 'Jadwal ambil paling lambat 60 hari dari hari ini.',
            'pickup_time.after_or_equal' => 'Jam ambil mulai pukul 08.00.',
            'pickup_time.before_or_equal' => 'Jam ambil paling lambat pukul 21.00.',
            'flavor_id.required' => 'Pilih salah satu rasa kue.',
            'cake_size_id.required' => 'Pilih salah satu ukuran kue.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->customer_name),
            'customer_phone' => preg_replace('/[\s-]/', '', (string) $this->customer_phone),
        ]);
    }
}
````

**`app/Http/Requests/Pesanan/UpdateOrderRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

class UpdateOrderRequest extends StoreOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return parent::rules() + ['remove_reference' => ['boolean']];
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Pesanan/StoreOrderRequest.php
````

Hasil yang diharapkan: Tidak ada galat sintaks.

**Commit:**

````bash
git add app/Http/Requests/Pesanan/StoreOrderRequest.php app/Http/Requests/Pesanan/UpdateOrderRequest.php
git commit -m "feat(pesanan): validasi form pesan custom cake"
git push
````

### Langkah 6: Form pesan (use case Memesan Custom Cake)

**Pesan commit:** `feat(pesanan): form pesan custom cake dengan harga otomatis`

Harga dihitung di server (harga ukuran + tambahan rasa), bukan dari input browser. Penyimpanan memakai `DB::transaction` agar pesanan, item, dan log status tersimpan bersamaan. `pesanan.js` hanya menampilkan ringkasan harga secara langsung.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');
});

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**`app/Http/Controllers/Pesanan/PesanController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\StoreOrderRequest;
use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Use case APSI "Memesan Custom Cake". Pemilik: Nabila Naila Salsabila
 */
class PesanController extends Controller
{
    public function create(Request $request): View
    {
        return view('pesanan.form', $this->formData($request) + [
            'order' => new Order([
                'customer_name' => $request->user()->name,
                'customer_phone' => $request->user()->phone,
            ]),
            'item' => null,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = DB::transaction(function () use ($request) {
            $flavor = Flavor::findOrFail($request->integer('flavor_id'));
            $size = CakeSize::findOrFail($request->integer('cake_size_id'));
            $product = $request->filled('product_id') ? Product::find($request->integer('product_id')) : null;
            $price = $size->price + $flavor->extra_price;

            $order = Order::create([
                'channel' => 'online',
                'user_id' => $request->user()->id,
                'customer_name' => $request->input('customer_name'),
                'customer_phone' => $request->input('customer_phone'),
                'pickup_at' => Carbon::parse($request->input('pickup_date').' '.$request->input('pickup_time')),
                'subtotal' => $price,
                'total' => $price,
                'status' => 'menunggu_pembayaran',
            ]);

            $order->items()->create([
                'product_id' => $product?->id,
                'flavor_id' => $flavor->id,
                'cake_size_id' => $size->id,
                'item_name' => 'Custom Cake '.($product?->name ?? 'Desain Bebas'),
                'qty' => 1,
                'unit_price' => $price,
                'subtotal' => $price,
                'cake_text' => $request->input('cake_text'),
                'decoration_notes' => $request->input('decoration_notes'),
                'reference_image' => $request->hasFile('reference_image') ? $request->file('reference_image')->store('referensi', 'public') : null,
            ]);

            $order->statusLogs()->create([
                'to_status' => 'menunggu_pembayaran',
                'changed_by' => $request->user()->id,
                'note' => 'Pesanan dibuat oleh pelanggan.',
            ]);

            return $order;
        });

        $next = \Illuminate\Support\Facades\Route::has('pembayaran.create')
            ? route('pembayaran.create', $order)
            : route('pesanan.show', $order);

        return redirect($next)->with('success', 'Pesanan '.$order->code.' tersimpan. Lanjutkan pembayaran agar pesanan bisa diproses.');
    }

    /**
     * Data pilihan untuk form pesan dan form ubah pesanan.
     */
    public static function formData(Request $request): array
    {
        $designs = Product::active()->where('is_custom_design', true)->orderBy('name')->get();

        return [
            'designs' => $designs,
            'selectedDesign' => $request->filled('desain') ? $designs->firstWhere('slug', $request->input('desain')) : null,
            'flavors' => Flavor::where('is_active', true)->orderBy('extra_price')->get(),
            'sizes' => CakeSize::where('is_active', true)->orderBy('diameter_cm')->get(),
            'minDate' => now()->addDays(2)->toDateString(),
            'maxDate' => now()->addDays(60)->toDateString(),
        ];
    }
}
````

**`resources/views/pesanan/form.blade.php`**

````blade
{{-- Form pesan custom cake (tambah dan ubah). Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@php $editing = $order->exists; @endphp
@section('title', $editing ? 'Ubah Pesanan '.$order->code : 'Pesan Custom Cake')

@section('content')
<section class="page">
    <div class="container">
        @if ($editing)
            <a href="{{ route('pesanan.show', $order) }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke detail pesanan</a>
        @endif
        <div class="page-head">
            <span class="eyebrow">{{ $editing ? 'Pesanan '.$order->code : 'Custom cake' }}</span>
            <h1 class="display">{{ $editing ? 'Ubah detail pesanan' : 'Buat kue versimu' }}</h1>
            <p class="muted">Pilih rasa dan ukuran, tulis ucapan, lalu tentukan jadwal ambil. Harga dihitung otomatis.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div>Ada {{ $errors->count() }} isian yang perlu diperbaiki. Cek kembali bagian yang ditandai merah.</div></div>
        @endif

        <form method="POST" action="{{ $editing ? route('pesanan.update', $order) : route('pesan.store') }}" enctype="multipart/form-data" class="order-layout" data-order-form novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="stack" style="--gap: var(--sp-5)">
                {{-- 1. Desain --}}
                <fieldset class="card card-pad order-step">
                    <legend><span class="step-no">1</span> Desain dasar <span class="opt">(opsional)</span></legend>
                    <p class="help">Pilih desain dari katalog atau biarkan "Desain bebas" lalu jelaskan di catatan dekorasi.</p>
                    @php $selectedProduct = old('product_id', $item?->product_id ?? $selectedDesign?->id); @endphp
                    <div class="choice-grid choice-grid-4 mt-4">
                        <label class="choice">
                            <input type="radio" name="product_id" value="" @checked(! $selectedProduct)>
                            <span class="choice-body"><x-icon name="sparkle"/><strong>Desain bebas</strong><span class="subtle xsmall">Sesuai catatanmu</span></span>
                        </label>
                        @foreach ($designs as $design)
                            <label class="choice">
                                <input type="radio" name="product_id" value="{{ $design->id }}" @checked((int) $selectedProduct === $design->id)>
                                <span class="choice-body">
                                    <span class="choice-art">@if ($design->imageUrl())<img src="{{ $design->imageUrl() }}" alt="">@else<x-cake-art :color="['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b'][$design->id % 5]" :seed="$design->id"/>@endif</span>
                                    <strong>{{ $design->name }}</strong>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('product_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                {{-- 2. Rasa dan ukuran --}}
                <fieldset class="card card-pad order-step @error('flavor_id') has-error @enderror">
                    <legend><span class="step-no">2</span> Pilih rasa</legend>
                    <div class="choice-grid mt-4">
                        @foreach ($flavors as $flavor)
                            <label class="choice">
                                <input type="radio" name="flavor_id" value="{{ $flavor->id }}" data-price="{{ $flavor->extra_price }}" data-label="{{ $flavor->name }}" required @checked((int) old('flavor_id', $item?->flavor_id) === $flavor->id)>
                                <span class="choice-body">
                                    <span class="swatch" style="background: {{ $flavor->color }}"></span>
                                    <strong>{{ $flavor->name }}</strong>
                                    <span class="subtle xsmall">{{ $flavor->extra_price ? '+'.rupiah($flavor->extra_price) : 'Tanpa biaya tambahan' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('flavor_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                <fieldset class="card card-pad order-step @error('cake_size_id') has-error @enderror">
                    <legend><span class="step-no">3</span> Pilih ukuran</legend>
                    <div class="choice-grid choice-grid-3 mt-4">
                        @foreach ($sizes as $size)
                            <label class="choice">
                                <input type="radio" name="cake_size_id" value="{{ $size->id }}" data-price="{{ $size->price }}" data-label="{{ $size->diameter_cm }} cm, {{ $size->portions }} porsi" required @checked((int) old('cake_size_id', $item?->cake_size_id) === $size->id)>
                                <span class="choice-body">
                                    @if ($size->is_popular)<span class="badge badge-amber choice-flag">Favorit</span>@endif
                                    <strong class="size-big">{{ $size->diameter_cm }} cm</strong>
                                    <span class="subtle xsmall">{{ $size->portions }} porsi</span>
                                    <span class="money">{{ rupiah($size->price) }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('cake_size_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                {{-- 4. Ucapan dan dekorasi --}}
                <fieldset class="card card-pad order-step form">
                    <legend><span class="step-no">4</span> Ucapan dan dekorasi</legend>
                    <div class="field @error('cake_text') has-error @enderror">
                        <label class="label" for="cake_text">Tulisan di atas kue <span class="opt">(opsional, maks. 40 karakter)</span></label>
                        <input class="input" id="cake_text" name="cake_text" maxlength="40" value="{{ old('cake_text', $item?->cake_text) }}" placeholder="Contoh: Selamat Ulang Tahun Nadia" data-counter="cake-text-count">
                        <p class="help"><span id="cake-text-count">0</span>/40 karakter</p>
                        @error('cake_text')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('decoration_notes') has-error @enderror">
                        <label class="label" for="decoration_notes">Catatan dekorasi <span class="opt">(opsional)</span></label>
                        <textarea class="textarea" id="decoration_notes" name="decoration_notes" maxlength="500" placeholder="Contoh: warna dominan pink pastel, tambahkan buah stroberi di pinggir">{{ old('decoration_notes', $item?->decoration_notes) }}</textarea>
                        @error('decoration_notes')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('reference_image') has-error @enderror">
                        <label class="label" for="reference_image">Gambar referensi <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
                        <div class="image-field">
                            <img id="reference-preview" src="{{ $item?->referenceUrl() }}" alt="Pratinjau gambar referensi" class="file-preview {{ $item?->referenceUrl() ? '' : 'hidden' }}">
                            <input class="input" type="file" id="reference_image" name="reference_image" accept="image/jpeg,image/png,image/webp" data-preview="reference-preview">
                        </div>
                        @if ($item?->reference_image)
                            <label class="check mt-2"><input type="checkbox" name="remove_reference" value="1"> Hapus gambar referensi saat ini</label>
                        @endif
                        @error('reference_image')<p class="error">{{ $message }}</p>@enderror
                    </div>
                </fieldset>

                {{-- 5. Jadwal dan data pemesan --}}
                <fieldset class="card card-pad order-step form">
                    <legend><span class="step-no">5</span> Jadwal ambil dan data pemesan</legend>
                    <div class="grid-2">
                        <div class="field @error('pickup_date') has-error @enderror">
                            <label class="label" for="pickup_date">Tanggal ambil</label>
                            <input class="input" type="date" id="pickup_date" name="pickup_date" min="{{ $minDate }}" max="{{ $maxDate }}" value="{{ old('pickup_date', $order->pickup_at?->toDateString()) }}" required>
                            @error('pickup_date')<p class="error">{{ $message }}</p>@else<p class="help">Paling cepat {{ tanggal($minDate, 'j F Y') }}.</p>@enderror
                        </div>
                        <div class="field @error('pickup_time') has-error @enderror">
                            <label class="label" for="pickup_time">Jam ambil</label>
                            <input class="input" type="time" id="pickup_time" name="pickup_time" min="08:00" max="21:00" step="900" value="{{ old('pickup_time', $order->pickup_at?->format('H:i') ?? '10:00') }}" required>
                            @error('pickup_time')<p class="error">{{ $message }}</p>@else<p class="help">Toko buka pukul 08.00 sampai 21.00.</p>@enderror
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="field @error('customer_name') has-error @enderror">
                            <label class="label" for="customer_name">Nama pemesan</label>
                            <input class="input" id="customer_name" name="customer_name" autocomplete="name" value="{{ old('customer_name', $order->customer_name) }}" required minlength="3" maxlength="100" data-person-name>
                            @error('customer_name')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field @error('customer_phone') has-error @enderror">
                            <label class="label" for="customer_phone">Nomor WhatsApp</label>
                            <input class="input" type="tel" id="customer_phone" name="customer_phone" autocomplete="tel" inputmode="tel" value="{{ old('customer_phone', $order->customer_phone) }}" required placeholder="08xxxxxxxxxx">
                            @error('customer_phone')<p class="error">{{ $message }}</p>@else<p class="help">Dipakai untuk konfirmasi dan lacak pesanan.</p>@enderror
                        </div>
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan harga --}}
            <aside class="order-summary card">
                <div class="card-pad stack" style="--gap: var(--sp-4)">
                    <h2 class="h4">Ringkasan pesanan</h2>
                    <dl class="summary-list">
                        <div><dt>Ukuran</dt><dd data-summary="size">Belum dipilih</dd></div>
                        <div><dt>Harga ukuran</dt><dd data-summary="size-price">Rp0</dd></div>
                        <div><dt>Rasa</dt><dd data-summary="flavor">Belum dipilih</dd></div>
                        <div><dt>Tambahan rasa</dt><dd data-summary="flavor-price">Rp0</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total</span><strong data-summary="total">Rp0</strong></div>
                    <button type="submit" class="btn btn-amber btn-lg btn-block">{{ $editing ? 'Simpan perubahan' : 'Buat pesanan' }}</button>
                    <p class="help text-center">{{ $editing ? 'Perubahan hanya bisa dilakukan sebelum pembayaran.' : 'Setelah ini kamu diarahkan ke halaman pembayaran.' }}</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/pesanan.js') }}" defer></script>
@endpush
````

**`public/css/pesanan.css`**

````css
/* ==========================================================
   pesanan.css : form pesan, riwayat, detail, lacak, approval.
   Pemilik: Nabila Naila Salsabila
   ========================================================== */

/* Form pesan custom cake */
.order-layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: var(--sp-6); align-items: start; }
.order-step { border: 1px solid var(--c-border); margin: 0; min-width: 0; }
.order-step legend { display: flex; align-items: center; gap: var(--sp-3); font-weight: 700; font-size: var(--fs-lg); padding: 0; float: left; width: 100%; margin-bottom: var(--sp-3); }
.order-step legend .opt { font-weight: 400; font-size: var(--fs-sm); color: var(--c-subtle); }
.order-step legend + * { clear: both; }
.order-step .help:first-of-type { margin-top: var(--sp-2); }
.step-no { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; background: var(--c-espresso); color: #fff; font-size: var(--fs-sm); }

.choice-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--sp-3); clear: both; }
.choice-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.choice-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.choice { position: relative; cursor: pointer; display: block; }
.choice input { position: absolute; opacity: 0; inset: 0; pointer-events: none; }
.choice-body { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 4px; height: 100%; padding: var(--sp-4); border: 1.5px solid var(--c-border); border-radius: var(--r-md); background: var(--c-surface); transition: border-color .15s, box-shadow .15s, background .15s; }
.choice:hover .choice-body { border-color: var(--c-border-strong); }
.choice input:checked + .choice-body { border-color: var(--c-amber); background: var(--c-amber-50); box-shadow: var(--ring); }
.choice input:focus-visible + .choice-body { box-shadow: var(--ring); }
.choice-art { width: 100%; aspect-ratio: 4 / 3; border-radius: var(--r-sm); overflow: hidden; background: var(--c-cream); display: block; margin-bottom: 6px; }
.choice-art img, .choice-art svg { width: 100%; height: 100%; object-fit: cover; display: block; }
.choice-flag { position: absolute; top: 10px; right: 10px; }
.swatch { width: 28px; height: 28px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 1px var(--c-border); margin-bottom: 4px; }
.size-big { font-size: var(--fs-xl); }

.order-summary { position: sticky; top: 88px; }
.summary-list { display: grid; gap: 10px; font-size: var(--fs-sm); margin: 0; }
.summary-list div { display: flex; justify-content: space-between; gap: var(--sp-3); }
.summary-list dt { color: var(--c-muted); }
.summary-list dd { margin: 0; font-weight: 600; text-align: right; }
.summary-total { display: flex; justify-content: space-between; align-items: baseline; padding-top: var(--sp-3); border-top: 1px dashed var(--c-border-strong); }
.summary-total strong { font-size: var(--fs-xl); }

/* Riwayat pesanan */
.order-list { display: grid; gap: var(--sp-4); }
.order-card { display: flex; justify-content: space-between; gap: var(--sp-5); padding: var(--sp-5); }
.order-card-main { display: grid; gap: 6px; flex: 1; min-width: 0; }
.order-card-main h3 { font-size: var(--fs-lg); }
.order-card-side { display: flex; flex-direction: column; align-items: flex-end; justify-content: space-between; gap: var(--sp-2); }
.order-card-side .money { font-size: var(--fs-lg); }

/* Detail pesanan */
.detail-layout { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: var(--sp-6); align-items: start; }
.ref-image { max-width: 240px; border-radius: var(--r-md); border: 1px solid var(--c-border); }
.proof-image { width: 100%; max-height: 320px; object-fit: contain; border-radius: var(--r-sm); border: 1px solid var(--c-border); background: var(--c-surface-2); margin-top: var(--sp-2); }
.pay-item { display: grid; gap: 4px; padding: var(--sp-3); border: 1px solid var(--c-border); border-radius: var(--r-md); }
.pay-item.is-old { opacity: .7; }

/* Timeline status */
.timeline { list-style: none; margin: 0; padding: 0; display: grid; gap: 0; }
.timeline li { position: relative; display: flex; gap: var(--sp-3); padding-bottom: var(--sp-5); color: var(--c-subtle); }
.timeline li:last-child { padding-bottom: 0; }
.timeline li::before { content: ""; position: absolute; left: 13px; top: 28px; bottom: 0; width: 2px; background: var(--c-border); }
.timeline li:last-child::before { display: none; }
.timeline li div { display: grid; gap: 2px; padding-top: 4px; }
.timeline-dot { flex: none; width: 28px; height: 28px; border-radius: 50%; border: 2px solid var(--c-border-strong); background: var(--c-surface); display: grid; place-items: center; z-index: 1; }
.timeline li.is-done { color: var(--c-text); }
.timeline li.is-done .timeline-dot { background: var(--c-success); border-color: var(--c-success); color: #fff; }
.timeline li.is-done::before { background: var(--c-success); }
.timeline li.is-current { color: var(--c-text); }
.timeline li.is-current .timeline-dot { border-color: var(--c-amber); box-shadow: var(--ring); }
.timeline li.is-current .timeline-dot::after { content: ""; width: 10px; height: 10px; border-radius: 50%; background: var(--c-amber); }

/* Riwayat log admin */
.log-list { list-style: none; margin: 0; padding: 0; display: grid; gap: var(--sp-4); }
.log-list li { display: flex; gap: var(--sp-3); }
.log-list li div { display: grid; gap: 2px; }
.log-dot { flex: none; width: 10px; height: 10px; margin-top: 6px; border-radius: 50%; background: var(--c-brand); }

.lacak-form { display: grid; gap: var(--sp-4); }

@media (max-width: 960px) {
    .order-layout, .detail-layout { grid-template-columns: minmax(0, 1fr); }
    .order-summary { position: static; }
    .choice-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 560px) {
    .choice-grid, .choice-grid-3 { grid-template-columns: 1fr; }
    .order-card { flex-direction: column; }
    .order-card-side { align-items: flex-start; }
}
````

**`public/js/pesanan.js`**

````js
/* ==========================================================
   pesanan.js : hitung harga otomatis dan penghitung karakter
   pada form pesan custom cake. Pemilik: Nabila Naila Salsabila
   ========================================================== */
(function () {
    'use strict';

    var form = document.querySelector('[data-order-form]');
    if (!form) { return; }

    var rupiah = function (n) { return 'Rp' + Number(n || 0).toLocaleString('id-ID'); };
    var set = function (key, text) {
        var el = form.querySelector('[data-summary="' + key + '"]');
        if (el) { el.textContent = text; }
    };

    function update() {
        var size = form.querySelector('input[name="cake_size_id"]:checked');
        var flavor = form.querySelector('input[name="flavor_id"]:checked');
        var sizePrice = size ? Number(size.dataset.price) : 0;
        var flavorPrice = flavor ? Number(flavor.dataset.price) : 0;
        set('size', size ? size.dataset.label : 'Belum dipilih');
        set('size-price', rupiah(sizePrice));
        set('flavor', flavor ? flavor.dataset.label : 'Belum dipilih');
        set('flavor-price', rupiah(flavorPrice));
        set('total', rupiah(sizePrice + flavorPrice));
    }

    form.addEventListener('change', update);
    update();

    // Penghitung karakter tulisan kue
    form.querySelectorAll('[data-counter]').forEach(function (input) {
        var out = document.getElementById(input.dataset.counter);
        var sync = function () { if (out) { out.textContent = input.value.length; } };
        input.addEventListener('input', sync);
        sync();
    });

    // Cegah kirim jika rasa atau ukuran belum dipilih
    form.addEventListener('submit', function (e) {
        var missing = [];
        if (!form.querySelector('input[name="flavor_id"]:checked')) { missing.push('rasa'); }
        if (!form.querySelector('input[name="cake_size_id"]:checked')) { missing.push('ukuran'); }
        if (missing.length) {
            e.preventDefault();
            if (window.BakeIn) { window.BakeIn.toast('Pilih ' + missing.join(' dan ') + ' kue terlebih dahulu.', 'error'); }
        }
    });
})();
````

**Cek:**

````bash
php artisan route:list --name=pesan.
````

Hasil yang diharapkan: Masuk sebagai `nadia@contoh.id`, buka `/pesan`. Menyimpan pesanan baru bisa dicoba setelah langkah 4.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Controllers/Pesanan/PesanController.php resources/views/pesanan/form.blade.php public/css/pesanan.css public/js/pesanan.js
git commit -m "feat(pesanan): form pesan custom cake dengan harga otomatis"
git push
````

### Langkah 7: Pesanan saya

**Pesan commit:** `feat(pesanan): riwayat, detail, ubah, dan batal pesanan`

Setiap aksi memanggil `Gate::authorize('view', $order)` sehingga membuka pesanan orang lain menghasilkan 403. Pesanan hanya bisa diubah atau dibatalkan selama statusnya Menunggu Pembayaran. Timeline status dibaca dari `status_logs`.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order}/ubah', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{order}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{order}/batal', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**`app/Http/Controllers/Pesanan/PesananController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UpdateOrderRequest;
use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Riwayat, detail, ubah, dan batal pesanan milik pelanggan.
 * Pemilik: Nabila Naila Salsabila
 */
class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('pesanan.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.flavor', 'items.cakeSize', 'items.product', 'statusLogs.changer', 'payments.method']);

        return view('pesanan.show', compact('order'));
    }

    public function edit(Request $request, Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('update', $order)) {
            return redirect()->route('pesanan.show', $order)->with('error', 'Pesanan yang sudah dibayar tidak bisa diubah lagi.');
        }

        $item = $order->items()->first();

        return view('pesanan.form', PesanController::formData($request) + [
            'order' => $order,
            'item' => $item,
            'selectedDesign' => $item?->product,
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $flavor = Flavor::findOrFail($request->integer('flavor_id'));
        $size = CakeSize::findOrFail($request->integer('cake_size_id'));
        $product = $request->filled('product_id') ? Product::find($request->integer('product_id')) : null;
        $price = $size->price + $flavor->extra_price;
        $item = $order->items()->first();

        $reference = $item->reference_image;
        if ($request->hasFile('reference_image') || $request->boolean('remove_reference')) {
            if ($reference) {
                Storage::disk('public')->delete($reference);
            }
            $reference = $request->hasFile('reference_image') ? $request->file('reference_image')->store('referensi', 'public') : null;
        }

        $order->update([
            'customer_name' => $request->input('customer_name'),
            'customer_phone' => $request->input('customer_phone'),
            'pickup_at' => Carbon::parse($request->input('pickup_date').' '.$request->input('pickup_time')),
            'subtotal' => $price,
            'total' => $price,
        ]);

        $item->update([
            'product_id' => $product?->id,
            'flavor_id' => $flavor->id,
            'cake_size_id' => $size->id,
            'item_name' => 'Custom Cake '.($product?->name ?? 'Desain Bebas'),
            'unit_price' => $price,
            'subtotal' => $price,
            'cake_text' => $request->input('cake_text'),
            'decoration_notes' => $request->input('decoration_notes'),
            'reference_image' => $reference,
        ]);

        return redirect()->route('pesanan.show', $order)->with('success', 'Detail pesanan berhasil diperbarui.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('cancel', $order)) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak bisa dibatalkan dari web. Hubungi admin lewat WhatsApp.');
        }

        $order->changeStatus('dibatalkan', $request->user(), 'Dibatalkan oleh pelanggan.');

        return redirect()->route('pesanan.index')->with('success', 'Pesanan '.$order->code.' sudah dibatalkan.');
    }
}
````

**`resources/views/pesanan/_timeline.blade.php`**

````blade
{{-- Timeline status pesanan dari tabel status_logs. Pemilik: Nabila Naila Salsabila --}}
@php
    $reached = $order->statusLogs->pluck('created_at', 'to_status');
    $currentIndex = array_search($order->status, \App\Models\Order::TIMELINE, true);
@endphp
@if ($order->status === 'dibatalkan')
    <div class="alert alert-danger"><x-icon name="x"/><div>Pesanan ini dibatalkan pada {{ tanggal($order->updated_at) }}.</div></div>
@else
    <ol class="timeline">
        @foreach (\App\Models\Order::TIMELINE as $index => $step)
            @php $state = $index < $currentIndex ? 'is-done' : ($index === $currentIndex ? 'is-current' : ''); @endphp
            <li class="{{ $state }}">
                <span class="timeline-dot">@if ($index < $currentIndex)<x-icon name="check" class="icon-sm"/>@endif</span>
                <div>
                    <strong>{{ \App\Models\Order::STATUSES[$step] }}</strong>
                    @if ($index <= $currentIndex && $reached->has($step))
                        <span class="subtle xsmall">{{ tanggal($reached[$step]) }}</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
@endif
````

**`resources/views/pesanan/index.blade.php`**

````blade
{{-- Riwayat pesanan pelanggan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Pesanan Saya')

@section('content')
<section class="page">
    <div class="container">
        <div class="page-head row-between">
            <div>
                <span class="eyebrow">Akun saya</span>
                <h1 class="display">Pesanan saya</h1>
                <p class="muted">Pantau pembayaran dan proses pembuatan kuemu di sini.</p>
            </div>
            <a href="{{ route('pesan.create') }}" class="btn btn-amber"><x-icon name="plus"/> Pesan custom cake</a>
        </div>

        <div class="chips mb-4">
            <a href="{{ route('pesanan.index') }}" class="chip {{ request('status') ? '' : 'is-active' }}">Semua</a>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <a href="{{ route('pesanan.index', ['status' => $key]) }}" class="chip {{ request('status') === $key ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <div class="card empty">
                <span class="empty-icon"><x-icon name="clipboard" class="icon-lg"/></span>
                <h3>Belum ada pesanan</h3>
                <p>Pesan custom cake pertamamu, kami buatkan sesuai keinginan.</p>
                <a href="{{ route('pesan.create') }}" class="btn btn-amber">Pesan sekarang</a>
            </div>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    @php $item = $order->items->first(); @endphp
                    <article class="card order-card">
                        <div class="order-card-main">
                            <div class="row-between">
                                <span class="code-link">{{ $order->code }}</span>
                                @include('partials.status-badge', ['status' => $order->status])
                            </div>
                            <h3>{{ $item?->item_name }}</h3>
                            <p class="muted small">{{ $item?->cakeSize?->label() }} @if ($item?->flavor) dengan rasa {{ $item->flavor->name }} @endif</p>
                            <p class="small inline-icon"><x-icon name="calendar" class="icon-sm"/> Diambil {{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</p>
                            @if ($order->latestPayment?->status === 'ditolak')
                                <p class="small text-danger inline-icon"><x-icon name="alert" class="icon-sm"/> Bukti bayar ditolak: {{ $order->latestPayment->note }}</p>
                            @endif
                        </div>
                        <div class="order-card-side">
                            <span class="subtle xsmall">Total</span>
                            <strong class="money">{{ rupiah($order->total) }}</strong>
                            <div class="actions">
                                @if ($order->status === 'menunggu_pembayaran' && Route::has('pembayaran.create'))
                                    <a href="{{ safe_route('pembayaran.create', $order) }}" class="btn btn-amber btn-sm">Bayar</a>
                                @endif
                                <a href="{{ route('pesanan.show', $order) }}" class="btn btn-outline btn-sm">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</section>
@endsection
````

**`resources/views/pesanan/show.blade.php`**

````blade
{{-- Detail pesanan pelanggan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Pesanan '.$order->code)

@section('content')
@php $item = $order->items->first(); $payment = $order->payments->first(); @endphp
<section class="page">
    <div class="container">
        <a href="{{ route('pesanan.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke pesanan saya</a>
        <div class="page-head row-between">
            <div>
                <span class="eyebrow">Kode pesanan</span>
                <h1 class="display">{{ $order->code }}</h1>
                <p class="muted">Dibuat {{ tanggal($order->created_at) }}</p>
            </div>
            @include('partials.status-badge', ['status' => $order->status])
        </div>

        @if ($payment?->status === 'ditolak' && $order->status === 'menunggu_pembayaran')
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div><strong>Bukti bayar ditolak.</strong> {{ $payment->note }} Silakan unggah ulang bukti yang benar.</div></div>
        @endif

        <div class="detail-layout">
            <div class="stack" style="--gap: var(--sp-5)">
                <div class="card card-pad">
                    <h2 class="h4 mb-4">Status pesanan</h2>
                    @include('pesanan._timeline')
                </div>

                <div class="card card-pad">
                    <h2 class="h4 mb-4">Detail kue</h2>
                    <dl class="kv">
                        <dt>Desain</dt><dd>{{ $item?->item_name }}</dd>
                        <dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd>
                        <dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd>
                        <dt>Tulisan</dt><dd>{{ $item?->cake_text ?: 'Tanpa tulisan' }}</dd>
                        <dt>Catatan</dt><dd>{{ $item?->decoration_notes ?: 'Tidak ada catatan' }}</dd>
                        <dt>Jadwal ambil</dt><dd>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</dd>
                        <dt>Pemesan</dt><dd>{{ $order->customer_name }}, {{ $order->customer_phone }}</dd>
                    </dl>
                    @if ($item?->referenceUrl())
                        <p class="label mt-4">Gambar referensi</p>
                        <img src="{{ $item->referenceUrl() }}" alt="Gambar referensi kue" class="ref-image mt-2">
                    @endif
                </div>
            </div>

            <aside class="stack" style="--gap: var(--sp-5)">
                <div class="card card-pad stack" style="--gap: var(--sp-3)">
                    <h2 class="h4">Pembayaran</h2>
                    <div class="summary-total"><span>Total</span><strong>{{ rupiah($order->total) }}</strong></div>
                    @if ($payment)
                        <dl class="kv">
                            <dt>Metode</dt><dd>{{ $payment->method?->name }}</dd>
                            <dt>Status</dt><dd>{{ $payment->statusLabel() }}</dd>
                        </dl>
                    @else
                        <p class="muted small">Belum ada pembayaran.</p>
                    @endif
                    @if ($order->status === 'menunggu_pembayaran' && Route::has('pembayaran.create'))
                        <a href="{{ safe_route('pembayaran.create', $order) }}" class="btn btn-amber btn-block"><x-icon name="wallet"/> {{ $payment ? 'Unggah ulang bukti bayar' : 'Bayar sekarang' }}</a>
                    @endif
                    @if (in_array($order->status, ['disetujui', 'diproses', 'siap_diambil', 'selesai']) && Route::has('struk.show'))
                        <a href="{{ safe_route('struk.show', $order) }}" class="btn btn-outline btn-block" target="_blank"><x-icon name="printer"/> Lihat struk</a>
                    @endif
                </div>

                @can('update', $order)
                    <div class="card card-pad stack" style="--gap: var(--sp-3)">
                        <h2 class="h4">Kelola pesanan</h2>
                        <p class="muted small">Pesanan masih bisa diubah atau dibatalkan sebelum dibayar.</p>
                        <a href="{{ route('pesanan.edit', $order) }}" class="btn btn-outline btn-block"><x-icon name="edit"/> Ubah pesanan</a>
                        <form method="POST" action="{{ route('pesanan.cancel', $order) }}" data-confirm="Batalkan pesanan {{ $order->code }}?" data-confirm-text="Pesanan yang dibatalkan tidak bisa dipulihkan." data-confirm-ok="Ya, batalkan">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-ghost btn-block text-danger"><x-icon name="x"/> Batalkan pesanan</button>
                        </form>
                    </div>
                @endcan
            </aside>
        </div>
    </div>
</section>
@endsection
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buat pesanan di `/pesan`, lalu lihat di `/pesanan`. Coba buka pesanan milik pelanggan lain, hasilnya 403.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Controllers/Pesanan/PesananController.php resources/views/pesanan/_timeline.blade.php resources/views/pesanan/index.blade.php resources/views/pesanan/show.blade.php
git commit -m "feat(pesanan): riwayat, detail, ubah, dan batal pesanan"
git push
````

### Langkah 8: Lacak pesanan (use case Melacak Status Pesanan)

**Pesan commit:** `feat(pesanan): halaman publik lacak pesanan`

Tanpa login, cukup kode pesanan dan nomor WA. Nomor dibandingkan setelah dinormalkan (`08`, `62`, `+62` dianggap sama). Hasil hanya menampilkan ringkasan status, tidak menampilkan data pribadi. Route diberi `throttle:20,1` untuk mencegah tebak-tebakan kode.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\LacakController;
use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Publik: use case "Melacak Status Pesanan"
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak.index');
Route::get('/lacak/hasil', [LacakController::class, 'search'])->middleware('throttle:20,1')->name('lacak.search');

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order}/ubah', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{order}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{order}/batal', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**`app/Http/Requests/Pesanan/LacakRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

class LacakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z]{3}-?\d{1,6}$/'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Kode pesanan seperti BKI-0001.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->code)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}
````

**`app/Http/Controllers/Pesanan/LacakController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\LacakRequest;
use App\Models\Order;
use Illuminate\View\View;

/**
 * Use case APSI "Melacak Status Pesanan" (halaman publik).
 * Hanya menampilkan ringkasan status, tanpa data pribadi atau bukti bayar.
 */
class LacakController extends Controller
{
    public function index(): View
    {
        return view('pesanan.lacak', ['order' => null]);
    }

    public function search(LacakRequest $request): View
    {
        $code = $request->input('code');
        if (! str_contains($code, '-')) {
            $code = substr($code, 0, 3).'-'.substr($code, 3);
        }

        $digits = fn (?string $phone) => preg_replace('/^(\+62|62|0)/', '', preg_replace('/\D/', '', (string) $phone));

        $order = Order::with(['statusLogs', 'items'])
            ->where('code', $code)
            ->where('channel', 'online')
            ->first();

        if (! $order || $digits($order->customer_phone) !== $digits($request->input('phone'))) {
            return view('pesanan.lacak', ['order' => null, 'notFound' => true]);
        }

        return view('pesanan.lacak', ['order' => $order]);
    }
}
````

**`resources/views/pesanan/lacak.blade.php`**

````blade
{{-- Halaman publik lacak pesanan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Lacak Pesanan')

@section('content')
<section class="page">
    <div class="container narrow">
        <div class="page-head text-center">
            <span class="eyebrow">Lacak pesanan</span>
            <h1 class="display">Sudah sampai mana kuemu?</h1>
            <p class="muted">Masukkan kode pesanan dan nomor WhatsApp yang dipakai saat memesan.</p>
        </div>

        <form method="GET" action="{{ route('lacak.search') }}" class="card card-pad form lacak-form" novalidate>
            <div class="grid-2">
                <div class="field @error('code') has-error @enderror">
                    <label class="label" for="code">Kode pesanan</label>
                    <input class="input" id="code" name="code" value="{{ old('code', request('code')) }}" required placeholder="Contoh: BKI-0001" autocomplete="off" style="text-transform: uppercase">
                    @error('code')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field @error('phone') has-error @enderror">
                    <label class="label" for="phone">Nomor WhatsApp</label>
                    <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', request('phone')) }}" required placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="tel">
                    @error('phone')<p class="error">{{ $message }}</p>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-amber btn-block"><x-icon name="search"/> Lacak pesanan</button>
        </form>

        @if (! empty($notFound))
            <div class="card empty mt-6">
                <span class="empty-icon"><x-icon name="search" class="icon-lg"/></span>
                <h3>Pesanan tidak ditemukan</h3>
                <p>Pastikan kode dan nomor WhatsApp sama persis dengan yang tertera di pesananmu.</p>
            </div>
        @endif

        @if ($order)
            <div class="card card-pad mt-6 stack" style="--gap: var(--sp-5)">
                <div class="row-between">
                    <div>
                        <span class="subtle xsmall">Kode pesanan</span>
                        <h2 class="h3">{{ $order->code }}</h2>
                    </div>
                    @include('partials.status-badge', ['status' => $order->status])
                </div>
                <dl class="kv">
                    <dt>Pesanan</dt><dd>{{ $order->items->first()?->item_name }}</dd>
                    <dt>Jadwal ambil</dt><dd>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</dd>
                </dl>
                @include('pesanan._timeline')
                <p class="help">Butuh bantuan? Tunjukkan kode pesanan ini ke kasir atau hubungi kami lewat WhatsApp.</p>
            </div>
        @endif
    </div>
</section>
@endsection
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buka `/lacak`, isi kode `BKI-0001` dan nomor WA pemesannya.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Requests/Pesanan/LacakRequest.php app/Http/Controllers/Pesanan/LacakController.php resources/views/pesanan/lacak.blade.php
git commit -m "feat(pesanan): halaman publik lacak pesanan"
git push
````

### Langkah 9: Produksi (use case Memperbarui Produksi)

**Pesan commit:** `feat(pesanan): papan produksi dan ubah status berurutan`

Status hanya boleh maju satu tahap: Disetujui ke Diproses ke Siap Diambil ke Selesai (`Order::NEXT_PRODUCTION`). Melompat tahap ditolak oleh `UpdateStatusRequest`. Setiap perubahan dicatat lewat `$order->changeStatus()`.

**`routes/web/pesanan.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\LacakController;
use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Controllers\Pesanan\ProduksiController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Publik: use case "Melacak Status Pesanan"
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak.index');
Route::get('/lacak/hasil', [LacakController::class, 'search'])->middleware('throttle:20,1')->name('lacak.search');

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order}/ubah', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{order}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{order}/batal', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin dan kasir: master data rasa serta ukuran dan use case "Memperbarui Produksi"
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
    Route::patch('/produksi/{order}', [ProduksiController::class, 'update'])->name('produksi.update');

    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**`app/Http/Requests/Pesanan/UpdateStatusRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi use case "Memperbarui Produksi" / "Mengubah Status Pesanan".
 */
class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        $order = $this->route('order');
        $allowed = isset(Order::NEXT_PRODUCTION[$order->status]) ? [Order::NEXT_PRODUCTION[$order->status]] : [];

        return [
            'status' => ['required', Rule::in($allowed)],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['status.in' => 'Status tidak bisa diubah ke tahap tersebut. Pesanan harus melewati tahapan secara berurutan.'];
    }
}
````

**`app/Http/Controllers/Pesanan/ProduksiController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UpdateStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Use case APSI "Memperbarui Produksi" (Mengubah Status Pesanan).
 * Pemilik: Nabila Naila Salsabila
 */
class ProduksiController extends Controller
{
    public const COLUMNS = [
        'disetujui' => 'Antrean produksi',
        'diproses' => 'Sedang dibuat',
        'siap_diambil' => 'Siap diambil',
    ];

    public function index(): View
    {
        $orders = Order::where('channel', 'online')
            ->whereIn('status', array_keys(self::COLUMNS))
            ->with(['items.flavor', 'items.cakeSize'])
            ->orderBy('pickup_at')
            ->get()
            ->groupBy('status');

        $doneToday = Order::where('channel', 'online')->where('status', 'selesai')->whereDate('updated_at', today())->count();

        return view('pesanan.produksi', ['columns' => self::COLUMNS, 'orders' => $orders, 'doneToday' => $doneToday]);
    }

    public function update(UpdateStatusRequest $request, Order $order): RedirectResponse
    {
        $order->changeStatus($request->input('status'), $request->user(), $request->input('note'));

        $message = match ($order->status) {
            'diproses' => 'Pesanan '.$order->code.' mulai dibuat.',
            'siap_diambil' => 'Pesanan '.$order->code.' siap diambil. Kabari pelanggan lewat WhatsApp.',
            default => 'Pesanan '.$order->code.' selesai dan sudah diambil.',
        };

        return back()->with('success', $message);
    }
}
````

**`resources/views/pesanan/produksi.blade.php`**

````blade
{{-- Papan produksi. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Produksi')
@section('page_title', 'Produksi')
@section('page_subtitle', 'Pantau kue yang sedang dibuat dan siap diambil')

@section('content')
<div class="content-head">
    <div>
        <h2>Papan produksi</h2>
        <p>Urut berdasarkan jadwal ambil terdekat. {{ $doneToday }} pesanan selesai hari ini.</p>
    </div>
</div>

<div class="board">
    @foreach ($columns as $status => $label)
        @php $list = $orders->get($status, collect()); @endphp
        <section class="board-col" aria-labelledby="col-{{ $status }}">
            <header class="board-head">
                <h3 id="col-{{ $status }}">{{ $label }}</h3>
                <span class="tab-count">{{ $list->count() }}</span>
            </header>
            @forelse ($list as $order)
                @php
                    $item = $order->items->first();
                    $next = \App\Models\Order::NEXT_PRODUCTION[$status];
                    $soon = $order->pickup_at && $order->pickup_at->isBefore(now()->addDay());
                @endphp
                <article class="board-card {{ $soon ? 'is-urgent' : '' }}">
                    <div class="row-between">
                        <a href="{{ route('admin.pesanan.show', $order) }}" class="code-link">{{ $order->code }}</a>
                        @if ($soon)<span class="badge badge-danger">Segera</span>@endif
                    </div>
                    <strong>{{ $item?->item_name }}</strong>
                    <span class="small muted">{{ $item?->cakeSize?->label() }}, {{ $item?->flavor?->name }}</span>
                    @if ($item?->cake_text)<span class="small">Tulisan: "{{ $item->cake_text }}"</span>@endif
                    <span class="small inline-icon"><x-icon name="clock" class="icon-sm"/> {{ tanggal($order->pickup_at, 'D, j M H.i') }}</span>
                    <form method="POST" action="{{ route('produksi.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" class="btn {{ $next === 'selesai' ? 'btn-success' : 'btn-primary' }} btn-sm btn-block">
                            {{ ['diproses' => 'Mulai buat', 'siap_diambil' => 'Tandai siap diambil', 'selesai' => 'Sudah diambil'][$next] }}
                        </button>
                    </form>
                    @if ($next === 'selesai' && $order->waLink('Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' sudah siap diambil. Terima kasih.'))
                        <a href="{{ $order->waLink('Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' sudah siap diambil. Terima kasih.') }}" class="btn btn-outline btn-sm btn-block" target="_blank" rel="noopener"><x-icon name="chat" class="icon-sm"/> Kabari pelanggan</a>
                    @endif
                </article>
            @empty
                <p class="board-empty">Tidak ada pesanan.</p>
            @endforelse
        </section>
    @endforeach
</div>
@endsection
````

**`public/css/produksi.css`**

````css
/* ==========================================================
   produksi.css : papan produksi kanban sederhana.
   Pemilik: Nabila Naila Salsabila
   ========================================================== */
.board { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: var(--sp-4); align-items: start; }
.board-col { background: var(--c-surface-2); border: 1px solid var(--c-border); border-radius: var(--r-lg); padding: var(--sp-3); display: grid; gap: var(--sp-3); }
.board-head { display: flex; justify-content: space-between; align-items: center; padding: var(--sp-1) var(--sp-2); }
.board-head h3 { font-size: var(--fs-md); }
.board-card { background: var(--c-surface); border: 1px solid var(--c-border); border-left: 4px solid var(--c-brand); border-radius: var(--r-md); padding: var(--sp-4); display: grid; gap: 6px; box-shadow: var(--shadow-sm); }
.board-card.is-urgent { border-left-color: var(--c-danger); }
.board-card form { margin-top: var(--sp-2); }
.board-empty { text-align: center; color: var(--c-subtle); font-size: var(--fs-sm); padding: var(--sp-6) 0; }
@media (max-width: 960px) {
    .board { grid-template-columns: 1fr; }
}
````

**Cek:**

````bash
php artisan route:list --name=produksi
````

Hasil yang diharapkan: Route tampil. Halaman produksi bisa dibuka setelah langkah 8 karena memakai tautan detail pesanan admin.

**Commit:**

````bash
git add routes/web/pesanan.php app/Http/Requests/Pesanan/UpdateStatusRequest.php app/Http/Controllers/Pesanan/ProduksiController.php resources/views/pesanan/produksi.blade.php public/css/produksi.css
git commit -m "feat(pesanan): papan produksi dan ubah status berurutan"
git push
````

### Langkah 10: Approval pesanan (use case Menyetujui Pesanan)

**Pesan commit:** `feat(pesanan): approval dan penolakan pembayaran oleh admin`

Tab per status, pencarian kode/nama/WA, detail pesanan dengan bukti bayar. Setujui mengubah pembayaran menjadi Terverifikasi dan pesanan menjadi Disetujui. Tolak wajib menulis alasan (modal kustom, tanpa `confirm()`), pesanan kembali ke Menunggu Pembayaran. Tersedia tautan WhatsApp ke pelanggan. Hapus hanya untuk admin.

**`app/Http/Requests/Pesanan/RejectOrderRequest.php`**

````php
<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

class RejectOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('approve', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return ['note' => ['required', 'string', 'min:5', 'max:255']];
    }

    public function messages(): array
    {
        return ['note.required' => 'Tuliskan alasan penolakan agar pelanggan tahu yang perlu diperbaiki.'];
    }
}
````

**`app/Http/Controllers/Pesanan/PesananAdminController.php`**

````php
<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\RejectOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Menyetujui Pesanan" (Melihat Detail Pesanan dan Melakukan Approve).
 * Pemilik: Nabila Naila Salsabila
 */
class PesananAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', 'menunggu_verifikasi');
        $status = $status === 'semua' || array_key_exists($status, Order::STATUSES) ? $status : 'menunggu_verifikasi';

        $counts = Order::where('channel', 'online')
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = Order::where('channel', 'online')
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment.method'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('code', 'like', $term)->orWhere('customer_name', 'like', $term)->orWhere('customer_phone', 'like', $term));
            })
            ->orderBy('pickup_at')
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.admin.index', compact('orders', 'status', 'counts'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'cashier', 'items.flavor', 'items.cakeSize', 'items.product', 'statusLogs.changer', 'payments.method', 'payments.verifier']);

        return view('pesanan.admin.show', compact('order'));
    }

    public function approve(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('approve', $order);

        DB::transaction(function () use ($request, $order) {
            $order->latestPayment?->update([
                'status' => 'terverifikasi',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'note' => null,
            ]);
            $order->changeStatus('disetujui', $request->user(), 'Pembayaran diverifikasi dan pesanan disetujui.');
        });

        return redirect()->route('admin.pesanan.show', $order)->with('success', 'Pesanan '.$order->code.' disetujui dan masuk antrean produksi.');
    }

    public function reject(RejectOrderRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order) {
            $order->latestPayment?->update([
                'status' => 'ditolak',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'note' => $request->input('note'),
            ]);
            $order->changeStatus('menunggu_pembayaran', $request->user(), 'Pembayaran ditolak: '.$request->input('note'));
        });

        return redirect()->route('admin.pesanan.show', $order)->with('info', 'Pembayaran ditolak. Pelanggan diminta mengunggah ulang bukti bayar.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        Gate::authorize('delete', $order);

        $order->delete();

        return redirect()->route('admin.pesanan.index', ['status' => 'semua'])->with('success', 'Pesanan '.$order->code.' dihapus dari daftar.');
    }
}
````

**`resources/views/pesanan/admin/index.blade.php`**

````blade
{{-- Daftar pesanan online untuk admin dan kasir. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Pesanan Online')
@section('page_title', 'Pesanan Online')
@section('page_subtitle', 'Verifikasi pembayaran dan setujui pesanan custom cake')

@section('content')
@php
    $tabs = ['menunggu_verifikasi' => 'Perlu verifikasi', 'menunggu_pembayaran' => 'Menunggu bayar', 'disetujui' => 'Disetujui', 'diproses' => 'Diproses', 'siap_diambil' => 'Siap diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'semua' => 'Semua'];
@endphp
<div class="card">
    <div class="card-head stack" style="--gap: var(--sp-3)">
        <nav class="tabs" aria-label="Filter status">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.pesanan.index', ['status' => $key]) }}" class="tab {{ $status === $key ? 'is-active' : '' }}">
                    {{ $label }}
                    @if ($key !== 'semua' && ($counts[$key] ?? 0) > 0)<span class="tab-count">{{ $counts[$key] }}</span>@endif
                </a>
            @endforeach
        </nav>
        <form method="GET" class="toolbar">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari pesanan</span>
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, atau nomor WA">
            </label>
        </form>
    </div>

    @if ($orders->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="clipboard" class="icon-lg"/></span>
            <h3>Tidak ada pesanan</h3>
            <p>Belum ada pesanan dengan status ini.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Pesanan</th><th>Jadwal ambil</th><th>Total</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($orders as $order)
                    @php $item = $order->items->first(); @endphp
                    <tr>
                        <td><a href="{{ route('admin.pesanan.show', $order) }}" class="code-link">{{ $order->code }}</a></td>
                        <td><strong>{{ $order->customer_name }}</strong><br><span class="subtle xsmall">{{ $order->customer_phone }}</span></td>
                        <td>{{ $item?->item_name }}<br><span class="subtle xsmall">{{ $item?->cakeSize?->label() }}, {{ $item?->flavor?->name }}</span></td>
                        <td class="nowrap">{{ tanggal($order->pickup_at, 'j M Y') }}<br><span class="subtle xsmall">{{ $order->pickup_at?->format('H.i') }}</span></td>
                        <td class="money">{{ rupiah($order->total) }}</td>
                        <td>@include('partials.status-badge', ['status' => $order->status])</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.pesanan.show', $order) }}" class="btn {{ $order->status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $order->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">Menampilkan {{ $orders->firstItem() }} sampai {{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan</span>
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
````

**`resources/views/pesanan/admin/show.blade.php`**

````blade
{{-- Detail dan approval pesanan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Pesanan '.$order->code)
@section('page_title', 'Pesanan '.$order->code)
@section('page_subtitle', 'Dibuat '.tanggal($order->created_at))

@section('content')
@php
    $item = $order->items->first();
    $payment = $order->payments->first();
    $waText = 'Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' saat ini berstatus "'.$order->statusLabel().'". Terima kasih.';
@endphp
<div class="row-between mb-4">
    <a href="{{ route('admin.pesanan.index', ['status' => $order->status]) }}" class="back-link" style="margin:0"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar pesanan</a>
    <div class="row">
        @if ($order->waLink($waText))
            <a href="{{ $order->waLink($waText) }}" class="btn btn-outline" target="_blank" rel="noopener"><x-icon name="chat"/> Hubungi via WA</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('admin.pesanan.destroy', $order) }}" data-confirm="Hapus pesanan {{ $order->code }}?" data-confirm-text="Pesanan disembunyikan dari daftar dan laporan." data-confirm-ok="Ya, hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost" aria-label="Hapus pesanan"><x-icon name="trash"/></button>
            </form>
        @endif
    </div>
</div>

<div class="detail-grid">
    <div class="stack" style="--gap: var(--sp-5)">
        <div class="card card-pad">
            <div class="row-between mb-4">
                <h2 class="h4">Detail kue</h2>
                @include('partials.status-badge', ['status' => $order->status])
            </div>
            <dl class="kv">
                <dt>Desain</dt><dd>{{ $item?->item_name }}</dd>
                <dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd>
                <dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd>
                <dt>Tulisan</dt><dd>{{ $item?->cake_text ?: 'Tanpa tulisan' }}</dd>
                <dt>Catatan</dt><dd>{{ $item?->decoration_notes ?: 'Tidak ada catatan' }}</dd>
                <dt>Jadwal ambil</dt><dd><strong>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</strong></dd>
                <dt>Pemesan</dt><dd>{{ $order->customer_name }}, {{ $order->customer_phone }}</dd>
                <dt>Akun</dt><dd>{{ $order->user?->email ?? 'Tidak terhubung' }}</dd>
            </dl>
            @if ($item?->referenceUrl())
                <p class="label mt-4">Gambar referensi</p>
                <a href="{{ $item->referenceUrl() }}" target="_blank" rel="noopener"><img src="{{ $item->referenceUrl() }}" alt="Gambar referensi kue" class="ref-image mt-2"></a>
            @endif
        </div>

        <div class="card card-pad">
            <h2 class="h4 mb-4">Riwayat status</h2>
            <ol class="log-list">
                @foreach ($order->statusLogs as $log)
                    <li>
                        <span class="log-dot"></span>
                        <div>
                            <strong>{{ $log->toLabel() }}</strong>
                            <span class="subtle xsmall">{{ tanggal($log->created_at) }} oleh {{ $log->changer?->name ?? 'Sistem' }}</span>
                            @if ($log->note)<p class="small muted">{{ $log->note }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <aside class="stack" style="--gap: var(--sp-5)">
        <div class="card card-pad stack" style="--gap: var(--sp-3)">
            <h2 class="h4">Pembayaran</h2>
            <div class="summary-total"><span>Total</span><strong>{{ rupiah($order->total) }}</strong></div>
            @forelse ($order->payments as $pay)
                <div class="pay-item {{ $loop->first ? '' : 'is-old' }}">
                    <div class="row-between">
                        <strong>{{ $pay->method?->name }}</strong>
                        <span class="badge {{ ['menunggu' => 'badge-warning', 'terverifikasi' => 'badge-success', 'ditolak' => 'badge-danger'][$pay->status] ?? '' }}">{{ $pay->statusLabel() }}</span>
                    </div>
                    <span class="subtle xsmall">Diunggah {{ tanggal($pay->created_at) }}</span>
                    @if ($pay->proofUrl())
                        <a href="{{ $pay->proofUrl() }}" target="_blank" rel="noopener"><img src="{{ $pay->proofUrl() }}" alt="Bukti pembayaran {{ $order->code }}" class="proof-image"></a>
                    @endif
                    @if ($pay->note)<p class="small text-danger">Alasan: {{ $pay->note }}</p>@endif
                    @if ($pay->verifier)<p class="subtle xsmall">Diperiksa oleh {{ $pay->verifier->name }}</p>@endif
                </div>
            @empty
                <p class="muted small">Pelanggan belum mengunggah bukti pembayaran.</p>
            @endforelse

            @can('approve', $order)
                <form method="POST" action="{{ route('admin.pesanan.approve', $order) }}" data-confirm="Setujui pesanan {{ $order->code }}?" data-confirm-text="Pastikan nominal di bukti transfer sudah sesuai {{ rupiah($order->total) }}." data-confirm-ok="Ya, setujui" data-confirm-tone="success">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-block"><x-icon name="check-circle"/> Setujui pesanan</button>
                </form>
                <button type="button" class="btn btn-outline btn-block text-danger" data-open-modal="reject-modal"><x-icon name="x"/> Tolak pembayaran</button>
            @endcan
        </div>

        @if (isset(\App\Models\Order::NEXT_PRODUCTION[$order->status]))
            <div class="card card-pad stack" style="--gap: var(--sp-3)">
                <h2 class="h4">Produksi</h2>
                <p class="muted small">Tahap berikutnya: <strong>{{ \App\Models\Order::STATUSES[\App\Models\Order::NEXT_PRODUCTION[$order->status]] }}</strong></p>
                <form method="POST" action="{{ route('produksi.update', $order) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Order::NEXT_PRODUCTION[$order->status] }}">
                    <button type="submit" class="btn btn-primary btn-block"><x-icon name="arrow-right"/> Pindahkan ke {{ \App\Models\Order::STATUSES[\App\Models\Order::NEXT_PRODUCTION[$order->status]] }}</button>
                </form>
            </div>
        @endif
    </aside>
</div>

@can('approve', $order)
<div class="modal-backdrop {{ $errors->has('note') ? 'is-open' : '' }}" id="reject-modal" role="dialog" aria-modal="true" aria-labelledby="reject-title">
    <form method="POST" action="{{ route('admin.pesanan.reject', $order) }}" class="modal form">
        @csrf
        @method('PATCH')
        <div class="modal-icon is-danger"><x-icon name="alert" class="icon-lg"/></div>
        <h3 id="reject-title">Tolak pembayaran {{ $order->code }}?</h3>
        <p class="muted">Pesanan kembali ke status Menunggu Pembayaran dan pelanggan diminta mengunggah ulang bukti.</p>
        <div class="field @error('note') has-error @enderror">
            <label class="label" for="note">Alasan penolakan</label>
            <textarea class="textarea" id="note" name="note" required minlength="5" maxlength="255" placeholder="Contoh: Nominal transfer kurang Rp20.000">{{ old('note') }}</textarea>
            @error('note')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" data-close-modal>Batal</button>
            <button type="submit" class="btn btn-danger">Tolak pembayaran</button>
        </div>
    </form>
</div>
@endcan
@endsection
````

**`routes/web/pesanan.php`** (versi akhir, timpa isi sebelumnya)

````php
<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\LacakController;
use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\PesananAdminController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Controllers\Pesanan\ProduksiController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Publik: use case "Melacak Status Pesanan"
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak.index');
Route::get('/lacak/hasil', [LacakController::class, 'search'])->middleware('throttle:20,1')->name('lacak.search');

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order}/ubah', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{order}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{order}/batal', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin dan kasir: use case "Menyetujui Pesanan", "Memperbarui Produksi", dan master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('admin.pesanan.index');
    Route::get('/pesanan/{order}', [PesananAdminController::class, 'show'])->name('admin.pesanan.show');
    Route::patch('/pesanan/{order}/setujui', [PesananAdminController::class, 'approve'])->name('admin.pesanan.approve');
    Route::patch('/pesanan/{order}/tolak', [PesananAdminController::class, 'reject'])->name('admin.pesanan.reject');
    Route::delete('/pesanan/{order}', [PesananAdminController::class, 'destroy'])->middleware('role:admin')->name('admin.pesanan.destroy');

    Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
    Route::patch('/produksi/{order}', [ProduksiController::class, 'update'])->name('produksi.update');

    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Sebagai kasir buka `/dashboard/pesanan`, setujui `BKI-0001`, lalu lanjutkan di `/dashboard/produksi`.

**Commit:**

````bash
git add app/Http/Requests/Pesanan/RejectOrderRequest.php app/Http/Controllers/Pesanan/PesananAdminController.php resources/views/pesanan/admin/index.blade.php resources/views/pesanan/admin/show.blade.php routes/web/pesanan.php
git commit -m "feat(pesanan): approval dan penolakan pembayaran oleh admin"
git push
````

### Langkah 11: API pesanan

**Pesan commit:** `feat(pesanan): API GET pesanan dan riwayat status`

Pelanggan hanya mendapat pesanan miliknya di daftar, dan detail milik orang lain menghasilkan JSON 403. Kode pesanan dipakai sebagai kunci URL (`getRouteKeyName()` di model `Order`).

**`app/Http/Resources/StatusLogResource.php`**

````php
<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatusLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'from_status' => $this->from_status,
            'to_status' => $this->to_status,
            'to_label' => Order::STATUSES[$this->to_status] ?? $this->to_status,
            'note' => $this->note,
            'changed_by' => $this->whenLoaded('changer', fn () => $this->changer?->name),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
````

**`app/Http/Resources/OrderResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'code' => $this->code,
            'channel' => $this->channel,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'pickup_at' => $this->pickup_at?->toIso8601String(),
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'notes' => $this->notes,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'name' => $item->item_name,
                'qty' => $item->qty,
                'unit_price' => $item->unit_price,
                'subtotal' => $item->subtotal,
                'flavor' => $item->flavor?->name,
                'size' => $item->cakeSize?->label(),
                'cake_text' => $item->cake_text,
                'decoration_notes' => $item->decoration_notes,
                'reference_image_url' => $item->referenceUrl(),
            ])),
            'payment' => $this->whenLoaded('latestPayment', fn () => $this->latestPayment ? [
                'id' => $this->latestPayment->id,
                'method' => $this->latestPayment->method?->name,
                'amount' => $this->latestPayment->amount,
                'status' => $this->latestPayment->status,
                'status_label' => $this->latestPayment->statusLabel(),
            ] : null),
            'status_logs' => StatusLogResource::collection($this->whenLoaded('statusLogs')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
````

**`app/Http/Controllers/Api/Pesanan/OrderApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\StatusLogResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/**
 * API GET pesanan. Pelanggan hanya melihat pesanan miliknya (anti IDOR).
 * Pemilik: Nabila Naila Salsabila
 */
class OrderApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $orders = Order::query()
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment.method'])
            ->when(! $user->isInternal(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('channel'), fn ($q) => $q->where('channel', $request->input('channel')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return OrderResource::collection($orders);
    }

    public function show(Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return new OrderResource($order->load(['items.flavor', 'items.cakeSize', 'latestPayment.method', 'statusLogs']));
    }

    public function statusLogs(Order $order): AnonymousResourceCollection
    {
        Gate::authorize('view', $order);

        return StatusLogResource::collection($order->statusLogs()->with('changer')->get());
    }
}
````

**`routes/api/pesanan.php`**

````php
<?php

/*
| API Modul Pesanan. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Api\Pesanan\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderApiController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status-logs', [OrderApiController::class, 'statusLogs'])->name('orders.status-logs');
});
````

**Cek:**

````bash
curl -s http://127.0.0.1:8000/api/v1/orders -H "Accept: application/json" -H "Authorization: Bearer TOKEN"
````

Hasil yang diharapkan: JSON daftar pesanan.

**Commit:**

````bash
git add app/Http/Resources/StatusLogResource.php app/Http/Resources/OrderResource.php app/Http/Controllers/Api/Pesanan/OrderApiController.php routes/api/pesanan.php
git commit -m "feat(pesanan): API GET pesanan dan riwayat status"
git push
````

### Langkah 12: Test CRUD pesanan

**Pesan commit:** `test(pesanan): feature test CRUD pesanan`

Menguji form pesan, harga otomatis, kode `BKI-`, validasi lengkap, riwayat, ubah sebelum bayar, larangan ubah setelah bayar, dan batal.

**`tests/Feature/Pesanan/OrderTestHelpers.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\User;

trait OrderTestHelpers
{
    protected function orderPayload(array $override = []): array
    {
        return $override + [
            'customer_name' => 'Nadia Putri',
            'customer_phone' => '081234567890',
            'product_id' => '',
            'flavor_id' => Flavor::orderBy('id')->skip(1)->first()->id,
            'cake_size_id' => CakeSize::where('diameter_cm', 20)->first()->id,
            'cake_text' => 'Selamat Ulang Tahun',
            'decoration_notes' => 'Warna pink pastel',
            'pickup_date' => now()->addDays(3)->toDateString(),
            'pickup_time' => '10:00',
        ];
    }

    protected function createOrderFor(User $user, string $status = 'menunggu_pembayaran'): Order
    {
        $this->actingAs($user)->post(route('pesan.store'), $this->orderPayload())->assertSessionHasNoErrors();
        $order = Order::where('user_id', $user->id)->latest('id')->firstOrFail();
        if ($status !== 'menunggu_pembayaran') {
            $order->update(['status' => $status]);
        }

        return $order;
    }
}
````

**`tests/Feature/Pesanan/OrderCrudTest.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** CRUD pesanan oleh pelanggan. Pemilik: Nabila Naila Salsabila */
class OrderCrudTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_form_pesan_tampil_dengan_desain_terpilih(): void
    {
        $design = Product::where('is_custom_design', true)->first();

        $this->actingAs($this->pelanggan())->get(route('pesan.create', ['desain' => $design->slug]))
            ->assertOk()->assertSee('Buat kue versimu')->assertSee($design->name);
    }

    public function test_pelanggan_membuat_pesanan_dengan_harga_otomatis(): void
    {
        $user = $this->pelanggan();
        $payload = $this->orderPayload(['reference_image' => UploadedFile::fake()->image('ref.jpg')]);

        $this->actingAs($user)->post(route('pesan.store'), $payload)->assertRedirect();

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertSame(450000 + 15000, $order->total);
        $this->assertStringStartsWith('BKI-', $order->code);
        $this->assertNotNull($order->items->first()->reference_image);
        $this->assertDatabaseHas('status_logs', ['order_id' => $order->id, 'to_status' => 'menunggu_pembayaran']);
    }

    public function test_validasi_pesanan(): void
    {
        $this->actingAs($this->pelanggan())->post(route('pesan.store'), $this->orderPayload([
            'customer_name' => 'nadia@contoh.id',
            'customer_phone' => '1234',
            'flavor_id' => '',
            'cake_size_id' => 999,
            'cake_text' => str_repeat('a', 41),
            'pickup_date' => now()->toDateString(),
            'pickup_time' => '23:00',
        ]))->assertSessionHasErrors(['customer_name', 'customer_phone', 'flavor_id', 'cake_size_id', 'cake_text', 'pickup_date', 'pickup_time']);
    }

    public function test_riwayat_dan_detail_pesanan(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->get(route('pesanan.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($user)->get(route('pesanan.show', $order))->assertOk()->assertSee('Status pesanan');
    }

    public function test_mengubah_pesanan_sebelum_bayar(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->get(route('pesanan.edit', $order))->assertOk();
        $this->actingAs($user)->put(route('pesanan.update', $order), $this->orderPayload(['cake_text' => 'Happy Graduation']))
            ->assertRedirect(route('pesanan.show', $order));
        $this->assertSame('Happy Graduation', $order->items()->first()->cake_text);
    }

    public function test_pesanan_yang_sudah_dibayar_tidak_bisa_diubah(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user, 'disetujui');

        $this->actingAs($user)->put(route('pesanan.update', $order), $this->orderPayload())->assertForbidden();
        $this->actingAs($user)->patch(route('pesanan.cancel', $order))->assertSessionHas('error');
        $this->assertSame('disetujui', $order->fresh()->status);
    }

    public function test_membatalkan_pesanan(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->patch(route('pesanan.cancel', $order))->assertRedirect(route('pesanan.index'));
        $this->assertSame('dibatalkan', $order->fresh()->status);
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pesanan/OrderCrudTest.php
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pesanan/OrderTestHelpers.php tests/Feature/Pesanan/OrderCrudTest.php
git commit -m "test(pesanan): feature test CRUD pesanan"
git push
````

### Langkah 13: Test anti IDOR

**Pesan commit:** `test(pesanan): feature test anti IDOR web dan API`

Membuktikan pelanggan A tidak bisa membuka, mengubah, atau membatalkan pesanan pelanggan B, baik lewat web maupun API.

**`tests/Feature/Pesanan/OrderIdorTest.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Pelanggan A tidak boleh membuka data pelanggan B. Pemilik: Nabila Naila Salsabila */
class OrderIdorTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_web_detail_ubah_dan_batal_milik_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        $userA = $this->pelanggan('nadia@contoh.id');

        $this->actingAs($userA)->get(route('pesanan.show', $orderB))->assertForbidden();
        $this->actingAs($userA)->get(route('pesanan.edit', $orderB))->assertForbidden();
        $this->actingAs($userA)->put(route('pesanan.update', $orderB), $this->orderPayload())->assertForbidden();
        $this->actingAs($userA)->patch(route('pesanan.cancel', $orderB))->assertForbidden();
    }

    public function test_api_pesanan_milik_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        Sanctum::actingAs($this->pelanggan('nadia@contoh.id'));

        $this->getJson('/api/v1/orders/'.$orderB->code)->assertForbidden()->assertJsonStructure(['message']);
        $this->getJson('/api/v1/orders/'.$orderB->code.'/status-logs')->assertForbidden();

        $codes = collect($this->getJson('/api/v1/orders')->assertOk()->json('data'))->pluck('code');
        $this->assertNotContains($orderB->code, $codes);
    }

    public function test_api_pemilik_dan_staf_bisa_melihat(): void
    {
        $owner = $this->pelanggan('amanda@contoh.id');
        $order = $this->createOrderFor($owner);

        Sanctum::actingAs($owner);
        $this->getJson('/api/v1/orders/'.$order->code)->assertOk()->assertJsonPath('data.code', $order->code);

        Sanctum::actingAs($this->kasir());
        $this->getJson('/api/v1/orders/'.$order->code.'/status-logs')->assertOk()->assertJsonStructure(['data' => [['to_status', 'to_label', 'created_at']]]);
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pesanan/OrderIdorTest.php
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pesanan/OrderIdorTest.php
git commit -m "test(pesanan): feature test anti IDOR web dan API"
git push
````

### Langkah 14: Test approval dan lacak

**Pesan commit:** `test(pesanan): feature test approval, produksi, dan lacak`

Menguji setujui, tolak dengan alasan, larangan menyetujui pesanan yang belum dibayar, alur produksi berurutan, hak hapus admin, serta lacak publik.

**`tests/Feature/Pesanan/ApprovalTest.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Approve, tolak, dan alur produksi. Pemilik: Nabila Naila Salsabila */
class ApprovalTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    private function paidOrder()
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);
        // Simulasi bukti bayar langsung lewat model agar modul ini tidak bergantung pada Modul Pembayaran.
        $method = PaymentMethod::firstOrCreate(['name' => 'Transfer Uji'], ['type' => 'transfer', 'for_online' => true, 'is_active' => true]);
        $order->payments()->create(['payment_method_id' => $method->id, 'amount' => $order->total, 'status' => 'menunggu']);
        $order->changeStatus('menunggu_verifikasi', $user, 'Bukti pembayaran diunggah.');

        return $order->fresh();
    }

    public function test_daftar_dan_detail_pesanan_admin_tampil(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->kasir())->get(route('admin.pesanan.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($this->kasir())->get(route('admin.pesanan.show', $order))->assertOk()->assertSee('Setujui pesanan');
    }

    public function test_kasir_menyetujui_pesanan(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->kasir())->patch(route('admin.pesanan.approve', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame('disetujui', $order->status);
        $this->assertSame('terverifikasi', $order->latestPayment->status);
        $this->assertSame($this->kasir()->id, $order->latestPayment->verified_by);
    }

    public function test_menolak_wajib_alasan_dan_mengembalikan_status(): void
    {
        $order = $this->paidOrder();

        $this->actingAs($this->admin())->patch(route('admin.pesanan.reject', $order), ['note' => ''])->assertSessionHasErrors('note');
        $this->actingAs($this->admin())->patch(route('admin.pesanan.reject', $order), ['note' => 'Nominal kurang Rp20.000'])->assertRedirect();

        $order->refresh();
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertSame('ditolak', $order->latestPayment->status);
    }

    public function test_tidak_bisa_menyetujui_pesanan_yang_belum_dibayar(): void
    {
        $order = $this->createOrderFor($this->pelanggan());

        $this->actingAs($this->admin())->patch(route('admin.pesanan.approve', $order))->assertForbidden();
    }

    public function test_alur_produksi_berurutan(): void
    {
        $order = $this->paidOrder();
        $kasir = $this->kasir();
        $this->actingAs($kasir)->patch(route('admin.pesanan.approve', $order));

        $this->actingAs($kasir)->get(route('produksi.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($kasir)->patch(route('produksi.update', $order), ['status' => 'selesai'])->assertSessionHasErrors('status');

        foreach (['diproses', 'siap_diambil', 'selesai'] as $next) {
            $this->actingAs($kasir)->patch(route('produksi.update', $order), ['status' => $next])->assertSessionHasNoErrors();
            $this->assertSame($next, $order->fresh()->status);
        }
        $this->assertSame(6, $order->statusLogs()->count());
    }

    public function test_hanya_admin_yang_bisa_menghapus_pesanan(): void
    {
        $order = $this->createOrderFor($this->pelanggan());

        $this->actingAs($this->kasir())->delete(route('admin.pesanan.destroy', $order))->assertForbidden();
        $this->actingAs($this->admin())->delete(route('admin.pesanan.destroy', $order))->assertRedirect();
        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }
}
````

**`tests/Feature/Pesanan/LacakTest.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Halaman publik lacak pesanan. Pemilik: Nabila Naila Salsabila */
class LacakTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_lacak_tampil_tanpa_login(): void
    {
        $this->get(route('lacak.index'))->assertOk()->assertSee('Sudah sampai mana kuemu?');
    }

    public function test_lacak_dengan_kode_dan_nomor_yang_cocok(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        auth()->logout();

        $this->get(route('lacak.search', ['code' => strtolower($order->code), 'phone' => '+6281234567890']))
            ->assertOk()->assertSee($order->code)->assertSee('Menunggu Pembayaran');
    }

    public function test_nomor_salah_tidak_menampilkan_pesanan(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        auth()->logout();

        $this->get(route('lacak.search', ['code' => $order->code, 'phone' => '089999999999']))
            ->assertOk()->assertSee('Pesanan tidak ditemukan')->assertDontSee('Nadia Putri');
    }

    public function test_validasi_format_kode(): void
    {
        $this->get(route('lacak.search', ['code' => '!!', 'phone' => '']))->assertSessionHasErrors(['code', 'phone']);
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pesanan
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pesanan/ApprovalTest.php tests/Feature/Pesanan/LacakTest.php
git commit -m "test(pesanan): feature test approval, produksi, dan lacak"
git push
````

### Langkah 15: Test rasa dan ukuran

**Pesan commit:** `test(pesanan): feature test CRUD rasa dan ukuran`

Menguji tambah, ubah, hapus rasa dan ukuran, validasi warna dan diameter ganda, larangan menghapus yang sudah dipakai pesanan, dan 403 untuk pelanggan.

**`tests/Feature/Pesanan/RasaUkuranCrudTest.php`**

````php
<?php

namespace Tests\Feature\Pesanan;

use App\Models\CakeSize;
use App\Models\Flavor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** CRUD rasa dan ukuran custom cake. Pemilik: Nabila Naila Salsabila */
class RasaUkuranCrudTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_tampil(): void
    {
        foreach (['rasa', 'ukuran'] as $menu) {
            $this->actingAs($this->admin())->get(route($menu.'.index'))->assertOk();
            $this->actingAs($this->kasir())->get(route($menu.'.create'))->assertOk();
        }
    }

    public function test_crud_rasa_dengan_validasi_warna(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('rasa.store'), ['name' => 'Matcha', 'extra_price' => 20000, 'color' => 'hijau'])
            ->assertSessionHasErrors('color');

        $this->actingAs($admin)->post(route('rasa.store'), ['name' => 'Matcha', 'extra_price' => 20000, 'color' => '#6b8e23', 'is_active' => 1])
            ->assertRedirect(route('rasa.index'));
        $flavor = Flavor::where('name', 'Matcha')->firstOrFail();

        $this->actingAs($admin)->put(route('rasa.update', $flavor), ['name' => 'Matcha Latte', 'extra_price' => 25000, 'color' => '#6b8e23', 'is_active' => 1])
            ->assertRedirect(route('rasa.index'));
        $this->assertSame(25000, $flavor->fresh()->extra_price);

        $this->actingAs($admin)->delete(route('rasa.destroy', $flavor))->assertRedirect();
        $this->assertDatabaseMissing('flavors', ['id' => $flavor->id]);
    }

    public function test_crud_ukuran_dan_tolak_diameter_ganda(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('ukuran.store'), ['diameter_cm' => 24, 'portions' => 20, 'price' => 650000, 'is_active' => 1])
            ->assertRedirect(route('ukuran.index'));
        $this->actingAs($admin)->post(route('ukuran.store'), ['diameter_cm' => 24, 'portions' => 20, 'price' => 650000])
            ->assertSessionHasErrors('diameter_cm');

        $size = CakeSize::where('diameter_cm', 24)->firstOrFail();
        $this->actingAs($admin)->put(route('ukuran.update', $size), ['diameter_cm' => 24, 'portions' => 22, 'price' => 700000, 'is_active' => 1])
            ->assertRedirect(route('ukuran.index'));
        $this->assertSame(22, $size->fresh()->portions);

        $this->actingAs($admin)->delete(route('ukuran.destroy', $size))->assertRedirect();
        $this->assertDatabaseMissing('cake_sizes', ['id' => $size->id]);
    }

    public function test_rasa_dan_ukuran_yang_dipakai_pesanan_tidak_bisa_dihapus(): void
    {
        $order = $this->createOrderFor($this->pelanggan());
        $item = $order->items()->first();

        $this->actingAs($this->admin())->delete(route('rasa.destroy', $item->flavor_id))->assertSessionHas('error');
        $this->actingAs($this->admin())->delete(route('ukuran.destroy', $item->cake_size_id))->assertSessionHas('error');
        $this->assertDatabaseHas('flavors', ['id' => $item->flavor_id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_rasa(): void
    {
        $this->actingAs($this->pelanggan())->get(route('rasa.index'))->assertForbidden();
    }
}
````

**Cek:**

````bash
php artisan test
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pesanan/RasaUkuranCrudTest.php
git commit -m "test(pesanan): feature test CRUD rasa dan ukuran"
git push
````

## 5. Menyelesaikan modul

1. Jalankan seluruh test dan pastikan semuanya lulus:

````bash
php artisan test
````

2. Periksa daftar larangan tugas besar:

   - Tidak ada tanda pisah panjang (em-dash) di teks tampilan.
   - Tidak ada `alert()` atau `confirm()` bawaan browser.
   - Tidak ada CDN (Tailwind, Bootstrap, Google Fonts, Lucide) maupun React atau Vue.
   - Halaman tetap rapi di layar HP (coba mode responsif di DevTools, lebar 390 px).

3. Gabungkan `develop` terbaru ke branch kamu, selesaikan konflik jika ada, lalu push.
4. Buka GitHub, buat **Pull Request** dari `feature/nabila-pesanan` ke `develop` (bukan ke `main`). Isi deskripsi dengan daftar fitur dan hasil `php artisan test`.
5. Minta satu anggota lain mereview. Setelah disetujui, merge Pull Request tersebut.

## 6. Kaitan dengan rubrik

| Komponen | Bukti di modul ini |
|---|---|
| Kesesuaian desain dan implementasi | Tampilan mengikuti palet dan tipografi Figma lewat `tokens.css` dan CSS modul kamu |
| Kualitas CRUD dan validasi | Pesanan (tabel `orders` + `order_items`) dengan FormRequest dan pesan galat berbahasa Indonesia |
| API | Route di `routes/api/pesanan.php`, controller di `app/Http/Controllers/Api/Pesanan`, keluaran JSON lewat Resource |
| Middleware dan proteksi akses | `role:` di route, policy atau `authorize()` di FormRequest, diuji di folder `tests/Feature/Pesanan` |
| Git | 15 commit dari panduan ini, ditambah commit perbaikan kamu sendiri (target lebih dari 10) |

