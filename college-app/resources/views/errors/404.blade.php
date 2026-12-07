{{-- Converted from html-site/404.html --}}
@extends('layouts.public')

@section('title', 'Page not found | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}" />
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}" />
@endpush

@section('content')
  <main>
    <div class="page-wrap">
      <section class="page-intro">
        <p class="eyebrow">Error 404</p>
        <h1>Page not found</h1>
        <p>The page you are looking for does not exist or may have moved.</p>
      </section>
      <a class="link" href="{{ route('home') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-arrow-left" aria-hidden="true">
          <path d="m12 19-7-7 7-7">
          </path>
          <path d="M19 12H5">
          </path>
        </svg> Back to home</a>
    </div>
  </main>
  
@endsection
