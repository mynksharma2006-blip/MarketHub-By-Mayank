@extends('layouts.app')
@section('title', 'Manage orders')
@section('content')
<p class="eyebrow">MARKETPLACE ADMIN</p><h1 class="h2 mb-4">All orders</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Order</th><th>Customer</th><th>Placed</th><th>Items</th><th>Total</th><th>Status</th><th>Update status</th></tr></thead><tbody>
@foreach($orders as $order)<tr><td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td><td>{{ $order->user->name }}</td><td>{{ $order->created_at->format('M j, Y') }}</td><td>{{ $order->items_count }}</td><td>${{ number_format($order->total, 2) }}</td><td>{{ ucfirst($order->status) }}</td><td>
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2">@csrf @method('PATCH')<select class="form-select form-select-sm" name="status" aria-label="Order status">@foreach(['processing','shipped','delivered','cancelled'] as $status)<option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary" type="submit">Save</button></form>
</td></tr>@endforeach
</tbody></table></div></div><div class="mt-4">{{ $orders->links() }}</div>
@endsection
