@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    
    <!-- Admin Sidebar Menu -->
    <div style="flex: 1 1 200px; max-width: 250px;">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.2rem;">🛡️ Admin Menu</h3>
        <div class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🏠 Dashboard</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📂 Kelola Kategori</a>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🛍️ Kelola Produk</a>
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%; font-weight: 700; background-color: var(--surface-hover);">📦 Pesanan Masuk</a>
        </div>
    </div>

    <!-- Admin Main Workspace -->
    <div style="flex: 3 1 600px;">
        <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
            Kelola Pesanan Masuk
        </h2>

        @if($orders->isEmpty())
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 4rem; text-align: center;">
                <p style="color: var(--text-muted);">Belum ada pesanan masuk.</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($orders as $order)
                    <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.8rem; box-shadow: var(--shadow);">
                        
                        <!-- Order Header info -->
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.2rem;">
                            <div>
                                <span style="font-weight: 800; font-size: 1.1rem; color: var(--text-color);">{{ $order->invoice_number ?? 'Order #' . $order->id }}</span>
                                <span style="color: var(--text-muted); font-size: 0.85rem; margin-left: 1rem;">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                                <span style="font-weight: 700; color: var(--primary-color); font-size: 1.1rem;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                            </div>
                        </div>

                        <!-- User & Address Details -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
                            <div>
                                <span style="font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 0.25rem;">Pemesan</span>
                                <span style="font-weight: 600; color: var(--text-color); display: block;">{{ $order->user->name }}</span>
                                <span style="color: var(--text-muted);">{{ $order->user->email }}</span>
                            </div>
                            <div>
                                <span style="font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 0.25rem;">Alamat Pengiriman</span>
                                <span style="color: var(--text-color);">{{ $order->shipping_address }}</span>
                            </div>
                            <div>
                                <span style="font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 0.25rem;">Pembayaran</span>
                                <span style="color: var(--text-color); font-weight: 600;">{{ $order->payment_method }}</span>
                            </div>
                        </div>

                        <!-- Order items breakdown -->
                        <div style="background-color: rgba(0,0,0,0.15); border-radius: 8px; border: 1px solid rgba(255,255,255,0.03); padding: 1rem; margin-bottom: 1.5rem;">
                            <span style="font-weight: 700; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.5rem;">Barang yang Dipesan</span>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                @foreach($order->items as $item)
                                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                                        <span>{{ $item->product ? $item->product->name : 'Produk Dihapus' }} ({{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }})</span>
                                        <span style="font-weight: 600;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Update Status Form -->
                        <div style="display: flex; justify-content: flex-end; align-items: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                @csrf
                                <label for="status-{{ $order->id }}" style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Ubah Status:</label>
                                <select name="status" id="status-{{ $order->id }}" class="form-control" style="width: 150px; padding: 0.35rem 0.5rem; font-size: 0.85rem; height: auto;">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm" style="padding: 0.35rem 0.8rem;">Update</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
