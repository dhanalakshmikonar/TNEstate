@extends('layouts.site')
@section('title', 'My account | Tilak Nagar Realty')
@section('content')
<p class="eyebrow">Your collection</p><h1 class="page-heading">My account.</h1><p class="lede">Keep your Tilak Nagar property search together.</p><a class="text-link" href="{{ route('profile.edit') }}">Manage profile settings ↗</a>
<div class="category-grid" style="margin-top:28px">
    @foreach(['Visit requests' => $visits, 'Favourites' => $favs, 'Enquiries' => $enqs] as $heading => $rows)
        <section class="card"><div class="section-head" style="margin:0 0 14px"><h2>{{ $heading }}</h2><span class="tag">{{ $rows->count() }}</span></div>
            @forelse($rows as $row)
                <div style="padding:13px 0;border-top:1px solid var(--line)"><a class="text-link" href="{{ route('property', $row->pid) }}">{{ $row->title }}</a>
                    <p class="results-count">{{ $row->preferred_date ?? (isset($row->created_at) ? \Illuminate\Support\Carbon::parse($row->created_at)->format('M j, Y') : '') }} @if(isset($row->status)) · {{ ucfirst($row->status) }} @endif</p></div>
            @empty<p class="results-count">Nothing here yet. Saved homes and requests will appear here.</p>@endforelse
        </section>
    @endforeach
</div>
@endsection
