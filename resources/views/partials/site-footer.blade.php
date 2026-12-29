<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-intro"><a class="site-brand footer-brand" href="{{ route('home') }}">@include('partials.brand-logo')</a><p>Homes and business spaces in Tilak Nagar, brought together in one place.</p></div>
        <div class="site-footer-links"><h2>Explore</h2><a href="{{ route('listing', ['residential', 'buy']) }}">Residential sale</a><a href="{{ route('listing', ['residential', 'rent']) }}">Residential rent</a><a href="{{ route('listing', ['commercial', 'buy']) }}">Commercial sale</a><a href="{{ route('listing', ['commercial', 'rent']) }}">Commercial rent</a></div>
        <div class="site-footer-links"><h2>Tilak Nagar Realty</h2><a href="{{ route('about') }}">About us</a><a href="{{ route('contact') }}">Contact</a><a href="{{ auth()->check() ? route('account') : route('login') }}">My account</a><button id="cc-open" class="footer-cookie" type="button">Cookie settings</button></div>
    </div>
    <div class="site-footer-bottom"><span>© {{ now()->year }} Tilak Nagar Realty</span><span>Property discovery in Tilak Nagar</span></div>
</footer>
