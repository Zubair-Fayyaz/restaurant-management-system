@extends('layout')
@section('title', 'Manage Waiters | Restaurant')
@section('nav')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('admin.payments') }}">Payments</a><a href="{{ route('admin.waiters') }}">Waiters</a>
    <form class="inline-form" method="post" action="{{ route('logout') }}">@csrf<button class="secondary" type="submit">Logout</button></form>
@endsection
@section('content')
    <h2>Manage waiters</h2>
    <div class="box">
        <h3>Create waiter account</h3>
        <form method="post" action="{{ route('admin.waiters.create') }}">@csrf
            <label>Full name<input name="name" value="{{ old('name') }}" maxlength="100" required></label>
            <label>Email address<input name="email" type="email" value="{{ old('email') }}" maxlength="255" required></label>
            <label>Temporary password<input name="password" type="password" minlength="8" maxlength="255" required autocomplete="new-password"></label>
            <button type="submit">Create waiter</button>
        </form>
    </div>
    <div class="box"><h3>Existing waiter accounts</h3><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Created</th></tr></thead><tbody>
        @forelse($waiters as $waiter)<tr><td>{{ $waiter->name }}</td><td>{{ $waiter->email }}</td><td><span class="pill {{ $waiter->active ? 'approved' : 'rejected' }}">{{ $waiter->active ? 'Active' : 'Disabled' }}</span></td><td>{{ $waiter->created_at }}</td></tr>
        @empty<tr><td colspan="4">No waiter accounts created yet.</td></tr>@endforelse
    </tbody></table></div></div>
@endsection
