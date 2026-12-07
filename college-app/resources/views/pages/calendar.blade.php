{{-- Converted from html-site/calendar.html --}}
@extends('layouts.public')

@section('title', 'Event Calendar | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Plan Ahead</p>
  <h1>Event Calendar</h1>
  <p>Upcoming campus events, all in one place.</p>
  </section>
  <div class="filter-pills">
  <button class="active">All</button>
  <button class="">Cultural</button>
  <button class="">Technical</button>
  <button class="">Celebration</button>
  <button class="">Sports</button>
  </div>
  <div style="max-width:760px">
  <article class="card" style="padding:var(--space-5);margin-bottom:var(--space-3)">
  <strong style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--orange)">MAR 14, 2026</strong>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">Aarohan 2026</h3>
  <p style="font-size:13px;color:var(--muted-text)">10:00 AM · Main Quadrangle</p>
  </article>
  <article class="card" style="padding:var(--space-5);margin-bottom:var(--space-3)">
  <strong style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--orange)">APR 02, 2026</strong>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">Future Forward Summit</h3>
  <p style="font-size:13px;color:var(--muted-text)">9:30 AM · Innovation Hall</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
