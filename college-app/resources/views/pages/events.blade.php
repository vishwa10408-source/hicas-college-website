{{--
    Events & activities: the SPYDER national-level technical symposium (config/spyder.php),
    featured events such as Hilaricas and the department event list (config/department.php),
    and the kinds of activities the department runs.
    "Upcoming" / "completed" is worked out from the dates, so nothing goes stale.
--}}
@extends('layouts.public')

@section('title', 'Events & SPYDER Symposium')
@section('description', 'SPYDER, the national-level technical symposium of the Department of IT, Hindusthan College of Arts & Science: events, rules, schedule, prizes, organisers and past editions.')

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

    $activities = [
        ['icon' => 'globe', 'title' => 'Inter-college competitions', 'text' => 'Students compete at symposiums across Tamil Nadu.',
         'examples' => ['jarvis-2025-overall', 'techkriti-2024', 'genesis-2026-web']],
        ['icon' => 'building', 'title' => 'Inter-department competitions', 'text' => 'Contests between the departments of the college.',
         'examples' => ['astound-2026-overall', 'hitron-2023-overall']],
        ['icon' => 'rocket', 'title' => 'Hackathons & ideathons', 'text' => 'Solving real problems under time pressure.',
         'examples' => ['sih-2024-finalists', 'sih-2025-internal', 'eco-tech-ideathon-2025']],
        ['icon' => 'terminal', 'title' => 'Coding competitions', 'text' => 'Debugging and web-designing rounds at SPYDER and other fests.',
         'examples' => ['astound-2025-paper']],
        ['icon' => 'users', 'title' => 'Developer community events', 'text' => 'Organising and volunteering at tech community events.',
         'examples' => ['devfest-2025']],
        ['icon' => 'music', 'title' => 'Cultural activities', 'text' => 'Speech, debate and the Hilaricas cultural fest.',
         'examples' => ['adividya-2026-debate', 'hilaricas-2025-chairman']],
        ['icon' => 'presentation', 'title' => 'Workshops & seminars', 'text' => 'Hands-on sessions on current tools and technologies.', 'examples' => []],
        ['icon' => 'mic', 'title' => 'Guest lectures', 'text' => 'Talks by industry experts and academics.', 'examples' => []],
    ];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Events',
      'title' => $s['name'].' '.$s['edition'].': '.$s['tagline'],
      'lede' => 'The annual symposium of the '.$s['organiser'].', together with the competitions, fests and activities that keep the department busy all year.',
      'image' => 'assets/images/spyder/spyder-2026-stage-lg.webp',
      'chips' => [
          ['icon' => 'calendar', 'text' => $date->format('j F Y')],
          ['icon' => 'map-pin', 'text' => $s['venue']],
          ['icon' => 'trophy', 'text' => count($s['events']).' events'],
          ['icon' => 'image', 'text' => $editions->count().' editions in our gallery'],
      ],
  ])

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        <li><a href="#overview">Overview</a></li>
        <li><a href="#categories">Who can take part</a></li>
        <li><a href="#competitions">Competitions &amp; rules</a></li>
        <li><a href="#schedule">Schedule</a></li>
        <li><a href="#prizes">Prizes</a></li>
        <li><a href="#organisers">Organisers</a></li>
        <li><a href="#editions">Past editions</a></li>
        <li><a href="#hilaricas-2026">Hilaricas</a></li>
        <li><a href="#activities">Activities</a></li>
        @if ($eventList->isNotEmpty())
          <li><a href="#calendar">Event list</a></li>
        @endif
      </ul>
    </div>
  </nav>

  {{-- Overview -----------------------------------------------------------------}}
  <section class="section" id="overview" aria-labelledby="overview-title">
    <div class="container split split--top">
      <div class="prose">
        <p class="section-label">About SPYDER</p>
        <h2 id="overview-title">A national-level stage for student technologists</h2>
        <p class="lede">{{ $s['about'] }}</p>
        <dl class="fact-row fact-row--light">
          <div><dt>When</dt><dd><time datetime="{{ $date->toDateString() }}">{{ $date->format('j F Y') }}</time></dd></div>
          <div><dt>Where</dt><dd>{{ $s['venue'] }}</dd></div>
          <div><dt>Last date to register</dt><dd><time datetime="{{ $deadline->toDateString() }}">{{ $deadline->format('j F Y') }}</time></dd></div>
        </dl>
        <div class="hero__actions">
          @if ($registrationOpen)
            <a class="btn btn--primary" href="{{ $s['registration_url'] }}" target="_blank" rel="noopener">Register now <x-icon name="arrow-up-right" size="18" /></a>
          @else
            <a class="btn btn--primary" href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">Get your e-certificate <x-icon name="arrow-up-right" size="18" /></a>
          @endif
          <a class="btn btn--ghost" href="{{ $s['website'] }}" target="_blank" rel="noopener">Official SPYDER website <x-icon name="arrow-up-right" size="18" /></a>
        </div>
      </div>

      <article class="spotlight">
        <div class="spotlight__media">
          <img src="{{ asset('assets/images/spyder/spyder-2026-group-sm.webp') }}" alt="SPYDER 2026 participants, volunteers and faculty in the hall" width="760" height="428" loading="lazy">
        </div>
        <div class="spotlight__body">
          <span @class(['status-pill', 'is-past' => $isPast, 'is-upcoming' => ! $isPast])>{{ $isPast ? 'Completed' : 'Upcoming' }}</span>
          <h3>{{ $s['name'] }} {{ $s['edition'] }}</h3>
          <p>{{ $isPast ? 'Thank you to every participant, judge and volunteer. Photos from the day are in the gallery.' : 'Registrations are open to UG and PG students. See the rules below before you register.' }}</p>
          <div class="countdown" data-countdown="{{ $date->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until the symposium">
            <div><strong>00</strong><span>Days</span></div>
            <div><strong>00</strong><span>Hours</span></div>
            <div><strong>00</strong><span>Min</span></div>
            <div><strong>00</strong><span>Sec</span></div>
          </div>
          <ul class="meta-list">
            <li><x-icon name="calendar" size="16" /> <span><strong>{{ $date->format('l, j F Y') }}</strong>, from 9:30 AM</span></li>
            <li><x-icon name="map-pin" size="16" /> <span>{{ $s['venue'] }}, {{ $dept['college'] }}</span></li>
            <li><x-icon name="mail" size="16" /> <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></li>
          </ul>
          <a class="btn btn--ghost-light btn--sm" href="{{ route('gallery') }}#spyder">View SPYDER photos <x-icon name="arrow-right" size="16" /></a>
        </div>
      </article>
    </div>
  </section>

  {{-- Categories -----------------------------------------------------------------}}
  <section class="section section--mint" id="categories" aria-labelledby="categories-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Participation</p>
        <h2 id="categories-title">Who can take part</h2>
        <p class="lede">SPYDER welcomes students from other colleges, while the inter-department and cultural rounds are for Hindusthan College students.</p>
      </div>
      @include('partials.spyder-who-cards')
    </div>
  </section>

  {{-- Competitions -------------------------------------------------------------------}}
  <section class="section" id="competitions" aria-labelledby="competitions-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Competitions &amp; Rules</p>
          <h2 id="competitions-title">Six events, technical and non-technical</h2>
          <p class="lede">{{ count($technical) }} technical and {{ count($nonTechnical) }} non-technical events. Open "View rules" on any event for the full rules as published by the organisers.</p>
        </div>
        <a class="btn btn--ghost" href="mailto:{{ $s['submission_email'] }}">Submissions: {{ $s['submission_email'] }}</a>
      </div>

      <ul class="event-cards">
        @foreach ([...$technical, ...$nonTechnical] as $event)
          @include('partials.spyder-event', ['event' => $event])
        @endforeach
      </ul>

      <div class="note" role="note" id="paper-tracks">
        <x-icon name="file-text" />
        <div>
          <p><strong>Paper presentation themes</strong> (not limited to):</p>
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
        <p class="section-label">Event Schedule</p>
        <h2 id="schedule-title">The symposium day at a glance</h2>
        <p class="lede">Times as published for {{ $s['name'] }} {{ $s['edition'] }}.</p>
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
        @foreach (['spyder-2025-dais' => 'SPYDER 2025: guests on the dais', 'spyder-2023-release' => 'SPYDER 2023: release on stage', 'spyder-2019-winners' => 'SPYDER 2019: winners with the trophy'] as $file => $caption)
          <figure>
            <button type="button" class="tile" data-full="{{ asset('assets/images/spyder/'.$file.'-lg.webp') }}" data-caption="{{ $caption }}">
              <img src="{{ asset('assets/images/spyder/'.$file.'-sm.webp') }}" alt="{{ $caption }}" loading="lazy">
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
        <p class="section-label">Prizes &amp; Certificates</p>
        <h2 id="prizes-title">Medals, cash prizes and certificates</h2>
        <p class="lede">Winners take home medals and cash prizes; every participant receives a certificate.</p>
      </div>
      <div class="prize-grid">
        @foreach ($s['prizes'] as $prize)
          <article class="prize">
            @if ($prize['title'] === 'Medals')
              <div class="medals" aria-hidden="true"><span class="medal medal--gold">Gold</span><span class="medal medal--silver">Silver</span><span class="medal medal--bronze">Bronze</span></div>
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
        <h3 class="subhead">{{ $s['name'] }} {{ $s['edition'] }} results</h3>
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
        <p>
          Prize amounts are announced by the organisers on the symposium day.
          Participants can <a href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">download their e-certificate</a> with their registered email address.
        </p>
      </div>
    </div>
  </section>

  {{-- Organisers -------------------------------------------------------------------------}}
  <section class="section" id="organisers" aria-labelledby="organisers-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Organising Team</p>
        <h2 id="organisers-title">Student organisers of {{ $s['name'] }} {{ $s['edition'] }}</h2>
        <p class="lede">UG and PG students of the department plan and run the symposium, guided by the faculty.</p>
      </div>
      <div class="people-cols">
        @foreach ($s['organisers'] as $level => $people)
          <div>
            <h3><x-icon name="users" size="20" /> {{ $level === 'UG' ? 'Undergraduate (B.Sc. IT)' : 'Postgraduate (M.Sc. IT)' }}</h3>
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
            Faculty coordinators: {{ collect($s['faculty_coordinators'])->pluck('name')->implode(', ') }}.
          @endif
          The students who built the SPYDER website are featured in the <a href="{{ route('student-life') }}#web-team">Student Corner</a>.
        </p>
      </div>
    </div>
  </section>

  {{-- Past editions ------------------------------------------------------------------------}}
  <section class="section section--sky" id="editions" aria-labelledby="editions-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Through the Years</p>
          <h2 id="editions-title">{{ $editions->count() }} editions of SPYDER in pictures</h2>
          <p class="lede">From {{ $editions->keys()->last() }} to {{ $editions->keys()->first() }}: select a photo to browse every edition.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('gallery') }}#spyder">Open the full gallery <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="highlight-grid highlight-grid--4" data-gallery>
        @foreach ($editions as $year => $items)
          @php $cover = $items->first(); @endphp
          <li>
            <button type="button" class="hl-card tile" data-full="{{ asset($cover['image']['lg']) }}" data-caption="{{ $cover['caption'] }}">
              <img src="{{ asset($cover['image']['sm']) }}" alt="{{ $cover['caption'] }}" loading="lazy">
              <span class="hl-card__body">
                <span class="hl-card__tag">{{ $items->count() }} photos</span>
                <span class="hl-card__title">SPYDER {{ $year }}</span>
                <span class="hl-card__text">{{ \Illuminate\Support\Str::after($cover['caption'], ': ') }}</span>
              </span>
            </button>
          </li>
        @endforeach
      </ul>
      <p class="source-note"><x-icon name="image" size="16" /> Photos from the official <a href="{{ config('gallery.source_url') }}" target="_blank" rel="noopener">SPYDER gallery</a>.</p>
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
            <span class="event-feature__zoom"><x-icon name="image" size="16" /> View poster</span>
          </button>
        </div>
        <div class="event-feature__body">
          <p class="section-label">Featured Event</p>
          <div class="event-feature__meta">
            <span class="event-feature__status {{ $featurePast ? 'is-past' : 'is-upcoming' }}">{{ $featurePast ? 'Past event' : 'Upcoming' }}</span>
            <span class="event-feature__type">{{ $feature['type'] }}</span>
          </div>
          <h2 id="{{ $feature['slug'] }}-title">{{ $feature['name'] }}</h2>
          <p class="event-feature__tagline">&ldquo;{{ $feature['tagline'] }}&rdquo;</p>
          <p class="lede">{{ $feature['summary'] }}</p>
          @foreach ($feature['details'] as $paragraph)
            <p>{{ $paragraph }}</p>
          @endforeach

          <dl class="event-feature__facts">
            <div><dt><x-icon name="calendar" size="18" /> Date</dt><dd><time datetime="{{ $featureDate->toDateString() }}">{{ $featureDate->format('j F Y') }}</time></dd></div>
            <div><dt><x-icon name="map-pin" size="18" /> Venue</dt><dd>{{ $feature['venue'] }}</dd></div>
            <div><dt><x-icon name="users" size="18" /> Guests</dt><dd>{{ $feature['guests'] }}</dd></div>
          </dl>

          <ul class="chip-list event-feature__chips" aria-label="Event categories">
            @foreach ($feature['highlights'] as $highlight)
              <li class="chip">{{ $highlight }}</li>
            @endforeach
          </ul>

          @if (str_starts_with($feature['slug'], 'hilaricas'))
            <p><a class="btn btn--primary" href="{{ route('hilaricas') }}">All HiLARICAS events, rules &amp; prizes <x-icon name="arrow-right" size="18" /></a></p>
          @endif
          <a class="text-link" href="{{ $feature['source_url'] }}" target="_blank" rel="noopener">Read the official event post <x-icon name="arrow-up-right" size="15" /></a>
        </div>
      </div>
    </section>
  @endforeach

  {{-- Activities -----------------------------------------------------------------------------}}
  <section class="section" id="activities" aria-labelledby="activities-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Department Activities</p>
          <h2 id="activities-title">Beyond SPYDER: activities all year round</h2>
          <p class="lede">Real examples from the department's record. Select one to read the full story.</p>
        </div>
        <x-campus-photo name="college-event-stage" alt="Guests and students on stage at a college event in the auditorium" />
      </div>
      <div class="grid grid--4">
        @foreach ($activities as $activity)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
            <h3>{{ $activity['title'] }}</h3>
            <p>{{ $activity['text'] }}</p>
            @if ($activity['examples'])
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
          <p class="section-label">Events &amp; Announcements</p>
          <h2 id="calendar-title">What's happening in the department</h2>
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
          <h2>Questions about SPYDER?</h2>
          <p>Write to the organisers at {{ $s['email'] }}, or browse photos from every edition.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="mailto:{{ $s['email'] }}">Email the organisers <x-icon name="mail" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">Photo gallery</a>
        </div>
      </div>
    </div>
  </section>
@endsection
