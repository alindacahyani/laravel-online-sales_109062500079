@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="row" style="justify-content:space-between; margin-bottom: 20px;">
    <h1>Tambah Produk Baru</h1>
    <a class="btn-light btn" href="{{ route('admin.products.index') }}">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Kategori
            <select name="category_id" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>Nama Produk
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Tas Laptop">
        </label>

        <label>SKU
            <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="Contoh: PRD-001">
        </label>

        <label>Harga (Rp)
            <input type="number" name="price" value="{{ old('price') }}" min="0" step="any" required placeholder="0">
        </label>

        <label>Stok Awal
            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required placeholder="0">
        </label>

        <label>Deskripsi
            <textarea name="description" rows="4" placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
        </label>

        <label>Gambar Produk
            <input type="file" name="image" accept="image/*">
        </label>

        <label>
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Produk Aktif
        </label>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">Simpan Produk</button>
        </div>
    </form>
</div>
@endsection