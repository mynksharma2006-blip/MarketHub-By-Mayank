@extends('layouts.app')
@section('title', 'Shop profile')
@section('content')
<p class="eyebrow">SELLER STUDIO</p><h1 class="h2 mb-4">Shop profile</h1>
<form method="POST" action="{{ route('seller.shop.update') }}" class="card border-0 shadow-sm"><div class="card-body p-4">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label" for="name">Shop name</label><input class="form-control" id="name" name="name" value="{{ old('name', $shop?->name) }}" required maxlength="120"></div>
    <div class="mb-3"><label class="form-label" for="description">About your shop</label><textarea class="form-control" id="description" name="description" rows="4" maxlength="2000">{{ old('description', $shop?->description) }}</textarea></div>
    <button class="btn btn-primary" type="submit">Save shop profile</button>
</div></form>
@endsection
