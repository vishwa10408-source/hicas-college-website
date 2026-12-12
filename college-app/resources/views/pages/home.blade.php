{{--
    Home page of the B.Sc. IT department website.
    Facts come from config/: department.php ($dept), spyder.php, achievements.php, gallery.php, news.php.
    Anything not confirmed is left out; every number is counted from that data.
--}}
@extends('layouts.public')

@section('description', 'B.Sc. Information Technology at Hindusthan College of Arts & Science, Coimbatore: programming, networks, databases, cybersecurity and cloud, taught through hands-on lab work.')

@push('head')
  <link rel="preload" as="image" href="{{ asset('assets/images/spyder/spyder-2026-stage-sm.webp') }}">
@endpush

@php
    use App\Support\SiteLink;
    use Illuminate\Support\Carbon;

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
    $featured = [
        $photoBySlug('spyder-2026-stage'),
        ['caption' => $bySlug['jarvis-2025-overall']['title'], 'image' => $bySlug['jarvis-2025-overall']['image']],
        ['caption' => $bySlug['devfest-2025']['title'], 'image' => $bySlug['devfest-2025']['image']],
        $photoBySlug('spyder-2025-group'),
        $photoBySlug('spyder-2019-winners'),
        ['caption' => $bySlug['sih-2024-finalists']['title'], 'image' => $bySlug['sih-2024-finalists']['image']],
        $photoBySlug('spyder-2024-stage'),
        ['caption' => $bySlug['adividya-2026-debate']['title'], 'image' => $bySlug['adividya-2026-debate']['image']],
    ];

    $focusAreas = [
        ['icon' => 'code', 'title' => 'Programming & Software Development',
         'text' => 'Write working code from the first semester, then learn how real software is designed, tested and maintained.',
         'tags' => ['Python', 'Java', 'C / C++']],
        ['icon' => 'layout', 'title' => 'Web & Mobile Applications',
         'text' => 'Build responsive websites and web applications, from the user interface to the server and database behind it.',
         'tags' => ['HTML & CSS', 'JavaScript', 'PHP']],
        ['icon' => 'database', 'title' => 'Databases & Data Management',
         'text' => 'Design databases, write efficient queries and understand how organisations store and protect their data.',
         'tags' => ['SQL', 'MySQL', 'Data modelling']],
        ['icon' => 'network', 'title' => 'Computer Networks',
         'text' => 'Understand how computers communicate, and how networks are planned, configured and kept running.',
         'tags' => ['TCP/IP', 'Routing', 'Administration']],
        ['icon' => 'shield', 'title' => 'Cybersecurity',
         'text' => 'Learn the principles of securing systems and data, and the responsible, ethical practice of security work.',
         'tags' => ['Security basics', 'Cryptography', 'Ethics']],
        ['icon' => 'cpu', 'title' => 'AI, Data & Cloud',
         'text' => 'Get introduced to data analytics, machine learning concepts and the cloud platforms modern applications run on.',
         'tags' => ['Analytics', 'ML concepts', 'Cloud']],
    ];

    $journey = [
        ['year' => 'Year 1', 'title' => 'Foundations',
         'text' => 'Build the base every IT professional needs: logic, programming and how computers work.',
         'items' => ['Programming fundamentals', 'Computer organisation', 'Mathematics for computing', 'Communication skills']],
        ['year' => 'Year 2', 'title' => 'Build',
         'text' => 'Move from small programs to complete applications backed by real data.',
         'items' => ['Object-oriented programming', 'Data structures', 'Database management systems', 'Web technologies']],
        ['year' => 'Year 3', 'title' => 'Specialise & ship',
         'text' => 'Go deeper into systems and security, and deliver a full project of your own.',
         'items' => ['Computer networks', 'Software engineering', 'Security & cloud topics', 'Final-year project']],
    ];

    $activities = [
        ['icon' => 'trophy', 'title' => 'Hackathons & coding contests', 'text' => 'Solve problems against the clock and learn to work as a team.'],
        ['icon' => 'mic', 'title' => 'Workshops & guest lectures', 'text' => 'Hear from practitioners and pick up tools that go beyond the syllabus.'],
        ['icon' => 'presentation', 'title' => 'Technical symposiums', 'text' => 'Present papers and projects, and take part in inter-college events.'],
        ['icon' => 'rocket', 'title' => 'Project showcases', 'text' => 'Turn coursework into portfolio pieces you can show employers.'],
    ];

    // Career paths (general career information, not placement data).
    // 'builds_on' names subject areas from the indicative curriculum on the programme page.
    $careerTracks = ['development' => 'Development', 'infrastructure' => 'Infrastructure', 'data' => 'Data', 'security' => 'Security'];
    $roles = [
        ['icon' => 'code', 'track' => 'development', 'title' => 'Software Developer',
         'text' => 'Design, build and test the applications people and businesses rely on.',
         'skills' => ['Java / Python', 'OOP', 'Testing'], 'builds_on' => 'Programming, OOP, Software engineering'],
        ['icon' => 'layout', 'track' => 'development', 'title' => 'Web Developer',
         'text' => 'Create fast, responsive websites and web apps, from front end to back end.',
         'skills' => ['HTML / CSS / JS', 'PHP', 'MySQL'], 'builds_on' => 'Web technologies, DBMS'],
        ['icon' => 'server', 'track' => 'infrastructure', 'title' => 'System Administrator',
         'text' => 'Keep servers, operating systems and user accounts running smoothly.',
         'skills' => ['Linux', 'Windows Server', 'Scripting'], 'builds_on' => 'Operating systems, Networks'],
        ['icon' => 'network', 'track' => 'infrastructure', 'title' => 'Network Engineer',
         'text' => 'Design, configure and troubleshoot the networks organisations depend on.',
         'skills' => ['TCP/IP', 'Routing', 'Switching'], 'builds_on' => 'Computer networks'],
        ['icon' => 'database', 'track' => 'data', 'title' => 'Database Administrator',
         'text' => 'Organise, secure and tune the databases behind every application.',
         'skills' => ['SQL', 'Backup', 'Performance'], 'builds_on' => 'DBMS, Data structures'],
        ['icon' => 'bar-chart', 'track' => 'data', 'title' => 'Data Analyst',
         'text' => 'Turn raw data into clear insights that guide better decisions.',
         'skills' => ['SQL', 'Spreadsheets', 'Visualisation'], 'builds_on' => 'DBMS, Mathematics, Analytics'],
        ['icon' => 'shield', 'track' => 'security', 'title' => 'Cybersecurity Analyst',
         'text' => 'Monitor systems, find weaknesses and respond to security threats.',
         'skills' => ['Security basics', 'Networking', 'Linux'], 'builds_on' => 'Information security, Networks'],
        ['icon' => 'cloud', 'track' => 'infrastructure', 'title' => 'Cloud Support Associate',
         'text' => 'Help deploy, monitor and support applications on cloud platforms.',
         'skills' => ['Cloud basics', 'Linux', 'Networking'], 'builds_on' => 'Cloud computing, Operating systems'],
    ];
