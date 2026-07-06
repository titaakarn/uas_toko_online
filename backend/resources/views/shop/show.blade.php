@extends('layouts.app')

@section('title', $product->name)

@section('content')
<!-- Back to catalogue button -->
<a href="{{ route('products.index') }}" style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.25rem; margin-bottom: 1.5rem;">
    &larr; Kembali ke Katalog
</a>

<div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2.5rem; display: flex; gap: 3rem; flex-wrap: wrap; box-shadow: var(--shadow); margin-bottom: 4rem;">
    
    <!-- Left Column: Image -->
    <div style="flex: 1 1 400px; max-width: 500px;">
        <div style="background-color: #252e42; border-radius: var(--border-radius); overflow: hidden; border: 1px solid var(--border-color); aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
            @if($product->image_path)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <img src="https://placehold.co/600x450?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            @endif
        </div>
    </div>

    <!-- Right Column: Details -->
    <div style="flex: 1 2 400px; display: flex; flex-direction: column; justify-content: center;">
        <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">
            {{ $product->category->name }}
        </span>
        
        <h1 style="font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.8rem;">
            {{ $product->name }}
        </h1>
        
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--primary-color); margin-bottom: 1.5rem;">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>
        
        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            @if($product->stock > 0)
                <span class="badge badge-completed">Stok Tersedia</span>
                <span style="font-size: 0.9rem; color: var(--text-muted);">Sisa {{ $product->stock }} unit</span>
            @else
                <span class="badge badge-cancelled">Stok Habis</span>
            @endif
        </div>

        <div style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); padding: 1.5rem 0; margin-bottom: 2rem;">
            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text-muted);">Deskripsi Produk</h3>
            <p style="color: var(--text-color); font-size: 0.95rem; white-space: pre-line;">{{ $product->description }}</p>
        </div>

        @if($product->stock > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                    <div class="form-group" style="margin-bottom: 0; width: 100px;">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="flex: 1; padding: 0.8rem; height: 46px;">
                        Tambah ke Keranjang Belanja
                    </button>
                </div>
            </form>
        @else
            <button class="btn btn-secondary" style="width: 100%; cursor: not-allowed; padding: 0.8rem;" disabled>
                Stok Habis
            </button>
        @endif
    </div>
</div>

<!-- Related Products -->
@if(!$relatedProducts->isEmpty())
    <div>
        <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
            Produk Terkait
        </h2>
        
        <div class="grid-4">
            @foreach($relatedProducts as $related)
                <div class="card">
                    <a href="{{ route('products.show', $related->slug) }}">
                        <div class="card-img-wrapper">
                            @if($related->image_path)
                                <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="card-img">
                            @else
                                <img src="https://placehold.co/400x300?text={{ urlencode($related->name) }}" alt="{{ $related->name }}" class="card-img">
                            @endif
                        </div>
                        <span style="font-size: 0.75rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.5px;">{{ $related->category->name }}</span>
                        <h3 class="card-title" style="margin-top: 0.25rem;">{{ $related->name }}</h3>
                        <p class="card-price">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                    </a>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: auto;">
                        <a href="{{ route('products.show', $related->slug) }}" class="btn btn-secondary btn-sm" style="flex: 1;">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
