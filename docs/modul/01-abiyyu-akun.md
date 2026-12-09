# Modul 1: Akun dan Manajemen User

**Pemilik:** Abiyyu Wahyu Adji (109062500125)  
**Branch kerja:** `feature/abiyyu-akun`  
**Jumlah langkah:** 13 commit

Panduan ini membangun ulang modul milikmu langkah demi langkah sampai hasilnya sama persis dengan web Bake In yang sudah jadi. Satu langkah sama dengan satu commit. Kerjakan berurutan, jalankan bagian **Cek** di setiap langkah, lalu commit dengan pesan yang sudah disediakan.

> Penting: commit harus dibuat dari laptop dan akun GitHub kamu sendiri. Penilaian Git dihitung per anggota dari riwayat commit, jadi jangan minta teman meng-commit untukmu.

## 1. Cakupan modul

**Use case APSI yang kamu kerjakan:**

- Masuk ke Dashboard (aktor Kasir)
- Register dan login pelanggan (syarat ketentuan: manajemen user termasuk login dan register)
- Kelola pengguna oleh admin (CRUD penuh)
- Ringkasan penjualan di dashboard

**CRUD utama:** Pengguna (tabel `users`): tambah, lihat daftar, ubah, hapus. Halaman: `/dashboard/pengguna`.

**REST API GET (JSON):**

- `POST /api/v1/login` mendapatkan token Sanctum
- `GET /api/v1/me` data akun yang sedang masuk
- `GET /api/v1/users` daftar pengguna (admin)
- `GET /api/v1/users/{id}` detail pengguna (admin)

**File milikmu** (hanya file ini yang kamu buat atau ubah):

````text
app/Http/Controllers/Akun/AuthController.php
app/Http/Controllers/Akun/PenggunaController.php
app/Http/Controllers/Akun/ProfilController.php
app/Http/Controllers/Akun/RingkasanController.php
app/Http/Controllers/Api/Akun/AuthApiController.php
app/Http/Controllers/Api/Akun/UserApiController.php
app/Http/Requests/Akun/LoginRequest.php
app/Http/Requests/Akun/RegisterRequest.php
app/Http/Requests/Akun/StoreUserRequest.php
app/Http/Requests/Akun/UpdateProfileRequest.php
app/Http/Requests/Akun/UpdateUserRequest.php
app/Http/Resources/UserResource.php
database/seeders/AkunSeeder.php
public/css/auth.css
public/css/pengguna.css
public/js/auth.js
resources/views/akun/daftar.blade.php
resources/views/akun/masuk.blade.php
resources/views/akun/pengguna/_form.blade.php
resources/views/akun/pengguna/create.blade.php
resources/views/akun/pengguna/edit.blade.php
resources/views/akun/pengguna/index.blade.php
resources/views/akun/profil.blade.php
resources/views/akun/ringkasan.blade.php
routes/api/akun.php
routes/web/akun.php
tests/Feature/Akun/AuthTest.php
tests/Feature/Akun/RoleMiddlewareTest.php
tests/Feature/Akun/UserCrudTest.php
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
git checkout -b feature/abiyyu-akun
````

## 3. Ketergantungan dengan modul lain

Modul ini adalah modul pertama yang digabung. Tidak ada ketergantungan selain fondasi, jadi usahakan selesai lebih dulu karena modul lain memakai akun dari seeder kamu.

## 4. Langkah pengerjaan

Pola setiap langkah:

````bash
# 1. buat atau ubah file sesuai langkah
# 2. jalankan perintah Cek
# 3. simpan ke Git
git add <daftar file langkah ini>
git commit -m "<pesan commit langkah ini>"
git push -u origin feature/abiyyu-akun
````

### Langkah 1: Seeder akun contoh

**Pesan commit:** `feat(akun): seeder akun admin, kasir, dan pelanggan`

Seeder mengisi tabel `users` dengan 1 admin, 1 kasir, dan 3 pelanggan agar semua anggota punya akun untuk mencoba fitur. `DatabaseSeeder` di fondasi otomatis memanggil seeder ini jika kelasnya ada.

**`database/seeders/AkunSeeder.php`**

````php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Alya Rahma', 'email' => 'admin@bakein.id', 'phone' => '081226001122', 'role' => 'admin', 'password' => 'bakein123'],
            ['name' => 'Rina Kartika', 'email' => 'kasir@bakein.id', 'phone' => '081226003344', 'role' => 'kasir', 'password' => 'bakein123'],
            ['name' => 'Nadia Putri', 'email' => 'nadia@contoh.id', 'phone' => '081294775301', 'role' => 'pelanggan', 'password' => 'password123'],
            ['name' => 'Amanda Yusuf', 'email' => 'amanda@contoh.id', 'phone' => '085712014430', 'role' => 'pelanggan', 'password' => 'password123'],
            ['name' => 'Raka Ananta', 'email' => 'raka@contoh.id', 'phone' => '087889901221', 'role' => 'pelanggan', 'password' => 'password123'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data + ['is_active' => true]);
        }
    }
}
````

**Cek:**

````bash
php artisan migrate:fresh --seed
php artisan tinker --execute "echo App\Models\User::count();"
````

Hasil yang diharapkan: Angka `5` muncul.

**Commit:**

````bash
git add database/seeders/AkunSeeder.php
git commit -m "feat(akun): seeder akun admin, kasir, dan pelanggan"
git push
````

### Langkah 2: FormRequest masuk dan daftar

**Pesan commit:** `feat(akun): validasi form masuk dan daftar`

Validasi dilakukan di server lewat FormRequest. Poin penting di `RegisterRequest`: nama lengkap ditolak jika berisi `@` (tidak boleh berupa email) dan hanya boleh huruf, nomor WhatsApp harus format Indonesia, kata sandi minimal 8 karakter berisi huruf dan angka. `prepareForValidation()` merapikan input sebelum dicek.

**`app/Http/Requests/Akun/LoginRequest.php`**

````php
<?php

namespace App\Http\Requests\Akun;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->email))]);
    }
}
````

**`app/Http/Requests/Akun/RegisterRequest.php`**

````php
<?php

