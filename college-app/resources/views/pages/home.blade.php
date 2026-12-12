{{--
    Home page of the B.Sc. IT department website.
    Facts come from config/: department.php ($dept), spyder.php, achievements.php, gallery.php, news.php.
    Anything not confirmed is left out; every number is counted from that data.
--}}
@extends('layouts.public')

@php
    use App\Support\PageContent;
    use App\Support\SiteLink;
    use Illuminate\Support\Carbon;

    $page = PageContent::for('home');
    $heroPhotos = $page->get('hero.photos', []);

    $dept = config('department');
    $facts = $dept['programme_facts'];
    $spyder = config('spyder');
    $achievementData = config('achievements');
    $achievements = collect($achievementData['items'])->sortByDesc('date')->values();
    $bySlug = $achievements->keyBy('slug');
    $spyderPhotos = collect(config('gallery.spyder'));
    $editions = $spyderPhotos->pluck('year')->unique()->count();
    $announcements = collect(config('news.announcements'))->sortByDesc('date')->take(5);

    $spyderDate = Carbon::parse($spyder['date'], 'Asia/Kolkata');
    $spyderPast = $spyderDate->copy()->endOfDay()->isPast();

    // department highlights (image cards) and featured gallery photos, picked by slug
    $highlights = $bySlug->only(['best-department-2020', 'sih-2024-finalists', 'jarvis-2025-overall', 'astound-2026-overall', 'visitor-management-system'])
        ->sortBy(fn ($item, $slug) => array_search($slug, ['best-department-2020', 'sih-2024-finalists', 'jarvis-2025-overall', 'astound-2026-overall', 'visitor-management-system']));
    $photoBySlug = fn (string $slug) => $spyderPhotos->first(fn ($p) => str_contains($p['image']['sm'], '/'.$slug.'-sm.'));
    // an entry deleted in the admin panel is simply left out
    $achievementPhoto = fn (string $slug) => $bySlug->has($slug) ? ['caption' => $bySlug[$slug]['title'], 'image' => $bySlug[$slug]['image']] : null;
    $featured = array_values(array_filter([
        $photoBySlug('spyder-2026-stage'),
        $achievementPhoto('jarvis-2025-overall'),
        $achievementPhoto('devfest-2025'),
        $photoBySlug('spyder-2025-group'),
        $photoBySlug('spyder-2019-winners'),
        $achievementPhoto('sih-2024-finalists'),
        $photoBySlug('spyder-2024-stage'),
        $achievementPhoto('adividya-2026-debate'),
    ]));

    // focus areas, journey, activities and career paths: config('pages.home'), edited in the admin panel
    $careerTracks = $page->get('careers.tracks', []);
@endphp

@if (filled($page->get('meta.title')))
  @section('title', $page->plain('meta.title'))
@endif
@section('description', $page->plain('meta.description'))

@push('head')
  @if (filled($heroPhotos[0]['image'] ?? null))
    <link rel="preload" as="image" href="{{ asset($heroPhotos[0]['image']) }}">
  @endif
@endpush

