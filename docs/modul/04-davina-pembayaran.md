# Modul 4: Pembayaran, Kasir POS, dan Laporan

**Pemilik:** Davina Farodisa (109062500068)  
**Branch kerja:** `feature/davina-pembayaran`  
**Jumlah langkah:** 13 commit

Panduan ini membangun ulang modul milikmu langkah demi langkah sampai hasilnya sama persis dengan web Bake In yang sudah jadi. Satu langkah sama dengan satu commit. Kerjakan berurutan, jalankan bagian **Cek** di setiap langkah, lalu commit dengan pesan yang sudah disediakan.

> Penting: commit harus dibuat dari laptop dan akun GitHub kamu sendiri. Penilaian Git dihitung per anggota dari riwayat commit, jadi jangan minta teman meng-commit untukmu.

## 1. Cakupan modul

**Use case APSI yang kamu kerjakan:**

- Membayar Pesanan: memilih metode pembayaran (QRIS atau transfer) dan mengunggah bukti
- Melayani Transaksi POS: memilih produk, menerima pembayaran, mencetak struk
- Membuat Laporan dan mengekspornya ke CSV

**CRUD utama:** Metode pembayaran (tabel `payment_methods`) termasuk unggah gambar QRIS. Halaman: `/dashboard/metode-bayar`. Transaksi pembayaran tersimpan di tabel `payments`.

**REST API GET (JSON):**

- `GET /api/v1/payment-methods` daftar metode aktif (`?for=online` atau `?for=pos`)
- `GET /api/v1/payment-methods/{id}` detail metode
- `GET /api/v1/payments` daftar pembayaran (pelanggan hanya miliknya)
- `GET /api/v1/payments/{id}` detail pembayaran (403 jika milik orang lain)

**File milikmu** (hanya file ini yang kamu buat atau ubah):

````text
app/Http/Controllers/Api/Pembayaran/PaymentApiController.php
app/Http/Controllers/Api/Pembayaran/PaymentMethodApiController.php
app/Http/Controllers/Pembayaran/KasirController.php
app/Http/Controllers/Pembayaran/LaporanController.php
app/Http/Controllers/Pembayaran/MetodeBayarController.php
app/Http/Controllers/Pembayaran/PembayaranController.php
app/Http/Controllers/Pembayaran/StrukController.php
app/Http/Requests/Pembayaran/LaporanRequest.php
app/Http/Requests/Pembayaran/PaymentMethodRequest.php
app/Http/Requests/Pembayaran/StorePosRequest.php
app/Http/Requests/Pembayaran/UploadProofRequest.php
app/Http/Resources/PaymentMethodResource.php
app/Http/Resources/PaymentResource.php
database/seeders/PembayaranSeeder.php
public/css/kasir.css
public/css/laporan.css
public/css/pembayaran.css
public/js/kasir.js
public/js/upload-bukti.js
resources/views/pembayaran/bayar.blade.php
resources/views/pembayaran/kasir.blade.php
resources/views/pembayaran/laporan.blade.php
resources/views/pembayaran/metode/form.blade.php
resources/views/pembayaran/metode/index.blade.php
resources/views/pembayaran/struk.blade.php
routes/api/pembayaran.php
routes/web/pembayaran.php
tests/Feature/Pembayaran/LaporanTest.php
tests/Feature/Pembayaran/PaymentMethodCrudTest.php
tests/Feature/Pembayaran/PosTest.php
tests/Feature/Pembayaran/UploadProofTest.php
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
git checkout -b feature/davina-pembayaran
````

## 3. Ketergantungan dengan modul lain

Modul ini memakai data atau fitur dari modul Akun (Abiyyu), Katalog (Galih), Pesanan (Nabila). Kamu tetap boleh mulai mengerjakan langkah awal kapan saja. Sebelum menjalankan **Cek** yang membutuhkan data modul tersebut, pastikan modul itu sudah digabung ke `develop`, lalu tarik ke branch kamu:

````bash
git checkout develop
git pull origin develop
git checkout feature/davina-pembayaran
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
git push -u origin feature/davina-pembayaran
````

### Langkah 1: Seeder metode bayar

**Pesan commit:** `feat(pembayaran): seeder metode pembayaran dengan gambar QRIS`

Menyalin gambar QRIS contoh dari `public/images/qris-bakein.png` ke storage publik, lalu membuat metode QRIS, Transfer BCA, Transfer Mandiri, Tunai, dan Kartu Debit.

**`database/seeders/PembayaranSeeder.php`**

````php
<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        // Salin gambar QRIS contoh ke storage publik.
        $qrisPath = 'qris/qris-bakein.png';
        if (! Storage::disk('public')->exists($qrisPath) && file_exists(public_path('images/qris-bakein.png'))) {
            Storage::disk('public')->put($qrisPath, file_get_contents(public_path('images/qris-bakein.png')));
        }

        $methods = [
            ['name' => 'QRIS Bake In', 'type' => 'qris', 'qris_image' => $qrisPath, 'for_online' => true, 'for_pos' => true],
            ['name' => 'Transfer BCA', 'type' => 'transfer', 'bank_name' => 'BCA', 'account_number' => '5270824891', 'account_name' => 'Bake In Purwokerto', 'for_online' => true, 'for_pos' => false],
            ['name' => 'Transfer Mandiri', 'type' => 'transfer', 'bank_name' => 'Mandiri', 'account_number' => '1390012345678', 'account_name' => 'Bake In Purwokerto', 'for_online' => true, 'for_pos' => false],
            ['name' => 'Tunai', 'type' => 'tunai', 'for_online' => false, 'for_pos' => true],
            ['name' => 'Kartu Debit', 'type' => 'debit', 'for_online' => false, 'for_pos' => true],
        ];

        foreach ($methods as $data) {
            PaymentMethod::updateOrCreate(['name' => $data['name']], $data + ['is_active' => true]);
        }
    }
}
````

**Cek:**

````bash
php artisan storage:link
php artisan migrate:fresh --seed
````

Hasil yang diharapkan: Seeder berjalan, file `storage/app/public/qris/qris-bakein.png` ada.

**Commit:**

````bash
git add database/seeders/PembayaranSeeder.php
git commit -m "feat(pembayaran): seeder metode pembayaran dengan gambar QRIS"
git push
````

### Langkah 2: FormRequest metode bayar

**Pesan commit:** `feat(pembayaran): validasi metode pembayaran`

Transfer wajib nama bank, nomor rekening (6 sampai 20 digit), dan atas nama. QRIS wajib gambar saat pertama dibuat. Tunai tidak boleh dipakai untuk pesanan online. Minimal satu tempat penggunaan harus dipilih.

**`app/Http/Requests/Pembayaran/PaymentMethodRequest.php`**

````php
<?php

namespace App\Http\Requests\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi tambah/ubah metode pembayaran. Pemilik: Davina Farodisa
 */
class PaymentMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'account_number' => preg_replace('/\s+/', '', (string) $this->input('account_number')) ?: null,
            'for_online' => $this->boolean('for_online'),
            'for_pos' => $this->boolean('for_pos'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $method = $this->route('metode');
        $needsQris = $this->input('type') === 'qris' && ! $method?->qris_image;

        return [
            'name' => ['required', 'string', 'min:3', 'max:60', Rule::unique('payment_methods', 'name')->ignore($method?->id)],
            'type' => ['required', Rule::in(array_keys(PaymentMethod::TYPES))],
            'bank_name' => ['nullable', 'required_if:type,transfer', 'string', 'max:40'],
            'account_number' => ['nullable', 'required_if:type,transfer', 'regex:/^[0-9]{6,20}$/'],
            'account_name' => ['nullable', 'required_if:type,transfer', 'string', 'max:80'],
            'qris_image' => [$needsQris ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'for_online' => ['boolean'],
            'for_pos' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if (! $this->boolean('for_online') && ! $this->boolean('for_pos')) {
                $v->errors()->add('for_online', 'Pilih minimal satu tempat penggunaan: pesanan online atau Kasir POS.');
            }
            if ($this->input('type') === 'tunai' && $this->boolean('for_online')) {
                $v->errors()->add('for_online', 'Pembayaran tunai hanya bisa dipakai di Kasir POS.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'bank_name.required_if' => 'Nama bank wajib diisi untuk metode transfer.',
            'account_number.required_if' => 'Nomor rekening wajib diisi untuk metode transfer.',
            'account_number.regex' => 'Nomor rekening hanya berisi 6 sampai 20 digit angka.',
            'account_name.required_if' => 'Nama pemilik rekening wajib diisi untuk metode transfer.',
            'qris_image.required' => 'Unggah gambar QRIS agar pelanggan bisa memindai kode pembayaran.',
        ];
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Pembayaran/PaymentMethodRequest.php
````

Hasil yang diharapkan: Tidak ada galat sintaks.

**Commit:**

````bash
git add app/Http/Requests/Pembayaran/PaymentMethodRequest.php
git commit -m "feat(pembayaran): validasi metode pembayaran"
git push
````

### Langkah 3: CRUD metode bayar

**Pesan commit:** `feat(pembayaran): CRUD metode pembayaran dengan gambar QRIS`

Hanya admin. Metode yang sudah dipakai transaksi tidak bisa dihapus agar riwayat tetap utuh, cukup dinonaktifkan. Kolom form berubah sesuai jenis metode.

**`routes/web/pembayaran.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\MetodeBayarController;
use Illuminate\Support\Facades\Route;

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});
````

**`app/Http/Controllers/Pembayaran/MetodeBayarController.php`**

````php
<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD metode pembayaran (QRIS, transfer, tunai, debit). Pemilik: Davina Farodisa
 */
class MetodeBayarController extends Controller
{
    public function index(Request $request): View
    {
        $methods = PaymentMethod::withCount('payments')
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->orderBy('type')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.metode.index', compact('methods'));
    }

    public function create(): View
    {
        return view('pembayaran.metode.form', ['method' => new PaymentMethod(['type' => 'transfer', 'for_online' => true, 'is_active' => true])]);
    }

    public function store(PaymentMethodRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        if ($request->hasFile('qris_image')) {
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $method = PaymentMethod::create($data);

        return redirect()->route('metode-bayar.index')->with('success', 'Metode '.$method->name.' berhasil ditambahkan.');
    }

    public function show(PaymentMethod $metode): RedirectResponse
    {
        return redirect()->route('metode-bayar.edit', $metode);
    }

    public function edit(PaymentMethod $metode): View
    {
        return view('pembayaran.metode.form', ['method' => $metode]);
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $metode): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('qris_image')) {
            if ($metode->qris_image) {
                Storage::disk('public')->delete($metode->qris_image);
            }
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $metode->update($data);

        return redirect()->route('metode-bayar.index')->with('success', 'Metode '.$metode->name.' berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $metode): RedirectResponse
    {
        if ($metode->payments()->exists()) {
            return back()->with('error', 'Metode '.$metode->name.' sudah dipakai di transaksi. Nonaktifkan saja agar riwayat tetap utuh.');
        }

        if ($metode->qris_image) {
            Storage::disk('public')->delete($metode->qris_image);
        }
        $metode->delete();

        return redirect()->route('metode-bayar.index')->with('success', 'Metode '.$metode->name.' dihapus.');
    }

    private function payload(PaymentMethodRequest $request): array
    {
        $data = $request->safe()->except('qris_image');
        if ($data['type'] !== 'transfer') {
            $data['bank_name'] = $data['account_number'] = $data['account_name'] = null;
        }

        return $data;
    }
}
````

**`resources/views/pembayaran/metode/index.blade.php`**

````blade
{{-- Daftar metode pembayaran. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Metode Pembayaran')
@section('page_title', 'Metode Pembayaran')
@section('page_subtitle', 'Atur QRIS, rekening transfer, dan pembayaran di kasir')

@section('content')
<div class="content-head">
    <div>
        <h2>Daftar metode</h2>
        <p>Metode aktif tampil di halaman bayar pelanggan dan Kasir POS sesuai pengaturannya.</p>
    </div>
    <a href="{{ route('metode-bayar.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah metode</a>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" class="toolbar">
            <select class="select" name="type" aria-label="Filter jenis" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\PaymentMethod::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>
    @if ($methods->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="wallet" class="icon-lg"/></span><h3>Belum ada metode</h3><p>Tambahkan metode pembayaran pertama.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Metode</th><th>Jenis</th><th>Detail</th><th>Dipakai di</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($methods as $method)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <span class="thumb-art method-thumb">@if ($method->qrisUrl())<img src="{{ $method->qrisUrl() }}" alt="" class="thumb">@else<x-icon name="{{ $method->type === 'tunai' ? 'cash' : 'card' }}"/>@endif</span>
                                <div><strong>{{ $method->name }}</strong><span>{{ $method->payments_count }} transaksi</span></div>
                            </div>
                        </td>
                        <td>{{ $method->typeLabel() }}</td>
                        <td class="small">
                            @if ($method->type === 'transfer'){{ $method->bank_name }} {{ $method->account_number }}<br><span class="subtle">a.n. {{ $method->account_name }}</span>
                            @elseif ($method->type === 'qris')Gambar QRIS terpasang
                            @else<span class="subtle">Dibayar di outlet</span>@endif
                        </td>
                        <td class="small">
                            @if ($method->for_online)<span class="badge badge-amber">Online</span>@endif
                            @if ($method->for_pos)<span class="badge badge-brand">POS</span>@endif
                        </td>
                        <td>@if ($method->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('metode-bayar.edit', $method) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('metode-bayar.destroy', $method) }}" data-confirm="Hapus {{ $method->name }}?" data-confirm-text="Metode yang sudah dipakai transaksi tidak bisa dihapus, cukup dinonaktifkan." data-confirm-ok="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $method->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">{{ $methods->total() }} metode</span>
            {{ $methods->links() }}
        </div>
    @endif
</div>
@endsection
````

**`resources/views/pembayaran/metode/form.blade.php`**

````blade
{{-- Form tambah/ubah metode pembayaran. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@php $editing = $method->exists; @endphp
@section('title', $editing ? 'Ubah Metode' : 'Tambah Metode')
@section('page_title', $editing ? 'Ubah '.$method->name : 'Tambah Metode Pembayaran')
@section('page_subtitle', 'Metode Pembayaran')

@section('content')
<a href="{{ route('metode-bayar.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar metode</a>
<form method="POST" action="{{ $editing ? route('metode-bayar.update', $method) : route('metode-bayar.store') }}" enctype="multipart/form-data" class="card" data-method-form novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card-body form">
        <div class="grid-2">
            <div class="field @error('name') has-error @enderror">
                <label class="label" for="name">Nama metode</label>
                <input class="input" id="name" name="name" value="{{ old('name', $method->name) }}" required maxlength="60" placeholder="Contoh: Transfer BRI">
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('type') has-error @enderror">
                <label class="label" for="type">Jenis</label>
                <select class="select" id="type" name="type" required data-type-select>
                    @foreach (\App\Models\PaymentMethod::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('type', $method->type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid-3" data-show-for="transfer">
            <div class="field @error('bank_name') has-error @enderror">
                <label class="label" for="bank_name">Nama bank</label>
                <input class="input" id="bank_name" name="bank_name" value="{{ old('bank_name', $method->bank_name) }}" maxlength="40" placeholder="BCA">
                @error('bank_name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('account_number') has-error @enderror">
                <label class="label" for="account_number">Nomor rekening</label>
                <input class="input" id="account_number" name="account_number" value="{{ old('account_number', $method->account_number) }}" inputmode="numeric" maxlength="24" placeholder="1234567890">
                @error('account_number')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('account_name') has-error @enderror">
                <label class="label" for="account_name">Atas nama</label>
                <input class="input" id="account_name" name="account_name" value="{{ old('account_name', $method->account_name) }}" maxlength="80" placeholder="Bake In Purwokerto">
                @error('account_name')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="field @error('qris_image') has-error @enderror" data-show-for="qris">
            <label class="label" for="qris_image">Gambar QRIS <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
            <div class="image-field">
                <img id="qris-preview" src="{{ $method->qrisUrl() }}" alt="Pratinjau QRIS" class="file-preview qris-preview {{ $method->qrisUrl() ? '' : 'hidden' }}">
                <input class="input" type="file" id="qris_image" name="qris_image" accept="image/jpeg,image/png,image/webp" data-preview="qris-preview" style="max-width:360px">
            </div>
            @error('qris_image')<p class="error">{{ $message }}</p>@else<p class="help">Gambar ini yang dipindai pelanggan di halaman bayar dan di kasir.</p>@enderror
        </div>

        <div class="field @error('for_online') has-error @enderror">
            <span class="label">Dipakai di</span>
            <div class="row" style="gap: var(--sp-5); flex-wrap: wrap">
                <input type="hidden" name="for_online" value="0">
                <label class="check"><input type="checkbox" name="for_online" value="1" @checked(old('for_online', $method->for_online))> Pesanan online</label>
                <input type="hidden" name="for_pos" value="0">
                <label class="check"><input type="checkbox" name="for_pos" value="1" @checked(old('for_pos', $method->for_pos))> Kasir POS</label>
            </div>
            @error('for_online')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <input type="hidden" name="is_active" value="0">
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $method->is_active))> Aktifkan metode ini</label>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('metode-bayar.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan perubahan' : 'Simpan metode' }}</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var select = document.querySelector('[data-type-select]');
        var sync = function () {
            document.querySelectorAll('[data-show-for]').forEach(function (el) {
                el.classList.toggle('hidden', el.dataset.showFor !== select.value);
            });
        };
        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
````

**`public/css/pembayaran.css`**

````css
/* ==========================================================
   pembayaran.css : halaman bayar, metode bayar, struk.
   Pemilik: Davina Farodisa
   ========================================================== */
.pay-layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: var(--sp-6); align-items: start; }

.method-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: var(--sp-3); clear: both; }
.method-option { position: relative; cursor: pointer; }
.method-option input { position: absolute; opacity: 0; pointer-events: none; }
.method-body { display: flex; align-items: center; gap: var(--sp-3); padding: var(--sp-3) var(--sp-4); border: 1.5px solid var(--c-border); border-radius: var(--r-md); background: var(--c-surface); }
.method-body > span:last-child { display: grid; }
.method-option input:checked + .method-body { border-color: var(--c-amber); background: var(--c-amber-50); box-shadow: var(--ring); }
.method-option input:focus-visible + .method-body { box-shadow: var(--ring); }
.method-icon { width: 36px; height: 36px; border-radius: var(--r-sm); background: var(--c-cream); color: var(--c-brand); display: grid; place-items: center; flex: none; }
.method-detail { margin-top: var(--sp-5); }

.qris-box { display: flex; gap: var(--sp-5); align-items: center; padding: var(--sp-4); border: 1px dashed var(--c-border-strong); border-radius: var(--r-md); background: var(--c-surface-2); }
.qris-image { width: 240px; height: 240px; object-fit: contain; background: #fff; border-radius: var(--r-sm); border: 1px solid var(--c-border); padding: 8px; flex: none; }
.bank-box { display: grid; gap: var(--sp-2); padding: var(--sp-4); border: 1px dashed var(--c-border-strong); border-radius: var(--r-md); background: var(--c-surface-2); }
.account-no { font-size: var(--fs-xl); letter-spacing: .04em; font-variant-numeric: tabular-nums; }

.upload-drop { display: grid; place-items: center; min-height: 180px; margin-top: var(--sp-4); border: 2px dashed var(--c-border-strong); border-radius: var(--r-md); background: var(--c-surface-2); cursor: pointer; padding: var(--sp-4); text-align: center; clear: both; }
.upload-drop:hover { border-color: var(--c-amber); }
.upload-drop .file-preview { max-height: 260px; width: auto; }
.upload-hint { display: grid; justify-items: center; gap: 4px; color: var(--c-muted); }
input[type=file]:focus-visible + * , .upload-drop:focus-within { box-shadow: var(--ring); }

.method-thumb { display: grid; place-items: center; color: var(--c-brand); background: var(--c-cream); }
.qris-preview { width: 160px; height: 160px; object-fit: contain; background: #fff; }
.text-warning { color: var(--c-warning); }

/* Struk */
.struk-page { background: var(--c-bg); padding: var(--sp-8) var(--sp-4); }
.receipt { max-width: 360px; margin: 0 auto; background: #fff; padding: var(--sp-6); border-radius: var(--r-md); box-shadow: var(--shadow-md); font-size: var(--fs-sm); font-variant-numeric: tabular-nums; }
.receipt-head { display: grid; justify-items: center; text-align: center; gap: 2px; padding-bottom: var(--sp-4); border-bottom: 1px dashed var(--c-border-strong); color: var(--c-muted); }
.receipt-brand { font-family: var(--font-display); font-size: var(--fs-2xl); color: var(--c-text); font-weight: 400; }
.receipt-meta, .receipt-total { display: grid; gap: 4px; padding: var(--sp-3) 0; border-bottom: 1px dashed var(--c-border-strong); }
.receipt-meta div, .receipt-total div { display: flex; justify-content: space-between; gap: var(--sp-3); }
.receipt-meta span:first-child { color: var(--c-muted); }
.receipt-items { list-style: none; margin: 0; padding: var(--sp-3) 0; display: grid; gap: var(--sp-2); border-bottom: 1px dashed var(--c-border-strong); }
.receipt-sub { color: var(--c-muted); font-size: var(--fs-xs); }
.receipt-total .grand { font-weight: 700; font-size: var(--fs-lg); }
.receipt-foot { text-align: center; color: var(--c-muted); padding-top: var(--sp-4); font-size: var(--fs-xs); }
.receipt-actions { display: flex; justify-content: center; gap: var(--sp-3); margin-top: var(--sp-6); }

@media print {
    .no-print { display: none !important; }
    .struk-page { background: #fff; padding: 0; }
    .receipt { box-shadow: none; padding: 0; max-width: 80mm; }
}
@media (max-width: 960px) {
    .pay-layout { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 560px) {
    .qris-box { flex-direction: column; text-align: center; }
    .qris-image { width: 200px; height: 200px; }
}
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Sebagai admin buka `/dashboard/metode-bayar`, tambah metode Transfer BRI.

**Commit:**

````bash
git add routes/web/pembayaran.php app/Http/Controllers/Pembayaran/MetodeBayarController.php resources/views/pembayaran/metode/index.blade.php resources/views/pembayaran/metode/form.blade.php public/css/pembayaran.css
git commit -m "feat(pembayaran): CRUD metode pembayaran dengan gambar QRIS"
git push
````

### Langkah 4: Bayar pesanan (use case Membayar Pesanan)

**Pesan commit:** `feat(pembayaran): halaman bayar dan unggah bukti`

Halaman menampilkan gambar QRIS yang bisa dipindai (bukan hanya teks NMID) atau nomor rekening dengan tombol salin. Setelah bukti diunggah, pembayaran berstatus Menunggu dan pesanan menjadi Menunggu Verifikasi. Hak akses memakai `OrderPolicy::pay` milik modul Pesanan.

**`routes/web/pembayaran.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});
````

**`app/Http/Requests/Pembayaran/UploadProofRequest.php`**

````php
<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi use case "Membayar Pesanan" (Memilih Metode dan Mengunggah Bukti).
 * Pemilik: Davina Farodisa
 */
class UploadProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('pay', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return [
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->where('is_active', true)->where('for_online', true)],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method_id.required' => 'Pilih metode pembayaran yang kamu gunakan.',
            'payment_method_id.exists' => 'Metode pembayaran tidak tersedia untuk pesanan online.',
            'proof_image.required' => 'Unggah foto atau tangkapan layar bukti pembayaran.',
            'proof_image.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ];
    }
}
````

**`app/Http/Controllers/Pembayaran/PembayaranController.php`**

````php
<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\UploadProofRequest;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Membayar Pesanan". Pemilik: Davina Farodisa
 */
class PembayaranController extends Controller
{
    public function create(Request $request, Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('pay', $order)) {
            return redirect()->route('pesanan.show', $order)->with('info', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        $order->load(['items.flavor', 'items.cakeSize', 'latestPayment']);
        $methods = PaymentMethod::where('is_active', true)->where('for_online', true)->orderBy('type')->get();

        return view('pembayaran.bayar', compact('order', 'methods'));
    }

    public function store(UploadProofRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order) {
            $order->payments()->create([
                'payment_method_id' => $request->integer('payment_method_id'),
                'amount' => $order->total,
                'proof_image' => $request->file('proof_image')->store('bukti', 'public'),
                'status' => 'menunggu',
            ]);
            $order->changeStatus('menunggu_verifikasi', $request->user(), 'Bukti pembayaran diunggah pelanggan.');
        });

        return redirect()->route('pesanan.show', $order)->with('success', 'Bukti pembayaran terkirim. Admin akan memeriksanya maksimal 1 x 24 jam.');
    }
}
````

