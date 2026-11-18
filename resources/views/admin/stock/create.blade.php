@extends('layouts.admin')

@section('title', 'Barang Masuk')

@section('content')
<div class="card">
    <h2>Barang Masuk / Penyetokan</h2>

    <form method="POST" action="{{ route('admin.stock.store') }}">
        @csrf
        
        <label>Produk
            <select name="product_id" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->sku }} - {{ $product->name }} (stok {{ $product->stock }})
                    </option>
                @endforeach
            </select>
        </label>

        <label>Jumlah
            <input class="input" type="number" min="1" name="quantity" required placeholder="Masukkan jumlah stok masuk">
        </label>

        <label>Harga Beli per Unit
            <input class="input" type="number" min="0" step="any" name="unit_cost" placeholder="Opsional">
        </label>

        <label>Referensi / No. Faktur
            <input class="input" type="text" name="reference" required placeholder="Contoh: FAKTUR-001">
        </label>

        <label>Tanggal Masuk
            <input class="input" type="datetime-local" name="movement_at" value="{{ now()->format('Y-m-d\TH:i') }}">
        </label>

        <label>Catatan
            <textarea name="note" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
        </label>

        <button type="submit">Simpan Stok Masuk</button>
    </form>
</div>
@endsection