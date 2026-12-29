@extends('layouts.site')
@section('content')
<div class="admin-shell">
    <aside class="card admin-menu" aria-label="Administration">
        <span class="eyebrow">Administration</span>
        <a @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif href="{{ route('admin.dashboard') }}">Overview</a>
        <span class="eyebrow">Properties</span>
        <a @if(request()->routeIs('admin.create')) aria-current="page" @endif href="{{ route('admin.create') }}">Add property</a>
        <a @if(request()->routeIs('admin.properties') && request()->route('category') === 'residential') aria-current="page" @endif href="{{ route('admin.properties', 'residential') }}">Residential properties</a>
        <a @if(request()->routeIs('admin.properties') && request()->route('category') === 'commercial') aria-current="page" @endif href="{{ route('admin.properties', 'commercial') }}">Commercial properties</a>
        <a @if(request()->routeIs('admin.transfer.*')) aria-current="page" @endif href="{{ route('admin.transfer.form') }}">Import properties</a>
        <span class="eyebrow">Activity</span>
        <a href="{{ route('admin.table', 'clients') }}">Clients</a>
        <a href="{{ route('admin.table', 'visits') }}">Visit requests</a>
        <a href="{{ route('admin.table', 'enquiries') }}">Enquiries</a>
        <a href="{{ route('analytics.index') }}">Visitor analytics</a>
        <a @if(request()->routeIs('admin.consents')) aria-current="page" @endif href="{{ route('admin.consents') }}">Cookie consents</a>
        <a href="{{ route('admin.table', 'notifications') }}">Notifications</a>
    </aside>
    <section class="admin-panel">@yield('admin')</section>
</div>
@endsection