**`resources/views/pembayaran/bayar.blade.php`**

````blade
{{-- Halaman bayar pesanan online. Pemilik: Davina Farodisa --}}
@extends('layouts.publik')
@section('title', 'Bayar Pesanan '.$order->code)

@section('content')
@php $item = $order->items->first(); $selected = (int) old('payment_method_id', $methods->first()?->id); @endphp
<section class="page">
    <div class="container">
        <a href="{{ safe_route('pesanan.show', $order) }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke detail pesanan</a>
        <div class="page-head">
            <span class="eyebrow">Pembayaran</span>
            <h1 class="display">Selesaikan pembayaran</h1>
            <p class="muted">Bayar sesuai total, lalu unggah bukti agar admin bisa memverifikasi pesananmu.</p>
        </div>

        @if ($order->latestPayment?->status === 'ditolak')
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div><strong>Bukti sebelumnya ditolak.</strong> {{ $order->latestPayment->note }}</div></div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store', $order) }}" enctype="multipart/form-data" class="pay-layout" data-pay-form novalidate>
            @csrf
            <div class="stack" style="--gap: var(--sp-5)">
                <fieldset class="card card-pad order-step @error('payment_method_id') has-error @enderror">
                    <legend><span class="step-no">1</span> Pilih metode pembayaran</legend>
                    <div class="method-list mt-4">
                        @foreach ($methods as $method)
                            <label class="method-option">
                                <input type="radio" name="payment_method_id" value="{{ $method->id }}" data-method-target="method-{{ $method->id }}" @checked($selected === $method->id) required>
                                <span class="method-body">
                                    <span class="method-icon"><x-icon name="{{ $method->type === 'qris' ? 'qr' : 'card' }}"/></span>
                                    <span><strong>{{ $method->name }}</strong><span class="subtle xsmall">{{ $method->typeLabel() }}</span></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method_id')<p class="error">{{ $message }}</p>@enderror

                    @foreach ($methods as $method)
                        <div class="method-detail {{ $selected === $method->id ? '' : 'hidden' }}" id="method-{{ $method->id }}">
                            @if ($method->type === 'qris')
                                <div class="qris-box">
                                    @if ($method->qrisUrl())
                                        <img src="{{ $method->qrisUrl() }}" alt="Kode QRIS {{ $method->name }}" class="qris-image" width="240" height="240">
                                    @endif
                                    <div class="stack" style="--gap: var(--sp-2)">
                                        <strong>Pindai kode QRIS ini</strong>
                                        <p class="small muted">Buka aplikasi m-banking atau dompet digital, pindai kode, lalu masukkan nominal tepat <strong>{{ rupiah($order->total) }}</strong>.</p>
                                        <p class="small muted">Atas nama Bake In Purwokerto.</p>
                                    </div>
                                </div>
                            @else
                                <div class="bank-box">
                                    <span class="subtle xsmall">{{ $method->bank_name }} atas nama {{ $method->account_name }}</span>
                                    <div class="row-between">
                                        <strong class="account-no">{{ $method->account_number }}</strong>
                                        <button type="button" class="btn btn-outline btn-sm" data-copy="{{ $method->account_number }}"><x-icon name="copy" class="icon-sm"/> Salin</button>
                                    </div>
                                    <p class="small muted">Transfer tepat <strong>{{ rupiah($order->total) }}</strong> agar verifikasi lebih cepat.</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </fieldset>

                <fieldset class="card card-pad order-step form @error('proof_image') has-error @enderror">
                    <legend><span class="step-no">2</span> Unggah bukti pembayaran</legend>
                    <label class="upload-drop" for="proof_image">
                        <img id="proof-preview" alt="Pratinjau bukti bayar" class="file-preview hidden">
                        <span class="upload-hint" data-upload-hint><x-icon name="upload" class="icon-lg"/><strong>Pilih foto bukti bayar</strong><span class="subtle xsmall">JPG, PNG, atau WEBP, maksimal 2 MB</span></span>
                    </label>
                    <input class="visually-hidden" type="file" id="proof_image" name="proof_image" accept="image/jpeg,image/png,image/webp" data-preview="proof-preview" required>
                    @error('proof_image')<p class="error">{{ $message }}</p>@enderror
                </fieldset>
            </div>

            <aside class="order-summary card">
                <div class="card-pad stack" style="--gap: var(--sp-4)">
                    <h2 class="h4">Pesanan {{ $order->code }}</h2>
                    <dl class="summary-list">
                        <div><dt>Kue</dt><dd>{{ $item?->item_name }}</dd></div>
                        <div><dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd></div>
                        <div><dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd></div>
                        <div><dt>Diambil</dt><dd>{{ tanggal($order->pickup_at, 'j M Y, H.i') }}</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total bayar</span><strong>{{ rupiah($order->total) }}</strong></div>
                    <button type="submit" class="btn btn-amber btn-lg btn-block"><x-icon name="upload"/> Kirim bukti bayar</button>
                    <p class="help text-center">Admin memverifikasi maksimal 1 x 24 jam.</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/upload-bukti.js') }}" defer></script>
@endpush
````

**`public/js/upload-bukti.js`**

````js
/* ==========================================================
   upload-bukti.js : ganti detail metode bayar (QRIS atau rekening)
   dan validasi bukti sebelum dikirim. Pemilik: Davina Farodisa
   ========================================================== */
(function () {
    'use strict';

    var form = document.querySelector('[data-pay-form]');
    if (!form) { return; }

    form.addEventListener('change', function (e) {
        if (e.target.name === 'payment_method_id') {
            form.querySelectorAll('.method-detail').forEach(function (el) { el.classList.add('hidden'); });
            var target = document.getElementById(e.target.dataset.methodTarget);
            if (target) { target.classList.remove('hidden'); }
        }
        if (e.target.name === 'proof_image') {
            var hint = form.querySelector('[data-upload-hint]');
            if (hint) { hint.classList.toggle('hidden', e.target.files.length > 0 && e.target.value !== ''); }
        }
    });

    form.addEventListener('submit', function (e) {
        var file = form.querySelector('input[name="proof_image"]');
        if (!file.files.length) {
            e.preventDefault();
            if (window.BakeIn) { window.BakeIn.toast('Unggah foto bukti pembayaran terlebih dahulu.', 'error'); }
        }
    });
})();
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Masuk sebagai `amanda@contoh.id`, buka `/pesanan/BKI-0005/bayar`. Gambar QRIS harus tampil.

**Commit:**

````bash
git add routes/web/pembayaran.php app/Http/Requests/Pembayaran/UploadProofRequest.php app/Http/Controllers/Pembayaran/PembayaranController.php resources/views/pembayaran/bayar.blade.php public/js/upload-bukti.js
git commit -m "feat(pembayaran): halaman bayar dan unggah bukti"
git push
````

