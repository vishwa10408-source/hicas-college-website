{{--
    Faculty page. Profiles come from config/department.php ('hod', 'faculty', 'faculty_achievements').
    Details that are not filled in are left out - never invent names or qualifications.
    Faculty cards and the achievements section appear automatically once entries are added.
--}}
@extends('layouts.public')

@section('title', 'Faculty')
@section('description', 'Faculty of the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.')

@php
    $dept = config('department');
    $hod = $dept['hod'];
    $faculty = collect($dept['faculty'])->filter(fn ($member) => filled($member['name'] ?? null));
    $facultyAchievements = collect($dept['faculty_achievements'] ?? []);
    $teamSize = $faculty->count() + (filled($hod['name']) ? 1 : 0);
    // "Mrs. A. Rahamathunisha" -> "AR" (titles and dots ignored) for members without a photo
    // Vidwan ID from a profile link, when its research details are stored in config/faculty_research.php
    $vidwanId = function (?string $url) {
        preg_match('~vidwan\.inflibnet\.ac\.in/profile/(\d+)~', (string) $url, $m);
        return isset($m[1]) && config('faculty_research.profiles.'.$m[1]) ? (int) $m[1] : null;
    };
    $hodVidwan = $vidwanId($hod['profile'] ?? null);
    $initials = fn (string $name) => collect(preg_split('/[\s.]+/', preg_replace('/^(Mrs|Mr|Ms|Dr)\.?\s*/', '', $name)))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

@push('head')
  <script defer src="{{ asset('js/faculty.js') }}"></script>{{-- opens the research profile panels --}}
