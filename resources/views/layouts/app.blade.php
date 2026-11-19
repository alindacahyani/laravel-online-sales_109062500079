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
                    @if(auth()->user()->role === 'customer')
                        @if(Route::has('cart.index'))
                            <a href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif>Keranjang</a>
                        @endif
                        @if(Route::has('orders.index'))
                            <a href="{{ route('orders.index') }}" @if(request()->routeIs('orders.*')) aria-current="page" @endif>Pesanan</a>
                        @endif
                    @endif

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
        @if(session('success'))
            <div class="alert-success" style="background: #dcfce7; color: #166534; padding: 12px 16px; margin-bottom: 16px; border-radius: 8px; border: 1px solid #86efac;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error" style="background: #fee2e2; color: #991b1b; padding: 12px 16px; margin-bottom: 16px; border-radius: 8px; border: 1px solid #fca5a5;">
                {{ session('error') }}
            </div>
        @endif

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

    <script src="{{ asset('js/store.js') }}"></script>
</body>
</html>