{{--
    Achievements & placements. Achievements come from config/achievements.php (copied from the
    department's official achievements page); recruiters from config/department.php.
    Numbers on this page are counted from that data, never typed in by hand.
    Royal look (gold on navy, laurel emblem, count-up numbers, staggered reveals): the
    "14b" section of public/css/site.css and public/js/achievements.js (this page only;
    everything is static for visitors who prefer reduced motion).
--}}
@extends('layouts.public')

@section('title', 'Achievements & Placements')
@section('description', 'Student and department achievements of the Department of IT, Hindusthan College of Arts & Science: technical contests, hackathons, student projects, sports, cultural events and placements.')

@push('head')
  <script defer src="{{ asset('js/achievements.js') }}"></script>
@endpush

@php
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $data = config('achievements');
    $categories = $data['categories'];
    $items = collect($data['items'])->sortByDesc('date')->values();
    $counts = $items->countBy('category');
    $byYear = $items->groupBy(fn ($item) => substr($item['date'], 0, 4));
    $first = $items->last();

    $honourSlugs = ['astound-2026-overall', 'jarvis-2025-overall', 'techkriti-2024', 'hitron-2023-overall', 'best-department-2020', 'sih-2024-finalists'];
    $honours = $items->keyBy('slug')->only($honourSlugs)->sortByDesc('date');

    // laurel wreath for the hero emblem: leaves placed along two arcs (left + mirrored right)
    $leaves = [];
    foreach (range(0, 6) as $i) {
        $angle = deg2rad(118 + $i * 19);              // from lower-left up to the top
        $x = 60 + 46 * cos($angle);
        $y = 64 + 46 * sin($angle) * -1;
        $leaves[] = [round($x, 1), round($y, 1), round(-rad2deg($angle) + 25, 1)]; // along the curve, tipped slightly outward
    }
@endphp

@section('content')
  {{-- Royal hero ------------------------------------------------------------------}}
  <section class="ry-hero" aria-labelledby="ry-title">
    <div class="ry-hero__photo" aria-hidden="true">
      <img src="{{ asset('assets/images/achievements/jarvis-2025-overall-lg.webp') }}" alt="" fetchpriority="high">
    </div>
    <div class="ry-hero__rays" aria-hidden="true"></div>
    <div class="ry-hero__dust" aria-hidden="true"><span></span><span></span><span></span></div>

    <div class="container ry-hero__inner">
      <nav class="breadcrumb ry-in" aria-label="Breadcrumb">
        <ol>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li aria-current="page">Achievements</li>
        </ol>
      </nav>

      <div class="ry-emblem ry-in" style="--d: 1" aria-hidden="true">
        <svg viewBox="0 0 120 120" width="120" height="120">
          <defs>
            <linearGradient id="ry-gold" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="#f6dc93" /><stop offset=".5" stop-color="#d4a548" /><stop offset="1" stop-color="#a87a22" />
            </linearGradient>
          </defs>
          <g fill="url(#ry-gold)">
            @foreach ($leaves as [$x, $y, $r])
              <ellipse cx="{{ $x }}" cy="{{ $y }}" rx="4.2" ry="9.5" transform="rotate({{ $r }} {{ $x }} {{ $y }})" />
              <ellipse cx="{{ 120 - $x }}" cy="{{ $y }}" rx="4.2" ry="9.5" transform="rotate({{ -$r }} {{ 120 - $x }} {{ $y }})" />
            @endforeach
          </g>
          <path d="M40 104 Q60 114 80 104" fill="none" stroke="url(#ry-gold)" stroke-width="2.5" stroke-linecap="round" />
        </svg>
        <span class="ry-emblem__icon"><x-icon name="trophy" size="38" /></span>
      </div>

      <p class="ry-kicker ry-in" style="--d: 2">Hall of Fame</p>
      <h1 id="ry-title" class="ry-in" style="--d: 3">Achievements that make the department <span class="ry-shine">proud</span></h1>
      <p class="ry-hero__lede ry-in" style="--d: 4">Symposium titles, hackathon finals, software built for the college, national-level sports and more, earned by the students of the {{ $dept['name'] }}.</p>
      <ul class="hero-chips ry-chips ry-in" style="--d: 5">
        <li><x-icon name="trophy" size="16" /> {{ $items->count() }} recognitions</li>
        <li><x-icon name="calendar" size="16" /> {{ substr($first['date'], 0, 4) }} - {{ substr($items->first()['date'], 0, 4) }}</li>
        <li><x-icon name="award" size="16" /> Best Department, {{ substr($items->firstWhere('slug', 'best-department-2020')['date'] ?? '2020', 0, 4) }}</li>
      </ul>
    </div>
  </section>

  {{-- Numbers --------------------------------------------------------------------}}
  <section class="section section--tight ry-stats" aria-label="Achievements in numbers">
    <div class="container">
      <dl class="stat-cards ry-reveal-group">
        <div class="stat-card"><dt class="sr-only">Recognitions listed</dt><dd><strong data-count="{{ $items->count() }}">{{ $items->count() }}</strong><span>Recognitions listed on this page</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Technical contests</dt><dd><strong data-count="{{ $counts->get('technical', 0) }}">{{ $counts->get('technical', 0) }}</strong><span>Technical contest results &amp; hackathons</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Student projects</dt><dd><strong data-count="{{ $counts->get('projects', 0) }}">{{ $counts->get('projects', 0) }}</strong><span>Software projects built for the college</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Sports</dt><dd><strong data-count="{{ $counts->get('sports', 0) }}">{{ $counts->get('sports', 0) }}</strong><span>Sports &amp; yoga honours, up to national level</span></dd></div>
      </dl>
    </div>
  </section>

  {{-- Team honours ------------------------------------------------------------------}}
  <section class="section ry-honours" aria-labelledby="honours-title">
    <div class="container">
      <div class="section-head section-head--center ry-reveal">
        <p class="section-label">Team Honours</p>
        <h2 id="honours-title">Overall titles and landmark moments</h2>
        <p class="lede">When the whole department competes together, it wins together.</p>
      </div>
      <ul class="highlight-grid highlight-grid--plain ry-reveal-group">
        @foreach ($honours as $item)
          <li>
            <a class="hl-card" href="#{{ $item['slug'] }}">
              <img src="{{ asset($item['image']['sm']) }}" alt="" loading="lazy">
              <div class="hl-card__body">
                <span class="hl-card__tag"><x-icon name="award" size="13" /> {{ Carbon::parse($item['date'])->format('M Y') }}</span>
                <h3>{{ $item['title'] }}</h3>
                <p>{{ $item['result'] }}</p>
              </div>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- All achievements ----------------------------------------------------------------}}
  <section class="section ry-all" id="all" aria-labelledby="all-title">
    <div class="container">
      <div class="section-head ry-reveal">
        <p class="section-label">All Achievements</p>
        <h2 id="all-title">Every recognition, year by year</h2>
        <p class="lede">Filter by category, or select a photo to view it full size.</p>
      </div>

      <div class="filter-bar" role="group" aria-label="Filter achievements by category" data-filter-bar="achievements" hidden>
        <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All <span>{{ $items->count() }}</span></button>
        @foreach ($categories as $key => $label)
          @if ($counts->get($key))
            <button type="button" class="filter-btn" data-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $counts[$key] }}</span></button>
          @endif
        @endforeach
      </div>

      <div data-filter-scope="achievements" data-gallery>
        @foreach ($byYear as $year => $yearItems)
          <section class="year-group" data-filter-section aria-labelledby="year-{{ $year }}">
            <div class="year-group__head">
              <h3 id="year-{{ $year }}">{{ $year }}</h3>
              <span class="chip">{{ $yearItems->count() }} {{ \Illuminate\Support\Str::plural('achievement', $yearItems->count()) }}</span>
            </div>
            <ul class="ach-grid ry-reveal-group">
              @foreach ($yearItems as $item)
                <x-ach-card :item="$item" :label="$categories[$item['category']]" />
              @endforeach
            </ul>
          </section>
        @endforeach
      </div>

      <p class="source-note"><x-icon name="link" size="16" /> Source: the department's official <a href="{{ $data['source_url'] }}" target="_blank" rel="noopener">achievements page</a>.</p>
    </div>
  </section>

  {{-- Placements ---------------------------------------------------------------------}}
  <section class="section section--sky" id="placements" aria-labelledby="placements-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Placements</p>
          <h2 id="placements-title">Where IT alumni build their careers</h2>
          <p class="lede">The department is supported by the college's placement centre and by its alumni, who work in leading companies such as these.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('careers') }}">Placements &amp; careers <x-icon name="arrow-right" size="18" /></a>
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
      @include('partials.placement-stats')
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>Won something recently?</h2>
          <p>Students and staff can send achievement details and a photo to the department office so they can be added here.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('contact') }}">Share an achievement <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">Photo gallery</a>
        </div>
      </div>
    </div>
  </section>
@endsection
