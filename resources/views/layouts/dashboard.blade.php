<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Bake In Backoffice</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.styles')
    @stack('head')
</head>
<body>
@php
    $me = auth()->user();
    $menu = [
        ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'grid', 'label' => 'Ringkasan Penjualan', 'roles' => ['admin', 'kasir']],
        ['route' => 'kasir.index', 'match' => 'kasir.*', 'icon' => 'store', 'label' => 'Kasir POS', 'roles' => ['admin', 'kasir']],
        ['route' => 'admin.pesanan.index', 'match' => 'admin.pesanan.*', 'icon' => 'clipboard', 'label' => 'Pesanan & Approval', 'roles' => ['admin', 'kasir'], 'count' => $pendingCount ?? 0],
        ['route' => 'produksi.index', 'match' => 'produksi.*', 'icon' => 'box', 'label' => 'Produksi', 'roles' => ['admin', 'kasir']],
        ['route' => 'laporan.index', 'match' => 'laporan.*', 'icon' => 'chart', 'label' => 'Laporan & Ekspor', 'roles' => ['admin', 'kasir']],
    ];
    $kelola = [
        ['route' => 'produk.index', 'match' => 'produk.*', 'icon' => 'cake', 'label' => 'Produk & Stok', 'roles' => ['admin', 'kasir']],
        ['route' => 'kategori.index', 'match' => 'kategori.*', 'icon' => 'tag', 'label' => 'Kategori', 'roles' => ['admin', 'kasir']],
        ['route' => 'rasa.index', 'match' => 'rasa.*', 'icon' => 'palette', 'label' => 'Rasa Kue', 'roles' => ['admin', 'kasir']],
        ['route' => 'ukuran.index', 'match' => 'ukuran.*', 'icon' => 'ruler', 'label' => 'Ukuran Kue', 'roles' => ['admin', 'kasir']],
        ['route' => 'metode-bayar.index', 'match' => 'metode-bayar.*', 'icon' => 'wallet', 'label' => 'Metode Pembayaran', 'roles' => ['admin']],
        ['route' => 'pengguna.index', 'match' => 'pengguna.*', 'icon' => 'users', 'label' => 'Pengguna', 'roles' => ['admin']],
    ];
@endphp
<div class="dash" id="dash">
    <aside class="sidebar" aria-label="Navigasi dashboard">
        <a href="{{ safe_route('dashboard') }}" class="brand">
            <span class="brand-mark">B</span>
            <span>Bake<b>In</b><small>Backoffice</small></span>
        </a>

        <p class="side-label">Operasional</p>
        <nav class="side-nav">
            @foreach ($menu as $item)
                @continue(! in_array($me->role, $item['roles'], true) || ! \Illuminate\Support\Facades\Route::has($item['route']))
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                    <x-icon :name="$item['icon']"/> {{ $item['label'] }}
                    @if (! empty($item['count']))<span class="side-count">{{ $item['count'] }}</span>@endif
                </a>
            @endforeach
        </nav>

        <p class="side-label">Kelola data</p>
        <nav class="side-nav">
            @foreach ($kelola as $item)
                @continue(! in_array($me->role, $item['roles'], true) || ! \Illuminate\Support\Facades\Route::has($item['route']))
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                    <x-icon :name="$item['icon']"/> {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="side-foot mt-6">
            <strong>{{ $me->name }}</strong>
            {{ $me->roleLabel() }}, {{ $me->email }}
            <form method="POST" action="{{ safe_route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline w-full" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.2)"><x-icon name="logout" class="icon-sm"/> Keluar</button>
            </form>
        </div>
    </aside>
    <div class="dash-backdrop" data-sidebar-close></div>

    <div class="main">
        <header class="topbar">
            <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Buka menu"><x-icon name="menu"/></button>
            <div class="topbar-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
                <p>@yield('page_subtitle', 'Bake In Purwokerto')</p>
            </div>
            <div class="topbar-right">
                <span class="online-pill">Outlet buka</span>
                <a href="{{ safe_route('home') }}" class="btn btn-ghost btn-sm" title="Lihat web pengunjung"><x-icon name="home" class="icon-sm"/> <span class="hide-sm">Web toko</span></a>
                <div class="user-chip">
                    <span class="avatar">{{ $me->initials() }}</span>
                    <div><strong>{{ $me->name }}</strong><span>{{ $me->roleLabel() }}</span></div>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

@include('partials.feedback')
<script src="{{ asset('js/ui.js') }}" defer></script>
@stack('scripts')
</body>
</html>
