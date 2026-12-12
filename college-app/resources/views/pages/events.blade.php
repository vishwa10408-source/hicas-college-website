{{--
    Events & activities: the SPYDER national-level technical symposium (config/spyder.php),
    featured events such as Hilaricas and the department event list (config/department.php),
    and the kinds of activities the department runs.
    "Upcoming" / "completed" is worked out from the dates, so nothing goes stale.
    All wording, labels and page photos: config('pages.events'), edited in the admin panel
    (Page text & banners); the activity examples link to Achievements entries by web address name.
--}}
@extends('layouts.public')


@php
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $s = config('spyder');
    $photos = config('gallery.spyder');
    $achievements = collect(config('achievements.items'))->keyBy('slug');

    $date = Carbon::parse($s['date'], 'Asia/Kolkata');
    $deadline = Carbon::parse($s['registration_deadline'], 'Asia/Kolkata');
    $isPast = $date->copy()->endOfDay()->isPast();
    $registrationOpen = ! $deadline->copy()->endOfDay()->isPast();

    $technical = array_filter($s['events'], fn ($e) => $e['kind'] === 'technical');
    $nonTechnical = array_filter($s['events'], fn ($e) => $e['kind'] === 'non-technical');

    // one card per SPYDER edition in the photo archive (newest first)
    $editions = collect($photos)->groupBy('year')->sortKeysDesc();

    $initials = fn (string $name) => collect(preg_split('/\s+/', preg_replace('/^(Mr|Ms|Mrs|Dr)\.?\s+/', '', $name)))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    // kinds of activities, each backed by real department examples where they exist
    // Department event list: only real, dated events that are not already featured above
    $featuredSlugs = collect($dept['featured_events'])->pluck('slug')->map(fn ($slug) => '#'.$slug);
    $eventList = collect($dept['events'])
        ->filter(fn ($event) => filled($event['title']) && filled($event['date']))
        ->reject(fn ($event) => $featuredSlugs->contains($event['link'] ?? null));

@endphp

