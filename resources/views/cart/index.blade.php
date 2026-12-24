@extends('layouts.app')
@section('title', 'Your cart')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4"><div><p class="eyebrow mb-1">YOUR BAG</p><h1 class="h2 mb-0">Shopping cart</h1></div><a href="{{ route('home') }}" class="btn btn-outline-primary">Continue shopping</a></div>
@if($cart->items->isEmpty())
    <div class="empty-state"><div class="display-6 mb-2">🛍</div><h2 class="h5">Your cart is waiting for something good</h2><a href="{{ route('home') }}" class="btn btn-primary mt-2">Browse products</a></div>
@else
    <div class="row g-4"><div class="col-lg-8">
        @foreach($cart->items as $item)
            <div class="cart-row card border-0 shadow-sm mb-3"><div class="card-body d-flex flex-wrap align-items-center gap-3">
                <div class="cart-thumb">@if($item->product->image_path)<img src="{{ asset('storage/'.$item->product->image_path) }}" alt="">@else<span>{{ mb_strtoupper(mb_substr($item->product->name, 0, 1)) }}</span>@endif</div>
                <div class="flex-grow-1"><a class="fw-semibold product-link" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a><div class="small text-muted">{{ $item->product->shop->name }}</div><div class="small">${{ number_format($item->product->price, 2) }} each</div></div>
                <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">@csrf @method('PATCH')<label class="visually-hidden" for="qty-{{ $item->id }}">Quantity</label><input class="form-control quantity-input" id="qty-{{ $item->id }}" type="number" name="quantity" min="1" max="{{ max(1, min(99, $item->product->stock)) }}" value="{{ $item->quantity }}"><button class="btn btn-outline-secondary" type="submit">Update</button></form>
                <strong>${{ number_format($item->product->price * $item->quantity, 2) }}</strong>
                <form method="POST" action="{{ route('cart.remove', $item) }}">@csrf @method('DELETE')<button class="btn btn-link text-danger p-1" type="submit" aria-label="Remove {{ $item->product->name }}">Remove</button></form>
            </div></div>
        @endforeach
    </div><aside class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Order summary</h2><div class="d-flex justify-content-between py-3"><span>Subtotal</span><strong>${{ number_format($cart->items->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</strong></div><p class="small text-muted">Shipping and taxes are not included in this demo.</p><a class="btn btn-primary w-100" href="{{ route('checkout.index') }}">Continue to checkout</a></div></div></aside></div>
@endif
@endsection
