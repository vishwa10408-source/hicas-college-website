{{--
    SPYDER - the department's National Level Technical Symposium, on its own page.
    Facts: config/spyder.php (copied from the official site https://www.itspyder.in/).
    All wording and the banner photo: config('pages.spyder'), edited in the admin panel (Page text & banners).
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
    $kindCounts = $events->countBy('kind');
    $editions = collect(config('gallery.spyder'))->groupBy('year')->sortKeysDesc();
    $organisers = collect($s['organisers'])->flatten(1);
    $brand = 'assets/images/spyder/brand/';
@endphp

@php
    // all wording: config('pages.spyder'), edited in the admin panel (Page text & banners)
    $tokens = [
        'technical_count' => $kindCounts->get('technical', 0),
        'non_technical_count' => $kindCounts->get('non-technical', 0),
        'track_count' => count($s['paper_tracks']),
        'last_edition' => $editions->keys()->first(),
        'spyder_day_month' => $date->format('j F'),
    ];
    $page = \App\Support\PageContent::for('spyder', $tokens);
    $kinds = ['technical' => $page->plain('events.kind_technical'), 'non-technical' => $page->plain('events.kind_non_technical')];
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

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
      <img src="{{ asset($page->get('banner.image')) }}" alt="" width="1600" height="1200" fetchpriority="high">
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
          <li><a href="{{ route('home') }}">{{ \App\Support\PageContent::for('site')->t('breadcrumb_home') }}</a></li>
          <li aria-current="page">{{ $s['name'] }}</li>
        </ol>
      </nav>
      <p class="sp-kicker">{{ $page->t('banner.kicker') }}</p>
      <h1 class="sp-title" id="sp-title">
        <img src="{{ asset($brand.'spyder-wordmark-white.webp') }}" alt="{{ $s['name'] }}" width="1200" height="179">
        <span class="sp-title__edition">{{ $s['edition'] }}</span>
      </h1>
      <p class="sp-tagline">{{ $s['tagline'] }}</p>

      <ul class="sp-hero__facts">
        <li><x-icon name="calendar" size="17" /> <time datetime="{{ $date->toDateString() }}">{{ $date->format('l, j F Y') }}</time></li>
        <li><x-icon name="map-pin" size="17" /> {{ $s['venue'] }}</li>
        <li><x-icon name="trophy" size="17" /> {{ $page->t('banner.events_fact') }}</li>
      </ul>

      <div class="countdown sp-countdown" data-countdown="{{ $date->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until the symposium">
        @foreach ($page->get('banner.countdown', []) as $unit)
          <div><strong>00</strong><span>{{ $page->format($unit) }}</span></div>
        @endforeach
      </div>

      <div class="sp-hero__actions">
        <a class="btn btn--primary" href="#events">{{ $page->t('banner.explore_button') }} <x-icon name="arrow-right" size="18" /></a>
        @if ($registrationOpen)
          <a class="btn btn--ghost-light" href="{{ $s['registration_url'] }}" target="_blank" rel="noopener">{{ $page->t('banner.register_button') }} <x-icon name="arrow-up-right" size="18" /></a>
        @elseif ($isPast)
          <a class="btn btn--ghost-light" href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">{{ $page->t('banner.certificate_button') }} <x-icon name="arrow-up-right" size="18" /></a>
        @endif
      </div>

      <p @class(['sp-status', 'is-past' => $isPast])>
        <span class="sp-status__dot"></span>
        @if ($isPast)
          {{ $page->t('banner.status_past') }}
        @elseif ($registrationOpen)
          {{ $page->t('banner.status_open') }}
        @else
          {{ $page->t('banner.status_closed') }}
        @endif
      </p>
    </div>
  </section>

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        @foreach (['about', 'who', 'events', 'tracks', 'schedule', 'prizes', 'organisers', 'editions'] as $id)
          <li><a href="#{{ $id }}">{{ $page->t('subnav.'.$id) }}</a></li>
        @endforeach
      </ul>
    </div>
  </nav>

  {{-- About --------------------------------------------------------------------------------}}
  <section class="section" id="about" aria-labelledby="sp-about-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('about.label') }}</p>
        <h2 id="sp-about-title">{{ $page->t('about.title') }}</h2>
        <p class="lede">{{ $s['about'] }}</p>
        <ul class="sp-numbers">
          <li data-counter><strong>{{ $events->count() }}</strong><span>{{ $page->t('about.events_number') }}</span></li>
          <li data-counter><strong>{{ count($s['paper_tracks']) }}</strong><span>{{ $page->t('about.tracks_number') }}</span></li>
          <li data-counter><strong>{{ $editions->count() }}</strong><span>{{ $page->t('about.editions_number') }}</span></li>
        </ul>
      </div>
      <div class="sp-emblem">
        <img src="{{ asset($brand.'spyder-emblem-white.webp') }}" alt="{{ $page->plain('about.emblem_alt') }}" width="1200" height="689" loading="lazy">
      </div>
    </div>
  </section>

  {{-- Who can take part ---------------------------------------------------------------------}}
  <section class="section section--grey" id="who" aria-labelledby="sp-who-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('who.label') }}</p>
        <h2 id="sp-who-title">{{ $page->t('who.title') }}</h2>
      </div>
      @include('partials.spyder-who-cards')
    </div>
  </section>

  {{-- Events --------------------------------------------------------------------------------}}
  <section class="section" id="events" aria-labelledby="sp-events-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('events.label') }}</p>
        <h2 id="sp-events-title">{{ $page->t('events.title') }}</h2>
        <p class="lede">{{ $page->t('events.lede') }}</p>
      </div>

      <div class="sp-filters" data-filter-bar="sp" hidden role="group" aria-label="Filter events">
        <button type="button" data-filter="all" aria-pressed="true">{{ $page->t('events.all_filter') }} <span>{{ $events->count() }}</span></button>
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
                <summary>{{ $page->t('events.rules_button') }} <x-icon name="chevron-down" size="16" /></summary>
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
        <p class="section-label">{{ $page->t('tracks.label') }}</p>
        <h2 id="sp-tracks-title">{{ $page->t('tracks.title') }}</h2>
        <p class="lede">{{ $page->t('tracks.lede') }}</p>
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
        <p class="section-label">{{ $page->t('schedule.label') }}</p>
        <h2 id="sp-schedule-title">{{ $page->t('schedule.title') }}</h2>
        <p class="lede">{{ $page->t('schedule.lede') }}</p>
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
        <p class="section-label">{{ $page->t('prizes.label') }}</p>
        <h2 id="sp-prizes-title">{{ $page->t('prizes.title') }}</h2>
        <p class="lede">{{ $page->t('prizes.lede') }}</p>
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
        <p class="section-label">{{ $page->t('organisers.label') }}</p>
        <h2 id="sp-org-title">{{ $page->t('organisers.title') }}</h2>
        <p class="lede">{{ $page->t('organisers.lede') }}</p>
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
            <h3>{{ \App\Support\PageContent::for('spyder', ['level' => $level] + $tokens)->t('organisers.group_heading') }}</h3>
            <ul class="sp-people">
              @foreach ($people as $person)
                <li><strong>{{ $person['name'] }}</strong><span>{{ $person['class'] }}</span></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
      <p class="sp-note">{{ $page->t('organisers.note') }}</p>
    </div>
  </section>

  {{-- Past editions --------------------------------------------------------------------------------}}
  <section class="sp-band sp-band--photos" id="editions" aria-labelledby="sp-editions-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('editions.label') }}</p>
        <h2 id="sp-editions-title">{{ $page->t('editions.title') }}</h2>
        <p class="lede">{{ $page->t('editions.lede') }}</p>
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
        <p class="section-label">{{ $page->t('contact.label') }}</p>
        <h2 id="sp-contact-title">{{ $page->t('contact.title') }}</h2>
      </div>
      <ul class="sp-contact__links">
        <li><a class="contact-card" href="mailto:{{ $s['email'] }}"><span class="contact-card__icon sp-app--gmail"><svg width="26" height="20" viewBox="52 42 88 66" aria-hidden="true" focusable="false"><path fill="#4285f4" d="M58 108h14V74L52 59v43c0 3.32 2.69 6 6 6"/><path fill="#34a853" d="M120 108h14c3.32 0 6-2.69 6-6V59l-20 15"/><path fill="#fbbc04" d="M120 48v26l20-15v-8c0-7.42-8.47-11.65-14.4-7.2"/><path fill="#ea4335" d="M72 74V48l24 18 24-18v26L96 92"/><path fill="#c5221f" d="M52 51v8l20 15V48l-5.6-4.2c-5.94-4.45-14.4-.22-14.4 7.2"/></svg></span><div><strong>{{ $page->t('contact.email_label') }}</strong>{{ $s['email'] }}</div></a></li>
        <li><a class="contact-card" href="{{ $s['website'] }}" target="_blank" rel="noopener"><span class="contact-card__icon"><x-icon name="globe" size="22" /></span><div><strong>{{ $page->t('contact.website_label') }}</strong>{{ $page->t('contact.website_text') }}</div></a></li>
      </ul>
    </div>
  </section>

  {{-- SPYDER photo gallery: floating button + popup (SPYDER photos only, config/gallery.php 'spyder') --}}
  @include('partials.photo-popup', [
      'id' => 'sp-gallery',
      'event' => $page->plain('gallery_popup.event'),
      'photos' => config('gallery.spyder', []),
      'logo' => ['src' => $brand.'spyder-wordmark-black.webp', 'w' => 1200, 'h' => 179],
      'source' => ['label' => $page->plain('gallery_popup.source_label'), 'url' => $s['website']],
  ])
  @include('partials.photo-viewer')

</div>
@endsection
