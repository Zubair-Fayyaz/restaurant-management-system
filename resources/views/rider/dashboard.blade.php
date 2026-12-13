@extends('layout')
@section('title','Rider Desk | Restaurant')
@section('nav')<a href="{{route('rider.dashboard')}}">My deliveries</a><span>{{session('rider_name')}}</span><form method="post" action="{{route('rider.logout')}}" class="inline-form">@csrf<button class="secondary">Logout</button></form>@endsection
@section('content')
<h2>My assigned deliveries</h2><p class="muted">Orders assigned to you appear here immediately. You can start delivery only after the kitchen marks the order ready. Collect payment after delivery; admin approval is required.</p>
@forelse($orders as $o)
<section class="box">
 <h3>Order #{{$o->id}} · {{$o->status}}</h3>
 <p><b>Customer:</b> {{$o->customer_name}} · {{$o->phone}}</p><p><b>Address:</b> {{$o->delivery_address}}</p>
 <p><b>Bill:</b> Rs. {{number_format((float)$o->total_amount,2)}} · <b>Payment:</b> {{$o->payment_status}}</p>
 @if(in_array($o->status,['Pending','Sent to Kitchen','Preparing']))
  <p class="notice">Waiting for the kitchen to finish this order. It is assigned to you and will become actionable when ready for dispatch.</p>
 @elseif($o->status==='Ready for Dispatch')
  <form method="post" action="{{route('rider.orders.status',$o->id)}}">@csrf<button name="new_status" value="Out for Delivery">Pick up & start delivery</button></form>
 @elseif($o->status==='Out for Delivery')
  <form method="post" action="{{route('rider.orders.status',$o->id)}}">@csrf<button name="new_status" value="Delivered">Mark delivered</button></form>
 @elseif($o->status==='Delivered' && in_array($o->payment_status,['Pending','Unpaid','Rejected']))
  <form method="post" action="{{route('rider.payment.collect',$o->id)}}">@csrf<label>Amount received (Rs.)<input type="number" name="amount" step="0.01" min="0.01" value="{{number_format((float)$o->total_amount,2,'.','')}}" required></label><label>Payment method<select name="payment_method"><option>Cash</option><option>Card</option><option>Other</option></select></label><label>Notes<input name="notes" maxlength="500"></label><button>Submit payment for admin verification</button></form>
 @elseif($o->payment_status==='Awaiting Verification')
  <p class="notice">Payment submitted. Waiting for admin verification.</p>
 @elseif($o->payment_status==='Completed')
  <p class="notice">Payment approved by admin. Delivery completed.</p>
 @else<p class="notice">Current status: {{$o->status}} · Payment: {{$o->payment_status}}</p>@endif
</section>
@empty<div class="box">No deliveries are assigned to your account yet. Ask the admin to assign a delivery order from Admin → Orders.</div>@endforelse
<h2>My payment submissions</h2><div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead><tbody>@forelse($history as $h)<tr><td>#{{$h->order_id}}</td><td>{{$h->customer_name}}</td><td>Rs. {{number_format((float)$h->amount,2)}}</td><td>{{$h->payment_method}}</td><td>{{$h->status}}</td></tr>@empty<tr><td colspan="5">No submissions yet.</td></tr>@endforelse</tbody></table></div>
@endsection
