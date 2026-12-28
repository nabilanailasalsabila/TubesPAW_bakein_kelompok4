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