@endpush

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Faculty',
      'title' => 'The people who teach and mentor our students',
      'lede' => 'Meet the faculty of the '.$dept['name'].': teachers, lab mentors, project guides and event coordinators.',
      'image' => 'assets/images/spyder/spyder-2021-dais-lg.webp',
      'chips' => [
          ['icon' => 'users', 'text' => $teamSize ? $teamSize.' faculty members' : 'Teachers, mentors & guides'],
          ['icon' => 'graduation-cap', 'text' => 'UG & PG teaching'],
          ['icon' => 'sparkles', 'text' => 'SPYDER mentors'],
      ],
  ])

  {{-- Head of the Department -------------------------------------------------------}}
  <section class="section" aria-labelledby="hod-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Head of Department</p>
        <h2 id="hod-title">Leadership</h2>
      </div>
      @include('partials.hod-card')
    </div>
  </section>

  {{-- Teaching faculty: shown as soon as names are added in config/department.php ---------}}
  @if ($faculty->isNotEmpty())
    <section class="section section--mint" id="team" aria-labelledby="team-title">
      <div class="container">
        <div class="section-head">
          <p class="section-label">Faculty Members</p>
          <h2 id="team-title">Teaching faculty</h2>
          <p class="lede">{{ $faculty->count() + (filled($hod['name']) ? 1 : 0) }} faculty members, led by {{ $hod['name'] ?? 'the Head of the Department' }}, teach the B.Sc. and M.Sc. IT programmes and mentor students in projects and events.</p>
        </div>
        <ul class="faculty-grid">
          @foreach ($faculty as $member)
            <li class="faculty-card">
              <div class="faculty-card__photo">
                @if ($member['photo'] ?? null)
                  <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="195" height="245" loading="lazy">
                @else
                  <span class="faculty-card__initials" aria-hidden="true">{{ $initials($member['name']) }}</span>
                @endif
              </div>
              <div class="faculty-card__body">
                <h3>{{ $member['name'] }}</h3>
                <p class="faculty-card__role">{{ $member['designation'] ?? 'Faculty member' }}</p>
                <p class="faculty-card__dept">{{ $dept['name'] }}</p>
                @if (filled($member['qualification'] ?? null))
                  <p class="faculty-card__meta">{{ $member['qualification'] }}</p>
                @endif
                @if (filled($member['specialisation'] ?? null))
                  <p class="faculty-card__meta">{{ $member['specialisation'] }}</p>
                @endif
                @if (! empty($member['profile']))
                  @php $id = $vidwanId($member['profile']); @endphp
                  <a class="faculty-card__link" href="{{ $member['profile'] }}" target="_blank" rel="noopener" @if ($id) data-rp-open="rp-{{ $id }}" @endif>Research profile <x-icon name="arrow-up-right" size="14" /></a>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
        {{-- one research-profile panel per staff member with a Vidwan profile (HOD first) --}}
        @if ($hodVidwan)
          @include('partials.research-profile', ['person' => $hod, 'vidwanId' => $hodVidwan])
        @endif
        @foreach ($faculty as $member)
          @if ($id = $vidwanId($member['profile'] ?? null))
            @include('partials.research-profile', ['person' => $member, 'vidwanId' => $id])
          @endif
        @endforeach
        <p class="source-note"><x-icon name="link" size="16" /> Faculty list as published on the <a href="https://hicas.ac.in/ug-course2041.html?link=bsc-it" target="_blank" rel="noopener">official college website</a>. Research profiles open on Vidwan (INFLIBNET).</p>
      </div>
    </section>
  @endif

  {{-- How faculty support students --}}
  <section @class(['section', 'section--mint' => $faculty->isEmpty()]) aria-labelledby="support-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Learning Support</p>
        <h2 id="support-title">How faculty support your learning</h2>
        <p class="lede">Teachers in the department guide students in and beyond the classroom.</p>
      </div>
      <div class="grid grid--4">
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="presentation" size="22" /></span>
          <h3>Teaching</h3>
          <p>Clear explanations of core computing subjects, from fundamentals to advanced topics.</p>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="terminal" size="22" /></span>
          <h3>Lab guidance</h3>
          <p>Help with writing, testing and debugging programs during practical sessions.</p>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="layers" size="22" /></span>
          <h3>Project supervision</h3>
          <p>Guidance from choosing a project idea to presenting the finished work.</p>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="trophy" size="22" /></span>
          <h3>Events &amp; competitions</h3>
          <p>Encouragement to take part in workshops, hackathons and technical events.</p>
        </article>
      </div>
      @if ($faculty->isEmpty())
        <x-soon class="soon--spaced" icon="users" title="Individual faculty profiles are coming soon"
                :link="route('contact')" link-text="Contact the department">
          Names, qualifications and specialisations will be published here once confirmed by the department.
        </x-soon>
      @endif
    </div>
  </section>

  {{-- Faculty achievements: shown only when entries exist in config/department.php ----------}}
  @if ($facultyAchievements->isNotEmpty())
    <section class="section section--cream" id="achievements" aria-labelledby="fac-ach-title">
      <div class="container">
        <div class="section-head section-head--center">
          <p class="section-label">Faculty Achievements</p>
          <h2 id="fac-ach-title">Research, publications and recognition</h2>
        </div>
        <ul class="grid grid--3">
          @foreach ($facultyAchievements as $item)
            <li class="card">
              <p class="card-meta">{{ $item['type'] ?? 'Achievement' }}@if (! empty($item['year'])) &middot; {{ $item['year'] }}@endif</p>
              <h3>{{ $item['title'] }}</h3>
              @if (! empty($item['people']))
                <p class="person__meta">{{ $item['people'] }}</p>
              @endif
              @if (! empty($item['text']))
                <p>{{ $item['text'] }}</p>
              @endif
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- Faculty in events --}}
  <section class="section" aria-labelledby="fac-events-title">
    <div class="container split">
      <div class="photo-stack" data-gallery>
        @foreach (['spyder-2018-dais' => 'SPYDER 2018: inauguration on the dais', 'spyder-2023-stage' => 'SPYDER 2023: organisers and faculty on stage', 'spyder-2019-release' => 'SPYDER 2019: guests release the event souvenir'] as $file => $caption)
          <figure>
            <button type="button" class="tile" data-full="{{ asset('assets/images/spyder/'.$file.'-lg.webp') }}" data-caption="{{ $caption }}">
              <img src="{{ asset('assets/images/spyder/'.$file.'-sm.webp') }}" alt="{{ $caption }}" loading="lazy">
              <span class="tile__cap" aria-hidden="true">{{ $caption }}</span>
            </button>
          </figure>
        @endforeach
      </div>
      <div class="prose">
        <p class="section-label">Mentors &amp; Coordinators</p>
        <h2 id="fac-events-title">Guiding every SPYDER since {{ collect(config('gallery.spyder'))->min('year') }}</h2>
        <p class="lede">Faculty members guide the student organisers of SPYDER, judge competitions and mentor teams for hackathons and inter-college symposiums.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Event mentoring</strong>Planning, judging and running the national-level symposium.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Competition coaching</strong>Preparing teams that won at Jarvis 1.0, Astound and TechKriti'24.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Project guidance</strong>Supporting students who built software now used by the college.</div></li>
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('events') }}">About SPYDER <x-icon name="arrow-right" size="18" /></a></p>
      </div>
    </div>
  </section>

  {{-- Tips for students --}}
  <section class="section section--grey" aria-labelledby="tips-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Student Tips</p>
        <h2 id="tips-title">Making the most of your teachers</h2>
        <p class="lede">Your teachers are one of your best resources. A few habits help you get much more from them.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Ask questions early</strong>If something is unclear in class, ask that day, before the next topic builds on it.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Come to labs prepared</strong>Read the exercise beforehand so lab time goes into coding and asking good questions.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Share project ideas early</strong>Your guide can help you shape an idea into something achievable.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Ask for feedback</strong>Feedback on code and presentations is the fastest way to improve.</div></li>
        </ul>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset('assets/images/site/seminar-hall.jpg') }}" alt="Students attending a session in the college seminar hall" width="1400" height="933" loading="lazy">
      </figure>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>Have a question for the department?</h2>
          <p>Get in touch about the programme, or see what you will study.</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('contact') }}">Contact us <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('programme') }}">The programme</a>
        </div>
      </div>
    </div>
  </section>
@endsection
