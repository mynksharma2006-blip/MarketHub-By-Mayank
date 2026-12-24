@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="row g-5 align-items-start">
    <div class="col-lg-6">
        <div class="detail-image">
            @if($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<img src="{{ asset('images/products/'.($product->category->slug ?? 'home-living').'.svg') }}" alt="Illustration for {{ $product->name }}">@endif
        </div>
    </div>
    <div class="col-lg-6">
        <a class="small text-primary text-decoration-none" href="{{ route('home', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a>
        <h1 class="display-6 fw-bold mt-2">{{ $product->name }}</h1>
        <p class="text-muted">Sold by <strong>{{ $product->shop->name }}</strong></p>
        <div class="h3 text-primary fw-bold my-4">${{ number_format($product->price, 2) }}</div>
        <p class="text-secondary product-description">{{ $product->description }}</p>
        <p class="small {{ $product->stock ? 'text-success' : 'text-danger' }}">{{ $product->stock }} available</p>
        @if($product->stock)
            @auth
                @if(auth()->user()->role === 'customer')
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2 align-items-center mt-4">
                        @csrf<label class="visually-hidden" for="quantity">Quantity</label><input id="quantity" class="form-control quantity-input" type="number" name="quantity" min="1" max="{{ min(99, $product->stock) }}" value="1">
                        <button class="btn btn-primary btn-lg" type="submit">Add to cart</button>
                    </form>
                @else
                    <p class="text-muted">Sign in with a customer account to purchase this item.</p>
                @endif
            @else
                <a class="btn btn-primary btn-lg mt-3" href="{{ route('login') }}">Sign in to purchase</a>
            @endauth
        @else
            <button class="btn btn-secondary btn-lg" disabled>Currently unavailable</button>
        @endif
    </div>
</div>
@endsection
