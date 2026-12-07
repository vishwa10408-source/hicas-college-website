{{-- Converted from html-site/student-life.html --}}
@extends('layouts.public')

@section('title', 'Student Life | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Community</p>
  <h1>Student Life</h1>
  <p>Clubs, volunteering, and cultural moments that define life at Hindusthan.</p>
  </section>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Cultural</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Literary Society</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Debates, poetry circles, and campus magazine editing.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Technical</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Robotics Club</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Build sessions, workshops, and intercollege competitions.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Cultural</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Music &amp; Dance Troupe</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Practice troupes for college-wide celebrations and festivals.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Sports</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Sports Council</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Team selection, fixtures, and inter-department tournaments.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Service</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Volunteer Network</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Community drives, blood donation, and campus cleaning drives.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy">Technical</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Media Cell</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Coverage of events through photography, video, and posts.</p>
  </article>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:32px;margin:var(--space-8) 0 var(--space-5)">Cultural Highlights</h2>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange">MAR 14, 2026</span>
  <h3 style="font-size:18px;margin-top:var(--space-2);margin-bottom:var(--space-2)">Aarohan 2026</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Our annual cultural festival returns with three days of music, movement, theatre, and campus-wide celebration.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
