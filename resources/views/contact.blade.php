@extends('layouts.site')
@section('title', 'Contact | Tilak Nagar Realty')
@section('content')
<p class="eyebrow">Get in touch</p><h1 class="page-heading">Contact our team.</h1>
<p class="lede">Tell us what you are looking for in Tilak Nagar. We will review your enquiry and get in touch.</p>
<div class="detail-grid" style="margin-top:24px">
    <form class="card form-stack" method="post" action="{{ route('contact.send') }}" data-track-focus>
        @csrf
        @if($errors->any())<ul class="error-list">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <label>Your name<input name="name" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="100"></label>
        <label>Email address<input name="email" type="email" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="150"></label>
        <label>Phone (optional)<input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="20"></label>
        <label>Message<textarea name="message" placeholder="Tell us about your property requirements" required maxlength="1000">{{ old('message') }}</textarea></label>
        <div><button type="submit">Send enquiry</button></div>
    </form>
    <aside class="card"><p class="eyebrow">Looking at a property?</p><h2>Enquire from its listing.</h2><p class="lede">Open a property to send a question with its details attached or request a visit from your account.</p><a class="button secondary" href="{{ route('listing', ['residential', 'buy']) }}">Browse properties</a></aside>
</div>
@endsection
