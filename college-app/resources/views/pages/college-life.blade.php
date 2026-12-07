{{-- Converted from html-site/college-life.html --}}
@extends('layouts.public')

@section('title', 'College Life | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Beyond Classrooms</p>
  <h1>College Life</h1>
  <p>Clubs, sports, culture, and activities that shape every student&#x27;s experience.</p>
  </section>
  <div class="grid grid--3" style="margin-bottom:var(--space-8)">
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Cultural Activities</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Festivals, music, dance, and arts performances all year round.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Sports</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Inter-department tournaments and intercollegiate competitions.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Technical Events</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Hack contests, robotics builds, and science exhibitions.</p>
  </article>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">Active Clubs</h2>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Cultural</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Literary Society</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Debates, poetry circles, and campus magazine editing.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Technical</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Robotics Club</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Build sessions, workshops, and intercollege competitions.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Cultural</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Music &amp; Dance Troupe</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Practice troupes for college-wide celebrations and festivals.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Sports</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Sports Council</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Team selection, fixtures, and inter-department tournaments.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Service</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Volunteer Network</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Community drives, blood donation, and campus cleaning drives.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--navy" style="margin-bottom:var(--space-2);display:inline-block">Technical</span>
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Media Cell</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Coverage of events through photography, video, and posts.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
