@extends('layouts.app')
@section('title', 'Received orders')
@section('content')
<p class="eyebrow">SELLER STUDIO</p><h1 class="h2 mb-4">Received order items</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Order</th><th>Product</th><th>Customer</th><th>Qty / revenue</th><th>Status</th><th>Update</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->order->order_number }}</td><td>{{ $item->product_name }}</td><td>{{ $item->order->user->name }}</td><td>{{ $item->quantity }} / ${{ number_format($item->line_total, 2) }}</td><td><span class="badge text-bg-light">{{ ucfirst($item->status) }}</span></td><td>
    @if(!in_array($item->status, ['delivered', 'cancelled'], true))
        <form method="POST" action="{{ route('seller.orders.update', $item) }}" class="d-flex gap-2">@csrf @method('PATCH')<select class="form-select form-select-sm" name="status" aria-label="Next order status"><option value="processing" @disabled($item->status !== 'placed')>Processing</option><option value="shipped" @disabled($item->status !== 'processing')>Shipped</option><option value="delivered" @disabled($item->status !== 'shipped')>Delivered</option></select><button class="btn btn-sm btn-outline-primary" type="submit">Update</button></form>
    @else
        <span class="small text-muted">Complete</span>
    @endif
</td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-5">Orders from your customers will appear here.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-4">{{ $items->links() }}</div>
@endsection
