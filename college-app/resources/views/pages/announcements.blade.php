{{-- Converted from html-site/announcements.html --}}
@extends('layouts.public')

@section('title', 'Announcements | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Updates</p>
  <h1>Announcements</h1>
  <p>Official notices about events, academics, admissions, and campus life.</p>
  </section>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <div style="display:flex;align-items:center;gap:var(--space-3);margin-bottom:var(--space-3)">
  <span class="tag tag--orange">Events</span>
  <span style="font-size:12px;color:var(--muted-text)">MAR 02, 2026</span>
  </div>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Aarohan 2026 registration now open</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Students can register for performances and competitions until March 10.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <div style="display:flex;align-items:center;gap:var(--space-3);margin-bottom:var(--space-3)">
  <span class="tag tag--orange">Academics</span>
  <span style="font-size:12px;color:var(--muted-text)">FEB 21, 2026</span>
  </div>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Internal assessment schedule released</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Department-wise exam timetables are available on the academic portal.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <div style="display:flex;align-items:center;gap:var(--space-3);margin-bottom:var(--space-3)">
  <span class="tag tag--orange">Admissions</span>
  <span style="font-size:12px;color:var(--muted-text)">FEB 10, 2026</span>
  </div>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Applications for 2026–27 batch</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Admission enquiry counters are open Monday to Friday, 9 AM – 4 PM.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <div style="display:flex;align-items:center;gap:var(--space-3);margin-bottom:var(--space-3)">
  <span class="tag tag--orange">Campus</span>
  <span style="font-size:12px;color:var(--muted-text)">JAN 30, 2026</span>
  </div>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">New smart classrooms inaugurated</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Twelve digitally equipped classrooms are now in use across blocks A and C.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