namespace App\Http\Requests\Akun;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Nama lengkap tidak boleh berupa alamat email, hanya huruf dan tanda baca nama.
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.not_regex' => 'Nama lengkap tidak boleh diisi alamat email.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62, contoh 081234567890.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->name),
            'email' => strtolower(trim((string) $this->email)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Akun/RegisterRequest.php
````

Hasil yang diharapkan: `No syntax errors detected`.

**Commit:**

````bash
git add app/Http/Requests/Akun/LoginRequest.php app/Http/Requests/Akun/RegisterRequest.php
git commit -m "feat(akun): validasi form masuk dan daftar"
git push
````

### Langkah 3: Controller autentikasi dan route awal

**Pesan commit:** `feat(akun): controller masuk, daftar, dan keluar`

`AuthController` menangani form masuk, daftar, dan keluar. Percobaan masuk dibatasi 5 kali per menit (`RateLimiter`), akun nonaktif ditolak, admin dan kasir diarahkan ke dashboard sedangkan pelanggan ke beranda. Route ditulis di `routes/web/akun.php` dan otomatis dimuat oleh `routes/web.php` milik fondasi lewat `file_exists()`, jadi kamu tidak perlu menyentuh file bersama.

**`routes/web/akun.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Akun\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
````

**`app/Http/Controllers/Akun/AuthController.php`**

````php
<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\LoginRequest;
use App\Http\Requests\Akun\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('akun.masuk');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $key = Str::lower($request->input('email')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi admin Bake In.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->isInternal()) {
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, '.$user->name.'.');
        }

        return redirect()->intended(url('/'))->with('success', 'Halo '.$user->name.', selamat datang kembali.');
    }

    public function showRegister(): View
    {
        return view('akun.daftar');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->validated() + ['role' => 'pelanggan', 'is_active' => true]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(url('/'))->with('success', 'Akun berhasil dibuat. Sekarang Anda bisa memesan custom cake.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Anda sudah keluar dari akun.');
    }
}
````

**Cek:**

````bash
php artisan route:list --path=masuk
````

Hasil yang diharapkan: Route `login` dan `login.store` tampil.

**Commit:**

````bash
git add routes/web/akun.php app/Http/Controllers/Akun/AuthController.php
git commit -m "feat(akun): controller masuk, daftar, dan keluar"
git push
````

### Langkah 4: Tampilan masuk dan daftar

**Pesan commit:** `feat(akun): halaman masuk dan daftar`

Kedua halaman memakai `autocomplete` yang benar (`name`, `email`, `tel`, `current-password`, `new-password`) supaya browser tidak mengisi nama dengan email. `auth.js` menambah pengecekan di sisi browser (nama tidak boleh berisi `@`) dan tombol lihat kata sandi, tanpa `alert()`. CSS khusus halaman ini ada di `auth.css` dan dimuat otomatis oleh `partials/styles`.

**`resources/views/akun/masuk.blade.php`**

````blade
@extends('layouts.publik')
@section('title', 'Masuk')

@section('content')
<section class="auth-wrap">
    <div class="container">
        <div class="auth-card">
            <aside class="auth-side">
                <div>
                    <p class="eyebrow">Bake In Purwokerto</p>
                    <h2 class="mt-2">Kue impianmu, tinggal beberapa langkah lagi.</h2>
                    <p>Masuk untuk memesan custom cake, mengunggah bukti bayar, dan memantau proses pembuatannya.</p>
                </div>
                <x-cake-art color="#e8a0b4" :seed="1"/>
                <ul class="auth-points">
                    <li><x-icon name="check-circle"/> Harga dihitung otomatis</li>
                    <li><x-icon name="check-circle"/> Status pesanan bisa dipantau kapan saja</li>
                </ul>
            </aside>

            <div class="auth-form">
                <div>
                    <h1>Masuk ke akun</h1>
                    <p class="lead">Gunakan email dan kata sandi yang sudah terdaftar.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="form" novalidate data-validate>
                    @csrf
                    <div class="field @error('email') has-error @enderror">
                        <label class="label" for="email">Email</label>
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" inputmode="email" required placeholder="nama@email.com" autofocus>
                        @error('email')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('password') has-error @enderror">
                        <label class="label" for="password">Kata sandi</label>
                        @include('partials.password-input', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'current-password', 'placeholder' => 'Masukkan kata sandi'])
                        @error('password')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk <x-icon name="arrow-right"/></button>
                </form>

                <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>

                <div class="demo-accounts">
                    <strong>Akun uji coba:</strong><br>
                    Admin <code>admin@bakein.id</code>, Kasir <code>kasir@bakein.id</code> (sandi <code>bakein123</code>)<br>
                    Pelanggan <code>nadia@contoh.id</code> (sandi <code>password123</code>)
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
````

**`resources/views/akun/daftar.blade.php`**

````blade
@extends('layouts.publik')
@section('title', 'Daftar Akun')

@section('content')
<section class="auth-wrap">
    <div class="container">
        <div class="auth-card">
            <aside class="auth-side">
                <div>
                    <p class="eyebrow">Gratis dan cepat</p>
                    <h2 class="mt-2">Buat akun, lalu rancang kuemu sendiri.</h2>
                    <p>Pilih rasa, ukuran, dan tulisan ucapan. Kami kabari setiap tahap pembuatannya.</p>
                </div>
                <x-cake-art color="#9aa77c" top="#e8a0b4" :seed="2"/>
                <ul class="auth-points">
                    <li><x-icon name="check-circle"/> Riwayat pesanan tersimpan rapi</li>
                    <li><x-icon name="check-circle"/> Pembayaran QRIS atau transfer bank</li>
                </ul>
            </aside>

            <div class="auth-form">
                <div>
                    <h1>Daftar akun pelanggan</h1>
                    <p class="lead">Isi data diri dengan benar agar kami mudah menghubungi Anda.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="form" novalidate data-validate>
                    @csrf
                    <div class="field @error('name') has-error @enderror">
                        <label class="label" for="name">Nama lengkap</label>
                        <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" autocapitalize="words" required minlength="3" maxlength="100" placeholder="Contoh: Nadia Putri" data-person-name>
                        <p class="error {{ $errors->has('name') ? '' : 'hidden' }}" data-error-for="name">{{ $errors->first('name') }}</p>
                    </div>
                    <div class="field @error('email') has-error @enderror">
                        <label class="label" for="email">Email</label>
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required maxlength="120" placeholder="nama@email.com">
                        @error('email')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('phone') has-error @enderror">
                        <label class="label" for="phone">Nomor WhatsApp</label>
                        <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" required placeholder="081234567890">
                        @error('phone')<p class="error">{{ $message }}</p>@else<p class="help">Dipakai admin untuk konfirmasi pesanan.</p>@enderror
                    </div>
                    <div class="grid-2">
                        <div class="field @error('password') has-error @enderror">
                            <label class="label" for="password">Kata sandi</label>
                            @include('partials.password-input', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'minlength' => 8, 'placeholder' => 'Minimal 8 karakter'])
                            @error('password')<p class="error">{{ $message }}</p>@else<p class="help">Gabungan huruf dan angka.</p>@enderror
                        </div>
                        <div class="field">
                            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                            @include('partials.password-input', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'minlength' => 8, 'placeholder' => 'Ketik ulang'])
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Buat akun <x-icon name="arrow-right"/></button>
                </form>

                <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
````

**`public/css/auth.css`**

````css
/* ==========================================================
   auth.css : halaman masuk, daftar, profil
   Pemilik: Abiyyu Wahyu Adji
   ========================================================== */
.auth-wrap { padding: var(--sp-10) 0 var(--sp-12); }
.auth-card {
    display: grid; grid-template-columns: 1fr 1fr; overflow: hidden;
    max-width: 980px; margin-inline: auto; background: var(--c-surface);
    border: 1px solid var(--c-border); border-radius: var(--r-xl); box-shadow: var(--shadow-md);
}
.auth-side {
    position: relative; display: flex; flex-direction: column; justify-content: space-between; gap: var(--sp-6);
    padding: var(--sp-10); background: var(--c-espresso); color: #fff; overflow: hidden;
}
.auth-side h2 { font-family: var(--font-display); font-weight: 400; font-size: var(--fs-3xl); line-height: 1.1; }
.auth-side p { color: rgba(255, 255, 255, .72); margin-top: var(--sp-3); }
.auth-side .cake-art { border-radius: var(--r-lg); aspect-ratio: 4 / 3; height: auto; }
.auth-points { display: flex; flex-direction: column; gap: var(--sp-2); font-size: var(--fs-sm); color: rgba(255, 255, 255, .85); }
.auth-points li { display: flex; gap: var(--sp-2); align-items: center; }
.auth-points .icon { color: var(--c-amber); }
.auth-form { padding: var(--sp-10); display: flex; flex-direction: column; gap: var(--sp-6); }
.auth-form h1 { font-size: var(--fs-2xl); }
.auth-form .lead { color: var(--c-muted); font-size: var(--fs-sm); margin-top: 6px; }
.auth-switch { font-size: var(--fs-sm); color: var(--c-muted); text-align: center; }
.auth-switch a { color: var(--c-brand); font-weight: 700; }
.demo-accounts { padding: var(--sp-4); border-radius: var(--r-md); background: var(--c-surface-2); border: 1px dashed var(--c-border-strong); font-size: var(--fs-xs); color: var(--c-muted); }
.demo-accounts code { color: var(--c-text); font-weight: 600; }
.password-field { position: relative; }
.password-field .input { padding-right: 48px; }
.password-toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: var(--c-muted); padding: 8px; border-radius: var(--r-sm); }
.password-toggle:hover { color: var(--c-text); }

.profile-grid { display: grid; grid-template-columns: 280px minmax(0, 1fr); gap: var(--sp-6); align-items: start; }
.profile-card { padding: var(--sp-6); text-align: center; display: flex; flex-direction: column; align-items: center; gap: var(--sp-2); }
.profile-card .avatar { width: 72px; height: 72px; font-size: var(--fs-xl); }

@media (max-width: 860px) {
    .auth-card { grid-template-columns: 1fr; }
    .auth-side { display: none; }
    .auth-form { padding: var(--sp-6); }
    .profile-grid { grid-template-columns: 1fr; }
}
````

**`public/js/auth.js`**

````js
/* ==========================================================
   auth.js : validasi sisi klien form akun (opsional,
   validasi utama tetap di server lewat FormRequest)
   Pemilik: Abiyyu Wahyu Adji
   ========================================================== */
(function () {
    'use strict';

    // Lihat/sembunyikan kata sandi
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-toggle-password]');
        if (!btn) { return; }
        var input = document.getElementById(btn.dataset.togglePassword);
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    // Nama lengkap tidak boleh berupa email atau berisi angka
    var NAME_RE = /^[A-Za-zÀ-ÿ\s.'-]+$/;

    function checkName(input) {
        var error = document.querySelector('[data-error-for="' + input.name + '"]');
        var value = input.value.trim();
        var message = '';
        if (value.indexOf('@') !== -1) {
            message = 'Nama lengkap tidak boleh diisi alamat email.';
        } else if (value.length > 0 && !NAME_RE.test(value)) {
            message = 'Nama lengkap hanya boleh berisi huruf dan spasi.';
        } else if (value.length > 0 && value.length < 3) {
            message = 'Nama lengkap minimal 3 karakter.';
        }
        input.setCustomValidity(message);
        if (error) {
            error.textContent = message;
            error.classList.toggle('hidden', message === '');
            input.closest('.field').classList.toggle('has-error', message !== '');
        }
        return message === '';
    }

    document.querySelectorAll('[data-person-name]').forEach(function (input) {
        input.addEventListener('input', function () { checkName(input); });
        input.addEventListener('blur', function () { checkName(input); });
    });

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var ok = true;
            form.querySelectorAll('[data-person-name]').forEach(function (input) {
                if (!checkName(input)) { ok = false; }
            });
            var pass = form.querySelector('#password');
            var confirm = form.querySelector('#password_confirmation');
            if (pass && confirm && confirm.value && pass.value !== confirm.value) {
                ok = false;
                if (window.BakeIn) { window.BakeIn.toast('Konfirmasi kata sandi belum sama.', 'error'); }
            }
            if (!ok) {
                e.preventDefault();
                if (window.BakeIn) { window.BakeIn.toast('Periksa kembali isian yang ditandai merah.', 'error'); }
            }
        });
    });
})();
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Buka `http://127.0.0.1:8000/masuk` lalu masuk dengan `admin@bakein.id` / `bakein123`. Coba daftar dengan nama `budi@mail.com`, harus muncul pesan galat.

**Commit:**

````bash
git add resources/views/akun/masuk.blade.php resources/views/akun/daftar.blade.php public/css/auth.css public/js/auth.js
git commit -m "feat(akun): halaman masuk dan daftar"
git push
````

### Langkah 5: Profil pelanggan

**Pesan commit:** `feat(akun): profil pelanggan`

Pelanggan bisa mengubah nama, email, nomor WA, dan kata sandi. Kata sandi lama wajib diisi jika ingin mengganti kata sandi (`current_password`). Route dilindungi `role:pelanggan`.

**`routes/web/akun.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Akun\AuthController;
use App\Http\Controllers\Akun\ProfilController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/akun/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/akun/profil', [ProfilController::class, 'update'])->name('profil.update');
});
````

**`app/Http/Requests/Akun/UpdateProfileRequest.php`**

````php
<?php

namespace App\Http\Requests\Akun;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 'email')->ignore($this->user())],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return (new StoreUserRequest)->messages() + [
            'current_password.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}
````

**`app/Http/Controllers/Akun/ProfilController.php`**

````php
<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('akun.profil', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'phone']);

        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
````

**`resources/views/akun/profil.blade.php`**

````blade
@extends('layouts.publik')
@section('title', 'Profil Saya')

@section('content')
<section class="page">
    <div class="container">
        <div class="page-head">
            <h1>Profil saya</h1>
            <p>Perbarui data diri dan kata sandi akun Anda.</p>
        </div>

        <div class="profile-grid">
            <div class="card profile-card">
                <span class="avatar">{{ $user->initials() }}</span>
                <strong>{{ $user->name }}</strong>
                <span class="muted small">{{ $user->email }}</span>
                <span class="badge badge-amber">{{ $user->orders()->count() }} pesanan</span>
                <a href="{{ safe_route('pesanan.index') }}" class="btn btn-outline btn-sm mt-4">Lihat pesanan saya</a>
            </div>

            <form method="POST" action="{{ route('profil.update') }}" class="card" novalidate data-validate>
                @csrf
                @method('PUT')
                <div class="card-head"><h2>Data diri</h2></div>
                <div class="card-body form">
                    <div class="field @error('name') has-error @enderror">
                        <label class="label" for="name">Nama lengkap</label>
                        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required data-person-name>
                        <p class="error {{ $errors->has('name') ? '' : 'hidden' }}" data-error-for="name">{{ $errors->first('name') }}</p>
                    </div>
                    <div class="grid-2">
                        <div class="field @error('email') has-error @enderror">
                            <label class="label" for="email">Email</label>
                            <input class="input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field @error('phone') has-error @enderror">
                            <label class="label" for="phone">Nomor WhatsApp</label>
                            <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" required>
                            @error('phone')<p class="error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-head" style="border-top:1px solid var(--c-border)"><h2>Ganti kata sandi <span class="muted small">(opsional)</span></h2></div>
                <div class="card-body form">
                    <div class="field @error('current_password') has-error @enderror">
                        <label class="label" for="current_password">Kata sandi saat ini</label>
                        @include('partials.password-input', ['id' => 'current_password', 'name' => 'current_password', 'autocomplete' => 'current-password', 'required' => false])
                        @error('current_password')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid-2">
                        <div class="field @error('password') has-error @enderror">
                            <label class="label" for="password">Kata sandi baru</label>
                            @include('partials.password-input', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'required' => false])
                            @error('password')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
                            @include('partials.password-input', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'required' => false])
                        </div>
                    </div>
                </div>
                <div class="card-foot form-actions">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
````

**Cek:**

````bash
php artisan route:list --name=profil
````

Hasil yang diharapkan: Masuk sebagai `nadia@contoh.id` / `password123` lalu buka `/akun/profil`.

**Commit:**

````bash
git add routes/web/akun.php app/Http/Requests/Akun/UpdateProfileRequest.php app/Http/Controllers/Akun/ProfilController.php resources/views/akun/profil.blade.php
git commit -m "feat(akun): profil pelanggan"
git push
````

### Langkah 6: Ringkasan penjualan (use case Masuk ke Dashboard)

**Pesan commit:** `feat(akun): ringkasan penjualan di dashboard`

Halaman pertama admin dan kasir setelah masuk. Menampilkan omzet hari ini, pertumbuhan dibanding kemarin, grafik batang 7 hari (CSS murni, tanpa library), pesanan yang perlu tindakan, dan stok menipis. Tautan ke modul lain memakai `safe_route()` sehingga halaman tetap jalan walau modul teman belum digabung.

**`routes/web/akun.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Akun\AuthController;
use App\Http\Controllers\Akun\ProfilController;
use App\Http\Controllers\Akun\RingkasanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/akun/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/akun/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/', RingkasanController::class)->name('dashboard');
});
````

**`app/Http/Controllers/Akun/RingkasanController.php`**

````php
<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Halaman Ringkasan Penjualan (use case "Masuk ke Dashboard").
 */
class RingkasanController extends Controller
{
    public function __invoke(): View
    {
        $paid = fn () => Order::whereNotIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'dibatalkan']);

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $revenueToday = (int) $paid()->whereDate('created_at', $today)->sum('total');
        $revenueYesterday = (int) $paid()->whereDate('created_at', $yesterday)->sum('total');
        $trxToday = $paid()->whereDate('created_at', $today)->count();
        $avgOrder = $trxToday > 0 ? (int) round($revenueToday / $trxToday) : 0;
        $growth = $revenueYesterday > 0 ? round(($revenueToday - $revenueYesterday) / $revenueYesterday * 100, 1) : null;

        $chart = collect(range(6, 0))->map(function ($daysAgo) use ($paid) {
            $date = Carbon::today()->subDays($daysAgo);

            return [
                'label' => $date->locale('id')->translatedFormat('D'),
                'date' => $date->locale('id')->translatedFormat('j M'),
                'total' => (int) $paid()->whereDate('created_at', $date)->sum('total'),
            ];
        });
        $chartMax = max(1, $chart->max('total'));

        $attention = Order::with('items')
            ->whereIn('status', ['menunggu_verifikasi', 'disetujui', 'diproses', 'siap_diambil'])
            ->orderByRaw("CASE status WHEN 'menunggu_verifikasi' THEN 1 WHEN 'siap_diambil' THEN 2 ELSE 3 END")
            ->orderBy('pickup_at')
            ->take(5)
            ->get();

        $lowStock = Product::active()->where('is_custom_design', false)->where('stock', '<=', 3)->orderBy('stock')->take(4)->get();

        return view('akun.ringkasan', [
            'revenueToday' => $revenueToday,
            'growth' => $growth,
            'trxToday' => $trxToday,
            'avgOrder' => $avgOrder,
            'pendingVerification' => Order::where('status', 'menunggu_verifikasi')->count(),
            'inProduction' => Order::whereIn('status', ['disetujui', 'diproses'])->count(),
            'chart' => $chart,
            'chartMax' => $chartMax,
            'attention' => $attention,
            'lowStock' => $lowStock,
        ]);
    }
}
````

