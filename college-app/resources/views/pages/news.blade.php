{{--
    News & resources: announcements, newsletters, downloads, learning resources and FAQ.
    Content: config/news.php. Links there are route names (with #anchor) or full URLs,
    turned into addresses by App\Support\SiteLink.
--}}
@extends('layouts.public')

@section('title', 'News & Resources')
@section('description', 'News, announcements, downloads and academic resources from the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.')

@php
    use App\Support\SiteLink;
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $news = config('news');
    $announcements = collect($news['announcements'])->sortByDesc('date')->values();
    $downloads = collect($news['downloads'])->filter(fn ($doc) => filled($doc['url']));   // only real files / links
    $newsletters = collect($news['newsletters']);
    $s = config('spyder');
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'News & Resources',
      'title' => 'News, notices and student resources',
      'lede' => 'Department announcements, event updates, downloads and trusted learning resources, all in one place.',
      'image' => 'assets/images/spyder/spyder-2023-team-lg.webp',
      'chips' => [
          ['icon' => 'megaphone', 'text' => $announcements->count().' announcements'],
          ['icon' => 'download', 'text' => $downloads->count().' downloads'],
          ['icon' => 'book-open', 'text' => count($news['resources']).' learning resources'],
      ],
  ])

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        <li><a href="#announcements">Announcements</a></li>
        @if ($newsletters->isNotEmpty())
          <li><a href="#newsletters">Newsletters</a></li>
        @endif
        <li><a href="#downloads">Downloads</a></li>
        <li><a href="#resources">Academic resources</a></li>
        <li><a href="#links">Important links</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ul>
    </div>
  </nav>

  {{-- Announcements ---------------------------------------------------------------}}
  <section class="section" id="announcements" aria-labelledby="announcements-title">
    <div class="container board">
      <div>
        <p class="section-label">Announcements</p>
        <h2 id="announcements-title">Latest from the department</h2>
        <p class="lede">Newest first. Select a notice for the full details.</p>
        <ul class="notice-list notice-list--spaced">
          @foreach ($announcements as $notice)
            @include('partials.notice', ['notice' => $notice])
          @endforeach
        </ul>
      </div>

      <aside>
        <article class="spotlight">
          <div class="spotlight__media">
            <img src="{{ asset('assets/images/spyder/spyder-2026-ceremony-sm.webp') }}" alt="SPYDER 2026 closing ceremony" loading="lazy">
          </div>
          <div class="spotlight__body">
            <span class="status-pill is-past">Notice board</span>
            <h3>Stay in the loop</h3>
            <p>Event registrations, deadlines and results are announced here first, and on the official SPYDER website during symposium season.</p>
            <ul class="meta-list">
              <li><x-icon name="mail" size="16" /> <span>SPYDER: <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></span></li>
              <li><x-icon name="phone" size="16" /> <span>College office: <a href="tel:{{ preg_replace('/[^+\d]/', '', $dept['contact']['phone']) }}">{{ $dept['contact']['phone'] }}</a></span></li>
            </ul>
            <a class="btn btn--primary btn--sm" href="{{ route('events') }}">Upcoming events <x-icon name="arrow-right" size="16" /></a>
          </div>
        </article>
      </aside>
    </div>
  </section>

  {{-- Newsletters: shown once an issue is added in config/news.php ----------------------}}
  @if ($newsletters->isNotEmpty())
  <section class="section section--cream" id="newsletters" aria-labelledby="newsletters-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">Newsletters</p>
        <h2 id="newsletters-title">Department newsletter</h2>
        <p class="lede">A semester round-up of events, achievements, projects and faculty news, written by students and staff.</p>
        <ul class="check-list">
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Event reports</strong>SPYDER, workshops, guest lectures and competitions.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Student spotlight</strong>Winners, projects and internships.</div></li>
          <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>Tech corner</strong>Articles by students on new technologies.</div></li>
        </ul>
      </div>
      <ul class="doc-list">
        @foreach ($newsletters as $issue)
          <li class="doc">
            <span class="doc__icon"><x-icon name="newspaper" /></span>
            <div><strong>{{ $issue['title'] }}</strong><span>{{ Carbon::parse($issue['date'])->format('F Y') }}</span></div>
            <a class="text-link" href="{{ $issue['url'] }}" target="_blank" rel="noopener">Read <x-icon name="arrow-up-right" size="15" /></a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>
  @endif

  {{-- Downloads -----------------------------------------------------------------------}}
  <section @class(['section', 'section--cream' => $newsletters->isEmpty()]) id="downloads" aria-labelledby="downloads-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Important Downloads</p>
        <h2 id="downloads-title">Documents and forms</h2>
        <p class="lede">Rules, guidelines and certificates for students and {{ $s['name'] }} participants.</p>
      </div>
      <ul @class(['doc-list', 'doc-list--3' => $downloads->count() % 3 === 0, 'doc-list--2' => $downloads->count() % 3 !== 0])>
        @foreach ($downloads as $doc)
          <li class="doc">
            <span class="doc__icon"><x-icon :name="$doc['icon']" /></span>
            <div><strong>{{ $doc['title'] }}</strong><span>{{ $doc['meta'] }}</span></div>
            @if (SiteLink::isExternal($doc['url']))
              <a class="text-link" href="{{ $doc['url'] }}" target="_blank" rel="noopener">Open <x-icon name="arrow-up-right" size="15" /></a>
            @else
              <a class="text-link" href="{{ SiteLink::href($doc['url']) }}">View <x-icon name="arrow-right" size="15" /></a>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Academic resources -------------------------------------------------------------------}}
  <section class="section section--mint" id="resources" aria-labelledby="resources-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Academic Resources</p>
        <h2 id="resources-title">Free resources for IT students</h2>
        <p class="lede">Trusted platforms for going beyond the syllabus: courses, documentation and digital libraries.</p>
      </div>
      <div class="grid grid--3">
        @foreach ($news['resources'] as $resource)
          <a class="card card--hover" href="{{ $resource['url'] }}" target="_blank" rel="noopener">
            <span class="card__icon"><x-icon :name="$resource['icon']" size="22" /></span>
            <h3>{{ $resource['title'] }} <x-icon name="arrow-up-right" size="16" class="inline-icon" /></h3>
            <p>{{ $resource['text'] }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Important links ------------------------------------------------------------------------}}
  <section class="section" id="links" aria-labelledby="links-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">Important Links</p>
        <h2 id="links-title">Quick access</h2>
      </div>
      <ul class="quick-grid">
        <li><a class="quick-link" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="graduation-cap" size="22" /></span><span><strong>Admission portal</strong><small>Apply to the college online</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="building" size="22" /></span><span><strong>College website</strong><small>hicas.ac.in</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ $s['website'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="sparkles" size="22" /></span><span><strong>SPYDER website</strong><small>itspyder.in</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
        <li><a class="quick-link" href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener"><span class="card__icon"><x-icon name="award" size="22" /></span><span><strong>E-certificates</strong><small>SPYDER participants</small></span><x-icon name="arrow-up-right" size="18" /></a></li>
      </ul>
    </div>
  </section>

  {{-- FAQ ------------------------------------------------------------------------------------}}
  <section class="section section--sky" id="faq" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Questions &amp; Answers</p>
        <h2 id="faq-title">Frequently asked questions</h2>
      </div>
      <div class="faq">
        <details>
          <summary>How do I register for SPYDER? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer"><p>Registration opens on the <a href="{{ route('events') }}">Events page</a> and the official SPYDER website before each symposium. The last date for {{ $s['edition'] }} was {{ Carbon::parse($s['registration_deadline'])->format('j F Y') }}.</p></div>
        </details>
        <details>
          <summary>How do I get my SPYDER participation certificate? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer"><p>Certificates are generated online. Open the <a href="{{ $s['certificate_url'] }}" target="_blank" rel="noopener">e-certificate page</a> and enter the email address you registered with.</p></div>
        </details>
        <details>
          <summary>Where do I send my paper or idea for SPYDER? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer"><p>Abstracts, papers, Ideathon ideas and presentations go to <a href="mailto:{{ $s['submission_email'] }}">{{ $s['submission_email'] }}</a> before the deadline. See the <a href="{{ route('events') }}#paper-presentation">paper presentation rules</a>.</p></div>
        </details>
        <details>
          <summary>Where can I find the syllabus? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer"><p>The <a href="{{ route('programme') }}#curriculum">Academics page</a> has a year-by-year overview. For the official syllabus, please <a href="{{ route('contact') }}">contact the department</a>.</p></div>
        </details>
        <details>
          <summary>How can my achievement appear on the website? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer"><p>Send the details (event, date, result, names) and a photo to the department office through the <a href="{{ route('contact') }}">contact page</a>.</p></div>
        </details>
      </div>
    </div>
  </section>
@endsection
