@extends('layouts.admin')

@section('title', 'Produk - Admin Ruang Belanja')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="font-size: 26px; font-weight: bold; color: #111; margin: 0;">Produk</h1>
        <a href="{{ route('admin.products.create') }}" style="background: #0d382b; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">
            Tambah Produk
        </a>
    </div>

    <!-- Kotak Pencarian -->
    <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        <form action="{{ route('admin.products.index') }}" method="GET" style="display: flex; gap: 12px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berdasarkan SKU atau nama produk..." style="flex: 1; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
            <button type="submit" style="background: #0d382b; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer;">
                Cari
            </button>
        </form>
    </div>

    <!-- Tabel Produk -->
    <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 2px solid #f3f4f6; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                    <th style="padding: 12px 15px;">SKU</th>
                    <th style="padding: 12px 15px;">Produk</th>
                    <th style="padding: 12px 15px;">Kategori</th>
                    <th style="padding: 12px 15px;">Harga</th>
                    <th style="padding: 12px 15px;">Stok</th>
                    <th style="padding: 12px 15px;">Status</th>
                    <th style="padding: 12px 15px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="border-bottom: 1px solid #f3f4f6;">
                        <td style="padding: 16px 15px; color: #374151; font-weight: 500;">{{ $product->sku }}</td>
                        <td style="padding: 16px 15px; color: #111; font-weight: 600;">{{ $product->name }}</td>
                        <td style="padding: 16px 15px; color: #374151;">{{ $product->category->name ?? '-' }}</td>
                        <td style="padding: 16px 15px; color: #374151;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="padding: 16px 15px; color: #374151;">{{ $product->stock }}</td>
                        <td style="padding: 16px 15px;">
                            @if($product->is_active)
                                <span style="color: #0d382b; font-weight: 600;">Aktif</span>
                            @else
                                <span style="color: #dc2626; font-weight: 600;">Nonaktif</span>
                            @endif
                        </td>
                        <td style="padding: 16px 15px; display: flex; gap: 8px; align-items: center;">
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.products.edit', $product->id) }}" style="background: #0d382b; color: white; padding: 6px 14px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: 500;">
                                Edit
                            </a>

                            <!-- Tombol Hapus / Nonaktif -->
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #fee2e2; color: #991b1b; border: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                                    Hapus/Nonaktif
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 30px; text-align: center; color: #6b7280;">
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection