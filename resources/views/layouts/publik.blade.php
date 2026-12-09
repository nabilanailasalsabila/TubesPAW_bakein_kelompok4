<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Custom Cake Purwokerto') | Bake In</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.styles')
    @stack('head')
</head>
<body class="publik">
    <header class="nav" id="nav">
        <div class="container nav-inner">
            <a href="{{ safe_route('home') }}" class="brand" aria-label="Beranda Bake In">
                <span class="brand-mark">B</span>
                <span>Bake<b>In</b></span>
            </a>
            <nav class="nav-links" aria-label="Menu utama">
                <a href="{{ safe_route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ safe_route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'is-active' : '' }}">Katalog</a>
                <a href="{{ safe_route('pesan.create') }}" class="{{ request()->routeIs('pesan.*') ? 'is-active' : '' }}">Pesan Custom Cake</a>
                <a href="{{ safe_route('lacak.index') }}" class="{{ request()->routeIs('lacak.*') ? 'is-active' : '' }}">Lacak Pesanan</a>
                @auth
                    @if (auth()->user()->role === 'pelanggan')
                        <a href="{{ safe_route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'is-active' : '' }}">Pesanan Saya</a>
                    @endif
                @endauth
            </nav>
            <div class="nav-right">
                <span class="nav-status">Buka 08.00 sampai 22.00</span>
                @auth
                    <details class="nav-user">
                        <summary>
                            <span class="avatar">{{ auth()->user()->initials() }}</span>
                            <span class="small">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                        </summary>
                        <div class="dropdown">
                            @if (auth()->user()->isInternal())
                                <a href="{{ safe_route('dashboard') }}"><x-icon name="grid"/> Dashboard</a>
                            @else
                                <a href="{{ safe_route('pesanan.index') }}"><x-icon name="clipboard"/> Pesanan Saya</a>
                                <a href="{{ safe_route('profil.edit') }}"><x-icon name="user"/> Profil Saya</a>
                            @endif
                            <form method="POST" action="{{ safe_route('logout') }}">
                                @csrf
                                <button type="submit"><x-icon name="logout"/> Keluar</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ safe_route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ safe_route('register') }}" class="btn btn-amber btn-sm">Daftar</a>
                @endauth
                <button class="nav-toggle" type="button" data-nav-toggle aria-label="Buka menu"><x-icon name="menu" class="icon-lg"/></button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="stack" style="--gap: 10px">
                    <a href="{{ safe_route('home') }}" class="brand" style="color:#fff"><span class="brand-mark">B</span><span>Bake<b>In</b></span></a>
                    <p>Dessert dan custom cake buatan baker kami di Purwokerto. Pesan dari rumah, ambil di toko sesuai jadwal.</p>
                </div>
                <div>
                    <h4>Jelajahi</h4>
                    <ul>
                        <li><a href="{{ safe_route('katalog.index') }}">Katalog kue</a></li>
                        <li><a href="{{ safe_route('pesan.create') }}">Pesan custom cake</a></li>
                        <li><a href="{{ safe_route('lacak.index') }}">Lacak pesanan</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Kunjungi kami</h4>
                    <ul>
                        <li>Jl. Overste Isdiman No. 12, Purwokerto</li>
                        <li>Setiap hari, 08.00 sampai 22.00 WIB</li>
                        <li>WhatsApp 0812 2600 1122</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} Bake In Purwokerto</span>
                <span>Tugas Besar Pengembangan Aplikasi Web, Kelompok 4</span>
            </div>
        </div>
    </footer>

    @include('partials.feedback')
    <script src="{{ asset('js/ui.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
