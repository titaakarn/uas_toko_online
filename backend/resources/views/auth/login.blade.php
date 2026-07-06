@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div style="max-width: 450px; margin: 4rem auto; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2.5rem; box-shadow: var(--shadow);">
    <h2 style="margin-bottom: 0.5rem; font-weight: 800; font-size: 1.8rem; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Masuk Akun</h2>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Silakan masuk menggunakan email dan password Anda.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            @error('email')
                <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
            @error('password')
                <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
            <input type="checkbox" name="remember" id="remember" style="cursor: pointer; width: 16px; height: 16px;">
            <label for="remember" style="font-size: 0.85rem; color: var(--text-muted); cursor: pointer; user-select: none;">Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-bottom: 1.5rem;">Masuk</button>
    </form>

    <p style="text-align: center; font-size: 0.9rem; color: var(--text-muted);">
        Belum punya akun? <a href="{{ route('register') }}" style="color: var(--primary-color); font-weight: 600;">Daftar Sekarang</a>
    </p>
</div>
@endsection
