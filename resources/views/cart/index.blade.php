@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')

    <!-- Menampilkan Pesan Sukses / Flash Message -->
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #c3e6cb; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <h1 style="font-size: 26px; font-weight: bold; color: #111; margin-bottom: 25px;">Keranjang Belanja</h1>

    @if($items->isEmpty())
        <div class="card" style="padding: 30px; text-align: center; background: #fff; border-radius: 12px; border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; margin-bottom: 15px;">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('shop.index') }}" style="background: #0d382b; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500;">
                Belanja Sekarang
            </a>
        </div>
    @else
        <div class="table-scroll" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid #f3f4f6; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px 15px;">Produk</th>
                        <th style="padding: 12px 15px;">Harga</th>
                        <th style="padding: 12px 15px;">Jumlah</th>
                        <th style="padding: 12px 15px;">Subtotal</th>
                        <th style="padding: 12px 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 16px 15px; font-weight: 600; color: #111;">
                                {{ $item['product']->name }}
                            </td>
                            <td style="padding: 16px 15px; color: #374151;">
                                Rp{{ number_format($item['product']->price, 2, ',', '.') }}
                            </td>
                            <td style="padding: 16px 15px;">
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" style="display: flex; gap: 8px; align-items: center;">
                                    @csrf 
                                    @method('PATCH')
                                    <input type="number" name="quantity" min="1" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}" style="width: 70px; padding: 6px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                                    <button type="submit" style="background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; font-weight: 500;">
                                        Update
                                    </button>
                                </form>
                            </td>
                            <td style="padding: 16px 15px; font-weight: 600; color: #111;">
                                Rp{{ number_format($item['lineTotal'], 2, ',', '.') }}
                            </td>
                            <td style="padding: 16px 15px; text-align: center;">
                                <form method="POST" action="{{ route('cart.destroy', $item['product']) }}" style="margin: 0;">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #991b1b; border: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card" style="margin-top: 20px; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <h3 style="font-size: 18px; font-weight: bold; color: #111; margin: 0;">
                Subtotal: Rp{{ number_format($subtotal, 2, ',', '.') }}
            </h3>
            
            @if(Route::has('checkout.index'))
                <a class="btn" href="{{ route('checkout.index') }}" style="background: #0d382b; color: white; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">
                    Lanjut Checkout
                </a>
            @endif
        </div>
    @endif
@endsection