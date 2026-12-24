@extends('layouts.app')
@section('title', 'Manage sellers')
@section('content')
<p class="eyebrow">MARKETPLACE ADMIN</p><h1 class="h2 mb-4">Sellers & customers</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Shop</th><th>Access</th></tr></thead><tbody>
@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="badge text-bg-light">{{ ucfirst($user->role) }}</span></td><td>{{ $user->shop?->name ?? '—' }}</td><td>
    @if($user->shop)<form method="POST" action="{{ route('admin.shops.update', $user->shop) }}">@csrf @method('PATCH')<input type="hidden" name="active" value="{{ $user->shop->is_active ? 0 : 1 }}"><button class="btn btn-sm {{ $user->shop->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">{{ $user->shop->is_active ? 'Suspend shop' : 'Reactivate shop' }}</button>@else<span class="text-muted small">Customer</span>@endif
</td></tr>@endforeach
</tbody></table></div></div><div class="mt-4">{{ $users->links() }}</div>
@endsection