### Langkah 5: FormRequest POS

**Pesan commit:** `feat(pembayaran): validasi transaksi kasir POS`

Keranjang minimal 1 produk, produk custom tidak bisa dijual di POS, jumlah tidak boleh melebihi stok, dan uang tunai tidak boleh kurang dari total termasuk pajak 10%.

**`app/Http/Requests/Pembayaran/StorePosRequest.php`**

````php
<?php

namespace App\Http\Requests\Pembayaran;

use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi use case "Melayani Transaksi POS". Pemilik: Davina Farodisa
 */
class StorePosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name')) ?: null,
            'cash_received' => $this->filled('cash_received') ? (int) preg_replace('/\D/', '', (string) $this->input('cash_received')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('is_active', true)->where('is_custom_design', false)->whereNull('deleted_at')],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->where('is_active', true)->where('for_pos', true)],
            'cash_received' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'customer_name' => ['nullable', 'string', 'max:100', 'not_regex:/@/'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $products = Product::whereIn('id', collect($this->input('items'))->pluck('product_id'))->get()->keyBy('id');
            $subtotal = 0;
            foreach ($this->input('items') as $i => $row) {
                $product = $products[$row['product_id']];
                if ($product->stock < (int) $row['qty']) {
                    $v->errors()->add("items.$i.qty", "Stok {$product->name} tinggal {$product->stock}.");
                }
                $subtotal += $product->price * (int) $row['qty'];
            }
            $total = $subtotal + (int) round($subtotal * 0.1);
            $method = PaymentMethod::find($this->input('payment_method_id'));
            if ($method?->type === 'tunai' && (int) $this->input('cash_received') < $total) {
                $v->errors()->add('cash_received', 'Uang diterima kurang dari total belanja '.rupiah($total).'.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong. Pilih produk terlebih dahulu.',
            'items.*.product_id.exists' => 'Ada produk yang sudah tidak dijual.',
            'items.*.product_id.distinct' => 'Produk yang sama tercatat dua kali.',
            'payment_method_id.required' => 'Pilih metode pembayaran.',
            'customer_name.not_regex' => 'Nama pelanggan tidak boleh berupa alamat email.',
        ];
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Pembayaran/StorePosRequest.php
````

Hasil yang diharapkan: Tidak ada galat sintaks.

**Commit:**

````bash
git add app/Http/Requests/Pembayaran/StorePosRequest.php
git commit -m "feat(pembayaran): validasi transaksi kasir POS"
git push
````

### Langkah 6: Kasir POS (use case Melayani Transaksi POS)

**Pesan commit:** `feat(pembayaran): halaman kasir POS`

Total dihitung ulang di server, stok dikurangi dengan `lockForUpdate()` di dalam transaksi, lalu pesanan kanal `pos` langsung berstatus Selesai dengan pembayaran Terverifikasi. `kasir.js` mengatur keranjang, tombol uang cepat, dan kembalian tanpa `alert()`.

**`routes/web/pembayaran.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\KasirController;
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Admin dan kasir: POS dan laporan
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});
````

**`app/Http/Controllers/Pembayaran/KasirController.php`**

````php
<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\StorePosRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Use case APSI "Melayani Transaksi POS" (Memilih Produk, Menerima Pembayaran, Mencetak Struk).
 * Pemilik: Davina Farodisa
 */
class KasirController extends Controller
{
    public const TAX_RATE = 0.1;

    public function index(): View
    {
        $products = Product::active()->where('is_custom_design', false)->with('category')->orderBy('name')->get();
        $categories = Category::whereIn('id', $products->pluck('category_id'))->orderBy('name')->get();
        $order = ['tunai' => 0, 'qris' => 1, 'debit' => 2, 'transfer' => 3];
        $methods = PaymentMethod::where('is_active', true)->where('for_pos', true)->get()->sortBy(fn ($m) => $order[$m->type] ?? 9)->values();
        $recent = Order::where('channel', 'pos')->whereDate('created_at', today())->with('latestPayment.method')->latest('id')->take(6)->get();

        return view('pembayaran.kasir', compact('products', 'categories', 'methods', 'recent'));
    }

    public function store(StorePosRequest $request): RedirectResponse
    {
        $order = DB::transaction(function () use ($request) {
            $rows = collect($request->input('items'));
            $products = Product::whereIn('id', $rows->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');

            $items = $rows->map(function ($row) use ($products) {
                $product = $products[$row['product_id']];
                $qty = (int) $row['qty'];
                $product->decrement('stock', $qty);

                return ['product_id' => $product->id, 'item_name' => $product->name, 'qty' => $qty, 'unit_price' => $product->price, 'subtotal' => $product->price * $qty];
            });

            $subtotal = $items->sum('subtotal');
            $tax = (int) round($subtotal * self::TAX_RATE);
            $total = $subtotal + $tax;
            $method = PaymentMethod::findOrFail($request->integer('payment_method_id'));
            $cash = $method->type === 'tunai' ? (int) $request->input('cash_received') : $total;

            $order = Order::create([
                'channel' => 'pos',
                'cashier_id' => $request->user()->id,
                'customer_name' => $request->input('customer_name') ?? 'Pelanggan Outlet',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'selesai',
            ]);
            $order->items()->createMany($items->all());
            $order->payments()->create([
                'payment_method_id' => $method->id,
                'amount' => $total,
                'cash_received' => $cash,
                'change_amount' => $cash - $total,
                'status' => 'terverifikasi',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            $order->statusLogs()->create(['to_status' => 'selesai', 'changed_by' => $request->user()->id, 'note' => 'Transaksi kasir POS.']);

            return $order;
        });

        return redirect()->route('kasir.index')
            ->with('success', 'Transaksi '.$order->code.' berhasil. Kembalian '.rupiah($order->latestPayment->change_amount).'.')
            ->with('struk', $order->code);
    }
}
````

**`resources/views/pembayaran/kasir.blade.php`**

````blade
{{-- Kasir POS. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Kasir POS')
@section('page_title', 'Kasir POS')
@section('page_subtitle', 'Layani pembelian langsung di outlet')

@section('content')
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp
@if (session('struk'))
    <div class="alert alert-success mb-4">
        <x-icon name="check-circle"/>
        <div class="row-between w-full">
            <span>Transaksi <strong>{{ session('struk') }}</strong> tersimpan.</span>
            <a href="{{ route('struk.show', session('struk')) }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="printer" class="icon-sm"/> Cetak struk</a>
        </div>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger mb-4"><x-icon name="alert"/><div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
@endif

<div class="pos" data-pos data-tax="{{ \App\Http\Controllers\Pembayaran\KasirController::TAX_RATE }}">
    <section class="pos-products card">
        <div class="card-head stack" style="--gap: var(--sp-3)">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari produk</span>
                <input class="input" type="search" placeholder="Cari produk" data-pos-search>
            </label>
            <div class="chips">
                <button type="button" class="chip is-active" data-pos-filter="">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" class="chip" data-pos-filter="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="pos-grid card-body">
            @forelse ($products as $product)
                <button type="button" class="pos-item" data-product
                        data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                        data-stock="{{ $product->stock }}" data-category="{{ $product->category_id }}" @disabled($product->stock < 1)>
                    <span class="pos-art">@if ($product->imageUrl())<img src="{{ $product->imageUrl() }}" alt="">@else<x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>@endif</span>
                    <strong>{{ $product->name }}</strong>
                    <span class="money">{{ rupiah($product->price) }}</span>
                    <span class="xsmall {{ $product->stock < 1 ? 'text-danger' : ($product->stock <= 3 ? 'text-warning' : 'subtle') }}">{{ $product->stock < 1 ? 'Stok habis' : 'Stok '.$product->stock }}</span>
                </button>
            @empty
                <p class="muted">Belum ada produk outlet. Tambahkan di menu Produk & Stok.</p>
            @endforelse
        </div>
    </section>

    <form method="POST" action="{{ route('kasir.store') }}" class="pos-cart card" data-pos-form novalidate>
        @csrf
        <div class="card-head row-between"><h2 class="h4">Keranjang</h2><button type="button" class="btn btn-ghost btn-sm" data-pos-clear>Kosongkan</button></div>
        <div class="card-body stack" style="--gap: var(--sp-4)">
            <ul class="cart-list" data-cart-list></ul>
            <p class="cart-empty muted small" data-cart-empty>Belum ada produk. Ketuk produk di sebelah kiri untuk menambahkan.</p>

            <div class="field">
                <label class="label" for="customer_name">Nama pelanggan <span class="opt">(opsional)</span></label>
                <input class="input" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" maxlength="100" autocomplete="off" placeholder="Pelanggan Outlet">
            </div>

            <dl class="summary-list">
                <div><dt>Subtotal</dt><dd data-pos-subtotal>Rp0</dd></div>
                <div><dt>Pajak 10%</dt><dd data-pos-tax>Rp0</dd></div>
            </dl>
            <div class="summary-total"><span>Total</span><strong data-pos-total>Rp0</strong></div>

            <div class="field">
                <span class="label">Metode pembayaran</span>
                <div class="pay-pills">
                    @foreach ($methods as $method)
                        <label class="pay-pill">
                            <input type="radio" name="payment_method_id" value="{{ $method->id }}" data-type="{{ $method->type }}" @checked((int) old('payment_method_id', $methods->first()?->id) === $method->id)>
                            <span>{{ $method->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @php $qris = $methods->firstWhere('type', 'qris'); @endphp
            @if ($qris?->qrisUrl())
                <div class="pos-qris hidden" data-pos-qris>
                    <img src="{{ $qris->qrisUrl() }}" alt="Kode QRIS untuk dipindai pelanggan" width="160" height="160">
                    <p class="small muted">Minta pelanggan memindai kode ini lalu cek notifikasi dana masuk sebelum menyimpan.</p>
                </div>
            @endif
            <div class="field" data-pos-cash>
                <label class="label" for="cash_received">Uang diterima</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="cash_received" name="cash_received" min="0" step="500" inputmode="numeric" value="{{ old('cash_received') }}"></div>
                <div class="quick-cash" data-quick-cash></div>
                <p class="help">Kembalian: <strong data-pos-change>Rp0</strong></p>
            </div>
            <div data-pos-inputs></div>
            <button type="submit" class="btn btn-primary btn-lg btn-block" data-pos-submit disabled><x-icon name="check-circle"/> Simpan transaksi</button>
        </div>
    </form>
</div>

<div class="card mt-6">
    <div class="card-head"><h2 class="h4">Transaksi hari ini</h2></div>
    @if ($recent->isEmpty())
        <p class="card-body muted small">Belum ada transaksi hari ini.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Waktu</th><th>Pelanggan</th><th>Metode</th><th>Total</th><th class="text-right">Struk</th></tr></thead>
                <tbody>
                @foreach ($recent as $trx)
                    <tr>
                        <td class="code-link">{{ $trx->code }}</td>
                        <td>{{ $trx->created_at->format('H.i') }}</td>
                        <td>{{ $trx->customer_name }}</td>
                        <td>{{ $trx->latestPayment?->method?->name }}</td>
                        <td class="money">{{ rupiah($trx->total) }}</td>
                        <td><div class="actions"><a href="{{ route('struk.show', $trx) }}" target="_blank" class="btn btn-ghost btn-sm" aria-label="Cetak struk {{ $trx->code }}"><x-icon name="printer" class="icon-sm"/></a></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/kasir.js') }}" defer></script>
@endpush
````

**`public/css/kasir.css`**

````css
/* ==========================================================
   kasir.css : tampilan Kasir POS. Pemilik: Davina Farodisa
   ========================================================== */
.pos { display: grid; grid-template-columns: minmax(0, 1fr) 380px; gap: var(--sp-5); align-items: start; }
.pos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: var(--sp-3); max-height: 70vh; overflow-y: auto; }
.pos-item { display: grid; gap: 4px; text-align: left; padding: var(--sp-3); border: 1.5px solid var(--c-border); border-radius: var(--r-md); background: var(--c-surface); cursor: pointer; font: inherit; color: inherit; transition: border-color .15s, transform .1s; }
.pos-item:hover:not(:disabled) { border-color: var(--c-amber); }
.pos-item:active:not(:disabled) { transform: scale(.98); }
.pos-item:disabled { opacity: .5; cursor: not-allowed; }
.pos-item.is-hidden { display: none; }
.pos-art { aspect-ratio: 4 / 3; border-radius: var(--r-sm); overflow: hidden; background: var(--c-cream); display: block; margin-bottom: 4px; }
.pos-art img, .pos-art svg { width: 100%; height: 100%; object-fit: cover; display: block; }

.pos-cart { position: sticky; top: 88px; }
.cart-list { list-style: none; margin: 0; padding: 0; display: grid; gap: var(--sp-3); }
.cart-list li { display: grid; grid-template-columns: 1fr auto; gap: 4px var(--sp-3); align-items: center; padding-bottom: var(--sp-3); border-bottom: 1px solid var(--c-border); }
.cart-list .cart-name { font-weight: 600; font-size: var(--fs-sm); }
.cart-list .cart-price { color: var(--c-muted); font-size: var(--fs-xs); }
.qty { display: inline-flex; align-items: center; border: 1px solid var(--c-border); border-radius: var(--r-pill); overflow: hidden; }
.qty button { width: 30px; height: 30px; border: 0; background: var(--c-surface-2); cursor: pointer; display: grid; place-items: center; color: var(--c-text); }
.qty button:hover { background: var(--c-border); }
.qty span { min-width: 30px; text-align: center; font-weight: 600; font-size: var(--fs-sm); }
.cart-empty.hidden { display: none; }

.pay-pills { display: flex; flex-wrap: wrap; gap: var(--sp-2); }
.pay-pill input { position: absolute; opacity: 0; pointer-events: none; }
.pay-pill span { display: inline-block; padding: 8px 14px; border: 1.5px solid var(--c-border); border-radius: var(--r-pill); font-size: var(--fs-sm); font-weight: 600; cursor: pointer; }
.pay-pill input:checked + span { border-color: var(--c-espresso); background: var(--c-espresso); color: #fff; }
.pay-pill input:focus-visible + span { box-shadow: var(--ring); }
.pos-qris { display: flex; gap: var(--sp-3); align-items: center; padding: var(--sp-3); border: 1px dashed var(--c-border-strong); border-radius: var(--r-md); }
.pos-qris img { width: 120px; height: 120px; object-fit: contain; background: #fff; flex: none; }
.quick-cash { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
.quick-cash button { padding: 4px 10px; border: 1px solid var(--c-border); border-radius: var(--r-pill); background: var(--c-surface); font-size: var(--fs-xs); cursor: pointer; }
.quick-cash button:hover { border-color: var(--c-amber); }

@media (max-width: 1080px) {
    .pos { grid-template-columns: minmax(0, 1fr); }
    .pos-cart { position: static; }
    .pos-grid { max-height: none; }
}
````

**`public/js/kasir.js`**

````js
/* ==========================================================
   kasir.js : keranjang Kasir POS, hitung pajak, kembalian,
   dan filter produk. Pemilik: Davina Farodisa
   ========================================================== */
(function () {
    'use strict';

    var root = document.querySelector('[data-pos]');
    if (!root) { return; }

    var form = root.querySelector('[data-pos-form]');
    var list = root.querySelector('[data-cart-list]');
    var empty = root.querySelector('[data-cart-empty]');
    var inputs = root.querySelector('[data-pos-inputs]');
    var cashField = root.querySelector('[data-pos-cash]');
    var cashInput = document.getElementById('cash_received');
    var quick = root.querySelector('[data-quick-cash]');
    var qrisBox = root.querySelector('[data-pos-qris]');
    var submit = root.querySelector('[data-pos-submit]');
    var taxRate = Number(root.dataset.tax || 0);
    var cart = {};
    var total = 0;

    var rupiah = function (n) { return 'Rp' + Number(n || 0).toLocaleString('id-ID'); };
    var text = function (sel, value) { root.querySelector(sel).textContent = value; };
    var method = function () { return form.querySelector('input[name="payment_method_id"]:checked'); };

    function render() {
        list.innerHTML = '';
        inputs.innerHTML = '';
        var subtotal = 0;
        var ids = Object.keys(cart);

        ids.forEach(function (id, index) {
            var item = cart[id];
            subtotal += item.price * item.qty;

            var li = document.createElement('li');
            li.innerHTML = '<div><div class="cart-name"></div><div class="cart-price"></div></div>' +
                '<div class="qty"><button type="button" data-dec aria-label="Kurangi">&minus;</button><span></span><button type="button" data-inc aria-label="Tambah">+</button></div>';
            li.querySelector('.cart-name').textContent = item.name;
            li.querySelector('.cart-price').textContent = item.qty + ' x ' + rupiah(item.price) + ' = ' + rupiah(item.qty * item.price);
            li.querySelector('.qty span').textContent = item.qty;
            li.querySelector('[data-dec]').addEventListener('click', function () { change(id, -1); });
            li.querySelector('[data-inc]').addEventListener('click', function () { change(id, 1); });
            list.appendChild(li);

            inputs.insertAdjacentHTML('beforeend',
                '<input type="hidden" name="items[' + index + '][product_id]" value="' + id + '">' +
                '<input type="hidden" name="items[' + index + '][qty]" value="' + item.qty + '">');
        });

        var tax = Math.round(subtotal * taxRate);
        total = subtotal + tax;
        text('[data-pos-subtotal]', rupiah(subtotal));
        text('[data-pos-tax]', rupiah(tax));
        text('[data-pos-total]', rupiah(total));
        empty.classList.toggle('hidden', ids.length > 0);
        renderQuickCash();
        updateChange();
    }

    function change(id, delta) {
        var item = cart[id];
        if (!item) { return; }
        var next = item.qty + delta;
        if (next > item.stock) {
            window.BakeIn.toast('Stok ' + item.name + ' hanya ' + item.stock + '.', 'error');
            return;
        }
        if (next <= 0) { delete cart[id]; } else { item.qty = next; }
        render();
    }

    function renderQuickCash() {
        quick.innerHTML = '';
        if (!total) { return; }
        var options = [total];
        [20000, 50000, 100000].forEach(function (step) {
            var rounded = Math.ceil(total / step) * step;
            if (options.indexOf(rounded) === -1) { options.push(rounded); }
        });
        options.slice(0, 4).forEach(function (value, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = i === 0 ? 'Uang pas' : rupiah(value);
            b.addEventListener('click', function () { cashInput.value = value; updateChange(); });
            quick.appendChild(b);
        });
    }

    function updateChange() {
        var m = method();
        var isCash = m && m.dataset.type === 'tunai';
        cashField.classList.toggle('hidden', !isCash);
        if (qrisBox) { qrisBox.classList.toggle('hidden', !(m && m.dataset.type === 'qris') || !total); }
        var cash = Number(cashInput.value || 0);
        var changeValue = cash - total;
        text('[data-pos-change]', changeValue >= 0 ? rupiah(changeValue) : 'Kurang ' + rupiah(-changeValue));
        submit.disabled = total === 0 || (isCash && cash < total);
    }

    root.querySelectorAll('[data-product]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.dataset.id;
            if (cart[id]) { change(id, 1); return; }
            cart[id] = { name: btn.dataset.name, price: Number(btn.dataset.price), stock: Number(btn.dataset.stock), qty: 1 };
            render();
        });
    });

    root.querySelector('[data-pos-clear]').addEventListener('click', function () { cart = {}; render(); });
    form.addEventListener('change', updateChange);
    cashInput.addEventListener('input', updateChange);

    // Pencarian dan filter kategori
    var search = root.querySelector('[data-pos-search]');
    var activeCategory = '';
    function filter() {
        var q = search.value.trim().toLowerCase();
        root.querySelectorAll('[data-product]').forEach(function (btn) {
            var match = btn.dataset.name.toLowerCase().indexOf(q) !== -1 && (!activeCategory || btn.dataset.category === activeCategory);
            btn.classList.toggle('is-hidden', !match);
        });
    }
    search.addEventListener('input', filter);
    root.querySelectorAll('[data-pos-filter]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            root.querySelectorAll('[data-pos-filter]').forEach(function (c) { c.classList.remove('is-active'); });
            chip.classList.add('is-active');
            activeCategory = chip.dataset.posFilter;
            filter();
        });
    });

    render();
})();
````

**Cek:**

````bash
php artisan route:list --name=kasir
````

Hasil yang diharapkan: Route tampil. Halaman kasir bisa dibuka setelah langkah 7 karena memakai tautan struk.

**Commit:**

````bash
git add routes/web/pembayaran.php app/Http/Controllers/Pembayaran/KasirController.php resources/views/pembayaran/kasir.blade.php public/css/kasir.css public/js/kasir.js
git commit -m "feat(pembayaran): halaman kasir POS"
git push
````

### Langkah 7: Struk (use case Mencetak Struk)

**Pesan commit:** `feat(pembayaran): cetak struk dengan proteksi pemilik`

Struk bisa dibuka staf atau pemilik pesanan saja (`Gate::authorize('view')`), pelanggan lain mendapat 403. Tampilan disesuaikan untuk printer struk 80 mm lewat `@media print`.

**`routes/web/pembayaran.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\KasirController;
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use App\Http\Controllers\Pembayaran\StrukController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Struk: pemilik pesanan atau staf (dicek lewat OrderPolicy)
Route::get('/struk/{order}', StrukController::class)->middleware('auth')->name('struk.show');

// Admin dan kasir: POS dan laporan
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});
````

