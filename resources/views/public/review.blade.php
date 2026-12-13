@extends('site-layout')
@section('title','Rate Your Dishes | Restaurant Manager')
@section('content')
<main class="form-panel"><h1 class="page-title">Rate Your Dishes</h1>
@if(!$allowed)
<p>Reviews become available after the order is completed and its payment is approved. Use the same browser/session used to place the order.</p>
@else
<p>Choose a dish from your order and submit its rating. You can rate each dish once.</p>
@foreach($items as $item)
<div style="padding:14px 0;border-bottom:1px solid #ddd"><h3>{{ $item->food_name }}</h3>
@if($item->review)
<p>Rating already submitted: {{ $item->review->rating }}/5. Thank you!</p>
@else
<form method="post" action="{{route('review.save')}}">@csrf<input type="hidden" name="order_id" value="{{$id}}"><input type="hidden" name="food_id" value="{{$item->food_id}}"><label>Rating *</label><select name="rating" required><option value="">Choose rating</option>@for($i=5;$i>=1;$i--)<option value="{{$i}}">{{$i}} / 5</option>@endfor</select><label>Your Review *</label><textarea name="review_text" rows="4" required maxlength="3000"></textarea><button>Submit Dish Rating</button></form>
@endif</div>
@endforeach
@endif</main>
@endsection
