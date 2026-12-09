{{-- Halaman galat bersama. Fondasi tim. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Bake In</title>
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <style>
        .error-page { min-height: 100vh; display: grid; place-items: center; padding: var(--sp-6); background: var(--c-cream); text-align: center; }
        .error-code { font-family: var(--font-display); font-size: clamp(4rem, 14vw, 7rem); line-height: 1; color: var(--c-brand); }
        .error-page h1 { font-size: var(--fs-2xl); margin: var(--sp-3) 0 var(--sp-2); }
        .error-page p { color: var(--c-muted); max-width: 420px; margin: 0 auto var(--sp-6); }
        .error-actions { display: flex; gap: var(--sp-3); justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>
    <main class="error-page">
        <div>
            <div class="error-code">@yield('code')</div>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>
            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
                <a href="{{ url()->previous() }}" class="btn btn-outline">Kembali</a>
            </div>
        </div>
    </main>
</body>
</html>
