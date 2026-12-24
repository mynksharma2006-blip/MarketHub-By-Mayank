@extends('layouts.app')
@section('title', 'Manage products')
@section('content')
<p class="eyebrow">MARKETPLACE ADMIN</p><h1 class="h2 mb-4">All products</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Product</th><th>Seller</th><th>Category</th><th>Price</th><th>Stock</th><th>Visibility</th></tr></thead><tbody>
@foreach($products as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->shop->name }}</td><td>{{ $product->category->name }}</td><td>${{ number_format($product->price, 2) }}</td><td>{{ $product->stock }}</td><td><form method="POST" action="{{ route('admin.products.update', $product) }}">@csrf @method('PATCH')<input type="hidden" name="active" value="{{ $product->is_active ? 0 : 1 }}"><button class="btn btn-sm {{ $product->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">{{ $product->is_active ? 'Hide' : 'Show' }}</button></form></td></tr>@endforeach
</tbody></table></div></div><div class="mt-4">{{ $products->links() }}</div>
@endsection
