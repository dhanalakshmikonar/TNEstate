@extends('layouts.site')
@section('title', 'Visitor activity | Tilak Nagar Realty')
@section('content')
<a class="text-link" href="{{ route('analytics.index') }}">← Back to analytics</a>
<p class="eyebrow" style="margin-top:26px">Visitor profile</p><h1 class="page-heading">Visitor {{ 10000 + $v->id }}.</h1>
<p class="lede">First visit {{ $v->first_seen_at }} UTC · Latest activity {{ $v->last_seen_at }} UTC · {{ $v->total_sessions }} sessions</p>
<div class="grid" style="margin-top:24px">
    @forelse($users as $user)<article class="card"><p class="eyebrow">Linked account</p><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p><p>{{ $user->phone ?: 'No phone provided' }}</p></article>@empty<article class="card"><p class="eyebrow">Account</p><p>Anonymous visitor</p></article>@endforelse
</div>
<section class="detail-content"><p class="eyebrow">Engagement history</p><h2>Activity summary</h2><div class="grid">@foreach($history as $name => $rows)<article class="card"><p class="eyebrow">{{ str_replace('_', ' ', ucfirst($name)) }}</p><strong style="font-size:28px">{{ $rows->count() }}</strong></article>@endforeach</div></section>
<section class="card detail-content"><p class="eyebrow">Chronological record</p><h2>Timeline · UTC</h2><ol class="timeline" start="{{ $timeline->firstItem() }}">@forelse($timeline as $event)<li><time>{{ $event->created_at }}</time><strong>{{ str_replace('_', ' ', $event->event_name) }}</strong><span>{{ $event->title ?? $event->page_url }}</span></li>@empty<li>No activity recorded.</li>@endforelse</ol><div class="pagination">{{ $timeline->links() }}</div></section>
<section class="card detail-content"><p class="eyebrow">Data controls</p><h2>Remove visitor analytics</h2><p class="results-count">This permanently removes this visitor’s analytics profile and activity history.</p><form method="post" action="{{ route('analytics.destroy', $v->id) }}" onsubmit="return confirm('Delete all analytics data for this visitor?')">@csrf @method('DELETE')<button class="secondary" type="submit">Delete analytics data</button></form></section>
@endsection
