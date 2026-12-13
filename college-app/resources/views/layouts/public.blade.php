{{--
    Public layout: the shared frame for every page of the B.Sc. IT department website.

    A page uses it like this:
        @extends('layouts.public')
        @section('title', 'Faculty')                   → "Faculty | Department of IT, Hindusthan College"
        @section('description', 'One-line summary for search engines')
        @section('content') ...page HTML... @endsection

    Optional:
        @push('head')      extra tags for <head> (e.g. an image preload)

    Files: public/css/site.css (design), public/js/site.js (menu, gallery viewer)
           partials/brand-loader + public/css/loader.css + public/js/loader.js (brand loader - keep its look unchanged)
           public/css/loader-backdrop.css + public/js/loader-backdrop.js (cinematic word behind it)
--}}
@php
    $dept = config('department');
    // @section('title', '...') already HTML-escapes its text; decode it here so the
    // {{ }} below escapes it exactly once (otherwise "&" shows up as "&amp;amp;").
    $pageTitle = trim(html_entity_decode($__env->yieldContent('title'), ENT_QUOTES | ENT_HTML5));
    $fullTitle = $pageTitle !== ''
        ? $pageTitle.' | '.$dept['short_name'].', Hindusthan College'
        : $dept['programme'].' | '.$dept['college'];
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#0b1730">
  <title>{{ $fullTitle }}</title>
  <meta name="description" content="@yield('description', $dept['programme'].' at '.$dept['college'].', '.$dept['city'].'.')">
  <link rel="icon" type="image/png" href="{{ asset('assets/images/trust-logo-favicon.png') }}">

  {{-- Brand loader first, so it can appear before anything else is styled --}}
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
  <link rel="stylesheet" href="{{ asset('css/loader-backdrop.css') }}">{{-- cinematic HINDUSTHAN behind the loader (loader itself unchanged) --}}
  {{-- Loader safety: without JavaScript it is hidden at once; if loader.js ever fails to
       download, it fades away after 10 seconds anyway (normally loader.js removes it long before). --}}
  <noscript><style>.brand-loader { display: none !important; }</style></noscript>
  <style>
    .brand-loader { animation: brand-loader-failsafe 0.45s ease 10s forwards; }
    @keyframes brand-loader-failsafe { to { opacity: 0; visibility: hidden; pointer-events: none; } }
  </style>

  {{-- Font: Lexend for all text (same family as hindusthan.net), self-hosted - see the top of site.css.
       Preloaded so the first paint already uses it. --}}
  <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/lexend/lexend-latin.woff2') }}" crossorigin>

  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
  @stack('head')

  <script defer src="{{ asset('js/site.js') }}"></script>
</head>
<body>
  {{-- Brand loader: in the page itself, so it is on screen from the first paint and no
       content can flash before it. Its two scripts run right here (not deferred), before
       the rest of the page is read; loader.js closes it after 3 s and the full page load. --}}
  @include('partials.brand-loader')
  <script src="{{ asset('js/loader.js') }}"></script>
  <script src="{{ asset('js/loader-backdrop.js') }}"></script>
  <a class="skip-link" href="#main">Skip to main content</a>

  @include('partials.header')

  <main id="main" tabindex="-1">
    @yield('content')
  </main>

  @include('partials.footer')
</body>
</html>