@section('content')

  {{-- Brand intro: full-screen cover - campus photo inside the letters, gold splashes,
       orange cursor trail (site.js) and a scroll-down arrow (styles: site.css "Brand intro") --}}
  <section class="brand-intro" aria-label="{{ $dept['college'] }}" data-cursor-trail>
    <span class="brand-intro__bg" aria-hidden="true"></span>
    <p class="brand-intro__name"><span>{{ $page->t('intro.name') }}</span></p>
    <img class="brand-intro__art" src="{{ asset($page->get('intro.image')) }}"
        {{ PageContent::size($page->get('intro.image')) }} decoding="async" fetchpriority="high"
         alt="{{ $page->plain('intro.alt') }}">
    <p class="brand-intro__sub">{{ $page->t('intro.subtitle') }}</p>
    <a class="brand-intro__scroll" href="#programme-intro" aria-label="{{ $page->plain('intro.scroll_label') }}">
      <x-icon name="chevron-down" size="26" />
    </a>
  </section>

  {{-- Hero ------------------------------------------------------------------}}
  <section class="hero grid-bg" id="programme-intro">
    <div class="container hero__inner">
      <div>
        <h1>{{ $page->t('hero.title') }}</h1>
        <p class="hero__lede">{{ $page->t('hero.lede') }}</p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ route('programme') }}">{{ $page->t('hero.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('hero.apply_button') }} <x-icon name="arrow-up-right" size="18" /></a>
        </div>
        <ul class="hero__meta">
          @foreach ($page->get('hero.meta', []) as $i => $line)
            <li><x-icon :name="['map-pin', 'graduation-cap', 'building'][$i] ?? 'check'" size="16" /> {{ $page->format($line) }}</li>
          @endforeach
        </ul>
      </div>

      <div class="hero__visual">
        <div class="hero-collage">
          @foreach ($heroPhotos as $i => $photo)
            @continue(blank($photo['image'] ?? null))
            <figure><img src="{{ asset($photo['image']) }}" alt="{{ $page->plainText($photo['alt'] ?? '') }}"{{ PageContent::size($photo['image']) }} @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif></figure>
          @endforeach
          <div class="hero-badge">
            <span class="fact__icon"><x-icon name="award" /></span>
            <div><strong>{{ $page->t('hero.badge_title') }}</strong>{{ $page->t('hero.badge_text') }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Key facts --------------------------------------------------------------}}
  <section class="facts" aria-label="Programme at a glance">
    <div class="container">
      <dl class="facts__grid">
        <div class="fact">
          <span class="fact__icon"><x-icon name="graduation-cap" /></span>
          <div><dt class="fact__label">{{ $page->t('facts.programme') }}</dt><dd class="fact__value">{{ $dept['programme'] }}</dd></div>
        </div>
        <div class="fact">
          <span class="fact__icon"><x-icon name="calendar" /></span>
          <div><dt class="fact__label">{{ $page->t('facts.duration') }}</dt><dd class="fact__value">{{ $page->t('facts.duration_value') }}</dd></div>
        </div>
        @if (filled($facts['intake']))
          <div class="fact">
            <span class="fact__icon"><x-icon name="users" /></span>
            <div><dt class="fact__label">{{ $page->t('facts.intake') }}</dt><dd class="fact__value">{{ $facts['intake'] }}</dd></div>
          </div>
        @else
          <div class="fact">
            <span class="fact__icon"><x-icon name="building" /></span>
            <div><dt class="fact__label">{{ $page->t('facts.status') }}</dt><dd class="fact__value">{{ $page->t('facts.status_value') }}</dd></div>
          </div>
        @endif
        <div class="fact">
          <span class="fact__icon"><x-icon name="file-text" /></span>
          <div><dt class="fact__label">{{ $page->t('facts.admissions') }}</dt><dd class="fact__value"><a class="text-link" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('facts.admissions_link') }} <x-icon name="arrow-up-right" size="16" /></a></dd></div>
        </div>
      </dl>
    </div>
  </section>

  {{-- Rankings & recognition: logo cards scrolling right to left (config/rankings.php) --}}
  @include('partials.rankings-marquee')

  {{-- Announcements + SPYDER spotlight -------------------------------------------}}
  <section class="section section--grey" aria-labelledby="news-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('news.label') }}</p>
          <h2 id="news-title">{{ $page->t('news.title') }}</h2>
          <p class="lede">{{ $page->t('news.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('news') }}">{{ $page->t('news.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <div class="board">
        <ul class="notice-list">
          @foreach ($announcements as $notice)
            @include('partials.notice', ['notice' => $notice])
          @endforeach
        </ul>

        <article class="spotlight">
          <div class="spotlight__media">
            <img src="{{ asset($page->get('news.spotlight_image')) }}" alt="{{ $page->plain('news.spotlight_alt') }}"{{ PageContent::size($page->get('news.spotlight_image')) }} loading="lazy">
          </div>
          <div class="spotlight__body">
            <span @class(['status-pill', 'is-past' => $spyderPast, 'is-upcoming' => ! $spyderPast])>{{ $spyderPast ? 'Completed' : 'Upcoming' }}</span>
            <h3>{{ $spyder['name'] }} {{ $spyder['edition'] }}</h3>
            <p>{{ $page->t('news.spotlight_text') }}</p>
            <div class="countdown" data-countdown="{{ $spyderDate->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until SPYDER">
              <div><strong>00</strong><span>Days</span></div>
              <div><strong>00</strong><span>Hours</span></div>
              <div><strong>00</strong><span>Min</span></div>
              <div><strong>00</strong><span>Sec</span></div>
            </div>
            <ul class="meta-list">
              <li><x-icon name="calendar" size="16" /> <span><strong>{{ $spyderDate->format('j F Y') }}</strong></span></li>
              <li><x-icon name="map-pin" size="16" /> <span>{{ $spyder['venue'] }}</span></li>
              <li><x-icon name="trophy" size="16" /> <span>{{ $page->t('news.spotlight_events') }}</span></li>
            </ul>
            <a class="btn btn--primary btn--sm" href="{{ route('events') }}">{{ $page->t('news.spotlight_button') }} <x-icon name="arrow-right" size="16" /></a>
          </div>
        </article>
      </div>
    </div>
  </section>

  {{-- About ------------------------------------------------------------------}}
  <section class="section" aria-labelledby="about-title">
    <div class="container split">
      <div class="stack">
        <figure class="photo">
          <img src="{{ asset($page->get('about.image')) }}" alt="{{ $page->plain('about.alt') }}"{{ PageContent::size($page->get('about.image')) }} loading="lazy">
        </figure>
        <div class="stack__badge">
          <span class="fact__icon"><x-icon name="building" /></span>
          <div><strong>{{ $page->t('about.badge_title') }}</strong><span>{{ $page->t('about.badge_text') }}</span></div>
        </div>
      </div>

      <div class="prose">
        <p class="section-label">{{ $page->t('about.label') }}</p>
        <h2 id="about-title">{{ $page->t('about.title') }}</h2>
        <p class="lede">{{ $page->t('about.lede') }}</p>
        <p>{{ $page->t('about.text') }}</p>
        <ul class="check-list">
          @foreach ($page->get('about.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('about') }}">{{ $page->t('about.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
      </div>
    </div>
  </section>

  {{-- Department in numbers (counted from config) ---------------------------------}}
  {{-- "Our Highlights": white cards with a cap and a certificate in the corners.
       Each number counts up from 0 when the cards scroll into view (site.js part 11, [data-counter]);
       without JavaScript the real number is already in the HTML. The founding year is a date,
       not a count, so it sits under the heading instead of counting up. --}}
  @php
      $highlightStats = [
          ['icon' => 'graduation-cap', 'label' => $page->t('stats.graduates'), 'value' => rtrim($dept['graduates_per_year'], '+'), 'suffix' => '+'],
          ['icon' => 'trophy', 'label' => $page->t('stats.achievements'), 'value' => $achievements->count()],
          ['icon' => 'presentation', 'label' => $page->t('stats.editions'), 'value' => $editions],
          ['icon' => 'briefcase', 'label' => $page->t('stats.recruiters'), 'value' => count($dept['recruiters'])],
      ];
  @endphp
  <section class="stats" aria-labelledby="stats-title">
    <div class="container">
      <div class="stats__head">
        <h2 id="stats-title">{{ $page->t('stats.title') }}</h2>
        <dl class="stats__since"><dt>{{ $page->t('stats.since') }}</dt><dd>{{ $dept['department_founded'] }}</dd></dl>
      </div>
      <ul class="stats__grid">
        @foreach ($highlightStats as $stat)
          <li class="stat" data-counter>
            <span class="stat__icon"><x-icon :name="$stat['icon']" size="44" /></span>
            <dl><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}@isset($stat['suffix'])<span>{{ $stat['suffix'] }}</span>@endisset</dd></dl>
          </li>
        @endforeach
      </ul>
      <p class="stats__note">{{ $page->t('stats.note') }}</p>
    </div>
  </section>

  {{-- Department highlights ------------------------------------------------------------}}
  <section class="section" aria-labelledby="highlights-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('highlights.label') }}</p>
          <h2 id="highlights-title">{{ $page->t('highlights.title') }}</h2>
          <p class="lede">{{ $page->t('highlights.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">{{ $page->t('highlights.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="highlight-grid">
        @foreach ($highlights as $slug => $item)
          <li>
            <a class="hl-card" href="{{ route('achievements') }}#{{ $slug }}">
              <img src="{{ asset($item['image']['sm']) }}" alt="" loading="lazy">
              <div class="hl-card__body">
                <span class="hl-card__tag">{{ Carbon::parse($item['date'])->format('Y') }} &middot; {{ $achievementData['categories'][$item['category']] }}</span>
                <h3>{{ $item['title'] }}</h3>
                <p>{{ $item['result'] }}</p>
              </div>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Focus areas -----------------------------------------------------------}}
  <section class="section section--sky" aria-labelledby="focus-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('focus.label') }}</p>
        <h2 id="focus-title">{{ $page->t('focus.title') }}</h2>
        <p class="lede">{{ $page->t('focus.lede') }}</p>
      </div>
      <div class="grid grid--3">
        @foreach ($page->get('focus.items', []) as $area)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$area['icon']" size="24" /></span>
            <h3>{{ $page->format($area['title']) }}</h3>
            <p>{{ $page->format($area['text']) }}</p>
            <ul class="chip-list" aria-label="Example topics">
              @foreach ($area['tags'] ?? [] as $tag)
                <li class="chip">{{ $tag }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
      <p class="small-note">{{ $page->t('focus.note') }}</p>
    </div>
  </section>

  {{-- SPYDER symposium ----------------------------------------------------------------}}
  <section class="section feature-dark" aria-labelledby="spyder-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('spyder.label') }}</p>
        <h2 id="spyder-title">{{ $page->t('spyder.title') }}</h2>
        <p class="lede">{{ $page->t('spyder.lede') }}</p>
        <ul class="event-chips">
          @foreach ($spyder['events'] as $event)
            <li><x-icon :name="$event['icon']" size="14" /> {{ $event['name'] }}</li>
          @endforeach
        </ul>
        <dl class="fact-row">
          <div><dt>{{ $page->t('spyder.edition') }}</dt><dd>{{ $spyderDate->format('j M Y') }}</dd></div>
          <div><dt>{{ $page->t('spyder.venue') }}</dt><dd>{{ $spyder['venue'] }}</dd></div>
          <div><dt>{{ $page->t('spyder.prizes') }}</dt><dd>{{ $page->t('spyder.prizes_value') }}</dd></div>
        </dl>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ route('events') }}">{{ $page->t('spyder.button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}#spyder">{{ $page->t('spyder.photos_button') }}</a>
        </div>
      </div>
      <div class="photo-stack" data-gallery>
        @foreach (['spyder-2026-ceremony', 'spyder-2024-webteam', 'spyder-2021-address'] as $slug)
          @php $photo = $photoBySlug($slug); @endphp
          @continue(! $photo)
          <figure><x-tile :image="$photo['image']" :caption="$photo['caption']" /></figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Recent achievements ----------------------------------------------------------------}}
  <section class="section" aria-labelledby="recent-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('achievements.label') }}</p>
          <h2 id="recent-title">{{ $page->t('achievements.title') }}</h2>
          <p class="lede">{{ $page->t('achievements.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">{{ $page->t('achievements.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="ach-grid ach-grid--compact" data-gallery>
        @foreach ($achievements->take(6) as $item)
          <x-ach-card :item="$item" :label="$achievementData['categories'][$item['category']]" />
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Three-year journey -----------------------------------------------------}}
  <section class="section section--grey" aria-labelledby="journey-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('journey.label') }}</p>
        <h2 id="journey-title">{{ $page->t('journey.title') }}</h2>
        <p class="lede">{{ $page->t('journey.lede') }}</p>
      </div>
      <ol class="journey">
        @foreach ($page->get('journey.steps', []) as $step)
          <li class="journey__step">
            <span class="journey__year">{{ $page->format($step['year']) }}</span>
            <h3>{{ $page->format($step['title']) }}</h3>
            <p>{{ $page->format($step['text']) }}</p>
            <ul>
              @foreach ($step['items'] ?? [] as $item)
                <li><x-icon name="check" size="15" /> {{ $page->format($item) }}</li>
              @endforeach
            </ul>
          </li>
        @endforeach
      </ol>
      <p class="journey__note">{{ $page->t('journey.note') }} <a class="text-link" href="{{ route('programme') }}#curriculum">{{ $page->t('journey.link_text') }} <x-icon name="arrow-right" size="15" /></a></p>
    </div>
  </section>

  {{-- Featured gallery ------------------------------------------------------------------}}
  <section class="section" aria-labelledby="gallery-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('gallery.label') }}</p>
          <h2 id="gallery-title">{{ $page->t('gallery.title') }}</h2>
          <p class="lede">{{ $page->t('gallery.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('gallery') }}">{{ $page->t('gallery.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="bento" data-gallery>
        @foreach ($featured as $photo)
          <li><x-tile :image="$photo['image']" :caption="$photo['caption']" /></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Facilities --------------------------------------------------------------}}
  <section class="section section--mint" aria-labelledby="facilities-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('facilities.label') }}</p>
        <h2 id="facilities-title">{{ $page->t('facilities.title') }}</h2>
        <p class="lede">{{ $page->t('facilities.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('facilities.points', []) as $point)
            <li><span class="check-list__icon"><x-icon :name="$point['icon']" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('facilities') }}">{{ $page->t('facilities.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('facilities.image')) }}" alt="{{ $page->plain('facilities.alt') }}"{{ PageContent::size($page->get('facilities.image')) }} loading="lazy">
        @if (filled($page->get('facilities.caption')))
          <figcaption>{{ $page->t('facilities.caption') }}</figcaption>
        @endif
      </figure>
    </div>
  </section>

  {{-- Student life -------------------------------------------------------------}}
  <section class="section section--cream" aria-labelledby="life-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('student_life.label') }}</p>
          <h2 id="life-title">{{ $page->t('student_life.title') }}</h2>
          <p class="lede">{{ $page->t('student_life.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('student-life') }}">{{ $page->t('student_life.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <div class="split split--top">
        <div class="mosaic">
          @foreach ($page->get('student_life.photos', []) as $photo)
            @continue(blank($photo['image'] ?? null))
            <figure class="photo"><img src="{{ asset($photo['image']) }}" alt="{{ $page->plainText($photo['alt'] ?? '') }}"{{ PageContent::size($photo['image']) }} loading="lazy"></figure>
          @endforeach
        </div>
        <div class="grid grid--2">
          @foreach ($page->get('student_life.activities', []) as $activity)
            <article class="card">
              <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
              <h3>{{ $page->format($activity['title']) }}</h3>
              <p>{{ $page->format($activity['text']) }}</p>
            </article>
          @endforeach
        </div>
      </div>

      {{-- First featured department event (config 'featured_events') --}}
      @if ($feature = $dept['featured_events'][0] ?? null)
        @php $featureDate = \Illuminate\Support\Carbon::parse($feature['date']); @endphp
        <a class="event-strip" href="{{ route('events') }}#{{ $feature['slug'] }}">
          <img src="{{ asset($feature['image']) }}" alt="" width="1200" height="848" loading="lazy">
          <div>
            <p class="event-strip__meta"><x-icon name="calendar" size="15" /> <time datetime="{{ $featureDate->toDateString() }}">{{ $featureDate->format('j M Y') }}</time> &middot; {{ $feature['type'] }}</p>
            <p class="event-strip__title">{{ $feature['name'] }} <span>&ldquo;{{ $feature['tagline'] }}&rdquo;</span></p>
            <p class="event-strip__text">{{ $feature['summary'] }}</p>
          </div>
          <span class="event-strip__go">{{ $page->t('student_life.event_button') }} <x-icon name="arrow-right" size="16" /></span>
        </a>
      @endif
    </div>
  </section>

  {{-- Careers -------------------------------------------------------------------}}
  <section class="section" aria-labelledby="careers-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('careers.label') }}</p>
          <h2 id="careers-title">{{ $page->t('careers.title') }}</h2>
          <p class="lede">{{ $page->t('careers.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('careers') }}">{{ $page->t('careers.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      {{-- Filter tabs: shown only when JavaScript runs (site.js "Career filter"); without JS every card is visible --}}
      <div class="career-filter" role="group" aria-label="Filter careers by area" data-career-filter hidden>
        <button type="button" class="career-filter__btn" data-track="all" aria-pressed="true">{{ $page->t('careers.all_roles') }}</button>
        @foreach ($careerTracks as $key => $label)
          <button type="button" class="career-filter__btn" data-track="{{ $key }}" aria-pressed="false">{{ $label }}</button>
        @endforeach
      </div>

      <ul class="careers-grid" data-career-grid>
        @foreach ($page->get('careers.roles', []) as $role)
          <li class="career-card" data-track="{{ $role['track'] }}">
            <div class="career-card__top">
              <span class="career-card__icon"><x-icon :name="$role['icon']" size="24" /></span>
              <span class="career-card__track">{{ $careerTracks[$role['track']] ?? $role['track'] }}</span>
            </div>
            <h3 class="career-card__title"><a href="{{ route('careers') }}">{{ $page->format($role['title']) }}</a></h3>
            <p class="career-card__text">{{ $page->format($role['text']) }}</p>
            <ul class="career-card__skills" aria-label="Key skills">
              @foreach ($role['skills'] ?? [] as $skill)
                <li>{{ $skill }}</li>
              @endforeach
            </ul>
            <p class="career-card__builds"><x-icon name="book-open" size="15" /> <span><strong>{{ $page->t('careers.builds_on') }}</strong> {{ $page->format($role['builds_on'] ?? '') }}</span></p>
          </li>
        @endforeach
      </ul>

      <div class="panel-title panel-title--spaced">
        <h3><x-icon name="briefcase" size="20" /> {{ $page->t('careers.alumni_title') }}</h3>
        <a class="text-link" href="{{ route('careers') }}">{{ $page->t('careers.alumni_link') }} <x-icon name="arrow-right" size="16" /></a>
      </div>
      <ul class="logo-wall">
        @foreach ($dept['recruiters'] as $company)
          <li>
            @if ($company['logo'])
              <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" width="196" height="102" loading="lazy">
            @else
              <span class="logo-wall__name">{{ $company['name'] }}</span>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Quick links ---------------------------------------------------------------}}
  <section class="section section--grey" aria-labelledby="quick-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('quick.label') }}</p>
        <h2 id="quick-title">{{ $page->t('quick.title') }}</h2>
      </div>
      <ul class="quick-grid">
        @foreach ($page->get('quick.links', []) as $quick)
          @php $link = $page->plainText($quick['link'] ?? ''); $external = SiteLink::isExternal($link); @endphp
          <li><a class="quick-link" href="{{ PageContent::href($link) ?? '#' }}" @if ($external) target="_blank" rel="noopener" @endif><span class="card__icon"><x-icon :name="$quick['icon']" size="22" /></span><span><strong>{{ $page->format($quick['title']) }}</strong><small>{{ $page->format($quick['text']) }}</small></span><x-icon :name="$external ? 'arrow-up-right' : 'arrow-right'" size="18" /></a></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- FAQ ---------------------------------------------------------------------}}
  <section class="section section--sky" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('faq.label') }}</p>
        <h2 id="faq-title">{{ $page->t('faq.title') }}</h2>
      </div>
      @include('partials.faq')
    </div>
  </section>

  {{-- Call to action ----------------------------------------------------------}}
  <section class="section section--tight">
    <div class="container">
      <div class="cta cta--photo">
        <div class="cta__bg" aria-hidden="true">
          @php $ctaImage = $page->get('cta.image'); $ctaLarge = PageContent::large($ctaImage); @endphp
          <img src="{{ asset($ctaImage) }}"
               @if ($ctaLarge) srcset="{{ asset($ctaImage) }} {{ PageContent::dimensions($ctaImage)[0] ?? 800 }}w, {{ asset($ctaLarge) }} {{ PageContent::dimensions($ctaLarge)[0] ?? 1600 }}w"
               sizes="(max-width: 1240px) 100vw, 1200px" @endif alt=""{{ PageContent::size($ctaImage) }} loading="lazy" decoding="async">
        </div>
        <div>
          <h2>{{ $page->t('cta.title') }}</h2>
          <p>{{ $page->t('cta.text') }}</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('contact') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>

@endsection
