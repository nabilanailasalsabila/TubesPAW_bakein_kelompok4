@extends('layouts.publik')

@section('title', 'Custom Cake Purwokerto')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">
                    <x-icon name="sparkle" class="icon-sm" style="display:inline;vertical-align:-3px"/>
                    Dibuat khusus untukmu
                </p>
                <h1>Rayakan momen dengan rasa.</h1>
                <p class="lead">
                    Custom cake yang dibuat artisan baker kami, persis seperti yang kamu bayangkan.
                    Pilih rasa, ukuran, dan ucapannya sendiri.
                </p>
                <div class="hero-actions">
                    <a href="{{ safe_route('pesan.create') }}" class="btn btn-amber btn-lg">
                        Pesan Custom Cake <x-icon name="arrow-right"/>
                    </a>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline btn-lg">Lihat katalog</a>
                </div>
            </div>

            <div class="hero-art">
                <div class="media"><x-cake-art color="#8fd3c8" top="#e8a0b4" :seed="0"/></div>
                <div class="rating-chip">
                    <strong>4.9</strong>
                    <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span><br>
                    <span class="muted">dari 1.200 pelanggan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Info toko --}}
    <div class="container info-strip">
        <div class="card">
            <div class="info-item">
                <span class="stat-icon"><x-icon name="clock"/></span>
                <div><span>Waktu pembuatan</span><strong>Minimal 2 hari</strong></div>
            </div>
            <div class="info-item">
                <span class="stat-icon"><x-icon name="bag"/></span>
                <div><span>Ambil di</span><strong>Bake In Purwokerto</strong></div>
            </div>
            <div class="info-item">
                <span class="stat-icon"><x-icon name="qr"/></span>
                <div><span>Pembayaran</span><strong>QRIS atau transfer bank</strong></div>
            </div>
        </div>
    </div>

    {{-- Desain favorit --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Bake In Signature</p>
                    <h2>Favorit pelanggan</h2>
                    <p>Inspirasi desain untuk hari spesialmu.</p>
                </div>
                <a href="{{ route('katalog.index', ['kategori' => 'custom-cake']) }}" class="btn btn-outline">
                    Semua desain <x-icon name="arrow-right" class="icon-sm"/>
                </a>
            </div>

            @if ($designs->isEmpty())
                <div class="card empty">
                    <h3>Desain belum tersedia</h3>
                    <p>Admin belum menambahkan desain custom cake.</p>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($designs as $product)
                        @include('katalog._card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Cara memesan --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Cara memesan</p>
                    <h2>Empat langkah mudah</h2>
                </div>
            </div>

            <div class="steps">
                <div class="card step">
                    <span class="num">1</span>
                    <h3>Pilih desain</h3>
                    <p>Lihat katalog dan pilih desain yang paling kamu suka.</p>
                </div>
                <div class="card step">
                    <span class="num">2</span>
                    <h3>Atur kuemu</h3>
                    <p>Tentukan rasa, ukuran, tulisan ucapan, dan jadwal ambil.</p>
                </div>
                <div class="card step">
                    <span class="num">3</span>
                    <h3>Bayar</h3>
                    <p>Scan QRIS atau transfer, lalu unggah bukti pembayaran.</p>
                </div>
                <div class="card step">
                    <span class="num">4</span>
                    <h3>Pantau dan ambil</h3>
                    <p>Ikuti status pembuatan kue sampai siap diambil.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk siap beli --}}
    @if ($readyProducts->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Siap di outlet</p>
                        <h2>Untuk dinikmati hari ini</h2>
                    </div>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline">
                        Lihat semua <x-icon name="arrow-right" class="icon-sm"/>
                    </a>
                </div>

                <div class="product-grid">
                    @foreach ($readyProducts as $product)
                        @include('katalog._card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Lacak pesanan --}}
    <section class="container">
        <div class="cta-band">
            <div>
                <h2>Sudah punya pesanan?</h2>
                <p>Masukkan kode pesanan dan nomor WhatsApp untuk melihat statusnya.</p>
            </div>
            <a href="{{ safe_route('lacak.index') }}" class="btn btn-amber btn-lg">
                <x-icon name="search"/> Lacak pesanan
            </a>
        </div>

        <div class="fresh-banner mt-6" style="margin-bottom: var(--sp-12)">
            <span class="stat-icon"><x-icon name="shield"/></span>
            <div>
                <strong>Dipanggang segar, dibuat dengan hati.</strong>
                <p class="small muted">Tanpa pengawet, dibuat sesuai jadwal ambil yang kamu pilih.</p>
            </div>
        </div>
    </section>
@endsection