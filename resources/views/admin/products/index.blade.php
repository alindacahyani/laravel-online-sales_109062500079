@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
<div class="row" style="justify-content:space-between; margin-bottom: 20px;">
    <h1>Daftar Produk</h1>
    <!-- Tombol tambah produk jika ada -->
</div>

<div class="card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>SKU</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sku ?? '-' }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <!-- Tombol Hapus / Nonaktif -->
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: #dc3545; color: white; padding: 5px 10px; font-size: 12px;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px;" class="pagination-container">
        {{ $products->links() }}
    </div>
</div>

<style>
    /* Memperbaiki ukuran ikon panah pagination agar tidak raksasa */
    .pagination-container svg {
        width: 20px !important;
        height: 20px !important;
    }
</style>
@endsection