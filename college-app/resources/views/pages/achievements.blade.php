{{--
    Achievements & placements. Achievements come from config/achievements.php (copied from the
    department's official achievements page); recruiters from config/department.php.
    Numbers on this page are counted from that data, never typed in by hand.
    All wording and the choice of team honours: config('pages.achievements'), edited in the
    admin panel (Page text & banners).
    Royal look (gold on navy, laurel emblem, count-up numbers, staggered reveals): the
    "14b" section of public/css/site.css and public/js/achievements.js (this page only;
    everything is static for visitors who prefer reduced motion).
--}}
@extends('layouts.public')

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


    // laurel wreath for the hero emblem: leaves placed along two arcs (left + mirrored right)
    $leaves = [];
    foreach (range(0, 6) as $i) {
        $angle = deg2rad(118 + $i * 19);              // from lower-left up to the top
        $x = 60 + 46 * cos($angle);
        $y = 64 + 46 * sin($angle) * -1;
        $leaves[] = [round($x, 1), round($y, 1), round(-rad2deg($angle) + 25, 1)]; // along the curve, tipped slightly outward
    }
@endphp

@php
    // banner and search-engine text: config('pages.achievements'), edited in the admin panel
    $page = \App\Support\PageContent::for('achievements', [
        'first_year' => substr($first['date'] ?? '', 0, 4),
        'last_year' => substr($items->first()['date'] ?? '', 0, 4),
        'best_department_year' => substr($items->firstWhere('slug', 'best-department-2020')['date'] ?? '2020', 0, 4),
    ]);
    // the team honours: achievements chosen in Page text & banners > Achievements (newest first)
    $honourSlugs = collect($page->get('honours.items', []))->pluck('achievement')->filter()->all();
    $honours = $items->keyBy('slug')->only($honourSlugs)->sortByDesc('date');
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  {{-- Royal hero ------------------------------------------------------------------}}
  <section class="ry-hero" aria-labelledby="ry-title">
    <div class="ry-hero__photo" aria-hidden="true">
      <img src="{{ asset($page->get('hero.image')) }}" alt="" fetchpriority="high">
    </div>
    <div class="ry-hero__rays" aria-hidden="true"></div>
    <div class="ry-hero__dust" aria-hidden="true"><span></span><span></span><span></span></div>

    <div class="container ry-hero__inner">
      <nav class="breadcrumb ry-in" aria-label="Breadcrumb">
        <ol>
          <li><a href="{{ route('home') }}">{{ \App\Support\PageContent::for('site')->t('breadcrumb_home') }}</a></li>
          <li aria-current="page">{{ $page->plain('hero.eyebrow') }}</li>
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

      <p class="ry-kicker ry-in" style="--d: 2">{{ $page->t('hero.kicker') }}</p>
      <h1 id="ry-title" class="ry-in" style="--d: 3">{{ $page->t('hero.title', 'span class="ry-shine"') }}</h1>
      <p class="ry-hero__lede ry-in" style="--d: 4">{{ $page->t('hero.lede') }}</p>
      <ul class="hero-chips ry-chips ry-in" style="--d: 5">
        @foreach ($page->hero()['chips'] as $chip)
          <li><x-icon :name="$chip['icon']" size="16" /> {{ $chip['text'] }}</li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Numbers --------------------------------------------------------------------}}
  <section class="section section--tight ry-stats" aria-label="Achievements in numbers">
    <div class="container">
      <dl class="stat-cards ry-reveal-group">
        <div class="stat-card"><dt class="sr-only">Recognitions listed</dt><dd><strong data-count="{{ $items->count() }}">{{ $items->count() }}</strong><span>{{ $page->t('stats.recognitions') }}</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Technical contests</dt><dd><strong data-count="{{ $counts->get('technical', 0) }}">{{ $counts->get('technical', 0) }}</strong><span>{{ $page->t('stats.technical') }}</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Student projects</dt><dd><strong data-count="{{ $counts->get('projects', 0) }}">{{ $counts->get('projects', 0) }}</strong><span>{{ $page->t('stats.projects') }}</span></dd></div>
        <div class="stat-card"><dt class="sr-only">Sports</dt><dd><strong data-count="{{ $counts->get('sports', 0) }}">{{ $counts->get('sports', 0) }}</strong><span>{{ $page->t('stats.sports') }}</span></dd></div>
      </dl>
    </div>
  </section>

  {{-- Team honours ------------------------------------------------------------------}}
  <section class="section ry-honours" aria-labelledby="honours-title">
    <div class="container">
      <div class="section-head section-head--center ry-reveal">
        <p class="section-label">{{ $page->t('honours.label') }}</p>
        <h2 id="honours-title">{{ $page->t('honours.title') }}</h2>
        <p class="lede">{{ $page->t('honours.lede') }}</p>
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
        <p class="section-label">{{ $page->t('all.label') }}</p>
        <h2 id="all-title">{{ $page->t('all.title') }}</h2>
        <p class="lede">{{ $page->t('all.lede') }}</p>
      </div>

      <div class="filter-bar" role="group" aria-label="Filter achievements by category" data-filter-bar="achievements" hidden>
        <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">{{ $page->t('all.filter_all') }} <span>{{ $items->count() }}</span></button>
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
              <span class="chip">{{ $yearItems->count() }} {{ $page->t($yearItems->count() === 1 ? 'all.year_one' : 'all.year_many') }}</span>
            </div>
            <ul class="ach-grid ry-reveal-group">
              @foreach ($yearItems as $item)
                <x-ach-card :item="$item" :label="$categories[$item['category']]" />
              @endforeach
            </ul>
          </section>
        @endforeach
      </div>

      <p class="source-note"><x-icon name="link" size="16" /> {{ $page->t('all.source') }}</p>
    </div>
  </section>

  {{-- Placements ---------------------------------------------------------------------}}
  <section class="section section--sky" id="placements" aria-labelledby="placements-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('placements.label') }}</p>
          <h2 id="placements-title">{{ $page->t('placements.title') }}</h2>
          <p class="lede">{{ $page->t('placements.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('careers') }}">{{ $page->t('placements.button') }} <x-icon name="arrow-right" size="18" /></a>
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
          <h2>{{ $page->t('cta.title') }}</h2>
          <p>{{ $page->t('cta.text') }}</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('contact') }}">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
