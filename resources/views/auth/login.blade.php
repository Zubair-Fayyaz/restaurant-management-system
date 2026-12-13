@extends('layout')
@section('title', 'Admin Login | Restaurant')
@section('content')
<div class="box" style="max-width:480px;margin:45px auto"><h2>Admin login</h2><p class="muted">Sign in to manage restaurant payment verification.</p>
<form method="post" action="{{ route('login.submit') }}">@csrf
    <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required></label>
    <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
    <button type="submit">Login as admin</button>
</form><p class="muted" style="margin-top:18px">Waiter? <a href="{{ route('waiter.login') }}">Open waiter login</a></p></div>
@endsection
