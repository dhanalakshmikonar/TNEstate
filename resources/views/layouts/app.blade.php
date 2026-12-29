<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>{{ config('app.name', 'Tilak Nagar Realty') }}</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>body{margin:0;background:#f5f5f7;color:#1d1d1f;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}.account-main{max-width:1120px;margin:auto;padding:34px 24px 60px}.account-heading{margin:0 0 24px;font-size:34px;letter-spacing:-.05em}.account-card{padding:24px;background:#fff;border:1px solid #e5e5e7;border-radius:20px;box-shadow:0 12px 34px rgba(29,29,31,.05)}.account-nav{position:sticky;top:0;z-index:5;background:rgba(250,250,252,.92);backdrop-filter:blur(18px);border-bottom:1px solid #e5e5e7}.account-nav-inner{max-width:1120px;min-height:58px;margin:auto;padding:0 24px;display:flex;align-items:center;gap:24px}.account-nav a{color:#343438;text-decoration:none;font-size:13px}.account-nav .brand{font-size:15px;font-weight:650;letter-spacing:-.03em}.account-main button,.account-main .button{border:0;border-radius:999px;background:#1d1d1f;color:#fff;padding:11px 18px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center}.account-main .button.secondary{background:#e9e9eb;color:#1d1d1f}.account-main input{border:1px solid #d8d8dc;border-radius:10px;padding:10px}.account-main h2{letter-spacing:-.03em}.account-main .eyebrow{color:#6e6e73;font-size:12px;text-transform:uppercase;letter-spacing:.1em}</style>
@include('partials.brand-icons')
</head>
<body>
<link rel="stylesheet" href="{{ asset('css/site-chrome.css') }}">
@include('partials.site-header')
<main class="account-main">@isset($header)<header class="account-heading">{{ $header }}</header>@endisset{{ $slot }}</main>
@include('partials.site-footer')
@include('partials.consent')
</body></html>
