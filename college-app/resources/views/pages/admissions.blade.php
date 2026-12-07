{{-- Converted from html-site/admissions.html --}}
@extends('layouts.public')

@section('title', 'Admissions | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/arts3.jpg') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Join Us</p>
  <h1>Admissions</h1>
  <p>A simple, transparent path from enquiry to enrollment.</p>
  </section>
  <div style="margin-bottom:var(--space-6)">
  <img src="{{ asset('assets/images/arts3.jpg') }}" alt="Campus" style="width:100%;height:280px;object-fit:cover;border-radius:var(--radius-xl)"/>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">How to Apply</h2>
  <div class="grid grid--3" style="margin-bottom:var(--space-8)">
  <article class="card" style="padding:var(--space-5)">
  <span style="font-family:var(--font-serif);font-size:36px;color:var(--orange);display:block;margin-bottom:var(--space-2)">01</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Discover</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Explore programs, campus life, and admission requirements.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-family:var(--font-serif);font-size:36px;color:var(--orange);display:block;margin-bottom:var(--space-2)">02</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Choose Program</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Select the program that fits your career goals.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-family:var(--font-serif);font-size:36px;color:var(--orange);display:block;margin-bottom:var(--space-2)">03</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Check Eligibility</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Review the academic requirements and documents needed.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-family:var(--font-serif);font-size:36px;color:var(--orange);display:block;margin-bottom:var(--space-2)">04</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Apply</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Submit your application online or at the campus cell.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <span style="font-family:var(--font-serif);font-size:36px;color:var(--orange);display:block;margin-bottom:var(--space-2)">05</span>
  <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">Join</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Receive your admission offer and complete formalities.</p>
  </article>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">Documents Required</h2>
  <div class="grid grid--2" style="margin-bottom:var(--space-8)">
  <li style="font-size:14px;color:var(--text-secondary);line-height:1.8;list-style:none;padding-left:var(--space-4);position:relative">
  <span style="position:absolute;left:0;color:var(--orange)">•</span>10th &amp; 12th mark sheets</li>
  <li style="font-size:14px;color:var(--text-secondary);line-height:1.8;list-style:none;padding-left:var(--space-4);position:relative">
  <span style="position:absolute;left:0;color:var(--orange)">•</span>Transfer certificate</li>
  <li style="font-size:14px;color:var(--text-secondary);line-height:1.8;list-style:none;padding-left:var(--space-4);position:relative">
  <span style="position:absolute;left:0;color:var(--orange)">•</span>Community certificate</li>
  <li style="font-size:14px;color:var(--text-secondary);line-height:1.8;list-style:none;padding-left:var(--space-4);position:relative">
  <span style="position:absolute;left:0;color:var(--orange)">•</span>Passport-size photographs</li>
  <li style="font-size:14px;color:var(--text-secondary);line-height:1.8;list-style:none;padding-left:var(--space-4);position:relative">
  <span style="position:absolute;left:0;color:var(--orange)">•</span>Government photo ID</li>
  </div>
  <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">FAQ</h2>
  <div class="grid grid--3" style="margin-bottom:var(--space-8)">
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">When do applications open?</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Monday to Friday, 9 AM to 4 PM.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Are scholarships available?</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Merit and need-based scholarships are available.</p>
  </article>
  <article class="card" style="padding:var(--space-5)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2)">Is counselling available?</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Yes. Visit the enquiry counter for appointments.</p>
  </article>
  </div>
  <div style="text-align:center">
  <a class="btn btn--primary btn--lg" href="{{ route('contact') }}">Apply Now</a>
  </div>
  </div>
  </main>
  
@endsection
