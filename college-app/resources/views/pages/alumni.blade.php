{{-- Converted from html-site/alumni.html --}}
@extends('layouts.public')

@section('title', 'Alumni | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Network</p>
  <h1>Alumni</h1>
  <p>Graduates who stay connected — mentoring students and giving back to campus.</p>
  </section>
  <div class="grid grid--3">
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange">Batch of 2015</span>
  <p style="font-family:var(--font-serif);font-size:18px;margin:var(--space-3) 0;color:var(--navy)">Software engineer, Coimbatore</p>
  <p style="font-size:14px;color:var(--text-secondary)">Returned to mentor final-year students through a week-long workshop series.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange">Batch of 2012</span>
  <p style="font-family:var(--font-serif);font-size:18px;margin:var(--space-3) 0;color:var(--navy)">Educator, Chennai</p>
  <p style="font-size:14px;color:var(--text-secondary)">Sponsors annual literature prizes for the college magazine.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span class="tag tag--orange">Batch of 2018</span>
  <p style="font-family:var(--font-serif);font-size:18px;margin:var(--space-3) 0;color:var(--navy)">Designer, Bengaluru</p>
  <p style="font-size:14px;color:var(--text-secondary)">Guest of the design club and mentor for the annual Aarohan poster contest.</p>
  </article>
  </div>
  </div>
  </main>
  
@endsection
