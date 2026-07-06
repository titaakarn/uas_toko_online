@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
    <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
    Keranjang Belanja
</h2>

@if(empty($cart))
    <div style="text-align: center; padding: 5rem 2rem; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--shadow);">
        <span style="font-size: 4rem;">🛒</span>
        <h3 style="font-size: 1.3rem; margin-top: 1rem; font-weight: 700;">Keranjang belanja kosong</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem; margin-bottom: 2rem;">Anda belum menambahkan produk apapun ke dalam keranjang.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary" style="padding: 0.8rem 2rem;">Mulai Belanja</a>
    </div>
@else
    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <!-- Cart Items List -->
        <div style="flex: 2 1 600px;">
            <div class="table-responsive" style="margin-top: 0;">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th style="width: 150px;">Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 60px; height: 60px; border-radius: 8px; overflow: hidden; background-color: #252e42; border: 1px solid var(--border-color); flex-shrink: 0;">
                                            @if(!empty($item['image_url']))
                                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <img src="https://placehold.co/100x100?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('products.show', $item['slug']) }}" style="font-weight: 700; color: var(--text-color); display: block;">{{ $item['name'] }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.update', $id) }}" method="POST" style="display: flex; gap: 0.25rem;">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control" style="padding: 0.4rem; height: 34px; font-size: 0.85rem; text-align: center;">
                                        <button type="submit" class="btn btn-secondary btn-sm" style="height: 34px; padding: 0 0.5rem;" title="Perbarui"><span style="font-size: 1rem;">✓</span></button>
                                    </form>
                                </td>
                                <td style="font-weight: 700; color: var(--primary-color);">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.6rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cart Summary Card -->
        <div style="flex: 1 1 300px; max-width: 400px; height: fit-content; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2rem; box-shadow: var(--shadow);">
            <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Ringkasan Belanja</h3>
            
            <div style="display: flex; justify-content: space-between; font-size: 0.95rem; margin-bottom: 1rem; color: var(--text-muted);">
                <span>Total Barang:</span>
                <span style="color: var(--text-color); font-weight: 600;">
                    @php
                        $qtySum = 0;
                        foreach($cart as $item) $qtySum += $item['quantity'];
                        echo $qtySum;
                    @endphp
                </span>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 1.1rem; border-top: 1px dashed var(--border-color); padding-top: 1rem; margin-bottom: 2rem;">
                <span style="font-weight: 700;">Total Harga:</span>
                <span style="font-weight: 800; color: var(--primary-color);">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <a href="{{ route('cart.checkout') }}" class="btn btn-primary" style="width: 100%; padding: 0.8rem; justify-content: center;">
                Lanjut ke Checkout
            </a>
            
            <a href="{{ route('products.index') }}" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; padding: 0.8rem; justify-content: center; font-size: 0.85rem;">
                Kembali Belanja
            </a>
        </div>
    </div>
@endif
@endsection