**`resources/views/akun/ringkasan.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Ringkasan Penjualan')
@section('page_title', 'Ringkasan Penjualan')
@section('page_subtitle', 'Pantau performa Bake In hari ini')

@section('content')
@php
    $hour = (int) now()->format('G');
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<div class="content-head">
    <div>
        <h2>{{ $greet }}, {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</h2>
        <p>Berikut kondisi outlet Bake In per {{ tanggal(now(), 'l, j F Y') }}.</p>
    </div>
    <a href="{{ safe_route('kasir.index') }}" class="btn btn-primary"><x-icon name="store"/> Buka Kasir</a>
</div>

<div class="grid-4">
    <div class="card stat">
        <div class="stat-top">
            <span class="stat-icon"><x-icon name="coin"/></span>
            @if ($growth !== null)
                <span class="badge {{ $growth >= 0 ? 'badge-success' : 'badge-danger' }}">{{ $growth >= 0 ? '+' : '' }}{{ $growth }}% dari kemarin</span>
            @endif
        </div>
        <p class="stat-label">Pendapatan hari ini</p>
        <p class="stat-value money">{{ rupiah($revenueToday) }}</p>
    </div>
    <div class="card stat">
        <div class="stat-top"><span class="stat-icon is-blue"><x-icon name="file"/></span></div>
        <p class="stat-label">Transaksi lunas hari ini</p>
        <p class="stat-value">{{ $trxToday }}</p>
    </div>
    <a href="{{ safe_route('admin.pesanan.index', ['status' => 'menunggu_verifikasi']) }}" class="card stat">
        <div class="stat-top">
            <span class="stat-icon is-amber"><x-icon name="clipboard"/></span>
            @if ($pendingVerification > 0)<span class="badge badge-warning">Perlu dicek</span>@endif
        </div>
        <p class="stat-label">Menunggu verifikasi</p>
        <p class="stat-value">{{ $pendingVerification }}</p>
    </a>
    <div class="card stat">
        <div class="stat-top"><span class="stat-icon is-green"><x-icon name="trend"/></span></div>
        <p class="stat-label">Rata-rata per transaksi</p>
        <p class="stat-value money">{{ rupiah($avgOrder) }}</p>
    </div>
</div>

<div class="dash-grid">
    <section class="card">
        <div class="card-head">
            <div>
                <h3>Tren penjualan</h3>
                <p class="muted small">Pendapatan lunas 7 hari terakhir</p>
            </div>
            <span class="badge">7 hari</span>
        </div>
        <div class="card-body">
            <div class="bar-chart" role="img" aria-label="Grafik pendapatan 7 hari terakhir">
                @foreach ($chart as $i => $day)
                    <div class="bar-col {{ $loop->last ? 'is-today' : '' }}">
                        <span class="bar-value">{{ $day['total'] > 0 ? number_format($day['total'] / 1000, 0, ',', '.').'rb' : '0' }}</span>
                        <span class="bar" style="height: {{ max(2, round($day['total'] / $chartMax * 100)) }}%" title="{{ $day['date'] }}: {{ rupiah($day['total']) }}"></span>
                    </div>
                @endforeach
            </div>
            <div class="bar-labels">
                @foreach ($chart as $day)
                    <span><strong>{{ $day['label'] }}</strong>{{ $day['date'] }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <div class="stack" style="--gap: var(--sp-6)">
        <section class="card">
            <div class="card-head">
                <h3>Perlu perhatian</h3>
                <span class="badge badge-brand">{{ $inProduction }} di dapur</span>
            </div>
            <div class="card-body">
                @if ($attention->isEmpty())
                    <p class="muted small">Tidak ada pesanan yang perlu ditindaklanjuti.</p>
                @else
                    <div class="attention-list">
                        @foreach ($attention as $order)
                            <a href="{{ safe_route('admin.pesanan.show', $order) }}" class="attention-item">
                                <span class="stat-icon {{ $order->status === 'menunggu_verifikasi' ? 'is-amber' : ($order->status === 'siap_diambil' ? 'is-green' : '') }}"><x-icon :name="$order->status === 'menunggu_verifikasi' ? 'clock' : 'cake'" class="icon-sm"/></span>
                                <div>
                                    <strong>{{ $order->code }}, {{ $order->customer_name }}</strong>
                                    <span>{{ $order->statusLabel() }}, ambil {{ tanggal($order->pickup_at, 'j M H:i') }}</span>
                                </div>
                                <x-icon name="chevron-right" class="icon-sm"/>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h3>Stok menipis</h3>
                @if (Route::has('produk.index'))<a href="{{ safe_route('produk.index') }}" class="btn btn-ghost btn-sm">Kelola</a>@endif
            </div>
            <div class="card-body">
                @forelse ($lowStock as $product)
                    <div class="row-between small" style="padding:6px 0">
                        <span>{{ $product->name }}</span>
                        <span class="badge {{ $product->stock === 0 ? 'badge-danger' : 'badge-warning' }}">{{ $product->stockLabel() }}</span>
                    </div>
                @empty
                    <p class="muted small">Semua stok produk aman.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
````

**`public/css/pengguna.css`**

````css
/* ==========================================================
   pengguna.css : halaman kelola pengguna dan ringkasan
   Pemilik: Abiyyu Wahyu Adji
   ========================================================== */
.user-cell { display: flex; align-items: center; gap: var(--sp-3); }
.user-cell strong { display: block; }
.user-cell span { font-size: var(--fs-xs); color: var(--c-muted); }
.role-summary { display: flex; gap: var(--sp-3); flex-wrap: wrap; }
.role-summary .badge { font-size: var(--fs-sm); padding: 6px 12px; }
.form-card { max-width: 760px; }

/* Grafik batang tren penjualan (CSS murni) */
.bar-chart { display: grid; grid-template-columns: repeat(7, 1fr); gap: var(--sp-3); align-items: end; height: 220px; padding-top: var(--sp-4); border-bottom: 1px solid var(--c-border); }
.bar-col { display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 6px; height: 100%; }
.bar { width: 100%; max-width: 48px; border-radius: 8px 8px 2px 2px; background: linear-gradient(180deg, var(--c-amber), var(--c-brand)); min-height: 4px; position: relative; }
.bar-col.is-today .bar { background: linear-gradient(180deg, #ffbe4d, var(--c-espresso)); }
.bar-value { font-size: 10px; color: var(--c-muted); white-space: nowrap; }
.bar-labels { display: grid; grid-template-columns: repeat(7, 1fr); gap: var(--sp-3); text-align: center; font-size: var(--fs-xs); color: var(--c-muted); padding-top: var(--sp-2); }
.bar-labels strong { display: block; color: var(--c-text); font-weight: 600; }
.attention-list { display: flex; flex-direction: column; gap: var(--sp-3); }
.attention-item { display: flex; align-items: center; gap: var(--sp-3); padding: var(--sp-3) var(--sp-4); border: 1px solid var(--c-border); border-radius: var(--r-md); background: var(--c-surface-2); }
.attention-item:hover { border-color: var(--c-border-strong); background: #fff; }
.attention-item .stat-icon { width: 36px; height: 36px; }
.attention-item strong { display: block; font-size: var(--fs-sm); }
.attention-item span { font-size: var(--fs-xs); color: var(--c-muted); }
.attention-item .icon:last-child { margin-left: auto; color: var(--c-subtle); }
.dash-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr); gap: var(--sp-6); align-items: start; }

@media (max-width: 1080px) { .dash-grid { grid-template-columns: 1fr; } }
@media (max-width: 560px) { .bar-value { display: none; } .bar-chart, .bar-labels { gap: 6px; } }
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Masuk sebagai admin, halaman `/dashboard` tampil.

**Commit:**

````bash
git add routes/web/akun.php app/Http/Controllers/Akun/RingkasanController.php resources/views/akun/ringkasan.blade.php public/css/pengguna.css
git commit -m "feat(akun): ringkasan penjualan di dashboard"
git push
````

### Langkah 7: FormRequest CRUD pengguna

**Pesan commit:** `feat(akun): validasi tambah dan ubah pengguna`

`StoreUserRequest` hanya boleh dipakai admin (`authorize()`), peran harus salah satu dari `admin`, `kasir`, `pelanggan`. `UpdateUserRequest` mengabaikan email milik pengguna itu sendiri saat cek unik, kata sandi boleh kosong, dan admin dilarang menurunkan peran atau menonaktifkan akunnya sendiri (`withValidator`).

**`app/Http/Requests/Akun/StoreUserRequest.php`**

````php
<?php

namespace App\Http\Requests\Akun;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['boolean'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.not_regex' => 'Nama lengkap tidak boleh diisi alamat email.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62, contoh 081234567890.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => $this->phone ? preg_replace('/[\s-]/', '', (string) $this->phone) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
````

**`app/Http/Requests/Akun/UpdateUserRequest.php`**

````php
<?php

namespace App\Http\Requests\Akun;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $user = $this->route('pengguna');

        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return (new StoreUserRequest)->messages();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => $this->phone ? preg_replace('/[\s-]/', '', (string) $this->phone) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $target = $this->route('pengguna');
            if ($target && $target->id === $this->user()->id) {
                if ($this->input('role') !== 'admin') {
                    $validator->errors()->add('role', 'Anda tidak bisa menurunkan peran akun Anda sendiri.');
                }
                if (! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', 'Anda tidak bisa menonaktifkan akun Anda sendiri.');
                }
            }
        });
    }
}
````

**Cek:**

````bash
php -l app/Http/Requests/Akun/UpdateUserRequest.php
````

Hasil yang diharapkan: Tidak ada galat sintaks.

**Commit:**

````bash
git add app/Http/Requests/Akun/StoreUserRequest.php app/Http/Requests/Akun/UpdateUserRequest.php
git commit -m "feat(akun): validasi tambah dan ubah pengguna"
git push
````

### Langkah 8: Controller CRUD pengguna

**Pesan commit:** `feat(akun): controller CRUD pengguna`

Resource controller lengkap: `index` (cari dan filter peran), `create`, `store`, `edit`, `update`, `destroy`. Admin tidak bisa menghapus dirinya sendiri, dan token API pengguna yang dihapus ikut dicabut. Route `pengguna` hanya untuk `role:admin`.

**`app/Http/Controllers/Akun/PenggunaController.php`**

````php
<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\StoreUserRequest;
use App\Http\Requests\Akun\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Pengguna (khusus admin). Pemilik: Abiyyu Wahyu Adji
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('orders')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'kasir' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $counts = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('akun.pengguna.index', compact('users', 'counts'));
    }

    public function create(): View
    {
        return view('akun.pengguna.create', ['user' => new User(['role' => 'kasir', 'is_active' => true])]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function show(User $pengguna): RedirectResponse
    {
        return redirect()->route('pengguna.edit', $pengguna);
    }

    public function edit(User $pengguna): View
    {
        return view('akun.pengguna.edit', ['user' => $pengguna]);
    }

    public function update(UpdateUserRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->safe()->except(['password', 'password_confirmation']);

        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $pengguna->tokens()->delete();
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
````

**`routes/web/akun.php`** (versi akhir, timpa isi sebelumnya)

````php
<?php

/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Akun\AuthController;
use App\Http\Controllers\Akun\PenggunaController;
use App\Http\Controllers\Akun\ProfilController;
use App\Http\Controllers\Akun\RingkasanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/akun/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/akun/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/', RingkasanController::class)->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('pengguna', PenggunaController::class)->parameters(['pengguna' => 'pengguna']);
});
````

**Cek:**

````bash
php artisan route:list --name=pengguna
````

Hasil yang diharapkan: 7 route `pengguna.*` tampil.

**Commit:**

````bash
git add app/Http/Controllers/Akun/PenggunaController.php routes/web/akun.php
git commit -m "feat(akun): controller CRUD pengguna"
git push
````

### Langkah 9: View CRUD pengguna

**Pesan commit:** `feat(akun): tampilan daftar dan form pengguna`

Form dipakai bersama oleh halaman tambah dan ubah (`_form`). Hapus memakai modal konfirmasi kustom lewat atribut `data-confirm`, bukan `confirm()` bawaan browser.

**`resources/views/akun/pengguna/index.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Pengguna')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Kelola akun admin, kasir, dan pelanggan')

