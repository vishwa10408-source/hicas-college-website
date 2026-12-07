{{-- Converted from html-site/gallery.html --}}
@extends('layouts.public')

@section('title', 'Gallery | Hindusthan College')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}" />
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}" />
@endpush

@section('content')
  <main>
    <div class="page-wrap">
      <section class="page-intro">
        <p class="eyebrow">Archive</p>
        <h1>Gallery</h1>
        <p>Explore campus moments by category. Click any event to view details, or browse all events in a category.</p>
      </section>
      <div class="category-sections">
        <section class="category-section">
          <div class="category-header">
            <div class="category-title-row">
              <span class="category-icon"></span>
              <h2 class="category-title">Cultural</h2>
              <span class="category-count">1 event</span>
            </div>
            <a class="category-view-all" href="{{ route('events') }}?category=Cultural">View all cultural <svg
                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-arrow-right" aria-hidden="true">
                <path d="M5 12h14">
                </path>
                <path d="m12 5 7 7-7 7">
                </path>
              </svg>
            </a>
          </div>
          <div class="gallery-grid">
            <button class="gallery-item">
              <div class="gallery-item-image"
                style="background-image:url(https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85)">
              </div>
              <div class="gallery-item-overlay">
                <span class="gallery-item-category">Cultural</span>
                <h3 class="gallery-item-title">Aarohan 2026</h3>
                <p class="gallery-item-meta">
                  <span>MAR 14, 2026</span>
                  <span>Main Quadrangle</span>
                </p>
              </div>
            </button>
          </div>
        </section>
        <section class="category-section">
          <div class="category-header">
            <div class="category-title-row">
              <span class="category-icon"></span>
              <h2 class="category-title">Technical</h2>
              <span class="category-count">1 event</span>
            </div>
            <a class="category-view-all" href="{{ route('events') }}?category=Technical">View all technical <svg
                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-arrow-right" aria-hidden="true">
                <path d="M5 12h14">
                </path>
                <path d="m12 5 7 7-7 7">
                </path>
              </svg>
            </a>
          </div>
          <div class="gallery-grid">
            <button class="gallery-item">
              <div class="gallery-item-image"
                style="background-image:url(https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&amp;fit=crop&amp;w=1000&amp;q=85)">
              </div>
              <div class="gallery-item-overlay">
                <span class="gallery-item-category">Technical</span>
                <h3 class="gallery-item-title">Future Forward Summit</h3>
                <p class="gallery-item-meta">
                  <span>APR 02, 2026</span>
                  <span>Innovation Hall</span>
                </p>
              </div>
            </button>
          </div>
        </section>
        <section class="category-section">
          <div class="category-header">
            <div class="category-title-row">
              <span class="category-icon"></span>
              <h2 class="category-title">Celebration</h2>
              <span class="category-count">1 event</span>
            </div>
            <a class="category-view-all" href="{{ route('events') }}?category=Celebration">View all celebration <svg
                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-arrow-right" aria-hidden="true">
                <path d="M5 12h14">
                </path>
                <path d="m12 5 7 7-7 7">
                </path>
              </svg>
            </a>
          </div>
          <div class="gallery-grid">
            <button class="gallery-item">
              <div class="gallery-item-image"
                style="background-image:url(https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&amp;fit=crop&amp;w=1000&amp;q=85)">
              </div>
              <div class="gallery-item-overlay">
                <span class="gallery-item-category">Celebration</span>
                <h3 class="gallery-item-title">Founders Day</h3>
                <p class="gallery-item-meta">
                  <span>JAN 28, 2026</span>
                  <span>College Auditorium</span>
                </p>
              </div>
            </button>
          </div>
        </section>
        <section class="category-section">
          <div class="category-header">
            <div class="category-title-row">
              <span class="category-icon"></span>
              <h2 class="category-title">Sports</h2>
              <span class="category-count">1 event</span>
            </div>
            <a class="category-view-all" href="{{ route('events') }}?category=Sports">View all sports <svg
                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-arrow-right" aria-hidden="true">
                <path d="M5 12h14">
                </path>
                <path d="m12 5 7 7-7 7">
                </path>
              </svg>
            </a>
          </div>
          <div class="gallery-grid">
            <button class="gallery-item">
              <div class="gallery-item-image"
                style="background-image:url(https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&amp;fit=crop&amp;w=1000&amp;q=85)">
              </div>
              <div class="gallery-item-overlay">
                <span class="gallery-item-category">Sports</span>
                <h3 class="gallery-item-title">Intercollegiate Athletics</h3>
                <p class="gallery-item-meta">
                  <span>DEC 11, 2025</span>
                  <span>Hinduthan Grounds</span>
                </p>
              </div>
            </button>
          </div>
        </section>
      </div>
    </div>
  </main>
  
@endsection
