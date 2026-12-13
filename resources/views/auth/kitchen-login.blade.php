@extends('layout')
@section('content')
<div class="box" style="max-width:430px;margin:55px auto">
<h2>Kitchen Staff Login</h2><p>Sign in to view and manage incoming restaurant orders.</p>
@if($errors->any())<div class="msg" style="background:#ffe5e5;color:#900">@foreach($errors->all() as $e)<p>{{$e}}</p>@endforeach</div>@endif
<form method="post" action="{{route('kitchen.login.submit')}}">@csrf
<label>Email</label><br><input type="email" name="email" value="{{old('email')}}" required style="width:95%"><br>
<label>Password</label><br><input type="password" name="password" required style="width:95%"><br><br>
<button type="submit">Login to Kitchen</button></form></div>
@endsection
