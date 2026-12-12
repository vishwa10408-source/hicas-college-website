{{--
    SPYDER - the department's National Level Technical Symposium, on its own page.
    Facts: config/spyder.php (copied from the official site https://www.itspyder.in/).
    Photos: config/gallery.php ('spyder'). Logos: the official SPYDER wordmark and emblem
    (public/assets/images/spyder/brand/, from itspyder.in).

    Opening: site loader -> SPYDER loader -> page, the same order as HiLARICAS
    (spyder.js part 0; the banner starts its animation when the SPYDER loader hands over).

    Behaviour (public/js/spyder.js, loaded only on this page): the web lines in the
    banner draw themselves, event rules open with an animated panel, and the schedule
    line fills as you scroll. Filters (site.js part 8), reveals (part 10), counters
    (part 11), the countdown (part 9) and the photo viewer are shared.
--}}
@extends('layouts.public')

@section('title', config('spyder.name').' '.config('spyder.edition').' Technical Symposium')
@section('description', 'SPYDER, the National Level Technical Symposium of the Department of IT, Hindusthan College of Arts & Science: events, rules, paper tracks, schedule, prizes, organisers and past editions.')

@push('head')
  <link rel="preload" as="image" href="{{ asset('assets/images/spyder/brand/spyder-emblem-mark-white.webp') }}">
  <link rel="preload" as="image" href="{{ asset('assets/images/spyder/brand/spyder-wordmark-white.webp') }}">
  <script defer src="{{ asset('js/spyder.js') }}"></script>
  <script defer src="{{ asset('js/photo-viewer.js') }}"></script>{{-- gallery popup + full-screen viewer --}}
@endpush


@php
    use Illuminate\Support\Carbon;

    $s = config('spyder');
    $date = Carbon::parse($s['date'], 'Asia/Kolkata');
    $deadline = Carbon::parse($s['registration_deadline'], 'Asia/Kolkata');
    $isPast = $date->copy()->endOfDay()->isPast();
    $registrationOpen = ! $deadline->copy()->endOfDay()->isPast();
    $events = collect($s['events']);
    $kinds = ['technical' => 'Technical', 'non-technical' => 'Non-technical'];
    $kindCounts = $events->countBy('kind');
    $editions = collect(config('gallery.spyder'))->groupBy('year')->sortKeysDesc();
    $organisers = collect($s['organisers'])->flatten(1);
    $brand = 'assets/images/spyder/brand/';
@endphp

@section('content')
<div class="sp-page">

  {{-- SPYDER loader, step 2 of the opening: same order as HiLARICAS
       (site loader -> SPYDER loader -> page). spyder.js part 0 shows it under the site loader,
       plays it when that loader leaves, then fades it into the page. Spider mark = the circle
       of the official emblem, logo = the official wordmark, both used as they are.
       Hidden without JavaScript or with reduced motion. --}}
  <div class="sp-loader" hidden aria-hidden="true" data-sp-loader>
    <div class="sp-loader__stage">
      <div class="sp-loader__mark">
        <span class="sp-loader__ring" aria-hidden="true"></span>
        <span class="sp-loader__ring sp-loader__ring--inner" aria-hidden="true"></span>
        <img class="sp-loader__spider" src="{{ asset('assets/images/spyder/brand/spyder-emblem-mark-white.webp') }}" alt="" width="504" height="460">
      </div>
      <img class="sp-loader__logo" src="{{ asset('assets/images/spyder/brand/spyder-wordmark-white.webp') }}" alt="SPYDER" width="1200" height="179">
      <span class="sp-loader__bar" aria-hidden="true"><span></span></span>
    </div>
  </div>

  {{-- Banner -------------------------------------------------------------------------------}}
  <section class="sp-hero" aria-labelledby="sp-title">
    <div class="sp-hero__photo" aria-hidden="true">
      <img src="{{ asset('assets/images/spyder/spyder-2026-stage-lg.webp') }}" alt="" width="1600" height="1200" fetchpriority="high">
    </div>
    {{-- a spider web drawn in thin lines; spyder.js only starts the drawing --}}
    <svg class="sp-web" viewBox="0 0 600 600" aria-hidden="true">
      <g fill="none" stroke="currentColor" stroke-width="1.2">
        @foreach (range(0, 11) as $i)
          @php $a = deg2rad($i * 30); @endphp
          <line x1="300" y1="300" x2="{{ round(300 + 300 * cos($a), 1) }}" y2="{{ round(300 + 300 * sin($a), 1) }}" pathLength="1" style="--d: {{ $i }}" />
        @endforeach
        @foreach ([60, 110, 165, 225, 290] as $ring => $r)
          @php
            $points = collect(range(0, 12))->map(fn ($i) => round(300 + $r * cos(deg2rad($i * 30)), 1).','.round(300 + $r * sin(deg2rad($i * 30)), 1))->join(' ');
          @endphp
          <polyline points="{{ $points }}" pathLength="1" style="--d: {{ 12 + $ring }}" />
        @endforeach
      </g>
    </svg>
    <img class="sp-hero__spider" src="{{ asset($brand.'spyder-spider-white.webp') }}" alt="" width="520" height="684" aria-hidden="true">

    <div class="container sp-hero__inner">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li aria-current="page">{{ $s['name'] }}</li>
        </ol>
      </nav>
      <p class="sp-kicker">{{ $s['organiser'] }} &middot; Hindusthan College of Arts &amp; Science</p>
      <h1 class="sp-title" id="sp-title">
        <img src="{{ asset($brand.'spyder-wordmark-white.webp') }}" alt="{{ $s['name'] }}" width="1200" height="179">
        <span class="sp-title__edition">{{ $s['edition'] }}</span>
      </h1>
      <p class="sp-tagline">{{ $s['tagline'] }}</p>

      <ul class="sp-hero__facts">
        <li><x-icon name="calendar" size="17" /> <time datetime="{{ $date->toDateString() }}">{{ $date->format('l, j F Y') }}</time></li>
        <li><x-icon name="map-pin" size="17" /> {{ $s['venue'] }}</li>
        <li><x-icon name="trophy" size="17" /> {{ $events->count() }} events</li>
      </ul>

      <div class="countdown sp-countdown" data-countdown="{{ $date->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until the symposium">
        <div><strong>00</strong><span>Days</span></div>
        <div><strong>00</strong><span>Hours</span></div>
        <div><strong>00</strong><span>Min</span></div>
        <div><strong>00</strong><span>Sec</span></div>
      </div>

      <div class="sp-hero__actions">
        <a class="btn btn--primary" href="#events">Explore the events <x-icon name="arrow-right" size="18" /></a>
        @if ($registrationOpen)
          <a class="btn btn--ghost-light" href="{{ $s['registration_url'] }}" target="_blank" rel="noopener">Register now <x-icon name="arrow-up-right" size="18" /></a>
        @elseif ($isPast)
          <a class="btn btn--ghost-light" href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">Get your e-certificate <x-icon name="arrow-up-right" size="18" /></a>
        @endif
      </div>

      <p @class(['sp-status', 'is-past' => $isPast])>
        <span class="sp-status__dot"></span>
        @if ($isPast)
          {{ $s['name'] }} {{ $s['edition'] }} was held on {{ $date->format('j F Y') }}. Thank you to every participant, judge and volunteer.
        @elseif ($registrationOpen)
          Registrations are open until {{ $deadline->format('j F Y') }}.
        @else
          Registrations have closed. See you on {{ $date->format('j F') }}!
        @endif
      </p>
    </div>
  </section>

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#who">Who can take part</a></li>
        <li><a href="#events">Events &amp; rules</a></li>
        <li><a href="#tracks">Paper tracks</a></li>
        <li><a href="#schedule">Schedule</a></li>
        <li><a href="#prizes">Prizes</a></li>
        <li><a href="#organisers">Organisers</a></li>
        <li><a href="#editions">Past editions</a></li>
      </ul>
    </div>
  </nav>

  {{-- About --------------------------------------------------------------------------------}}
  <section class="section" id="about" aria-labelledby="sp-about-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">About {{ $s['name'] }}</p>
        <h2 id="sp-about-title">A national-level stage for student technologists</h2>
        <p class="lede">{{ $s['about'] }}</p>
        <ul class="sp-numbers">
          <li data-counter><strong>{{ $events->count() }}</strong><span>events</span></li>
          <li data-counter><strong>{{ count($s['paper_tracks']) }}</strong><span>paper tracks</span></li>
          <li data-counter><strong>{{ $editions->count() }}</strong><span>editions in our photo archive</span></li>
        </ul>
      </div>
      <div class="sp-emblem">
        <img src="{{ asset($brand.'spyder-emblem-white.webp') }}" alt="The official SPYDER emblem: a spider above the SPYDER wordmark" width="1200" height="689" loading="lazy">
      </div>
    </div>
  </section>

  {{-- Who can take part ---------------------------------------------------------------------}}
  <section class="section section--grey" id="who" aria-labelledby="sp-who-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Who can take part</p>
        <h2 id="sp-who-title">Three kinds of events</h2>
      </div>
      @include('partials.spyder-who-cards')
    </div>
  </section>

  {{-- Events --------------------------------------------------------------------------------}}
  <section class="section" id="events" aria-labelledby="sp-events-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Events &amp; rules</p>
        <h2 id="sp-events-title">{{ $kindCounts->get('technical', 0) }} technical and {{ $kindCounts->get('non-technical', 0) }} non-technical events</h2>
        <p class="lede">Rules as published by the organisers. Open "View rules" on any event.</p>
      </div>

      <div class="sp-filters" data-filter-bar="sp" hidden role="group" aria-label="Filter events">
        <button type="button" data-filter="all" aria-pressed="true">All events <span>{{ $events->count() }}</span></button>
        @foreach ($kinds as $key => $label)
          <button type="button" data-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $kindCounts->get($key, 0) }}</span></button>
        @endforeach
      </div>

      <ul class="sp-grid" data-filter-scope="sp">
        @foreach ($events as $event)
          <li class="sp-card" id="sp-{{ $event['slug'] }}" data-filter-item data-category="{{ $event['kind'] }}">
            <article>
              <div class="sp-card__top">
                <span class="sp-icon"><x-icon :name="$event['icon']" size="24" /></span>
                <span class="sp-card__kind">{{ $kinds[$event['kind']] }}</span>
              </div>
              <h3>{{ $event['name'] }}</h3>
              <p class="sp-card__summary">{{ $event['summary'] }}</p>
              <ul class="sp-card__meta">
                @if ($event['team'])<li><x-icon name="users" size="16" /> {{ $event['team'] }}</li>@endif
                @if ($event['duration'])<li><x-icon name="clock" size="16" /> {{ $event['duration'] }}</li>@endif
              </ul>
              <details class="sp-rules">
                <summary>View rules <x-icon name="chevron-down" size="16" /></summary>
                <div class="sp-rules__body">
                  <ul>
                    @foreach ($event['rules'] as $rule)
                      <li>{{ $rule }}</li>
                    @endforeach
                  </ul>
                </div>
              </details>
            </article>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Paper tracks --------------------------------------------------------------------------}}
  <section class="sp-band" id="tracks" aria-labelledby="sp-tracks-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Paper presentation</p>
        <h2 id="sp-tracks-title">Thematic tracks</h2>
        <p class="lede">Papers for the Paper Presentation event are presented on one of these themes. Submissions: <a href="mailto:{{ $s['submission_email'] }}">{{ $s['submission_email'] }}</a></p>
      </div>
      <ul class="sp-tracks">
        @foreach ($s['paper_tracks'] as $i => $track)
          <li><span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $track }}</li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Schedule -------------------------------------------------------------------------------}}
  <section class="section" id="schedule" aria-labelledby="sp-schedule-title">
    <div class="container sp-schedule-wrap">
      <div class="section-head">
        <p class="section-label">Schedule</p>
        <h2 id="sp-schedule-title">The symposium day</h2>
        <p class="lede">{{ $date->format('l, j F Y') }} &middot; {{ $s['venue'] }}</p>
      </div>
      <ol class="sp-schedule" data-sp-timeline>
        @foreach ($s['schedule'] as $slot)
          <li>
            <span class="sp-schedule__dot"><x-icon :name="$slot['icon']" size="18" /></span>
            <p class="sp-schedule__time">{{ $slot['time'] }}</p>
            <h3>{{ $slot['title'] }}</h3>
            <p>{{ $slot['text'] }}</p>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Prizes ----------------------------------------------------------------------------------}}
  <section class="section section--grey" id="prizes" aria-labelledby="sp-prizes-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Prizes</p>
        <h2 id="sp-prizes-title">What winners take home</h2>
        <p class="lede">Prize amounts are announced by the organisers.</p>
      </div>
      <div class="sp-prizes">
        @foreach ($s['prizes'] as $prize)
          <article class="sp-prize">
            <span class="sp-icon"><x-icon :name="$prize['icon']" size="26" /></span>
            <h3>{{ $prize['title'] }}</h3>
            <ul>
              @foreach ($prize['items'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Organisers -------------------------------------------------------------------------------}}
  <section class="section" id="organisers" aria-labelledby="sp-org-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Organisers</p>
        <h2 id="sp-org-title">The {{ $s['edition'] }} student team</h2>
        <p class="lede">{{ $s['name'] }} is organised every year by UG and PG students of the {{ $s['organiser'] }}.</p>
      </div>
      @if (! empty($s['faculty_coordinators']))
        <ul class="sp-people sp-people--faculty">
          @foreach ($s['faculty_coordinators'] as $person)
            <li><strong>{{ $person['name'] }}</strong><span>{{ $person['role'] }}</span></li>
          @endforeach
        </ul>
      @endif
      <div class="sp-org">
        @foreach ($s['organisers'] as $level => $people)
          <div class="sp-org__group">
            <h3>{{ $level }} organisers</h3>
            <ul class="sp-people">
              @foreach ($people as $person)
                <li><strong>{{ $person['name'] }}</strong><span>{{ $person['class'] }}</span></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
      <p class="sp-note">The SPYDER website, with online registration and e-certificates, was built by department students. <a href="{{ route('student-life') }}#web-team">Meet the web team</a>.</p>
    </div>
  </section>

  {{-- Past editions --------------------------------------------------------------------------------}}
  <section class="sp-band sp-band--photos" id="editions" aria-labelledby="sp-editions-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Past editions</p>
        <h2 id="sp-editions-title">{{ $editions->count() }} editions of {{ $s['name'] }} in pictures</h2>
        <p class="lede">From {{ $editions->keys()->last() }} to {{ $editions->keys()->first() }}. Select a photo to view it full size.</p>
      </div>
      <div class="sp-years">
        @foreach ($editions as $year => $photos)
          <div class="sp-year" data-gallery>
            <h3 class="sp-year__label">{{ $year }}</h3>
            <ul class="sp-year__photos">
              @foreach ($photos as $photo)
                <li>
                  <button type="button" data-full="{{ asset($photo['image']['lg']) }}" data-caption="{{ $photo['caption'] }}">
                    <img src="{{ asset($photo['image']['sm']) }}" alt="{{ $photo['caption'] }}" width="{{ $photo['image']['w'] }}" height="{{ $photo['image']['h'] }}" loading="lazy" decoding="async">
                  </button>
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Contact ------------------------------------------------------------------------------------------}}
  <section class="section" id="contact" aria-labelledby="sp-contact-title">
    <div class="container sp-contact">
      <div>
        <p class="section-label">Contact</p>
        <h2 id="sp-contact-title">Questions about {{ $s['name'] }}?</h2>
      </div>
      <ul class="sp-contact__links">
        <li><a class="contact-card" href="mailto:{{ $s['email'] }}"><span class="contact-card__icon sp-app--gmail"><svg width="26" height="20" viewBox="52 42 88 66" aria-hidden="true" focusable="false"><path fill="#4285f4" d="M58 108h14V74L52 59v43c0 3.32 2.69 6 6 6"/><path fill="#34a853" d="M120 108h14c3.32 0 6-2.69 6-6V59l-20 15"/><path fill="#fbbc04" d="M120 48v26l20-15v-8c0-7.42-8.47-11.65-14.4-7.2"/><path fill="#ea4335" d="M72 74V48l24 18 24-18v26L96 92"/><path fill="#c5221f" d="M52 51v8l20 15V48l-5.6-4.2c-5.94-4.45-14.4-.22-14.4 7.2"/></svg></span><div><strong>Email</strong>{{ $s['email'] }}</div></a></li>
        <li><a class="contact-card" href="{{ $s['website'] }}" target="_blank" rel="noopener"><span class="contact-card__icon"><x-icon name="globe" size="22" /></span><div><strong>Official website</strong>itspyder.in</div></a></li>
      </ul>
    </div>
  </section>

  {{-- SPYDER photo gallery: floating button + popup (SPYDER photos only, config/gallery.php 'spyder') --}}
  @include('partials.photo-popup', [
      'id' => 'sp-gallery',
      'event' => 'SPYDER',
      'photos' => config('gallery.spyder', []),
      'logo' => ['src' => $brand.'spyder-wordmark-black.webp', 'w' => 1200, 'h' => 179],
      'source' => ['label' => 'itspyder.in', 'url' => $s['website']],
  ])
  @include('partials.photo-viewer')

</div>
@endsection
