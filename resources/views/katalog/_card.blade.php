{{-- Kartu produk katalog. Pemilik: Galih Irgy Fachridza --}}
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp

<a href="{{ route('katalog.show', $product) }}" class="product-card">
    <div class="media">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>
        @endif

        <span class="badge stock-chip {{ $product->is_custom_design ? 'badge-amber' : ($product->stock > 0 ? 'badge-success' : 'badge-danger') }}">
            {{ $product->stockLabel() }}
        </span>
    </div>

    <div class="product-body">
        <span class="xsmall subtle">{{ $product->category->name ?? '' }}</span>
        <h3>{{ $product->name }}</h3>
        <p class="desc">{{ $product->description }}</p>
        <p class="price">
            {{ $product->is_custom_design ? 'Mulai '.rupiah($startPrice ?? $product->price) : rupiah($product->price) }}
        </p>
    </div>
</a>