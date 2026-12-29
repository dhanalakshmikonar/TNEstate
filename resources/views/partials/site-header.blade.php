<header class="site-header">
    <div class="site-header-inner">
        <a class="site-brand" href="{{ route('home') }}">
            @include('partials.brand-logo')
        </a>
        <button class="site-menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">Menu <span aria-hidden="true">☰</span></button>
        <nav id="site-navigation" class="site-navigation" aria-label="Main navigation">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <details class="site-dropdown">
                <summary @if(request()->routeIs('listing', 'property', 'compare')) class="active" @endif>Properties <span aria-hidden="true">⌄</span></summary>
                <div class="site-dropdown-panel">
                    <div><span>Residential</span><a href="{{ route('listing', ['residential', 'buy']) }}">Homes for sale</a><a href="{{ route('listing', ['residential', 'rent']) }}">Homes for rent</a></div>
                    <div><span>Commercial</span><a href="{{ route('listing', ['commercial', 'buy']) }}">Spaces for sale</a><a href="{{ route('listing', ['commercial', 'rent']) }}">Spaces for rent</a></div>
                </div>
            </details>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
            <div class="site-nav-account">
                @auth
                    <a href="{{ route('account') }}">My account</a>
                    @can('view-analytics')<a href="{{ route('admin.dashboard') }}">Admin</a>@endcan
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="site-nav-button" type="submit">Log out</button></form>
                @else
                    <a href="{{ route('login') }}">Sign in</a><a class="site-nav-button" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
<script>
(() => {
    const toggle = document.querySelector('.site-menu-toggle');
    const nav = document.getElementById('site-navigation');
    const dropdown = nav.querySelector('.site-dropdown');
    const closeMenu = () => { toggle.setAttribute('aria-expanded', 'false'); nav.classList.remove('is-open'); dropdown.open = false; };
    toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        toggle.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        if (!open) dropdown.open = false;
    });
    document.addEventListener('click', (event) => { if (!event.target.closest('.site-header')) closeMenu(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
})();
</script>
