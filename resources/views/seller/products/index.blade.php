@extends('layouts.app')
@section('title', 'Manage products')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4"><div><p class="eyebrow mb-1">SELLER STUDIO</p><h1 class="h2 mb-0">Your products</h1></div><a class="btn btn-primary" href="{{ route('seller.products.create') }}">Add product</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead><tbody>
@forelse($products as $product)<tr><td><strong>{{ $product->name }}</strong><small class="d-block text-muted">{{ $product->is_active ? 'Visible' : 'Hidden' }}</small></td><td>{{ $product->category->name }}</td><td>${{ number_format($product->price, 2) }}</td><td>{{ $product->stock }}</td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('seller.products.edit', $product) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('seller.products.destroy', $product) }}" data-confirm="Delete this product?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-5">No listings yet. Add your first product.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-4">{{ $products->links() }}</div>
@endsection
