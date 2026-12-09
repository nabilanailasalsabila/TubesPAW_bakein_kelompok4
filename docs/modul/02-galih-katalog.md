# Modul 2: Katalog dan Stok

**Pemilik:** Galih Irgy Fachridza (109062500042)  
**Branch kerja:** `feature/galih-katalog`  
**Jumlah langkah:** 11 commit

Panduan ini membangun ulang modul milikmu langkah demi langkah sampai hasilnya sama persis dengan web Bake In yang sudah jadi. Satu langkah sama dengan satu commit. Kerjakan berurutan, jalankan bagian **Cek** di setiap langkah, lalu commit dengan pesan yang sudah disediakan.

> Penting: commit harus dibuat dari laptop dan akun GitHub kamu sendiri. Penilaian Git dihitung per anggota dari riwayat commit, jadi jangan minta teman meng-commit untukmu.

## 1. Cakupan modul

**Use case APSI yang kamu kerjakan:**

- Melihat Katalog Kue (aktor Pelanggan)
- Kelola produk dan stok yang dijual di Kasir POS
- Kelola kategori produk

**CRUD utama:** Produk (tabel `products`) lengkap dengan unggah foto dan soft delete, ditambah CRUD kategori sebagai pengelompok produk. Halaman: `/dashboard/produk`.

**REST API GET (JSON):**

- `GET /api/v1/products` daftar produk aktif (filter `kategori`, `q`)
- `GET /api/v1/products/{slug}` detail produk
- `GET /api/v1/categories` daftar kategori
- `GET /api/v1/categories/{id}` detail kategori

**File milikmu** (hanya file ini yang kamu buat atau ubah):

````text
app/Http/Controllers/Api/Katalog/CategoryApiController.php
app/Http/Controllers/Api/Katalog/ProductApiController.php
app/Http/Controllers/Katalog/BerandaController.php
app/Http/Controllers/Katalog/KatalogController.php
app/Http/Controllers/Katalog/KategoriController.php
app/Http/Controllers/Katalog/ProdukController.php
app/Http/Requests/Katalog/CategoryRequest.php
app/Http/Requests/Katalog/StoreProductRequest.php
app/Http/Requests/Katalog/UpdateProductRequest.php
app/Http/Resources/CategoryResource.php
app/Http/Resources/ProductResource.php
database/seeders/KatalogSeeder.php
public/css/katalog.css
resources/views/katalog/_card.blade.php
resources/views/katalog/beranda.blade.php
resources/views/katalog/index.blade.php
resources/views/katalog/kategori/form.blade.php
resources/views/katalog/kategori/index.blade.php
resources/views/katalog/produk/_form.blade.php
resources/views/katalog/produk/create.blade.php
resources/views/katalog/produk/edit.blade.php
resources/views/katalog/produk/index.blade.php
resources/views/katalog/show.blade.php
routes/api/katalog.php
routes/web/katalog.php
tests/Feature/Katalog/KatalogApiTest.php
tests/Feature/Katalog/KategoriCrudTest.php
tests/Feature/Katalog/ProductCrudTest.php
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
git checkout -b feature/galih-katalog
````

## 3. Ketergantungan dengan modul lain

Modul ini memakai data atau fitur dari modul Akun (Abiyyu). Kamu tetap boleh mulai mengerjakan langkah awal kapan saja. Sebelum menjalankan **Cek** yang membutuhkan data modul tersebut, pastikan modul itu sudah digabung ke `develop`, lalu tarik ke branch kamu:

````bash
git checkout develop
git pull origin develop
git checkout feature/galih-katalog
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
git push -u origin feature/galih-katalog
````

### Langkah 1: Seeder katalog

**Pesan commit:** `feat(katalog): seeder kategori dan produk`

Mengisi 5 kategori dan 11 produk (4 di antaranya desain custom cake) sesuai laporan APSI. Produk dipakai juga oleh modul Pesanan (pilihan desain) dan Pembayaran (Kasir POS).

**`database/seeders/KatalogSeeder.php`**

````php
<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Custom Cake' => 'Desain kue yang bisa disesuaikan rasa, ukuran, dan tulisannya.',
            'Whole Cake' => 'Kue utuh siap ambil di outlet.',
            'Sliced Cake' => 'Potongan kue untuk dinikmati langsung.',
            'Roti & Pastry' => 'Roti dan pastry yang dipanggang setiap pagi.',
            'Minuman' => 'Kopi dan teh teman makan kue.',
        ];

        $cat = [];
        foreach ($categories as $name => $desc) {
            $cat[$name] = Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'description' => $desc])->id;
        }

        $products = [
            ['Custom Cake', 'Sage Garden', 'Buttercream floral warna sage dengan hiasan bunga kecil di pinggir kue.', 350000, 0, true],
            ['Custom Cake', 'Choco Bloom', 'Ganache cokelat meleleh dengan rosette buttercream dan tulisan ucapan.', 350000, 0, true],
            ['Custom Cake', 'Pink Drip Birthday', 'Kue ulang tahun dengan drip cokelat merah muda dan sprinkles.', 350000, 0, true],
            ['Custom Cake', 'Minimalis Putih', 'Tampilan polos elegan, cocok untuk lamaran dan syukuran.', 350000, 0, true],
            ['Whole Cake', 'Burnt Cheesecake', 'Cheesecake gaya Basque dengan permukaan karamel gosong.', 325000, 3, false],
            ['Sliced Cake', 'Strawberry Shortcake', 'Sponge lembut, krim segar, dan stroberi.', 38000, 4, false],
            ['Sliced Cake', 'Belgian Choco Slice', 'Potongan kue cokelat Belgia berlapis ganache.', 42000, 8, false],
            ['Roti & Pastry', 'Butter Croissant', 'Croissant mentega berlapis renyah.', 22000, 12, false],
            ['Roti & Pastry', 'Pain au Chocolat', 'Pastry mentega isi cokelat batang.', 26000, 7, false],
            ['Minuman', 'Sea Salt Latte', 'Kopi susu dengan krim asin gurih.', 32000, 18, false],
            ['Minuman', 'Earl Grey Milk Tea', 'Teh earl grey dengan susu segar.', 25000, 15, false],
        ];

        foreach ($products as [$category, $name, $desc, $price, $stock, $custom]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $cat[$category],
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'stock' => $stock,
                'is_custom_design' => $custom,
                'is_active' => true,
            ]);
        }
    }
}
````

