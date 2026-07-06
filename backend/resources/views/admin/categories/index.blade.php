@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    
    <!-- Admin Sidebar Menu -->
    <div style="flex: 1 1 200px; max-width: 250px;">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.2rem;">🛡️ Admin Menu</h3>
        <div class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🏠 Dashboard</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%; font-weight: 700; background-color: var(--surface-hover);">📂 Kelola Kategori</a>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🛍️ Kelola Produk</a>
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📦 Pesanan Masuk</a>
        </div>
    </div>

    <!-- Admin Main Workspace -->
    <div style="flex: 3 1 600px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.6rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
                Kelola Kategori Produk
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
        </div>

        @if($categories->isEmpty())
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 4rem; text-align: center;">
                <p style="color: var(--text-muted); margin-bottom: 1rem;">Belum ada kategori terdaftar.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">Tambah Kategori Pertama</a>
            </div>
        @else
            <div class="table-responsive" style="margin-top: 0;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">Gambar</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th>Total Produk</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <div style="width: 50px; height: 50px; border-radius: 6px; overflow: hidden; background-color: #252e42; border: 1px solid var(--border-color);">
                                        @if($category->image_path)
                                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--text-muted);">
                                                {{ substr($category->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td style="font-weight: 700; color: var(--text-color);">{{ $category->name }}</td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td style="color: var(--text-muted); font-size: 0.85rem; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $category->description ?? '-' }}
                                </td>
                                <td style="font-weight: 600;">{{ $category->products()->count() }} item</td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.6rem;">Edit</a>
                                        <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua produk dalam kategori ini juga akan terhapus!');">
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
