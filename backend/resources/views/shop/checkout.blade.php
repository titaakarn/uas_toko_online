@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
    <span style="width: 4px; height: 24px; background: var(--primary-gradient); display: inline-block; border-radius: 2px;"></span>
    Checkout Pesanan
</h2>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Checkout Form Column -->
    <div style="flex: 2 1 500px; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2.5rem; box-shadow: var(--shadow);">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Informasi Pengiriman & Pembayaran</h3>
        
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="shipping_address" class="form-label">Alamat Lengkap Pengiriman</label>
                <textarea name="shipping_address" id="shipping_address" rows="4" class="form-control" placeholder="Nama Jalan, Blok, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos" required>{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="payment_method" class="form-label">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="COD" {{ old('payment_method') === 'COD' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                    <option value="Transfer Bank" {{ old('payment_method') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank Manual</option>
                    <option value="E-Wallet" {{ old('payment_method') === 'E-Wallet' ? 'selected' : '' }}>E-Wallet (Gopay/OVO/Dana)</option>
                </select>
                @error('payment_method')
                    <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <a href="{{ route('cart.index') }}" style="color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">&larr; Kembali ke Keranjang</a>
                <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">Buat Pesanan Sekarang</button>
            </div>
        </form>
    </div>

    <!-- Order Summary Column -->
    <div style="flex: 1 1 300px; max-width: 400px; height: fit-content; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2rem; box-shadow: var(--shadow);">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Ringkasan Pesanan</h3>
        
        <div style="max-height: 250px; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem; padding-right: 0.5rem;">
            @foreach($cart as $item)
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; font-size: 0.9rem;">
                    <div style="flex-grow: 1;">
                        <span style="font-weight: 700; color: var(--text-color); display: block;">{{ $item['name'] }}</span>
                        <span style="color: var(--text-muted); font-size: 0.8rem;">Qty: {{ $item['quantity'] }} &times; Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                    </div>
                    <span style="font-weight: 600; color: var(--text-color); flex-shrink: 0;">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div style="display: flex; justify-content: space-between; font-size: 1.1rem; border-top: 1px dashed var(--border-color); padding-top: 1rem; margin-bottom: 1rem;">
            <span style="font-weight: 700;">Total Belanja:</span>
            <span style="font-weight: 800; color: var(--primary-color);">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        
        <p style="font-size: 0.75rem; color: var(--text-muted); text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            Dengan mengonfirmasi pesanan, Anda setuju untuk melakukan transaksi pembelian sesuai dengan metode pembayaran yang dipilih.
        </p>
    </div>
</div>
@endsection
