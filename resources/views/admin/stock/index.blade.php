@extends('layouts.admin')

@section('title', 'Histori Stok')

@section('content')
<div class="row" style="justify-content:space-between; margin-bottom: 20px;">
    <h1>Histori Stok</h1>
    <a class="btn" href="{{ route('admin.stock.create') }}">Barang Masuk</a>
</div>

<div class="card" style="margin-bottom: 20px;">
    <form class="row" method="GET" action="{{ route('admin.stock.index') }}">
        <label>Produk
            <select name="product_id">
                <option value="">Semua</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </label>
        
        <label>Tipe
            <select name="type">
                <option value="">Semua</option>
                <option value="IN" @selected(request('type') == 'IN')>IN</option>
                <option value="OUT" @selected(request('type') == 'OUT')>OUT</option>
            </select>
        </label>
        
        <button class="btn" type="submit">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th>Qty</th>
                    <th>Referensi</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ is_string($movement->movement_at) ? \Carbon\Carbon::parse($movement->movement_at)->format('d-m-Y H:i') : $movement->movement_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $movement->product?->name ?? '-' }}</td>
                        <td>{{ $movement->type }}</td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->reference }}</td>
                        <td>{{ $movement->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Belum ada data histori stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px;" class="pagination-container">
        {{ $movements->links() }}
    </div>
</div>

<style>
    .pagination-container svg {
        width: 20px !important;
        height: 20px !important;
    }
</style>
@endsection