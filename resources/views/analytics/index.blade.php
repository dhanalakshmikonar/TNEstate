@extends('layouts.site')
@section('title', 'Visitor analytics | Tilak Nagar Realty')
@section('content')
<p class="eyebrow">Private admin area</p><h1 class="page-heading">Visitor activity.</h1><p class="lede">A focused view of how people explore Tilak Nagar properties.</p>
<form class="card filter-panel" method="get" style="margin-top:22px">
    <label class="field">Period<select name="range">@foreach(['today'=>'Today','yesterday'=>'Yesterday','7'=>'Last 7 days','30'=>'Last 30 days','custom'=>'Custom range'] as $key => $label)<option value="{{ $key }}" @selected(request('range', '7') === $key)>{{ $label }}</option>@endforeach</select></label>
    <label class="field">From<input type="date" name="from" value="{{ request('from') }}"></label><label class="field">To<input type="date" name="to" value="{{ request('to') }}"></label>
    <label class="field">Interest<select name="level"><option value="">All levels</option>@foreach(['Browsing','Interested','High Intent','Converted'] as $level)<option value="{{ $level }}" @selected(request('level') === $level)>{{ $level }}</option>@endforeach</select></label><button type="submit">Apply</button>
</form>
<section class="grid" aria-label="Visitor summary">
    @foreach($stats as $label => $value)<article class="card"><p class="eyebrow">{{ $label }}</p><strong style="font-size:30px;letter-spacing:-.04em">{{ $value }}</strong></article>@endforeach
</section>
<section class="card detail-content" aria-labelledby="daily-visitors"><p class="eyebrow">Visitor trend</p><h2 id="daily-visitors">Daily visitors</h2>
    @php($maxVisitors = max(1, (int) ($daily->max() ?? 0)))
    <div class="chart-bars" role="img" aria-label="Daily unique visitor counts">
        @forelse($daily as $date => $count)<div class="chart-column" title="{{ $date }}: {{ $count }} visitors"><span style="height:{{ max(3, (int) round(100 * $count / $maxVisitors)) }}%"></span><small>{{ \Illuminate\Support\Carbon::parse($date)->format('M j') }}</small></div>@empty<p class="results-count">No visitor data for this period.</p>@endforelse
    </div>
</section>
<section id="performance" class="detail-content"><div class="section-head"><div><p class="eyebrow">Local inventory</p><h2>Property performance</h2></div></div>
    <div class="card table-wrap"><table><thead><tr>@foreach(['Property','Views','Unique','Returning','Favourites','Gallery','Visit clicks','Bookings','Enquiries','Last activity'] as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead><tbody>
        @forelse($properties as $property)<tr><td><a href="{{ request()->fullUrlWithQuery(['property' => $property->id]) }}">{{ $property->title }}</a></td>@foreach(['views','uniques','returning','favourites','gallery','clicks','bookings','enquiries','last_viewed'] as $field)<td>{{ $property->$field }}</td>@endforeach</tr>@empty<tr><td colspan="10" class="empty-state">No property activity for these filters.</td></tr>@endforelse
    </tbody></table></div>
</section>
<section class="detail-content"><div class="section-head"><div><p class="eyebrow">Recent activity</p><h2>Visitors</h2></div></div>
    <div class="grid">@forelse($visitors as $visitor)<a class="card" href="{{ route('analytics.show', $visitor->visitor_id) }}"><span class="tag">{{ $visitor->level }}</span><h3>Visitor {{ 10000 + $visitor->visitor_id }}</h3><p class="results-count">Last active {{ $visitor->last }} UTC</p></a>@empty<p class="results-count">No visitor activity for these filters.</p>@endforelse</div>
</section>
<section class="detail-content"><div class="section-head"><div><p class="eyebrow">Updates</p><h2>Notifications</h2></div></div>
    <div class="grid">@forelse($notes as $note)<article class="card"><p>{{ $note->message }}</p><p class="results-count">{{ $note->created_at }} UTC</p><div class="hero-actions">@if($note->visitor_id)<a class="text-link" href="{{ route('analytics.show', $note->visitor_id) }}">View visitor</a>@endif<form method="post" action="{{ route('analytics.read', $note->id) }}">@csrf<button class="secondary" type="submit">Mark read</button></form></div></article>@empty<p class="results-count">No new notifications.</p>@endforelse</div>
</section>
@endsection
