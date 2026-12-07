{{-- Converted from html-site/departments/computer-science.html --}}
@extends('layouts.public')

@section('title', 'Computer Science | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <a class="link" href="{{ route('departments') }}">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true">
  <path d="m12 19-7-7 7-7">
  </path>
  <path d="M19 12H5">
  </path>
  </svg> Back to departments</a>
  <section class="page-intro" style="margin-top:var(--space-5)">
  <p class="eyebrow">Department</p>
  <h1>Computer Science</h1>
  <p>Hands-on computing education with labs, clubs, and technical fests.</p>
  </section>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Focus Area</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Programming, systems, and responsible tech</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Courses</h3>
  <p style="font-size:14px;color:var(--text-secondary)">B.Sc. CS · M.Sc. CS · Workshops in AI tools</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Events</h3>
  <p style="font-size:14px;color:var(--text-secondary);margin-bottom:var(--space-3)">1 event in the archive</p>
  <a class="link" href="{{ route('events') }}?department=Computer%20Science">View events <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  </article>
  </div>
  </div>
  </main>
  
@endsection
