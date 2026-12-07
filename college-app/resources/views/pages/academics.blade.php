{{-- Converted from html-site/academics.html --}}
@extends('layouts.public', ['hideFooter' => true])

@section('title', 'Academics | Hindusthan College')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/magnific-popup.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
@endpush

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/trust-logo-favicon.png') }}" />
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}" />
@endpush

@section('content')
  <!-- <main>
    <div class="page-wrap">
      <section class="page-intro">
        <p class="eyebrow">Learning Paths</p>
        <h1>Academics</h1>
        <p>Undergraduate and postgraduate programs designed around mentorship and practice.</p>
      </section>
      <div class="filter-pills">
        <button class="active">All</button>
        <button class="">Undergraduate</button>
        <button class="">Postgraduate</button>
      </div>
      <div class="grid grid--3">
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Undergraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">3 Years</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">B.Sc. Computer Science
          </h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Foundations
            in programming, systems, data, and responsible computing practice.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Computer Science</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Undergraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">3 Years</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">B.A. English Literature
          </h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Language,
            culture, and critical study of literature across periods and regions.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Arts &amp; Humanities</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Undergraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">3 Years</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">B.Com. Corporate
            Secretaryship</h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Business
            studies, accounting, and governance fundamentals for modern careers.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Commerce</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Postgraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">2 Years</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">M.Sc. Mathematics</h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Advanced
            algebra, analysis, and applied mathematics with research exposure.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Mathematics</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Postgraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">2 Years</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">M.A. Economics</h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Economic
            theory, data methods, and policy analysis for real-world issues.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Economics</p>
        </article>
        <article class="card" style="padding:var(--space-5)">
          <div style="display:flex;justify-content:space-between;margin-bottom:var(--space-3)">
            <span class="tag tag--orange">Postgraduate</span>
            <span style="font-size:12px;color:var(--muted-text)">1 Year</span>
          </div>
          <h3 style="font-family:var(--font-serif);font-size:20px;margin-bottom:var(--space-2)">PG Diploma in Journalism
          </h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.6;margin-bottom:var(--space-3)">Reporting,
            editing, and media production across print and digital platforms.</p>
          <p
            style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:var(--navy);border-top:1px solid var(--border);padding-top:var(--space-3)">
            Media Studies</p>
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

    .section-banner.bg-8 {
      background-image: linear-gradient(rgba(8, 18, 32, 0.45), rgba(8, 18, 32, 0.45)), url("/assets/images/arts3.jpg");
    }

    .section-banner .section-info {
      background-image: none;
    }

    .academics-section .ac-overview .pera-title h2 {
      flex-wrap: wrap;
      gap: 14px;
    }

    .academics-section .ac-overview .pera-title h2 > .program-count {
      align-items: baseline;
      display: inline-flex;
      flex: 0 0 auto;
      font-size: 128px;
    }

    .academics-section .ac-overview .pera-title h2 > .program-count > span {
      font-size: inherit;
      margin-right: 0;
    }

    .academics-section .ac-overview .pera-title h2 > .program-label {
      font-size: 35px;
    }

    @media (max-width: 700px) {
      .academics-section .ac-overview .pera-title h2 {
        align-items: center;
        flex-direction: column;
        font-size: clamp(22px, 6vw, 30px);
        gap: 0;
        line-height: 1.25;
        text-align: center;
      }

      .academics-section .ac-overview .pera-title h2 > .program-count {
        font-size: clamp(72px, 18vw, 100px);
      }

      .academics-section .ac-overview .pera-title h2 > .program-count > .counter {
        font-size: inherit;
      }

      .academics-section .ac-overview .pera-title h2 > .program-label {
        font-size: inherit;
      }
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

    .img-wrap .image-fallback {
      height: 100%;
      width: 100%;
    }

    i.bx {
      display: inline-block;
      font-family: Arial, sans-serif;
      font-style: normal;
      line-height: 1;
    }

    .bx-up-arrow-alt::before { content: "\2191"; }
    .bx-message-dots::before { content: "\2026"; }
    .bx-book-content::before,
    .bxs-bookmarks::before { content: "\25A4"; }
    .bx-right-arrow-alt::before { content: "\2192"; }
    .bx-arrow-back::before { content: "\2190"; }
    .bx-link-external::before { content: "\2197"; }
    .bx-chevron-right::before { content: "\203A"; }
    .bxs-envelope::before,
    .bx-envelope::before { content: "\2709"; }
    .bxs-time::before { content: "\25F7"; }
    .bxs-graduation::before { content: "\25A4"; }
    .bxl-facebook::before { content: "f"; font-weight: 700; }
    .bxl-instagram::before,
    .bxl-instagram-alt::before { content: "\25CE"; }
    .bxl-linkedin::before,
    .bxl-linkedin-square::before { content: "in"; font-weight: 700; }
    .bxl-twitter::before { content: "X"; font-weight: 700; }
    .bxl-whatsapp::before { content: "\260E"; }

        /* zig zag card styles start here */



        
    /* ===== Section title (small + line) ===== */
    .section-title1 {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 18px 0 10px;
    }
    .section-title1.left { justify-content: flex-start; }
    .section-title1.right { justify-content: flex-end; }

    .section-title1 h3 {
      font-family: "Playfair Display", serif;
      font-size: 18px;
      margin: 0;
      font-weight: 600;
      color: #21323a;
    }

                /* ===== Card ===== */
    .value-card {
      position: relative;
      background: #ffffff;
      border-radius: 12px;
      padding: 22px 26px;
      border: 2px solid #f0560e;
      box-shadow: 0 4px 14px rgba(0,0,0,0.06);
      margin-bottom: 40px;
      overflow: visible;
    }

    /* top accent bar */
    .value-card::before {
      content: "";
      position: absolute;
      top: -2px;
      left: 4px;
      width: 160px;
      height: 4px;
      border-radius: 4px 4px 0 0;
      background: linear-gradient(90deg,#f64242,#000000);
    }
    /* bottom-right accent */
    .value-card::after {
      content: "";
      position: absolute;
      bottom: -2px;
      right: 4px;
      width: 160px;
      height: 4px;
      border-radius: 0 0 4px 4px;
      background: linear-gradient(90deg,#f64242,#000000);
    }

    /* ===== Row layout ===== */
    .value-row {
      display: flex;
      gap: 20px;
      align-items: center;
    }
    .value-row.reverse { flex-direction: row-reverse; }

    /* left accent vertical small bar */
    .left-accent {
      width: 6px;
      height: 90px;
      background: #f5ede1;
      border-radius: 4px;
      flex-shrink: 0;
    }

    /* image wrapper */
    .img-wrap {
      width: 180px;
      height: 140px;
      border-radius: 6px;
      overflow: hidden;
      background: #e6e6e6;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .img-wrap img { width: 100%; height: 100%; object-fit: contain; }

    /* text */
    .text {
      flex: 1 1 auto;
      color: #444;
      font-size: 14px;
      line-height: 1.65;
      text-align: justify;
    }

    /* responsive adjustments */
    @media (max-width: 900px) {
      .img-wrap { width: 220px; height: 160px; }
      .section-title1 .line { width: 80px; }
      .value-card::before { left: 5px; width: 120px; }
      .value-card::after { right: 5px; width: 120px; }
    }
    @media (max-width: 700px) {
      .value-row, .value-row.reverse { flex-direction: column; align-items: stretch; }
      .left-accent { display: none; }
      .img-wrap { width: 100%; height: 180px; }
      .section-title1.left, .section-title1.right { justify-content: center; }
      .section-title1 .line { width: 60px; }
      /* .text { text-align: left; } */
    }


/* zig zag card styles end here */
    </style>



    <!-- Start Section Banner Area -->
    <div class="section-banner bg-8">
        <div class="container">
            <div class="banner-spacing">
                <div class="section-info">
                    <h2 data-aos="fade-zoom-in" data-aos-delay="100">Academics</h2>
                    <p data-aos="fade-zoom-in" data-aos-delay="200">Comprehensive, career-focused education across
                        diverse disciplines with practical learning.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Section Banner Area -->

    <!-- Start Academics Section Area -->
    <div class="academics-section ptb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="academics-left sticky-sidebar">
                        <div class="ac-category">
                            <ul>
                                <li><a class="active" href="#">Academic Overview</a></li>
                                <li><a href='{{ route('academics') }}'>Undergraduate</a></li>
                                <li><a href='{{ route('academics') }}'>Postgraduate</a></li>
                                <li><a href='{{ route('academics') }}'>Education</a></li>
                            </ul>
                        </div>
                        <div class="ac-contact">
                            <span>Quick Links</span>
                            <a href='{{ route('contact') }}'>Contact Us</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="ac-overview">
                        <div class="pera-title">
                            <div class="counters">

                                <h2>
                                    <span class="program-count"><span class="counter" data-target="140">0</span><span>+</span></span>
                                    <span class="program-label">Majors, Minors &amp;<br>Graduate Programs</span>
                                </h2>
                            </div>
                        </div>
                        <div class="pera-dec">
                            <p>Hindusthan Educational Institutions offer a comprehensive range of undergraduate and
                                postgraduate programs designed to equip students with academic excellence, practical
                                skills, and industry readiness.</p>
                            <p>With modern infrastructure, experienced faculty, and a focus on innovation and research,
                                the institution ensures that every student receives a well-rounded education that
                                prepares them for global careers and advanced study.</p>
                            <div class="gallery">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="gallery-image">
                                            <ul>
                                                <li><img src="{{ asset('assets/home/card/card_1.JPG') }}" alt="image"></li>
                                                <!-- <li><img src="{{ asset('assets/img/all-img/gallery-2.png') }}" alt="image"></li> -->
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="gallery-image">
                                            <img src="{{ asset('assets/home/card/card_3.JPG') }}" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="gallery-image">
                                            <ul>
                                                <li><img src="{{ asset('assets/college_images/hicas_group_1.JPG') }}" alt="image"></li>
                                                <!-- <li><img src="{{ asset('assets/img/all-img/gallery-5.png') }}" alt="image"></li> -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3>🎓 Degree Programs at Hindusthan</h3>
                            <p>Hindusthan Educational Institutions provide a dynamic range of undergraduate and
                                postgraduate degree programs tailored to meet evolving global standards and industry
                                demands. Spanning disciplines such as Engineering, Management, Science, Arts, Commerce,
                                Computer Applications, and more, each program is carefully crafted to deliver academic
                                depth, technical proficiency, and real-world relevance.
                            </p>
                            <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tem incid idunt ut labore et doloremgna aliqua. Ut enim ad minim ven iam quis nostrud xerci.</p> -->

                            <div class="catagorys">
                                <div class="row justify-content-center">
                                    <div class="col-lg-4 col-sm-4 col-md-4">
                                        <div class="pra-catagorys">
                                            <a href="{{ route('academics') }}">Education</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-4 col-md-4">
                                        <div class="pra-catagorys">
                                            <a href="{{ route('academics') }}">Undergraduate</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-4 col-md-4">
                                        <div class="pra-catagorys">
                                            <a href="{{ route('academics') }}">Postgraduate</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="graduate-area">
                                <div class="info-box">

                                    <h3>Graduate Areas of Study</h3>

                                    <div class="row">
                                        <div class="col-lg-6 col-sm-6 col-md-6">
                                            <div class="single-info">
                                                <a href="#">Business & Administration <i
                                                        class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                            <div class="single-info">
                                                <a href="#">Engineering<i
                                                        class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-6 col-md-6">
                                            <div class="single-info">
                                                <a href="#">Arts & Sciences <i
                                                        class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                            <div class="single-info">
                                                <a href="#">technology<i class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-6 col-md-6">
                                            <div class="single-info">
                                                <a href="#">Polytechnic <i
                                                        class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                            <div class="single-info">
                                                <a href="#">Commerce<i class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-6 col-md-6">
                                            <div class="single-info">
                                                <a href="#">Health Science <i
                                                        class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                            <div class="single-info">
                                                <a href="#">Nursing<i class='bx bx-arrow-back bx-rotate-180'></i></a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- <div class="graduate-events">
                                    <div class="content-items">
                                        <div class="content">
                                            <h2>Mission</h2>
                                            <p>"To empower students through quality education, innovation, and holistic development for a brighter future."</p>
                                            <a href="{{ route('about') }}">Read More</a>
                                        </div>
                                        <div class="image">
                                            <img src="{{ asset('assets/college_images/hicas_group_1.JPG') }}" alt="image">
                                        </div>
                                    </div>
                                </div> -->

                             <div class="about-us-area pt-100">
                                     <div class="container">
                                        <div class="section-title" data-aos="fade-up" data-aos-delay="100">
                                            <div class="sub-title">
                                                <i class='bx bxs-bookmarks'></i>
                                                <span>Core Values</span>
                                            </div>

                                            <h4 class="main-title">Shaping Futures, Empowering Minds</h4>

                                            <p class="desc">
                                                Dedicated to fostering excellence in education, innovation, and personal transformation.
                                            </p>
                                        </div>
                                      </div>
                             </div>
                            
                                    <div class="about-us-area ">
                                         <div class="container">
                                        
                                       <!-- 1 .Academic Excellence (image right) -->
                                                <div class="section-title1 left">
                                                <h3>Academic Excellence</h3>
                                                <div class="line"></div>
                                                </div>
                                                <div class="value-card">
                                                <div class="value-row">
                                                    <div class="left-accent" aria-hidden="true"></div>

                                                    <div class="img-wrap">
                                                    <!-- Replace with your actual image path -->
                                                    <img src="{{ asset('assets/images/academic-excellence.jpg') }}" alt="Academic Excellence">
                                                    </div>

                                                    <div class="text">
                                                    HECT is committed to fostering a spirit of inquiry and achieving academic excellence.
                                                    Institutions like Hindusthan College of Arts & Science (HICAS) emphasize developing a spirit of inquiry,
                                                    while Hindusthan College of Engineering and Technology (HICET) aims to produce professionals with strong
                                                    technical knowledge and innovative research skills.
                                                    </div>
                                                </div>
                                                </div>

                                                <!-- 2: Discipline and Character (image right) -->
                                                <div class="section-title1 right">
                                                <h3>Discipline and Character</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row reverse">
                                                    <div class="left-accent" aria-hidden="true"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/discipline.JPG') }}" alt="Discipline and Character">
                                                    </div>

                                                    <div class="text">
                                                    Inculcating a sense of discipline and character is central to HECT’s philosophy.
                                                    The institutions aim to build responsible global citizens by emphasizing values such as honesty,
                                                    hard work, and excellence. This approach is evident in the holistic development policies of HICAS and HICET.
                                                    </div>
                                                </div>
                                                </div>

                                                <!-- 3: Social Commitment (image left) -->
                                                <div class="section-title1 left">
                                                <h3>Social Commitment</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row">
                                                    <div class="left-accent" aria-hidden="true"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/social.jpg') }}" alt="Social Commitment">
                                                    </div>

                                                    <div class="text">
                                                    HECT believes in developing a spirit of social commitment among its students by engaging in community service
                                                    and promoting social responsibility. The institutions aim to create individuals who contribute positively to society.
                                                    This value is reflected in the activities and initiatives undertaken by HICAS and HICET.
                                                    </div>
                                                </div>
                                                </div>

                                                <!-- 4: Culture of Peace (image right) -->
                                                <div class="section-title1 right">
                                                <h3>Culture of Peace</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row reverse">
                                                    <div class="left-accent" aria-hidden="true"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/group-dance.jpeg') }}" alt="Culture of Peace">
                                                    </div>

                                                    <div class="text">
                                                    Promoting a culture of peace is integral to HECT’s mission. The institutions strive to instill values that foster harmony
                                                    and understanding among students, preparing them to be peacemakers in a diverse world. This commitment is evident in the ethos of HICAS and HICET.
                                                    </div>
                                                </div>
                                                </div>

                                                <!-- 5: Industry-Institute Interface (image left) -->
                                                <div class="section-title1 left">
                                                <h3>Industry-Institute Interface</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row">
                                                    <div class="left-accent" aria-hidden="true"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/industry.JPG') }}" alt="Industry Interface">
                                                    </div>

                                                    <div class="text">
                                                    Building a strong industry–institute interface is a priority for HECT. By collaborating with industries,
                                                    the institutions ensure that students receive practical exposure and are well-prepared for the professional world.
                                                    HICET, for instance, has established partnerships with various organizations to enhance learning experiences.
                                                    </div>
                                                </div>
                                                </div>

                                        
                                                 <!-- Innovation and Leadership -->
                                                <div class="section-title1 right">
                                                <h3>Innovation and Leadership</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row reverse">

                                                    <div class="left-accent"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/innovation.jpg') }}" alt="Innovation and Leadership">
                                                    </div>

                                                    <div class="text">
                                                    HECT emphasizes innovation and leadership as core values. The institutions encourage students 
                                                    to think creatively and take initiative, preparing them to lead in their respective fields. 
                                                    This focus on innovation is evident in the programs and projects undertaken by HICAS and HICET.
                                                    </div>

                                                </div>
                                                </div>

                                                <!-- Holistic Development -->
                                                <div class="section-title1 left">
                                                <h3>Holistic Development</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row">

                                                    <div class="left-accent"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/holistic.JPG') }}" alt="Holistic Development">
                                                    </div>

                                                    <div class="text">
                                                    HECT’s holistic development policy aims to nurture well-rounded individuals. By focusing on academic, 
                                                    physical, emotional, and social development, the institutions strive to create students who are not 
                                                    only academically proficient but also emotionally intelligent and socially responsible.
                                                    </div>

                                                </div>
                                                </div>

                                                <!-- Global Perspective -->
                                                <div class="section-title1 right">
                                                <h3>Global Perspective</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row reverse">

                                                    <div class="left-accent"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/global.JPG') }}" alt="Global Perspective">
                                                    </div>

                                                    <div class="text">
                                                    HECT instills a global perspective in its students. By exposing them to international standards and 
                                                    practices, the institutions prepare students to thrive in a globalized world. This global outlook 
                                                    is reflected in the curriculum and activities of HICAS and HICET.
                                                    </div>

                                                </div>
                                                </div>

                                                <!-- Sustainability and Environmental Responsibility -->
                                                <div class="section-title1 left">
                                                <h3>Sustainability and Environmental Responsibility</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row">

                                                    <div class="left-accent"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/sustainability.JPG') }}" alt="Sustainability and Environmental Responsibility">
                                                    </div>

                                                    <div class="text">
                                                    HECT promotes sustainability and environmental responsibility as core values. The institutions 
                                                    undertake initiatives to conserve resources and promote environmental awareness among students. 
                                                    This commitment is evident in the green campus initiatives and sustainability programs of 
                                                    HICAS and HICET.
                                                    </div>

                                                </div>
                                                </div>

                                                <!-- Ethical Practices -->
                                                <div class="section-title1 right">
                                                <h3>Ethical Practices</h3>
                                                <div class="line"></div>
                                                </div>

                                                <div class="value-card">
                                                <div class="value-row reverse">

                                                    <div class="left-accent"></div>

                                                    <div class="img-wrap">
                                                    <img src="{{ asset('assets/images/ethical.JPG') }}" alt="Ethical Practices">
                                                    </div>

                                                    <div class="text">
                                                    HECT upholds ethical practices in all its endeavors. The institutions emphasize the importance of 
                                                    integrity, transparency, and accountability in academic and administrative processes. This commitment 
                                                    to ethics is reflected in the governance and operations of HICAS and HICET.
                                                    </div>

                                                </div>
                                                </div>

                                    </div>
                                </div>


                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Academics Section Area -->

    

    <!-- Start Footer Area -->
    <div class="footer-area">
        <div class="footer-top-info pb-100">
            <div class="content">
                <div class="image">
                    <img src="{{ asset('assets/hindusthan_images/hindusthan_logo.png') }}" style="height: 80px;width: 80px;" alt="image">
                </div>
                <p>Hindusthan Educational Institutions, founded in 1992, offer quality education across diverse fields like engineering, science, arts, and management.</p>
                <ul>
                    <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                                class='bx bxl-facebook'></i></a></li>
                    <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                                class='bx bxl-instagram'></i></a></li>
                    <li><a href="https://x.com/Hindusthanhce?t=cH1BisxThpHw8G_iyNXYDA&s=09"><i class='bx bxl-twitter'></i></a></li>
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
                                <div>
                                    <a href="tel:+91 422 - 4440555" style="color: #868786;">+91 422 - 4440555</a>
                                </div>
                                <div>
                                    <a href="tel:+91 80983 33333" style="color: white;">+91 80983 33333</a>
                                </div>
                                <div>
                                    <a href="mailto:info@hindusthan.net" style="color: white;">info@hindusthan.net</a>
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
                                <li><a href='https://hindusthan.net/hce/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Education</a></li>
                                <li><a href='https://hsoa.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        School of Architecture</a></li>
                                <li><a href='https://hpc.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        Polytechnic College</a></li>
                                <li><a href='https://hindusthan.net/hschool/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> Hindusthan School</a></li>
                                <li><a href='https://his.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        International School</a></li>
                                <li><a href='https://hindusthan.net/hichs/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Health Science</a></li>
                                <li><a href='https://www.hindusthan.net/hicon/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Nursing</a></li>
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
                                <li><a href='{{ route('admissions') }}'><i class='bx bx-chevron-right'></i> Apply For
                                        Admissions</a></li>
                                <li><a href='{{ route('about') }}'><i class='bx bx-chevron-right'></i> About us</a></li>
                                <li><a href='{{ route('academics') }}'><i class='bx bx-chevron-right'></i> UG Course</a></li>
                                <li><a href='{{ route('academics') }}'><i class='bx bx-chevron-right'></i> PG Course</a></li>
                                <li><a href='{{ route('admissions') }}'><i class='bx bx-chevron-right'></i> Campus Experience</a>
                                </li>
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
                                        width="600" height="450" style="border-radius:20px 20px 20px 20px;"
                                        allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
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
                            <p style="font-size: 12.5px;">Design & Developed by<a href="https://novacodex.in/"
                                    style="color: black;"> NovaCodex </a> ( HICAS - IT Alumni )</p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="cpr-right">
                            <ul>
                                <div class="cpr-left">
                                    <p style="font-size: 15px;">Copyright© <a href="#">Hindusthan.net</a>, All rights
                                        reserved.</p>
                                </div>

                                <!-- <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Cookie Policy</a></li> -->
                            </ul>
                            <ul class="social-list">
                                <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                                            class='bx bxl-facebook'></i></a></li>
                                <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                                            class='bx bxl-instagram-alt'></i></a></li>
                                <li><a href="https://x.com/Hindusthanhce?t=cH1BisxThpHw8G_iyNXYDA&s=09"><i class='bx bxl-twitter'></i></a></li>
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
        <i class="bx bx-up-arrow-alt"></i>

    </div>

    <!-- existing code  -->

    <!-- start  Floating Contact Button -->
    <div class="floating-contact">
        <div class="main-button" role="button" tabindex="0" aria-label="Toggle contact options">
            <i class='bx bx-message-dots'></i>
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
