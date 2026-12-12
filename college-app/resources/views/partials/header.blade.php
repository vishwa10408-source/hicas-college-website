{{--
    Top bar + site header with the main navigation.
    The current page's link is highlighted automatically from the route name.
    The two event pages sit in an "Events" dropdown and less-used pages in a
    "Quick Links" dropdown (each opens on hover, keyboard focus or click).
    On screens narrower than 1280px the links fold into a menu opened by the
    button, with the dropdown pages listed openly (public/js/site.js).
--}}
@php
    $dept = config('department');

    // Main menu: route name => label (order = order on screen)
    $menu = [
        'home' => 'Home',
        'about' => 'About',
        'programme' => 'Academics',
    ];

    // Dropdown pages: route name => [label, icon]
    // Events show the official logo instead (label kept as its alt text);
    // the logos are small copies of hilaricas/logo-red-black and spyder/brand/spyder-wordmark-black
    $events = [
        'hilaricas' => ['Hi LARICAS', null, ['assets/images/nav/hilaricas-logo.webp', 400, 67]],
        'spyder' => ['SPYDER', null, ['assets/images/nav/spyder-logo.webp', 400, 60]],
    ];
    $more = [
        'faculty' => ['Faculty', 'users'],
        'events' => ['Events & Activities', 'calendar'],
        'gallery' => ['Gallery', 'image'],
        'achievements' => ['Achievements', 'trophy'],
        'student-life' => ['Students', 'graduation-cap'],
        'facilities' => ['Labs & Facilities', 'monitor'],
        'careers' => ['Placements & Careers', 'briefcase'],
        'news' => ['News & Resources', 'newspaper'],
        'contact' => ['Contact', 'mail'],
    ];
    // Dropdowns in screen order: menu id => [button label, pages]
    $dropdowns = [
        'nav-events-menu' => ['Events', $events],
        'nav-more-menu' => ['Quick Links', $more],
    ];
@endphp
<div class="topbar">
  <div class="container topbar__inner">
    <p class="topbar__title">
      {{ $dept['name'] }}<span class="topbar__college"> &middot; {{ $dept['college'] }}, {{ $dept['city'] }}</span>
    </p>
    <ul class="topbar__links">
      <li><a href="tel:{{ preg_replace('/[^+\d]/', '', $dept['contact']['phone']) }}"><x-icon name="phone" size="14" /> {{ $dept['contact']['phone'] }}</a></li>
      <li class="topbar__email"><a href="mailto:{{ $dept['contact']['email'] }}"><x-icon name="mail" size="14" /> {{ $dept['contact']['email'] }}</a></li>
      <li><a href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">College website <x-icon name="arrow-up-right" size="13" /></a></li>
    </ul>
  </div>
</div>

<header class="site-header" data-site-header>
  <div class="container site-header__inner">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $dept['name'] }}, {{ $dept['college'] }} - home">
      <img class="brand__logo" src="{{ asset('assets/images/logo-dark.png') }}" alt="Hindusthan Educational Institutions" width="720" height="147">
      <span class="brand__dept" aria-hidden="true">Information<br>Technology</span>
    </a>

    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
      <span class="nav-toggle__open"><x-icon name="menu" size="22" /></span>
      <span class="nav-toggle__close"><x-icon name="x" size="22" /></span>
      <span class="sr-only">Menu</span>
    </button>

    <nav class="primary-nav" id="primary-nav" aria-label="Main navigation" data-nav>
      <ul class="primary-nav__list">
        @foreach ($menu as $routeName => $label)
          <li>
            <a @class(['primary-nav__link', 'is-active' => request()->routeIs($routeName)])
               @if (request()->routeIs($routeName)) aria-current="page" @endif
               href="{{ route($routeName) }}">{{ $label }}</a>
          </li>
        @endforeach
        @foreach ($dropdowns as $menuId => [$buttonLabel, $items])
          <li class="nav-more" data-nav-more>
            <button type="button" @class(['primary-nav__link', 'nav-more__btn', 'is-active' => request()->routeIs(...array_keys($items))]) aria-expanded="false" aria-controls="{{ $menuId }}">
              {{ $buttonLabel }} <x-icon name="chevron-down" size="16" />
            </button>
            <ul @class(['nav-more__menu', 'nav-more__menu--logos' => $menuId === 'nav-events-menu']) id="{{ $menuId }}">
              @foreach ($items as $routeName => $item)
                @php [$label, $icon, $logo] = $item + [2 => null]; @endphp
                <li>
                  <a @class(['nav-more__link', 'nav-more__link--logo' => $logo, 'is-active' => request()->routeIs($routeName)])
                     @if (request()->routeIs($routeName)) aria-current="page" @endif
                     href="{{ route($routeName) }}">@if ($logo)<img src="{{ asset($logo[0]) }}" alt="{{ $label }}" width="{{ $logo[1] }}" height="{{ $logo[2] }}">@else<x-icon :name="$icon" size="18" /> {{ $label }}@endif</a>
                </li>
              @endforeach
            </ul>
          </li>
        @endforeach
      </ul>
      <a class="btn btn--primary btn--sm primary-nav__cta" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">
        Apply now <x-icon name="arrow-up-right" size="16" />
      </a>
    </nav>
  </div>
</header>
