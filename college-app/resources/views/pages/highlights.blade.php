{{-- Converted from html-site/highlights.html --}}
@extends('layouts.public')

@section('title', 'Highlights | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Worth Remembering</p>
  <h1>Highlights</h1>
  <p>Some of the achievements and occasions that have become part of our shared story.</p>
  </section>
  <div class="grid grid--2">
  <article class="card" style="padding:var(--space-5)">
  <span style="font-size:12px;font-weight:700;color:var(--orange);letter-spacing:0.12em">01</span>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">Best Cultural Event</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Aarohan 2025 brought 2,000 students together across 24 performances.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-size:12px;font-weight:700;color:var(--orange);letter-spacing:0.12em">02</span>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">Major Symposium</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Future Forward connected students with leaders shaping responsible technology.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-size:12px;font-weight:700;color:var(--orange);letter-spacing:0.12em">03</span>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">Sports Achievement</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Hinduthan Athletics claimed the intercollegiate championship for the third year.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-size:12px;font-weight:700;color:var(--orange);letter-spacing:0.12em">04</span>
  <h3 style="font-family:var(--font-serif);font-size:22px;margin:var(--space-2) 0">College Milestone</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Forty-eight years of learning, friendship, and shared campus stories.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
