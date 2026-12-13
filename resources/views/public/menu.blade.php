@extends('site-layout')
@section('title','Our Menu | Restaurant')
@section('content')
<main class="page-wrap"><h1 class="page-title">Our Menu</h1><form method="get" style="display:flex;gap:10px;flex-wrap:wrap;margin:20px 0"><input name="search" value="{{request('search')}}" placeholder="Search dishes..." style="padding:12px;flex:1;min-width:180px"><select name="category" style="padding:12px"><option value="">All Categories</option>@foreach($categories as $c)<option value="{{$c->id}}" @selected(request('category')==$c->id)>{{$c->category_name}}</option>@endforeach</select><button>Search</button></form><div class="food-grid">
@forelse($foods as $f)
@php
    $dish = strtolower((string) ($f->food_name ?? ''));
    if (str_contains($dish, 'biryani')) $fallbackImage = 'chicken-biryani.jpg';
    elseif (str_contains($dish, 'tikka')) $fallbackImage = 'chicken-tikka.jpg';
    elseif (str_contains($dish, 'pizza')) $fallbackImage = 'chicken-pizza.jpg';
    elseif (str_contains($dish, 'burger')) $fallbackImage = 'chicken-burger.jpg';
    else $fallbackImage = 'chicken-tikka.jpg';
    $storedImage = basename((string) ($f->image ?? ''));
    $storedImagePath = public_path('assets/images/' . $storedImage);
    $foodImage = ($storedImage !== '' && is_file($storedImagePath))
        ? asset('assets/images/' . rawurlencode($storedImage))
        : asset('assets/images/' . $fallbackImage);
@endphp
<article class="food-card"><img src="{{ $foodImage }}" alt="{{$f->food_name}}"><small>{{$f->category_name}}</small><h3>{{$f->food_name}}</h3><p>{{$f->description}}</p><p class="dish-rating" aria-label="Dish rating">@if((int)$f->rating_count > 0)<span class="stars">★</span> {{number_format((float)$f->average_rating,1)}}/5 <small>({{$f->rating_count}} reviews)</small>@else<small class="no-rating">Not rated yet</small>@endif</p><p class="price">Rs. {{number_format($f->price,2)}}</p><form method="post" action="{{route('cart.add')}}">@csrf<input type="hidden" name="food_id" value="{{$f->id}}"><button>Add to Cart</button></form></article>
@empty<p>No dishes found.</p>@endforelse</div></main>
@endsection