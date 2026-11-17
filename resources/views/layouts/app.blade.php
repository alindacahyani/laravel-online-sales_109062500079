<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ruangbelanja')</title>
    
    <!-- Memanggil CSS langsung dari folder public -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="top-note">
        Pilihan sederhana. Belanja lebih nyaman.
    </div>

    <header class="site-header">
        <div class="container">
            <nav class="nav">
                <a href="/" class="brand">
                    <span class="brand-mark">🛒</span>
                    ruangbelanja
                </a>
                
                <a href="/" @if(request()->is('/')) aria-current="page" @endif>Jelajahi Produk</a>

                @auth
                    <span class="account">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-light">Keluar</button>
                    </form>
                @else
                    <div style="margin-left: auto; display: flex; gap: 10px;">
                        <a href="{{ route('login') }}" class="btn-light">Masuk</a>
                        <a href="{{ route('register') }}" class="btn">Daftar</a>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="container footer">
        <div>
            <strong>ruangbelanja.</strong> Proyek praktikum Laravel · Admin & Pelanggan Belanja dengan informasi yang jelas.
        </div>
        <div>
            &copy; {{ date('Y') }}
        </div>
    </footer>

</body>
</html>