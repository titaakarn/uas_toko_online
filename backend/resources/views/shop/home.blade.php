@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(168, 85, 247, 0.15) 100%); border: 1px solid var(--border-color); border-radius: 20px; padding: 4rem 3rem; text-align: center; margin-bottom: 3rem; box-shadow: var(--shadow); position: relative; overflow: hidden;">
    <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: var(--primary-color); filter: blur(100px); opacity: 0.3;"></div>
    <div style="position: absolute; bottom: -50px; right: -50px; width: 150px; height: 150px; background: var(--secondary-color); filter: blur(100px); opacity: 0.3;"></div>
    
    <h1 style="font-size: 3rem; font-weight: 800; line-height: 1.2; margin-bottom: 1rem; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Premium Online Store</h1>
    <p style="font-size: 1.2rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">Temukan produk terbaik mulai dari gadget elektronik, pakaian keren, hingga kuliner lezat dengan harga spesial.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary" style="padding: 0.8rem 2rem; font-size: 1rem;">Mulai Belanja</a>
</div>

<!-- Categories Section -->
<div style="margin-bottom: 3.5rem;">
    <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
        <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
        Jelajahi Kategori
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="card" style="text-align: center; align-items: center; padding: 1.5rem; justify-content: center;">
                <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; border: 1px solid var(--border-color);">
                    <!-- Default simple icon represented as first letter of name -->
                    <span style="font-size: 1.8rem; font-weight: 800; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ substr($category->name, 0, 1) }}</span>
                </div>
                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.25rem;">{{ $category->name }}</h3>
                <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $category->products()->count() }} Produk</p>
            </a>
        @endforeach
    </div>
</div>

<!-- Featured Products Section -->
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.6rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">
            <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
            Produk Terbaru
        </h2>
        <a href="{{ route('products.index') }}" style="color: var(--primary-color); font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.25rem;">
            Lihat Semua &rarr;
        </a>
    </div>
    
    <div class="grid-4">
        @foreach($featuredProducts as $product)
            <div class="card">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div class="card-img-wrapper">
                        @if($product->image_path)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="card-img">
                        @else
                            <img src="https://placehold.co/400x300?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="card-img">
                        @endif
                    </div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.5px;">{{ $product->category->name }}</span>
                    <h3 class="card-title" style="margin-top: 0.25rem;">{{ $product->name }}</h3>
                    <p class="card-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="card-desc">{{ $product->description }}</p>
                </a>
                
                <div style="display: flex; gap: 0.5rem; margin-top: auto;">
                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-secondary btn-sm" style="flex: 1;">Detail</a>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">+ Keranjang</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
