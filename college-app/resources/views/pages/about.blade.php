{{--
    About the department. Vision & mission are marked as drafts until the department confirms them.
    History milestones come from dated records (config/department.php, spyder.php, achievements.php).
--}}
@extends('layouts.public')

@section('title', 'About the Department')
@section('description', 'About the Department of Information Technology at Hindusthan College of Arts & Science, Coimbatore: established 2007, history, vision, mission, infrastructure and career opportunities.')

@php
    $dept = config('department');
    $hod = $dept['hod'];
    $spyder = config('spyder');
    $ach = collect(config('achievements.items'))->keyBy('slug');
    $firstSpyder = collect(config('gallery.spyder'))->min('year');

    // milestones: [year, title, text] - each one taken from a dated, published record
    $milestones = [
        [$dept['department_founded'], 'Department established', 'Founded with a vision to advance, evolve and enhance students to meet the current needs of the industry.'],
        [$firstSpyder, 'SPYDER in our photo archive', 'The earliest SPYDER national-level technical symposium in the department\'s published gallery.'],
        [2019, $ach['mass-green-2019']['title'], $ach['mass-green-2019']['text']],
        [2020, 'Best Department of the college', $ach['best-department-2020']['text']],
        [2023, $ach['hitron-2023-overall']['title'], $ach['hitron-2023-overall']['text']],
        [2024, 'Students build the SPYDER website', 'Online registration and automatic e-certificates, honoured by the Trustee. The same year a team reached the Smart India Hackathon finals.'],
        [2025, 'Overall winners at Jarvis 1.0, DevFest organisers', 'National-level symposium title, and IT students coordinate Google DevFest 2025 for GDG Coimbatore.'],
        [2026, 'Overall winners at Astound, SPYDER '.$spyder['edition'], 'Five prizes across three events at Astound, followed by the '.$spyder['edition'].' edition of SPYDER.'],
    ];

    $goals = [
        ['icon' => 'code', 'title' => 'Build software', 'text' => 'Design, develop and test applications using sound programming practices.'],
        ['icon' => 'database', 'title' => 'Manage data & systems', 'text' => 'Work with databases, operating systems and networks that organisations depend on.'],
        ['icon' => 'shield', 'title' => 'Work securely', 'text' => 'Apply security principles and act responsibly with technology and data.'],
        ['icon' => 'users', 'title' => 'Communicate & collaborate', 'text' => 'Explain technical ideas clearly and contribute effectively to teams.'],
        ['icon' => 'compass', 'title' => 'Keep learning', 'text' => 'Adapt to new tools and technologies throughout a changing career.'],
        ['icon' => 'lightbulb', 'title' => 'Solve real problems', 'text' => 'Analyse needs and use IT to create practical, useful solutions.'],
    ];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'About',
      'title' => $dept['name'],
      'lede' => 'Since '.$dept['department_founded'].', preparing students to build, manage and secure the information systems that modern organisations run on.',
      'image' => 'assets/images/spyder/spyder-2023-stage-lg.webp',
      'chips' => [
          ['icon' => 'calendar', 'text' => 'Established '.$dept['department_founded']],
          ['icon' => 'graduation-cap', 'text' => $dept['graduates_per_year'].' graduates every year'],
          ['icon' => 'award', 'text' => 'Best Department, 2020'],
      ],
  ])

  {{-- College management (config/management.php, from the official "About the Trust" page) --}}
  @php $mgmt = config('management'); @endphp
  <section class="section mgmt" aria-labelledby="mgmt-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Our Management</p>
        <h2 id="mgmt-title">{{ $mgmt['trust'] }}</h2>
        <p>The college is run by the {{ $mgmt['trust'] }}, established in {{ $mgmt['trust_founded'] }}.</p>
      </div>
      <ul class="grid grid--4 mgmt__grid">
        @foreach ($mgmt['members'] as $member)
          <li class="person mgmt__card">
            <figure class="person__photo">
              <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="480" height="480" loading="lazy" decoding="async">
              @if (filled($member['role']))
                <span class="person__badge">{{ $member['role'] }}</span>
              @endif
            </figure>
            <div class="person__body">
              <h3 class="person__name">{{ $member['name'] }}</h3>
              <p class="person__meta">{{ $member['text'] }}</p>
            </div>
          </li>
        @endforeach
      </ul>
      <p class="mgmt__source">
        Source: <a href="{{ $mgmt['source'] }}" target="_blank" rel="noopener">hicas.ac.in, About the Trust</a>
      </p>
    </div>
  </section>

  {{-- Overview --}}
  <section class="section">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Department Overview</p>
        <h2>An IT department focused on practical learning</h2>
        <p class="lede">
          The {{ $dept['name'] }} at {{ $dept['college'] }}, {{ $dept['city'] }}, was established in {{ $dept['department_founded'] }}
          and prepares over {{ rtrim($dept['graduates_per_year'], '+') }} graduates every year to become leaders in academics, industry and government.
        </p>
        <p>
          It offers the {{ $dept['programme'] }} programme, a {{ $dept['programme_facts']['duration_phrase'] }} undergraduate degree, and the
          {{ $dept['pg_programme'] }} postgraduate programme. Internship training programmes and guided project work give students
          exposure to the industrial environment, supported by the college's placement centre and an alumni network in leading IT companies.
        </p>
        <p>
          Students learn to program, design databases, build for the web, understand networks and apply security,
          and they put these skills to work in the lab and in projects. The goal is graduates who understand
          <strong>how</strong> technology works and can use it confidently in their careers.
        </p>
        <x-facts class="details--spaced" :items="[
            'College established' => $dept['college_founded'],
            'Department established' => $dept['department_founded'],
            'Programmes offered' => $dept['programme_short'].', M.Sc. IT',
            'Affiliation' => $dept['programme_facts']['affiliation'],
        ]" />
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/spyder/spyder-2024-group-sm.webp') }}" alt="IT department students and faculty at SPYDER 2024" width="760" height="507" loading="lazy">
        <figcaption>Students and faculty at SPYDER 2024</figcaption>
      </figure>
    </div>
  </section>

  {{-- Vision & mission: the official wording from config/department.php when it is filled in;
       until then the section describes the department's focus (not presented as an official statement). --}}
  @php
      $official = filled($dept['vision'] ?? null) && ! empty($dept['mission'] ?? []);
      $vision = $official ? $dept['vision'] : 'To develop competent and ethical information technology professionals who use technology to create value for industry and society.';
      $mission = $official ? $dept['mission'] : [
          'Provide a strong foundation in computing through practical, lab-based learning.',
          'Keep teaching connected to current tools and industry practice.',
          'Encourage problem solving, teamwork, communication and lifelong learning.',
          'Promote the responsible and ethical use of technology.',
      ];
  @endphp
  <section class="section section--mint" aria-labelledby="vision-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $official ? 'Vision & Mission' : 'Our Focus' }}</p>
          <h2 id="vision-title">What the department works towards</h2>
        </div>
        <x-campus-photo folder="achievements" name="hitron-2023-overall" caption="HITRON 2023: Overall Championship" alt="{{ $dept['name'] }} students after winning the Overall Championship at HITRON 2023" />
      </div>
      <div class="grid grid--2">
        <article class="card">
          <span class="card__icon"><x-icon name="eye" size="24" /></span>
          <h3>{{ $official ? 'Vision' : 'Our aim' }}</h3>
          <p>{{ $vision }}</p>
          <dl class="aim-stats">
            <div><dt>Established</dt><dd>{{ $dept['department_founded'] }}</dd></div>
            <div data-counter><dt>Graduates every year</dt><dd>{{ $dept['graduates_per_year'] }}</dd></div>
          </dl>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="target" size="24" /></span>
          <h3>{{ $official ? 'Mission' : 'How we get there' }}</h3>
          <ul class="check-list check-list--flush">
            @foreach ($mission as $point)
              <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $point }}</div></li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </section>

  {{-- Head of the Department --}}
  <section class="section" aria-labelledby="hod-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Head of Department</p>
        <h2 id="hod-title">{{ filled($hod['message']) ? 'A message from the HOD' : 'Department leadership' }}</h2>
      </div>
      @include('partials.hod-card', ['action' => ['href' => route('faculty'), 'text' => 'Meet the faculty']])
    </div>
  </section>

  {{-- Programme goals --}}
  <section class="section section--grey" aria-labelledby="goals-title">
    <div class="container">
      <div class="section-head section-head--media section-head--flip">
        <div>
          <p class="section-label">Programme Outcomes</p>
          <h2 id="goals-title">What our graduates should be able to do</h2>
          <p class="lede">The skills and qualities the {{ $dept['programme_short'] }} programme is designed to develop.</p>
        </div>
        <x-campus-photo folder="achievements" name="techkriti-2024" caption="TechKriti’24: overall runner-up" alt="The IT department team that finished overall runner-up at TechKriti’24" />
      </div>
      <ul class="journey journey--auto">
        @foreach ($goals as $goal)
          <li class="journey__step">
            <span class="card__icon"><x-icon :name="$goal['icon']" size="22" /></span>
            <h3>{{ $goal['title'] }}</h3>
            <p>{{ $goal['text'] }}</p>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- How we teach --}}
  <section class="section" aria-labelledby="approach-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Teaching Approach</p>
          <h2 id="approach-title">How learning works in the department</h2>
          <p class="lede">Every topic moves from idea to practice, so students understand both the "why" and the "how".</p>
        </div>
        <x-campus-photo folder="achievements" name="nexera-2025" caption="NEXERA’25: second place" alt="Two IT students with their certificates after placing second at NEXERA’25" />
      </div>
      <ol class="steps">
        <li><strong>Understand the concept</strong><p>Classroom sessions explain the theory behind each topic with clear, everyday examples.</p></li>
        <li><strong>Practise in the lab</strong><p>Students write, run and debug programs on real systems to make the idea stick.</p></li>
        <li><strong>Build something</strong><p>Assignments and mini projects bring several topics together into working software.</p></li>
        <li><strong>Present &amp; reflect</strong><p>Seminars and project reviews build confidence in explaining technical work.</p></li>
      </ol>
    </div>
  </section>

  {{-- Values --}}
  <section class="section section--cream" aria-labelledby="values-title">
    <div class="container">
      <div class="section-head section-head--media section-head--flip">
        <div>
          <p class="section-label">Learning Culture</p>
          <h2 id="values-title">What we encourage in every student</h2>
        </div>
        <x-campus-photo folder="achievements" name="aic-raise-2024" caption="Innovatheathon 2024: Best Innovation Project" alt="IT students and faculty with the Best Innovation Project Award from Innovatheathon 2024" />
      </div>
      <div class="grid grid--4">
        <article class="card">
          <span class="card__icon"><x-icon name="lightbulb" size="22" /></span>
          <h3>Curiosity</h3>
          <p>Asking questions, exploring new tools and enjoying the process of figuring things out.</p>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="shield" size="22" /></span>
          <h3>Integrity</h3>
          <p>Honest work, respect for others' ideas and responsible handling of data and systems.</p>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="users" size="22" /></span>
          <h3>Collaboration</h3>
          <p>Learning with and from classmates, seniors and teachers, the way real IT teams work.</p>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="award" size="22" /></span>
          <h3>Excellence</h3>
          <p>Taking pride in work that is correct, well-tested and clearly explained.</p>
        </article>
      </div>
    </div>
  </section>

  {{-- History --}}
  <section class="section section--sky" aria-labelledby="history-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">History &amp; Development</p>
        <h2 id="history-title">From {{ $dept['department_founded'] }} to today</h2>
        <p class="lede">Milestones from the department's published record.</p>
        <figure class="photo photo--landscape photo--spaced">
          <img src="{{ asset('assets/images/achievements/best-department-2020-sm.webp') }}" alt="College Day 2020, when the IT department was recognised as Best Department" loading="lazy">
          <figcaption>College Day 2020: Best Department</figcaption>
        </figure>
      </div>
      <ol class="timeline timeline--year">
        @foreach ($milestones as [$year, $title, $text])
          <li>
            <span class="timeline__icon">{{ $year }}</span>
            <div class="timeline__card">
              <h3>{{ $title }}</h3>
              <p>{{ $text }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Infrastructure & learning environment --}}
  <section class="section" aria-labelledby="infra-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Infrastructure &amp; Environment</p>
          <h2 id="infra-title">Where learning happens</h2>
          <p class="lede">Laboratories, event venues and a culture where students learn by building, presenting and competing.</p>
        </div>
        <x-campus-photo folder="spyder" name="spyder-2018-address" caption="SPYDER 2018 inauguration" alt="SPYDER 2018: address at the inauguration of the department's technical symposium" />
      </div>
      <div class="grid grid--4">
        <a class="card card--hover" href="{{ route('facilities') }}">
          <span class="card__icon"><x-icon name="monitor" size="22" /></span>
          <h3>Computer laboratories</h3>
          <p>Programming, database, networking and project work on industry-standard software.</p>
        </a>
        <a class="card card--hover" href="{{ route('events') }}">
          <span class="card__icon"><x-icon name="presentation" size="22" /></span>
          <h3>Bharathiyar Hall</h3>
          <p>F Block venue that hosts SPYDER, the department's national-level technical symposium.</p>
        </a>
        <a class="card card--hover" href="{{ route('student-life') }}#projects">
          <span class="card__icon"><x-icon name="code" size="22" /></span>
          <h3>Build culture</h3>
          <p>Students build real software for the college, from visitor management to e-certificates.</p>
        </a>
        <a class="card card--hover" href="{{ route('news') }}#resources">
          <span class="card__icon"><x-icon name="book-open" size="22" /></span>
          <h3>Library &amp; e-resources</h3>
          <p>College library plus free platforms such as NPTEL, SWAYAM and the National Digital Library.</p>
        </a>
      </div>
    </div>
  </section>

  {{-- Career opportunities --}}
  <section class="section section--mint" aria-labelledby="career-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Career Opportunities</p>
          <h2 id="career-title">Alumni in leading IT companies</h2>
          <p class="lede">The department has produced professionals holding key positions in the IT industry in India and abroad.</p>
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
      <p class="source-note"><x-icon name="link" size="16" /> Department facts from the official <a href="{{ $dept['source_url'] }}" target="_blank" rel="noopener">SPYDER website</a>.</p>
    </div>
  </section>

  {{-- About the college --}}
  <section class="section" aria-labelledby="college-title">
    <div class="container split">
      <x-campus-photo name="campus-aerial-blocks" class="photo--landscape" alt="Aerial view of the {{ $dept['college'] }} campus buildings and grounds" />
      <div class="prose">
        <p class="section-label">Our College</p>
        <h2 id="college-title">Part of {{ $dept['college'] }}</h2>
        <p class="lede">
          The department is part of {{ $dept['college'] }}, {{ $dept['city'] }}, established in {{ $dept['college_founded'] }}
          under the Hindusthan Educational and Charitable Trust (founded {{ $dept['trust_founded'] }}).
        </p>
        <p>
          Being part of a multi-disciplinary college means IT students share a campus with peers from many other
          subjects: useful practice for careers where technology serves every kind of organisation.
        </p>
        <a class="text-link" href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">Visit the college website <x-icon name="arrow-up-right" size="15" /></a>
      </div>
    </div>
  </section>

  {{-- Next steps --}}
  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>Meet the people and the programme</h2>
          <p>Learn who teaches in the department and what you will study, year by year.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('programme') }}">The programme <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('faculty') }}">Our faculty</a>
        </div>
      </div>
    </div>
  </section>
@endsection
