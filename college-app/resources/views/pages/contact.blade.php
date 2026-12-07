{{-- Converted from html-site/contact.html --}}
@extends('layouts.public')

@section('title', 'Contact Us | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
@endpush

@section('content')
  <main>
  <div class="page-wrap">
  <section class="page-intro">
  <p class="eyebrow">Keep in Touch</p>
  <h1>Contact Us</h1>
  <p>Have a story, question, or idea? We&#x27;d love to hear it.</p>
  </section>
  <div class="contact-layout">
  <form class="contact-form">
  <label>Name<input required="" placeholder="Your full name" name="name"/>
  </label>
  <label>Email<input required="" type="email" placeholder="you@example.com" name="email"/>
  </label>
  <label>Message<textarea name="message" required="" rows="5" placeholder="How can we help you?">
  </textarea>
  </label>
  <button type="submit" class="btn btn--primary button">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send" aria-hidden="true">
  <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z">
  </path>
  <path d="m21.854 2.147-10.94 10.939">
  </path>
  </svg> Send via Email</button>
  </form>
  <div class="contact-info">
  <h3 style="color:var(--orange-light);font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin:0">Contact Info</h3>
  <div>
  <span>
  <strong style="color:#fff;display:block;font-size:12px;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">Address</strong>Hindusthan Gardens, Behind Nava India, Avinashi Road, Coimbatore - 641028</span>
  </div>
  <div>
  <span>
  <strong style="color:#fff;display:block;font-size:12px;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">Phone</strong>+91 98431 33333 / +91 80983 33333</span>
  </div>
  <div>
  <span>
  <strong style="color:#fff;display:block;font-size:12px;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">Email</strong>
  <a href="mailto:info@hindusthan.net" style="color:var(--orange-light)">info@hindusthan.net</a>
  </span>
  </div>
  </div>
  </div>
  </div>
  </main>
  
@endsection
