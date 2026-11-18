@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="card">
    <!-- Menampilkan Pesan Error Validasi dari Controller -->
    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #f5c6cb; font-size: 14px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-layout">
        @if($product->image)
            <img class="thumb" style="height:340px" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
        @else
            <div class="thumb" style="height:340px"></div>
        @endif

        <div>
            <div class="muted">{{ $product->category->name }} | {{ $product->sku }}</div>
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->description }}</p>
            <p class="price">Rp{{ number_format($product->price, 2, ',', '.') }}</p>
            <p>Stok tersedia: {{ $product->stock }}</p>

            @auth 
                @if(auth()->user()->role === 'customer' && $product->stock > 0 && Route::has('cart.store'))
                    <form method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <label>Jumlah
                            <!-- Atribut max dihapus agar error kustom dari Controller bisa diuji -->
                            <input class="input" style="max-width:120px" type="number" name="quantity" min="1" value="1">
                        </label>
                        <button class="btn">Tambah ke Keranjang</button>
                    </form>
                @elseif($product->stock === 0)
                    <p class="badge cancelled">Stok habis. Cek kembali nanti.</p>
                @endif 
            @else
                <p><a href="{{ route('login') }}">Login</a> untuk berbelanja.</p>
            @endauth
        </div>
    </div>
</div>
@endsection