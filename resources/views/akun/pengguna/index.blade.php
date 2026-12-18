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