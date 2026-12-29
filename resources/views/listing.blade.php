@extends('layouts.site')
@section('cat', $cat)
@section('title', ucfirst($cat).' '.($tx === 'sale' ? 'for sale' : 'for rent').' in Tilak Nagar')
@section('content')
<div data-track-load="property_list_viewed" data-category="{{ $cat }}" data-purpose="{{ $tx === 'sale' ? 'buy' : 'rent' }}"></div>
<div class="results-head">
    <div><p class="eyebrow">Tilak Nagar · {{ ucfirst($cat) }}</p><h1 class="page-heading">{{ $tx === 'sale' ? 'Find a place to make your own.' : 'Find a place that fits.' }}</h1></div>
    <p class="results-count">{{ $props->total() }} {{ Str::plural('property', $props->total()) }}</p>
</div>

<form class="card filter-panel" method="get" action="{{ route('listing', [$cat, $tx === 'sale' ? 'buy' : 'rent']) }}" aria-label="Filter properties">
    <label class="field">Property type
        <select name="type"><option value="">Any type</option>@foreach(config("properties.$cat.types") as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>@endforeach</select>
    </label>
    <label class="field">Minimum {{ $tx === 'sale' ? 'price' : 'rent' }}
        <input name="min" type="number" min="0" inputmode="numeric" placeholder="No minimum" value="{{ request('min') }}">
    </label>
    <label class="field">Maximum {{ $tx === 'sale' ? 'price' : 'rent' }}
        <input name="max" type="number" min="0" inputmode="numeric" placeholder="No maximum" value="{{ request('max') }}">
    </label>
    <label class="field">Minimum area (sq ft)
        <input name="carpet" type="number" min="0" inputmode="numeric" placeholder="Any size" value="{{ request('carpet') }}">
    </label>
    <label class="field">Availability
        <select name="availability"><option value="">Any status</option>@foreach(['available','booked','sold','rented'] as $status)<option value="{{ $status }}" @selected(request('availability') === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
    </label>
    @if($cat === 'residential')
        <label class="field">Furnishing
            <select name="furnishing"><option value="">Any furnishing</option>@foreach(['unfurnished','semi-furnished','furnished'] as $value)<option value="{{ $value }}" @selected(request('furnishing') === $value)>{{ ucfirst($value) }}</option>@endforeach</select>
        </label>
    @else
        <label class="field">Floor
            <select name="floor"><option value="">Any floor</option><option value="ground" @selected(request('floor') === 'ground')>Ground floor</option><option value="upper" @selected(request('floor') === 'upper')>Upper floor</option></select>
        </label>
        <label class="check-field"><input type="checkbox" name="road" value="1" @checked(request('road'))> Road-facing</label>
    @endif
    <label class="check-field"><input type="checkbox" name="parking" value="1" @checked(request('parking'))> Parking</label>
    <button type="submit">Apply filters</button>
    @if(request()->query())<a class="text-link" href="{{ route('listing', [$cat, $tx === 'sale' ? 'buy' : 'rent']) }}">Clear</a>@endif
</form>

<form method="get" action="{{ route('compare') }}">
    <div class="section-head" style="margin-top:30px"><div><h2>Available properties</h2><p>Curated within Tilak Nagar.</p></div><button class="secondary" type="submit">Compare selected</button></div>
    <div class="grid">
        @forelse($props as $property)
            <article class="card property-card">
                <a href="{{ route('property', $property) }}" aria-label="View {{ $property->title }}">
                    <div class="property-photo {{ $cat === 'commercial' ? 'commercial-photo' : '' }}">
                        @if($property->images)
                            <img src="{{ asset('storage/'.$property->images[0]) }}" alt="{{ $property->title }} in Tilak Nagar" loading="lazy" decoding="async">
                        @else
                            <img src="{{ $property->referenceImage() }}" alt="Representative {{ $cat }} interior" loading="lazy" decoding="async" onerror="this.style.display='none'">
                            <span class="photo-caption">Representative image</span>
                        @endif
                    </div>
                </a>
                <div class="property-info">
                    <span class="tag">{{ $property->is_sample ? 'Sample listing' : $property->availability_status }}</span>
                    <h3><a href="{{ route('property', $property) }}">{{ $property->title }}</a></h3>
                    <p>{{ $property->property_type }} · {{ number_format($property->carpet_area) }} sq ft</p>
                    <strong class="property-price">{{ $property->priceLabel() }}</strong>
                    <label class="check-field"><input type="checkbox" name="ids[]" value="{{ $property->id }}"> Compare this property</label>
                </div>
            </article>
        @empty
            <div class="card empty-state"><p class="eyebrow">Tilak Nagar collection</p><h2>No properties match those filters.</h2><p>Try widening your budget or removing a filter.</p><a class="button secondary" href="{{ route('listing', [$cat, $tx === 'sale' ? 'buy' : 'rent']) }}">Clear filters</a></div>
        @endforelse
    </div>
</form>
<div class="pagination">{{ $props->links() }}</div>
@endsection