@php
    // all wording and page photos: config('pages.events'), edited in the admin panel
    $tokens = [
        'technical_count' => count($technical),
        'non_technical_count' => count($nonTechnical),
        'coordinators' => collect($s['faculty_coordinators'] ?? [])->pluck('name')->implode(', '),
        'edition_count' => $editions->count(),
        'first_edition' => $editions->keys()->last(),
        'last_edition' => $editions->keys()->first(),
    ];
    $page = \App\Support\PageContent::for('events', $tokens);
    $hilaricasSlug = collect($dept['featured_events'])->pluck('slug')->first(fn ($slug) => str_starts_with((string) $slug, 'hilaricas'));
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        @foreach (['overview' => 'overview', 'categories' => 'categories', 'competitions' => 'competitions', 'schedule' => 'schedule', 'prizes' => 'prizes', 'organisers' => 'organisers', 'editions' => 'editions', 'hilaricas' => $hilaricasSlug, 'activities' => 'activities', 'calendar' => 'calendar'] as $key => $id)
          @continue(! $id || ($key === 'calendar' && $eventList->isEmpty()))
          <li><a href="#{{ $id }}">{{ $page->t('subnav.'.$key) }}</a></li>
        @endforeach
      </ul>
    </div>
  </nav>

  {{-- Overview -----------------------------------------------------------------}}
  <section class="section" id="overview" aria-labelledby="overview-title">
    <div class="container split split--top">
      <div class="prose">
        <p class="section-label">{{ $page->t('overview.label') }}</p>
        <h2 id="overview-title">{{ $page->t('overview.title') }}</h2>
        <p class="lede">{{ $s['about'] }}</p>
        <dl class="fact-row fact-row--light">
          <div><dt>{{ $page->t('overview.when_label') }}</dt><dd><time datetime="{{ $date->toDateString() }}">{{ $date->format('j F Y') }}</time></dd></div>
          <div><dt>{{ $page->t('overview.where_label') }}</dt><dd>{{ $s['venue'] }}</dd></div>
          <div><dt>{{ $page->t('overview.deadline_label') }}</dt><dd><time datetime="{{ $deadline->toDateString() }}">{{ $deadline->format('j F Y') }}</time></dd></div>
        </dl>
        <div class="hero__actions">
          @if ($registrationOpen)
            <a class="btn btn--primary" href="{{ $s['registration_url'] }}" target="_blank" rel="noopener">{{ $page->t('overview.register_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          @else
            <a class="btn btn--primary" href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">{{ $page->t('overview.certificate_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          @endif
          <a class="btn btn--ghost" href="{{ $s['website'] }}" target="_blank" rel="noopener">{{ $page->t('overview.website_button') }} <x-icon name="arrow-up-right" size="18" /></a>
        </div>
      </div>

      <article class="spotlight">
        <div class="spotlight__media">
          <img src="{{ asset($page->get('overview.image')) }}" alt="{{ $page->plain('overview.alt') }}"{{ \App\Support\PageContent::size($page->get('overview.image')) }} loading="lazy">
        </div>
        <div class="spotlight__body">
          <span @class(['status-pill', 'is-past' => $isPast, 'is-upcoming' => ! $isPast])>{{ $page->t($isPast ? 'overview.status_past' : 'overview.status_upcoming') }}</span>
          <h3>{{ $s['name'] }} {{ $s['edition'] }}</h3>
          <p>{{ $page->t($isPast ? 'overview.past_text' : 'overview.upcoming_text') }}</p>
          <div class="countdown" data-countdown="{{ $date->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until the symposium">
            @foreach ($page->get('overview.countdown', []) as $unit)
              <div><strong>00</strong><span>{{ $page->format($unit) }}</span></div>
            @endforeach
          </div>
          <ul class="meta-list">
            <li><x-icon name="calendar" size="16" /> <span>{{ $page->t('overview.date_line') }}</span></li>
            <li><x-icon name="map-pin" size="16" /> <span>{{ $page->t('overview.venue_line') }}</span></li>
            <li><x-icon name="mail" size="16" /> {{ $page->t('overview.email_line') }}</li>
          </ul>
          <a class="btn btn--ghost-light btn--sm" href="{{ route('gallery') }}#spyder">{{ $page->t('overview.gallery_button') }} <x-icon name="arrow-right" size="16" /></a>
        </div>
      </article>
    </div>
  </section>

  {{-- Categories -----------------------------------------------------------------}}
  <section class="section section--mint" id="categories" aria-labelledby="categories-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('categories.label') }}</p>
        <h2 id="categories-title">{{ $page->t('categories.title') }}</h2>
        <p class="lede">{{ $page->t('categories.lede') }}</p>
      </div>
      @include('partials.spyder-who-cards')
    </div>
  </section>

  {{-- Competitions -------------------------------------------------------------------}}
  <section class="section" id="competitions" aria-labelledby="competitions-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('competitions.label') }}</p>
          <h2 id="competitions-title">{{ $page->t('competitions.title') }}</h2>
          <p class="lede">{{ $page->t('competitions.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="mailto:{{ $s['submission_email'] }}">{{ $page->t('competitions.submissions_button') }}</a>
      </div>

      <ul class="event-cards">
        @foreach ([...$technical, ...$nonTechnical] as $event)
          @include('partials.spyder-event', ['event' => $event])
        @endforeach
      </ul>

      <div class="note" role="note" id="paper-tracks">
        <x-icon name="file-text" />
        <div>
          <p>{{ $page->t('competitions.tracks_title') }}</p>
          <ul class="tag-cloud tag-cloud--spaced">
            @foreach ($s['paper_tracks'] as $track)
              <li>{{ $track }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </section>

  {{-- Schedule -------------------------------------------------------------------------}}
  <section class="section section--grey" id="schedule" aria-labelledby="schedule-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">{{ $page->t('schedule.label') }}</p>
        <h2 id="schedule-title">{{ $page->t('schedule.title') }}</h2>
        <p class="lede">{{ $page->t('schedule.lede') }}</p>
        <ol class="timeline timeline--spaced">
          @foreach ($s['schedule'] as $slot)
            <li>
              <span class="timeline__icon"><x-icon :name="$slot['icon']" size="22" /></span>
              <div class="timeline__card">
                <p class="timeline__time">{{ $slot['time'] }}</p>
                <h3>{{ $slot['title'] }}</h3>
                <p>{{ $slot['text'] }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </div>
      <div class="photo-stack" data-gallery>
        @foreach ($page->get('schedule.photos', []) as $photo)
          @php $caption = $page->plainText($photo['caption'] ?? ''); @endphp
          <figure>
            <button type="button" class="tile" data-full="{{ asset(\App\Support\PageContent::large($photo['image']) ?? $photo['image']) }}" data-caption="{{ $caption }}">
              <img src="{{ asset($photo['image']) }}" alt="{{ $caption }}" loading="lazy">
              <span class="tile__cap" aria-hidden="true">{{ $caption }}</span>
            </button>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Prizes ---------------------------------------------------------------------------}}
  <section class="section section--cream" id="prizes" aria-labelledby="prizes-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('prizes.label') }}</p>
        <h2 id="prizes-title">{{ $page->t('prizes.title') }}</h2>
        <p class="lede">{{ $page->t('prizes.lede') }}</p>
      </div>
      <div class="prize-grid">
        @foreach ($s['prizes'] as $prize)
          <article class="prize">
            @if ($prize['title'] === 'Medals')
              <div class="medals" aria-hidden="true"><span class="medal medal--gold">{{ $page->t('prizes.medal_gold') }}</span><span class="medal medal--silver">{{ $page->t('prizes.medal_silver') }}</span><span class="medal medal--bronze">{{ $page->t('prizes.medal_bronze') }}</span></div>
            @else
              <span class="card__icon"><x-icon :name="$prize['icon']" size="24" /></span>
            @endif
            <h3>{{ $prize['title'] }}</h3>
            <ul>
              @foreach ($prize['items'] as $item)
                <li><x-icon name="check" size="16" /> {{ $item }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
      @if (! empty($s['results']))
        <h3 class="subhead">{{ $page->t('prizes.results_title') }}</h3>
        <ul class="people-list results-list">
          @foreach ($s['results'] as $result)
            <li>
              <span class="avatar"><x-icon name="trophy" size="18" /></span>
              <div><strong>{{ $result['winner'] }}</strong><span>{{ $result['position'] }} &middot; {{ $result['event'] }}@if (! empty($result['college'])) &middot; {{ $result['college'] }}@endif</span></div>
            </li>
          @endforeach
        </ul>
      @endif
      <div class="note" role="note">
        <x-icon name="award" />
        <p>{{ $page->t('prizes.note') }}</p>
      </div>
    </div>
  </section>

  {{-- Organisers -------------------------------------------------------------------------}}
  <section class="section" id="organisers" aria-labelledby="organisers-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('organisers.label') }}</p>
        <h2 id="organisers-title">{{ $page->t('organisers.title') }}</h2>
        <p class="lede">{{ $page->t('organisers.lede') }}</p>
      </div>
      <div class="people-cols">
        @foreach ($s['organisers'] as $level => $people)
          <div>
            <h3><x-icon name="users" size="20" /> {{ $page->t($level === 'UG' ? 'organisers.ug_heading' : 'organisers.pg_heading') }}</h3>
            <ul class="people-list">
              @foreach ($people as $person)
                <li><span class="avatar" aria-hidden="true">{{ $initials($person['name']) }}</span><div><strong>{{ $person['name'] }}</strong><small>{{ $person['class'] }}</small></div></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
      <div class="note" role="note">
        <x-icon name="user" />
        <p>
          @if (! empty($s['faculty_coordinators']))
            {{ $page->t('organisers.coordinators') }}
          @endif
          {{ $page->t('organisers.note') }}
        </p>
      </div>
    </div>
  </section>

  {{-- Past editions ------------------------------------------------------------------------}}
  <section class="section section--sky" id="editions" aria-labelledby="editions-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('editions.label') }}</p>
          <h2 id="editions-title">{{ $page->t('editions.title') }}</h2>
          <p class="lede">{{ $page->t('editions.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('gallery') }}#spyder">{{ $page->t('editions.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="highlight-grid highlight-grid--4" data-gallery>
        @foreach ($editions as $year => $items)
          @php
            $cover = $items->first();
            $card = \App\Support\PageContent::for('events', ['photos' => $items->count(), 'year' => $year] + $tokens);
          @endphp
          <li>
            <button type="button" class="hl-card tile" data-full="{{ asset($cover['image']['lg']) }}" data-caption="{{ $cover['caption'] }}">
              <img src="{{ asset($cover['image']['sm']) }}" alt="{{ $cover['caption'] }}" loading="lazy">
              <span class="hl-card__body">
                <span class="hl-card__tag">{{ $card->t('editions.card_tag') }}</span>
                <span class="hl-card__title">{{ $card->t('editions.card_title') }}</span>
                <span class="hl-card__text">{{ \Illuminate\Support\Str::after($cover['caption'], ': ') }}</span>
              </span>
            </button>
          </li>
        @endforeach
      </ul>
      <p class="source-note"><x-icon name="image" size="16" /> {{ $page->t('editions.source') }}</p>
    </div>
  </section>

  {{-- Featured events (Hilaricas) --------------------------------------------------------------}}
  @foreach ($dept['featured_events'] as $feature)
    @php
      $featureDate = Carbon::parse($feature['date']);
      $featurePast = $featureDate->copy()->endOfDay()->isPast();
    @endphp
    <section class="section section--mint" id="{{ $feature['slug'] }}" aria-labelledby="{{ $feature['slug'] }}-title">
      <div class="container event-feature">
        <div class="event-feature__media" data-gallery>
          <button type="button" data-full="{{ asset($feature['image']) }}" data-caption="{{ $feature['name'] }} - {{ $feature['tagline'] }}">
            <img src="{{ asset($feature['image']) }}" alt="{{ $feature['image_alt'] }}" width="1200" height="848" loading="lazy">
            <span class="event-feature__zoom"><x-icon name="image" size="16" /> {{ $page->t('featured.poster_text') }}</span>
          </button>
        </div>
        <div class="event-feature__body">
          <p class="section-label">{{ $page->t('featured.label') }}</p>
          <div class="event-feature__meta">
            <span class="event-feature__status {{ $featurePast ? 'is-past' : 'is-upcoming' }}">{{ $page->t($featurePast ? 'featured.status_past' : 'featured.status_upcoming') }}</span>
            <span class="event-feature__type">{{ $feature['type'] }}</span>
          </div>
          <h2 id="{{ $feature['slug'] }}-title">{{ $feature['name'] }}</h2>
          <p class="event-feature__tagline">&ldquo;{{ $feature['tagline'] }}&rdquo;</p>
          <p class="lede">{{ $feature['summary'] }}</p>
          @foreach ($feature['details'] as $paragraph)
            <p>{{ $paragraph }}</p>
          @endforeach

          <dl class="event-feature__facts">
            <div><dt><x-icon name="calendar" size="18" /> {{ $page->t('featured.date_label') }}</dt><dd><time datetime="{{ $featureDate->toDateString() }}">{{ $featureDate->format('j F Y') }}</time></dd></div>
            <div><dt><x-icon name="map-pin" size="18" /> {{ $page->t('featured.venue_label') }}</dt><dd>{{ $feature['venue'] }}</dd></div>
            <div><dt><x-icon name="users" size="18" /> {{ $page->t('featured.guests_label') }}</dt><dd>{{ $feature['guests'] }}</dd></div>
          </dl>

          <ul class="chip-list event-feature__chips" aria-label="Event categories">
            @foreach ($feature['highlights'] as $highlight)
              <li class="chip">{{ $highlight }}</li>
            @endforeach
          </ul>

          @if (str_starts_with($feature['slug'], 'hilaricas'))
            <p><a class="btn btn--primary" href="{{ route('hilaricas') }}">{{ $page->t('featured.hilaricas_button') }} <x-icon name="arrow-right" size="18" /></a></p>
          @endif
          <a class="text-link" href="{{ $feature['source_url'] }}" target="_blank" rel="noopener">{{ $page->t('featured.source_link_text') }} <x-icon name="arrow-up-right" size="15" /></a>
        </div>
      </div>
    </section>
  @endforeach

  {{-- Activities -----------------------------------------------------------------------------}}
  <section class="section" id="activities" aria-labelledby="activities-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('activities.label') }}</p>
          <h2 id="activities-title">{{ $page->t('activities.title') }}</h2>
          <p class="lede">{{ $page->t('activities.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('activities.image')" :alt="$page->plain('activities.alt')" />
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('activities.items', []) as $activity)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
            <h3>{{ $page->format($activity['title']) }}</h3>
            <p>{{ $page->format($activity['text']) }}</p>
            @if (! empty($activity['examples']))
              <ul class="example-list">
                @foreach ($activity['examples'] as $slug)
                  @if ($example = $achievements->get($slug))
                    <li><x-icon name="check" size="16" /><a href="{{ route('achievements') }}#{{ $slug }}">{{ $example['title'] }}</a></li>
                  @endif
                @endforeach
              </ul>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Event list: real, dated department events from config/department.php ('events') ------------}}
  @if ($eventList->isNotEmpty())
    <section class="section section--grey" id="calendar" aria-labelledby="calendar-title">
      <div class="container">
        <div class="section-head">
          <p class="section-label">{{ $page->t('calendar.label') }}</p>
          <h2 id="calendar-title">{{ $page->t('calendar.title') }}</h2>
        </div>
        <ul class="events">
          @foreach ($eventList as $event)
            @php $eventDate = Carbon::parse($event['date']); @endphp
            <li class="event">
              <time class="event__date" datetime="{{ $eventDate->toDateString() }}"><strong>{{ $eventDate->format('d') }}</strong><span>{{ $eventDate->format('M Y') }}</span></time>
              <div>
                <p class="event__type">{{ $event['type'] }}</p>
                <p class="event__title">
                  @if (! empty($event['link']))
                    <a href="{{ $event['link'] }}">{{ $event['title'] }}</a>
                  @else
                    {{ $event['title'] }}
                  @endif
                </p>
                @if ($event['summary'])
                  <p>{{ $event['summary'] }}</p>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>{{ $page->t('cta.title') }}</h2>
          <p>{{ $page->t('cta.text') }}</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="mailto:{{ $s['email'] }}">{{ $page->t('cta.primary_button') }} <x-icon name="mail" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
