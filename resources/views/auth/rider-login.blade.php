@extends('layout')
@section('title','Rider Login | Restaurant')
@section('content')<div class="login-card"><h2>Delivery Rider Login</h2>@if(session('error'))<p class="error">{{session('error')}}</p>@endif<form method="post" action="{{route('rider.login.submit')}}">@csrf<label>Email</label><input type="email" name="email" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button>Sign in</button></form></div>@endsection
