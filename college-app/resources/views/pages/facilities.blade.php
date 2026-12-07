{{-- Converted from html-site/facilities.html --}}
@extends('layouts.public')

@section('title', 'Facilities | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Campus</p>
  <h1>Facilities</h1>
  <p>Spaces designed for learning, creativity, sport, and everyday life.</p>
  </section>
  <div class="filter-pills">
  <button class="active">All</button>
  <button class="">Academic</button>
  <button class="">Sports</button>
  <button class="">Student Services</button>
  <button class="">Technology</button>
  </div>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Central Library</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Reading halls, journals, and digital resources open through weekdays.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Laboratories</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Physics, chemistry, and biology labs with guided practical sessions.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Computer Labs</h3>
  <p style="font-size:14px;color:var(--text-secondary)">High-configuration labs with internet access for coursework and clubs.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Sports Complex</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Grounds, courts, and coaching for track, cricket, and indoor games.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Auditorium</h3>
  <p style="font-size:14px;color:var(--text-secondary)">A 500-seat hall for events, seminars, and student performances.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Cafeteria</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Hygienic seating and daily meal options for students and staff.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