**Cek:**

````bash
php artisan migrate:fresh --seed
php artisan tinker --execute "echo App\Models\Product::count();"
````

Hasil yang diharapkan: Angka `11` muncul.

**Commit:**

````bash
git add database/seeders/KatalogSeeder.php
git commit -m "feat(katalog): seeder kategori dan produk"
git push
````

### Langkah 2: CRUD kategori

**Pesan commit:** `feat(katalog): CRUD kategori`

Kategori yang masih punya produk (termasuk yang sudah dihapus lunak) tidak bisa dihapus agar data tetap konsisten. Slug dibuat otomatis dari nama.

**`routes/web/katalog.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\KategoriController;
use Illuminate\Support\Facades\Route;

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});
````

**`app/Http/Requests/Katalog/CategoryRequest.php`**

````php
<?php

namespace App\Http\Requests\Katalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('categories', 'name')->ignore($this->route('kategori'))],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'Nama kategori sudah ada.'];
    }
}
````

**`app/Http/Controllers/Katalog/KategoriController.php`**

````php
<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Katalog\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Kategori. Pemilik: Galih Irgy Fachridza
 */
class KategoriController extends Controller
{
    public function index(): View
    {
        return view('katalog.kategori.index', [
            'categories' => Category::withCount('products')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('katalog.kategori.form', ['category' => new Category]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated() + ['slug' => Str::slug($request->input('name'))]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $kategori): RedirectResponse
    {
        return redirect()->route('kategori.edit', $kategori);
    }

    public function edit(Category $kategori): View
    {
        return view('katalog.kategori.form', ['category' => $kategori]);
    }

    public function update(CategoryRequest $request, Category $kategori): RedirectResponse
    {
        $kategori->update($request->validated() + ['slug' => Str::slug($request->input('name'))]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $kategori): RedirectResponse
    {
        if ($kategori->products()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk. Pindahkan atau hapus produknya dulu.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
````

**`resources/views/katalog/kategori/index.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', 'Pengelompokan produk di katalog')

@section('content')
<div class="content-head">
    <div><h2>Daftar kategori</h2><p>Kategori dipakai untuk filter katalog dan kasir.</p></div>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah kategori</a>
</div>
<div class="card">
    @if ($categories->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="tag" class="icon-lg"/></span><h3>Belum ada kategori</h3><p>Buat kategori pertama untuk mengelompokkan produk.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah produk</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong><br><span class="xsmall subtle">/{{ $category->slug }}</span></td>
                        <td class="muted">{{ $category->description ?: '-' }}</td>
                        <td><span class="badge">{{ $category->products_count }} produk</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('kategori.edit', $category) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('kategori.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" data-confirm-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $category->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
````

**`resources/views/katalog/kategori/form.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', $category->exists ? 'Ubah '.$category->name : 'Tambah kategori baru')

@section('content')
<a href="{{ route('kategori.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar kategori</a>
<form method="POST" action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}" class="card form-card">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <div class="card-head"><h2>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h2></div>
    <div class="card-body form">
        <div class="field @error('name') has-error @enderror">
            <label class="label" for="name">Nama kategori</label>
            <input class="input" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="80" placeholder="Contoh: Roti & Pastry">
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('description') has-error @enderror">
            <label class="label" for="description">Deskripsi <span class="opt">(opsional)</span></label>
            <textarea class="textarea" id="description" name="description" maxlength="255">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
    </div>
</form>
@endsection
````

**Cek:**

````bash
php artisan route:list --name=kategori
````

Hasil yang diharapkan: Masuk sebagai admin, buka `/dashboard/kategori`.

**Commit:**

````bash
git add routes/web/katalog.php app/Http/Requests/Katalog/CategoryRequest.php app/Http/Controllers/Katalog/KategoriController.php resources/views/katalog/kategori/index.blade.php resources/views/katalog/kategori/form.blade.php
git commit -m "feat(katalog): CRUD kategori"
git push
````

### Langkah 3: FormRequest produk

**Pesan commit:** `feat(katalog): validasi tambah dan ubah produk`

Foto hanya JPG, PNG, atau WEBP maksimal 2 MB, harga minimal Rp1.000, stok tidak boleh negatif. `UpdateProductRequest` mewarisi aturan tambah lalu mengubah aturan nama unik agar mengabaikan produk itu sendiri.

**`app/Http/Requests/Katalog/StoreProductRequest.php`**

````php
<?php

namespace App\Http\Requests\Katalog;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:3', 'max:120', 'unique:products,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_custom_design' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min' => 'Harga minimal Rp 1.000.',
            'name.unique' => 'Nama produk sudah dipakai produk lain.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => $this->price !== null ? (int) preg_replace('/\D/', '', (string) $this->price) : null,
            'is_custom_design' => $this->boolean('is_custom_design'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
````

**`app/Http/Requests/Katalog/UpdateProductRequest.php`**

````php
<?php

namespace App\Http\Requests\Katalog;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['name'] = ['required', 'string', 'min:3', 'max:120', Rule::unique('products', 'name')->ignore($this->route('produk'))];
        $rules['remove_image'] = ['boolean'];

        return $rules;
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Katalog/UpdateProductRequest.php
````

Hasil yang diharapkan: Tidak ada galat sintaks.

**Commit:**

````bash
git add app/Http/Requests/Katalog/StoreProductRequest.php app/Http/Requests/Katalog/UpdateProductRequest.php
git commit -m "feat(katalog): validasi tambah dan ubah produk"
git push
````

### Langkah 4: Controller produk

**Pesan commit:** `feat(katalog): controller CRUD produk dengan unggah foto`

Foto disimpan di disk `public` folder `produk/`. Hapus produk memakai soft delete sehingga riwayat pesanan yang memakai produk itu tetap utuh.

**`routes/web/katalog.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\KategoriController;
use App\Http\Controllers\Katalog\ProdukController;
use Illuminate\Support\Facades\Route;

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});
````

**`app/Http/Controllers/Katalog/ProdukController.php`**

````php
<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Katalog\StoreProductRequest;
use App\Http\Requests\Katalog\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Produk & Stok. Pemilik: Galih Irgy Fachridza
 */
