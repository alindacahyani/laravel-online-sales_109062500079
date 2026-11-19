@extends('layouts.app')
@section('title','Checkout')
@section('content')
<h1>Checkout</h1>

@if($errors->any())
<div class="validation-error" style="background: #fee2e2; color: #991b1b; padding: 12px 16px; margin-bottom: 16px; border-radius: 8px; border: 1px solid #fca5a5;">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="checkout-layout">
<div class="card">
<form method="POST" action="{{ route('checkout.store') }}">
@csrf
<label>Nama Penerima
<input class="input" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}">
</label>
<label>No. Telepon
<input class="input" name="phone" value="{{ old('phone') }}">
</label>
<label>Alamat
<textarea class="input" rows="4" name="address">{{ old('address') }}</textarea>
</label>
<label>Ekspedisi
<select name="shipping_service_id">
<option value="">Pilih ekspedisi</option>
@foreach($shippingServices as $service)
<option value="{{ $service->id }}" data-cost="{{ $service->cost }}" @selected(old('shipping_service_id') == $service->id)>
{{ $service->courier }} - {{ $service->service }} ({{ $service->eta }}) - Rp{{ number_format($service->cost, 2, ',', '.') }}
</option>
@endforeach
</select>
</label>
<button class="btn" @disabled($shippingServices->isEmpty())>Buat Pesanan</button>
@if($shippingServices->isEmpty())
<p class="validation-error">Belum ada layanan pengiriman aktif. Hubungi admin sebelum checkout.</p>
@endif
</form>
</div>

<div class="card">
<h3>Ringkasan</h3>
@foreach($items as $item)
<p>{{ $item['product']->name }} x {{ $item['quantity'] }} = Rp{{ number_format($item['lineTotal'], 2, ',', '.') }}</p>
@endforeach
<hr>
<div data-subtotal="{{ $subtotal }}"><strong>Subtotal Rp{{ number_format($subtotal, 2, ',', '.') }}</strong></div>
<div class="summary-line"><span>Ongkos kirim</span><strong data-shipping-total>Pilih ekspedisi</strong></div>
<div class="summary-total" data-order-total></div>
<p class="muted">Ongkir ditambahkan sesuai ekspedisi yang dipilih.</p>
</div>
</div>
@endsection