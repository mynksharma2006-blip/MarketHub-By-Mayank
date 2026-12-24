@extends('layouts.app')
@section('title', ucfirst($role).' dashboard')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><p class="eyebrow mb-1">{{ strtoupper($role) }} WORKSPACE</p><h1 class="h2 mb-0">Welcome, {{ auth()->user()->name }}</h1></div>
    @if($role === 'seller')
        <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('seller.shop.edit') }}">Shop profile</a><a class="btn btn-primary" href="{{ route('seller.products.create') }}">Add product</a></div>
    @elseif($role === 'admin')
        <a class="btn btn-primary" href="{{ route('admin.users') }}">Manage marketplace</a>
    @else
        <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('profile.edit') }}">Edit profile</a><a class="btn btn-primary" href="{{ route('home') }}">Continue shopping</a></div>
    @endif
</div>
@if($role === 'admin')
    <div class="row g-3 mb-4">
        @foreach([['Users', $data['users'], 'Registered accounts'], ['Sellers', $data['sellers'], 'Seller accounts'], ['Products', $data['products'], 'Marketplace listings'], ['Orders', $data['orders'], 'All-time orders'], ['Sales', '$'.number_format($data['sales'], 2), 'Non-cancelled order totals']] as [$label, $value, $hint])
            <div class="col-6 col-xl"><div class="stat-card"><span class="stat-label">{{ $label }}</span><div class="stat-value">{{ $value }}</div><span class="small text-muted">{{ $hint }}</span></div></div>
        @endforeach
    </div>
    <div class="d-flex gap-2 flex-wrap mb-4"><a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">Sellers & customers</a><a class="btn btn-outline-secondary" href="{{ route('admin.products') }}">Products</a><a class="btn btn-outline-secondary" href="{{ route('admin.orders') }}">Orders</a></div>
    <section class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5 mb-3">Recent orders</h2>@include('partials.order-table', ['orders' => $data['recentOrders']])</div></section>
@elseif($role === 'seller')
    <div class="alert alert-light border mb-4"><strong>{{ $data['shop']?->name ?? 'Your shop' }}</strong><span class="text-muted"> · Manage your listings and fulfill customer orders.</span></div>
    <div class="row g-3 mb-4">
        @foreach([['Products', $data['products']], ['Units in stock', $data['stock']], ['Orders', $data['orders']], ['Sales revenue', '$'.number_format($data['sales'], 2)]] as [$label, $value])
            <div class="col-6 col-lg-3"><div class="stat-card"><span class="stat-label">{{ $label }}</span><div class="stat-value">{{ $value }}</div></div></div>
        @endforeach
    </div>
    <div class="d-flex gap-2 mb-4"><a class="btn btn-outline-secondary" href="{{ route('seller.products.index') }}">Manage products</a><a class="btn btn-outline-secondary" href="{{ route('seller.orders.index') }}">Received orders</a></div>
    <section class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5 mb-3">Latest order items</h2>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Order</th><th>Product</th><th>Customer</th><th>Quantity</th><th>Status</th></tr></thead><tbody>
        @forelse($data['recentItems'] as $item)<tr><td>{{ $item->order->order_number }}</td><td>{{ $item->product_name }}</td><td>{{ $item->order->user->name }}</td><td>{{ $item->quantity }}</td><td><span class="badge text-bg-light">{{ ucfirst($item->status) }}</span></td></tr>@empty<tr><td colspan="5" class="text-muted text-center py-4">No orders yet.</td></tr>@endforelse
        </tbody></table></div>
    </div></section>
@else
    <div class="row g-4"><div class="col-lg-8"><section class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5 mb-3">Your recent orders</h2>
        @forelse($data['orders'] as $order)
            <a href="{{ route('orders.show', $order) }}" class="order-summary d-flex flex-wrap justify-content-between gap-2 py-3 border-top text-decoration-none">
                <span><strong>{{ $order->order_number }}</strong><small class="d-block text-muted">{{ $order->created_at->format('M j, Y') }} · {{ $order->items->count() }} item(s)</small></span>
                <span class="text-end"><span class="badge text-bg-primary">{{ ucfirst($order->status) }}</span><strong class="d-block mt-1 text-dark">${{ number_format($order->total, 2) }}</strong></span>
            </a>
        @empty
            <div class="text-center text-muted py-5">Your order history will appear here. <a href="{{ route('home') }}">Start exploring</a>.</div>
        @endforelse
    </div></section></div><div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><p class="eyebrow">YOUR ACCOUNT</p><h2 class="h5">{{ auth()->user()->name }}</h2><p class="text-muted mb-3">{{ auth()->user()->email }}</p><a href="{{ route('profile.edit') }}">Update your profile</a></div></div></div></div>
@endif
@endsection
