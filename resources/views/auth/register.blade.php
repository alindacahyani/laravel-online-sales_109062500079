@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="card auth-card">
    <span class="eyebrow">MULAI DARI SINI</span>
    <h1>Buat akun belanja</h1>
    
    <!-- Kotak pesan error merah jika validasi gagal -->
    @if ($errors->any())
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <strong>Periksa kembali isian Anda</strong>
            <ul style="margin: 8px 0 0 20px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tambahkan novalidate agar validasi HTML5 browser tidak memblokir -->
    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf
        
        <label>
            Nama lengkap
            <input name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required>
        </label>
        
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        </label>
        
        <label>
            Password
            <input type="password" name="password" minlength="8" autocomplete="new-password" required>
            <span class="muted">Minimal 8 karakter.</span>
        </label>
        
        <label>
            Ulangi password
            <input type="password" name="password_confirmation" autocomplete="new-password" required>
        </label>
        
        <button class="btn">Buat Akun</button>
    </form>
    
    <p class="muted" style="margin-top: 20px;">
        Sudah punya akun? <a href="{{ route('login') }}"><strong>Masuk</strong></a>
    </p>
</div>
@endsection