class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('category_id', $request->input('kategori')))
            ->when($request->input('stok') === 'menipis', fn ($q) => $q->where('is_custom_design', false)->where('stock', '<=', 3))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('katalog.produk.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('katalog.produk.create', [
            'product' => new Product(['is_active' => true, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produk', 'public');
        }

        Product::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk "'.$data['name'].'" berhasil ditambahkan.');
    }

    public function show(Product $produk): RedirectResponse
    {
        return redirect()->route('produk.edit', $produk);
    }

    public function edit(Product $produk): View
    {
        return view('katalog.produk.edit', [
            'product' => $produk,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $produk): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($data['name'] !== $produk->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $produk->id);
        }

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($produk->image) {
                Storage::disk('public')->delete($produk->image);
            }
            $data['image'] = $request->hasFile('image') ? $request->file('image')->store('produk', 'public') : null;
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk "'.$produk->name.'" berhasil diperbarui.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        // Soft delete: riwayat pesanan yang memakai produk ini tetap utuh.
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk "'.$produk->name.'" berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;
        while (Product::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
````

**Cek:**

````bash
php artisan storage:link
php artisan route:list --name=produk
````

Hasil yang diharapkan: 7 route `produk.*` tampil.

**Commit:**

````bash
git add routes/web/katalog.php app/Http/Controllers/Katalog/ProdukController.php
git commit -m "feat(katalog): controller CRUD produk dengan unggah foto"
git push
````

### Langkah 5: View produk

**Pesan commit:** `feat(katalog): tampilan daftar dan form produk`

Daftar produk punya pencarian, filter kategori, dan filter stok menipis. Form menampilkan pratinjau foto sebelum diunggah (`data-preview` di `ui.js`).

**`resources/views/katalog/produk/index.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Produk & Stok')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Kelola katalog dan stok outlet')

@section('content')
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp
<div class="content-head">
    <div>
        <h2>Daftar produk</h2>
        <p>Produk yang aktif tampil di katalog pengunjung dan di Kasir POS.</p>
    </div>
    <a href="{{ route('produk.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah produk</a>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" class="toolbar">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari produk</span>
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk">
            </label>
            <select class="select" name="kategori" aria-label="Filter kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) request('kategori') === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select class="select" name="stok" aria-label="Filter stok" onchange="this.form.submit()">
                <option value="">Semua stok</option>
                <option value="menipis" @selected(request('stok') === 'menipis')>Stok menipis (3 atau kurang)</option>
            </select>
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="cake" class="icon-lg"/></span>
            <h3>Belum ada produk</h3>
            <p>Tambahkan produk pertama agar tampil di katalog dan kasir.</p>
            <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah produk</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <span class="thumb-art">
                                    @if ($product->imageUrl())<img src="{{ $product->imageUrl() }}" alt="" class="thumb">@else<x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>@endif
                                </span>
                                <div><strong>{{ $product->name }}</strong><span>{{ $product->is_custom_design ? 'Desain custom cake' : 'Produk outlet' }}</span></div>
                            </div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td class="money">{{ rupiah($product->price) }}</td>
                        <td>
                            @if ($product->is_custom_design)
                                <span class="subtle small">Sesuai pesanan</span>
                            @else
                                <span class="badge {{ $product->stock === 0 ? 'badge-danger' : ($product->stock <= 3 ? 'badge-warning' : 'badge-success') }}">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td>@if ($product->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Disembunyikan</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('produk.edit', $product) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('produk.destroy', $product) }}" data-confirm="Hapus {{ $product->name }}?" data-confirm-text="Produk tidak tampil lagi di katalog dan kasir. Riwayat pesanan tetap aman." data-confirm-ok="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $product->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} produk</span>
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
````

**`resources/views/katalog/produk/_form.blade.php`**

````blade
{{-- Form tambah/ubah produk. Pemilik: Galih Irgy Fachridza --}}
<div class="card-body form">
    <div class="grid-2">
        <div class="field @error('name') has-error @enderror">
            <label class="label" for="name">Nama produk</label>
            <input class="input" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="120" placeholder="Contoh: Butter Croissant">
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('category_id') has-error @enderror">
            <label class="label" for="category_id">Kategori</label>
            <select class="select" id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="field @error('description') has-error @enderror">
        <label class="label" for="description">Deskripsi <span class="opt">(opsional)</span></label>
        <textarea class="textarea" id="description" name="description" maxlength="1000" placeholder="Ceritakan rasa dan tampilan produk">{{ old('description', $product->description) }}</textarea>
        @error('description')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="grid-2">
        <div class="field @error('price') has-error @enderror">
            <label class="label" for="price">Harga</label>
            <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="1000" step="500" required inputmode="numeric" placeholder="22000"></div>
            @error('price')<p class="error">{{ $message }}</p>@else<p class="help">Untuk desain custom cake, harga ini hanya sebagai harga tampilan.</p>@enderror
        </div>
        <div class="field @error('stock') has-error @enderror">
            <label class="label" for="stock">Stok di outlet</label>
            <input class="input" type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" max="9999" required inputmode="numeric">
            @error('stock')<p class="error">{{ $message }}</p>@else<p class="help">Stok berkurang otomatis saat terjual di Kasir POS.</p>@enderror
        </div>
    </div>
    <div class="field @error('image') has-error @enderror">
        <label class="label" for="image">Foto produk <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
        <div class="image-field">
            <img id="image-preview" src="{{ $product->imageUrl() }}" alt="Pratinjau foto" class="file-preview {{ $product->imageUrl() ? '' : 'hidden' }}">
            <input class="input" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview="image-preview" style="max-width:360px">
        </div>
        @if ($product->image)
            <label class="check mt-2"><input type="checkbox" name="remove_image" value="1"> Hapus foto saat ini</label>
        @endif
        @error('image')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="grid-2">
        <div class="field">
            <input type="hidden" name="is_custom_design" value="0">
            <label class="check"><input type="checkbox" name="is_custom_design" value="1" @checked(old('is_custom_design', $product->is_custom_design))> Desain custom cake (bisa dipesan online)</label>
        </div>
        <div class="field">
            <input type="hidden" name="is_active" value="0">
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Tampilkan di katalog dan kasir</label>
        </div>
    </div>
</div>
````

**`resources/views/katalog/produk/create.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Tambah Produk')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Tambah produk baru')

@section('content')
<a href="{{ route('produk.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar produk</a>
<form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data" class="card form-card">
    @csrf
    <div class="card-head"><h2>Tambah produk</h2></div>
    @include('katalog.produk._form')
    <div class="card-foot form-actions">
        <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan produk</button>
    </div>
</form>
@endsection
````

**`resources/views/katalog/produk/edit.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Ubah Produk')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Ubah '.$product->name)

@section('content')
<a href="{{ route('produk.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar produk</a>
<form method="POST" action="{{ route('produk.update', $product) }}" enctype="multipart/form-data" class="card form-card">
    @csrf
    @method('PUT')
    <div class="card-head">
        <h2>Ubah produk</h2>
        <a href="{{ route('katalog.show', $product) }}" class="btn btn-ghost btn-sm" target="_blank"><x-icon name="eye" class="icon-sm"/> Lihat di katalog</a>
    </div>
    @include('katalog.produk._form')
    <div class="card-foot form-actions">
        <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan perubahan</button>
    </div>
</form>
@endsection
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Tambah produk baru dengan foto lewat `/dashboard/produk/create`.

**Commit:**

````bash
git add resources/views/katalog/produk/index.blade.php resources/views/katalog/produk/_form.blade.php resources/views/katalog/produk/create.blade.php resources/views/katalog/produk/edit.blade.php
git commit -m "feat(katalog): tampilan daftar dan form produk"
git push
````

### Langkah 6: CSS katalog dan komponen kartu

**Pesan commit:** `feat(katalog): gaya halaman katalog dan kartu produk`

Semua gaya halaman publik katalog ada di `katalog.css` (hero, kartu produk, chip filter, detail). Warna diambil dari variabel `:root` di `tokens.css`, tanpa Tailwind atau CDN.

**`public/css/katalog.css`**

````css
/* ==========================================================
   katalog.css : beranda, katalog, detail produk, kelola produk
   Pemilik: Galih Irgy Fachridza
   ========================================================== */
.hero { background: var(--c-espresso); color: #fff; padding: var(--sp-12) 0 var(--sp-12); position: relative; overflow: hidden; }
.hero-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: var(--sp-10); align-items: center; }
.hero h1 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-4xl); line-height: 1.05; margin-top: var(--sp-3); }
.hero p.lead { color: rgba(255, 255, 255, .75); font-size: var(--fs-lg); margin-top: var(--sp-4); max-width: 520px; }
.hero-actions { display: flex; gap: var(--sp-3); margin-top: var(--sp-8); flex-wrap: wrap; }
.hero .btn-outline { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .35); }
.hero-art { position: relative; }
.hero-art .media { border-radius: 160px 160px var(--r-xl) var(--r-xl); aspect-ratio: 4 / 4.2; box-shadow: var(--shadow-lg); }
.rating-chip { position: absolute; left: -18px; bottom: 56px; padding: 10px 14px; border-radius: var(--r-md); background: #fff; color: var(--c-text); box-shadow: var(--shadow-md); font-size: var(--fs-xs); }
.rating-chip strong { font-size: var(--fs-lg); margin-right: 6px; }
.rating-chip .stars { color: var(--c-amber); letter-spacing: 1px; }
.info-strip { margin-top: calc(-1 * var(--sp-8)); position: relative; z-index: 2; }
.info-strip .card { display: grid; grid-template-columns: repeat(3, 1fr); }
.info-item { display: flex; gap: var(--sp-3); align-items: center; padding: var(--sp-5) var(--sp-6); }
.info-item + .info-item { border-left: 1px solid var(--c-border); }
.info-item .stat-icon { background: var(--c-amber-50); color: var(--c-amber-600); }
.info-item span { display: block; font-size: var(--fs-xs); color: var(--c-muted); }
.info-item strong { font-size: var(--fs-sm); }

.section { padding: var(--sp-12) 0 0; }
.section-head { display: flex; justify-content: space-between; align-items: flex-end; gap: var(--sp-4); margin-bottom: var(--sp-6); flex-wrap: wrap; }
.section-head h2 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-3xl); margin-top: 6px; }
.section-head p { color: var(--c-muted); margin-top: 4px; }

.product-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: var(--sp-5); }
.product-card { display: flex; flex-direction: column; overflow: hidden; background: var(--c-surface); border: 1px solid var(--c-border); border-radius: var(--r-lg); transition: transform .15s, box-shadow .15s; }
.product-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
.product-card .media { aspect-ratio: 4 / 3.2; }
.product-card .stock-chip { position: absolute; top: 10px; left: 10px; }
.product-body { padding: var(--sp-4); display: flex; flex-direction: column; gap: 4px; flex: 1; }
.product-body h3 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-xl); }
.product-body .desc { font-size: var(--fs-xs); color: var(--c-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.product-body .price { margin-top: auto; padding-top: var(--sp-2); font-weight: 700; color: var(--c-amber-600); font-size: var(--fs-sm); }

.fresh-banner { display: flex; gap: var(--sp-4); align-items: center; padding: var(--sp-6); border-radius: var(--r-lg); background: #edf5ee; }
.fresh-banner .stat-icon { background: #fff; color: var(--c-success); }
.cta-band { margin-top: var(--sp-12); padding: var(--sp-10); border-radius: var(--r-xl); background: var(--c-espresso); color: #fff; display: flex; align-items: center; justify-content: space-between; gap: var(--sp-6); flex-wrap: wrap; }
.cta-band h2 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-3xl); }
.cta-band p { color: rgba(255, 255, 255, .72); margin-top: 6px; }
.steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--sp-4); }
.step { padding: var(--sp-5); }
.step .num { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; background: var(--c-espresso); color: #fff; font-weight: 700; font-size: var(--fs-sm); margin-bottom: var(--sp-3); }
.step h3 { font-size: var(--fs-md); }
.step p { font-size: var(--fs-sm); color: var(--c-muted); margin-top: 4px; }

.catalog-tools { display: flex; gap: var(--sp-3); align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: var(--sp-6); }
.chips { display: flex; gap: var(--sp-2); flex-wrap: wrap; }
.chip { padding: 8px 16px; border-radius: var(--r-pill); border: 1px solid var(--c-border-strong); background: var(--c-surface); font-size: var(--fs-sm); font-weight: 600; }
.chip:hover { border-color: var(--c-text); }
.chip.is-active { background: var(--c-espresso); border-color: var(--c-espresso); color: #fff; }
.chip small { color: inherit; opacity: .6; margin-left: 4px; }

.detail { display: grid; grid-template-columns: 1.1fr 1fr; gap: var(--sp-10); align-items: start; }
.detail .media { border-radius: var(--r-xl); aspect-ratio: 1 / 1; }
.detail h1 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-4xl); line-height: 1.05; margin-top: var(--sp-2); }
.detail .price-big { font-size: var(--fs-2xl); font-weight: 700; color: var(--c-amber-600); margin-top: var(--sp-3); }
.option-list { display: flex; flex-wrap: wrap; gap: var(--sp-2); }
.option-pill { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: var(--r-pill); background: var(--c-surface); border: 1px solid var(--c-border); font-size: var(--fs-sm); }
.dot { width: 14px; height: 14px; border-radius: 50%; flex: none; box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .6); }

/* Kelola produk */
.product-cell { display: flex; align-items: center; gap: var(--sp-3); }
.product-cell strong { display: block; }
.product-cell span { font-size: var(--fs-xs); color: var(--c-muted); }
.thumb-art { width: 44px; height: 44px; border-radius: var(--r-sm); overflow: hidden; flex: none; border: 1px solid var(--c-border); }
.image-field { display: flex; gap: var(--sp-4); align-items: center; flex-wrap: wrap; }
.color-input { width: 64px; height: 46px; padding: 4px; border: 1px solid var(--c-border-strong); border-radius: var(--r-md); background: var(--c-surface); }

@media (max-width: 1080px) { .product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 860px) {
    .hero-grid, .detail { grid-template-columns: 1fr; }
    .hero-art { max-width: 420px; margin-inline: auto; width: 100%; }
    .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--sp-3); }
    .steps { grid-template-columns: repeat(2, 1fr); }
    .info-strip .card { grid-template-columns: 1fr; }
    .info-item + .info-item { border-left: 0; border-top: 1px solid var(--c-border); }
}
@media (max-width: 480px) {
    .hero { padding: var(--sp-8) 0 var(--sp-12); }
    .product-body h3 { font-size: var(--fs-lg); }
    .steps { grid-template-columns: 1fr; }
    .cta-band { padding: var(--sp-6); }
    .section-head h2, .cta-band h2 { font-size: var(--fs-2xl); }
    .rating-chip { left: 8px; }
}
````

**`resources/views/katalog/_card.blade.php`**

````blade
{{-- Kartu produk katalog. Pemilik: Galih Irgy Fachridza --}}
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp
<a href="{{ route('katalog.show', $product) }}" class="product-card">
    <div class="media">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>
        @endif
        <span class="badge stock-chip {{ $product->is_custom_design ? 'badge-amber' : ($product->stock > 0 ? 'badge-success' : 'badge-danger') }}">{{ $product->stockLabel() }}</span>
    </div>
    <div class="product-body">
        <span class="xsmall subtle">{{ $product->category->name ?? '' }}</span>
        <h3>{{ $product->name }}</h3>
        <p class="desc">{{ $product->description }}</p>
        <p class="price">{{ $product->is_custom_design ? 'Mulai '.rupiah($startPrice ?? $product->price) : rupiah($product->price) }}</p>
    </div>
</a>
````

**Cek:**

````bash
php -l resources/views/katalog/_card.blade.php
````

Hasil yang diharapkan: Tidak ada galat.

**Commit:**

````bash
git add public/css/katalog.css resources/views/katalog/_card.blade.php
git commit -m "feat(katalog): gaya halaman katalog dan kartu produk"
git push
````

### Langkah 7: Beranda

**Pesan commit:** `feat(katalog): halaman beranda`

Mengikuti desain Figma "Rayakan momen dengan rasa.": hero, info toko, desain favorit, langkah memesan, produk siap beli, dan ajakan melacak pesanan.

**`routes/web/katalog.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\BerandaController;
use App\Http\Controllers\Katalog\KategoriController;
use App\Http\Controllers\Katalog\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman publik (use case "Melihat Katalog Kue")
Route::get('/', BerandaController::class)->name('home');

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});
````

