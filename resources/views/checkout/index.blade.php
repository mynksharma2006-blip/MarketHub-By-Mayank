@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<p class="eyebrow">ALMOST THERE</p><h1 class="h2 mb-4">Checkout</h1>
@if($cart->items->isEmpty())
    <div class="alert alert-info">Your cart is empty. <a href="{{ route('home') }}">Browse products</a>.</div>
@else
    <div class="row g-4"><div class="col-lg-7"><form method="POST" action="{{ route('checkout.store') }}" class="card border-0 shadow-sm"><div class="card-body p-4">@csrf
        <h2 class="h5 mb-3">Shipping address</h2><label class="form-label" for="shipping_address">Full delivery address</label><textarea class="form-control mb-3" id="shipping_address" name="shipping_address" rows="4" maxlength="2000" required>{{ old('shipping_address') }}</textarea>
        <p class="small text-muted">Payment on delivery is used for this starter project. Online payments can be integrated with a payment provider.</p><button class="btn btn-primary btn-lg" type="submit">Place order</button>
    </div></form></div><aside class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Your items</h2>
        @foreach($cart->items as $item)<div class="d-flex justify-content-between gap-3 py-2 border-bottom"><span>{{ $item->product->name }} <span class="text-muted">× {{ $item->quantity }}</span></span><strong>${{ number_format($item->product->price * $item->quantity, 2) }}</strong></div>@endforeach
        <div class="d-flex justify-content-between pt-3"><strong>Total</strong><strong>${{ number_format($cart->items->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</strong></div>
    </div></div></aside></div>
@endif
@endsection
