@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div class="auth-wrap"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
    <p class="eyebrow">WELCOME BACK</p><h1 class="h3 fw-bold mb-4">Sign in to MarketHub</h1>
    <form method="POST" action="{{ route('login.store') }}">@csrf
        <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" required autocomplete="current-password"></div>
        <div class="form-check mb-4"><input class="form-check-input" id="remember" type="checkbox" name="remember"><label class="form-check-label" for="remember">Keep me signed in</label></div>
        <button class="btn btn-primary w-100" type="submit">Sign in</button>
    </form>
    <p class="text-center text-muted mt-4 mb-0">New here? <a href="{{ route('register') }}">Create an account</a></p>
</div></div></div>
@endsection
