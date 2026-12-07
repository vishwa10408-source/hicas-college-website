{{-- Converted from html-site/achievements.html --}}
@extends('layouts.public')

@section('title', 'Achievements | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Proud Moments</p>
  <h1>Achievements</h1>
  <p>Student, academic, sports, and cultural milestones across our campus community.</p>
  </section>
  <div class="stats-strip" style="background:var(--navy);border-radius:var(--radius-xl);padding:var(--space-6);margin-bottom:var(--space-8)">
  <div style="text-align:center">
  <div class="stat-value" style="color:var(--orange-light)">14</div>
  <div class="stat-label" style="color:rgba(255,255,255,0.7)">Institutions</div>
  </div>
  <div style="text-align:center">
  <div class="stat-value" style="color:var(--orange-light)">25,000+</div>
  <div class="stat-label" style="color:rgba(255,255,255,0.7)">Students Enrolled</div>
  </div>
  <div style="text-align:center">
  <div class="stat-value" style="color:var(--orange-light)">2,00,000+</div>
  <div class="stat-label" style="color:rgba(255,255,255,0.7)">Graduates</div>
  </div>
  <div style="text-align:center">
  <div class="stat-value" style="color:var(--orange-light)">30+</div>
  <div class="stat-label" style="color:rgba(255,255,255,0.7)">Years of Excellence</div>
  </div>
  <div style="text-align:center">
  <div class="stat-value" style="color:var(--orange-light)">25+</div>
  <div class="stat-label" style="color:rgba(255,255,255,0.7)">International Collaborations</div>
  </div>
  </div>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">Cultural</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Best Cultural Event</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Aarohan 2025 brought 2,000 students together across 24 performances.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">Technical</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Major Symposium</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Future Forward connected students with leaders shaping responsible technology.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">Sports</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Sports Championship</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Hinduthan Athletics claimed the intercollegiate championship for the third year.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">College</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">48 Years of Excellence</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Four decades of learning, friendship, and shared campus stories.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">College</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Green Campus Award</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Recognized for tree plantation drives and waste segregation drives across campus.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange" style="margin-bottom:var(--space-2);display:inline-block">Cultural</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Intercollege Debate Winners</h3>
  <p style="font-size:14px;color:var(--text-secondary)">The campus debating society took top honors at the state-level tournament.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
