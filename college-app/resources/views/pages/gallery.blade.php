{{--
    Photo gallery: cinematic, editorial layout. Every photo here is genuine:
      - HiLARICAS album (own section)  config/gallery.php 'hilaricas'
      - SPYDER album (own section)     config/gallery.php 'spyder'
      - achievement photos             config/achievements.php (sorted by config/gallery.php 'achievement_map')
      - featured event poster          config/department.php 'featured_events' (unless already in an album)
      - campus and other albums        config/gallery.php 'photos'
    The two event albums are separate sections and the viewer never mixes them: it only
    moves through the photos of the album that was opened.

    Filter buttons (department photos) come from config/gallery.php 'categories'; a button
    appears only when it has photos. Behaviour: public/js/gallery.js (filters, motion) and
    public/js/photo-viewer.js (full-screen viewer).
    Without JavaScript every photo is visible and each tile links to the full-size image.
    All wording: config('pages.gallery'), edited in the admin panel (Page text & banners); the
    filter status line is passed to gallery.js in data-text-* attributes.
--}}
@extends('layouts.public')

@push('head')
  <script defer src="{{ asset('js/gallery.js') }}"></script>
  <script defer src="{{ asset('js/photo-viewer.js') }}"></script>
@endpush

@php
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $gallery = config('gallery');
    $achievements = config('achievements');
    $spyder = config('spyder');
    $groups = $gallery['categories'];

    $hilaricas = config('hilaricas');
    $albumText = \App\Support\PageContent::for('gallery');   // album titles and intro lines

    // editorial rhythm: tall photos span two rows, very wide ones two columns,
    // and every few landscape photos become a large 2 x 2 feature
    $shapeOf = function (array $image, int &$landscape): ?string {
        $ratio = $image['w'] / $image['h'];
        if ($ratio < 0.9) {
            return 'tall';
        }
        if ($ratio >= 1.2) {
            $shape = $landscape % 7 === 0 ? 'feature' : ($ratio >= 1.75 ? 'wide' : null);
            $landscape++;

            return $shape;
        }

        return null;
    };

    // the two event albums - each one its own section, never mixed
    $albums = [
        'hilaricas' => [
            'event' => 'HiLARICAS',
            'title' => $albumText->plain('albums.hilaricas_title'),
            'lede' => $albumText->plain('albums.hilaricas_lede'),
            'photos' => $gallery['hilaricas'] ?? [],
            'logo' => ['src' => $hilaricas['logo']['red_black'], 'w' => $hilaricas['logo']['width'], 'h' => $hilaricas['logo']['height']],
            'page' => route('hilaricas'),
            'source' => $albumText->t('event_albums.hilaricas_source'),
        ],
        'spyder' => [
            'event' => 'SPYDER',
            'title' => $albumText->plain('albums.spyder_title'),
            'lede' => $albumText->plain('albums.spyder_lede'),
            'photos' => $gallery['spyder'] ?? [],
            'logo' => ['src' => 'assets/images/spyder/brand/spyder-wordmark-black.webp', 'w' => 1200, 'h' => 179],
            'page' => route('spyder'),
            'source' => $albumText->t('event_albums.spyder_source'),
        ],
    ];
    foreach ($albums as $key => $album) {
        $landscape = 0;
        foreach ($album['photos'] as $i => $photo) {
            $albums[$key]['photos'][$i]['shape'] = $shapeOf($photo['image'], $landscape);
            $albums[$key]['photos'][$i]['meta'] = $photo['year'] ? $album['event'].' '.$photo['year'] : $album['event'];
        }
        $albums[$key]['years'] = collect($album['photos'])->pluck('year')->filter()->unique()->sortDesc()->values();
    }
    $albumFiles = collect($albums)->flatMap(fn ($a) => collect($a['photos'])->pluck('image.lg'))->all();

    // department photos (the filterable grid below the two event albums)
    $photos = [];

    foreach ($achievements['items'] as $item) {
        $date = Carbon::parse($item['date']);
        $photos[] = [
            'category' => $gallery['achievement_map'][$item['category']] ?? 'student',
            'title' => $item['title'],
            'meta' => array_values(array_filter([$item['event'] ?? null, $item['result'] ?? null, $date->format('F Y')])),
            'year' => $date->year,
            'image' => $item['image'],
        ];
    }

    foreach ($dept['featured_events'] as $feature) {
        if (in_array($feature['image'], $albumFiles, true)) {
            continue; // already in its event album (e.g. the HiLARICAS poster) - listed once
        }
        $date = Carbon::parse($feature['date']);
        $photos[] = [
            'category' => 'celebrations',
            'title' => $feature['name'].' poster: '.$feature['tagline'],
            'meta' => [$feature['type'], $feature['venue'], $date->format('j F Y')],
            'year' => $date->year,
            'image' => ['sm' => $feature['image'], 'lg' => $feature['image'], 'w' => 1200, 'h' => 848],
        ];
    }

    foreach ($gallery['photos'] as $photo) {
        $date = ! empty($photo['date']) ? Carbon::parse($photo['date']) : null;
        $photos[] = [
            'category' => $photo['category'],
            'title' => $photo['caption'],
            'meta' => array_values(array_filter([$photo['event'] ?? null, $date?->format('F Y')])),
            'year' => $date?->year ?? 0,
            'image' => $photo['image'],
        ];
    }

    // newest first (stable, so photos of one year keep their order); undated photos last
    $photos = collect($photos)->sortByDesc('year')->values()->all();

    $landscape = 0;
    foreach ($photos as $i => $photo) {
        $photos[$i]['shape'] = $shapeOf($photo['image'], $landscape);
        $photos[$i]['label'] = $groups[$photo['category']] ?? ucfirst($photo['category']);
    }

    // filter buttons: only categories that have photos
    $counts = collect($photos)->countBy('category');
    $filters = array_filter($groups, fn ($label, $key) => $counts->get($key, 0) > 0, ARRAY_FILTER_USE_BOTH);

    $totalPhotos = count($photos) + collect($albums)->sum(fn ($a) => count($a['photos']));
    $years = collect($photos)->pluck('year')
        ->merge(collect($albums)->flatMap(fn ($a) => collect($a['photos'])->pluck('year')))
        ->filter();

    // hero collage: genuine SPYDER photos (one event only, as before)
    $byFile = collect($gallery['spyder'])->keyBy(fn ($p) => basename($p['image']['lg'], '-lg.webp'));
    $heroStack = array_values(array_filter([
        $byFile->get('spyder-2026-stage'),
        $byFile->get('spyder-2024-webteam'),
        $byFile->get('spyder-lamp-lighting'),
    ]));
    $albumPreview = 9; // photos shown before "Show all"; the viewer still moves through the whole album
