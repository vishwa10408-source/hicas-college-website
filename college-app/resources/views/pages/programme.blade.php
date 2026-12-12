{{--
    B.Sc. IT programme: details, curriculum overview, skills, admissions, FAQ.
    The curriculum lists INDICATIVE subject areas; the official syllabus is the authority.
--}}
@extends('layouts.public')

@section('title', 'B.Sc. Information Technology Programme')
@section('description', 'B.Sc. Information Technology at Hindusthan College of Arts & Science, Coimbatore: programme details, curriculum overview, skills you will gain and how to apply.')

@php
    $dept = config('department');
    $facts = $dept['programme_facts'];

    $years = [
        ['label' => 'Year 1', 'title' => 'Foundations', 'sem' => 'Semesters 1 & 2',
         'items' => ['Programming fundamentals', 'Digital fundamentals & computer organisation', 'Mathematics / discrete structures', 'Office automation & productivity tools', 'Language & communication courses', 'Programming lab']],
        ['label' => 'Year 2', 'title' => 'Building applications', 'sem' => 'Semesters 3 & 4',
         'items' => ['Object-oriented programming', 'Data structures', 'Database management systems', 'Operating systems', 'Web technologies', 'Database & web lab']],
        ['label' => 'Year 3', 'title' => 'Systems, security & specialisation', 'sem' => 'Semesters 5 & 6',
         'items' => ['Computer networks', 'Software engineering', 'Information security', 'Cloud computing / data analytics electives', 'Mobile or web application development', 'Final-year project']],
    ];

    $skills = [
        ['icon' => 'code', 'title' => 'Programming', 'text' => 'Write, debug and organise code in more than one language.'],
        ['icon' => 'database', 'title' => 'Data handling', 'text' => 'Model data and query it with SQL.'],
        ['icon' => 'globe', 'title' => 'Web development', 'text' => 'Build complete web applications, front to back.'],
        ['icon' => 'network', 'title' => 'Networks & systems', 'text' => 'Understand, configure and troubleshoot networks and operating systems.'],
        ['icon' => 'shield', 'title' => 'Security awareness', 'text' => 'Recognise threats and apply basic protections.'],
        ['icon' => 'users', 'title' => 'Professional skills', 'text' => 'Teamwork, documentation, presentation and project management.'],
    ];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Academics',
      'title' => $dept['programme'],
      'lede' => 'A '.$facts['duration_phrase'].' undergraduate degree that takes you from your first program to a complete final-year project.',
      'image' => 'assets/images/achievements/visitor-management-system-lg.webp',
      'chips' => [
          ['icon' => 'calendar', 'text' => $facts['duration'].' · '.$facts['semesters'].' semesters'],
          ['icon' => 'graduation-cap', 'text' => $facts['level']],
          ['icon' => 'building', 'text' => 'Autonomous college'],
      ],
  ])

  <section class="section">
    <div class="container page-layout">
      <aside class="toc" aria-label="On this page">
        <p>On this page</p>
        <ul>
          <li><a href="#overview">Overview</a></li>
          <li><a href="#who">Who it is for</a></li>
          <li><a href="#details">Programme details</a></li>
          <li><a href="#curriculum">Curriculum</a></li>
          <li><a href="#learning">How you learn</a></li>
          <li><a href="#assessment">Assessment</a></li>
          <li><a href="#skills">Skills you gain</a></li>
          <li><a href="#languages">Languages &amp; tools</a></li>
          <li><a href="#technologies">Emerging technologies</a></li>
          <li><a href="#activities">Academic activities</a></li>
          <li><a href="#projects">Project ideas</a></li>
          <li><a href="#admissions">How to apply</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </aside>

      <div>
        <div class="content-block prose" id="overview">
          <p class="section-label">Overview</p>
          <h2>Why study B.Sc. IT?</h2>
          <p class="lede">
            Every organisation now runs on information systems, and it needs people who can build them, keep them
            running and keep them secure. {{ $dept['programme'] }} prepares you for exactly that work.
          </p>
          <p>
            You start with the fundamentals of programming and computer systems, move on to databases, web
            technologies and operating systems, and finish with networks, security, software engineering and a
            project of your own. Theory classes are paired with regular lab sessions, so you practise each idea as
            you learn it.
          </p>
          <x-campus-photo name="students-lawn" class="photo--inline" sizes="(max-width: 1100px) 100vw, 860px" alt="Two students working together on a laptop on the college lawn" />
        </div>

        <div class="content-block" id="who">
          <p class="section-label">Who Should Apply</p>
          <h2>Who this programme is for</h2>
          <p class="lede">You don't need to be a "computer expert" to start. These are good signs that B.Sc. IT will suit you.</p>
          <ul class="check-list">
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>You enjoy solving problems</strong>Puzzles, logic and finding out why something isn't working.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>You're curious about how apps and websites work</strong>And you'd like to build your own one day.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>You like learning by doing</strong>Much of the programme happens at a keyboard, not just in a notebook.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>You want a career with many directions</strong>Development, networks, data, security, support, or further study.</div></li>
          </ul>
        </div>

        <div class="content-block" id="details">
          <p class="section-label">At a Glance</p>
          <h2>Programme details</h2>
          <x-facts class="details--spaced" :items="[
              'Programme' => $dept['programme'],
              'Level' => $facts['level'],
              'Duration' => $facts['duration'].' ('.$facts['semesters'].' semesters)',
              'Intake' => $facts['intake'],
              'Eligibility' => $facts['eligibility'],
              'Affiliation' => $facts['affiliation'],
          ]" />
        </div>

        <div class="content-block" id="curriculum">
          <p class="section-label">Curriculum</p>
          <h2>What you will study, year by year</h2>
          <p class="lede">An overview of the main subject areas. Course names and order follow the official syllabus.</p>
          <div class="years">
            @foreach ($years as $year)
              <article class="year">
                <div>
                  <p class="year__label">{{ $year['label'] }}</p>
                  <h3 class="year__title">{{ $year['title'] }}</h3>
                  <p class="year__sem">{{ $year['sem'] }}</p>
                </div>
                <ul>
                  @foreach ($year['items'] as $item)
                    <li><x-icon name="check" size="16" /> {{ $item }}</li>
                  @endforeach
                </ul>
              </article>
            @endforeach
          </div>
          <div class="note" role="note">
            <x-icon name="file-text" />
            <p>
              This is an indicative overview, not the official course list.
              @if ($facts['syllabus_url'])
                <a href="{{ $facts['syllabus_url'] }}" target="_blank" rel="noopener">Download the official syllabus</a>.
              @else
                For the official syllabus, please <a href="{{ route('contact') }}">contact the department</a>.
              @endif
            </p>
          </div>
        </div>

        <div class="content-block" id="learning">
          <p class="section-label">Teaching Methods</p>
          <h2>How you will learn</h2>
          <p class="lede">A mix of methods so that you understand ideas, practise them and apply them.</p>
          <x-campus-photo folder="achievements" name="astound-2025-paper" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" caption="ASTOUND’25: paper presentation" alt="IT students after their paper presentation at ASTOUND’25, where they placed second" />
          <div class="grid grid--3">
            <article class="card">
              <span class="card__icon"><x-icon name="presentation" size="22" /></span>
              <h3>Classroom sessions</h3>
              <p>Concepts explained step by step, with examples and discussion.</p>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="terminal" size="22" /></span>
              <h3>Lab practicals</h3>
              <p>Hands-on exercises where you write, run and debug real programs.</p>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="file-text" size="22" /></span>
              <h3>Assignments</h3>
              <p>Problems to work through on your own, building independent skill.</p>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="mic" size="22" /></span>
              <h3>Seminars</h3>
              <p>Research a topic and present it, improving your communication.</p>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="layers" size="22" /></span>
              <h3>Mini projects</h3>
              <p>Small team builds that combine several subjects into one application.</p>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="rocket" size="22" /></span>
              <h3>Final-year project</h3>
              <p>A larger project, from idea to working software and documentation.</p>
            </article>
          </div>
        </div>

        <div class="content-block prose" id="assessment">
          <p class="section-label">Assessment</p>
          <h2>How you are assessed</h2>
          <p class="lede">As an autonomous college, {{ $dept['college'] }} sets its own assessment regulations, which usually combine several parts.</p>
          <ul class="check-list">
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Continuous internal assessment</strong>Tests, assignments and seminars during the semester.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>End-of-semester examinations</strong>Written examinations for theory courses.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Practical examinations</strong>Lab exams where you write and run programs.</div></li>
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Project evaluation</strong>Review of your final-year project, report and presentation.</div></li>
          </ul>
          <div class="note" role="note">
            <x-icon name="file-text" />
            <p>The exact split between internal and external marks follows the college's current academic regulations, explained to students at the start of the programme.</p>
          </div>
        </div>

        <div class="content-block" id="skills">
          <p class="section-label">Learning Outcomes</p>
          <h2>Skills you will gain</h2>
          <p class="lede">Technical depth together with the professional skills employers ask for.</p>
          <div class="grid grid--3">
            @foreach ($skills as $skill)
              <article class="card card--hover">
                <span class="card__icon"><x-icon :name="$skill['icon']" size="22" /></span>
                <h3>{{ $skill['title'] }}</h3>
                <p>{{ $skill['text'] }}</p>
              </article>
            @endforeach
          </div>
        </div>

        <div class="content-block" id="languages">
          <p class="section-label">Programming Languages &amp; Tools</p>
          <h2>Languages and tools you will use</h2>
          <p class="lede">The everyday toolkit of an IT student. C, Java, DBMS and Python are also the subjects of the Debugging contest at SPYDER.</p>
          <div class="grid grid--2">
            <article class="card">
              <span class="card__icon"><x-icon name="code" size="22" /></span>
              <h3>Programming languages</h3>
              <ul class="tag-cloud tag-cloud--code tag-cloud--spaced">
                <li>C</li><li>C++</li><li>Java</li><li>Python</li><li>PHP</li><li>JavaScript</li><li>SQL</li>
              </ul>
            </article>
            <article class="card">
              <span class="card__icon"><x-icon name="terminal" size="22" /></span>
              <h3>Web, data &amp; tools</h3>
              <ul class="tag-cloud tag-cloud--code tag-cloud--spaced">
                <li>HTML &amp; CSS</li><li>MySQL</li><li>Git &amp; GitHub</li><li>Linux</li><li>VS Code</li><li>Adobe Photoshop</li>
              </ul>
            </article>
          </div>
          <p class="small-note">Indicative list; the official syllabus defines the exact languages taught in each semester.</p>
        </div>

        <div class="content-block" id="technologies">
          <p class="section-label">Emerging Technologies</p>
          <h2>Technologies shaping the next decade</h2>
          <p class="lede">Students meet these topics through electives, seminars, projects and the paper presentation themes of SPYDER.</p>
          <div class="grid grid--3">
            <article class="card card--hover"><span class="card__icon"><x-icon name="cpu" size="22" /></span><h3>Artificial intelligence</h3><p>Machine learning concepts, generative AI systems, and ethical and trustworthy AI.</p></article>
            <article class="card card--hover"><span class="card__icon"><x-icon name="cloud" size="22" /></span><h3>Cloud computing</h3><p>How modern applications are deployed, scaled and run on cloud platforms.</p></article>
            <article class="card card--hover"><span class="card__icon"><x-icon name="shield" size="22" /></span><h3>Cybersecurity</h3><p>Protecting systems, networks and data against modern threats.</p></article>
            <article class="card card--hover"><span class="card__icon"><x-icon name="bar-chart" size="22" /></span><h3>Data science</h3><p>Analytics, intelligent pattern mining and turning data into decisions.</p></article>
            <article class="card card--hover"><span class="card__icon"><x-icon name="network" size="22" /></span><h3>Cognitive networks</h3><p>Networks that adapt and learn, a SPYDER paper presentation theme.</p></article>
            <article class="card card--hover"><span class="card__icon"><x-icon name="activity" size="22" /></span><h3>Medical intelligence</h3><p>Technology for healthcare, from diagnosis support to bio-inspired intelligence.</p></article>
          </div>
        </div>

        <div class="content-block" id="activities">
          <p class="section-label">Academic Activities</p>
          <h2>Learning beyond the timetable</h2>
          <p class="lede">Activities that turn classroom knowledge into confidence, with real results to show for it.</p>
          <x-campus-photo folder="achievements" name="adividya-2026-speech" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" caption="ADIVIDYA 2026: second runners-up" alt="An IT student holding his certificate as second runner-up at ADIVIDYA 2026" />
          <ul class="check-list">
            <li><span class="check-list__icon"><x-icon name="sparkles" size="16" /></span><div><strong>SPYDER national-level symposium</strong>Paper presentation, Ideathon, Debugging and Web Designing, hosted by the department every year. <a class="text-link" href="{{ route('events') }}">Events</a></div></li>
            <li><span class="check-list__icon"><x-icon name="file-text" size="16" /></span><div><strong>Paper presentations</strong>Students present research at symposiums such as NEXERA'25, XIANZE'25 and Jarvis 1.0.</div></li>
            <li><span class="check-list__icon"><x-icon name="rocket" size="16" /></span><div><strong>Hackathons</strong>Smart India Hackathon finalists in 2024; three teams in the internal Top 10 in 2025.</div></li>
            <li><span class="check-list__icon"><x-icon name="briefcase" size="16" /></span><div><strong>Internship training</strong>Internship programmes and project support for exposure to industry.</div></li>
            <li><span class="check-list__icon"><x-icon name="mic" size="16" /></span><div><strong>Workshops, seminars &amp; guest lectures</strong>Sessions with experts on current tools and practice.</div></li>
          </ul>
          <p class="more-link"><a class="text-link" href="{{ route('achievements') }}">See student achievements <x-icon name="arrow-right" size="18" /></a></p>
        </div>

        <div class="content-block" id="projects">
          <p class="section-label">Student Projects</p>
          <h2>Ideas for projects you could build</h2>
          <p class="lede">Examples of the kind of applications students can create as their skills grow. Your own idea is always welcome.</p>
          <x-campus-photo folder="achievements" name="event-report-generator" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" caption="Built by a student: event report web app" alt="The IT student who built the department's web application for event report generation" />
          <div class="grid grid--2">
            <article class="card">
              <h3>Beginner</h3>
              <ul class="chip-list">
                <li class="chip">Calculator app</li><li class="chip">Quiz game</li><li class="chip">Personal portfolio website</li>
                <li class="chip">To-do list</li><li class="chip">Unit converter</li>
              </ul>
            </article>
            <article class="card">
              <h3>Intermediate</h3>
              <ul class="chip-list">
                <li class="chip">Library management system</li><li class="chip">Student attendance tracker</li>
                <li class="chip">Online shopping site</li><li class="chip">Blog with login</li><li class="chip">Expense tracker</li>
              </ul>
            </article>
            <article class="card">
              <h3>Advanced</h3>
              <ul class="chip-list">
                <li class="chip">Real-time chat app</li><li class="chip">Inventory dashboard</li>
                <li class="chip">Hospital appointment system</li><li class="chip">Network monitoring tool</li>
              </ul>
            </article>
            <article class="card">
              <h3>Emerging tech</h3>
              <ul class="chip-list">
                <li class="chip">Data visualisation dashboard</li><li class="chip">Cloud-hosted web app</li>
                <li class="chip">Simple recommendation system</li><li class="chip">Password strength checker</li>
              </ul>
            </article>
          </div>
        </div>

        <div class="content-block" id="admissions">
          <p class="section-label">Admissions</p>
          <h2>How to apply</h2>
          <p class="lede">Admission to {{ $dept['college'] }} is handled centrally through the college admission portal.</p>
          <ol class="steps">
            <li><strong>Check eligibility</strong><p>Review the eligibility criteria, or ask the college office if you are unsure.</p></li>
            <li><strong>Apply online</strong><p>Fill in the application on the college admission portal.</p></li>
            <li><strong>Follow up</strong><p>Complete the next steps the college sends you, such as document submission.</p></li>
            <li><strong>Start your journey</strong><p>Join the department and begin your first semester.</p></li>
          </ol>
          <div class="hero__actions">
            <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Go to the admission portal <x-icon name="arrow-up-right" size="18" /></a>
            <a class="btn btn--ghost" href="{{ route('contact') }}">Ask a question</a>
          </div>
        </div>

        <div class="content-block" id="faq">
          <p class="section-label">Questions &amp; Answers</p>
          <h2>Frequently asked questions</h2>
          <div class="details--spaced">@include('partials.faq')</div>
        </div>
      </div>
    </div>
  </section>
@endsection
