@extends('layouts.admin')

@section('title', 'Edit Produk - Admin Ruang Belanja')

@section('content')
    <h1 style="font-size: 26px; font-weight: bold; color: #111; margin-bottom: 25px; font-family: sans-serif;">Edit Produk</h1>

    <div style="background: #fcfcf8; border: 1px solid #e5e7eb; border-radius: 14px; padding: 40px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                <strong style="display: block; margin-bottom: 6px;">Periksa kembali isian form:</strong>
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Kategori -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">Kategori</label>
                <select name="category_id" style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- SKU -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">
            </div>

            <!-- Nama Produk -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">
            </div>

            <!-- Deskripsi -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">Deskripsi</label>
                <textarea name="description" rows="5" style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Harga -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">Harga</label>
                <input type="text" name="price" value="{{ old('price', $product->price) }}" style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">
            </div>

            <!-- Gambar -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #222;">Gambar</label>
                <input type="file" name="image" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff;">
            </div>

            <!-- Checkbox Aktif -->
            <div style="margin-bottom: 28px; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} id="is_active" style="width: 16px; height: 16px;">
                <label for="is_active" style="font-size: 14px; font-weight: 500; color: #222; cursor: pointer;">Aktif</label>
            </div>

            <!-- Tombol Simpan -->
            <div>
                <button type="submit" style="background: #0d382b; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer;">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection