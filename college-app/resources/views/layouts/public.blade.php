{{--
    Public layout: the shared frame for every visitor-facing page.

    A page uses it like this:
        @extends('layouts.public', ['hideFooter' => true])   // options are optional
        @section('title', 'Contact Us | Hindusthan College')
        @section('content') ...page HTML... @endsection

    Options a page can pass (all default to false):
        hideFooter      - do not show the site footer (about, academics)
        hideMenuToggle  - do not show the mobile menu button (events, departments)
--}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#0f1a2e">
  <title>@yield('title', 'Hindusthan College')</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/trust-logo-favicon.png') }}">
  {{-- Page-specific stylesheets. Loaded BEFORE style.css so the cascade order matches the original site. --}}
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/enhancements.css') }}">
  <script defer src="{{ asset('js/data.js') }}"></script>
  <script defer src="{{ asset('js/script.js') }}"></script>
</head>
<body>
  {{-- Images this page wants the browser to start downloading early. --}}
  @stack('preloads')

  @include('partials.header')

  @yield('content')

  @unless ($hideFooter ?? false)
    @include('partials.footer')
  @endunless
</body>
</html>
