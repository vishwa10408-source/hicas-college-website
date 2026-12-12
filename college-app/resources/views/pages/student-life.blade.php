{{--
    Student Corner: student projects, the SPYDER website team, clubs and coding activities,
    certifications and internships, student contributions, and tips for new students.
    Projects come from config/achievements.php (category "projects"); the web team from
    config/spyder.php. All other wording and page photos: config('pages.student-life'), edited in
    the admin panel (Page text & banners). Events and the photo gallery have their own pages.
    Motion (reveals, active section in the menu bar, developer photo rings, tilt):
    public/js/site.js (shared motion), public/js/student-life.js + the "14c" section of public/css/site.css. Static for visitors
    who prefer reduced motion.
--}}
@extends('layouts.public')


@push('head')
  <script defer src="{{ asset('js/student-life.js') }}"></script>
@endpush

@php
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $s = config('spyder');
    $achievements = collect(config('achievements.items'));
    $projects = $achievements->where('category', 'projects')->sortByDesc('date')->values();
    $bySlug = $achievements->keyBy('slug');

    $initials = fn (string $name) => collect(preg_split('/\s+/', $name))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    // all wording and page photos: config('pages.student-life'), edited in the admin panel
    $page = \App\Support\PageContent::for('student-life', [
        'project_count' => $projects->count() + 1,
        'organiser_count' => count($s['organisers']['UG']) + count($s['organisers']['PG']),
    ]);
    $item_link = fn ($link) => \App\Support\PageContent::href($page->plainText($link)) ?? '#';
@endphp


