@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    
    <!-- Sidebar Filters -->
    <div style="flex: 1 1 250px; max-width: 300px; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.5rem; height: fit-content; box-shadow: var(--shadow);">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Filter Produk</h3>
        
        <!-- Search Form -->
        <form action="{{ route('products.index') }}" method="GET">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            
            <div class="form-group">
                <label for="search" class="form-label">Cari Produk</label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Ketik kata kunci...">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </div>
            </div>
        </form>

        <!-- Categories List -->
        <div style="margin-top: 2rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Kategori</h4>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ route('products.index', ['search' => request('search')]) }}" 
                   style="font-size: 0.95rem; padding: 0.5rem; border-radius: 6px; display: block; {{ !request('category') ? 'background-color: var(--primary-color); color: white; font-weight: 600;' : 'color: var(--text-muted);' }}">
                   Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug, 'search' => request('search')]) }}" 
                       style="font-size: 0.95rem; padding: 0.5rem; border-radius: 6px; display: block; {{ request('category') === $cat->slug ? 'background-color: var(--primary-color); color: white; font-weight: 600;' : 'color: var(--text-muted);' }}">
                       {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        @if(request('category') || request('search'))
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm" style="width: 100%; margin-top: 2rem; justify-content: center;">
                Reset Filter
            </a>
        @endif
    </div>

    <!-- Product Grid Area -->
    <div style="flex: 3 1 600px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.6rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
                Katalog Belanja
            </h2>
            <span style="font-size: 0.9rem; color: var(--text-muted);">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</span>
        </div>

        @if($products->isEmpty())
            <div style="text-align: center; padding: 5rem 2rem; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <span style="font-size: 3rem;">🔍</span>
                <h3 style="font-size: 1.3rem; margin-top: 1rem; font-weight: 700;">Produk tidak ditemukan</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Cobalah mengganti kata kunci pencarian atau memilih kategori lain.</p>
            </div>
        @else
            <div class="grid-3" style="margin-top: 0;">
                @foreach($products as $product)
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

            <!-- Custom Pagination Links -->
            <div style="margin-top: 2.5rem; display: flex; justify-content: center; gap: 0.5rem;">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
