{{-- Converted from html-site/departments.html --}}
@extends('layouts.public', ['hideMenuToggle' => true])

@section('title', 'Departments | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Academics</p>
  <h1>Departments</h1>
  <p>Explore the people and programs behind campus life.</p>
  </section>
  <div class="grid grid--2">
  <a class="card" style="padding:var(--space-5);display:block" href="{{ route('departments.show', 'student-affairs') }}">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Student Affairs</h3>
  <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-4)">Coordinates campus events, student activities, and community programs.</p>
  <div style="display:flex;justify-content:space-between;align-items:center">
  <span style="font-size:12px;font-weight:600;color:var(--orange);text-transform:uppercase;letter-spacing:0.06em">1 event</span>
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </div>
  </a>
  <a class="card" style="padding:var(--space-5);display:block" href="{{ route('departments.show', 'computer-science') }}">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Computer Science</h3>
  <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-4)">Hands-on computing education with labs, clubs, and technical fests.</p>
  <div style="display:flex;justify-content:space-between;align-items:center">
  <span style="font-size:12px;font-weight:600;color:var(--orange);text-transform:uppercase;letter-spacing:0.06em">1 event</span>
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </div>
  </a>
  <a class="card" style="padding:var(--space-5);display:block" href="{{ route('departments.show', 'administration') }}">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Administration</h3>
  <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-4)">Supports admissions, records, and the smooth running of campus operations.</p>
  <div style="display:flex;justify-content:space-between;align-items:center">
  <span style="font-size:12px;font-weight:600;color:var(--orange);text-transform:uppercase;letter-spacing:0.06em">1 event</span>
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </div>
  </a>
  <a class="card" style="padding:var(--space-5);display:block" href="{{ route('departments.show', 'physical-education') }}">
  <h3 style="font-family:var(--font-serif);font-size:22px;margin-bottom:var(--space-2)">Physical Education</h3>
  <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-4)">Promotes fitness, sportsmanship, and intercollegiate achievement.</p>
  <div style="display:flex;justify-content:space-between;align-items:center">
  <span style="font-size:12px;font-weight:600;color:var(--orange);text-transform:uppercase;letter-spacing:0.06em">1 event</span>
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </div>
  </a>
  </div>
  </div>
  </main>
  
@endsection