**`app/Http/Controllers/Pembayaran/StrukController.php`**

````php
<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Mencetak Struk". Hanya pemilik pesanan atau staf (anti IDOR).
 * Pemilik: Davina Farodisa
 */
class StrukController extends Controller
{
    public function __invoke(Order $order): View
    {
        Gate::authorize('view', $order);

        abort_unless(in_array($order->status, ['disetujui', 'diproses', 'siap_diambil', 'selesai'], true), 404);

        $order->load(['items.flavor', 'items.cakeSize', 'cashier', 'payments' => fn ($q) => $q->where('status', 'terverifikasi')->with('method')]);

        return view('pembayaran.struk', compact('order'));
    }
}
````

**`resources/views/pembayaran/struk.blade.php`**

````blade
{{-- Struk pembayaran siap cetak. Pemilik: Davina Farodisa --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->code }} | Bake In</title>
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}">
</head>
<body class="struk-page">
    @php $payment = $order->payments->last(); @endphp
    <main class="receipt">
        <header class="receipt-head">
            <strong class="receipt-brand">Bake In</strong>
            <span>Jl. Jend. Sudirman No. 21, Purwokerto</span>
            <span>WhatsApp 0812 2600 2100</span>
        </header>
        <div class="receipt-meta">
            <div><span>No.</span><strong>{{ $order->code }}</strong></div>
            <div><span>Tanggal</span><span>{{ tanggal($order->created_at, 'd/m/Y H:i') }}</span></div>
            <div><span>Kanal</span><span>{{ $order->channel === 'pos' ? 'Kasir POS' : 'Pesanan online' }}</span></div>
            @if ($order->cashier)<div><span>Kasir</span><span>{{ $order->cashier->name }}</span></div>@endif
            <div><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
            @if ($order->pickup_at)<div><span>Ambil</span><span>{{ tanggal($order->pickup_at, 'd/m/Y H:i') }}</span></div>@endif
        </div>
        <ul class="receipt-items">
            @foreach ($order->items as $item)
                <li>
                    <div class="row-between"><span>{{ $item->item_name }}</span><span>{{ rupiah($item->subtotal) }}</span></div>
                    <span class="receipt-sub">{{ $item->qty }} x {{ rupiah($item->unit_price) }}@if ($item->cakeSize), {{ $item->cakeSize->label() }}@endif @if ($item->flavor), {{ $item->flavor->name }}@endif</span>
                </li>
            @endforeach
        </ul>
        <div class="receipt-total">
            <div><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
            @if ($order->discount)<div><span>Diskon</span><span>{{ rupiah($order->discount) }}</span></div>@endif
            @if ($order->tax)<div><span>Pajak 10%</span><span>{{ rupiah($order->tax) }}</span></div>@endif
            <div class="grand"><span>Total</span><span>{{ rupiah($order->total) }}</span></div>
            @if ($payment)
                <div><span>{{ $payment->method?->name }}</span><span>{{ rupiah($payment->cash_received ?? $payment->amount) }}</span></div>
                @if ($payment->change_amount)<div><span>Kembalian</span><span>{{ rupiah($payment->change_amount) }}</span></div>@endif
            @endif
        </div>
        <p class="receipt-foot">Terima kasih sudah berbelanja di Bake In.<br>Simpan struk ini sebagai bukti pembayaran.</p>
    </main>
    <div class="receipt-actions no-print">
        <button type="button" class="btn btn-primary" data-print><x-icon name="printer"/> Cetak struk</button>
        <a href="{{ auth()->user()->isInternal() ? route('kasir.index') : safe_route('pesanan.show', $order) }}" class="btn btn-outline">Kembali</a>
    </div>
    <script>
        document.querySelector('[data-print]').addEventListener('click', function () { window.print(); });
    </script>
