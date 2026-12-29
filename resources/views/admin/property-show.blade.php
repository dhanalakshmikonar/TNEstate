@extends('admin.layout')
@section('admin')
<div class="results-head">
    <div><p class="eyebrow">Property record · {{ $p->id }}</p><h1 class="page-heading">{{ $p->title }}</h1></div>
    <a class="button" href="{{ route('admin.edit', $p) }}">Edit property</a>
</div>
<p class="lede">{{ ucfirst($p->category) }} · {{ $p->property_type }} · Tilak Nagar</p>
<div class="hero-actions">
    <a class="text-link" href="{{ route('admin.properties', $p->category) }}">← All {{ $p->category }} properties</a>
    <a class="text-link" href="{{ route('property', $p) }}">View public listing ↗</a>
</div>
@if($p->images)
    <div class="gallery detail-content">@foreach($p->images as $image)<img src="{{ asset('storage/'.$image) }}" alt="Photo of {{ $p->title }}" loading="lazy">@endforeach</div>
@endif
<section class="card detail-content">
    <h2>Listing details</h2>
    <table class="facts">
        <tr><th>Transaction</th><td>{{ ucfirst($p->transaction_type) }}</td></tr>
        <tr><th>Price</th><td>{{ $p->priceLabel() }}</td></tr>
        @foreach(['building_name'=>'Building','carpet_area'=>'Carpet area (sq ft)','built_up_area'=>'Built-up area (sq ft)','floor_number'=>'Floor','availability_status'=>'Availability','furnishing_status'=>'Furnishing','security_deposit'=>'Security deposit (₹)','maintenance'=>'Maintenance (₹)'] as $key => $label)
            @if($p->$key !== null)<tr><th>{{ $label }}</th><td>{{ $p->$key }}</td></tr>@endif
        @endforeach
        <tr><th>Parking</th><td>{{ $p->parking ? 'Yes' : 'No' }}</td></tr>
        <tr><th>Sample listing</th><td>{{ $p->is_sample ? 'Yes' : 'No' }}</td></tr>
        @foreach(config("properties.{$p->category}.fields", []) as $key => [$label, $type])
            @isset($p->attributes[$key])<tr><th>{{ $label }}</th><td>{{ $type === 'bool' ? ($p->attributes[$key] ? 'Yes' : 'No') : $p->attributes[$key] }}</td></tr>@endisset
        @endforeach
    </table>
</section>
@foreach(['description'=>'Description','amenities'=>'Amenities','landmarks'=>'Nearby landmarks'] as $key => $label)
    @if($p->$key)<section class="card detail-content"><h2>{{ $label }}</h2><p>{{ $p->$key }}</p></section>@endif
@endforeach
@endsection
