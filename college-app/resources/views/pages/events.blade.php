{{-- Converted from html-site/events.html --}}
@extends('layouts.public', ['hideMenuToggle' => true])

@section('title', 'Events | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Archive</p>
  <h1>Events</h1>
  <p>Browse the gatherings, competitions, talks, and celebrations that define campus life.</p>
  </section>
  <div class="image-banner" style="margin-bottom:var(--space-6)">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Featured event"/>
  <div class="image-banner-text">
  <p class="eyebrow eyebrow--white">Featured</p>
  <h2>Aarohan 2026</h2>
  <p>Three days of cultural performances, art, and community celebration.</p>
  </div>
  </div>
  <section class="events-toolbar">
  <label class="search-box">
  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search" aria-hidden="true">
  <path d="m21 21-4.34-4.34">
  </path>
  <circle cx="11" cy="11" r="8">
  </circle>
  </svg>
  <input placeholder="Search events or departments" value=""/>
  </label>
  <div class="filter-group">
  <select aria-label="Status">
  <option selected="">All</option>
  <option>Upcoming</option>
  <option>Completed</option>
  </select>
  <select aria-label="Category">
  <option value="All" selected="">All</option>
  <option value="Cultural">Cultural</option>
  <option value="Technical">Technical</option>
  <option value="Celebration">Celebration</option>
  <option value="Sports">Sports</option>
  </select>
  </div>
  </section>
  <p class="results-count">Showing 4 of 4 events</p>
  <div class="grid grid--2">
  <a class="event-card" href="{{ route('events.show', 1) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Aarohan 2026" loading="lazy"/>
  <span class="tag tag--orange">Upcoming</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> MAR 14, 2026</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 10:00 AM</span>
  </div>
  <h3>Aarohan 2026</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Main Quadrangle</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Cultural</span>
  <span class="event-dept">Student Affairs</span>
  </div>
  </div>
  </a>
  <a class="event-card" href="{{ route('events.show', 2) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Future Forward Summit" loading="lazy"/>
  <span class="tag tag--orange">Upcoming</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> APR 02, 2026</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 9:30 AM</span>
  </div>
  <h3>Future Forward Summit</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Innovation Hall</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Technical</span>
  <span class="event-dept">Computer Science</span>
  </div>
  </div>
  </a>
  <a class="event-card" href="{{ route('events.show', 3) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Founders Day" loading="lazy"/>
  <span class="tag tag--navy">Completed</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> JAN 28, 2026</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 5:00 PM</span>
  </div>
  <h3>Founders Day</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> College Auditorium</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Celebration</span>
  <span class="event-dept">Administration</span>
  </div>
  </div>
  </a>
  <a class="event-card" href="{{ route('events.show', 4) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Intercollegiate Athletics" loading="lazy"/>
  <span class="tag tag--navy">Completed</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> DEC 11, 2025</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 7:30 AM</span>
  </div>
  <h3>Intercollegiate Athletics</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Hinduthan Grounds</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Sports</span>
  <span class="event-dept">Physical Education</span>
  </div>
  </div>
  </a>
  </div>
  </div>
  </main>
  
@endsection
