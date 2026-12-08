{{--
    Home page (redesigned in the About-page style).
    Content comes from App\Http\Controllers\Public\HomeController.
    Styles: public/css/home.css
--}}
@extends('layouts.public')

@section('title', 'Hindusthan College of Arts & Science, Coimbatore | Since 1998')
@section('description', 'Hindusthan College of Arts & Science, Coimbatore — established in 1998 by the Hindusthan Educational and Charitable Trust. Explore programs, events, placements and admissions.')

@push('page-styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/arts1.jpg') }}"/>
@endpush

@section('content')
<main class="hp">

  {{-- 1. Hero banner ------------------------------------------------------ --}}
  <section class="hp-hero" aria-labelledby="hp-hero-title">
    <div class="hp-hero__media">
      <img src="{{ asset('assets/images/arts1.jpg') }}" alt="Aerial view of the Hindusthan College of Arts & Science campus" fetchpriority="high">
    </div>
    <div class="hp-hero__inner">
      <div class="container">
        <div class="hp-hero__card">
          <p class="hp-hero__eyebrow">Since 1998 · Coimbatore</p>
          <h1 class="hp-hero__title" id="hp-hero-title">Hindusthan College of Arts &amp; Science</h1>
          <p class="hp-hero__text">Inspiring minds, shaping futures. The flagship institution of the Hindusthan Educational and Charitable Trust, offering quality education across arts, science and commerce.</p>
          <div class="hp-hero__actions">
            <a class="hp-btn hp-btn--white" href="{{ route('admissions') }}">Apply Now</a>
            <a class="hp-btn hp-btn--outline-white" href="{{ route('academics') }}">Explore Programs <x-icon name="arrow-right" size="16" /></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. News ticker ------------------------------------------------------ --}}
  <section class="hp-ticker" aria-label="Latest announcements">
    <div class="container">
      <span class="hp-ticker__label">Latest</span>
      <div class="hp-ticker__viewport">
        <div class="hp-ticker__track">
          {{-- The list appears twice so the scrolling loops smoothly; the copy is hidden from screen readers. --}}
          @foreach ([false, true] as $isCopy)
            <ul class="hp-ticker__group" @if ($isCopy) aria-hidden="true" @endif>
              @foreach ($announcements as $announcement)
                <li><a href="{{ route('announcements') }}" @if ($isCopy) tabindex="-1" @endif>{{ $announcement['title'] }}</a></li>
              @endforeach
            </ul>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 3. Welcome + chairman quote ---------------------------------------- --}}
  <section class="hp-section" aria-labelledby="hp-welcome-title">
    <div class="container hp-welcome">
      <div class="hp-welcome__text">
        <div class="hp-heading">
          <p class="hp-label"><x-icon name="graduation-cap" /> About the College</p>
          <h2 class="hp-title" id="hp-welcome-title">A Legacy of Excellence Since 1998</h2>
        </div>
        <p>Established in 1998 by the Hindusthan Educational and Charitable Trust (founded in 1992), Hindusthan College of Arts &amp; Science (HICAS) is the flagship institution of the Hindusthan group in Coimbatore.</p>
        <p>Founded with the vision of making quality education accessible, the college has grown into a vibrant campus of over 5,000 students across 24 departments.</p>
        <div class="hp-welcome__actions">
          <a class="hp-btn hp-btn--orange" href="{{ route('about') }}">Discover Our Story</a>
          <a class="hp-link" href="{{ route('contact') }}">Contact us <x-icon name="arrow-right" size="16" /></a>
        </div>
      </div>

      <figure class="hp-quote">
        <x-icon name="quote" size="36" class="hp-quote__icon" />
        <h3 class="hp-quote__title">Knowledge Beyond Boundaries</h3>
        <blockquote>
          “With a commitment to fostering academic excellence, professional competence, and ethical values, HECT has transformed the educational landscape of Tamil Nadu by establishing a wide network of institutions that offer diverse programs ranging from school to postgraduate and doctoral levels.”
        </blockquote>
        <figcaption>
          <strong>Shri. T. S. R. Khannaiyann</strong>
          <span>Founder &amp; Chairman</span>
        </figcaption>
      </figure>
    </div>
  </section>

  {{-- 4. Programs --------------------------------------------------------- --}}
  <section class="hp-section hp-section--soft" aria-labelledby="hp-programs-title">
    <div class="container">
      <div class="hp-heading hp-heading--center">
        <p class="hp-label"><x-icon name="book-open" /> Academics</p>
        <h2 class="hp-title" id="hp-programs-title">Programs That Shape Careers</h2>
        <p class="hp-intro">Industry-aligned curriculum across arts, science, and commerce.</p>
      </div>

      <div class="hp-grid hp-grid--3">
        @foreach ($programs as $program)
          <article class="hp-program">
            <div class="hp-program__meta">
              <span @class(['hp-badge', 'hp-badge--navy' => $program['level'] === 'Postgraduate'])>{{ $program['level'] }}</span>
              <span class="hp-program__duration">{{ $program['duration'] }}</span>
            </div>
            <h3>{{ $program['name'] }}</h3>
            <p>{{ $program['description'] }}</p>
            <div class="hp-program__dept">{{ $program['department'] }}</div>
          </article>
        @endforeach
      </div>

      <div class="hp-center">
        <a class="hp-btn hp-btn--navy" href="{{ route('academics') }}">View All Programs</a>
      </div>
    </div>
  </section>

  {{-- 5. Events + latest news -------------------------------------------- --}}
  <section class="hp-section" aria-label="Events and announcements">
    <div class="container hp-split">
      <div>
        <div class="hp-split__head">
          <div class="hp-heading">
            <p class="hp-label"><x-icon name="calendar" /> Events</p>
            <h2 class="hp-title">Campus Events</h2>
          </div>
          <a class="hp-link" href="{{ route('events') }}">All events <x-icon name="arrow-right" size="16" /></a>
        </div>

        <ul class="hp-event-list">
          @foreach ($events as $event)
            <li>
              <a class="hp-event" href="{{ route('events.show', $event['id']) }}">
                <div class="hp-event__image">
                  <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" loading="lazy">
                  <span class="hp-event__date">
                    <strong>{{ $event['date']->format('d') }}</strong>
                    <span>{{ strtoupper($event['date']->format('M')) }}</span>
                  </span>
                </div>
                <div class="hp-event__body">
                  <span class="hp-badge">{{ $event['category'] }}</span>
                  <h3>{{ $event['title'] }}</h3>
                  <p class="hp-event__info">
                    <span><x-icon name="clock" size="15" /> {{ $event['date']->format('g:i A') }}</span>
                    <span><x-icon name="map-pin" size="15" /> {{ $event['venue'] }}</span>
                  </p>
                  <span class="hp-event__dept">{{ $event['department'] }}</span>
                </div>
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      <div>
        <div class="hp-split__head">
          <div class="hp-heading">
            <p class="hp-label"><x-icon name="newspaper" /> Announcements</p>
            <h2 class="hp-title">Latest From Campus</h2>
          </div>
          <a class="hp-link" href="{{ route('announcements') }}">All news <x-icon name="arrow-right" size="16" /></a>
        </div>

        <ul class="hp-news-list">
          @foreach ($announcements as $announcement)
            <li>
              <article class="hp-news">
                <time class="hp-news__date" datetime="{{ $announcement['date']->toDateString() }}">
                  <strong>{{ $announcement['date']->format('d') }}</strong>
                  <span>{{ strtoupper($announcement['date']->format('M')) }}</span>
                </time>
                <div>
                  <span class="hp-badge hp-badge--navy">{{ $announcement['tag'] }}</span>
                  <h3>{{ $announcement['title'] }}</h3>
                  <p>{{ $announcement['summary'] }}</p>
                </div>
              </article>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  {{-- 6. Placements + recruiters ----------------------------------------- --}}
  <section class="hp-section hp-section--soft" aria-labelledby="hp-placements-title">
    <div class="container">
      <div class="hp-heading hp-heading--center">
        <p class="hp-label"><x-icon name="briefcase" /> Careers</p>
        <h2 class="hp-title" id="hp-placements-title">Placements &amp; Industry Ties</h2>
        <p class="hp-intro">Guidance, training and industry connections that prepare students for their first job and beyond.</p>
      </div>

      <div class="hp-grid hp-grid--4">
        @foreach ($placementServices as $service)
          <article class="hp-feature">
            <span class="hp-feature__icon"><x-icon :name="$service['icon']" size="26" /></span>
            <h3>{{ $service['title'] }}</h3>
            <p>{{ $service['text'] }}</p>
          </article>
        @endforeach
      </div>

      <div class="hp-recruiters">
        <h3>Our Top Recruiters</h3>
        <ul>
          @foreach ($recruiters as $recruiter)
            <li>{{ $recruiter }}</li>
          @endforeach
        </ul>
      </div>

      <div class="hp-center">
        <a class="hp-btn hp-btn--orange" href="{{ route('placements') }}">Placement Details</a>
      </div>
    </div>
  </section>

  {{-- 7. Campus life gallery ---------------------------------------------- --}}
  <section class="hp-section" aria-labelledby="hp-gallery-title">
    <div class="container">
      <div class="hp-heading">
        <p class="hp-label"><x-icon name="camera" /> Campus Life</p>
        <h2 class="hp-title" id="hp-gallery-title">Moments That Define Us</h2>
      </div>

      <div class="hp-gallery">
        <div class="hp-tile hp-tile--feature">
          <img src="{{ asset('assets/images/arts3.jpg') }}" alt="Students on the Hindusthan campus" loading="lazy">
          <div class="hp-tile__content">
            <h3>A vibrant place to learn &amp; grow</h3>
            <p>Modern classrooms, well-equipped labs, sprawling sports grounds, and a library that fuels curiosity.</p>
            <a class="hp-btn hp-btn--orange" href="{{ route('college-life') }}">Explore Campus</a>
          </div>
        </div>

        @foreach ($galleryItems as $item)
          <a class="hp-tile" href="{{ route('events.show', $item['event_id']) }}">
            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
            <span class="hp-tile__caption">{{ $item['title'] }}</span>
          </a>
        @endforeach
      </div>

      <div class="hp-center">
        <a class="hp-link" href="{{ route('gallery') }}">View full gallery <x-icon name="arrow-right" size="16" /></a>
      </div>
    </div>
  </section>

  {{-- 8. FAQ (class names .faq / .faq-item / .faq-question are used by script.js) --}}
  <section class="hp-section hp-section--soft" aria-labelledby="hp-faq-title">
    <div class="container">
      <div class="hp-heading hp-heading--center">
        <p class="hp-label"><x-icon name="help-circle" /> FAQ</p>
        <h2 class="hp-title" id="hp-faq-title">Frequently Asked Questions</h2>
        <p class="hp-intro">Quick answers about admissions, academics, and campus life.</p>
      </div>

      <div class="faq hp-faq">
        <div class="filter-pills">
          <button type="button" class="active">All</button>
          @foreach (collect($faqs)->pluck('category')->unique() as $category)
            <button type="button">{{ $category }}</button>
          @endforeach
        </div>

        <div class="faq-list">
          @foreach ($faqs as $faq)
            <div class="faq-item">
              <button type="button" class="faq-question" aria-expanded="false">
                <span>{{ $faq['question'] }}</span>
                <span class="faq-toggle" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer">
                <p>{{ $faq['answer'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 9. Admissions call-to-action ---------------------------------------- --}}
  <section class="hp-section" aria-labelledby="hp-cta-title">
    <div class="container">
      <div class="hp-cta">
        <p class="hp-label"><x-icon name="graduation-cap" /> Admissions 2026–27</p>
        <h2 id="hp-cta-title">Your Journey Starts Here</h2>
        <p>Admissions for 2026–27 are open. Take the first step toward a transformative education.</p>
        <div class="hp-cta__actions">
          <a class="hp-btn hp-btn--orange" href="{{ route('admissions') }}">Apply Now</a>
          <a class="hp-btn hp-btn--outline-white" href="{{ route('academics') }}">Explore Programs</a>
        </div>
      </div>
    </div>
  </section>

</main>
@endsection