</body>
</html>
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Sebagai kasir lakukan transaksi di `/dashboard/kasir` lalu klik Cetak struk.

**Commit:**

````bash
git add routes/web/pembayaran.php app/Http/Controllers/Pembayaran/StrukController.php resources/views/pembayaran/struk.blade.php
git commit -m "feat(pembayaran): cetak struk dengan proteksi pemilik"
git push
````

### Langkah 8: Laporan (use case Membuat Laporan)

**Pesan commit:** `feat(pembayaran): laporan penjualan dan ekspor CSV`

Filter rentang tanggal dan kanal. Ekspor memakai `fputcsv()` bawaan PHP lewat `streamDownload`, ditambah BOM UTF-8 dan pemisah titik koma agar rapi saat dibuka di Excel. Tidak memakai library Excel.

**`app/Http/Requests/Pembayaran/LaporanRequest.php`**

````php
<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Filter use case "Membuat Laporan". Pemilik: Davina Farodisa
 */
class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'channel' => ['nullable', 'in:online,pos'],
        ];
    }

    public function messages(): array
    {
        return ['to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.'];
    }

    public function from(): string
    {
        return $this->validated('from') ?? now()->startOfMonth()->toDateString();
    }

    public function to(): string
    {
        return $this->validated('to') ?? now()->toDateString();
    }
}
````

**`app/Http/Controllers/Pembayaran/LaporanController.php`**

````php
<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\LaporanRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Use case APSI "Membuat Laporan" dan "Mengekspor Laporan" (CSV dengan fputcsv).
 * Pemilik: Davina Farodisa
 */
class LaporanController extends Controller
{
    public const PAID = ['disetujui', 'diproses', 'siap_diambil', 'selesai'];

    public function index(LaporanRequest $request): View
    {
        $from = $request->from();
        $to = $request->to();
        $base = $this->query($request);

        $summary = [
            'revenue' => (clone $base)->sum('total'),
            'count' => (clone $base)->count(),
            'online' => (clone $base)->where('channel', 'online')->sum('total'),
            'pos' => (clone $base)->where('channel', 'pos')->sum('total'),
        ];
        $summary['average'] = $summary['count'] ? intdiv($summary['revenue'], $summary['count']) : 0;

        $byMethod = Payment::query()
            ->where('payments.status', 'terverifikasi')
            ->whereIn('order_id', (clone $base)->select('id'))
            ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
            ->groupBy('payment_methods.name')
            ->select('payment_methods.name', DB::raw('count(*) as total_trx'), DB::raw('sum(payments.amount) as total_amount'))
            ->orderByDesc('total_amount')
            ->get();

        $orders = (clone $base)->with(['latestPayment.method', 'cashier'])->latest('id')->paginate(15)->withQueryString();

        return view('pembayaran.laporan', compact('summary', 'byMethod', 'orders', 'from', 'to'));
    }