@endphp

@section('content')

  {{-- Brand intro: full-screen cover - campus photo inside the letters, gold splashes,
       orange cursor trail (site.js) and a scroll-down arrow (styles: site.css "Brand intro") --}}
  <section class="brand-intro" aria-label="{{ $dept['college'] }}" data-cursor-trail>
    <span class="brand-intro__bg" aria-hidden="true"></span>
    <p class="brand-intro__name"><span>Hindusthan</span></p>
    <img class="brand-intro__art" src="{{ asset('assets/images/site/hindusthan-design.webp') }}"
         width="900" height="840" decoding="async" fetchpriority="high"
         alt="Hindusthan Educational and Charitable Trust emblem surrounded by learning doodles">
    <p class="brand-intro__sub">College of Arts &amp; Science &middot; {{ $dept['city'] }} &middot; Since {{ $dept['college_founded'] }}</p>
    <a class="brand-intro__scroll" href="#programme-intro" aria-label="Scroll down to the B.Sc. IT programme">
      <x-icon name="chevron-down" size="26" />
    </a>
  </section>

  {{-- Hero ------------------------------------------------------------------}}
  <section class="hero grid-bg" id="programme-intro">
    <div class="container hero__inner">
      <div>
        <h1>Learn to build the <em>technology</em> the world runs on.</h1>
        <p class="hero__lede">
          The {{ $dept['name'] }} at {{ $dept['college'] }}, {{ $dept['city'] }}, has shaped IT professionals since {{ $dept['department_founded'] }}.
          Programming, networks, databases, cybersecurity and cloud, learned through hands-on lab work, national-level
          symposiums and real projects, so you graduate ready to build, secure and support real systems.
        </p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ route('programme') }}">Explore the programme <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply now <x-icon name="arrow-up-right" size="18" /></a>
        </div>
        <ul class="hero__meta">
          <li><x-icon name="map-pin" size="16" /> {{ $dept['city'] }}, Tamil Nadu</li>
          <li><x-icon name="graduation-cap" size="16" /> {{ $facts['level'] }} degree</li>
          <li><x-icon name="building" size="16" /> Department established {{ $dept['department_founded'] }}</li>
        </ul>
      </div>

      <div class="hero__visual">
        <div class="hero-collage">
          <figure><img src="{{ asset('assets/images/spyder/spyder-2026-stage-sm.webp') }}" alt="SPYDER 2026: organisers, winners and guests on stage" width="760" height="570" fetchpriority="high"></figure>
          <figure><img src="{{ asset('assets/images/achievements/devfest-2025-sm.webp') }}" alt="IT students who organised Google DevFest 2025" width="760" height="570" loading="lazy"></figure>
          <figure><img src="{{ asset('assets/images/achievements/jarvis-2025-overall-sm.webp') }}" alt="IT students with the Jarvis 1.0 overall winners trophy" width="760" height="570" loading="lazy"></figure>
          <div class="hero-badge">
            <span class="fact__icon"><x-icon name="award" /></span>
            <div><strong>Best Department</strong>Recognised by {{ $dept['college'] }}, 2020</div>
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
          <div><dt class="fact__label">Programme</dt><dd class="fact__value">{{ $dept['programme'] }}</dd></div>
        </div>
        <div class="fact">
          <span class="fact__icon"><x-icon name="calendar" /></span>
          <div><dt class="fact__label">Duration</dt><dd class="fact__value">{{ $facts['duration'] }} &middot; {{ $facts['semesters'] }} semesters</dd></div>
        </div>
        @if (filled($facts['intake']))
          <div class="fact">
            <span class="fact__icon"><x-icon name="users" /></span>
            <div><dt class="fact__label">Intake</dt><dd class="fact__value">{{ $facts['intake'] }}</dd></div>
          </div>
        @else
          <div class="fact">
            <span class="fact__icon"><x-icon name="building" /></span>
            <div><dt class="fact__label">College status</dt><dd class="fact__value">{{ $facts['affiliation'] }} college</dd></div>
          </div>
        @endif
        <div class="fact">
          <span class="fact__icon"><x-icon name="file-text" /></span>
          <div><dt class="fact__label">Admissions</dt><dd class="fact__value"><a class="text-link" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply online <x-icon name="arrow-up-right" size="16" /></a></dd></div>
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
          <p class="section-label">News &amp; Events</p>
          <h2 id="news-title">What's happening in the department</h2>
          <p class="lede">The latest announcements, events and results, newest first.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('news') }}">All news <x-icon name="arrow-right" size="18" /></a>
      </div>
      <div class="board">
        <ul class="notice-list">
          @foreach ($announcements as $notice)
            @include('partials.notice', ['notice' => $notice])
          @endforeach
        </ul>

        <article class="spotlight">
          <div class="spotlight__media">
            <img src="{{ asset('assets/images/spyder/spyder-2026-group-sm.webp') }}" alt="SPYDER 2026 participants, volunteers and faculty" width="760" height="428" loading="lazy">
          </div>
          <div class="spotlight__body">
            <span @class(['status-pill', 'is-past' => $spyderPast, 'is-upcoming' => ! $spyderPast])>{{ $spyderPast ? 'Completed' : 'Upcoming' }}</span>
            <h3>{{ $spyder['name'] }} {{ $spyder['edition'] }}</h3>
            <p>{{ $spyder['tagline'] }}, organised every year by the {{ $spyder['organiser'] }}.</p>
            <div class="countdown" data-countdown="{{ $spyderDate->toDateString() }}T09:30:00+05:30" hidden aria-label="Time left until SPYDER">
              <div><strong>00</strong><span>Days</span></div>
              <div><strong>00</strong><span>Hours</span></div>
              <div><strong>00</strong><span>Min</span></div>
              <div><strong>00</strong><span>Sec</span></div>
            </div>
            <ul class="meta-list">
              <li><x-icon name="calendar" size="16" /> <span><strong>{{ $spyderDate->format('j F Y') }}</strong></span></li>
              <li><x-icon name="map-pin" size="16" /> <span>{{ $spyder['venue'] }}</span></li>
              <li><x-icon name="trophy" size="16" /> <span>{{ count($spyder['events']) }} technical &amp; non-technical events</span></li>
            </ul>
            <a class="btn btn--primary btn--sm" href="{{ route('events') }}">Explore SPYDER <x-icon name="arrow-right" size="16" /></a>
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
          <img src="{{ asset('assets/images/spyder/spyder-2023-stage-sm.webp') }}" alt="IT department students and faculty on stage at SPYDER 2023" width="760" height="507" loading="lazy">
        </figure>
        <div class="stack__badge">
          <span class="fact__icon"><x-icon name="building" /></span>
          <div><strong>Since {{ $dept['department_founded'] }}</strong><span>Preparing {{ $dept['graduates_per_year'] }} graduates every year</span></div>
        </div>
      </div>

      <div class="prose">
        <p class="section-label">About the Department</p>
        <h2 id="about-title">Strong fundamentals. Practical skills. Ready for industry.</h2>
        <p class="lede">
          Established in {{ $dept['department_founded'] }} to advance and enhance students to meet the current needs of the industry,
          the {{ $dept['name'] }} offers the {{ $dept['programme'] }} and {{ $dept['pg_programme'] }} programmes.
        </p>
        <p>Internship training, guided project work, a vibrant placement centre and alumni in leading IT companies help students turn skills into careers.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Learning by doing</strong>Concepts are practised in the computer lab, not just learned for exams.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Current, relevant topics</strong>From programming and databases to networks, security and cloud.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>A portfolio, not just a mark sheet</strong>Projects and practical work you can show to employers.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('about') }}">More about the department <x-icon name="arrow-right" size="18" /></a></p>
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
          ['icon' => 'graduation-cap', 'label' => 'Graduates prepared every year', 'value' => rtrim($dept['graduates_per_year'], '+'), 'suffix' => '+'],
          ['icon' => 'trophy', 'label' => 'Achievements listed since '.substr($achievements->last()['date'], 0, 4), 'value' => $achievements->count()],
          ['icon' => 'presentation', 'label' => 'SPYDER editions in our photo archive', 'value' => $editions],
          ['icon' => 'briefcase', 'label' => 'Leading companies where our alumni work', 'value' => count($dept['recruiters'])],
      ];
  @endphp
  <section class="stats" aria-labelledby="stats-title">
    <div class="container">
      <div class="stats__head">
        <h2 id="stats-title">Our Highlights</h2>
        <dl class="stats__since"><dt>Year the department was established</dt><dd>{{ $dept['department_founded'] }}</dd></dl>
      </div>
      <ul class="stats__grid">
        @foreach ($highlightStats as $stat)
          <li class="stat" data-counter>
            <span class="stat__icon"><x-icon :name="$stat['icon']" size="44" /></span>
            <dl><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}@isset($stat['suffix'])<span>{{ $stat['suffix'] }}</span>@endisset</dd></dl>
          </li>
        @endforeach
      </ul>
      <p class="stats__note">Figures from the department's official <a href="{{ $dept['source_url'] }}" target="_blank" rel="noopener">SPYDER website</a> and the lists on this site.</p>
    </div>
  </section>

  {{-- Department highlights ------------------------------------------------------------}}
  <section class="section" aria-labelledby="highlights-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Department Highlights</p>
          <h2 id="highlights-title">Recognition earned by our students</h2>
          <p class="lede">From the college's Best Department award to national hackathon finals.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">All achievements <x-icon name="arrow-right" size="18" /></a>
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
        <p class="section-label">Focus Areas</p>
        <h2 id="focus-title">Six areas that shape a modern IT professional</h2>
        <p class="lede">The programme covers the full stack of information technology, from writing code to running the systems it lives on.</p>
      </div>
      <div class="grid grid--3">
        @foreach ($focusAreas as $area)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$area['icon']" size="24" /></span>
            <h3>{{ $area['title'] }}</h3>
            <p>{{ $area['text'] }}</p>
            <ul class="chip-list" aria-label="Example topics">
              @foreach ($area['tags'] as $tag)
                <li class="chip">{{ $tag }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
      <p class="small-note">Topics and tools shown are indicative. The official syllabus defines the exact course content.</p>
    </div>
  </section>

  {{-- SPYDER symposium ----------------------------------------------------------------}}
  <section class="section feature-dark" aria-labelledby="spyder-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Flagship Event</p>
        <h2 id="spyder-title">{{ $spyder['name'] }}: our {{ strtolower($spyder['tagline']) }}</h2>
        <p class="lede">Every year the department hosts SPYDER to encourage UG and PG students to come up with technical ideas, with a mix of technical and non-technical events for students from colleges across the region.</p>
        <ul class="event-chips">
          @foreach ($spyder['events'] as $event)
            <li><x-icon :name="$event['icon']" size="14" /> {{ $event['name'] }}</li>
          @endforeach
        </ul>
        <dl class="fact-row">
          <div><dt>{{ $spyder['edition'] }} edition</dt><dd>{{ $spyderDate->format('j M Y') }}</dd></div>
          <div><dt>Venue</dt><dd>{{ $spyder['venue'] }}</dd></div>
          <div><dt>Prizes</dt><dd>Medals, cash &amp; certificates</dd></div>
        </dl>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ route('events') }}">Events, rules &amp; schedule <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}#spyder">SPYDER photos</a>
        </div>
      </div>
      <div class="photo-stack" data-gallery>
        @foreach (['spyder-2026-ceremony', 'spyder-2024-webteam', 'spyder-2021-address'] as $slug)
          @php $photo = $photoBySlug($slug); @endphp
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
          <p class="section-label">Student Achievements</p>
          <h2 id="recent-title">Latest wins and recognitions</h2>
          <p class="lede">Technical contests, cultural stages and sports fields: our students bring home results.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">See all {{ $achievements->count() }} <x-icon name="arrow-right" size="18" /></a>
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
        <p class="section-label">Your Three-Year Journey</p>
        <h2 id="journey-title">From first program to final project</h2>
        <p class="lede">Each year builds on the last, so skills grow steadily from fundamentals to real-world projects.</p>
      </div>
      <ol class="journey">
        @foreach ($journey as $step)
          <li class="journey__step">
            <span class="journey__year">{{ $step['year'] }}</span>
            <h3>{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
            <ul>
              @foreach ($step['items'] as $item)
                <li><x-icon name="check" size="15" /> {{ $item }}</li>
              @endforeach
            </ul>
          </li>
        @endforeach
      </ol>
      <p class="journey__note">Indicative overview. <a class="text-link" href="{{ route('programme') }}#curriculum">See the curriculum <x-icon name="arrow-right" size="15" /></a></p>
    </div>
  </section>

  {{-- Featured gallery ------------------------------------------------------------------}}
  <section class="section" aria-labelledby="gallery-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Featured Gallery</p>
          <h2 id="gallery-title">Moments from the department</h2>
          <p class="lede">Select a photo to view it full size.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('gallery') }}">Open the gallery <x-icon name="arrow-right" size="18" /></a>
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
        <p class="section-label">Labs &amp; Facilities</p>
        <h2 id="facilities-title">Space and tools to practise what you learn</h2>
        <p class="lede">Students learn on campus with access to computer laboratories, development software and the college's learning resources.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="monitor" size="16" /></span><div><strong>Computer laboratories</strong>For programming, database, networking and project work.</div></li>
          <li><span class="check-list__icon"><x-icon name="terminal" size="16" /></span><div><strong>Development tools</strong>Editors, compilers, database servers and other industry-standard software.</div></li>
          <li><span class="check-list__icon"><x-icon name="book-open" size="16" /></span><div><strong>Library &amp; e-resources</strong>Books, journals and digital resources for coursework and projects.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('facilities') }}">Explore labs &amp; facilities <x-icon name="arrow-right" size="18" /></a></p>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/site/seminar-hall.jpg') }}" alt="Students attending a session in the college seminar hall" width="1400" height="933" loading="lazy">
        <figcaption>Seminar hall, {{ $dept['college'] }}</figcaption>
      </figure>
    </div>
  </section>

  {{-- Student life -------------------------------------------------------------}}
  <section class="section section--cream" aria-labelledby="life-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Student Corner</p>
          <h2 id="life-title">Learning doesn't stop at the classroom door</h2>
          <p class="lede">Clubs, contests and events give you room to experiment, lead and grow alongside people who share your interests.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('student-life') }}">Visit the Student Corner <x-icon name="arrow-right" size="18" /></a>
      </div>
      <div class="split split--top">
        <div class="mosaic">
          <figure class="photo"><img src="{{ asset('assets/images/spyder/spyder-2025-volunteers-sm.webp') }}" alt="The SPYDER 2025 student volunteer team" width="760" height="506" loading="lazy"></figure>
          <figure class="photo"><img src="{{ asset('assets/images/achievements/sih-2024-finalists-sm.webp') }}" alt="The Smart India Hackathon 2024 finalist team" width="760" height="570" loading="lazy"></figure>
          <figure class="photo"><img src="{{ asset('assets/images/achievements/adividya-2026-debate-sm.webp') }}" alt="Students with their ADIVIDYA 2026 prizes" width="760" height="570" loading="lazy"></figure>
        </div>
        <div class="grid grid--2">
          @foreach ($activities as $activity)
            <article class="card">
              <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
              <h3>{{ $activity['title'] }}</h3>
              <p>{{ $activity['text'] }}</p>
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
          <span class="event-strip__go">See the event <x-icon name="arrow-right" size="16" /></span>
        </a>
      @endif
    </div>
  </section>

  {{-- Careers -------------------------------------------------------------------}}
  <section class="section" aria-labelledby="careers-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Career Paths</p>
          <h2 id="careers-title">Where a B.Sc. IT can take you</h2>
          <p class="lede">IT graduates work in almost every industry. These are some of the roles the programme prepares you to grow into.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('careers') }}">Careers &amp; higher studies <x-icon name="arrow-right" size="18" /></a>
      </div>
      {{-- Filter tabs: shown only when JavaScript runs (site.js "Career filter"); without JS every card is visible --}}
      <div class="career-filter" role="group" aria-label="Filter careers by area" data-career-filter hidden>
        <button type="button" class="career-filter__btn" data-track="all" aria-pressed="true">All roles</button>
        @foreach ($careerTracks as $key => $label)
          <button type="button" class="career-filter__btn" data-track="{{ $key }}" aria-pressed="false">{{ $label }}</button>
        @endforeach
      </div>

      <ul class="careers-grid" data-career-grid>
        @foreach ($roles as $role)
          <li class="career-card" data-track="{{ $role['track'] }}">
            <div class="career-card__top">
              <span class="career-card__icon"><x-icon :name="$role['icon']" size="24" /></span>
              <span class="career-card__track">{{ $careerTracks[$role['track']] }}</span>
            </div>
            <h3 class="career-card__title"><a href="{{ route('careers') }}">{{ $role['title'] }}</a></h3>
            <p class="career-card__text">{{ $role['text'] }}</p>
            <ul class="career-card__skills" aria-label="Key skills">
              @foreach ($role['skills'] as $skill)
                <li>{{ $skill }}</li>
              @endforeach
            </ul>
            <p class="career-card__builds"><x-icon name="book-open" size="15" /> <span><strong>Builds on:</strong> {{ $role['builds_on'] }}</span></p>
          </li>
        @endforeach
      </ul>

      <div class="panel-title panel-title--spaced">
        <h3><x-icon name="briefcase" size="20" /> Where our alumni work</h3>
        <a class="text-link" href="{{ route('careers') }}">Placements <x-icon name="arrow-right" size="16" /></a>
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
        <p class="section-label">Quick Access</p>
        <h2 id="quick-title">Find what you need</h2>
      </div>
      <ul class="quick-grid">
        <li><a class="quick-link" href="{{ route('programme') }}#curriculum"><span class="card__icon"><x-icon name="book-open" size="22" /></span><span><strong>Curriculum</strong><small>What you study, year by year</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ route('events') }}"><span class="card__icon"><x-icon name="sparkles" size="22" /></span><span><strong>SPYDER symposium</strong><small>Events, rules and schedule</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ route('achievements') }}"><span class="card__icon"><x-icon name="trophy" size="22" /></span><span><strong>Achievements</strong><small>{{ $achievements->count() }} recognitions</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ route('gallery') }}"><span class="card__icon"><x-icon name="image" size="22" /></span><span><strong>Photo gallery</strong><small>Events and activities</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ route('faculty') }}"><span class="card__icon"><x-icon name="users" size="22" /></span><span><strong>Faculty</strong><small>Teachers and mentors</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ route('news') }}#downloads"><span class="card__icon"><x-icon name="download" size="22" /></span><span><strong>Downloads</strong><small>Syllabus, rules and forms</small></span><x-icon name="arrow-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ $spyder['certificate_url'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="award" size="22" /></span><span><strong>E-certificates</strong><small>SPYDER participants</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="graduation-cap" size="22" /></span><span><strong>Admissions</strong><small>Apply online</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
      </ul>
    </div>
  </section>

  {{-- FAQ ---------------------------------------------------------------------}}
  <section class="section section--sky" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Questions &amp; Answers</p>
        <h2 id="faq-title">Frequently asked questions</h2>
      </div>
      @include('partials.faq')
    </div>
  </section>

  {{-- Call to action ----------------------------------------------------------}}
  <section class="section section--tight">
    <div class="container">
      <div class="cta cta--photo">
        <div class="cta__bg" aria-hidden="true">
          <img src="{{ asset('assets/images/campus/students-brochure-sm.webp') }}"
               srcset="{{ asset('assets/images/campus/students-brochure-sm.webp') }} 800w, {{ asset('assets/images/campus/students-brochure-lg.webp') }} 1600w"
               sizes="(max-width: 1240px) 100vw, 1200px" alt="" width="800" height="533" loading="lazy" decoding="async">
        </div>
        <div>
          <h2>Ready to start your journey in IT?</h2>
          <p>Applications for {{ $dept['college'] }} are made online through the college admission portal.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply now <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('contact') }}">Contact us</a>
        </div>
      </div>
    </div>
  </section>

@endsection