@section('content')
<div class="content-head">
    <div>
        <h2>Daftar pengguna</h2>
        <p>Atur siapa saja yang bisa masuk ke dashboard dan web pemesanan.</p>
    </div>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah pengguna</a>
</div>

<div class="card">
    <div class="card-head">
        <div class="role-summary">
            @foreach (\App\Models\User::ROLES as $value => $label)
                <span class="badge {{ $value === 'admin' ? 'badge-brand' : ($value === 'kasir' ? 'badge-info' : 'badge-amber') }}">{{ $label }}: {{ $counts[$value] ?? 0 }}</span>
            @endforeach
        </div>
        <form method="GET" class="toolbar">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari pengguna</span>
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email">
            </label>
            <select class="select" name="role" aria-label="Filter peran" onchange="this.form.submit()">
                <option value="">Semua peran</option>
                @foreach (\App\Models\User::ROLES as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($users->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="users" class="icon-lg"/></span>
            <h3>Pengguna tidak ditemukan</h3>
            <p>Coba ubah kata kunci pencarian atau filter peran.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Pengguna</th><th>WhatsApp</th><th>Peran</th><th>Status</th><th>Pesanan</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="avatar">{{ $user->initials() }}</span>
                                    <div><strong>{{ $user->name }}</strong><span>{{ $user->email }}</span></div>
                                </div>
                            </td>
                            <td class="nowrap">{{ $user->phone ?? '-' }}</td>
                            <td><span class="badge {{ $user->role === 'admin' ? 'badge-brand' : ($user->role === 'kasir' ? 'badge-info' : 'badge-amber') }}">{{ $user->roleLabel() }}</span></td>
                            <td>
                                @if ($user->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-danger badge-dot">Nonaktif</span>@endif
                            </td>
                            <td>{{ $user->orders_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('pengguna.edit', $user) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('pengguna.destroy', $user) }}" data-confirm="Hapus {{ $user->name }}?" data-confirm-text="Akun ini tidak bisa masuk lagi. Riwayat pesanannya tetap tersimpan." data-confirm-ok="Ya, hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $user->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} pengguna</span>
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
````

**`resources/views/akun/pengguna/_form.blade.php`**

````blade
{{-- Form tambah/ubah pengguna. Pemilik: Abiyyu Wahyu Adji --}}
<div class="card-body form">
    <div class="field @error('name') has-error @enderror">
        <label class="label" for="name">Nama lengkap</label>
        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="off" required data-person-name placeholder="Contoh: Rina Kartika">
        <p class="error {{ $errors->has('name') ? '' : 'hidden' }}" data-error-for="name">{{ $errors->first('name') }}</p>
    </div>
    <div class="grid-2">
        <div class="field @error('email') has-error @enderror">
            <label class="label" for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="off" required placeholder="nama@bakein.id">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('phone') has-error @enderror">
            <label class="label" for="phone">Nomor WhatsApp <span class="opt">(opsional)</span></label>
            <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="off" placeholder="081234567890">
            @error('phone')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid-2">
        <div class="field @error('role') has-error @enderror">
            <label class="label" for="role">Peran</label>
            <select class="select" id="role" name="role" required>
                @foreach (\App\Models\User::ROLES as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role')<p class="error">{{ $message }}</p>@else<p class="help">Kasir bisa melayani POS, approval, produksi, dan laporan.</p>@enderror
        </div>
        <div class="field @error('is_active') has-error @enderror">
            <span class="label">Status akun</span>
            <input type="hidden" name="is_active" value="0">
            <label class="check" style="min-height:46px"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Akun aktif dan boleh masuk</label>
            @error('is_active')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid-2">
        <div class="field @error('password') has-error @enderror">
            <label class="label" for="password">Kata sandi @if ($user->exists)<span class="opt">(kosongkan jika tidak diganti)</span>@endif</label>
            @include('partials.password-input', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'required' => ! $user->exists, 'placeholder' => 'Minimal 8 karakter'])
            @error('password')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            @include('partials.password-input', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'required' => ! $user->exists])
        </div>
    </div>
</div>
````

**`resources/views/akun/pengguna/create.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Tambah Pengguna')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Tambah akun baru')

@section('content')
<a href="{{ route('pengguna.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar pengguna</a>
<form method="POST" action="{{ route('pengguna.store') }}" class="card form-card" novalidate data-validate>
    @csrf
    <div class="card-head"><h2>Tambah pengguna</h2></div>
    @include('akun.pengguna._form')
    <div class="card-foot form-actions">
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan pengguna</button>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
````

**`resources/views/akun/pengguna/edit.blade.php`**

````blade
@extends('layouts.dashboard')
@section('title', 'Ubah Pengguna')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Ubah data '.$user->name)

@section('content')
<a href="{{ route('pengguna.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar pengguna</a>
<form method="POST" action="{{ route('pengguna.update', $user) }}" class="card form-card" novalidate data-validate>
    @csrf
    @method('PUT')
    <div class="card-head">
        <h2>Ubah pengguna</h2>
        <span class="badge badge-brand">{{ $user->roleLabel() }}</span>
    </div>
    @include('akun.pengguna._form')
    <div class="card-foot form-actions">
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan perubahan</button>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush
````

**Cek:**

````bash
php artisan serve
````

Hasil yang diharapkan: Sebagai admin buka `/dashboard/pengguna`, coba tambah kasir baru, ubah, lalu hapus.

**Commit:**

````bash
git add resources/views/akun/pengguna/index.blade.php resources/views/akun/pengguna/_form.blade.php resources/views/akun/pengguna/create.blade.php resources/views/akun/pengguna/edit.blade.php
git commit -m "feat(akun): tampilan daftar dan form pengguna"
git push
````

### Langkah 10: API autentikasi

**Pesan commit:** `feat(akun): API login, me, dan logout dengan Sanctum`

`POST /api/v1/login` mengembalikan token Sanctum. Token dikirim sebagai header `Authorization: Bearer <token>`. `UserResource` memastikan kata sandi tidak pernah ikut keluar di JSON.

**`routes/api/akun.php`** (versi sementara, akan dilengkapi di langkah berikutnya)

````php
<?php

/*
| REST API modul Akun. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Api\Akun\AuthApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1')->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');
});
````

**`app/Http/Resources/UserResource.php`**

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'role_label' => $this->roleLabel(),
            'is_active' => $this->is_active,
            'orders_count' => $this->whenCounted('orders'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
````

**`app/Http/Controllers/Api/Akun/AuthApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Akun;

use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    /** POST /api/v1/login : menukar email dan kata sandi dengan token Sanctum. */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Akun sedang dinonaktifkan.'], 403);
        }

        $token = $user->createToken($request->input('device_name', 'api'))->plainTextToken;

        return response()->json([
            'message' => 'Berhasil masuk.',
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => new UserResource($user),
        ]);
    }

    /** GET /api/v1/me */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /** POST /api/v1/logout */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}
