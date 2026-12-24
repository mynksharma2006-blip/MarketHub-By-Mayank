@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('content')
<a href="{{ route('dashboard') }}" class="small text-decoration-none">← Back to dashboard</a>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end my-3"><div><p class="eyebrow mb-1">ORDER TRACKING</p><h1 class="h2 mb-1">{{ $order->order_number }}</h1><p class="text-muted mb-0">Placed {{ $order->created_at->format('F j, Y') }}</p></div><span class="badge text-bg-primary fs-6 mt-3 mt-md-0">{{ ucfirst($order->status) }}</span></div>
<div class="row g-4"><div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5 mb-3">Items in this order</h2>
    @foreach($order->items as $item)
        <div class="d-flex justify-content-between gap-3 py-3 border-top"><div><strong>{{ $item->product_name }}</strong><div class="small text-muted">{{ $item->shop->name }} · Qty {{ $item->quantity }}</div><span class="badge text-bg-light mt-1">{{ ucfirst($item->status) }}</span></div><strong>${{ number_format($item->line_total, 2) }}</strong></div>
    @endforeach
</div></div></div><aside class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Delivery & total</h2><p class="text-muted">{{ $order->shipping_address }}</p><div class="d-flex justify-content-between border-top pt-3"><strong>Total</strong><strong>${{ number_format($order->total, 2) }}</strong></div></div></div></aside></div>
@endsection
