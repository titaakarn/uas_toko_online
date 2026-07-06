@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
    <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
    Daftar Pesanan Saya
</h2>

@if($orders->isEmpty())
    <div style="text-align: center; padding: 5rem 2rem; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--shadow);">
        <span style="font-size: 4rem;">📦</span>
        <h3 style="font-size: 1.3rem; margin-top: 1rem; font-weight: 700;">Belum ada pesanan</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem; margin-bottom: 2rem;">Anda belum melakukan transaksi pemesanan produk apapun.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary" style="padding: 0.8rem 2rem;">Mulai Belanja</a>
    </div>
@else
    <div class="table-responsive" style="margin-top: 0;">
        <table>
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Tanggal Transaksi</th>
                    <th>Metode Bayar</th>
                    <th>Total Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td style="font-weight: 700; color: var(--text-color);">#{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                        <td>{{ $order->payment_method }}</td>
                        <td style="font-weight: 700; color: var(--primary-color);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary btn-sm">Detail Pesanan</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
