<x-app-layout>
    <x-slot name="header"><h1 class="account-heading">Welcome back.</h1></x-slot>
    <section class="account-card"><p class="eyebrow">Tilak Nagar collection</p><h2>Continue your property search.</h2><p>Browse carefully selected homes and commercial spaces in your neighbourhood.</p><div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px"><a class="button" href="{{ route('listing', ['residential', 'buy']) }}">Explore homes</a><a class="button secondary" href="{{ route('account') }}">View my account</a></div></section>
</x-app-layout>
