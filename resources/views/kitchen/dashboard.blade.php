@extends('layout')
@section('nav')<a href="{{route('kitchen.dashboard')}}">Kitchen Queue</a><span>Signed in: {{session('kitchen_name')}}</span><form method="post" action="{{route('kitchen.logout')}}" style="display:inline">@csrf<button>Logout</button></form>@endsection
@section('content')
<style>.kgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px}.kcard{background:#fff;border-radius:10px;padding:20px;border-left:5px solid #c99b45;box-shadow:0 3px 12px #0000000d}.kitems{background:#f5f3ed;padding:12px;border-radius:7px;line-height:1.9}.kmuted{color:#66736c}.kbtn{margin:5px 5px 0 0}</style>
<div class="box"><h2>Kitchen Order Queue</h2><p>Welcome, {{session('kitchen_name')}}. Only kitchen staff can update preparation status.</p><p><b>Orders waiting or in progress:</b> {{$orders->count()}} &nbsp; <b>Completed today:</b> {{$completedToday}}</p></div>
<div class="kgrid">
@forelse($orders as $o)
<section class="kcard"><h2>Order #{{$o->id}}</h2><p><b>Type:</b> {{$o->order_type}} @if($o->order_type==='Dine-In') — <b>Table:</b> {{$o->table_number??'Not assigned'}} @endif</p><p><b>Customer:</b> {{$o->customer_name}} · {{$o->phone}}</p><p><b>Order status:</b> <strong>{{$o->status}}</strong></p><p class="kmuted">Received: {{$o->created_at}}</p>
<div class="kitems"><b>Order items</b><br>@forelse($items->get($o->id, collect()) as $it){{ $it->food_name }} × {{ $it->quantity }}<br>@empty<span>No item details found for this order.</span>@endforelse</div><p><b>Total:</b> Rs. {{number_format((float)$o->total_amount,2)}}</p>
@if(in_array($o->status,['Pending','Sent to Kitchen'],true))<form method="post" action="{{route('kitchen.orders.status',$o->id)}}">@csrf<button class="kbtn" name="new_status" value="Preparing">Start Preparing</button></form>
@elseif($o->status==='Preparing')<form method="post" action="{{route('kitchen.orders.status',$o->id)}}" onsubmit="return confirm('Mark order #{{$o->id}} as completed?')">@csrf<button class="kbtn" name="new_status" value="Completed" style="background:#a75b21">Mark Completed</button></form>@endif
</section>
@empty<div class="box"><h3>No incoming orders</h3><p>New customer orders will appear here automatically.</p></div>@endforelse
</div>
@endsection
