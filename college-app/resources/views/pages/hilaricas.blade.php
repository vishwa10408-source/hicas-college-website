{{--
    HiLARICAS - the college's intercollegiate cultural fest.
    Every fact comes from config/hilaricas.php (taken from the official website
    https://www.hilaricas.com/ and the official brochure). Nothing is typed here.

    Behaviour (public/js/hilaricas.js, loaded only on this page):
      - the hero plays a short silent cut of the official video (not on phones,
        data-saver or reduced motion; the still photo shows instead)
      - "View details" opens the event in a dialog; without JavaScript the same
        details simply expand inside the card (<details>)
      - category tiles in "Highlights" select the matching filter
    Filters (site.js part 8), scroll reveals (part 10) and counters (part 11) are shared.
--}}
@extends('layouts.public')

@section('title', 'HiLARICAS '.config('hilaricas.edition').' Cultural Fest')
@section('description', 'HiLARICAS, the intercollegiate cultural fest of Hindusthan College of Arts & Science, Coimbatore: all events, rules, team sizes, timings, prizes and past organising teams.')

@push('head')
  <link rel="preload" as="image" href="{{ asset(config('hilaricas.media.hero_poster').'-lg.webp') }}" media="(min-width: 700px)">
  <link rel="preload" as="image" href="{{ asset(config('hilaricas.logo.red_black')) }}">
  <link rel="preload" as="image" href="{{ asset(config('hilaricas.logo.red_white')) }}">
  <script defer src="{{ asset('js/hilaricas.js') }}"></script>
  <script defer src="{{ asset('js/photo-viewer.js') }}"></script>{{-- gallery popup + full-screen viewer --}}
@endpush

@php
    use Illuminate\Support\Carbon;

    $h = config('hilaricas');
    $date = Carbon::parse($h['date'], 'Asia/Kolkata');
    $isPast = $date->copy()->endOfDay()->isPast();
    $events = collect($h['events']);
    $counts = $events->countBy('category');
    $prizeTotal = $events->sum(fn ($e) => array_sum($e['prizes'] ?? []));

    // Indian digit grouping (1,85,000) without needing the intl extension
    $inr = function (int $n): string {
        $digits = (string) $n;
        if (strlen($digits) <= 3) {
            return $digits;
        }
        return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($digits, 0, -3)).','.substr($digits, -3);
    };

    // event image (copied from the official site); falls back to a fest photo if a file is missing
    $fallback = $h['media']['hero_poster'].'-sm.webp';
    $eventImage = function (array $event) use ($fallback) {
        $path = "assets/images/hilaricas/events/{$event['slug']}.webp";
        $file = is_file(public_path($path)) ? $path : $fallback;
        [$w, $hgt] = getimagesize(public_path($file));
        return ['src' => $file, 'w' => $w, 'h' => $hgt];
    };

    $categoryIcons = ['on-stage' => 'music', 'creative' => 'sparkles', 'technical' => 'monitor', 'competitions' => 'trophy'];
@endphp

