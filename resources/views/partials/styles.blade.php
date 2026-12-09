<link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
<link rel="stylesheet" href="{{ asset('css/base.css') }}">
<link rel="stylesheet" href="{{ asset('css/components.css') }}">
@foreach (['layout-publik', 'layout-dashboard', 'auth', 'pengguna', 'katalog', 'pesanan', 'produksi', 'pembayaran', 'kasir', 'laporan'] as $css)
    @if (file_exists(public_path("css/{$css}.css")))
        <link rel="stylesheet" href="{{ asset("css/{$css}.css") }}">
    @endif
@endforeach
