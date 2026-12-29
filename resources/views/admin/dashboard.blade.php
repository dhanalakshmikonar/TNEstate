@extends('admin.layout')
@section('admin')
<p class="eyebrow">Tilak Nagar Realty</p><h1 class="page-heading">Overview.</h1><p class="lede">A quick view of your local property collection.</p>
<div class="grid" style="margin-top:24px">
    @foreach($n as $label => $value)
        <article class="card"><p class="eyebrow">{{ $label }}</p><strong style="font-size:36px;letter-spacing:-.05em">{{ number_format($value) }}</strong></article>
    @endforeach
</div>
<div class="section-head"><div><h2>Manage your listings</h2><p>Keep every listing current and complete.</p></div></div>
<div class="category-grid"><a class="card" href="{{ route('admin.properties', 'residential') }}"><p class="eyebrow">Residential</p><h3>Manage homes ↗</h3></a><a class="card" href="{{ route('admin.properties', 'commercial') }}"><p class="eyebrow">Commercial</p><h3>Manage business spaces ↗</h3></a></div>
@endsection
