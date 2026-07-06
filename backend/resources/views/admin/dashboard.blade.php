@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    
    <!-- Admin Sidebar Menu -->
    <div style="flex: 1 1 200px; max-width: 250px;">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 0.5rem;">
            🛡️ Admin Menu
        </h3>
        <div class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%; font-weight: 700; background-color: var(--surface-hover);">🏠 Dashboard</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📂 Kelola Kategori</a>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">🛍️ Kelola Produk</a>
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; width: 100%;">📦 Pesanan Masuk</a>
        </div>
    </div>

    <!-- Admin Main Workspace -->
    <div style="flex: 3 1 600px;">
        <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
            Dashboard Analitik
        </h2>

        <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
            <!-- Stat 1 -->
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.5rem; box-shadow: var(--shadow); position: relative;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Produk</span>
                <div style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-top: 0.5rem;">{{ $totalProducts }}</div>
                <div style="font-size: 0.8rem; color: var(--primary-color); margin-top: 0.25rem;">Barang terdaftar</div>
            </div>

            <!-- Stat 2 -->
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.5rem; box-shadow: var(--shadow); position: relative;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Kategori</span>
                <div style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-top: 0.5rem;">{{ $totalCategories }}</div>
                <div style="font-size: 0.8rem; color: var(--primary-color); margin-top: 0.25rem;">Kategori barang</div>
            </div>

            <!-- Stat 3 -->
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.5rem; box-shadow: var(--shadow); position: relative;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Pesanan</span>
                <div style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-top: 0.5rem;">{{ $totalOrders }}</div>
                <div style="font-size: 0.8rem; color: var(--warning-color); margin-top: 0.25rem;">Transaksi masuk</div>
            </div>

            <!-- Stat 4 -->
            <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 1.5rem; box-shadow: var(--shadow); position: relative;">
                <span style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Pendapatan</span>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--success-color); margin-top: 1rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div style="font-size: 0.8rem; color: var(--success-color); margin-top: 0.25rem;">Pesanan Berhasil (Completed)</div>
            </div>
        </div>

        <!-- Recent Orders table -->
        <div>
            <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                Recent Transaksi Masuk
            </h3>
            
            @if($recentOrders->isEmpty())
                <div style="background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 3rem; text-align: center;">
                    <p style="color: var(--text-muted);">Belum ada transaksi masuk.</p>
                </div>
            @else
                <div class="table-responsive" style="margin-top: 0;">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Pelanggan</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td style="font-weight: 700;">#{{ $order->id }}</td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $order->user->name }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $order->user->email }}</div>
                                    </td>
                                    <td>{{ $order->payment_method }}</td>
                                    <td style="font-weight: 700; color: var(--primary-color);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm" style="padding: 0.3rem 0.6rem;">Kelola</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
