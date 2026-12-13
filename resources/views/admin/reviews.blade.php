@extends('layout')
@section('title','Customer Reviews | Restaurant Manager')
@section('content')<h2>Customer reviews</h2><div class="table-wrap"><table><tr><th>Order</th><th>Customer</th><th>Dish</th><th>Rating</th><th>Review</th><th>Date</th></tr>@foreach($reviews as $r)<tr><td>#{{$r->order_id}}</td><td>{{$r->customer_name}}</td><td>{{$r->food_name ?: 'Overall order review'}}</td><td>{{$r->rating}} / 5</td><td>{{$r->review_text}}</td><td>{{$r->created_at}}</td></tr>@endforeach</table></div>{{$reviews->links()}}@endsection
