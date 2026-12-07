{{-- Converted from html-site/placements.html --}}
@extends('layouts.public')

@section('title', 'Placements & Careers | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Careers</p>
  <h1>Placements &amp; Careers</h1>
  <p>Training, mentorship, and industry exposure that carry students from campus to career.</p>
  </section>
  <div class="grid grid--2">
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Career Development</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Resume clinics, mock interviews, and soft-skills workshops across departments.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Industry Connections</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Guest lectures and internships arranged with partner organizations.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Placement Support</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Campus drive coordination and career guidance from designated officers.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Training &amp; Internships</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Aptitude training and internships aligned with degree programs.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
