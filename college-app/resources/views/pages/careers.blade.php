{{--
    Placements & careers. Recruiter names come from the department's own SPYDER website
    (config/department.php 'recruiters'). No placement statistics are shown until the
    department publishes verified numbers.
--}}
@extends('layouts.public')

@section('title', 'Placements & Careers')
@section('description', 'Placements, recruiters, career paths, internships, higher studies and certifications for B.Sc. Information Technology graduates of Hindusthan College of Arts & Science.')

@php
    $dept = config('department');

    $roles = [
        ['icon' => 'code', 'title' => 'Software Developer', 'text' => 'Design, build and maintain applications for businesses and users.'],
        ['icon' => 'layout', 'title' => 'Web Developer', 'text' => 'Create websites and web applications, front end and back end.'],
        ['icon' => 'smartphone', 'title' => 'Mobile App Developer', 'text' => 'Build applications for Android and other mobile platforms.'],
        ['icon' => 'server', 'title' => 'System Administrator', 'text' => 'Keep servers, operating systems and users running smoothly.'],
        ['icon' => 'network', 'title' => 'Network Engineer', 'text' => 'Plan, configure and maintain an organisation\'s networks.'],
        ['icon' => 'database', 'title' => 'Database Administrator', 'text' => 'Manage, secure and tune the databases applications rely on.'],
        ['icon' => 'shield', 'title' => 'Cybersecurity Analyst', 'text' => 'Monitor systems, find weaknesses and respond to threats.'],
        ['icon' => 'bar-chart', 'title' => 'Data Analyst', 'text' => 'Turn data into insights that guide decisions.'],
        ['icon' => 'cloud', 'title' => 'Cloud Support Associate', 'text' => 'Help deploy and support applications on cloud platforms.'],
        ['icon' => 'git-branch', 'title' => 'QA / Test Engineer', 'text' => 'Make sure software works correctly before it reaches users.'],
        ['icon' => 'monitor', 'title' => 'Technical Support Engineer', 'text' => 'Solve technical problems for users and customers.'],
        ['icon' => 'lightbulb', 'title' => 'Entrepreneur', 'text' => 'Start your own technology product or service.'],
    ];

    $higherStudies = [
        ['title' => 'M.Sc. Information Technology', 'text' => 'Deepen your IT knowledge with advanced systems, security and data topics.'],
        ['title' => 'M.Sc. Computer Science', 'text' => 'Go further into algorithms, computing theory and research.'],
        ['title' => 'MCA', 'text' => 'Master of Computer Applications: a strong route into software development roles.'],
        ['title' => 'MBA', 'text' => 'Combine technical knowledge with management, for example in IT or systems management.'],
    ];

    $certifications = ['Networking (e.g. Cisco CCNA)', 'Cloud (e.g. AWS, Microsoft Azure fundamentals)', 'Security (e.g. CompTIA Security+)', 'Data analytics', 'Programming language certifications', 'Database certifications'];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Placements & Careers',
      'title' => 'Placements, careers and higher studies after B.Sc. IT',
      'lede' => 'IT alumni work at companies such as Infosys, Wipro, TCS and Accenture, and IT skills are needed in almost every industry, from banks to hospitals and government.',
      'image' => 'assets/images/spyder/spyder-2024-stage-lg.webp',
      'chips' => [
          ['icon' => 'briefcase', 'text' => count($dept['recruiters']).' leading recruiters'],
          ['icon' => 'building', 'text' => 'College placement centre'],
          ['icon' => 'users', 'text' => 'Internship training'],
      ],
  ])

  {{-- Recruiters --}}
  <section class="section" id="recruiters" aria-labelledby="recruiters-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">Our Recruiters</p>
          <h2 id="recruiters-title">Where IT alumni are placed</h2>
          <p class="lede">The department is supported by the college's placement centre and its alumni, placed in leading companies such as these.</p>
        </div>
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
      <ol class="steps steps--spaced">
        <li><strong>Prepare</strong><p>Aptitude, coding and communication practice through the programme and events.</p></li>
        <li><strong>Register</strong><p>Final-year students register with the college placement centre.</p></li>
        <li><strong>Interview</strong><p>Company tests, technical rounds and HR interviews, on campus or online.</p></li>
        <li><strong>Get placed</strong><p>Offer letters, and joining the industry with alumni already there.</p></li>
      </ol>
      @include('partials.placement-stats')
      <p class="source-note"><x-icon name="link" size="16" /> Recruiters as listed on the department's <a href="{{ $dept['source_url'] }}" target="_blank" rel="noopener">SPYDER website</a>.</p>
    </div>
  </section>

  {{-- Roles --}}
  <section class="section section--grey">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Career Paths</p>
          <h2>Roles you can grow into</h2>
          <p class="lede">Common starting points and directions for IT graduates.</p>
        </div>
        <x-campus-photo name="students-formal-laptops" alt="Students in formal wear working on laptops on the college lawn" />
      </div>
      <div class="grid grid--3">
        @foreach ($roles as $role)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$role['icon']" size="22" /></span>
            <h3>{{ $role['title'] }}</h3>
            <p>{{ $role['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Placement support --}}
  <section class="section section--mint" aria-labelledby="placement-title">
    <div class="container split">
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/site/students-formal.jpg') }}" alt="Students in formal wear walking on campus" width="1400" height="933" loading="lazy">
      </figure>
      <div class="prose">
        <p class="section-label">Placement Preparation</p>
        <h2 id="placement-title">Getting ready for your first job</h2>
        <p class="lede">Placement activities are coordinated by the college. Within the programme, students build the skills recruiters look for.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Technical foundations</strong>Programming, databases and networking practised in the lab.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>A project portfolio</strong>Mini projects and a final-year project to discuss in interviews.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Soft skills</strong>Communication, teamwork and presentation through seminars and events.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="#recruiters">See the companies where alumni work <x-icon name="arrow-right" size="18" /></a></p>
      </div>
    </div>
  </section>

  {{-- Skills employers look for --}}
  <section class="section" aria-labelledby="employers-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Employability Skills</p>
        <h2 id="employers-title">Skills employers look for</h2>
        <p class="lede">Technical ability gets you noticed; professional skills help you grow.</p>
      </div>
      <div class="grid grid--2">
        <article class="card">
          <span class="card__icon"><x-icon name="cpu" size="22" /></span>
          <h3>Technical skills</h3>
          <ul class="chip-list">
            <li class="chip">Problem solving &amp; logic</li><li class="chip">At least one programming language</li>
            <li class="chip">SQL &amp; databases</li><li class="chip">Web basics</li><li class="chip">Git</li>
            <li class="chip">Networking fundamentals</li><li class="chip">Debugging</li>
          </ul>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="users" size="22" /></span>
          <h3>Professional skills</h3>
          <ul class="chip-list">
            <li class="chip">Clear communication</li><li class="chip">Teamwork</li><li class="chip">Willingness to learn</li>
            <li class="chip">Time management</li><li class="chip">Presentation</li><li class="chip">Taking responsibility</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  {{-- Portfolio, year by year --}}
  <section class="section section--grey" aria-labelledby="portfolio-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Career Roadmap</p>
        <h2 id="portfolio-title">Build your career, year by year</h2>
        <p class="lede">Small steps each year add up to a strong profile by graduation.</p>
      </div>
      <div class="journey">
        <article class="journey__step">
          <span class="journey__year">Year 1</span>
          <h3>Learn &amp; explore</h3>
          <ul>
            <li><x-icon name="check" size="15" /> Master the programming basics</li>
            <li><x-icon name="check" size="15" /> Create a GitHub profile</li>
            <li><x-icon name="check" size="15" /> Join department events</li>
          </ul>
        </article>
        <article class="journey__step">
          <span class="journey__year">Year 2</span>
          <h3>Build &amp; specialise</h3>
          <ul>
            <li><x-icon name="check" size="15" /> Build two or three real projects</li>
            <li><x-icon name="check" size="15" /> Pick an area you enjoy most</li>
            <li><x-icon name="check" size="15" /> Look for a short internship</li>
          </ul>
        </article>
        <article class="journey__step">
          <span class="journey__year">Year 3</span>
          <h3>Prepare &amp; apply</h3>
          <ul>
            <li><x-icon name="check" size="15" /> Complete a strong final-year project</li>
            <li><x-icon name="check" size="15" /> Earn a relevant certification</li>
            <li><x-icon name="check" size="15" /> Polish your resume &amp; practise interviews</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  {{-- Internships --}}
  <section class="section section--cream" id="internships" aria-labelledby="intern-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Internships</p>
        <h2 id="intern-title">Gain experience before you graduate</h2>
        <p class="lede">The department offers internship training programmes and assists project work, so students develop their programming skills and gain exposure to the industrial environment.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Start looking early</strong>Many internships are filled months in advance.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Show your projects</strong>A GitHub link with working projects speaks louder than marks alone.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Be wary of "pay to intern" offers</strong>Check that an organisation is genuine before you share documents or pay any fee.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Keep a record</strong>Note what you built and learned; it helps your resume later.</div></li>
        </ul>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/site/students-laptop.jpg') }}" alt="Students working together on a laptop" width="1400" height="1050" loading="lazy">
      </figure>
    </div>
  </section>

  {{-- Higher studies --}}
  <section class="section" aria-labelledby="higher-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Higher Studies</p>
          <h2 id="higher-title">Continue your education</h2>
          <p class="lede">A B.Sc. IT is a strong base for postgraduate study in computing and management.</p>
        </div>
        <x-campus-photo name="graduation-day" alt="Graduates and faculty on stage at the college's 14th Graduation Day" caption="14th Graduation Day" />
      </div>
      <div class="grid grid--4">
        @foreach ($higherStudies as $course)
          <article class="card card--hover">
            <span class="card__icon"><x-icon name="graduation-cap" size="22" /></span>
            <h3>{{ $course['title'] }}</h3>
            <p>{{ $course['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Certifications --}}
  <section class="section section--sky" aria-labelledby="cert-title">
    <div class="container split">
      <div>
        <p class="section-label">Certifications</p>
        <h2 id="cert-title">Stand out with industry certifications</h2>
        <p class="lede">Alongside the degree, students can prepare for professional certifications that show employers specific, job-ready skills.</p>
      </div>
      <ul class="cert-list">
        @foreach ($certifications as $certification)
          <li class="cert"><x-icon name="award" size="18" /> {{ $certification }}</li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Interview checklist --}}
  <section class="section section--mint" aria-labelledby="interview-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Interview Preparation</p>
        <h2 id="interview-title">Your interview preparation checklist</h2>
      </div>
      <div class="grid grid--3">
        <article class="card">
          <span class="card__icon"><x-icon name="file-text" size="22" /></span>
          <h3>Before</h3>
          <ul class="check-list check-list--flush">
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>A one-page resume with your projects and skills</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Practise aptitude and coding questions</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Research the company and the role</div></li>
          </ul>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="mic" size="22" /></span>
          <h3>During</h3>
          <ul class="check-list check-list--flush">
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Explain your projects clearly: what, why and how</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Think aloud when solving a problem</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>It's fine to say "I don't know, but here's how I'd find out"</div></li>
          </ul>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="rocket" size="22" /></span>
          <h3>After</h3>
          <ul class="check-list check-list--flush">
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Note the questions you were asked</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Work on the topics you found difficult</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Keep going: every interview is practice for the next</div></li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>Start building your IT career</h2>
          <p>Explore what you will learn, or apply to {{ $dept['college'] }} online.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply now <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('programme') }}">View the programme</a>
        </div>
      </div>
    </div>
  </section>
@endsection
