{{--
    Student Corner: student projects, the SPYDER website team, clubs and coding activities,
    certifications and internships, student contributions, and tips for new students.
    Projects come from config/achievements.php (category "projects"); the web team from
    config/spyder.php. Events and the photo gallery have their own pages.
    Motion (reveals, active section in the menu bar, developer photo rings, tilt):
    public/js/site.js (shared motion), public/js/student-life.js + the "14c" section of public/css/site.css. Static for visitors
    who prefer reduced motion.
--}}
@extends('layouts.public')

@section('title', 'Student Corner')
@section('description', 'Student Corner of the Department of IT, Hindusthan College of Arts & Science: student projects, the SPYDER web team, clubs, coding activities, certifications and internships.')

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

    $activities = [
        ['icon' => 'trophy', 'title' => 'Hackathons & coding contests', 'text' => 'Team up to solve problems under time pressure and sharpen your programming.'],
        ['icon' => 'mic', 'title' => 'Workshops & guest lectures', 'text' => 'Learn current tools and hear how IT work looks from the inside.'],
        ['icon' => 'presentation', 'title' => 'Technical symposiums', 'text' => 'Present papers and projects and compete in inter-college technical events.'],
        ['icon' => 'building', 'title' => 'Industrial visits', 'text' => 'See how technology is used in real organisations.'],
        ['icon' => 'rocket', 'title' => 'Project showcases', 'text' => 'Show your best work to peers, faculty and visitors.'],
        ['icon' => 'users', 'title' => 'Peer learning', 'text' => 'Study groups and seniors helping juniors through tricky topics.'],
    ];

    $coding = [
        ['icon' => 'terminal', 'title' => 'Debugging', 'text' => 'Find and fix errors in C, Java, DBMS and Python programs against the clock, a SPYDER favourite.', 'link' => route('events').'#debugging'],
        ['icon' => 'layout', 'title' => 'Web designing', 'text' => 'Build a multi-page website on an on-the-spot topic; IT students won prizes at Genesis 2K26 and Jarvis 1.0.', 'link' => route('events').'#web-designing'],
        ['icon' => 'lightbulb', 'title' => 'Ideathons', 'text' => 'Pitch and prototype ideas; IT teams won First Prize and Best Prototype at the Eco-Tech Ideathon.', 'link' => route('achievements').'#eco-tech-ideathon-2025'],
        ['icon' => 'rocket', 'title' => 'Smart India Hackathon', 'text' => 'National finalists in 2024, and three teams in the internal Top 10 in 2025.', 'link' => route('achievements').'#sih-2024-finalists'],
    ];

    $contributions = [
        ['slug' => 'devfest-2025', 'icon' => 'users'],
        ['slug' => 'hilaricas-2025-chairman', 'icon' => 'star'],
        ['slug' => 'ncc-ebsb-camp-2024', 'icon' => 'flag'],
        ['slug' => 'mass-green-2019', 'icon' => 'leaf'],
    ];

    $certifications = ['Networking (e.g. Cisco CCNA)', 'Cloud (e.g. AWS, Microsoft Azure fundamentals)', 'Security (e.g. CompTIA Security+)', 'Data analytics', 'Programming language certifications', 'NPTEL / SWAYAM online courses'];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Student Corner',
      'title' => 'Code, create and connect beyond the classroom',
      'lede' => 'Software built for the college, websites run by students, hackathon finals and the people who make every event happen.',
      'image' => 'assets/images/spyder/spyder-2025-volunteers-lg.webp',
      'chips' => [
          ['icon' => 'code', 'text' => ($projects->count() + 1).' student-built software projects'],
          ['icon' => 'users', 'text' => (count($s['organisers']['UG']) + count($s['organisers']['PG'])).' SPYDER student organisers'],
          ['icon' => 'trophy', 'text' => 'Smart India Hackathon finalists'],
      ],
  ])

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        <li><a href="#projects">Student projects</a></li>
        <li><a href="#web-team">SPYDER web team</a></li>
        <li><a href="#association">Association &amp; clubs</a></li>
        <li><a href="#coding">Coding activities</a></li>
        <li><a href="#certifications">Certifications &amp; internships</a></li>
        <li><a href="#contributions">Contributions</a></li>
        <li><a href="#first-year">First-year guide</a></li>
      </ul>
    </div>
  </nav>

  {{-- Student projects -------------------------------------------------------------}}
  <section class="section" id="projects" aria-labelledby="projects-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Student Projects</p>
          <h2 id="projects-title">Software our students built for the college</h2>
          <p class="lede">Real applications in daily use, designed and developed by IT students.</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('achievements') }}">All achievements <x-icon name="arrow-right" size="18" /></a>
      </div>
      <ul class="grid grid--3" data-gallery>
        <li class="media-card media-card--wide">
          <button type="button" class="media-card__img tile" data-full="{{ asset($s['web_team']['photo'].'-lg.webp') }}" data-caption="The SPYDER website development team honoured on stage">
            @php [$teamW, $teamH] = @getimagesize(public_path($s['web_team']['photo'].'-sm.webp')) ?: [null, null]; @endphp
            <img src="{{ asset($s['web_team']['photo'].'-sm.webp') }}" alt="The SPYDER website development team honoured on stage" @if ($teamW) width="{{ $teamW }}" height="{{ $teamH }}" @endif loading="lazy">
            <span class="media-card__badge">Jan 2024</span>
          </button>
          <div class="media-card__body">
            <p class="media-card__meta">Live event platform</p>
            <h3>SPYDER event website</h3>
            <p>The symposium website, with online registration and automatic e-certificate generation, built and maintained by IT students.</p>
            <ul class="chip-list media-card__chips" aria-label="Website features">
              <li class="chip">Online registration</li>
              <li class="chip">E-certificate generation</li>
              <li class="chip">Event rules &amp; schedule</li>
            </ul>
            <p class="media-card__by">Karthick N, Syed Riyaas S &middot; maintained by Pravinth N, Kalaiselvi S</p>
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
        <p class="section-label">Website Developers</p>
        <h2 id="web-team-title">The students behind the SPYDER website</h2>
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
        <p class="team-subhead">Website maintainers</p>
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
        <p class="section-label">Student Association</p>
        <h2 id="association-title">Run by students, for students</h2>
        <p class="lede">
          The department's student association gives IT students a platform to organise technical events,
          invite speakers and lead initiatives of their own, from SPYDER to inter-department contests.
        </p>
        <x-facts class="details--spaced" :items="[
            'Association name' => $dept['association']['name'],
            'Open to' => $dept['programme_short'].' & M.Sc. IT students',
            'Flagship event' => $s['name'].' symposium',
            'Technical clubs' => $dept['association']['clubs'] ?? null,
        ]" />
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/spyder/spyder-2023-team-sm.webp') }}" alt="The SPYDER 2023 student organising team" loading="lazy">
        <figcaption>The SPYDER 2023 organising team</figcaption>
      </figure>
    </div>
  </section>

  {{-- Activities -------------------------------------------------------------------------}}
  <section class="section section--mint" aria-labelledby="activities-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Activities</p>
        <h2 id="activities-title">Ways to learn by doing</h2>
      </div>
      <div class="grid grid--3">
        @foreach ($activities as $activity)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$activity['icon']" size="22" /></span>
            <h3>{{ $activity['title'] }}</h3>
            <p>{{ $activity['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Coding activities --------------------------------------------------------------------}}
  <section class="section" id="coding" aria-labelledby="coding-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Coding Activities</p>
        <h2 id="coding-title">Where students sharpen their skills</h2>
        <p class="lede">Competitive formats that our students practise for, and win.</p>
      </div>
      <div class="grid grid--4">
        @foreach ($coding as $item)
          <a class="card card--hover" href="{{ $item['link'] }}">
            <span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span>
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>
            <p class="card-meta text-link">Learn more <x-icon name="arrow-right" size="15" /></p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Certifications & internships ---------------------------------------------------------}}
  <section class="section section--sky" id="certifications" aria-labelledby="certifications-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">Certifications</p>
        <h2 id="certifications-title">Add industry certifications to your degree</h2>
        <p class="lede">Certifications show employers specific, job-ready skills. Popular choices among IT students:</p>
        <ul class="cert-list cert-list--spaced">
          @foreach ($certifications as $certification)
            <li class="cert"><x-icon name="award" size="18" /> {{ $certification }}</li>
          @endforeach
        </ul>
        <x-campus-photo name="certificates-stage" class="photo--inline" alt="Students receiving certificates on stage at Hindusthan" />
      </div>
      <div class="card">
        <span class="card__icon"><x-icon name="briefcase" size="24" /></span>
        <h3>Internship activities</h3>
        <p>The department offers internship training programmes and supports project work, so students develop their programming skills and gain exposure to an industrial environment.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Look for internships from the second year onwards.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Keep a record of what you built; it becomes your resume.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Check that an organisation is genuine before paying any fee.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('careers') }}#internships">Internship guidance <x-icon name="arrow-right" size="15" /></a></p>
      </div>
    </div>
  </section>

  {{-- Contributions -------------------------------------------------------------------------}}
  <section class="section" id="contributions" aria-labelledby="contributions-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Student Contributions</p>
          <h2 id="contributions-title">Leading beyond the classroom</h2>
          <p class="lede">Organising, volunteering and representing the college: contributions that build leaders.</p>
        </div>
        <x-campus-photo folder="spyder" name="spyder-2021-group" caption="SPYDER 2021" alt="SPYDER 2021: participants and organisers together on stage" />
      </div>
      <div class="grid grid--4">
        @foreach ($contributions as $c)
          @if ($item = $bySlug->get($c['slug']))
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
        <p>Every year, UG and PG students organise SPYDER. Meet the <a href="{{ route('events') }}#organisers">{{ $s['edition'] }} organising team</a>, and see the <a href="{{ route('events') }}#hilaricas-2026">Hilaricas cultural fest</a>.</p>
      </div>
    </div>
  </section>

  {{-- First-year tips ----------------------------------------------------------------------}}
  <section class="section section--cream" id="first-year" aria-labelledby="firstyear-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">First-Year Guide</p>
        <h2 id="firstyear-title">Tips for your first year</h2>
        <p class="lede">Small habits in the first year make the rest of the programme much easier.</p>
      </div>
      <ul class="journey journey--auto">
        <li class="journey__step">
          <span class="card__icon"><x-icon name="terminal" size="22" /></span>
          <h3>Code a little every day</h3>
          <p>Twenty minutes of daily practice beats one long session before an exam.</p>
        </li>
        <li class="journey__step">
          <span class="card__icon"><x-icon name="users" size="22" /></span>
          <h3>Find your study group</h3>
          <p>Explaining a concept to a friend is one of the best ways to learn it.</p>
        </li>
        <li class="journey__step">
          <span class="card__icon"><x-icon name="git-branch" size="22" /></span>
          <h3>Start a GitHub profile</h3>
          <p>Save your programs online from day one; it becomes your portfolio.</p>
        </li>
        <li class="journey__step">
          <span class="card__icon"><x-icon name="mic" size="22" /></span>
          <h3>Say yes to one event</h3>
          <p>Volunteer or take part in at least one department event each semester.</p>
        </li>
        <li class="journey__step">
          <span class="card__icon"><x-icon name="book-open" size="22" /></span>
          <h3>Use the library</h3>
          <p>Books and e-resources go deeper than class notes when you're curious.</p>
        </li>
        <li class="journey__step">
          <span class="card__icon"><x-icon name="clock" size="22" /></span>
          <h3>Balance your time</h3>
          <p>Plan for classes, practice, rest and fun; a steady pace lasts three years.</p>
        </li>
      </ul>
    </div>
  </section>

  {{-- Get involved -------------------------------------------------------------------------}}
  <section class="section" aria-labelledby="involved-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Get Involved</p>
          <h2 id="involved-title">From participant to leader</h2>
          <p class="lede">There's a place for every student, whatever your confidence level today.</p>
        </div>
        <x-campus-photo folder="spyder" name="spyder-2019-stage" caption="SPYDER 2019" alt="SPYDER 2019: student organisers on stage with the guests" />
      </div>
      <ol class="steps">
        <li><strong>Join in</strong><p>Attend workshops, talks and contests organised in the department.</p></li>
        <li><strong>Volunteer</strong><p>Help with registration, stage, design or technical setup at events.</p></li>
        <li><strong>Lead a team</strong><p>Take charge of a contest, a workshop or a project group.</p></li>
        <li><strong>Organise</strong><p>Plan and run events of your own through the student association.</p></li>
      </ol>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>Be part of the department</h2>
          <p>Apply to the programme, or see the moments our students have created.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply now <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('gallery') }}">Photo gallery</a>
        </div>
      </div>
    </div>
  </section>
@endsection