    public function export(LaporanRequest $request): StreamedResponse
    {
        $orders = $this->query($request)->with(['items', 'latestPayment.method', 'cashier'])->orderBy('id');
        $filename = 'laporan-bakein-'.$request->from().'-sampai-'.$request->to().'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Kode', 'Tanggal', 'Kanal', 'Pelanggan', 'Item', 'Subtotal', 'Pajak', 'Total', 'Metode', 'Status', 'Kasir'], ';');
            $orders->chunk(200, function ($chunk) use ($out) {
                foreach ($chunk as $order) {
                    fputcsv($out, [
                        $order->code,
                        $order->created_at->format('Y-m-d H:i'),
                        $order->channel === 'pos' ? 'Kasir POS' : 'Online',
                        $order->customer_name,
                        $order->items->map(fn ($i) => $i->qty.'x '.$i->item_name)->implode(', '),
                        $order->subtotal,
                        $order->tax,
                        $order->total,
                        $order->latestPayment?->method?->name,
                        $order->statusLabel(),
                        $order->cashier?->name,
                    ], ';');
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(LaporanRequest $request): Builder
    {
        return Order::query()
            ->whereIn('status', self::PAID)
            ->whereBetween('created_at', [$request->from().' 00:00:00', $request->to().' 23:59:59'])
            ->when($request->validated('channel'), fn ($q, $channel) => $q->where('channel', $channel));
    }
}
````

**`resources/views/pembayaran/laporan.blade.php`**

````blade
{{-- Laporan penjualan. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Laporan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Rekap transaksi yang sudah dibayar')

@section('content')
<div class="card mb-4">
    <form method="GET" class="card-body report-filter" novalidate>
        <div class="field @error('from') has-error @enderror">
            <label class="label" for="from">Dari tanggal</label>
            <input class="input" type="date" id="from" name="from" value="{{ $from }}" max="{{ now()->toDateString() }}">
            @error('from')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('to') has-error @enderror">
            <label class="label" for="to">Sampai tanggal</label>
            <input class="input" type="date" id="to" name="to" value="{{ $to }}" max="{{ now()->toDateString() }}">
            @error('to')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label class="label" for="channel">Kanal</label>
            <select class="select" id="channel" name="channel">
                <option value="">Semua kanal</option>
                <option value="online" @selected(request('channel') === 'online')>Pesanan online</option>
                <option value="pos" @selected(request('channel') === 'pos')>Kasir POS</option>
            </select>
        </div>
        <div class="report-actions">
            <button type="submit" class="btn btn-primary"><x-icon name="filter"/> Terapkan</button>
            <a href="{{ route('laporan.export', request()->only('from', 'to', 'channel')) }}" class="btn btn-outline"><x-icon name="download"/> Ekspor CSV</a>
        </div>
    </form>
</div>

<div class="grid-4">
    <div class="card stat"><span class="stat-label">Total omzet</span><strong class="stat-value">{{ rupiah($summary['revenue']) }}</strong></div>
    <div class="card stat"><span class="stat-label">Jumlah transaksi</span><strong class="stat-value">{{ $summary['count'] }}</strong></div>
    <div class="card stat"><span class="stat-label">Rata-rata transaksi</span><strong class="stat-value">{{ rupiah($summary['average']) }}</strong></div>
    <div class="card stat">
        <span class="stat-label">Online dan POS</span>
        <strong class="stat-value small-value">{{ rupiah($summary['online']) }}</strong>
        <span class="subtle xsmall">POS {{ rupiah($summary['pos']) }}</span>
    </div>
</div>

<div class="detail-grid mt-6">
    <div class="card">
        <div class="card-head"><h2 class="h4">Rincian transaksi</h2></div>
        @if ($orders->isEmpty())
            <div class="empty"><span class="empty-icon"><x-icon name="chart" class="icon-lg"/></span><h3>Tidak ada transaksi</h3><p>Coba ubah rentang tanggal atau kanal.</p></div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Kanal</th><th>Metode</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>@if ($order->channel === 'online')<a class="code-link" href="{{ safe_route('admin.pesanan.show', $order) }}">{{ $order->code }}</a>@else<a class="code-link" href="{{ route('struk.show', $order) }}" target="_blank">{{ $order->code }}</a>@endif</td>
                            <td class="nowrap">{{ tanggal($order->created_at, 'j M Y, H.i') }}</td>
                            <td><span class="badge {{ $order->channel === 'pos' ? 'badge-brand' : 'badge-amber' }}">{{ $order->channel === 'pos' ? 'POS' : 'Online' }}</span></td>
                            <td>{{ $order->latestPayment?->method?->name }}</td>
                            <td class="money text-right">{{ rupiah($order->total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-foot row-between">
                <span class="muted small">{{ $orders->total() }} transaksi</span>
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <div class="card card-pad">
        <h2 class="h4 mb-4">Per metode pembayaran</h2>
        @php $max = max(1, (int) $byMethod->max('total_amount')); @endphp
        @forelse ($byMethod as $row)
            <div class="method-bar">
                <div class="row-between small"><span>{{ $row->name }} <span class="subtle">({{ $row->total_trx }})</span></span><strong>{{ rupiah($row->total_amount) }}</strong></div>
                <span class="method-track"><span style="width: {{ round($row->total_amount / $max * 100) }}%"></span></span>
            </div>
        @empty
            <p class="muted small">Belum ada data.</p>
        @endforelse
    </div>
</div>
@endsection
````

**`public/css/laporan.css`**

````css
/* ==========================================================
   laporan.css : filter dan rekap laporan. Pemilik: Davina Farodisa
   ========================================================== */
.report-filter { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)) auto; gap: var(--sp-4); align-items: end; }
.report-filter .field { margin: 0; }
.report-actions { display: flex; gap: var(--sp-2); flex-wrap: wrap; }
.stat .small-value { font-size: var(--fs-xl); }
.method-bar { display: grid; gap: 6px; margin-bottom: var(--sp-4); }
.method-track { height: 8px; border-radius: var(--r-pill); background: var(--c-surface-2); overflow: hidden; display: block; }
.method-track span { display: block; height: 100%; background: var(--c-amber); border-radius: inherit; }
@media (max-width: 900px) {
    .report-filter { grid-template-columns: 1fr 1fr; }
    .report-actions { grid-column: 1 / -1; }
}
@media (max-width: 560px) {
    .report-filter { grid-template-columns: 1fr; }
}
````

**`routes/web/pembayaran.php`** (versi akhir, timpa isi sebelumnya)

````php
<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\KasirController;
use App\Http\Controllers\Pembayaran\LaporanController;
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use App\Http\Controllers\Pembayaran\StrukController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Struk: pemilik pesanan atau staf (dicek lewat OrderPolicy)
Route::get('/struk/{order}', StrukController::class)->middleware('auth')->name('struk.show');

// Admin dan kasir: POS dan laporan
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/ekspor', [LaporanController::class, 'export'])->name('laporan.export');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buka `/dashboard/laporan`, klik Ekspor CSV, buka filenya di Excel.

**Commit:**

````bash
git add app/Http/Requests/Pembayaran/LaporanRequest.php app/Http/Controllers/Pembayaran/LaporanController.php resources/views/pembayaran/laporan.blade.php public/css/laporan.css routes/web/pembayaran.php
git commit -m "feat(pembayaran): laporan penjualan dan ekspor CSV"
git push
````

### Langkah 9: API pembayaran

**Pesan commit:** `feat(pembayaran): API GET metode pembayaran dan pembayaran`

Metode bayar aktif bersifat publik (dipakai aplikasi pelanggan). Data pembayaran butuh token, pelanggan hanya melihat pembayaran pesanan miliknya.

**`app/Http/Resources/PaymentMethodResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentMethodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'type_label' => $this->typeLabel(),
            'bank_name' => $this->bank_name,
            'account_number' => $this->account_number,
            'account_name' => $this->account_name,
            'qris_image_url' => $this->qrisUrl(),
            'for_online' => $this->for_online,
            'for_pos' => $this->for_pos,
        ];
    }
}
````

**`app/Http/Resources/PaymentResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_code' => $this->whenLoaded('order', fn () => $this->order?->code),
            'method' => new PaymentMethodResource($this->whenLoaded('method')),
            'amount' => $this->amount,
            'cash_received' => $this->cash_received,
            'change_amount' => $this->change_amount,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'proof_image_url' => $this->proofUrl(),
            'note' => $this->note,
            'verified_at' => $this->verified_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
````

**`app/Http/Controllers/Api/Pembayaran/PaymentMethodApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API GET metode pembayaran aktif. Pemilik: Davina Farodisa
 */
class PaymentMethodApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $methods = PaymentMethod::where('is_active', true)
            ->when($request->input('for') === 'online', fn ($q) => $q->where('for_online', true))
            ->when($request->input('for') === 'pos', fn ($q) => $q->where('for_pos', true))
            ->orderBy('type')->orderBy('name')
            ->get();

        return PaymentMethodResource::collection($methods);
    }

    public function show(PaymentMethod $paymentMethod): PaymentMethodResource
    {
        abort_unless($paymentMethod->is_active, 404);

        return new PaymentMethodResource($paymentMethod);
    }
}
````

**`app/Http/Controllers/Api/Pembayaran/PaymentApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/**
 * API GET pembayaran. Pelanggan hanya melihat pembayaran pesanan miliknya.
 * Pemilik: Davina Farodisa
 */
class PaymentApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $payments = Payment::with(['method', 'order'])
            ->when(! $user->isInternal(), fn ($q) => $q->whereHas('order', fn ($o) => $o->where('user_id', $user->id)))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return PaymentResource::collection($payments);
    }

    public function show(Payment $payment): PaymentResource
    {
        Gate::authorize('view', $payment->order);

        return new PaymentResource($payment->load(['method', 'order']));
    }
}
````

**`routes/api/pembayaran.php`**

````php
<?php

/*
| API Modul Pembayaran. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Api\Pembayaran\PaymentApiController;
use App\Http\Controllers\Api\Pembayaran\PaymentMethodApiController;
use Illuminate\Support\Facades\Route;

Route::get('/payment-methods', [PaymentMethodApiController::class, 'index'])->name('payment-methods.index');
Route::get('/payment-methods/{paymentMethod}', [PaymentMethodApiController::class, 'show'])->name('payment-methods.show');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/payments', [PaymentApiController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentApiController::class, 'show'])->name('payments.show');
});
````

**Cek:**

````bash
curl -s "http://127.0.0.1:8000/api/v1/payment-methods?for=online" -H "Accept: application/json"
````

Hasil yang diharapkan: JSON berisi `qris_image_url`.

**Commit:**

````bash
git add app/Http/Resources/PaymentMethodResource.php app/Http/Resources/PaymentResource.php app/Http/Controllers/Api/Pembayaran/PaymentMethodApiController.php app/Http/Controllers/Api/Pembayaran/PaymentApiController.php routes/api/pembayaran.php
git commit -m "feat(pembayaran): API GET metode pembayaran dan pembayaran"
git push
````

### Langkah 10: Test metode bayar

**Pesan commit:** `test(pembayaran): feature test CRUD metode bayar dan API`

Menguji tambah transfer dan QRIS, validasi per jenis, larangan hapus metode terpakai, API, dan 403 untuk pembayaran milik orang lain.

**`tests/Feature/Pembayaran/PaymentMethodCrudTest.php`**

````php
<?php

namespace Tests\Feature\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** CRUD metode pembayaran dan API. Pemilik: Davina Farodisa */
class PaymentMethodCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_daftar_dan_form_metode_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('metode-bayar.index'))->assertOk()->assertSee('QRIS Bake In');
        $this->actingAs($this->admin())->get(route('metode-bayar.create'))->assertOk();
    }

    public function test_menambah_metode_transfer(): void
    {
        $this->actingAs($this->admin())->post(route('metode-bayar.store'), [
            'name' => 'Transfer BRI',
            'type' => 'transfer',
            'bank_name' => 'BRI',
            'account_number' => '0123 4567 8901',
            'account_name' => 'Bake In Purwokerto',
            'for_online' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('metode-bayar.index'));

        $this->assertDatabaseHas('payment_methods', ['name' => 'Transfer BRI', 'account_number' => '012345678901']);
    }

    public function test_transfer_wajib_rekening_dan_qris_wajib_gambar(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'Transfer BNI', 'type' => 'transfer', 'for_online' => 1])
            ->assertSessionHasErrors(['bank_name', 'account_number', 'account_name']);
        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'QRIS Kedua', 'type' => 'qris', 'for_online' => 1])
            ->assertSessionHasErrors('qris_image');
        $this->actingAs($admin)->post(route('metode-bayar.store'), ['name' => 'Tunai Online', 'type' => 'tunai', 'for_online' => 1])
            ->assertSessionHasErrors('for_online');
    }

    public function test_menambah_qris_dengan_gambar_lalu_mengubah(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('metode-bayar.store'), [
            'name' => 'QRIS Cabang',
            'type' => 'qris',
            'qris_image' => UploadedFile::fake()->image('qris.png', 400, 400),
            'for_online' => 1,
            'for_pos' => 1,
            'is_active' => 1,
        ])->assertRedirect();
        $method = PaymentMethod::where('name', 'QRIS Cabang')->firstOrFail();
        $this->assertNotNull($method->qris_image);

        $this->actingAs($admin)->put(route('metode-bayar.update', $method), [
            'name' => 'QRIS Cabang Baru', 'type' => 'qris', 'for_pos' => 1, 'is_active' => 0,
        ])->assertRedirect(route('metode-bayar.index'));
        $this->assertFalse($method->fresh()->is_active);
    }

    public function test_metode_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $used = PaymentMethod::has('payments')->first();
        $this->actingAs($this->admin())->delete(route('metode-bayar.destroy', $used))->assertSessionHas('error');
        $this->assertDatabaseHas('payment_methods', ['id' => $used->id]);

        $unused = PaymentMethod::create(['name' => 'Kosong', 'type' => 'debit', 'for_pos' => true, 'is_active' => true]);
        $this->actingAs($this->admin())->delete(route('metode-bayar.destroy', $unused))->assertRedirect();
        $this->assertDatabaseMissing('payment_methods', ['id' => $unused->id]);
    }

    public function test_api_metode_dan_pembayaran(): void
    {
        $qris = PaymentMethod::where('type', 'qris')->first();
        $this->getJson('/api/v1/payment-methods?for=online')->assertOk()->assertJsonStructure(['data' => [['id', 'name', 'type', 'qris_image_url']]]);
        $this->getJson('/api/v1/payment-methods/'.$qris->id)->assertOk()->assertJsonPath('data.type', 'qris');

        Sanctum::actingAs($this->admin());
        $first = $this->getJson('/api/v1/payments')->assertOk()->json('data.0.id');
        $this->getJson('/api/v1/payments/'.$first)->assertOk()->assertJsonStructure(['data' => ['id', 'order_code', 'amount', 'status']]);
    }

    public function test_api_pembayaran_pelanggan_lain_403(): void
    {
        $payment = \App\Models\Payment::whereHas('order', fn ($q) => $q->where('channel', 'pos'))->first();
        Sanctum::actingAs($this->pelanggan());

        $this->getJson('/api/v1/payments/'.$payment->id)->assertForbidden();
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pembayaran/PaymentMethodCrudTest.php
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pembayaran/PaymentMethodCrudTest.php
git commit -m "test(pembayaran): feature test CRUD metode bayar dan API"
git push
````

### Langkah 11: Test bayar pesanan

**Pesan commit:** `test(pembayaran): feature test unggah bukti bayar`

Menguji gambar QRIS tampil, perubahan status setelah unggah, validasi file, larangan bayar dua kali, dan anti IDOR halaman bayar serta struk.

**`tests/Feature/Pembayaran/UploadProofTest.php`**

````php
<?php

namespace Tests\Feature\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Feature\Pesanan\OrderTestHelpers;
use Tests\TestCase;

/** Use case Membayar Pesanan. Pemilik: Davina Farodisa */
class UploadProofTest extends TestCase
{
    use OrderTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_bayar_menampilkan_gambar_qris(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);
        $qris = PaymentMethod::where('type', 'qris')->first();

        $this->actingAs($user)->get(route('pembayaran.create', $order))
            ->assertOk()
            ->assertSee($qris->qrisUrl(), false)
            ->assertSee('Pindai kode QRIS ini')
            ->assertSee('5270824891');
    }

    public function test_unggah_bukti_mengubah_status_menjadi_menunggu_verifikasi(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertRedirect(route('pesanan.show', $order));

        $order->refresh();
        $this->assertSame('menunggu_verifikasi', $order->status);
        $this->assertSame('menunggu', $order->latestPayment->status);
        $this->assertSame($order->total, $order->latestPayment->amount);
    }

    public function test_validasi_bukti_bayar(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user);

        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'tunai')->first()->id,
            'proof_image' => UploadedFile::fake()->create('bukti.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors(['payment_method_id', 'proof_image']);
    }

    public function test_tidak_bisa_bayar_dua_kali(): void
    {
        $user = $this->pelanggan();
        $order = $this->createOrderFor($user, 'menunggu_verifikasi');

        $this->actingAs($user)->get(route('pembayaran.create', $order))->assertRedirect(route('pesanan.show', $order));
        $this->actingAs($user)->post(route('pembayaran.store', $order), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertForbidden();
    }

    public function test_bayar_dan_struk_pesanan_orang_lain_403(): void
    {
        $orderB = $this->createOrderFor($this->pelanggan('amanda@contoh.id'));
        $userA = $this->pelanggan('nadia@contoh.id');

        $this->actingAs($userA)->get(route('pembayaran.create', $orderB))->assertForbidden();
        $this->actingAs($userA)->post(route('pembayaran.store', $orderB), [
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertForbidden();

        $orderB->update(['status' => 'disetujui']);
        $this->actingAs($userA)->get(route('struk.show', $orderB))->assertForbidden();
        $this->actingAs($this->pelanggan('amanda@contoh.id'))->get(route('struk.show', $orderB))->assertOk();
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pembayaran/UploadProofTest.php
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pembayaran/UploadProofTest.php
git commit -m "test(pembayaran): feature test unggah bukti bayar"
git push
````

### Langkah 12: Test POS

**Pesan commit:** `test(pembayaran): feature test transaksi kasir POS`

Menguji pajak, kembalian, pengurangan stok, kode `POS-`, uang kurang, stok kurang, produk custom, dan akses struk.

**`tests/Feature/Pembayaran/PosTest.php`**

````php
<?php

namespace Tests\Feature\Pembayaran;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Use case Melayani Transaksi POS dan Mencetak Struk. Pemilik: Davina Farodisa */
class PosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_kasir_tampil(): void
    {
        $this->actingAs($this->kasir())->get(route('kasir.index'))->assertOk()->assertSee('Keranjang');
    }

    public function test_transaksi_tunai_menghitung_pajak_kembalian_dan_stok(): void
    {
        $product = Product::where('is_custom_design', false)->where('stock', '>=', 2)->first();
        $stock = $product->stock;
        $total = $product->price * 2 + (int) round($product->price * 2 * 0.1);

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 2]],
            'payment_method_id' => PaymentMethod::where('type', 'tunai')->first()->id,
            'cash_received' => $total + 5000,
        ])->assertRedirect(route('kasir.index'))->assertSessionHas('struk');

        $order = Order::where('channel', 'pos')->latest('id')->first();
        $this->assertStringStartsWith('POS-', $order->code);
        $this->assertSame('selesai', $order->status);
        $this->assertSame($total, $order->total);
        $this->assertSame(5000, $order->latestPayment->change_amount);
        $this->assertSame($stock - 2, $product->fresh()->stock);
    }

    public function test_uang_kurang_dan_stok_kurang_ditolak(): void
    {
        $product = Product::where('is_custom_design', false)->first();
        $tunai = PaymentMethod::where('type', 'tunai')->first()->id;

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'payment_method_id' => $tunai,
            'cash_received' => 1000,
        ])->assertSessionHasErrors('cash_received');

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $product->id, 'qty' => $product->stock + 1]],
            'payment_method_id' => $tunai,
            'cash_received' => 99999999,
        ])->assertSessionHasErrors('items.0.qty');

        $this->actingAs($this->kasir())->post(route('kasir.store'), ['items' => []])->assertSessionHasErrors(['items', 'payment_method_id']);
    }

    public function test_produk_custom_tidak_bisa_dijual_di_pos(): void
    {
        $custom = Product::where('is_custom_design', true)->first();

        $this->actingAs($this->kasir())->post(route('kasir.store'), [
            'items' => [['product_id' => $custom->id, 'qty' => 1]],
            'payment_method_id' => PaymentMethod::where('type', 'qris')->first()->id,
        ])->assertSessionHasErrors('items.0.product_id');
    }

    public function test_struk_bisa_dibuka_staf(): void
    {
        $order = Order::where('channel', 'pos')->first();

        $this->actingAs($this->kasir())->get(route('struk.show', $order))->assertOk()->assertSee($order->code)->assertSee('Cetak struk');
        $this->actingAs($this->pelanggan())->get(route('struk.show', $order))->assertForbidden();
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Pembayaran/PosTest.php
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Pembayaran/PosTest.php
git commit -m "test(pembayaran): feature test transaksi kasir POS"
git push
````

### Langkah 13: Test laporan

**Pesan commit:** `test(pembayaran): feature test laporan dan ekspor CSV`

Menguji halaman laporan, validasi tanggal, isi file CSV (BOM, header, filter kanal), dan larangan akses pelanggan.

**`tests/Feature/Pembayaran/LaporanTest.php`**

````php
<?php

namespace Tests\Feature\Pembayaran;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Use case Membuat dan Mengekspor Laporan. Pemilik: Davina Farodisa */
class LaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedBakeIn();
    }

    public function test_halaman_laporan_tampil(): void
    {
        $this->actingAs($this->admin())->get(route('laporan.index', ['from' => now()->subDays(7)->toDateString()]))
            ->assertOk()->assertSee('Total omzet')->assertSee('POS-');
    }

    public function test_validasi_rentang_tanggal(): void
    {
        $this->actingAs($this->admin())->get(route('laporan.index', ['from' => '2026-05-10', 'to' => '2026-05-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_ekspor_csv(): void
    {
        $response = $this->actingAs($this->kasir())->get(route('laporan.export', ['from' => now()->subDays(7)->toDateString(), 'channel' => 'pos']));

        $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=laporan-bakein-', $response->headers->get('content-disposition'));
        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Kode;Tanggal;Kanal', $csv);
        $this->assertStringContainsString('Kasir POS', $csv);
        $this->assertStringNotContainsString(';Online;', $csv);
    }

    public function test_pelanggan_tidak_bisa_membuka_laporan(): void
    {
        $this->actingAs($this->pelanggan())->get(route('laporan.export'))->assertForbidden();
    }
}
````

**Cek:**

````bash
php artisan test
````

Hasil yang diharapkan: Semua test lulus (83 test untuk seluruh aplikasi).

**Commit:**

````bash
git add tests/Feature/Pembayaran/LaporanTest.php
git commit -m "test(pembayaran): feature test laporan dan ekspor CSV"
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
4. Buka GitHub, buat **Pull Request** dari `feature/davina-pembayaran` ke `develop` (bukan ke `main`). Isi deskripsi dengan daftar fitur dan hasil `php artisan test`.
5. Minta satu anggota lain mereview. Setelah disetujui, merge Pull Request tersebut.

## 6. Kaitan dengan rubrik

| Komponen | Bukti di modul ini |
|---|---|
| Kesesuaian desain dan implementasi | Tampilan mengikuti palet dan tipografi Figma lewat `tokens.css` dan CSS modul kamu |
| Kualitas CRUD dan validasi | Metode pembayaran (tabel `payment_methods`) termasuk unggah gambar QRIS. Halaman dengan FormRequest dan pesan galat berbahasa Indonesia |
| API | Route di `routes/api/pembayaran.php`, controller di `app/Http/Controllers/Api/Pembayaran`, keluaran JSON lewat Resource |
| Middleware dan proteksi akses | `role:` di route, policy atau `authorize()` di FormRequest, diuji di folder `tests/Feature/Pembayaran` |
| Git | 13 commit dari panduan ini, ditambah commit perbaikan kamu sendiri (target lebih dari 10) |

