@extends('layouts.site')
@section('cat', $p->category)
@section('title', $p->title.' | Tilak Nagar Realty')
@section('content')
<div data-track-load="property_viewed" data-property="{{ $p->id }}"></div>
<div class="detail-top"><a class="text-link" href="{{ route('listing', [$p->category, $p->transaction_type === 'sale' ? 'buy' : 'rent']) }}">← Back to {{ $p->category }} properties</a></div>
<div class="detail-grid">
    <section>
        <div class="gallery">
            @forelse($p->images ?? [] as $image)<img src="{{ asset('storage/'.$image) }}" alt="{{ $p->title }}" data-track="gallery_opened" data-property="{{ $p->id }}" loading="lazy" decoding="async">@empty<div class="gallery-empty"><img src="{{ $p->referenceImage() }}" alt="Representative {{ $p->category }} interior" loading="lazy"><span class="photo-caption">Representative image</span></div>@endforelse
        </div>
        <section class="card detail-content">
            <p class="eyebrow">Property details</p><h2>Designed around the essentials.</h2>
            <div class="table-wrap"><table class="facts">
                <tr><th>Neighbourhood</th><td>Tilak Nagar</td></tr>
                @foreach(['carpet_area'=>'Carpet area (sq ft)','built_up_area'=>'Built-up area (sq ft)','floor_number'=>'Floor','availability_status'=>'Availability'] + ($p->category === 'commercial' ? ['maintenance'=>'Monthly maintenance (₹)'] : ['furnishing_status'=>'Furnishing']) + ($p->transaction_type === 'rent' ? ['security_deposit'=>'Security deposit (₹)'] : []) as $key => $label)
                    @if($p->$key !== null)<tr><th>{{ $label }}</th><td>{{ $key === 'availability_status' || $key === 'furnishing_status' ? ucfirst(str_replace('-', ' ', $p->$key)) : $p->$key }}</td></tr>@endif
                @endforeach
                <tr><th>Parking</th><td>{{ $p->parking ? 'Available' : 'Not available' }}</td></tr>
                @foreach(config("properties.{$p->category}.fields") as $key => [$label, $type])
                    @isset($p->attributes[$key])<tr><th>{{ $label }}</th><td>{{ $type === 'bool' ? ($p->attributes[$key] ? 'Yes' : 'No') : $p->attributes[$key] }}</td></tr>@endisset
                @endforeach
            </table></div>
        </section>
        @if($p->description)<section class="card detail-content"><p class="eyebrow">About this property</p><p>{{ $p->description }}</p></section>@endif
        @if($p->amenities || $p->landmarks)<section class="card detail-content">@if($p->amenities)<p><strong>Amenities</strong><br>{{ $p->amenities }}</p>@endif @if($p->landmarks)<p><strong>Nearby</strong><br>{{ $p->landmarks }}</p>@endif</section>@endif
    </section>
    <aside class="card detail-summary">
        <span class="tag">{{ $p->is_sample ? 'Sample listing' : ucfirst($p->transaction_type).' · '.$p->availability_status }}</span>
        <h1>{{ $p->title }}</h1>
        <p class="lede">{{ $p->property_type }}{{ $p->building_name ? ' · '.$p->building_name : '' }}<br>Tilak Nagar</p>
        <p class="price">{{ $p->priceLabel() }}</p>
        @if($p->is_sample)<p class="results-count">Illustrative listing for exploring the site. Prices, details and photos are examples.</p>@endif
        @auth
            <div class="actions">
                <form method="post" action="{{ route('favourite', $p) }}">@csrf<button class="secondary" type="submit">{{ $fav ? 'Saved · remove from favourites' : 'Save to favourites' }}</button></form>
                <details class="card"><summary class="button" data-track="schedule_visit_clicked" data-property="{{ $p->id }}">Schedule a visit</summary>
                    <form class="form-stack" method="post" action="{{ route('visit', $p) }}">@csrf<label>Preferred date<input type="date" name="preferred_date" required min="{{ today()->toDateString() }}"></label><label>Note (optional)<textarea name="note" placeholder="Anything we should know?"></textarea></label><button type="submit">Request visit</button></form>
                </details>
            </div>
        @else
            <div class="actions"><a class="button" href="{{ route('login') }}">Sign in to save or visit</a><p class="results-count">Your Tilak Nagar property search, all in one place.</p></div>
        @endauth
    </aside>
</div>

<section class="card detail-content">
    <p class="eyebrow">Get in touch</p><h2>Ask us about this property.</h2>
    @if($errors->any())<ul class="error-list">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <form class="form-stack" method="post" action="{{ route('enquiry', $p) }}" data-track-focus>@csrf
        <label>Name<input name="name" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="100"></label>
        <label>Email<input name="email" type="email" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}" required></label>
        <label>Phone (optional)<input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}"></label>
        <label>Message<textarea name="message" required maxlength="1000" placeholder="What would you like to know?">{{ old('message') }}</textarea></label>
        <button type="submit">Send enquiry</button>
    </form>
</section>
@endsection
