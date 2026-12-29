<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.brand-icons')
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tilak Nagar Realty') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{min-height:100vh;margin:0;background:radial-gradient(ellipse at 80% 0%,#e4ebe6 0,transparent 38%),#f5f5f7;color:#1d1d1f;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}.guest-shell{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 18px}.guest-brand{margin-bottom:24px;text-align:center}.guest-brand a{color:#1d1d1f;text-decoration:none;font-size:18px;font-weight:650;letter-spacing:-.04em}.guest-brand p{margin:5px 0;color:#6e6e73;font-size:13px}.guest-card{width:min(100%,440px);padding:34px;background:rgba(255,255,255,.9);border:1px solid rgba(0,0,0,.06);border-radius:24px;box-shadow:0 16px 44px rgba(29,29,31,.08)}.guest-card input{width:100%;min-height:44px;border:1px solid #d8d8dc;border-radius:10px;padding:9px 12px}.guest-card button{border-radius:999px;background:#1d1d1f;color:white;min-height:44px}.guest-card a{color:#315c50}.guest-card h1{font-size:28px;letter-spacing:-.05em}.guest-footer{margin-top:22px;color:#6e6e73;font-size:12px}.guest-footer a{color:#1d1d1f}
    </style>
    <link rel="stylesheet" href="{{ asset('css/site-chrome.css') }}">
</head>
<body>
@include('partials.site-header')
<main class="guest-shell" style="min-height:60vh"><header class="guest-brand"><a href="{{ route('home') }}">@include('partials.brand-logo')</a><p>A more considered way to find a place.</p></header><section class="guest-card">{{ $slot }}</section></main>
@include('partials.site-footer')
@include('partials.consent')
</body>
</html>
