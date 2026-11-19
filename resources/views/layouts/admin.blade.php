<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Ruang Belanja')</title>

    <!-- Memanggil CSS langsung dari folder public -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* Desain Sidebar Persis seperti Referensi Temanmu */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            background: #f8f9fa;
        }
        .admin-sidebar {
            width: 260px;
            background: #0d382b;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .admin-sidebar h3 {
            font-size: 15px;
            letter-spacing: 1px;
            margin-bottom: 35px;
            color: #ffffff;
            font-weight: bold;
        }
        .admin-sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .admin-sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 15px;
        }
        /* Efek kotak melengkung untuk menu yang aktif */
        .admin-sidebar a.active {
            background: #194a3b;
            font-weight: 500;
        }
        .admin-sidebar a:hover:not(.active) {
            background: rgba(255, 255, 255, 0.05);
        }
        .logout-btn {
            background: #f4f6f0;
            color: #111;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="admin-wrapper">
        <!-- SIDEBAR RUANG PENGELOLA -->
        <aside class="admin-sidebar">
            <div>
                <h3>RUANG PENGELOLA</h3>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ringkasan</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">Kategori</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">Produk</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.stock.index') }}" class="{{ request()->routeIs('admin.stock*') ? 'active' : '' }}">Stok & Barang Masuk</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.shipping.index') }}" class="{{ request()->routeIs('admin.shipping*') ? 'active' : '' }}">Ekspedisi</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">Transaksi</a>
                    </li>
                    <li style="margin-top: 15px;">
                        <a href="{{ url('/') }}" target="_blank">↗ Lihat Toko</a>
                    </li>
                </ul>
            </div>

            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA ADMIN -->
        <main style="flex: 1; padding: 40px; overflow-y: auto;">
            <div style="max-width: 1000px; margin: auto;">
                @if(session('success'))
                    <div style="background: #d4edda; color: #155724; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div style="background: #f8d7da; color: #842029; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>