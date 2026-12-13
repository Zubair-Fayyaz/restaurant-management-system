@extends('layout')
@section('nav')<a href="{{route('admin.dashboard')}}">Dashboard</a><a href="{{route('admin.waiters')}}">Waiters</a><a href="{{route('admin.kitchen-users')}}">Kitchen Staff</a><a href="{{route('admin.payments')}}">Payments</a>@endsection
@section('content')
<div class="box"><h2>Create Kitchen Staff Account</h2><form method="post" action="{{route('admin.kitchen-users.create')}}">@csrf
<label>Name</label><br><input name="name" maxlength="100" required><br>
<label>Email</label><br><input type="email" name="email" required><br>
<label>Temporary password (minimum 8 characters)</label><br><input type="password" name="password" minlength="8" required><br><br>
<button>Create Kitchen Account</button></form>
@if($errors->any())<div class="msg" style="background:#ffe5e5;color:#900">@foreach($errors->all() as $e)<p>{{$e}}</p>@endforeach</div>@endif
</div>
<div class="box"><h2>Kitchen Staff Accounts</h2><table><tr><th>Name</th><th>Email</th><th>Status</th><th>Action</th></tr>@forelse($kitchenUsers as $k)<tr><td>{{$k->name}}</td><td>{{$k->email}}</td><td>{{$k->active?'Active':'Disabled'}}</td><td><form method="post" action="{{route('admin.kitchen-users.toggle',$k->id)}}">@csrf<button class="{{ $k->active?'danger':'' }}">{{$k->active?'Disable':'Enable'}}</button></form></td></tr>@empty<tr><td colspan="4">No kitchen staff accounts created.</td></tr>@endforelse</table></div>
@endsection
