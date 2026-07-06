@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div style="max-width: 450px; margin: 4rem auto; background-color: var(--surface-color); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 2.5rem; box-shadow: var(--shadow);">
    <h2 style="margin-bottom: 0.5rem; font-weight: 800; font-size: 1.8rem; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Daftar Akun</h2>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Lengkapi data diri Anda untuk mulai berbelanja.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus>
            @error('name')
                <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')
                <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="Minimal 6 karakter">
            @error('password')
                <span style="color: var(--danger-color); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-bottom: 1.5rem;">Daftar</button>
    </form>

    <p style="text-align: center; font-size: 0.9rem; color: var(--text-muted);">
        Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600;">Masuk disini</a>
    </p>
</div>
@endsection