**`app/Http/Controllers/Katalog/BerandaController.php`**

````php
<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Models\CakeSize;
use App\Models\Product;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('katalog.beranda', [
            'designs' => Product::active()->where('is_custom_design', true)->latest('id')->take(4)->get(),
            'readyProducts' => Product::active()->where('is_custom_design', false)->where('stock', '>', 0)->with('category')->take(4)->get(),
            'startPrice' => CakeSize::where('is_active', true)->min('price'),
        ]);
    }
}
````

**`resources/views/katalog/beranda.blade.php`**

````blade
@extends('layouts.publik')
@section('title', 'Custom Cake Purwokerto')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow"><x-icon name="sparkle" class="icon-sm" style="display:inline;vertical-align:-3px"/> Dibuat khusus untukmu</p>
            <h1>Rayakan momen dengan rasa.</h1>
            <p class="lead">Custom cake yang dibuat artisan baker kami, persis seperti yang kamu bayangkan. Pilih rasa, ukuran, dan ucapannya sendiri.</p>
            <div class="hero-actions">
                <a href="{{ safe_route('pesan.create') }}" class="btn btn-amber btn-lg">Pesan Custom Cake <x-icon name="arrow-right"/></a>
                <a href="{{ route('katalog.index') }}" class="btn btn-outline btn-lg">Lihat katalog</a>
            </div>
        </div>
        <div class="hero-art">
            <div class="media"><x-cake-art color="#8fd3c8" top="#e8a0b4" :seed="0"/></div>
            <div class="rating-chip"><strong>4.9</strong><span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span><br><span class="muted">dari 1.200 pelanggan</span></div>
        </div>
    </div>
