@extends('layouts.app')

@section('title', 'Detail Pesanan ' . ($order->invoice_number ?? '#' . $order->id))

@section('content')
<a href="{{ route('orders.index') }}" style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.25rem; margin-bottom: 1.5rem;">
    &larr; Kembali ke Daftar Pesanan
</a>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Order items column -->
    <div style="flex: 2 1 500px;">
        <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2rem; box-shadow: var(--shadow); mb-2;">
            <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Rincian Produk Pesanan</h3>
            
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($order->items as $item)
                    <div style="display: flex; align-items: center; gap: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.04); padding-bottom: 1rem;">
                        <div style="width: 70px; height: 70px; border-radius: 8px; overflow: hidden; background-color: #252e42; border: 1px solid var(--border-color); flex-shrink: 0;">
                            @if($item->product)
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <img src="https://placehold.co/100x100?text={{ urlencode($item->product ? $item->product->name : 'Product') }}" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                        <div style="flex-grow: 1;">
                            <span style="font-weight: 700; font-size: 1rem; color: var(--text-color); display: block;">{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</span>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Harga Satuan: Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <span style="display: block; font-size: 0.9rem; color: var(--text-muted);">Qty: {{ $item->quantity }}</span>
                            <span style="font-weight: 700; color: var(--primary-color); font-size: 1rem;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Order summary column -->
    <div style="flex: 1 1 300px; max-width: 400px; height: fit-content; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2rem; box-shadow: var(--shadow);">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Informasi Transaksi</h3>
        
        <div style="display: flex; flex-direction: column; gap: 1.2rem;">
            <div>
                <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">ID Pesanan</span>
                <span style="font-weight: 700; color: var(--text-color);">{{ $order->invoice_number ?? '#' . $order->id }}</span>
            </div>

            <div>
                <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">Status Pesanan</span>
                <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
            </div>

            <div>
                <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">Waktu Pemesanan</span>
                <span style="font-weight: 600; color: var(--text-color);">{{ $order->created_at->format('d F Y, H:i') }} WIB</span>
            </div>

            <div>
                <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">Metode Pembayaran</span>
                <span style="font-weight: 600; color: var(--text-color);">{{ $order->payment_method }}</span>
            </div>

            <div>
                <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">Alamat Pengiriman</span>
                <p style="font-size: 0.9rem; color: var(--text-color); white-space: pre-line;">{{ $order->shipping_address }}</p>
            </div>

            <div style="border-top: 1px dashed var(--border-color); padding-top: 1.2rem; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; font-size: 1.1rem;">Total Pembayaran:</span>
                <span style="font-weight: 800; color: var(--primary-color); font-size: 1.2rem;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
