@extends('layouts.site')
@section('title', 'About | Tilak Nagar Realty')
@section('content')
<section class="card" style="padding:clamp(26px,5vw,60px)">
    <p class="eyebrow">About Tilak Nagar Realty</p>
    <h1 class="page-heading">A neighbourhood focused property collection.</h1>
    <p class="lede">Explore residential and commercial spaces in Tilak Nagar. Browse by purpose, compare properties and request a visit when you find a place that fits.</p>
    <div class="hero-actions"><a class="button" href="{{ route('listing', ['residential', 'buy']) }}">Explore homes</a><a class="text-link" href="{{ route('contact') }}">Contact us ↗</a></div>
</section>
<div class="section-head"><div><p class="eyebrow">How it works</p><h2>Find your next space.</h2></div></div>
<div class="grid">
    <article class="card"><p class="eyebrow">01</p><h3>Browse</h3><p class="lede">Filter residential and commercial listings by purpose, budget and property details.</p></article>
    <article class="card"><p class="eyebrow">02</p><h3>Compare</h3><p class="lede">Select up to four properties to see their key details side by side.</p></article>
    <article class="card"><p class="eyebrow">03</p><h3>Connect</h3><p class="lede">Send an enquiry from a listing or sign in to save properties and request a visit.</p></article>
</div>
@endsection
