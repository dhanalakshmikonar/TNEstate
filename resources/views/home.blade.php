@extends('layouts.site')
@section('title', 'Homes and property in Tilak Nagar | Tilak Nagar Realty')
@section('content')
<section class="hero">
    <img class="hero-image" src="{{ config('properties.residential.image') }}" alt="Light-filled contemporary home interior" fetchpriority="high" onerror="this.style.display='none'">
    <div class="hero-copy">
        <p class="eyebrow">A more considered way to find a place</p>
        <h1>Find your place in Tilak Nagar.</h1>
        <p class="lede">Thoughtfully selected homes and business spaces, all within the neighbourhood you know.</p>
        <div class="hero-actions">
            <a class="button" href="{{ route('listing', ['residential', 'buy']) }}">Explore homes</a>
            <a class="text-link" href="{{ route('listing', ['commercial', 'buy']) }}">View commercial spaces <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>

<div class="section-head">
    <div><p class="eyebrow">Made for this neighbourhood</p><h2>Start with what you need.</h2></div>
    <p>Every listing is in Tilak Nagar.</p>
</div>
<section class="category-grid" aria-label="Property categories">
    <article class="category-card">
        <div class="category-image" aria-hidden="true"><img src="{{ config('properties.residential.image') }}" alt="" loading="lazy" onerror="this.style.display='none'"></div>
        <div><p class="eyebrow">Residential</p><h3>A place to call home.</h3><p>Explore apartments and homes for sale or rent around Tilak Nagar.</p></div>
        <div class="hero-actions"><a class="button" href="{{ route('listing', ['residential', 'buy']) }}">Browse homes</a><a class="text-link" href="{{ route('listing', ['residential', 'rent']) }}">See rentals</a></div>
    </article>
    <article class="category-card commercial-card">
        <div class="category-image" aria-hidden="true"><img src="{{ config('properties.commercial.image') }}" alt="" loading="lazy" onerror="this.style.display='none'"></div>
        <div><p class="eyebrow">Commercial</p><h3>Space for what’s next.</h3><p>Find a shop, office or business space in a familiar, connected location.</p></div>
        <div class="hero-actions"><a class="button" href="{{ route('listing', ['commercial', 'buy']) }}">Browse spaces</a><a class="text-link" href="{{ route('listing', ['commercial', 'rent']) }}">See rentals</a></div>
    </article>
</section>
<div class="section-head"><div><p class="eyebrow">Available now</p><h2>A few places to begin.</h2></div><a class="text-link" href="{{ route('listing', ['residential', 'buy']) }}">See all properties ↗</a></div>
<section class="grid" aria-label="Featured Tilak Nagar properties">
    @forelse($featured as $property)
        <article class="card property-card">
            <a href="{{ route('property', $property) }}" aria-label="View {{ $property->title }}"><div class="property-photo {{ $property->category === 'commercial' ? 'commercial-photo' : '' }}">
                @if($property->images)<img src="{{ asset('storage/'.$property->images[0]) }}" alt="{{ $property->title }}" loading="lazy">@else<img src="{{ $property->referenceImage() }}" alt="Representative {{ $property->category }} interior" loading="lazy" onerror="this.style.display='none'"><span class="photo-caption">Representative image</span>@endif
            </div></a>
            <div class="property-info"><span class="tag">{{ $property->is_sample ? 'Sample listing' : ucfirst($property->transaction_type).' · '.$property->availability_status }}</span><h3><a href="{{ route('property', $property) }}">{{ $property->title }}</a></h3><p>{{ $property->property_type }} · {{ number_format($property->carpet_area) }} sq ft</p><strong class="property-price">{{ $property->priceLabel() }}</strong></div>
        </article>
    @empty
        <div class="card empty-state"><h2>Local listings are coming together.</h2><p>Browse the residential and commercial collections to find the right fit.</p></div>
    @endforelse
</section>
@endsection