</section>

<div class="container info-strip">
    <div class="card">
        <div class="info-item"><span class="stat-icon"><x-icon name="clock"/></span><div><span>Waktu pembuatan</span><strong>Minimal 2 hari</strong></div></div>
        <div class="info-item"><span class="stat-icon"><x-icon name="bag"/></span><div><span>Ambil di</span><strong>Bake In Purwokerto</strong></div></div>
        <div class="info-item"><span class="stat-icon"><x-icon name="qr"/></span><div><span>Pembayaran</span><strong>QRIS atau transfer bank</strong></div></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow">Bake In Signature</p>
                <h2>Favorit pelanggan</h2>
                <p>Inspirasi desain untuk hari spesialmu.</p>
            </div>
            <a href="{{ route('katalog.index', ['kategori' => 'custom-cake']) }}" class="btn btn-outline">Semua desain <x-icon name="arrow-right" class="icon-sm"/></a>
        </div>
        @if ($designs->isEmpty())
            <div class="card empty"><h3>Desain belum tersedia</h3><p>Admin belum menambahkan desain custom cake.</p></div>
        @else
            <div class="product-grid">
                @foreach ($designs as $product)
                    @include('katalog._card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow">Cara memesan</p>
                <h2>Empat langkah mudah</h2>
            </div>
        </div>
        <div class="steps">
            <div class="card step"><span class="num">1</span><h3>Pilih desain</h3><p>Lihat katalog dan pilih desain yang paling kamu suka.</p></div>
            <div class="card step"><span class="num">2</span><h3>Atur kuemu</h3><p>Tentukan rasa, ukuran, tulisan ucapan, dan jadwal ambil.</p></div>
            <div class="card step"><span class="num">3</span><h3>Bayar</h3><p>Scan QRIS atau transfer, lalu unggah bukti pembayaran.</p></div>
            <div class="card step"><span class="num">4</span><h3>Pantau dan ambil</h3><p>Ikuti status pembuatan kue sampai siap diambil.</p></div>
        </div>
    </div>
</section>

@if ($readyProducts->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow">Siap di outlet</p>
                <h2>Untuk dinikmati hari ini</h2>
            </div>
            <a href="{{ route('katalog.index') }}" class="btn btn-outline">Lihat semua <x-icon name="arrow-right" class="icon-sm"/></a>
        </div>
        <div class="product-grid">
            @foreach ($readyProducts as $product)
                @include('katalog._card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="container">
    <div class="cta-band">
        <div>
            <h2>Sudah punya pesanan?</h2>
            <p>Masukkan kode pesanan dan nomor WhatsApp untuk melihat statusnya.</p>
        </div>
        <a href="{{ safe_route('lacak.index') }}" class="btn btn-amber btn-lg"><x-icon name="search"/> Lacak pesanan</a>
    </div>
    <div class="fresh-banner mt-6" style="margin-bottom: var(--sp-12)">
        <span class="stat-icon"><x-icon name="shield"/></span>
        <div><strong>Dipanggang segar, dibuat dengan hati.</strong><p class="small muted">Tanpa pengawet, dibuat sesuai jadwal ambil yang kamu pilih.</p></div>
    </div>
</section>
@endsection
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buka `http://127.0.0.1:8000/`.

**Commit:**

````bash
git add routes/web/katalog.php app/Http/Controllers/Katalog/BerandaController.php resources/views/katalog/beranda.blade.php
git commit -m "feat(katalog): halaman beranda"
git push
````

### Langkah 8: Katalog publik (use case Melihat Katalog Kue)

**Pesan commit:** `feat(katalog): halaman daftar dan detail katalog`

Pengunjung bisa memfilter per kategori dan mencari nama kue. Detail produk custom menampilkan pilihan rasa dan ukuran serta tombol menuju form pesan milik modul Pesanan.

**`app/Http/Controllers/Katalog/KatalogController.php`**

````php
<?php

namespace App\Http\Controllers\Katalog;

use App\Http\Controllers\Controller;
use App\Models\CakeSize;
use App\Models\Category;
use App\Models\Flavor;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Use case APSI "Melihat Katalog Kue". Pemilik: Galih Irgy Fachridza
 */
class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('name')->get();

        $products = Product::active()
            ->with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori'))))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->orderByDesc('is_custom_design')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', [
            'categories' => $categories,
            'products' => $products,
            'startPrice' => CakeSize::where('is_active', true)->min('price'),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('katalog.show', [
            'product' => $product->load('category'),
            'flavors' => Flavor::where('is_active', true)->get(),
            'sizes' => CakeSize::where('is_active', true)->orderBy('diameter_cm')->get(),
            'related' => Product::active()->where('id', '!=', $product->id)->where('category_id', $product->category_id)->take(4)->get(),
        ]);
    }
}
````

**`resources/views/katalog/index.blade.php`**

````blade
@extends('layouts.publik')
@section('title', 'Katalog Kue')

@section('content')
<section class="page">
    <div class="container">
        <div class="page-head">
            <p class="eyebrow">Katalog Bake In</p>
            <h1>Pilih kue favoritmu</h1>
            <p>Desain custom cake bisa diatur rasa dan ukurannya. Produk outlet bisa dibeli langsung di toko.</p>
        </div>

        <div class="catalog-tools">
            <div class="chips" role="list">
                <a href="{{ route('katalog.index', request()->only('q')) }}" class="chip {{ request('kategori') ? '' : 'is-active' }}">Semua</a>
                @foreach ($categories as $category)
                    <a href="{{ route('katalog.index', ['kategori' => $category->slug] + request()->only('q')) }}" class="chip {{ request('kategori') === $category->slug ? 'is-active' : '' }}">{{ $category->name }}<small>{{ $category->products_count }}</small></a>
                @endforeach
            </div>
            <form method="GET" class="search" role="search">
                @if (request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
                <x-icon name="search" class="icon icon-sm"/>
                <label for="q" class="visually-hidden">Cari kue</label>
                <input class="input" type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama kue">
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="card empty">
                <span class="empty-icon"><x-icon name="search" class="icon-lg"/></span>
                <h3>Kue tidak ditemukan</h3>
                <p>Kami belum punya kue dengan kata kunci "{{ request('q') }}". Coba kata lain atau pesan custom cake sesuai keinginanmu.</p>
                <a href="{{ safe_route('pesan.create') }}" class="btn btn-amber">Pesan custom cake</a>
            </div>
        @else
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('katalog._card', ['product' => $product])
                @endforeach
            </div>
            <div class="row-between mt-8">
                <span class="muted small">Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} produk</span>
                {{ $products->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
````

**`resources/views/katalog/show.blade.php`**

````blade
@extends('layouts.publik')
@section('title', $product->name)

@section('content')
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp
<section class="page">
    <div class="container">
        <a href="{{ route('katalog.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke katalog</a>
        <div class="detail">
            <div class="media">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                @else
                    <x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>
                @endif
            </div>
            <div class="stack" style="--gap: var(--sp-5)">
                <div>
                    <span class="badge badge-amber">{{ $product->category->name }}</span>
                    <h1>{{ $product->name }}</h1>
                    <p class="price-big">{{ $product->is_custom_design ? 'Mulai '.rupiah($sizes->min('price')) : rupiah($product->price) }}</p>
                </div>
                <p class="muted">{{ $product->description }}</p>

                @if ($product->is_custom_design)
                    <div class="card card-pad stack">
                        <div>
                            <p class="label">Pilihan rasa</p>
                            <div class="option-list mt-2">
                                @foreach ($flavors as $flavor)
                                    <span class="option-pill"><span class="dot" style="background: {{ $flavor->color }}"></span>{{ $flavor->name }} @if ($flavor->extra_price)<span class="subtle">+{{ rupiah($flavor->extra_price) }}</span>@endif</span>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <p class="label">Pilihan ukuran</p>
                            <div class="option-list mt-2">
                                @foreach ($sizes as $size)
                                    <span class="option-pill">{{ $size->diameter_cm }} cm, {{ $size->portions }} porsi <strong>{{ rupiah($size->price) }}</strong></span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <a href="{{ safe_route('pesan.create', ['desain' => $product->slug]) }}" class="btn btn-amber btn-lg btn-block">Pesan desain ini <x-icon name="arrow-right"/></a>
                    <p class="help text-center">Pesanan dibuat minimal 2 hari sebelum jadwal ambil.</p>
                @else
                    <div class="alert {{ $product->stock > 0 ? 'alert-success' : 'alert-warning' }}">
                        <x-icon name="{{ $product->stock > 0 ? 'check-circle' : 'info' }}"/>
                        <div>{{ $product->stock > 0 ? 'Tersedia '.$product->stock.' di outlet hari ini. Beli langsung di kasir Bake In.' : 'Stok sedang habis. Silakan cek kembali besok pagi.' }}</div>
                    </div>
                    <a href="{{ safe_route('pesan.create') }}" class="btn btn-outline btn-block">Ingin kue sesuai keinginan? Pesan custom cake</a>
                @endif
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="section-head mt-8" style="margin-top: var(--sp-12)">
                <h2 class="display" style="font-size: var(--fs-2xl)">Mungkin kamu juga suka</h2>
            </div>
            <div class="product-grid">
                @foreach ($related as $item)
                    @include('katalog._card', ['product' => $item, 'startPrice' => $sizes->min('price')])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
````

**`routes/web/katalog.php`** (versi akhir, timpa isi sebelumnya)

````php
<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\BerandaController;
use App\Http\Controllers\Katalog\KatalogController;
use App\Http\Controllers\Katalog\KategoriController;
use App\Http\Controllers\Katalog\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman publik (use case "Melihat Katalog Kue")
Route::get('/', BerandaController::class)->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{product:slug}', [KatalogController::class, 'show'])->name('katalog.show');

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buka `/katalog` lalu klik salah satu kue.

**Commit:**

````bash
git add app/Http/Controllers/Katalog/KatalogController.php resources/views/katalog/index.blade.php resources/views/katalog/show.blade.php routes/web/katalog.php
git commit -m "feat(katalog): halaman daftar dan detail katalog"
git push
````

### Langkah 9: API katalog

**Pesan commit:** `feat(katalog): API GET produk dan kategori`

API katalog bersifat publik seperti halaman katalog. Resource mengatur bentuk JSON, misalnya `image_url` lengkap dan kategori bertingkat.

**`app/Http/Resources/ProductResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'price_label' => rupiah($this->price),
            'stock' => $this->stock,
            'is_custom_design' => $this->is_custom_design,
            'is_active' => $this->is_active,
            'image_url' => $this->imageUrl(),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
        ];
    }
}
````

**`app/Http/Resources/CategoryResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'products_count' => $this->whenCounted('products'),
            'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
````

**`app/Http/Controllers/Api/Katalog/ProductApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * REST API Produk (GET). Pemilik: Galih Irgy Fachridza
 */
class ProductApiController extends Controller
{
    /** GET /api/v1/products?kategori=slug&q=kata */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::active()->with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori'))))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->orderBy('name')
            ->paginate(20);

        return ProductResource::collection($products);
    }

    /** GET /api/v1/products/{slug} */
    public function show(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product->load('category'));
    }
}
````

**`app/Http/Controllers/Api/Katalog/CategoryApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * REST API Kategori (GET). Pemilik: Galih Irgy Fachridza
 */
class CategoryApiController extends Controller
{
    /** GET /api/v1/categories */
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::withCount('products')->orderBy('name')->get());
    }

    /** GET /api/v1/categories/{id} */
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category->load(['products' => fn ($q) => $q->active()])->loadCount('products'));
    }
}
````

