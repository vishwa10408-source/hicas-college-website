{{-- Converted from html-site/events/1.html --}}
@extends('layouts.public')

@section('title', 'Aarohan 2026 | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <div class="detail-nav" style="display:flex;gap:var(--space-3);margin-bottom:var(--space-4);flex-wrap:wrap">
  <a class="btn btn--ghost" href="{{ route('gallery') }}">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image" aria-hidden="true">
  <rect width="18" height="18" x="3" y="3" rx="2" ry="2">
  </rect>
  <circle cx="9" cy="9" r="2">
  </circle>
  <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21">
  </path>
  </svg> Gallery</a>
  <a class="btn btn--ghost" href="{{ route('events') }}?category=Cultural">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg> All Cultural Events</a>
  <a class="btn btn--ghost" href="{{ route('events') }}">All Events</a>
  </div>
  <div class="detail-hero" style="margin-top:var(--space-5)">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Aarohan 2026"/>
  <div>
  <span class="tag tag--orange">Upcoming</span>
  <h1 style="font-family:var(--font-serif);font-size:clamp(32px, 4vw, 52px);color:white;margin:var(--space-3) 0">Aarohan 2026</h1>
  <p style="color:rgba(255,255,255,0.8)">Our annual cultural festival returns with three days of music, movement, theatre, and campus-wide celebration.</p>
  </div>
  </div>
  <div class="detail-info" style="display:flex;gap:var(--space-6);margin:var(--space-6) 0;padding:var(--space-4) 0;border-bottom:1px solid var(--border)">
  <span style="display:flex;align-items:center;gap:8px;font-size:14px">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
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
  <span style="display:flex;align-items:center;gap:8px;font-size:14px">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 10:00 AM</span>
  <span style="display:flex;align-items:center;gap:8px;font-size:14px">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Main Quadrangle</span>
  </div>
  <div class="detail-copy" style="max-width:700px">
  <p class="eyebrow">About the Event</p>
  <h2 style="font-family:var(--font-serif);font-size:28px;margin-bottom:var(--space-3)">A day to remember</h2>
  <p>Our annual cultural festival returns with three days of music, movement, theatre, and campus-wide celebration. Join students, faculty, alumni, and friends as we make another chapter of the Hindusthan story together.</p>
  <div class="detail-actions" style="margin-top:var(--space-6);display:flex;gap:var(--space-3);flex-wrap:wrap">
  <a class="btn btn--outline" href="{{ route('gallery') }}">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image" aria-hidden="true">
  <rect width="18" height="18" x="3" y="3" rx="2" ry="2">
  </rect>
  <circle cx="9" cy="9" r="2">
  </circle>
  <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21">
  </path>
  </svg> Back to Gallery</a>
  <a class="btn btn--primary" href="{{ route('events') }}?category=Cultural">View all Cultural Events <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  <a class="btn btn--outline" href="{{ route('events') }}">All Events</a>
  </div>
  </div>
  </div>
  </main>
  
@endsection
