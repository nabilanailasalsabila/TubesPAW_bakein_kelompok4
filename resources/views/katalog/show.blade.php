@extends('layouts.publik')

@section('title', $product->name)

@section('content')
    @php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp

    <section class="page">
        <div class="container">
            <a href="{{ route('katalog.index') }}" class="back-link">
                <x-icon name="arrow-left" class="icon-sm"/> Kembali ke katalog
            </a>

            <div class="detail">
                <div class="media">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                    @else
                        <x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>
                    @endif
                </div>

                <div class="stack" style="--gap: var(--sp-5)">
                    <div>
                        <span class="badge badge-amber">{{ $product->category->name }}</span>
                        <h1>{{ $product->name }}</h1>
                        <p class="price-big">
                            {{ $product->is_custom_design ? 'Mulai '.rupiah($sizes->min('price')) : rupiah($product->price) }}
                        </p>
                    </div>

                    <p class="muted">{{ $product->description }}</p>

                    @if ($product->is_custom_design)
                        <div class="card card-pad stack">
                            <div>
                                <p class="label">Pilihan rasa</p>
                                <div class="option-list mt-2">
                                    @foreach ($flavors as $flavor)
                                        <span class="option-pill">
                                            <span class="dot" style="background: {{ $flavor->color }}"></span>
                                            {{ $flavor->name }}
                                            @if ($flavor->extra_price)
                                                <span class="subtle">+{{ rupiah($flavor->extra_price) }}</span>
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <p class="label">Pilihan ukuran</p>
                                <div class="option-list mt-2">
                                    @foreach ($sizes as $size)
                                        <span class="option-pill">
                                            {{ $size->diameter_cm }} cm, {{ $size->portions }} porsi
                                            <strong>{{ rupiah($size->price) }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <a href="{{ safe_route('pesan.create', ['desain' => $product->slug]) }}"
                           class="btn btn-amber btn-lg btn-block">
                            Pesan desain ini <x-icon name="arrow-right"/>
                        </a>
                        <p class="help text-center">Pesanan dibuat minimal 2 hari sebelum jadwal ambil.</p>
                    @else
                        <div class="alert {{ $product->stock > 0 ? 'alert-success' : 'alert-warning' }}">
                            <x-icon name="{{ $product->stock > 0 ? 'check-circle' : 'info' }}"/>
                            <div>
                                {{ $product->stock > 0
                                    ? 'Tersedia '.$product->stock.' di outlet hari ini. Beli langsung di kasir Bake In.'
                                    : 'Stok sedang habis. Silakan cek kembali besok pagi.' }}
                            </div>
                        </div>

                        <a href="{{ safe_route('pesan.create') }}" class="btn btn-outline btn-block">
                            Ingin kue sesuai keinginan? Pesan custom cake
                        </a>
                    @endif
                </div>
            </div>

            @if ($related->isNotEmpty())
                <div class="section-head mt-8" style="margin-top: var(--sp-12)">
                    <h2 class="display" style="font-size: var(--fs-2xl)">Mungkin kamu juga suka</h2>
                </div>

                <div class="product-grid">
                    @foreach ($related as $item)
                        @include('katalog._card', ['product' => $item, 'startPrice' => $sizes->min('price')])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection