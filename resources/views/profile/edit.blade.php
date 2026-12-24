@extends('layouts.app')
@section('title', 'Your profile')
@section('content')
<p class="eyebrow">ACCOUNT SETTINGS</p><h1 class="h2 mb-4">Your profile</h1>
<form class="card border-0 shadow-sm" method="POST" action="{{ route('profile.update') }}"><div class="card-body p-4">@csrf @method('PUT')
    <div class="mb-3"><label for="name" class="form-label">Name</label><input id="name" class="form-control" name="name" value="{{ old('name', $user->name) }}" maxlength="120" required></div>
    <div class="mb-3"><label for="email" class="form-label">Email</label><input id="email" class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" required></div>
    <button class="btn btn-primary" type="submit">Save changes</button>
</div></form>
@endsection
