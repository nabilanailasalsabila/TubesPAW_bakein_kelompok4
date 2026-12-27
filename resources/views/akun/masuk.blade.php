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