````

**Cek:**

````bash
curl -s -X POST http://127.0.0.1:8000/api/v1/login -H "Accept: application/json" -d "email=admin@bakein.id&password=bakein123"
````

Hasil yang diharapkan: JSON berisi `token` dan `data`.

**Commit:**

````bash
git add routes/api/akun.php app/Http/Resources/UserResource.php app/Http/Controllers/Api/Akun/AuthApiController.php
git commit -m "feat(akun): API login, me, dan logout dengan Sanctum"
git push
````

### Langkah 11: API GET pengguna

**Pesan commit:** `feat(akun): API GET daftar dan detail pengguna`

Memenuhi syarat API GET semua data dan data spesifik. Dilindungi `auth:sanctum` dan `role:admin`. Tanpa token hasilnya JSON 401, dengan token pelanggan hasilnya JSON 403.

**`app/Http/Controllers/Api/Akun/UserApiController.php`**

````php
<?php

namespace App\Http\Controllers\Api\Akun;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * REST API Pengguna (GET). Pemilik: Abiyyu Wahyu Adji
 */
class UserApiController extends Controller
{
    /** GET /api/v1/users */
    public function index(Request $request): AnonymousResourceCollection
    {
        $users = User::withCount('orders')
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->orderBy('name')
            ->paginate(20);

        return UserResource::collection($users);
    }

