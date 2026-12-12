{{--
    Admin panel layout: sidebar + top bar + page content.
    Pages set @section('title') and fill @section('content'); optional
    @section('actions') puts buttons (e.g. "Add new") next to the page title.

    The sidebar lists only sections that exist: the dashboard, then every module
    registered in App\Admin\AdminPanel (grouped), so there are never links to unfinished pages.
--}}
@php
    $nav = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
    ];
    $groups = \App\Admin\AdminPanel::navigation();
    $account = [
        ['route' => 'admin.profile.edit', 'match' => 'admin.profile.*', 'label' => 'My profile', 'icon' => 'user'],
    ];
    $dept = config('department');
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title') | Admin | {{ $dept['short_name'] }}</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/trust-logo-favicon.png') }}">
  <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/lexend/lexend-latin.woff2') }}" crossorigin>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <script defer src="{{ asset('js/admin.js') }}"></script>
</head>
<body class="adm">
  <a class="adm-skip" href="#adm-main">Skip to content</a>

  <aside class="adm-side" id="adm-side" data-adm-side>
    <a class="adm-side__brand" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('assets/images/trust-logo-favicon.png') }}" alt="" width="36" height="36">
      <span><strong>Admin panel</strong><small>{{ $dept['short_name'] }}</small></span>
    </a>

    <nav class="adm-side__nav" aria-label="Admin sections">
      <p class="adm-side__label">Manage</p>
      <ul>
        @foreach ($nav as $item)
          @php $active = request()->routeIs($item['match']); @endphp
          <li><a @class(['adm-side__link', 'is-active' => $active]) @if ($active) aria-current="page" @endif href="{{ route($item['route']) }}"><x-icon :name="$item['icon']" size="18" /> {{ $item['label'] }}</a></li>
        @endforeach
      </ul>

      @foreach ($groups as $heading => $links)
        <p class="adm-side__label">{{ $heading }}</p>
        <ul>
          @foreach ($links as $link)
            <li><a @class(['adm-side__link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif href="{{ $link['url'] }}"><x-icon :name="$link['icon']" size="18" /> {{ $link['label'] }}@if (! empty($link['badge']))<span class="adm-side__count">{{ $link['badge'] }}<span class="adm-sr"> unread</span></span>@endif</a></li>
          @endforeach
        </ul>
      @endforeach

      <p class="adm-side__label">Account</p>
      <ul>
        @foreach ($account as $item)
          @php $active = request()->routeIs($item['match']); @endphp
          <li><a @class(['adm-side__link', 'is-active' => $active]) @if ($active) aria-current="page" @endif href="{{ route($item['route']) }}"><x-icon :name="$item['icon']" size="18" /> {{ $item['label'] }}</a></li>
        @endforeach
        <li><a class="adm-side__link" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" size="18" /> View website <x-icon name="arrow-up-right" size="14" class="adm-side__ext" /></a></li>
      </ul>
    </nav>
  </aside>
  <div class="adm-scrim" data-adm-close hidden></div>

  <div class="adm-body">
    <header class="adm-top">
      <button type="button" class="adm-top__menu" aria-controls="adm-side" aria-expanded="false" data-adm-toggle>
        <x-icon name="menu" size="22" /><span class="adm-sr">Open menu</span>
      </button>
      <p class="adm-top__title">@yield('title')</p>
      <div class="adm-top__user">
        <span class="adm-top__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <span class="adm-top__name">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="adm-btn adm-btn--ghost adm-btn--sm"><x-icon name="log-out" size="16" /> Sign out</button>
        </form>
      </div>
    </header>

    <main class="adm-main" id="adm-main">
      <div class="adm-head">
        <h1>@yield('title')</h1>
        @hasSection('actions')
          <div class="adm-head__actions">@yield('actions')</div>
        @endif
      </div>

      @include('admin.partials.flash')

      @yield('content')
    </main>
  </div>
</body>
</html>