@endphp

@php
    // banner and search-engine text: config('pages.gallery'), edited in the admin panel
    $page = \App\Support\PageContent::for('gallery', ['photo_count' => $totalPhotos]);
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  {{-- ===== Cinematic hero ===== --}}
  <section class="gx-hero" aria-labelledby="gx-hero-title">
    <div class="gx-hero__ambient" aria-hidden="true">
      <img src="{{ asset($page->get('hero.image')) }}" alt="" data-parallax="0.12">
    </div>
    <div class="gx-hero__orb gx-hero__orb--a" aria-hidden="true"></div>
    <div class="gx-hero__orb gx-hero__orb--b" aria-hidden="true"></div>

    <div class="container gx-hero__inner">
      <div class="gx-hero__text">
        <nav class="breadcrumb gx-in" aria-label="Breadcrumb">
          <ol>
            <li><a href="{{ route('home') }}">{{ \App\Support\PageContent::for('site')->t('breadcrumb_home') }}</a></li>
            <li aria-current="page">{{ $page->plain('hero.eyebrow') }}</li>
          </ol>
        </nav>
        <p class="gx-kicker gx-in" style="--d: 1">{{ $page->t('hero.kicker') }}</p>
        <h1 id="gx-hero-title" class="gx-in" style="--d: 2">{{ $page->t('hero.title') }}</h1>
        <p class="gx-hero__lede gx-in" style="--d: 3">{{ $page->t('hero.lede') }}</p>
        <div class="gx-hero__actions gx-in" style="--d: 4">
          <a class="btn btn--primary" href="#hilaricas">{{ $page->t('hero.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="#spyder">{{ $page->t('hero.secondary_button') }}</a>
        </div>
        <ul class="gx-stats gx-in" style="--d: 5">
          <li data-counter><strong>{{ $totalPhotos }}</strong> {{ $page->t('hero.photos') }}</li>
          <li data-counter><strong>{{ count($albums) }}</strong> {{ $page->t('hero.galleries') }}</li>
          @if ($years->isNotEmpty())
            <li><strong>{{ $years->min() }}–{{ $years->max() }}</strong> {{ $page->t('hero.years') }}</li>
          @endif
        </ul>
      </div>

      @if (count($heroStack) === 3)
        <div class="gx-hero__stack" aria-hidden="true">
          @foreach ($heroStack as $i => $photo)
            <figure class="gx-float gx-float--{{ $i + 1 }}" data-parallax="{{ [0.06, -0.1, 0.16][$i] }}">
              <img src="{{ asset($photo['image'][$i === 0 ? 'lg' : 'sm']) }}" alt="" width="{{ $photo['image']['w'] }}" height="{{ $photo['image']['h'] }}" @if ($i === 0) fetchpriority="high" @endif decoding="async">
            </figure>
          @endforeach
          <span class="gx-hero__tag"><x-icon name="sparkles" size="14" /> SPYDER {{ $heroStack[0]['year'] }}</span>
        </div>
      @endif
    </div>

    <a class="gx-hero__scroll" href="#hilaricas" aria-label="Scroll to the photos"><span></span></a>
  </section>

  {{-- ===== Event galleries: HiLARICAS and SPYDER, each its own section and album ===== --}}
  @foreach ($albums as $key => $album)
    @continue(! count($album['photos']))
    @php $albumPage = \App\Support\PageContent::for('gallery', ['event' => $album['event'], 'count' => count($album['photos'])]); @endphp
    <section @class(['section', 'gx-event', 'gx-event--'.$key, 'section--grey' => $loop->odd]) id="{{ $key }}" aria-labelledby="gx-{{ $key }}-title">
      <div class="container">
        <div class="gx-event__head gx-reveal">
          <div class="gx-event__intro">
            <img class="gx-event__logo" src="{{ asset($album['logo']['src']) }}" alt="" width="{{ $album['logo']['w'] }}" height="{{ $album['logo']['h'] }}" loading="lazy" decoding="async">
            <p class="section-label">{{ $albumPage->t('event_albums.label') }}</p>
            <h2 id="gx-{{ $key }}-title">{{ $album['title'] }}</h2>
            <p class="lede">{{ $album['lede'] }}</p>
            @if ($album['years']->isNotEmpty())
              <ol class="gx-years" aria-label="{{ $album['event'] }} years in the gallery">
                @foreach ($album['years'] as $year)
                  <li>{{ $year }}</li>
                @endforeach
              </ol>
            @endif
          </div>
          <div class="gx-event__actions">
            <button type="button" class="btn btn--primary" data-gx-start="gx-album-{{ $key }}" hidden><x-icon name="image" size="18" /> {{ $albumPage->t('event_albums.view_button') }} <span class="gx-event__count">{{ count($album['photos']) }}</span></button>
            <a class="btn btn--ghost" href="{{ $album['page'] }}">{{ $albumPage->t('event_albums.visit_button') }} <x-icon name="arrow-right" size="18" /></a>
          </div>
        </div>

        <ul @class(['gx-grid', 'gx-album', 'is-collapsed' => count($album['photos']) > $albumPreview]) id="gx-album-{{ $key }}" data-gx-album aria-label="{{ $album['event'] }} photos">
          @foreach ($album['photos'] as $photo)
            <li @class(['gx-item', 'gx-item--'.$photo['shape'] => $photo['shape']]) data-gx-item>
              <a class="gx-tile @if ($photo['shape'] === 'feature') gx-tilt @endif" href="{{ asset($photo['image']['lg']) }}"
                 data-gx-open data-sm="{{ asset($photo['image']['sm']) }}" data-w="{{ $photo['image']['w'] }}" data-h="{{ $photo['image']['h'] }}"
                 data-title="{{ $photo['caption'] }}" data-meta="{{ $photo['meta'] }}" data-label="{{ $album['title'] }}">
                <img src="{{ asset($photo['image']['sm']) }}" @if ($photo['shape'] === 'feature' && $photo['image']['sm'] !== $photo['image']['lg']) srcset="{{ asset($photo['image']['sm']) }} 1x, {{ asset($photo['image']['lg']) }} 2x" @endif alt="{{ $photo['caption'] }}" width="{{ $photo['image']['w'] }}" height="{{ $photo['image']['h'] }}" loading="lazy" decoding="async">
                <span class="gx-tile__shade" aria-hidden="true"></span>
                <span class="gx-tile__badge">{{ $photo['meta'] }}</span>
                <span class="gx-tile__zoom" aria-hidden="true"><x-icon name="maximize" size="16" /></span>
                <span class="gx-tile__info" aria-hidden="true">
                  <span class="gx-tile__title">{{ $photo['caption'] }}</span>
                </span>
              </a>
            </li>
          @endforeach
        </ul>

        @if (count($album['photos']) > $albumPreview)
          <p class="gx-event__more">
            <button type="button" class="btn btn--ghost" data-gx-expand="gx-album-{{ $key }}" aria-controls="gx-album-{{ $key }}" aria-expanded="false" hidden><span data-gx-expand-label>{{ $albumPage->t('event_albums.show_all') }}</span> <x-icon name="chevron-down" size="18" /></button>
          </p>
        @endif
        <p class="source-note"><x-icon name="image" size="16" /> {{ $album['source'] }}</p>
      </div>
    </section>
  @endforeach

  {{-- ===== Browse: filters + editorial masonry ===== --}}
  <section class="section gx-browse" id="gx-browse" aria-labelledby="gx-browse-title">
    <div class="container">
      <div class="gx-browse__head gx-reveal">
        <div>
          <p class="section-label">{{ $page->t('browse.label') }}</p>
          <h2 id="gx-browse-title">{{ $page->t('browse.title') }}</h2>
        </div>
        <p class="gx-browse__hint">{{ $page->t('browse.hint') }}</p>
      </div>
    </div>

    {{-- filters (shown by gallery.js; without JavaScript every photo is visible) --}}
    <div class="gx-filters" data-gx-filters hidden>
      <div class="container">
        <div class="gx-filters__track" role="group" aria-label="Filter photos by category">
          <span class="gx-filters__ink" aria-hidden="true"></span>
          <button type="button" class="gx-chip" data-gx-filter="all" aria-pressed="true">{{ $page->t('browse.filter_all') }} <span>{{ count($photos) }}</span></button>
          @foreach ($filters as $key => $label)
            <button type="button" class="gx-chip" data-gx-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $counts[$key] }}</span></button>
          @endforeach
        </div>
      </div>
    </div>

    <div class="container">
      @php $statusText = \App\Support\PageContent::for('gallery', ['count' => '{count}', 'category' => '{category}']); @endphp
      <p class="gx-status" data-gx-status aria-live="polite" data-text-all="{{ $statusText->plain('browse.status_all') }}" data-text-one="{{ $statusText->plain('browse.status_one') }}" data-text-many="{{ $statusText->plain('browse.status_many') }}">{{ \App\Support\PageContent::for('gallery', ['count' => count($photos)])->t('browse.status_all') }}</p>

      <ul class="gx-grid" data-gx-grid>
        @foreach ($photos as $photo)
          <li @class(['gx-item', 'gx-item--'.$photo['shape'] => $photo['shape']]) data-gx-item data-category="{{ $photo['category'] }}">
            <a class="gx-tile @if ($photo['shape'] === 'feature') gx-tilt @endif" href="{{ asset($photo['image']['lg']) }}"
               data-gx-open data-sm="{{ asset($photo['image']['sm']) }}" data-w="{{ $photo['image']['w'] }}" data-h="{{ $photo['image']['h'] }}"
               data-title="{{ $photo['title'] }}" data-meta="{{ implode(' · ', $photo['meta']) }}" data-label="{{ $photo['label'] }}">
              <img src="{{ asset($photo['image']['sm']) }}" @if ($photo['shape'] === 'feature' && $photo['image']['sm'] !== $photo['image']['lg']) srcset="{{ asset($photo['image']['sm']) }} 1x, {{ asset($photo['image']['lg']) }} 2x" @endif alt="{{ $photo['title'] }}" width="{{ $photo['image']['w'] }}" height="{{ $photo['image']['h'] }}" loading="lazy" decoding="async">
              <span class="gx-tile__shade" aria-hidden="true"></span>
              <span class="gx-tile__badge">{{ $photo['label'] }}</span>
              <span class="gx-tile__zoom" aria-hidden="true"><x-icon name="maximize" size="16" /></span>
              <span class="gx-tile__info" aria-hidden="true">
                <span class="gx-tile__title">{{ $photo['title'] }}</span>
                @if ($photo['meta'])
                  <span class="gx-tile__meta">{{ implode(' · ', $photo['meta']) }}</span>
                @endif
              </span>
            </a>
          </li>
        @endforeach
      </ul>

      <p class="source-note"><x-icon name="image" size="16" /> {{ $page->t('browse.source') }}</p>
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
          <a class="btn btn--ghost-light" href="{{ route('events') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>

  @include('partials.photo-viewer')
@endsection