**`routes/api/katalog.php`**

````php
<?php

/*
| REST API modul Katalog. Pemilik: Galih Irgy Fachridza
| Data katalog bersifat publik, sama seperti halaman katalog di web.
*/

use App\Http\Controllers\Api\Katalog\CategoryApiController;
use App\Http\Controllers\Api\Katalog\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductApiController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductApiController::class, 'show'])->name('products.show');
Route::get('/categories', [CategoryApiController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryApiController::class, 'show'])->name('categories.show');
````

**Cek:**

````bash
curl -s http://127.0.0.1:8000/api/v1/products -H "Accept: application/json"
````

Hasil yang diharapkan: JSON daftar produk.

**Commit:**

````bash
git add app/Http/Resources/ProductResource.php app/Http/Resources/CategoryResource.php app/Http/Controllers/Api/Katalog/ProductApiController.php app/Http/Controllers/Api/Katalog/CategoryApiController.php routes/api/katalog.php
git commit -m "feat(katalog): API GET produk dan kategori"
git push
````

### Langkah 10: Test CRUD katalog

**Pesan commit:** `test(katalog): feature test CRUD produk dan kategori`

Menguji halaman publik, tambah produk dengan foto, validasi, ubah, soft delete, CRUD kategori, serta larangan menghapus kategori yang masih dipakai produk.

