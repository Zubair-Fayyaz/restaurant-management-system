@extends('layout')
@section('title', 'Waiter Login | Restaurant')
@section('content')
<div class="box" style="max-width:480px;margin:45px auto"><h2>Waiter login</h2><p class="muted">Sign in to view completed dine-in bills and submit collected payments.</p>
<form method="post" action="{{ route('waiter.login.submit') }}">@csrf
    <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required></label>
    <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
    <button type="submit">Login as waiter</button>
</form><p class="muted" style="margin-top:18px">Administrator? <a href="{{ route('login') }}">Open admin login</a></p></div>
@endsection
