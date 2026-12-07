{{-- Converted from html-site/search.html --}}
@extends('layouts.public')

@section('title', 'Search | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Find Anything</p>
  <h1>Search</h1>
  <p>Search across events, departments, programs, and announcements.</p>
  </section>
  <div style="max-width:560px;margin-bottom:var(--space-6)">
  <input type="text" placeholder="Type to search..." style="width:100%;padding:14px 20px;font-size:15px;border:1px solid var(--border);border-radius:var(--radius);outline:none" value=""/>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:28px;margin-bottom:var(--space-4)">Events</h2>
  <div class="grid grid--3" style="margin-bottom:var(--space-6)">
  <a class="card" style="padding:var(--space-4)" href="{{ route('events.show', 1) }}">
  <span class="tag tag--orange">MAR 14, 2026</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">Aarohan 2026</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Our annual cultural festival returns with three days of music, movement, theatre, and campus-wide celebration.</p>
  </a>
  <a class="card" style="padding:var(--space-4)" href="{{ route('events.show', 2) }}">
  <span class="tag tag--orange">APR 02, 2026</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">Future Forward Summit</h3>
  <p style="font-size:14px;color:var(--text-secondary)">A meeting of curious minds exploring responsible technology and the future of work.</p>
  </a>
  <a class="card" style="padding:var(--space-4)" href="{{ route('events.show', 3) }}">
  <span class="tag tag--orange">JAN 28, 2026</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">Founders Day</h3>
  <p style="font-size:14px;color:var(--text-secondary)">A warm evening of gratitude, awards, and stories from across the Hinduthan community.</p>
  </a>
  <a class="card" style="padding:var(--space-4)" href="{{ route('events.show', 4) }}">
  <span class="tag tag--orange">DEC 11, 2025</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">Intercollegiate Athletics</h3>
  <p style="font-size:14px;color:var(--text-secondary)">A spirited week of competition, teamwork, and unforgettable personal bests.</p>
  </a>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:28px;margin-bottom:var(--space-4)">Programs</h2>
  <div class="grid grid--3" style="margin-bottom:var(--space-6)">
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Undergraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">B.Sc. Computer Science</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Foundations in programming, systems, data, and responsible computing practice.</p>
  </article>
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Undergraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">B.A. English Literature</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Language, culture, and critical study of literature across periods and regions.</p>
  </article>
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Undergraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">B.Com. Corporate Secretaryship</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Business studies, accounting, and governance fundamentals for modern careers.</p>
  </article>
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Postgraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">M.Sc. Mathematics</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Advanced algebra, analysis, and applied mathematics with research exposure.</p>
  </article>
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Postgraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">M.A. Economics</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Economic theory, data methods, and policy analysis for real-world issues.</p>
  </article>
  <article class="card" style="padding:var(--space-4)">
  <span class="tag tag--orange">Postgraduate</span>
  <h3 style="font-size:18px;margin-top:var(--space-2)">PG Diploma in Journalism</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Reporting, editing, and media production across print and digital platforms.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