@section('content')
<div class="hx-page">

  {{-- Brand intro: after the site loader leaves, the official logo is revealed in the
       centre, then fades away into the page (hilaricas.js). Hidden without JavaScript
       and for visitors who prefer reduced motion. --}}
  <div class="hx-intro" hidden aria-hidden="true" data-hx-intro>
    <div class="hx-intro__stage">
      <span class="hx-intro__glow"></span>
      <span class="hx-intro__logo" style="--logo: url('{{ asset($h['logo']['red_black']) }}')">
        <img src="{{ asset($h['logo']['red_black']) }}" alt="" width="{{ $h['logo']['width'] }}" height="{{ $h['logo']['height'] }}">
      </span>
      <span class="hx-intro__line"></span>
      <span class="hx-intro__tag">{{ $h['tagline'] }}</span>
    </div>
  </div>

  {{-- Hero ---------------------------------------------------------------------------------}}
  <section class="hx-hero" aria-labelledby="hx-title">
    <div class="hx-hero__media" aria-hidden="true" data-parallax="0.25">
      <img src="{{ asset($h['media']['hero_poster'].'-sm.webp') }}"
           srcset="{{ asset($h['media']['hero_poster'].'-sm.webp') }} 800w, {{ asset($h['media']['hero_poster'].'-lg.webp') }} 1600w"
           sizes="100vw" alt="" width="1600" height="900" fetchpriority="high">
      <video muted loop playsinline preload="none" data-hx-video
             poster="{{ asset($h['media']['hero_poster'].'-lg.webp') }}">
        <source src="{{ asset($h['media']['hero_video']) }}" type="video/mp4">
      </video>
    </div>
    <div class="hx-hero__glow" aria-hidden="true"></div>

    <div class="container hx-hero__inner">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('events') }}">Events</a></li>
          <li aria-current="page">{{ $h['name'] }}</li>
        </ol>
      </nav>

      <p class="hx-kicker">{{ $h['type'] }} &middot; Hindusthan College of Arts &amp; Science</p>
      <h1 class="hx-title" id="hx-title">
        <img class="hx-title__logo" src="{{ asset($h['logo']['red_white']) }}" alt="{{ $h['name'] }}" width="{{ $h['logo']['width'] }}" height="{{ $h['logo']['height'] }}" fetchpriority="high">
        <span class="hx-title__year">{{ $h['edition'] }}</span>
      </h1>
      <p class="hx-tagline">{{ $h['tagline'] }}</p>

      <ul class="hx-hero__facts">
        <li><x-icon name="calendar" size="17" /> <time datetime="{{ $date->toDateString() }}">{{ $date->format('l, j F Y') }}</time></li>
        <li><x-icon name="clock" size="17" /> Events from {{ $h['start_time'] }}</li>
        <li><x-icon name="map-pin" size="17" /> {{ $h['venue'] }}</li>
      </ul>

      <div class="hx-hero__actions">
        <a class="btn btn--primary" href="#events">Explore the {{ $events->count() }} events <x-icon name="arrow-right" size="18" /></a>
        <a class="btn btn--ghost-light" href="#video">Watch the official video</a>
      </div>

      <p @class(['hx-status', 'is-past' => $isPast])>
        @if ($isPast)
          <span class="hx-status__dot"></span> HiLARICAS {{ $h['edition'] }} was held on {{ $date->format('j F Y') }}. Registration for this edition has closed.
        @else
          <span class="hx-status__dot"></span> Upcoming &middot; {{ $h['registration']['fee'] }} registration
        @endif
      </p>
    </div>

    <a class="hx-scroll" href="#about"><span class="hx-scroll__mouse" aria-hidden="true"></span><span class="sr-only">Scroll to </span>About the fest</a>
  </section>

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#highlights">Highlights</a></li>
        <li><a href="#events">Events</a></li>
        <li><a href="#rules">Rules &amp; registration</a></li>
        <li><a href="#video">Video</a></li>
        <li><a href="#teams">Organising teams</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
  </nav>

  {{-- About ----------------------------------------------------------------------------------}}
  <section class="section" id="about" aria-labelledby="about-title">
    {{-- Opening block, as on the official site: the campus photo with the fest's own introduction --}}
    @php
        $logoSmall = '<img class="hx-inline-logo" src="'.e(asset($h['logo']['red_black'])).'" alt="HiLARICAS" width="'.$h['logo']['width'].'" height="'.$h['logo']['height'].'">';
    @endphp
    <div class="container hx-showcase">
      <figure class="photo hx-showcase__photo">
        <img src="{{ asset($h['intro_photo']['src']) }}" alt="{{ $h['intro_photo']['alt'] }}" width="{{ $h['intro_photo']['w'] }}" height="{{ $h['intro_photo']['h'] }}" loading="lazy" decoding="async">
      </figure>
      <div class="hx-showcase__text">
        <p class="hx-showcase__logo"><img src="{{ asset($h['logo']['red_black']) }}" alt="HiLARICAS" width="{{ $h['logo']['width'] }}" height="{{ $h['logo']['height'] }}" loading="lazy" decoding="async"></p>
        @foreach ($h['intro'] as $paragraph)
          {{-- the text is escaped first; only our own two placeholders become HTML --}}
          <p>{!! str_replace([':college', ':logo'], ['<strong>Hindusthan College of Arts &amp; Science</strong>', $logoSmall], e($paragraph)) !!}</p>
        @endforeach
      </div>
    </div>

    <div class="container split split--top">
      <div class="prose">
        <p class="section-label">About the fest</p>
        <h2 id="about-title">A spectacular cultural extravaganza</h2>
        <p class="lede">{{ $h['welcome'] }}</p>
        @foreach ($h['about'] as $paragraph)
          <p>{{ $paragraph }}</p>
        @endforeach
        <p>The official website describes HiLARICAS as the flagship cultural festival of the college, celebrating {{ $h['legacy_years'] }} years of legacy, with:</p>
        <ul class="chip-list" aria-label="What the fest includes">
          @foreach ($h['includes'] as $item)
            <li class="chip">{{ $item }}</li>
          @endforeach
        </ul>
      </div>

      <div class="hx-about-side">
        <aside class="hx-facts" aria-label="HiLARICAS {{ $h['edition'] }} at a glance">
          <h3>HiLARICAS {{ $h['edition'] }} at a glance</h3>
          <dl>
            <div><dt><x-icon name="calendar" size="18" /> Date</dt><dd>{{ $date->format('l, j F Y') }}</dd></div>
            <div><dt><x-icon name="clock" size="18" /> Timing</dt><dd>Registration from {{ $h['registration_time'] }}, events from {{ $h['start_time'] }}</dd></div>
            <div><dt><x-icon name="map-pin" size="18" /> Venue</dt><dd>{{ $h['venue'] }}</dd></div>
            <div><dt><x-icon name="file-text" size="18" /> Registration</dt><dd>{{ $h['registration']['fee'] }}</dd></div>
          </dl>
        </aside>
        <div class="hx-people" role="group" aria-labelledby="hx-organisers-title">
          <p class="section-label" id="hx-organisers-title">Organisers</p>
          @foreach ($h['organisers'] as $person)
            @php
              [$position, $place] = array_pad(explode(', ', $person['title'], 2), 2, null);
            @endphp
            <article class="card hx-person">
              @isset($person['photo'])
                <img class="hx-person__photo" src="{{ asset($person['photo']) }}" width="{{ $person['size'] }}" height="{{ $person['size'] }}" alt="{{ $person['name'] }}, {{ $person['role'] }} of HiLARICAS" loading="lazy" decoding="async">
              @else
                <span class="card__icon"><x-icon name="{{ $person['role'] === 'Patron' ? 'award' : 'user' }}" size="24" /></span>
              @endisset
              <div class="hx-person__body">
                <h3>{{ $person['role'] }}</h3>
                <p class="hx-person__name">{{ $person['name'] }}</p>
                <p class="hx-person__position">{{ $position }}</p>
                @if ($place)<p class="hx-person__place">{{ $place }}</p>@endif
                @isset($person['note'])<p class="hx-person__note">{{ $person['note'] }}</p>@endisset
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- Highlights -------------------------------------------------------------------------------}}
  <section class="hx-band" id="highlights" aria-labelledby="hx-highlights-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Festival highlights</p>
        <h2 id="hx-highlights-title">One day, {{ $events->count() }} events, one stage for talent</h2>
      </div>

      <ul class="hx-stats">
        <li data-counter><strong>{{ $events->count() }}</strong><span>Events, from group dance to web designing</span></li>
        <li data-counter><strong>₹{{ $inr($prizeTotal) }}</strong><span>In cash prizes across all events</span></li>
        <li data-counter><strong>{{ $h['audience'] }}</strong><span>Audience, as shown in the official video</span></li>
        <li data-counter><strong>{{ $h['legacy_years'] }}</strong><span>Years of legacy, says the official website</span></li>
      </ul>

      <ul class="hx-cats">
        @foreach ($h['categories'] as $key => $label)
          @php $inCategory = $events->where('category', $key); @endphp
          <li>
            <a class="hx-cat" href="#events" data-hx-filter="{{ $key }}">
              <span class="hx-cat__icon"><x-icon :name="$categoryIcons[$key] ?? 'star'" size="26" /></span>
              <span class="hx-cat__count">{{ $counts->get($key, 0) }} {{ \Illuminate\Support\Str::plural('event', $counts->get($key, 0)) }}</span>
              <strong>{{ $label }}</strong>
              <span class="hx-cat__list">{{ $inCategory->map(fn ($e) => $e['english'] ?? $e['name'])->join(', ') }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Events --------------------------------------------------------------------------------------}}
  <section class="section section--grey" id="events" aria-labelledby="events-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Events &amp; rules</p>
          <h2 id="events-title">All {{ $events->count() }} events of HiLARICAS {{ $h['edition'] }}</h2>
          <p class="lede">Event codes, timings, team sizes, rules and prizes as published in the official brochure. Select an event for its full details.</p>
        </div>
      </div>

      {{-- shown only when JavaScript runs (site.js part 8); without it every event is listed --}}
      <div class="hx-filters" data-filter-bar="hx" hidden>
        <div class="hx-filters__bar" role="group" aria-label="Filter events by category">
          <button type="button" data-filter="all" aria-pressed="true">All Events <span>{{ $events->count() }}</span></button>
          @foreach ($h['categories'] as $key => $label)
            <button type="button" data-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $counts->get($key, 0) }}</span></button>
          @endforeach
        </div>
        <p class="hx-filters__status" aria-live="polite" data-hx-status></p>
      </div>

      <ul class="hx-grid" data-filter-scope="hx">
        @foreach ($events as $event)
          @php
              $img = $eventImage($event);
              $title = $event['name'];
              $short = $event['topic'] ?? ($event['rules'][0] ?? null);
              $catLabel = $h['categories'][$event['category']];
              // the brochure's On-stage / Off-stage, unless it just repeats the category name
              $stage = strcasecmp(str_replace('-', '', $catLabel), str_replace('-', '', $event['stage'])) === 0 ? null : $event['stage'];
          @endphp
          <li class="hx-card" id="event-{{ $event['slug'] }}" data-filter-item data-category="{{ $event['category'] }}">
            <article>
              <div @class(['hx-card__media', 'hx-card__media--contain' => ($event['fit'] ?? 'cover') === 'contain'])>
                <img src="{{ asset($img['src']) }}" alt="{{ $event['english'] ?? $title }}, HiLARICAS {{ $h['edition'] }} event artwork" width="{{ $img['w'] }}" height="{{ $img['h'] }}" loading="lazy" decoding="async" data-fallback="{{ asset($fallback) }}">
                <span class="hx-card__code">{{ $event['code'] }}</span>
              </div>
              <div class="hx-card__body">
                <p class="hx-card__cat"><x-icon :name="$categoryIcons[$event['category']] ?? 'star'" size="14" /> {{ $catLabel }}@if ($stage) &middot; {{ $stage }}@endif</p>
                <h3 @isset($event['lang']) lang="{{ $event['lang'] }}" @endisset>{{ $title }}@isset($event['subtitle'])<small>{{ $event['subtitle'] }}</small>@endisset</h3>
                @isset($event['english'])<p class="hx-card__english">{{ $event['english'] }}</p>@endisset
                @if ($short)
                  <p class="hx-card__desc" @if ($short === $event['topic'] && isset($event['lang'])) lang="{{ $event['lang'] }}" @endif>{{ $short }}</p>
                @endif
                <ul class="hx-card__meta">
                  @if ($event['team'])<li><x-icon name="users" size="16" /> {{ $event['team'] }}</li>@endif
                  @if ($event['duration'])<li><x-icon name="clock" size="16" /> {{ $event['duration'] }}</li>@endif
                  <li><x-icon name="calendar" size="16" /> {{ $event['time'] }}</li>
                </ul>

                <details class="hx-more">
                  <summary>View details <x-icon name="arrow-right" size="16" /></summary>
                  <div class="hx-detail">
                    <dl class="hx-detail__facts">
                      <div><dt>Event code</dt><dd>{{ $event['code'] }}</dd></div>
                      <div><dt>Category</dt><dd>{{ $catLabel }}@if ($stage) ({{ $stage }})@endif</dd></div>
                      <div><dt>Time</dt><dd>{{ $event['time'] }}</dd></div>
                      @if ($event['team'])<div><dt>Team size</dt><dd>{{ $event['team'] }}</dd></div>@endif
                      @if ($event['duration'])<div><dt>Time allotted</dt><dd>{{ $event['duration'] }}</dd></div>@endif
                      @if ($event['topic'])<div><dt>Topic / theme</dt><dd @isset($event['lang']) lang="{{ $event['lang'] }}" @endisset>{{ $event['topic'] }}</dd></div>@endif
                    </dl>
                    @if ($event['rules'])
                      <h4>Rules</h4>
                      <ul class="hx-detail__rules">
                        @foreach ($event['rules'] as $rule)
                          <li>{{ $rule }}</li>
                        @endforeach
                      </ul>
                    @endif
                    @if (! empty($event['prizes']))
                      <h4>Cash prizes</h4>
                      <ol class="hx-detail__prizes">
                        @foreach ($event['prizes'] as $amount)
                          <li><strong>₹{{ $inr($amount) }}</strong></li>
                        @endforeach
                      </ol>
                    @endif
                    <p class="hx-detail__note">The <a href="#rules">general rules</a> apply to every event. Source: official HiLARICAS {{ $h['edition'] }} brochure.</p>
                  </div>
                </details>
              </div>
            </article>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Rules & registration ---------------------------------------------------------------------------}}
  <section class="section" id="rules" aria-labelledby="rules-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">Rules &amp; regulations</p>
        <h2 id="rules-title">General rules for every participant</h2>
        <ol class="hx-rules">
          @foreach ($h['general_rules'] as $rule)
            <li>{{ $rule }}</li>
          @endforeach
        </ol>
      </div>

      <aside class="hx-register" aria-labelledby="register-title">
        <span class="card__icon"><x-icon name="file-text" size="24" /></span>
        <h3 id="register-title">Registration</h3>
        <p class="hx-register__fee"><strong>{{ $h['registration']['fee'] }}</strong> registration for every event</p>
        <ul class="check-list check-list--flush">
          @foreach ($h['registration']['notes'] as $note)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $note }}</div></li>
          @endforeach
        </ul>
        @if ($isPast)
          <p class="hx-register__closed"><x-icon name="clock" size="16" /> Registration for HiLARICAS {{ $h['edition'] }} has closed. Details of the next edition will appear on the official website.</p>
        @endif
        <div class="hx-register__actions">
          <a class="btn btn--primary" href="{{ $h['links']['brochure'] }}" target="_blank" rel="noopener"><x-icon name="download" size="18" /> {{ $h['edition'] }} brochure (PDF)</a>
          <a class="btn btn--ghost" href="{{ $h['links']['website'] }}" target="_blank" rel="noopener">Official website <x-icon name="arrow-up-right" size="16" /></a>
        </div>
      </aside>
    </div>
  </section>

  {{-- Video -------------------------------------------------------------------------------------------}}
  <section class="hx-video-section" id="video" aria-labelledby="video-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Official video</p>
        <h2 id="video-title">Feel the energy of HiLARICAS</h2>
        <p class="lede">The official promo video of the fest, from the HiLARICAS website.</p>
      </div>
      <figure class="hx-video">
        <video controls preload="none" playsinline width="960" height="540"
               poster="{{ asset($h['media']['video_poster'].'-lg.webp') }}">
          <source src="{{ asset($h['media']['video']) }}" type="video/mp4">
          <a href="{{ asset($h['media']['video']) }}">Download the HiLARICAS video (MP4)</a>
        </video>
      </figure>
    </div>
  </section>

  {{-- Organising teams ---------------------------------------------------------------------------------}}
  <section class="section" id="teams" aria-labelledby="teams-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Past editions</p>
        <h2 id="teams-title">The student teams behind HiLARICAS</h2>
        <p class="lede">Organising committees and student chairmen of each edition, as listed on the official website. Select a photo to enlarge it.</p>
      </div>
      <ul class="hx-teams" data-gallery>
        @foreach ($h['teams'] as $team)
          @php [$tw, $th] = getimagesize(public_path($team['photo'].'-sm.webp')); @endphp
          <li class="hx-team">
            <button type="button" class="hx-team__photo" data-full="{{ asset($team['photo'].'-lg.webp') }}" data-caption="HiLARICAS {{ $team['year'] }} organising team">
              <img src="{{ asset($team['photo'].'-sm.webp') }}" alt="HiLARICAS {{ $team['year'] }} student organising team" width="{{ $tw }}" height="{{ $th }}" loading="lazy" decoding="async">
              <span class="hx-team__year">{{ $team['year'] }}</span>
            </button>
            <div class="hx-team__body">
              <h3>HiLARICAS {{ $team['year'] }}</h3>
              @if ($team['chairmen'])
                <p><span>Student {{ \Illuminate\Support\Str::plural('chairman', count($team['chairmen'])) }}:</span> {{ implode(' · ', $team['chairmen']) }}</p>
              @else
                <p><span>Organising committee</span></p>
              @endif
            </div>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Contact ------------------------------------------------------------------------------------------}}
  <section class="section section--grey" id="contact" aria-labelledby="hx-contact-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Contact</p>
        <h2 id="hx-contact-title">Get in touch with Team HiLARICAS</h2>
      </div>
      <ul class="hx-links">
        <li><a class="contact-card" href="mailto:{{ $h['email'] }}"><span class="contact-card__icon hx-app hx-app--gmail"><svg width="26" height="20" viewBox="52 42 88 66" aria-hidden="true" focusable="false"><path fill="#4285f4" d="M58 108h14V74L52 59v43c0 3.32 2.69 6 6 6"/><path fill="#34a853" d="M120 108h14c3.32 0 6-2.69 6-6V59l-20 15"/><path fill="#fbbc04" d="M120 48v26l20-15v-8c0-7.42-8.47-11.65-14.4-7.2"/><path fill="#ea4335" d="M72 74V48l24 18 24-18v26L96 92"/><path fill="#c5221f" d="M52 51v8l20 15V48l-5.6-4.2c-5.94-4.45-14.4-.22-14.4 7.2"/></svg></span><div><strong>Email</strong>{{ $h['email'] }}</div></a></li>
        <li><a class="contact-card" href="{{ $h['links']['website'] }}" target="_blank" rel="noopener"><span class="contact-card__icon"><x-icon name="globe" size="22" /></span><div><strong>Website</strong>hilaricas.com</div></a></li>
        <li><a class="contact-card" href="{{ $h['links']['instagram'] }}" target="_blank" rel="noopener"><span class="contact-card__icon hx-app hx-app--instagram"><x-icon name="instagram" size="24" /></span><div><strong>Instagram</strong>@hilaricasofficial</div></a></li>
        <li><a class="contact-card" href="{{ $h['links']['telegram'] }}" target="_blank" rel="noopener"><span class="contact-card__icon hx-app hx-app--telegram"><svg width="48" height="48" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="12" fill="#26a5e4"/><path fill="#fff" d="M16.906 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg></span><div><strong>Telegram</strong>t.me/hilaricas</div></a></li>
      </ul>
      <p class="hx-source">Source: the official <a href="{{ $h['links']['website'] }}" target="_blank" rel="noopener">HiLARICAS website</a> and the {{ $h['edition'] }} brochure.</p>
    </div>
  </section>

  {{-- Event details dialog, filled from a card by hilaricas.js --}}
  <dialog class="hx-modal" aria-labelledby="hx-modal-title" data-hx-modal>
    <div class="hx-modal__panel">
      <button type="button" class="hx-modal__close" data-hx-close aria-label="Close event details"><x-icon name="x" size="20" /></button>
      <div class="hx-modal__media"><img alt="" data-hx-modal-img></div>
      <div class="hx-modal__body">
        <p class="hx-card__cat" data-hx-modal-cat></p>
        <h2 id="hx-modal-title" data-hx-modal-title></h2>
        <div data-hx-modal-content></div>
      </div>
    </div>
  </dialog>

  {{-- HiLARICAS photo gallery: floating button + popup (HiLARICAS photos only, config/gallery.php 'hilaricas') --}}
  @include('partials.photo-popup', [
      'id' => 'hx-gallery',
      'event' => 'HiLARICAS',
      'photos' => config('gallery.hilaricas', []),
      'logo' => ['src' => $h['logo']['red_black'], 'w' => $h['logo']['width'], 'h' => $h['logo']['height']],
      'source' => ['label' => 'hilaricas.com', 'url' => $h['links']['website']],
  ])
  @include('partials.photo-viewer')

</div>
@endsection
