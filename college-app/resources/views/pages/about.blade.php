{{-- Converted from html-site/about.html --}}
@extends('layouts.public', ['hideFooter' => true])

@section('title', 'About Hindusthan | Hindusthan College')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/magnific-popup.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
@endpush

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}" />
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}" />
@endpush

@section('content')
  <!-- <main>
    <div class="page-wrap">
      <section class="page-intro">
        <p class="eyebrow">Our Story</p>
        <h1>About Hindusthan</h1>
        <p>A living archive of the people, ideas, and occasions that make our campus feel like home.</p>
      </section>
      <div class="about-copy"
        style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-8);margin-bottom:var(--space-8)">
        <div>
          <p class="eyebrow">Why This Portal</p>
          <h2 style="font-family:var(--font-serif);font-size:28px;margin-top:var(--space-2)">Moments between milestones
            matter.</h2>
        </div>
        <div>
          <p>From a first performance to a final whistle, college life is made of shared experiences. This portal makes
            those experiences easier to discover, celebrate, and carry forward.</p>
          <p>Our vision is a connected campus where every community has a place in the story. Our mission is to preserve
            the people and occasions that make Hindusthan feel like home.</p>
        </div>
      </div>
      <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">By the Numbers</h2>
      <div class="stats-strip"
        style="background:var(--navy);border-radius:var(--radius-xl);padding:var(--space-6);margin-bottom:var(--space-8)">
        <div style="text-align:center">
          <div class="stat-value" style="color:var(--orange-light)">14</div>
          <div class="stat-label" style="color:rgba(255,255,255,0.7)">Institutions</div>
        </div>
        <div style="text-align:center">
          <div class="stat-value" style="color:var(--orange-light)">30+</div>
          <div class="stat-label" style="color:rgba(255,255,255,0.7)">Years</div>
        </div>
        <div style="text-align:center">
          <div class="stat-value" style="color:var(--orange-light)">25K+</div>
          <div class="stat-label" style="color:rgba(255,255,255,0.7)">Students</div>
        </div>
      </div>
      <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">Our Journey</h2>
      <div style="max-width:700px;margin-bottom:var(--space-8)">
        <article
          style="border-left:2px solid var(--orange);padding-left:var(--space-5);padding-bottom:var(--space-5);position:relative">
          <strong style="font-family:var(--font-serif);font-size:20px;color:var(--navy)">1978</strong>
          <p style="font-size:15px;color:var(--text-secondary);margin-top:var(--space-1)">Hindusthan College of Arts
            &amp; Science founded in Coimbatore.</p>
        </article>
        <article
          style="border-left:2px solid var(--orange);padding-left:var(--space-5);padding-bottom:var(--space-5);position:relative">
          <strong style="font-family:var(--font-serif);font-size:20px;color:var(--navy)">1994</strong>
          <p style="font-size:15px;color:var(--text-secondary);margin-top:var(--space-1)">Introduced postgraduate
            programs and research wings.</p>
        </article>
        <article
          style="border-left:2px solid var(--orange);padding-left:var(--space-5);padding-bottom:var(--space-5);position:relative">
          <strong style="font-family:var(--font-serif);font-size:20px;color:var(--navy)">2012</strong>
          <p style="font-size:15px;color:var(--text-secondary);margin-top:var(--space-1)">New campus block with smart
            classrooms and labs opened.</p>
        </article>
        <article
          style="border-left:2px solid var(--orange);padding-left:var(--space-5);padding-bottom:var(--space-5);position:relative">
          <strong style="font-family:var(--font-serif);font-size:20px;color:var(--navy)">2024</strong>
          <p style="font-size:15px;color:var(--text-secondary);margin-top:var(--space-1)">Aarohan festival expanded to
            three days of events.</p>
        </article>
      </div>
      <h2 style="font-family:var(--font-serif);font-size:32px;margin-bottom:var(--space-5)">Why Choose Us</h2>
      <div class="grid grid--3">
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">46+ Years of Excellence</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Established 1978, proven track record in education.</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">Industry-Aligned Curriculum</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Programs designed with industry input for employability.
          </p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">Student-Centric Approach</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Small class sizes, mentorship, and personalized
            attention.</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">Modern Infrastructure</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Smart classrooms, advanced labs, and collaborative
            spaces.</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">Global Exposure</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Exchange programs, international conferences, and
            partnerships.</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <h3 style="font-size:18px;margin-bottom:var(--space-2)">Strong Placement Support</h3>
          <p style="font-size:14px;color:var(--text-secondary)">Dedicated placement cell with 200+ recruiter
            connections.</p>
        </article>
      </div>
    </div>
  </main>
  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="{{ asset('assets/images/hindusthan_logo.png') }}" alt="Hindusthan College" class="footer-logo" />
        <p>A living archive of the people, ideas, and occasions that make our campus feel like home.</p>
        <div class="social-links">
          <a href="https://www.instagram.com/hindusthancolleges" target="_blank" rel="noreferrer"
            aria-label="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-earth" aria-hidden="true">
              <path d="M21.54 15H17a2 2 0 0 0-2 2v4.54">
              </path>
              <path d="M7 3.34V5a3 3 0 0 0 3 3a2 2 0 0 1 2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2c0-1.1.9-2 2-2h3.17">
              </path>
              <path d="M11 21.95V18a2 2 0 0 0-2-2a2 2 0 0 1-2-2v-1a2 2 0 0 0-2-2H2.05">
              </path>
              <circle cx="12" cy="12" r="10">
              </circle>
            </svg>
          </a>
          <a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank" rel="noreferrer"
            aria-label="LinkedIn">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-mail" aria-hidden="true">
              <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7">
              </path>
              <rect x="2" y="4" width="20" height="16" rx="2">
              </rect>
            </svg>
          </a>
          <a href="https://youtube.com/@hindusthaneducationalinsti5809" target="_blank" rel="noreferrer"
            aria-label="YouTube">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-play" aria-hidden="true">
              <path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z">
              </path>
            </svg>
          </a>
        </div>
      </div>
      <div>
        <h3>Explore</h3>
        <a href="{{ route('events') }}">Events</a>
        <a href="{{ route('gallery') }}">Gallery</a>
        <a href="{{ route('calendar') }}">Calendar</a>
        <a href="{{ route('announcements') }}">News</a>
      </div>
      <div>
        <h3>Academics</h3>
        <a href="{{ route('academics') }}">Programs</a>
        <a href="{{ route('departments') }}">Departments</a>
        <a href="{{ route('admissions') }}">Admissions</a>
        <a href="{{ route('placements') }}">Placements</a>
      </div>
      <div>
        <h3>Campus</h3>
        <a href="{{ route('college-life') }}">College Life</a>
        <a href="{{ route('facilities') }}">Facilities</a>
        <a href="{{ route('alumni') }}">Alumni</a>
        <a href="{{ route('achievements') }}">Achievements</a>
      </div>
      <div>
        <h3>Contact</h3>
        <p>
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-map-pin" aria-hidden="true" style="display:inline;margin-right:6px">
            <path
              d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
            </path>
            <circle cx="12" cy="10" r="3">
            </circle>
          </svg>Hindusthan Gardens, Coimbatore
        </p>
        <p>
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-phone" aria-hidden="true" style="display:inline;margin-right:6px">
            <path
              d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
            </path>
          </svg>+91 98431 33333
        </p>
        <p>
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-mail" aria-hidden="true" style="display:inline;margin-right:6px">
            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7">
            </path>
            <rect x="2" y="4" width="20" height="16" rx="2">
            </rect>
          </svg>info@hindusthan.net
        </p>
      </div>
    </div>
    <div class="footer-bottom">
      <span> <a href="https://www.hindusthan.net/index.html" target="_blank">© 2026 Hindusthan College of Arts &amp;
          Science</a>
      </span>
      <span>
        <a href="https://hicas.ac.in/" target="_blank">hicas.ac.in</a>
      </span>
    </div>
  </footer> -->

  <style>
    [data-aos] {
      opacity: 1 !important;
      transform: none !important;
    }

    .section-banner.bg-1 {
      background-image: linear-gradient(rgba(8, 18, 32, 0.45), rgba(8, 18, 32, 0.45)), url("/assets/images/arts1.jpg");
    }

    .section-banner .section-info {
      background-image: none;
    }

    i.bx {
      display: inline-block;
      font-family: Arial, sans-serif;
      font-style: normal;
      line-height: 1;
    }

    .bxs-time::before {
      content: "\25F7";
    }

    .bxs-envelope::before,
    .bx-envelope::before {
      content: "\2709";
    }

    .bxs-graduation::before {
      content: "\25A4";
    }

    .bxs-quote-left::before {
      content: "\201C";
    }

    .bxs-phone-call::before {
      content: "\260E";
    }

    .bx-book-content::before {
      content: "\25A4";
    }

    .bx-chevron-right::before {
      content: "\203A";
    }

    .bx-link-external::before {
      content: "\2197";
    }

    .bx-right-arrow-alt::before {
      content: "\2192";
    }

    .bx-up-arrow-alt::before {
      content: "\2191";
    }

    .bx-message-dots::before {
      content: "\2026";
    }

    .bxl-facebook::before {
      content: "f";
      font-weight: 700;
    }

    .bxl-instagram::before,
    .bxl-instagram-alt::before {
      content: "\25CE";
    }

    .bxl-linkedin::before,
    .bxl-linkedin-square::before {
      content: "in";
      font-weight: 700;
    }

    .bxl-twitter::before {
      content: "X";
      font-weight: 700;
    }

    .bxl-whatsapp::before {
      content: "\260E";
    }

    .image-fallback {
      align-items: center;
      background: rgba(15, 26, 46, 0.06);
      border-radius: 8px;
      color: #5a6578;
      display: flex;
      font-size: 13px;
      justify-content: center;
      min-height: 72px;
      padding: 12px;
      text-align: center;
    }

    .news-ticker {
      background: #002a54;
      margin-top: 50px;
      margin-bottom: -50px;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      overflow: hidden;
      /* position: relative; */
      color: #fff;

    }

    .news-ticker-container {
      white-space: nowrap;
      overflow: hidden;
      width: 100%;
    }

    .news-ticker-content {
      display: inline-block;
      white-space: nowrap;
      padding-left: 100%;
      animation: ticker 80s linear infinite;
      will-change: transform;
    }

    .news-ticker-content:hover {
      animation-play-state: paused;
    }

    .news-ticker-item {
      display: inline-block;
      margin-right: 50px;
    }

    @keyframes ticker {
      0% {
        transform: translate3d(0, 0, 0);
      }

      100% {
        transform: translate3d(-100%, 0, 0);
      }
    }
  </style>


  <style>
    :root {
      --teal: #0e9aa4;
      --accent: #f4b400;
      --text: #07202a;
      --muted: #f5f7f8;
      --container-max: 1200px;
    }

    /* Layout */
    .founder-banner {
      padding: 18px 12px;
      background: #fff;
    }

    .founder-banner .container {
      max-width: var(--container-max);
      margin: 0 auto;
    }

    /* Card */
    .founder-card {
      display: flex;
      gap: 20px;
      align-items: center;
      background: var(--teal);
      border-radius: 4px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    /* Photo */
    .founder-photo {
      flex: 0 0 140px;
      /* fixed width on desktop */
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      background: linear-gradient(180deg, rgba(0, 0, 0, 0.04), rgba(255, 255, 255, 0.02));
    }

    .founder-photo img {
      display: block;
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 4px;
      border: 4px solid rgba(255, 255, 255, 0.08);
    }

    /* Content */
    .founder-content {
      padding: 18px 26px;
      color: #fff;
      flex: 1;
    }

    .super-title {
      margin: 0 0 6px 0;
      font-family: "Poppins", sans-serif;
      font-size: 16px;
      letter-spacing: 0.6px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    /* vertical accent bar left of title */
    .accent-bar {
      display: inline-block;
      width: 6px;
      height: 22px;
      background: var(--accent);
      border-radius: 2px;
      margin-right: 6px;
    }

    /* quote and name */
    .quote {
      margin: 6px 0 6px 0;
      font-family: "Sarabun", sans-serif;
      font-size: 15px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.95);
      line-height: 1.3;
    }

    .name {
      margin: 0;
      font-size: 13px;
      color: rgba(255, 255, 255, 0.9);
      font-weight: 600;
      margin-top: 6px;
    }

    /* small decorative left padding to mirror image in design */
    .founder-card::before {
      content: "";
      width: 6px;
      background: transparent;
      display: block;
    }

    /* Responsive: stack on small screens */
    @media (max-width:800px) {
      .founder-card {
        flex-direction: row;
      }

      .founder-photo {
        flex: 0 0 110px;
        padding: 8px;
      }

      .founder-photo img {
        width: 90px;
        height: 90px;
      }

      .founder-content {
        padding: 14px;
      }

      .super-title {
        font-size: 15px;
      }

      .quote {
        font-size: 14px;
      }
    }

    /* Mobile: image above text for very small widths */
    @media (max-width:480px) {
      .founder-card {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
      }

      .founder-photo {
        order: 0;
        padding: 14px;
        background: transparent;
      }

      .founder-photo img {
        width: 120px;
        height: 120px;
        margin: 0 auto;
      }

      .founder-content {
        padding: 16px 12px 20px;
      }

      .super-title {
        justify-content: center;
      }

      .accent-bar {
        height: 20px;
      }
    }
  </style>






  <!-- Start Section Banner Area -->
  <div class="section-banner bg-1">
    <div class="container">
      <div class="banner-spacing">
        <div class="section-info">
          <h2 data-aos="fade-zoom-in" data-aos-delay="100">About Us</h2>
          <p data-aos="fade-zoom-in" data-aos-delay="200">Hindusthan Education Trust is guided by a dedicated and
            experienced management team committed to delivering quality education and holistic development.</p>
        </div>
      </div>
    </div>
  </div>
  <!-- End Section Banner Area -->


  <!-- Start News Ticker Area -->
  <div class="news-ticker ptb-100">
    <div class="container">
      <div class="news-ticker-container">
        <div class="news-ticker-content">
          <span class="news-ticker-item">Welcome to Hindusthan Educational Institutions</span>
        </div>
      </div>
    </div>
  </div>
  <!-- End News Ticker Area -->


  <!-- Start About Us Area -->
  <div class="about-us-area ptb-100">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5 col-md-12">
          <div class="text-content" data-aos="fade-up" data-aos-delay="100">
            <div class="sub-title">
              <i class='bx bxs-graduation'></i>
              <p>About the Trust</p>
            </div>
            <h3 class="title-anim">A Legacy of Excellence in Education</h3>
            <p class="title-anim" style="text-align: justify;">Hindusthan Educational and Charitable Trust (HECT)
              established in the year 1992 with a vision to serve the poor & needy of the society. This realization
              embarked the journey of HECT - in 1998 with the establishment of Hindusthan College of Arts & Science
              (HICAS), one of the finest Arts & Science college in Tamilnadu which remains the flagship institute of the
              group.</p>
            <a class='default-btn' href='{{ route('contact') }}'>Contact-us</a>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row justify-content-end">
            <!-- <div class="col-lg-6 col-sm-6 col-md-6">
                                <div class="content" data-aos="fade-right" data-aos-delay="100">
                                <img src="{{ asset('assets/img/all-img/about-image.png') }}" alt="image">
                                </div>
                            </div> -->
            <div class="col-lg-10 col-sm-12 col-md-12">
              <div class="notice-content" data-aos="fade-right" data-aos-delay="200"
                style="border-radius: 30px 50px 30px 50px;">
                <i class='bx bxs-quote-left'></i>
                <h4 class="title-anim">Knowledge Beyond Boundaries</h4>
                <p class="title-anim">“With a commitment to fostering academic excellence, professional competence, and
                  ethical values, HECT has transformed the educational landscape of Tamil Nadu by establishing a wide
                  network of institutions that offer diverse programs ranging from school to postgraduate and doctoral
                  levels.".</p>
                <div class="author-info">
                  <!-- <span>Shri. T. S. R. Khannaiyann</span> -->
                  <h5>Shri. T. S. R. Khannaiyann</h5>
                  <p>Founder & Chairman</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End About Us Area -->



  <!-- Start Academics Area -->
  <div class="academics-area bg-color-1 ptb-100">
    <div class="container">
      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-title">
          <i class='bx bxs-graduation'></i>
          <p>Academics</p>
        </div>
        <h2>Where Excellence Meets Opportunity</h2>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-4 col-sm-6 col-md-6">
          <div class="academics-item" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('assets/img/icon/education-1.png') }}" alt="icon">
            <h4>Education Services</h4>
            <p>Hindusthan Education Trust (HECT) offers education from school to research levels, emphasizing academic
              excellence, innovation, and industry-ready, value-based learning.</p>
            <a href='{{ route('academics') }}'>Learn More <i class='bx bx-right-arrow-alt'></i></a>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6 col-md-6">
          <div class="academics-item active" data-aos="fade-up" data-aos-delay="200">
            <img src="{{ asset('assets/img/icon/education-2.png') }}" alt="icon">
            <h4>International Hubs</h4>
            <p>HECT’s International Hubs offer global exposure through student exchange, joint research, internships,
              and international certifications.</p>
            <a href='{{ route('campus-life') }}'>Learn More <i class='bx bx-right-arrow-alt'></i></a>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6 col-md-6">
          <div class="academics-item" data-aos="fade-up" data-aos-delay="300">
            <img src="{{ asset('assets/img/icon/education-3.png') }}" alt="icon">
            <h4>Bachelor’s and Master’s</h4>
            <p>HECT offers UG and PG programs in engineering, science, arts, commerce, management, and pharmacy with a
              focus on academic and industry excellence.</p>
            <a href='{{ route('academics') }}'>Learn More <i class='bx bx-right-arrow-alt'></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End Academics Area -->
  <!-- <div class="events-area-2">
                
                <section class="founder-banner">
                <div class="container">
                    <div class="founder-card">
                    <div class="founder-photo">
                        <img src="{{ asset('assets/home/comman/saraswathi_mam1-removebg-preview.png') }}" alt="Founder & Chairman">
                    </div>

                    <div class="founder-content">
                        <h4 class="super-title"><span class="accent-bar" aria-hidden="true"></span>FOUNDER &amp; CHAIRMAN</h4>
                        <p class="quote">"Bringing the best in the industry to this competitive world"</p>
                        <p class="name">- Shri. T.S.R. Khannaaiyann</p>
                    </div>
                    </div>
                </div>
                </section>

                
                <section class="founder-banner">
                <div class="container">
                    <div class="founder-card">
                    

                    <div class="founder-content">
                        <h4 class="super-title"><span class="accent-bar" aria-hidden="true"></span>FOUNDER &amp; CHAIRMAN</h4>
                        <p class="quote">"Bringing the best in the industry to this competitive world"</p>
                        <p class="name">- Shri. T.S.R. Khannaaiyann</p>
                    </div>

                    <div class="founder-photo">
                        <img src="{{ asset('assets/home/comman/saraswathi_mam1-removebg-preview.png') }}" alt="Founder & Chairman">
                    </div>
                    </div>
                </div>
                </section>


           
        </div>
 -->

  <!-- Start Events Area 2 -->
  <div class="events-area-2 pt-100">
    <div class="container">
      <div class="section-title section-title-2" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-title">
          <p>Management</p>
        </div>
        <h3>Hindusthan Educational Institutions<br></h3>
        <h6> Behind Nava India,
          Coimbatore - 641028,
          Tamil Nadu </h6>

      </div>


      <div class="event lg" data-aos="fade-up" data-aos-delay="100">
        <div class="content">
          <div style="flex: 1 1 100px; padding: 20px; text-align: center; box-sizing: border-box;">
            <img src="{{ asset('assets/hindusthan_images/Khannaiyann_sir1.png') }}" alt="image"
              style="max-width: 100%; height: auto; border-radius: 10px;">
          </div>
          <div class="text">
            <div class="tag">Founder & Chairman</div>
            <h2><a href='#'>Shri. T. S. R. Khannaiyann</a></h2>
            <!-- <span>October 06, 2024</span> -->
            <p>Shri T. S. R. Khannaiyann, Founder & Chairman of HET, is a visionary industrialist who established the
              Trust in 1992 to provide quality education. Today, it serves over 22,000 students across diverse fields.
            </p>
            <div class="link"><a href='#'><i class='bx bx-link-external'></i></a></div>
          </div>
        </div>
      </div>
      <hr>

      <div class="event lg " data-aos="fade-up" data-aos-delay="100">
        <div class="content active">
          <!-- Text Section -->
          <div class="text">
            <div class="tag">Managing Trustee</div>
            <h2><a href='#'>Smt. T. R. K Sarasuwathi</a></h2>
            <p>
              Smt. T. R. K. Sarasuwathi is the Managing Trustee of Hindusthan Education Trust. She plays a key role in
              the Trust’s growth and social initiatives, focusing on education, welfare, and community development.
            </p>
            <div class="link"><a href='#'><i class='bx bx-link-external'></i></a></div>
          </div>
          <!-- Image Section -->
          <div style="flex: 1 1 100px; padding: 20px; text-align: center; box-sizing: border-box;">
            <img src="{{ asset('assets/hindusthan_images/saraswathi_mam1.png') }}" alt="image"
              style="max-width: 100%; height: auto; border-radius: 10px;">
          </div>


        </div>
      </div>

      <hr>
      <div class="event lg" data-aos="fade-up" data-aos-delay="100">
        <div class="content">
          <!-- Image Section -->
          <div style="flex: 1 1 100px; padding: 20px; text-align: center; box-sizing: border-box;">
            <img src="{{ asset('assets/hindusthan_images/priya_mam1.png') }}" alt="image"
              style="max-width: 100%; height: auto; border-radius: 10px;">
          </div>

          <div class="text">
            <div class="tag">Executive Trustee & Secretary</div>
            <h2><a href='#'>Dr. K. Priya</a></h2>
            <!-- <span>October 06, 2024</span> -->
            <p>Dr. K. Priya is the Executive Trustee & Secretary of Hindusthan Education Trust. She oversees daily
              operations, manages multiple institutions, and drives academic excellence and innovation.</p>
            <div class="link"><a href='#'><i class='bx bx-link-external'></i></a></div>
          </div>
        </div>
      </div>

      <hr>
      <div class="event lg" data-aos="fade-up" data-aos-delay="100">
        <div class="content">

          <div class="text">
            <div class="tag">Trustee</div>
            <h2><a href='#'>ER. K. Sakthivel</a></h2>
            <!-- <span>October 06, 2024</span> -->
            <p>Er. K. Sakthivel is a Trustee of Hindusthan Education Trust. An engineering graduate, he plays a key role
              in managing and expanding the Trust’s educational institutions, ensuring quality education and growth.</p>
            <div class="link"><a href='#'><i class='bx bx-link-external'></i></a></div>
          </div>

          <!-- Image Section -->
          <div style="flex: 1 1 100px; padding: 20px; text-align: center; box-sizing: border-box;">
            <img src="{{ asset('assets/hindusthan_images/sakthivel_sir1.png') }}" alt="image"
              style="max-width: 100%; height: auto; border-radius: 10px;">
          </div>
        </div>
      </div>



    </div>
  </div>




  <!-- ACCREDITATIONS AND RECOGNITIONS  Start-->
  <div class="about-us-area">
    <div class="container">

      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-title">
          <p>RECOGNITIONS</p>
        </div>
        <h3>Our Prestigious Accreditations</h2>
      </div>
      <!-- ACCREDITATIONS AND RECOGNITIONS -->
      <section class="accreditations-section" data-aos="fade-up" data-aos-delay="100">
        <div class="container">

          <!-- Heading -->
          <div class="accreditations-heading">
            <span class="accent-bar"></span>
            <h2>ACCREDITATIONS AND RECOGNITIONS</h2>
          </div>

          <!-- Grid -->
          <div class="accreditations-grid" data-aos="fade-up" data-aos-delay="100">
            <!-- 1 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/naac_logo.png') }}" alt="NAAC A++">
              <p>NAAC A++, CGPA 3.66 (Second Cycle, 2023).</p>
            </div>

            <!-- 2 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/iso.png') }}" alt="ISO 9001:2015">
              <p>ISO 9001:2015 Quality Management Certification (TÜV Rheinland).</p>
            </div>

            <!-- 3 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/aicte.png') }}" alt="AICTE">
              <p>AICTE Approval for Engineering / Technology Programs.</p>
            </div>

            <!-- 4 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/nba.png') }}" alt="NBA">
              <p>NBA Accreditation for Select UG Engineering Programs.</p>
            </div>

            <!-- 5 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/ugc.png') }}" alt="UGC">
              <p>UGC 2(f) &amp; 12(B) Recognition.</p>
            </div>

            <!-- 6 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/naac.png') }}" alt="NAAC A Grade">
              <p>NAAC ‘A’ Grade (Valid up to 31-12-2025).</p>
            </div>

            <!-- 7 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/ca.png') }}" alt="Council of Architecture">
              <p>Council of Architecture (CoA) Approval for B.Arch.</p>
            </div>

            <!-- 8 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/anna_university.png') }}" alt="Anna University">
              <p>Anna University Affiliation (Architecture).</p>
            </div>

            <!-- 9 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/cambridge.png') }}" alt="Cambridge">
              <p>Cambridge International (CAIE) Curriculum Affiliation.</p>
            </div>

            <!-- 10 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/tn.png') }}" alt="Tamil Nadu State Board">
              <p>Tamil Nadu State Board (TNBHSE) Affiliation (Matriculation Higher Secondary).</p>
            </div>

            <!-- 11 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/images/accreditations/bharathiyar_university.png') }}" alt="Bharathiar University">
              <p>Bharathiar University Affiliation (Arts &amp; Science, Science &amp; Commerce).</p>
            </div>
            <!-- 12 -->
            <div class="accreditation-card">
              <img src="{{ asset('assets/college_logos/ar11a_logo.png') }}" alt="ISO 9001:2015">
              <p>ISO 9001:2015 Quality Management Certification (TÜV Rheinland).</p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>



  <!-- Start Ranking Ticker Section -->
  <div class="activities-area pb-100">

    <div class="ranking-ticker-section pb-100" data-aos="fade-up" data-aos-delay="100">
      <div class="container">
        <div class="section-title">
          <p>Excellence reflected in our achievements</p>
          <h2>Our Rankings & Recognition</h2>
        </div>
        <div class="ranking-ticker-wrapper">
          <div class="ranking-ticker">
            <!-- Original items -->
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/naac_logo.png') }}" alt="NAAC" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">NAAC A+</span>
                <span class="rank-text">Accredited Institutions</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/nirf_logo.png') }}" alt="NIRF" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">NIRF Ranked</span>
                <span class="rank-text">Top Engineering College</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/ar11a_logo.png') }}" alt="ISO" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">ISO 9001:2015</span>
                <span class="rank-text">Certified Institutions</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/inovation_logo.png') }}" alt="Education World" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">5 Star</span>
                <span class="rank-text">Rating by Education World</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/25+.png') }}" alt="Education World" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">25 years</span>
                <span class="rank-text">Legacy of Education</span>
              </div>
            </div>
            <!-- Cloned items for seamless loop -->
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/naac_logo.png') }}" alt="NAAC" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">NAAC A+</span>
                <span class="rank-text">Accredited Institutions</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/nirf_logo.png') }}" alt="NIRF" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">NIRF Ranked</span>
                <span class="rank-text">Top Engineering College</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/ar11a_logo.png') }}" alt="ISO" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">ISO 9001:2015</span>
                <span class="rank-text">Certified Institutions</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/inovation_logo.png') }}" alt="Education World" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">5 Star</span>
                <span class="rank-text">Rating by Education World</span>
              </div>
            </div>
            <div class="ranking-item">
              <img src="{{ asset('assets/college_logos/25+.png') }}" alt="Education World" class="rank-image">
              <div class="rank-content">
                <span class="rank-badge">25 years</span>
                <span class="rank-text">Legacy of Education</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End Ranking Ticker Section -->

  <section class="counter-section " data-aos="fade-up" data-aos-delay="100">
    <div class="container">
      <!-- Center Banner -->
      <div class="center-banner">
        <h1>WHAT MAKES</h1>
        <h1><span class="highlight">HINDUSTHAN</span> GREAT,</h1>
        <h2>MAKES YOU GREAT?</h2>
      </div>

      <!-- Statistics Section -->
      <div class="stats-container">
        <!-- 20+ Scholarships -->
        <div class="stat-box">
          <div class="stat-content">
            <div class="stat-number">
              <span class="plus-sign">+</span>
              <span class="counter" data-target="20">0</span>
            </div>
            <div class="stat-description">
              <p>Crore students<br>scholarships offered</p>
            </div>
          </div>
        </div>

        <!-- 25+ International -->
        <div class="stat-box">
          <div class="stat-content">
            <div class="stat-number">
              <span class="plus-sign">+</span>
              <span class="counter" data-target="25">0</span>
            </div>
            <div class="stat-description">
              <p>International<br>collaboration</p>
            </div>
          </div>
        </div>

        <!-- 75+ Startups -->
        <div class="stat-box">
          <div class="stat-content">
            <div class="stat-number">
              <span class="plus-sign">+</span>
              <span class="counter" data-target="75">0</span>
            </div>
            <div class="stat-description">
              <p>Start ups <br> Business </p>
            </div>
          </div>
        </div>


        <!-- 30+ Years -->
        <div class="stat-box">
          <div class="stat-content">
            <div class="stat-number">
              <span class="plus-sign">+</span>
              <span class="counter" data-target="30">0</span>
            </div>
            <div class="stat-description">
              <p>Years of<br>Empowering Young Minds</p>
            </div>
          </div>
        </div>

        <!-- 250+ Industrial Ideas -->
        <div class="stat-box">
          <div class="stat-content">
            <div class="stat-number">
              <span class="plus-sign">+</span>
              <span class="counter" data-target="250">0</span>
            </div>
            <div class="stat-description">
              <p>Industrial Ideas<br>submitted for<br>industrial organization</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- End About Us Area -->
  <div class="about-us-area" data-aos="fade-up" data-aos-delay="100">
    <div class="container">

      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-title">
          <p>VALUES & EXCELLENCE</p>
        </div>
        <h3>The Vision of Smt. Sarasuwathi Kannaiyan</h3>
      </div>
      <!-- Saraswathi Kannaiyan Section (paste into the existing europe-tour markup) -->
      <section class="europe-tour" aria-labelledby="saraswathi-heading">
        <div class="wrap">
          <div class="tour-row">

            <!-- LEFT: headings + description + icons -->
            <!-- LEFT: headings + description + icons -->
            <div class="tour-left" aria-hidden="false">

              <h2 id="saraswathi-heading" class="tour-title">
                SMT. Sarasuwathi KANNAIYAN<br>
                <span class="accent">Guiding with Excellence, Inspiring Generations</span>
              </h2>

              <p class="tour-desc">
                Hindusthan Educational Institutions proudly celebrates the remarkable leadership and
                philanthropic vision of Smt. Sarasuwathi Kannaiyan. Her lifelong dedication to value-based
                education, discipline, compassion, and academic excellence continues to shape the identity and
                growth of HEI. Her guidance has empowered generations of students to discover their potential
                and become responsible global citizens.
              </p>

              <!-- ICONS -->


            </div>

            <!-- RIGHT: portrait / collage -->
            <!-- <div class="tour-right" aria-hidden="false">
                        <img src="{{ asset('assets/home/comman/mam_design.png') }}" alt="Smt Saraswathi Kannaiyan portrait" class="tour-collage">
                    </div> -->
            <div class="tour-right" aria-hidden="false">
              <img src="{{ asset('assets/home/comman/hindusthan_design.png') }}" alt="Smt Saraswathi Kannaiyan portrait"
                class="tour-collage">
            </div>

          </div>
        </div>
      </section>

    </div>
  </div>


  <div class="about-us-area pb-100">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12 col-md-12">
          <div class="text-content" data-aos="fade-up" data-aos-delay="100">
            <div class="sub-title">
              <i class='bx bxs-graduation'></i>
              <p>About the Trust</p>
            </div>
            <h2 class="title-anim">A Legacy of Trust</h2>
            <p class="title-anim" style="text-align: justify;">&nbsp Hindusthan Educational and Charitable Trust (HECT)
              established in the year 1992 with a vision to serve the poor & needy of the society. This realization
              embarked the journey of HECT - in 1998 with the establishment of Hindusthan College of Arts & Science
              (HICAS), one of the finest Arts & Science college in Tamilnadu which remains the flagship institute of the
              group.

              An initial step taken by a great visionary Sri. T.S.R.Khannaiyann, who nurtured a strong conviction to
              provide the best of education to the society today has resulted in a strong educational realm. HINDUSTHAN
              Group today has best infrastructure facilities with the application of varied teaching methodology. With
              highly qualified and dedicated teachers, the group has grown leaps and bounds and will continue to do so
              looking for both horizontal and vertical growth patterns. Presently, we have more than 1000 teaching staff
              and almost more than 500 non teaching staff.
            </p>
            <P class="title-anim" style="text-align: justify;margin-top: 20px;">&nbsp Since 1998 HINDUSTHAN Group of
              Institutions have grown leaps and bounds and has had a strong impact in the field of education throughout
              the country. With more than 6 campuses hosting 11 Institutions in Coimbatore the HINDUSTHAN Group provides
              education in the fields of Engineering, Arts, Science, Para Medical, Food & Technology, Communication,
              Masters in Business Administration, Education and also School Education. Presently, more than 22000
              students are pursuing various programs in all the institutions managed by the trust.

              <br>The Management has always stood by its commitment to the betterment of the student community and had
              at first established itself as a brand in the field of Education has reigned supreme with the ‘Life Time
              Education Achievement Award’ for giving back to society. The Management believes in quality and has set
              new trends/ innovative training methodology in all its Institutions that will assist students towards the
              road to success.
            </P>
            <P class="title-anim" style="text-align: justify;margin-top: 10px;">
              HINDUSTHAN Group believes in developing the overall personality of its students in order to create future
              responsible global citizens. Hence, imparting training is done based on the five principles of the
              HINDUSTHAN’s holistic development policy

              <br> &nbsp 1. To develop a spirit of inquiry and achieve Academic Excellence.

              <br> &nbsp 2. To inculcate a sense of discipline and character.

              <br> &nbsp 3. To develop a spirit of Social Commitment.

              <br> &nbsp 4. To promote a Culture of Peace in society.

              <br> &nbsp 5. To build a strong Industry – Institute Interface.


            </P>
            <P class="title-anim" style="text-align: justify;margin-top: 10px;">
              HINDUSTHAN has traversed the path of rapid development in education, along with the nation, often
              responding positively to changed needs and at times initiating significant changes. We have evolved in
              twenty-seven years by overcoming tough hurdles set more by limitations of thinking in that era, rather
              than lack of ability, to arrive at a point where we can explore the vastness of knowledge and
              possibilities on the global canvas.</p>
            <a class='default-btn' href='{{ route('contact') }}' style="align-items: center; ">Contact-us</a>
          </div>
        </div>


      </div>
    </div>
  </div>



  <!-- Start Subscribe Area -->
  <div class="subscribe-area ptb-100">
    <div class="container">
      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <div class="sub-title">
          <i class='bx bxs-graduation'></i>
          <p>Subscribe to Our Newsletter</p>
        </div>
        <h2>Get the Latest hindusthan.net News Delivered to You Inbox</h2>
      </div>

      <div class="subscribe-btn text-center" data-aos="fade-up" data-aos-delay="100">
        <a class="default-btn" href="https://apply.hindusthan.net/" target="_blank">Admission Open Now</a>
      </div>
    </div>
  </div>
  <!-- End Subscribe Area -->

  <!-- Start Footer Area -->
  <div class="footer-area">
    <div class="footer-top-info pb-100">
      <div class="content">
        <div class="image">
          <img src="{{ asset('assets/images/hindusthan_logo.png') }}" style="height: 80px;width: 80px;" alt="Hindusthan College">
        </div>
        <p>Hindusthan Educational Institutions, founded in 1992, offer quality education across diverse fields like
          engineering, science, arts, and management.</p>
        <ul>
          <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                class='bx bxl-facebook'></i></a></li>
          <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                class='bx bxl-instagram'></i></a></li>
          <li><a href="https://x.com/Hindusthanhce?t=cH1BisxThpHw8G_iyNXYDA&s=09"><i class='bx bxl-twitter'></i></a>
          </li>
          <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i
                class='bx bxl-linkedin-square'></i></a></li>
        </ul>
      </div>
    </div>
    <div class="footer-widget-info pt-100">
      <div class="container">
        <div class="row">
          <div class="col-lg-3 col-sm-6 col-md-6">
            <div class="footer-widget">
              <ul>
                <div>
                  <img class="logo-light logo-responsive-footer" src="{{ asset('assets/college_logos/hindusthan_logo_white.png') }}"
                    style="height:auto !important; width:auto !important; max-height:50px; margin-bottom: 20px; align-items: center;">
                </div>
                <p>City Campus, Nava India, Avinashi Road, Coimbatore - 641028 & Valley Campus, Pollachi
                  Highway, Coimbatore - 641032, Tamilnadu, India.</p>
                <div style="color: white;">
                  <i class="bx bxs-phone-call"></i> <a href="tel:+91 422 - 4440555" style="color: white;"> +91 422 -
                    4440555</a>
                </div>
                <div style="color: white;">
                  <i class="bx bxs-phone-call"></i> <a href="tel:+91 80983 33333" style="color: white;"> +91 80983
                    33333</a>
                </div>
                <div style="color: white;">
                  <i class="bx bxs-envelope"></i> <a href="mailto:info@hindusthan.net" style="color: white;">
                    info@hindusthan.net</a>
                </div>

              </ul>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-md-6">
            <div class="footer-widget">
              <h4>Our Campus</h4>
              <ul>
                <li><a href='https://hicas.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    Arts & Science</a></li>
                <li><a href='https://hicet.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    Engineering & Technology</a></li>
                <li><a href='http://hit.edu.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    Institute of Technology</a></li>
                <li><a href='https://hindusthan.net/hce/' target="_blank"><i class='bx bx-chevron-right'></i> College of
                    Education</a></li>
                <li><a href='https://hsoa.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    School of Architecture</a></li>
                <li><a href='https://hpc.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    Polytechnic College</a></li>
                <li><a href='https://hindusthan.net/hschool/' target="_blank"><i class='bx bx-chevron-right'></i>
                    Hindusthan School</a></li>
                <li><a href='https://his.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    International School</a></li>
                <li><a href='https://hindusthan.net/hichs/' target="_blank"><i class='bx bx-chevron-right'></i> College
                    of Health Science</a></li>
                <li><a href='https://www.hindusthan.net/hicon/' target="_blank"><i class='bx bx-chevron-right'></i>
                    College of Nursing</a></li>
                <li><a href='https://hisac.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                    College of Science & Commerce</a></li>
                <li><a href='https://hindusthan.net/hice/' target="_blank"><i class='bx bx-chevron-right'></i>
                    College of Engineering</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-md-6">
            <div class="footer-widget">
              <h4>Quick Links</h4>
              <ul>
                <li><a href='{{ route('admissions') }}'><i class='bx bx-chevron-right'></i> Apply For Admissions</a></li>
                <li><a href='{{ route('about') }}'><i class='bx bx-chevron-right'></i> About us</a></li>
                <li><a href='{{ route('academics') }}'><i class='bx bx-chevron-right'></i> UG Course</a></li>
                <li><a href='{{ route('academics') }}'><i class='bx bx-chevron-right'></i> PG Course</a></li>
                <li><a href='{{ route('campus-life') }}'><i class='bx bx-chevron-right'></i> Campus Experience</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 col-md-6">
            <div class="footer-widget">
              <h4>Location</h4>
              <ul>
                <div id="map" class="map-pd">
                  <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d62661.52189754748!2d76.99315200000001!3d11.012712!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265d0f0e202dd%3A0x6c1cb249318c77f!2shicas!5e0!3m2!1sen!2sin!4v1746593040542!5m2!1sen!2sin"
                    width="600" height="450" style="border-radius:20px 20px 20px 20px;" allowfullscreen=""
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="copy-right-area style-2">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-4">
            <div class="cpr-left">
              <!-- <p style="font-size: 12.5px;">Design & Developed by<a href="https://novacodex.in/" style="color: black;"> NovaCodex </a> ( HICAS - IT Alumni )</p> -->
            </div>
          </div>
          <div class="col-lg-8">
            <div class="cpr-right">
              <ul>
                <div class="cpr-left">
                  <p style="font-size: 15px;">Copyright© <a href="#">Hindusthan.net</a>, All rights reserved.</p>
                </div>

                <!-- <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Cookie Policy</a></li> -->
              </ul>
              <ul class="social-list">
                <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                      class='bx bxl-facebook'></i></a></li>
                <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                      class='bx bxl-instagram-alt'></i></a></li>
                <li><a href="https://x.com/Hindusthanhce?t=cH1BisxThpHw8G_iyNXYDA&s=09"><i
                      class='bx bxl-twitter'></i></a></li>
                <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i
                      class='bx bxl-linkedin-square'></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End Footer Area -->

  <div class="go-top active">
    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
      stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 19V5"></path>
      <path d="m5 12 7-7 7 7"></path>
    </svg>
  </div>

  <!-- existing code  -->

  <!-- start  Floating Contact Button -->
  <div class="floating-contact">
    <div class="main-button" role="button" tabindex="0" aria-label="Toggle contact options">
      <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path
          d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z">
        </path>
        <path d="M8 12h.01M12 12h.01M16 12h.01"></path>
      </svg>
    </div>
    <div class="contact-options" id="contactOptions">
      <a href="https://wa.me/918300604896?text=Hello%21%0AI%E2%80%99m%20interested%20in%20knowing%20more%20about%20your%20admissions.%0ACould%20you%20please%20share%20the%20details%20about%20courses%2C%20fees%2C%20eligibility%2C%20and%20the%20admission%20process%3F%0A%0AExcited%20to%20explore%20the%20opportunities%20at%20your%20institution.%20Thank%20you%21"
        class="contact-option" target="_blank">
        <i class='bx bxl-whatsapp'></i>
        <span>WhatsApp Message</span>
      </a>
      <a href="https://apply.hindusthan.net/" class="contact-option">
        <i class='bx bx-book-content'></i>
        <span>Admission Enquiry</span>
      </a>
      <a href="{{ route('contact') }}" class="contact-option">
        <i class='bx bx-envelope'></i>
        <span>Quick Contact</span>
      </a>
    </div>
  </div>

  <!--end Floating Contact Button -->


  <!-- Links of JS files -->
  <script>
    function replaceUnavailableImage(image) {
      if (!image.complete || image.naturalWidth > 0) return;
      const fallback = document.createElement("span");
      fallback.className = "image-fallback";
      fallback.setAttribute("role", "img");
      fallback.setAttribute("aria-label", image.alt || "Image unavailable");
      fallback.textContent = image.alt || "Image unavailable";
      image.replaceWith(fallback);
    }

    document.addEventListener("error", (event) => {
      if (event.target instanceof HTMLImageElement) {
        replaceUnavailableImage(event.target);
      }
    }, true);
    document.querySelectorAll("img").forEach(replaceUnavailableImage);

    document.querySelectorAll(".counter[data-target]").forEach((counter) => {
      counter.textContent = counter.dataset.target;
    });

    const contactButton = document.querySelector(".floating-contact .main-button");
    const contactOptions = document.querySelector(".floating-contact .contact-options");
    contactButton?.addEventListener("click", () => {
      const isOpen = contactOptions?.classList.toggle("active") ?? false;
      contactButton.classList.toggle("active", isOpen);
    });
    contactButton?.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        contactButton.click();
      }
    });

    document.querySelector(".go-top")?.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  </script>
@endsection
