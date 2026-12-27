@extends('layouts.dashboard')
@section('title', 'Ubah Pengguna')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Ubah data '.$user->name)
@section('content')
<a href="{{ route('pengguna.index') }}" class="back-link"><x-icon name="arrow-left" 
class="icon-sm"/> Kembali ke daftar pengguna</a>
<form method="POST" action="{{ route('pengguna.update', $user) }}" class="card form-card" 
novalidate data-validate>
@csrf
@method('PUT')
<div class="card-head">
<h2>Ubah pengguna</h2>
<span class="badge badge-brand">{{ $user->roleLabel() }}</span>
</div>
@include('akun.pengguna._form')
<div class="card-foot form-actions">
<a href="{{ route('pengguna.index') }}" class="btn btn-outline">Batal</a>
<button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan 
perubahan</button>
</div>
</form>
@endsection
@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush