@extends('layouts.dashboard')
@section('title', 'Tambah Pengguna')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Tambah akun baru')
@section('content')
<a href="{{ route('pengguna.index') }}" class="back-link"><x-icon name="arrow-left" 
class="icon-sm"/> Kembali ke daftar pengguna</a>
<form method="POST" action="{{ route('pengguna.store') }}" class="card form-card" novalidate 
data-validate>
@csrf
<div class="card-head"><h2>Tambah pengguna</h2></div>
@include('akun.pengguna._form')
<div class="card-foot form-actions">
<a href="{{ route('pengguna.index') }}" class="btn btn-outline">Batal</a>
<button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan 
pengguna</button>
</div>
</form>
@endsection
@push('scripts')
<script src="{{ asset('js/auth.js') }}" defer></script>
@endpush