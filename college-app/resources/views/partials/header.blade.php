{{--
    Site header + main navigation, shared by every public page.
    The link for the current page is highlighted automatically using the route name.
--}}
@php
    $isHome = request()->routeIs('home');

    // Simple text links in the menu: route name => label
    $menuLinks = [
        'about' => 'About',
        'academics' => 'Academics',
        'departments' => 'Departments',
        'college-life' => 'College Life',
    ];
@endphp
<header class="site-header {{ $isHome ? '' : 'scrolled' }}">
  <nav class="navbar">
    <a class="brand" href="{{ route('home') }}">
      @if ($isHome)
        <img src="{{ asset('assets/images/hindusthan_logo.png') }}" alt="Hindusthan College" class="college-logo"/>
      @else
        <img src="{{ asset('assets/images/trust-logo-favicon.png') }}" alt="Hindusthan Trust" class="college-logo trust-logo"/>
      @endif
    </a>

    @unless ($hideMenuToggle ?? false)
      <button class="menu-toggle" aria-label="Menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu" aria-hidden="true">
          <path d="M4 5h16"></path>
          <path d="M4 12h16"></path>
          <path d="M4 19h16"></path>
        </svg>
      </button>
    @endunless

    <div class="nav-links ">
      <a aria-label="Home" @class(['home-link', 'active' => $isHome]) @if ($isHome) aria-current="page" @endif href="{{ route('home') }}">
        Home
      </a>

      @foreach ($menuLinks as $routeName => $label)
        <a @class(['active' => request()->routeIs($routeName)]) @if (request()->routeIs($routeName)) aria-current="page" @endif href="{{ route($routeName) }}">{{ $label }}</a>
      @endforeach

      {{-- script.js builds the Gallery dropdown menu when this button is clicked --}}
      <div class="nav-dropdown">
        <button class="nav-dropdown-trigger" aria-expanded="false" aria-haspopup="true">Gallery</button>
      </div>

      <a aria-label="Search" @class(['active' => request()->routeIs('search')]) @if (request()->routeIs('search')) aria-current="page" @endif href="{{ route('search') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search" aria-hidden="true">
          <path d="m21 21-4.34-4.34"></path>
          <circle cx="11" cy="11" r="8"></circle>
        </svg>
      </a>

      <a class="nav-cta" href="https://admission.hindusthan.net/">Admissions <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true">
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path>
        </svg>
      </a>
    </div>
  </nav>
</header>
