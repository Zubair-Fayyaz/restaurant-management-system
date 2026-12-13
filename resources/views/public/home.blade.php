@extends('site-layout')
@section('title','Restaurant Restaurant | Taste of Excellence')
@section('content')
<section class="hero"><div class="hero-content"><p class="eyebrow">WELCOME TO RESTAURANT</p><h1>Authentic Taste.<br><span>Unforgettable Moments.</span></h1><p>Freshly prepared favourites, warm hospitality and a place for every occasion.</p><br><a class="primary-btn" href="{{route('menu')}}">Explore Our Menu</a></div></section>
<div class="page-wrap"><h2 class="page-title">Our Popular Dishes</h2><div class="food-grid">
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
<article class="food-card"><img src="{{ $foodImage }}" alt="{{ $f->food_name }}"><h3>{{ $f->food_name }}</h3><p>{{ $f->description }}</p><p class="dish-rating" aria-label="Dish rating">@if((int)$f->rating_count > 0)<span class="stars">★</span> {{number_format((float)$f->average_rating,1)}}/5 <small>({{$f->rating_count}} reviews)</small>@else<small class="no-rating">Not rated yet</small>@endif</p><p class="price">Rs. {{number_format($f->price,2)}}</p><form method="post" action="{{route('cart.add')}}">@csrf<input type="hidden" name="food_id" value="{{$f->id}}"><button>Add to Cart</button></form></article>
@empty<p>No menu items are available yet.</p>@endforelse</div><p><a class="primary-btn" href="{{route('menu')}}">View Full Menu</a></p></div>
<section style="background:#f0e9dc;padding:55px 8%;text-align:center"><h2 class="page-title">A Table Worth Gathering Around</h2><p>Reserve your place and let us take care of the rest.</p><br><a class="primary-btn" href="{{route('reservation')}}">Book a Table</a></section>
@endsection