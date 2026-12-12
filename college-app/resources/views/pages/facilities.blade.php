{{--
    Labs & facilities. Specific numbers (labs, systems) come from config/department.php ('labs')
    and appear only once they are filled in. Tool lists are marked as indicative.
--}}
@extends('layouts.public')

@section('title', 'Labs & Facilities')
@section('description', 'Computer laboratories, development tools and learning resources available to B.Sc. IT students at Hindusthan College of Arts & Science, Coimbatore.')

@php
    $dept = config('department');
    $labs = $dept['labs'];

    $toolGroups = [
        ['icon' => 'code', 'title' => 'Programming', 'tools' => ['Python', 'Java (JDK)', 'C / C++ compilers', 'Code editors / IDEs']],
        ['icon' => 'globe', 'title' => 'Web', 'tools' => ['HTML, CSS & JavaScript', 'PHP', 'Local web servers', 'Browser dev tools']],
        ['icon' => 'database', 'title' => 'Data', 'tools' => ['MySQL', 'SQL clients', 'Spreadsheet & analytics tools']],
        ['icon' => 'server', 'title' => 'Systems', 'tools' => ['Windows & Linux environments', 'Networking utilities', 'Version control (Git)']],
    ];
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Facilities',
      'title' => 'Labs, tools and resources for hands-on learning',
      'lede' => 'Where B.Sc. IT students practise programming, build projects and explore new technology.',
      'image' => 'assets/images/site/seminar-hall.jpg',
      'chips' => [
          ['icon' => 'monitor', 'text' => 'Computer laboratories'],
          ['icon' => 'presentation', 'text' => 'Bharathiyar Hall, F Block'],
          ['icon' => 'book-open', 'text' => 'Library & e-resources'],
      ],
  ])

  {{-- Computer labs --}}
  <section class="section">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Computer Labs</p>
        <h2>Practice is at the centre of the programme</h2>
        <p class="lede">Lab sessions run alongside theory classes, so students write, test and debug code on real systems every week.</p>
        <p>Every core subject has a practical side, and the labs are where students turn each idea into a working program, from the first lines of code to the final-year project.</p>
        <x-facts class="details--spaced" :items="[
            'Laboratories' => $labs['count'],
            'Systems' => $labs['systems'],
            'Operating systems' => $labs['operating_systems'],
            'Internet' => $labs['internet'],
        ]" />
      </div>
      @if ($labs['photo'])
        <figure class="photo photo--landscape">
          <img src="{{ asset($labs['photo']) }}" alt="Computer laboratory of the {{ $dept['name'] }}" loading="lazy">
        </figure>
      @else
        {{-- No lab photo yet: show what the labs are used for (replaced by the photo once added) --}}
        <aside class="lab-panel" aria-label="What the labs are used for">
          <p class="lab-panel__label"><x-icon name="monitor" size="18" /> In the lab</p>
          <ul class="lab-panel__list">
            <li><span><x-icon name="code" size="20" /></span><div><strong>Programming practicals</strong>C, Java and Python exercises, written, run and debugged.</div></li>
            <li><span><x-icon name="database" size="20" /></span><div><strong>Databases &amp; the web</strong>Designing databases and building working web applications.</div></li>
            <li><span><x-icon name="network" size="20" /></span><div><strong>Networking exercises</strong>Configuring and troubleshooting networked systems.</div></li>
            <li><span><x-icon name="rocket" size="20" /></span><div><strong>Final-year projects</strong>Complete applications, from idea to demonstration.</div></li>
          </ul>
        </aside>
      @endif
    </div>
  </section>

  {{-- Tools --}}
  <section class="section section--mint" aria-labelledby="tools-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">Software &amp; Tools</p>
          <h2 id="tools-title">Learn on the tools professionals use</h2>
          <p class="lede">Examples of the software students work with. The exact list depends on the syllabus and lab setup.</p>
        </div>
        <x-campus-photo name="students-coding" alt="A group of students working through code together on a laptop" />
      </div>
      <div class="journey journey--four">
        @foreach ($toolGroups as $group)
          <article class="journey__step">
            <span class="card__icon"><x-icon :name="$group['icon']" size="22" /></span>
            <h3>{{ $group['title'] }}</h3>
            <ul>
              @foreach ($group['tools'] as $tool)
                <li><x-icon name="check" size="15" /> {{ $tool }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
      <p class="journey__note">Indicative list.</p>
    </div>
  </section>

  {{-- Campus resources --}}
  <section class="section" aria-labelledby="resources-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Campus Resources</p>
        <h2 id="resources-title">More spaces that support your learning</h2>
      </div>
      <div class="grid grid--3">
        <article class="card">
          <span class="card__icon"><x-icon name="book-open" size="22" /></span>
          <h3>Library &amp; e-resources</h3>
          <p>The college library provides books, journals and digital resources for coursework, seminars and projects.</p>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="presentation" size="22" /></span>
          <h3>Seminar hall</h3>
          <p>Used for guest lectures, workshops, symposiums and student presentations.</p>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="layers" size="22" /></span>
          <h3>Project support</h3>
          <p>Lab time and faculty guidance for mini projects and the final-year project.</p>
        </article>
      </div>
      <div class="grid grid--2 details--spaced">
        {{-- photos not used elsewhere on the site, so nothing repeats the page banner or other pages --}}
        <x-campus-photo folder="achievements" name="e-certificate-generator" class="photo--landscape" caption="Project support: Automatic E-Certificate Generator" alt="The two IT students who built the college's Automatic E-Certificate Generator" />
        <x-campus-photo folder="spyder" name="spyder-2018-release" class="photo--landscape" caption="SPYDER 2018 on stage" alt="SPYDER 2018: release on stage at the department's technical symposium" />
      </div>
    </div>
  </section>

  {{-- A typical lab session --}}
  <section class="section section--grey" aria-labelledby="session-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Lab Sessions</p>
        <h2 id="session-title">What a typical lab session looks like</h2>
        <p class="lede">Lab time follows a simple rhythm that mirrors how developers work.</p>
      </div>
      <ol class="steps">
        <li><strong>Understand the task</strong><p>Read the exercise, plan the logic and note the expected output.</p></li>
        <li><strong>Write the code</strong><p>Type the program yourself: the best way to learn the syntax.</p></li>
        <li><strong>Test &amp; debug</strong><p>Run it with different inputs, find the mistakes and fix them.</p></li>
        <li><strong>Document</strong><p>Record the program, its output and what you learned.</p></li>
      </ol>
    </div>
  </section>

  {{-- Lab habits + home setup --}}
  <section class="section" aria-labelledby="habits-title">
    <div class="container grid grid--2">
      <div class="card">
        <span class="card__icon"><x-icon name="shield" size="22" /></span>
        <h3 id="habits-title">Good lab habits</h3>
        <ul class="check-list check-list--flush">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Save your work often and keep a backup copy, ideally with Git.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Handle systems and equipment with care, and report problems to lab staff.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Never share passwords; always log out before you leave.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Use the internet for learning, and follow the lab rules.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>Help classmates understand a problem, but let them write their own code.</div></li>
        </ul>
      </div>
      <div class="card">
        <span class="card__icon"><x-icon name="monitor" size="22" /></span>
        <h3>Practise at home, for free</h3>
        <p>Practising outside lab hours speeds up your progress. All of these tools are free to download and use.</p>
        <ul class="chip-list">
          <li class="chip">Visual Studio Code</li><li class="chip">Python</li><li class="chip">Java JDK</li>
          <li class="chip">XAMPP (Apache, PHP, MySQL)</li><li class="chip">Git &amp; GitHub</li>
          <li class="chip">MySQL Workbench</li><li class="chip">Cisco Packet Tracer</li><li class="chip">VirtualBox</li>
        </ul>
        <p class="small-note">An ordinary laptop is enough to start; you don't need an expensive computer to learn to code.</p>
      </div>
    </div>
  </section>

  {{-- Event venues --}}
  <section class="section section--sky" aria-labelledby="venues-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Event Venues</p>
        <h2 id="venues-title">Halls that host the department's big days</h2>
        <p class="lede">Symposiums, inaugurations and prize distributions take place in the college's halls, with stage, audio-visual and seating for large audiences.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="map-pin" size="16" /></span><div><strong>Bharathiyar Hall, F Block</strong>Venue of the SPYDER {{ config('spyder.edition') }} national-level technical symposium.</div></li>
          <li><span class="check-list__icon"><x-icon name="map-pin" size="16" /></span><div><strong>Open Auditorium</strong>Venue of the Hilaricas intercollegiate cultural fest.</div></li>
          <li><span class="check-list__icon"><x-icon name="map-pin" size="16" /></span><div><strong>Seminar halls</strong>Guest lectures, workshops and paper presentations.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('events') }}">See the events <x-icon name="arrow-right" size="18" /></a></p>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/spyder/spyder-2026-group-sm.webp') }}" alt="SPYDER 2026 participants gathered in the hall" loading="lazy">
        <figcaption>SPYDER 2026 in the hall</figcaption>
      </figure>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>See where practice fits in the programme</h2>
          <p>Explore the year-by-year curriculum and the skills you will build.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('programme') }}">The programme <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('student-life') }}">Student life</a>
        </div>
      </div>
    </div>
  </section>
@endsection
