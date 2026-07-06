@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')
<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    
    <!-- Admin Sidebar Menu -->
    <div style="flex: 1 1 200px; max-width: 250px;">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.2rem;">🛡️ Admin Menu</h3>
        <div class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🏠 Dashboard</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📂 Kelola Kategori</a>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%; font-weight: 700; background-color: var(--surface-hover);">🛍️ Kelola Produk</a>
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📦 Pesanan Masuk</a>
        </div>
    </div>

    <!-- Admin Main Workspace -->
    <div style="flex: 3 1 600px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.6rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
                Kelola Produk Toko
            </h2>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
        </div>

        @if($products->isEmpty())
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 4rem; text-align: center;">
                <p style="color: var(--text-muted); margin-bottom: 1rem;">Belum ada produk terdaftar.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">Tambah Produk Pertama</a>
            </div>
        @else
            <div class="table-responsive" style="margin-top: 0;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div style="width: 55px; height: 55px; border-radius: 6px; overflow: hidden; background-color: #252e42; border: 1px solid var(--border-color);">
                                        @if($product->image_path)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <img src="https://placehold.co/100x100?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: var(--text-color); display: block;">{{ $product->name }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);"><code>{{ $product->slug }}</code></span>
                                </td>
                                <td>
                                    <span class="badge badge-processing" style="background-color: rgba(99,102,241,0.15);">{{ $product->category->name }}</span>
                                </td>
                                <td style="font-weight: 700; color: var(--primary-color);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>
                                    @if($product->stock > 10)
                                        <span style="color: var(--success-color); font-weight: 600;">{{ $product->stock }} unit</span>
                                    @elseif($product->stock > 0)
                                        <span style="color: var(--warning-color); font-weight: 600;">Tinggal {{ $product->stock }}</span>
                                    @else
                                        <span style="color: var(--danger-color); font-weight: 700;">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.6rem;">Edit</a>
                                        <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.6rem;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