**`tests/Feature/Katalog/ProductCrudTest.php`**

````php
<?php

namespace Tests\Feature\Katalog;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** CRUD produk dan halaman katalog. Pemilik: Galih Irgy Fachridza */
class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_publik_katalog_tampil(): void
    {
        $product = Product::where('is_custom_design', true)->first();

        $this->get(route('home'))->assertOk()->assertSee('Rayakan momen');
        $this->get(route('katalog.index'))->assertOk()->assertSee($product->name);
        $this->get(route('katalog.index', ['q' => 'tidak-ada-kue-ini']))->assertOk()->assertSee('Kue tidak ditemukan');
        $this->get(route('katalog.show', $product))->assertOk()->assertSee('Pesan desain ini');
    }

    public function test_kasir_melihat_daftar_dan_form_produk(): void
    {
        $this->actingAs($this->kasir())->get(route('produk.index'))->assertOk();
        $this->actingAs($this->kasir())->get(route('produk.create'))->assertOk();
    }

    public function test_menambah_produk_dengan_foto(): void
    {
        $this->actingAs($this->admin())->post(route('produk.store'), [
            'category_id' => 2,
            'name' => 'Bolu Pandan Keju',
            'description' => 'Bolu lembut',
            'price' => 45000,
            'stock' => 6,
            'image' => UploadedFile::fake()->image('bolu.jpg', 600, 400),
            'is_custom_design' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('produk.index'));

        $product = Product::where('name', 'Bolu Pandan Keju')->firstOrFail();
        $this->assertSame('bolu-pandan-keju', $product->slug);
        $this->assertNotNull($product->image);
    }

    public function test_validasi_produk(): void
    {
        $this->actingAs($this->admin())->post(route('produk.store'), [
            'category_id' => 999,
            'name' => 'ab',
            'price' => 10,
            'stock' => -1,
            'image' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['category_id', 'name', 'price', 'stock', 'image']);
    }

    public function test_mengubah_dan_menghapus_produk(): void
    {
        $product = Product::where('is_custom_design', false)->first();

        $this->actingAs($this->admin())->put(route('produk.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'price' => 30000,
            'stock' => 2,
            'is_custom_design' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('produk.index'));
        $this->assertSame(30000, $product->fresh()->price);

        $this->actingAs($this->admin())->delete(route('produk.destroy', $product))->assertRedirect();
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_produk(): void
    {
        $this->actingAs($this->pelanggan())->get(route('produk.index'))->assertForbidden();
    }
}
````

**`tests/Feature/Katalog/KategoriCrudTest.php`**

````php
<?php

namespace Tests\Feature\Katalog;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** CRUD kategori. Pemilik: Galih Irgy Fachridza */
class KategoriCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_kategori_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('kategori.index'))->assertOk();
        $this->actingAs($this->kasir())->get(route('kategori.create'))->assertOk();
    }

    public function test_crud_kategori(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('kategori.store'), ['name' => 'Kue Kering'])->assertRedirect(route('kategori.index'));
        $category = Category::where('name', 'Kue Kering')->firstOrFail();

        $this->actingAs($admin)->put(route('kategori.update', $category), ['name' => 'Kue Kering Lebaran'])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Kue Kering Lebaran']);

        $this->actingAs($admin)->delete(route('kategori.destroy', $category))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_validasi_nama_kategori(): void
    {
        $this->actingAs($this->admin())->post(route('kategori.store'), ['name' => 'ab'])->assertSessionHasErrors('name');
        $this->actingAs($this->admin())->post(route('kategori.store'), ['name' => Category::first()->name])->assertSessionHasErrors('name');
    }

    public function test_kategori_berisi_produk_tidak_bisa_dihapus(): void
    {
        $category = Category::has('products')->first();

        $this->actingAs($this->admin())->delete(route('kategori.destroy', $category))->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_pelanggan_tidak_bisa_mengelola_kategori(): void
    {
        $this->actingAs($this->pelanggan())->get(route('kategori.index'))->assertForbidden();
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Katalog
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Katalog/ProductCrudTest.php tests/Feature/Katalog/KategoriCrudTest.php
git commit -m "test(katalog): feature test CRUD produk dan kategori"
git push
````

### Langkah 11: Test API katalog

**Pesan commit:** `test(katalog): feature test API katalog`

Menguji bentuk JSON daftar dan detail produk serta kategori, termasuk 404 berformat JSON.

**`tests/Feature/Katalog/KatalogApiTest.php`**

````php
<?php

namespace Tests\Feature\Katalog;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** API GET produk dan kategori. Pemilik: Galih Irgy Fachridza */
class KatalogApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_api_daftar_produk(): void
    {
        $this->getJson('/api/v1/products')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'price', 'stock', 'category']]]);
    }

    public function test_api_detail_produk_berdasarkan_slug(): void
    {
        $product = Product::first();

        $this->getJson('/api/v1/products/'.$product->slug)->assertOk()->assertJsonPath('data.name', $product->name);
    }

    public function test_api_kategori(): void
    {
        $category = Category::first();

        $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(Category::count(), 'data');
        $this->getJson('/api/v1/categories/'.$category->id)->assertOk()->assertJsonPath('data.name', $category->name);
        $this->getJson('/api/v1/categories/9999')->assertNotFound();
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
git add tests/Feature/Katalog/KatalogApiTest.php
git commit -m "test(katalog): feature test API katalog"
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
4. Buka GitHub, buat **Pull Request** dari `feature/galih-katalog` ke `develop` (bukan ke `main`). Isi deskripsi dengan daftar fitur dan hasil `php artisan test`.
5. Minta satu anggota lain mereview. Setelah disetujui, merge Pull Request tersebut.

## 6. Kaitan dengan rubrik

| Komponen | Bukti di modul ini |
|---|---|
| Kesesuaian desain dan implementasi | Tampilan mengikuti palet dan tipografi Figma lewat `tokens.css` dan CSS modul kamu |
| Kualitas CRUD dan validasi | Produk (tabel `products`) lengkap dengan unggah foto dan soft delete, ditambah CRUD kategori sebagai pengelompok produk. Halaman dengan FormRequest dan pesan galat berbahasa Indonesia |
| API | Route di `routes/api/katalog.php`, controller di `app/Http/Controllers/Api/Katalog`, keluaran JSON lewat Resource |
| Middleware dan proteksi akses | `role:` di route, policy atau `authorize()` di FormRequest, diuji di folder `tests/Feature/Katalog` |
| Git | 11 commit dari panduan ini, ditambah commit perbaikan kamu sendiri (target lebih dari 10) |