@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        @foreach (['projects' => 'projects', 'web_team' => 'web-team', 'association' => 'association', 'coding' => 'coding', 'certifications' => 'certifications', 'contributions' => 'contributions', 'first_year' => 'first-year'] as $key => $id)
          <li><a href="#{{ $id }}">{{ $page->t('subnav.'.$key) }}</a></li>
        @endforeach
      </ul>
    </div>
  </nav>

  {{-- Student projects -------------------------------------------------------------}}
  <section class="section" id="projects" aria-labelledby="projects-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('projects.label') }}</p>
          <h2 id="projects-title">{{ $page->t('projects.title') }}</h2>
          <p class="lede">{{ $page->t('projects.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">{{ $page->t('projects.button') }} <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="grid grid--3" data-gallery>
        <li class="media-card media-card--wide">
          <button type="button" class="media-card__img tile" data-full="{{ asset($s['web_team']['photo'].'-lg.webp') }}" data-caption="{{ $page->plain('projects.featured.alt') }}">
            @php [$teamW, $teamH] = @getimagesize(public_path($s['web_team']['photo'].'-sm.webp')) ?: [null, null]; @endphp
            <img src="{{ asset($s['web_team']['photo'].'-sm.webp') }}" alt="{{ $page->plain('projects.featured.alt') }}" @if ($teamW) width="{{ $teamW }}" height="{{ $teamH }}" @endif loading="lazy">
            <span class="media-card__badge">{{ $page->t('projects.featured.badge') }}</span>
          </button>
          <div class="media-card__body">
            <p class="media-card__meta">{{ $page->t('projects.featured.meta') }}</p>
            <h3>{{ $page->t('projects.featured.title') }}</h3>
            <p>{{ $page->t('projects.featured.text') }}</p>
            <ul class="chip-list media-card__chips" aria-label="Website features">
              @foreach ($page->get('projects.featured.chips', []) as $chip)
                <li class="chip">{{ $page->format($chip) }}</li>
              @endforeach
            </ul>
            <p class="media-card__by">{{ $page->t('projects.featured.by') }}</p>
          </div>
        </li>
        @foreach ($projects as $project)
          <li class="media-card">
            <button type="button" class="media-card__img tile" data-full="{{ asset($project['image']['lg']) }}" data-caption="{{ $project['title'] }}">
              <img src="{{ asset($project['image']['sm']) }}" alt="Photo: {{ $project['title'] }}" width="{{ $project['image']['w'] }}" height="{{ $project['image']['h'] }}" loading="lazy">
              <span class="media-card__badge">{{ Carbon::parse($project['date'])->format('M Y') }}</span>
            </button>
            <div class="media-card__body">
              <p class="media-card__meta">{{ $project['result'] }}</p>
              <h3>{{ $project['title'] }}</h3>
              <p>{{ $project['text'] }}</p>
              <p class="media-card__by">{{ $project['people'] }}</p>
            </div>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- SPYDER web team ------------------------------------------------------------------}}
  <section class="section section--cream" id="web-team" aria-labelledby="web-team-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('web_team.label') }}</p>
        <h2 id="web-team-title">{{ $page->t('web_team.title') }}</h2>
        <p class="lede">{{ $s['web_team']['recognition'] }}</p>
      </div>
      @php
        $members = collect($s['web_team']['members']);
        $developers = $members->where('featured', true);
        $maintainers = $members->where('featured', '!=', true);
      @endphp

      {{-- The two students who built the website: featured cards --}}
      <ul class="dev-grid">
        @foreach ($developers as $member)
          <li class="dev-card">
            <div class="dev-card__photo">
              @if ($member['photo'])
                <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="132" height="132" loading="lazy">
              @else
                <span aria-hidden="true">{{ $initials($member['name']) }}</span>
              @endif
            </div>
            <div class="dev-card__body">
              <p class="dev-card__badge"><x-icon name="code" size="14" /> {{ $member['role'] }}</p>
              <h3>{{ $member['name'] }}</h3>
              @if ($member['batch'])
                <p class="dev-card__batch">{{ $member['batch'] }}</p>
              @endif
              <p class="dev-card__text">{{ $member['text'] }}</p>
              @if (! empty($member['built']))
                <ul class="dev-card__built" aria-label="What {{ $member['name'] }} built">
                  @foreach ($member['built'] as $item)
                    <li><x-icon name="check" size="13" /> {{ $item }}</li>
                  @endforeach
                </ul>
              @endif
              @if ($member['linkedin'])
                <a class="dev-card__link" href="{{ $member['linkedin'] }}" target="_blank" rel="noopener"><x-icon name="linkedin" size="15" /> LinkedIn <x-icon name="arrow-up-right" size="14" /></a>
              @endif
            </div>
          </li>
        @endforeach
      </ul>

      @if ($maintainers->isNotEmpty())
        <p class="team-subhead">{{ $page->t('web_team.maintainers_heading') }}</p>
      @endif
      <ul class="team-grid team-grid--center">
        @foreach ($maintainers as $member)
          <li class="team-card">
            <div class="team-card__photo">
              @if ($member['photo'])
                <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="96" height="96" loading="lazy">
              @else
                <span aria-hidden="true">{{ $initials($member['name']) }}</span>
              @endif
            </div>
            <h3>{{ $member['name'] }}</h3>
            <p class="team-card__role">{{ $member['role'] }}</p>
            @if ($member['batch'])
              <p class="team-card__batch">{{ $member['batch'] }}</p>
            @endif
            <p>{{ $member['text'] }}</p>
            @if ($member['linkedin'])
              <a class="text-link" href="{{ $member['linkedin'] }}" target="_blank" rel="noopener"><x-icon name="linkedin" size="15" /> LinkedIn</a>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Association & clubs ------------------------------------------------------------------}}
  <section class="section" id="association" aria-labelledby="association-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('association.label') }}</p>
        <h2 id="association-title">{{ $page->t('association.title') }}</h2>
        <p class="lede">{{ $page->t('association.lede') }}</p>
        <x-facts class="details--spaced" :items="[
            $page->plain('association.name_label') => $dept['association']['name'],
            $page->plain('association.open_to_label') => $page->plain('association.open_to'),
            $page->plain('association.flagship_label') => $page->plain('association.flagship'),
            $page->plain('association.clubs_label') => $dept['association']['clubs'] ?? null,
        ]" />
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('association.image')) }}" alt="{{ $page->plain('association.alt') }}" loading="lazy">
        @if ($page->plain('association.caption') !== '')
          <figcaption>{{ $page->t('association.caption') }}</figcaption>
        @endif
      </figure>
    </div>
  </section>

  {{-- Activities -------------------------------------------------------------------------}}
  <section class="section section--mint" aria-labelledby="activities-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('activities.label') }}</p>
        <h2 id="activities-title">{{ $page->t('activities.title') }}</h2>
      </div>
      <div class="grid grid--3">
        @foreach ($page->get('activities.items', []) as $activity)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
            <h3>{{ $page->format($activity['title']) }}</h3>
            <p>{{ $page->format($activity['text']) }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Coding activities --------------------------------------------------------------------}}
  <section class="section" id="coding" aria-labelledby="coding-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('coding.label') }}</p>
        <h2 id="coding-title">{{ $page->t('coding.title') }}</h2>
        <p class="lede">{{ $page->t('coding.lede') }}</p>
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('coding.items', []) as $item)
          <a class="card card--hover" href="{{ $item_link($item['link'] ?? '') }}">
            <span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span>
            <h3>{{ $page->format($item['title']) }}</h3>
            <p>{{ $page->format($item['text']) }}</p>
            <p class="card-meta text-link">{{ $page->t('coding.more_text') }} <x-icon name="arrow-right" size="15" /></p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Certifications & internships ---------------------------------------------------------}}
  <section class="section section--sky" id="certifications" aria-labelledby="certifications-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">{{ $page->t('certifications.label') }}</p>
        <h2 id="certifications-title">{{ $page->t('certifications.title') }}</h2>
        <p class="lede">{{ $page->t('certifications.lede') }}</p>
        <ul class="cert-list cert-list--spaced">
          @foreach ($page->get('certifications.items', []) as $certification)
            <li class="cert"><x-icon name="award" size="18" /> {{ $page->format($certification) }}</li>
          @endforeach
        </ul>
        <x-campus-photo :src="$page->get('certifications.image')" class="photo--inline" :alt="$page->plain('certifications.alt')" />
      </div>
      <div class="card">
        <span class="card__icon"><x-icon name="briefcase" size="24" /></span>
        <h3>{{ $page->t('internships.title') }}</h3>
        <p>{{ $page->t('internships.text') }}</p>
        <ul class="check-list">
          @foreach ($page->get('internships.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $page->format($point) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('careers') }}#internships">{{ $page->t('internships.link_text') }} <x-icon name="arrow-right" size="15" /></a></p>
      </div>
    </div>
  </section>

  {{-- Contributions -------------------------------------------------------------------------}}
  <section class="section" id="contributions" aria-labelledby="contributions-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('contributions.label') }}</p>
          <h2 id="contributions-title">{{ $page->t('contributions.title') }}</h2>
          <p class="lede">{{ $page->t('contributions.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('contributions.image')" :caption="$page->plain('contributions.caption')" :alt="$page->plain('contributions.alt')" />
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('contributions.items', []) as $c)
          @if ($item = $bySlug->get($c['achievement'] ?? ''))
            <article class="card card--hover">
              <span class="card__icon"><x-icon :name="$c['icon']" size="22" /></span>
              <h3>{{ $item['title'] }}</h3>
              <p>{{ $item['text'] }}</p>
              <p class="card-meta"><strong>{{ $item['people'] }}</strong> &middot; {{ Carbon::parse($item['date'])->format('M Y') }}</p>
            </article>
          @endif
        @endforeach
      </div>
      <div class="note" role="note">
        <x-icon name="users" />
        <p>{{ $page->t('contributions.note') }}</p>
      </div>
    </div>
  </section>

  {{-- First-year tips ----------------------------------------------------------------------}}
  <section class="section section--cream" id="first-year" aria-labelledby="firstyear-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('first_year.label') }}</p>
        <h2 id="firstyear-title">{{ $page->t('first_year.title') }}</h2>
        <p class="lede">{{ $page->t('first_year.lede') }}</p>
      </div>
      <ul class="journey journey--auto">
        @foreach ($page->get('first_year.tips', []) as $tip)
          <li class="journey__step">
            <span class="card__icon"><x-icon :name="$tip['icon']" size="22" /></span>
            <h3>{{ $page->format($tip['title']) }}</h3>
            <p>{{ $page->format($tip['text']) }}</p>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Get involved -------------------------------------------------------------------------}}
  <section class="section" aria-labelledby="involved-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('involved.label') }}</p>
          <h2 id="involved-title">{{ $page->t('involved.title') }}</h2>
          <p class="lede">{{ $page->t('involved.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('involved.image')" :caption="$page->plain('involved.caption')" :alt="$page->plain('involved.alt')" />
      </div>
      <ol class="steps">
        @foreach ($page->get('involved.steps', []) as $step)
          <li><strong>{{ $page->format($step['title']) }}</strong><p>{{ $page->format($step['text']) }}</p></li>
        @endforeach
      </ol>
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
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
