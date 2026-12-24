@extends('layouts.app')
@section('title', 'Create an account')
@section('content')
<div class="auth-wrap"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
    <p class="eyebrow">JOIN THE MARKETPLACE</p><h1 class="h3 fw-bold mb-4">Create your account</h1>
    <form method="POST" action="{{ route('register.store') }}">@csrf
        <div class="mb-3"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name"></div>
        <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="mb-3"><label class="form-label" for="role">I want to</label><select class="form-select" id="role" name="role"><option value="customer" @selected(old('role') === 'customer')>Shop as a customer</option><option value="seller" @selected(old('role') === 'seller')>Open a seller shop</option></select></div>
        <div class="mb-3 d-none" id="shop-name-group"><label class="form-label" for="shop_name">Shop name</label><input class="form-control" id="shop_name" name="shop_name" value="{{ old('shop_name') }}" maxlength="120"></div>
        <div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" required minlength="8" autocomplete="new-password"></div><div class="col-md-6 mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div></div>
        <button class="btn btn-primary w-100 mt-2" type="submit">Create account</button>
    </form>
    <p class="text-center text-muted mt-4 mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</div></div></div>
@endsection
