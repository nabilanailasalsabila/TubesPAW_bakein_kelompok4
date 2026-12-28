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
                            @include('partials.password-input', ['id' => 'password', 'name' =>'password', 'autocomplete' => 'new-password', 'required' => false])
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