    /** GET /api/v1/users/{id} */
    public function show(User $user): UserResource
    {
        return new UserResource($user->loadCount('orders'));
    }
}
````

**`routes/api/akun.php`** (versi akhir, timpa isi sebelumnya)

````php
<?php

/*
| REST API modul Akun. Pemilik: Abiyyu Wahyu Adji
*/

use App\Http\Controllers\Api\Akun\AuthApiController;
use App\Http\Controllers\Api\Akun\UserApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1')->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me'])->name('me');
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserApiController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserApiController::class, 'show'])->name('users.show');
    });
});
````

**Cek:**

````bash
curl -s http://127.0.0.1:8000/api/v1/users -H "Accept: application/json" -H "Authorization: Bearer TOKEN_ADMIN"
````

Hasil yang diharapkan: JSON daftar pengguna dengan `meta` pagination.

**Commit:**

````bash
git add app/Http/Controllers/Api/Akun/UserApiController.php routes/api/akun.php
git commit -m "feat(akun): API GET daftar dan detail pengguna"
git push
````

### Langkah 12: Test autentikasi dan middleware

**Pesan commit:** `test(akun): feature test autentikasi dan proteksi role`

Membuktikan: daftar berhasil, nama berupa email ditolak, akun nonaktif tidak bisa masuk, tamu diarahkan ke halaman masuk, pelanggan mendapat 403 di dashboard, dan API mengembalikan JSON 401/403/404.

**`tests/Feature/Akun/AuthTest.php`**

````php
<?php

