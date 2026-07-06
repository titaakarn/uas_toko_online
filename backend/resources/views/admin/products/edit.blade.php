@extends('layouts.app')

@section('title', 'Edit Produk')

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
    <div style="flex: 3 1 600px; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2.5rem; box-shadow: var(--shadow);">
        <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">
            Edit Produk: {{ $product->name }}
        </h2>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1 1 250px;">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="flex: 1 1 250px;">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1 1 250px;">
                    <label for="price" class="form-label">Harga Produk (Rupiah)</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', (int)$product->price) }}" required min="0">
                    @error('price')
                        <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="flex: 1 1 250px;">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required min="0">
                    @error('stock')
                        <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Deskripsi Lengkap Produk</label>
                <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="image" class="form-label">Gambar Produk (Opsional)</label>
                
                @if($product->image_path)
                    <div style="width: 100px; height: 75px; border-radius: 8px; overflow: hidden; margin-bottom: 0.8rem; border: 1px solid var(--border-color);">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endif
                
                <input type="file" name="image" id="image" class="form-control" style="padding: 0.5rem;">
                <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.25rem;">Format: JPG, JPEG, PNG. Max: 2MB. Biarkan kosong jika tidak ingin mengubah gambar.</span>
                @error('image')
                    <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.7rem 2rem;">Perbarui Produk</button>
                <a href="{{ route('admin.products') }}" class="btn btn-secondary" style="padding: 0.7rem 2rem;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
