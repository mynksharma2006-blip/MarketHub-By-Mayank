@extends('layouts.app')
@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('content')
<a href="{{ route('seller.products.index') }}" class="small text-decoration-none">← Your products</a><h1 class="h2 my-3">{{ $product->exists ? 'Edit product' : 'Add a product' }}</h1>
<form class="card border-0 shadow-sm" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}">
    <div class="card-body p-4">@csrf @if($product->exists)@method('PUT')@endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="name">Product name</label><input class="form-control" id="name" name="name" maxlength="180" value="{{ old('name', $product->name) }}" required></div>
            <div class="col-md-4"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="5" maxlength="10000" required>{{ old('description', $product->description) }}</textarea></div>
            <div class="col-md-4"><label class="form-label" for="price">Price (USD)</label><input class="form-control" id="price" type="number" name="price" min="0.01" step="0.01" value="{{ old('price', $product->price) }}" required></div>
            <div class="col-md-4"><label class="form-label" for="stock">Available stock</label><input class="form-control" id="stock" type="number" name="stock" min="0" max="1000000" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
            <div class="col-md-4"><label class="form-label" for="image">Product image</label><input class="form-control" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><div class="form-text">JPG, PNG or WebP; up to 4 MB.</div></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }}</button><a class="btn btn-link" href="{{ route('seller.products.index') }}">Cancel</a></div>
    </div>
</form>
@endsection