namespace Tests\Feature\Akun;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pemilik: Abiyyu Wahyu Adji */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_dan_daftar_tampil(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('autocomplete="current-password"', false);
        $this->get(route('register'))->assertOk()->assertSee('autocomplete="name"', false)->assertSee('autocomplete="new-password"', false);
    }

    public function test_pelanggan_bisa_mendaftar_dan_langsung_masuk(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari Wulandari',
            'email' => 'sari@contoh.id',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'sari@contoh.id', 'role' => 'pelanggan']);
    }

    public function test_nama_lengkap_tidak_boleh_berupa_email(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'sari@contoh.id',
            'email' => 'sari@contoh.id',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_daftar_menolak_nomor_dan_password_lemah(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari Wulandari',
            'email' => 'bukan-email',
            'phone' => '12345',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['email', 'phone', 'password']);
    }

    public function test_admin_masuk_diarahkan_ke_dashboard(): void
    {
        $admin = User::factory()->role('admin')->create(['email' => 'a@bakein.id']);

        $this->post(route('login.store'), ['email' => 'a@bakein.id', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_password_salah_ditolak(): void
    {
        User::factory()->create(['email' => 'b@contoh.id']);

        $this->post(route('login.store'), ['email' => 'b@contoh.id', 'password' => 'salah12345'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        User::factory()->inactive()->create(['email' => 'c@contoh.id']);

        $this->post(route('login.store'), ['email' => 'c@contoh.id', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_keluar(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect();
        $this->assertGuest();
    }

    public function test_api_login_mengembalikan_token(): void
    {
        User::factory()->create(['email' => 'd@contoh.id']);

        $this->postJson('/api/v1/login', ['email' => 'd@contoh.id', 'password' => 'password123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'data' => ['id', 'name', 'email', 'role']]);
    }
}
````

**`tests/Feature/Akun/RoleMiddlewareTest.php`**

````php
<?php

namespace Tests\Feature\Akun;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Proteksi akses web dan API. Pemilik: Abiyyu Wahyu Adji */
class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('profil.edit'))->assertRedirect(route('login'));
    }

    public function test_pelanggan_ditolak_dari_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertForbidden();
    }

    public function test_kasir_ditolak_dari_menu_khusus_admin(): void
    {
        $kasir = User::factory()->role('kasir')->create();

        $this->actingAs($kasir)->get(route('dashboard'))->assertOk();
        $this->actingAs($kasir)->get(route('pengguna.index'))->assertForbidden();
    }

    public function test_api_tanpa_token_mendapat_json_401(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized()->assertJson(['message' => 'Silakan masuk terlebih dahulu.']);
        $this->get('/api/v1/users')->assertUnauthorized()->assertHeader('content-type', 'application/json');
    }

    public function test_api_role_salah_mendapat_json_403(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/users')->assertForbidden()->assertJsonStructure(['message']);
    }

    public function test_api_data_tidak_ditemukan_mendapat_json_404(): void
    {
        Sanctum::actingAs(User::factory()->role('admin')->create());

        $this->getJson('/api/v1/users/99999')->assertNotFound()->assertJson(['message' => 'Data tidak ditemukan.']);
    }
}
````

**Cek:**

````bash
php artisan test tests/Feature/Akun
````

Hasil yang diharapkan: Semua test lulus.

**Commit:**

````bash
git add tests/Feature/Akun/AuthTest.php tests/Feature/Akun/RoleMiddlewareTest.php
git commit -m "test(akun): feature test autentikasi dan proteksi role"
git push
````

### Langkah 13: Test CRUD pengguna

**Pesan commit:** `test(akun): feature test CRUD pengguna dan API users`

Menguji tambah, validasi, ubah, hapus pengguna, larangan menurunkan peran sendiri, ubah profil, serta API users.

**`tests/Feature/Akun/UserCrudTest.php`**

````php
<?php

namespace Tests\Feature\Akun;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** CRUD pengguna dan API users. Pemilik: Abiyyu Wahyu Adji */
class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->role('admin')->create();
    }

    public function test_daftar_dan_form_pengguna_tampil(): void
    {
        $this->actingAs($this->admin)->get(route('pengguna.index'))->assertOk()->assertSee($this->admin->name);
        $this->actingAs($this->admin)->get(route('pengguna.create'))->assertOk();
    }

    public function test_admin_menambah_kasir(): void
    {
        $this->actingAs($this->admin)->post(route('pengguna.store'), [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@bakein.id',
            'phone' => '081311112222',
            'role' => 'kasir',
            'is_active' => 1,
            'password' => 'kasir12345',
            'password_confirmation' => 'kasir12345',
        ])->assertRedirect(route('pengguna.index'));

        $this->assertDatabaseHas('users', ['email' => 'dewi@bakein.id', 'role' => 'kasir']);
    }

    public function test_validasi_tambah_pengguna(): void
    {
        $this->actingAs($this->admin)->post(route('pengguna.store'), [
            'name' => '',
            'email' => $this->admin->email,
            'role' => 'superadmin',
        ])->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_mengubah_pengguna(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->put(route('pengguna.update', $user), [
            'name' => 'Nama Baru',
            'email' => $user->email,
            'phone' => '081299998888',
            'role' => 'kasir',
            'is_active' => 1,
        ])->assertRedirect(route('pengguna.index'));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nama Baru', 'role' => 'kasir']);
    }

    public function test_admin_tidak_bisa_menurunkan_peran_sendiri(): void
    {
        $this->actingAs($this->admin)->put(route('pengguna.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'kasir',
            'is_active' => 1,
        ])->assertSessionHasErrors('role');
    }

    public function test_admin_menghapus_pengguna_tapi_bukan_dirinya(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->delete(route('pengguna.destroy', $user))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        $this->actingAs($this->admin)->delete(route('pengguna.destroy', $this->admin));
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_pelanggan_mengubah_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profil.update'), [
            'name' => 'Nadia Putri',
            'email' => $user->email,
            'phone' => '081277776666',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nadia Putri']);
    }

    public function test_api_users_index_dan_show(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($this->admin);

        $this->getJson('/api/v1/users')->assertOk()->assertJsonStructure(['data' => [['id', 'name', 'email', 'role']], 'meta']);
        $this->getJson('/api/v1/users/'.$user->id)->assertOk()->assertJsonPath('data.email', $user->email);
        $this->getJson('/api/v1/users/'.$user->id)->assertJsonMissingPath('data.password');
    }
}
````

**Cek:**

````bash
php artisan test
````

Hasil yang diharapkan: Semua test lulus (23 test untuk modul Akun).

**Commit:**

````bash
git add tests/Feature/Akun/UserCrudTest.php
git commit -m "test(akun): feature test CRUD pengguna dan API users"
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
4. Buka GitHub, buat **Pull Request** dari `feature/abiyyu-akun` ke `develop` (bukan ke `main`). Isi deskripsi dengan daftar fitur dan hasil `php artisan test`.
5. Minta satu anggota lain mereview. Setelah disetujui, merge Pull Request tersebut.

## 6. Kaitan dengan rubrik

| Komponen | Bukti di modul ini |
|---|---|
| Kesesuaian desain dan implementasi | Tampilan mengikuti palet dan tipografi Figma lewat `tokens.css` dan CSS modul kamu |
| Kualitas CRUD dan validasi | Pengguna (tabel `users`) dengan FormRequest dan pesan galat berbahasa Indonesia |
| API | Route di `routes/api/akun.php`, controller di `app/Http/Controllers/Api/Akun`, keluaran JSON lewat Resource |
| Middleware dan proteksi akses | `role:` di route, policy atau `authorize()` di FormRequest, diuji di folder `tests/Feature/Akun` |
| Git | 13 commit dari panduan ini, ditambah commit perbaikan kamu sendiri (target lebih dari 10) |

