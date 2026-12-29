@extends('layouts.site')
@section('title', 'Compare properties in Tilak Nagar')
@section('content')
<p class="eyebrow">A clearer view</p><h1 class="page-heading">Compare properties.</h1><p class="lede">Look at the details side by side and find the right fit in Tilak Nagar.</p>
@if($ps->isEmpty())
    <div class="card empty-state"><h2>Select a few properties to compare.</h2><a class="button" href="{{ route('listing', ['residential', 'buy']) }}">Explore homes</a></div>
@else
    <div class="card table-wrap" style="margin-top:24px"><table class="facts">
        <tr><th>Property</th>@foreach($ps as $property)<td><a href="{{ route('property', $property) }}"><strong>{{ $property->title }}</strong></a><br><span class="results-count">{{ $property->building_name ?: 'Tilak Nagar' }}</span></td>@endforeach</tr>
        @foreach(['category'=>'Category','property_type'=>'Type','transaction_type'=>'For','carpet_area'=>'Carpet area (sq ft)','built_up_area'=>'Built-up area (sq ft)','floor_number'=>'Floor','availability_status'=>'Availability'] as $key => $label)
            <tr><th>{{ $label }}</th>@foreach($ps as $property)<td>{{ $property->$key === null ? '—' : ($key === 'availability_status' || $key === 'transaction_type' ? ucfirst($property->$key) : $property->$key) }}</td>@endforeach</tr>
        @endforeach
        <tr><th>Price</th>@foreach($ps as $property)<td><strong>{{ $property->priceLabel() }}</strong></td>@endforeach</tr>
        @foreach($ps->flatMap(fn($property) => array_keys(config("properties.{$property->category}.fields")))->unique() as $key)
            <tr><th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>@foreach($ps as $property)<td>{{ isset($property->attributes[$key]) ? (is_bool($property->attributes[$key]) ? ($property->attributes[$key] ? 'Yes' : 'No') : $property->attributes[$key]) : '—' }}</td>@endforeach</tr>
        @endforeach
    </table></div>
@endif
@endsection
