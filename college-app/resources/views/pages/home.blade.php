{{-- Converted from html-site/index.html --}}
@extends('layouts.public')

@section('title', 'Hindusthan College of Arts & Science | Events & Memories')

@push('preloads')
  <link rel="preload" as="image" href="{{ asset('assets/images/hindusthan_logo.png') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/arts1.jpg') }}"/>
  <link rel="preload" as="image" href="{{ asset('assets/images/arts3.jpg') }}"/>
@endpush

@section('content')
  <main>
  <div class="home-page">
  <section style="height:100vh;width:100%;background:var(--navy-dark);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;position:relative;overflow:hidden">
  <img src="{{ asset('assets/images/arts1.jpg') }}" alt="Campus" class="motion-img" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0.75"/>
  <div style="position:relative;z-index:1;max-width:800px;padding:var(--space-5)">
  <img src="{{ asset('assets/images/hindusthan_logo.png') }}" alt="Hindusthan College" style="height:80px;width:auto;margin:0 auto var(--space-5);object-fit:contain"/>
  <h1 style="font-family:inherit;font-size:clamp(40px, 6vw, 72px);font-weight:700;color:white;line-height:1.1;margin-bottom:var(--space-4)">
  <span style="color:#e03131">HINDUSTHAN</span>
  <br/>COLLEGE OF ARTS &amp; SCIENCE</h1>
  <p style="font-size:18px;color:rgba(255,255,255,0.7);max-width:500px;margin:0 auto var(--space-6)">Coimbatore | Erode | Salem — 30+ years of empowering young minds.</p>
  <a href="#home-content" style="display:inline-block;padding:16px 40px;background:var(--orange);color:white;font-weight:700;font-size:14px;letter-spacing:0.1em;text-transform:uppercase;border-radius:var(--radius);text-decoration:none;transition:background 0.3s">Enter Site</a>
  </div>
  </section>
  <div id="home-content">
  <section class="home-hero container">
  <div class="hero-content">
  <p class="eyebrow hero-eyebrow" style="font-size:14px;font-weight:800;letter-spacing:0.2em;color:var(--orange)">HINDUSTHAN COLLEGE OF ARTS &amp; SCIENCE</p>
  <h1 class="hero-name">Inspiring Minds,<br/>Shaping Futures</h1>
  <p class="hero-subtitle">Coimbatore | Erode | Salem</p>
  <p class="hero-copy">A premier group of colleges offering quality education across arts, science, engineering, and technology. 30+ years of empowering young minds.</p>
  <div class="hero-actions">
  <a class="btn btn--primary" href="{{ route('academics') }}">Explore Programs</a>
  <a class="btn btn--ghost" href="{{ route('events') }}">View Events <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  </div>
  </div>
  <div class="hero-visual">
  <img src="{{ asset('assets/images/arts1.jpg') }}" alt="Hindustan campus"/>
  </div>
  </section>
  <section class="home-section container">
  <div class="about-preview">
  <div>
  <p class="eyebrow">Our Legacy</p>
  <h2>Building futures since 1978</h2>
  </div>
  <div>
  <p>Hindusthan College of Arts &amp; Science has been a cornerstone of higher education in Coimbatore for over four decades. Founded with the vision of making quality education accessible, the college has grown into a vibrant campus of over 5,000 students across 24 departments.</p>
  <a class="link" href="{{ route('about') }}">Discover our story <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  </div>
  </div>
  </section>
  <section class="home-section">
  <div class="container">
  <div class="stats-strip">
  <div class="stat-block">
  <div class="stat-value">14</div>
  <div class="stat-label">Institutions</div>
  </div>
  <div class="stat-block">
  <div class="stat-value">25,000+</div>
  <div class="stat-label">Students Enrolled</div>
  </div>
  <div class="stat-block">
  <div class="stat-value">2,00,000+</div>
  <div class="stat-label">Graduates</div>
  </div>
  <div class="stat-block">
  <div class="stat-value">30+</div>
  <div class="stat-label">Years of Excellence</div>
  </div>
  <div class="stat-block">
  <div class="stat-value">25+</div>
  <div class="stat-label">International Collaborations</div>
  </div>
  </div>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Academics</p>
  <h2 class="section-title">Programs that shape careers</h2>
  <p class="section-subtitle">Industry-aligned curriculum across arts, science, and commerce.</p>
  </div>
  <div class="grid grid--3">
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Undergraduate</span>
  <span class="program-duration">3 Years</span>
  </div>
  <h3>B.Sc. Computer Science</h3>
  <p>Foundations in programming, systems, data, and responsible computing practice.</p>
  <div class="program-dept">Computer Science</div>
  </div>
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Undergraduate</span>
  <span class="program-duration">3 Years</span>
  </div>
  <h3>B.A. English Literature</h3>
  <p>Language, culture, and critical study of literature across periods and regions.</p>
  <div class="program-dept">Arts &amp; Humanities</div>
  </div>
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Undergraduate</span>
  <span class="program-duration">3 Years</span>
  </div>
  <h3>B.Com. Corporate Secretaryship</h3>
  <p>Business studies, accounting, and governance fundamentals for modern careers.</p>
  <div class="program-dept">Commerce</div>
  </div>
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Postgraduate</span>
  <span class="program-duration">2 Years</span>
  </div>
  <h3>M.Sc. Mathematics</h3>
  <p>Advanced algebra, analysis, and applied mathematics with research exposure.</p>
  <div class="program-dept">Mathematics</div>
  </div>
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Postgraduate</span>
  <span class="program-duration">2 Years</span>
  </div>
  <h3>M.A. Economics</h3>
  <p>Economic theory, data methods, and policy analysis for real-world issues.</p>
  <div class="program-dept">Economics</div>
  </div>
  <div class="program-card">
  <div class="program-card-header">
  <span class="program-level">Postgraduate</span>
  <span class="program-duration">1 Year</span>
  </div>
  <h3>PG Diploma in Journalism</h3>
  <p>Reporting, editing, and media production across print and digital platforms.</p>
  <div class="program-dept">Media Studies</div>
  </div>
  </div>
  <div style="text-align:center;margin-top:var(--space-6)">
  <a class="btn btn--secondary" href="{{ route('academics') }}">View All Programs</a>
  </div>
  </section>
  <section class="home-section container">
  <div class="image-banner">
  <img src="{{ asset('assets/images/arts3.jpg') }}" alt="Campus view"/>
  <div class="image-banner-text">
  <p class="eyebrow eyebrow--white">Campus Life</p>
  <h2>A vibrant place to learn &amp; grow</h2>
  <p>Modern classrooms, well-equipped labs, sprawling sports grounds, and a library that fuels curiosity.</p>
  <a class="btn btn--white" href="{{ route('college-life') }}">Explore Campus</a>
  </div>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Student Life</p>
  <h2 class="section-title">Moments that define us</h2>
  </div>
  <div class="memories-grid">
  <a class="memory-tile" href="{{ route('events.show', 1) }}">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Aarohan 2026" loading="lazy"/>
  <span>Aarohan 2026</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 2) }}">
  <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Future Forward Summit" loading="lazy"/>
  <span>Future Forward Summit</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 3) }}">
  <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Founders Day" loading="lazy"/>
  <span>Founders Day</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 4) }}">
  <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Intercollegiate Athletics" loading="lazy"/>
  <span>Intercollegiate Athletics</span>
  </a>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Events</p>
  <h2 class="section-title">Coming up next</h2>
  </div>
  <div class="events-grid">
  <a class="event-card" href="{{ route('events.show', 1) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Aarohan 2026" loading="lazy"/>
  <span class="tag tag--orange">Upcoming</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> MAR 14, 2026</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 10:00 AM</span>
  </div>
  <h3>Aarohan 2026</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Main Quadrangle</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Cultural</span>
  <span class="event-dept">Student Affairs</span>
  </div>
  </div>
  </a>
  <a class="event-card" href="{{ route('events.show', 2) }}">
  <div class="event-card-image">
  <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Future Forward Summit" loading="lazy"/>
  <span class="tag tag--orange">Upcoming</span>
  </div>
  <div class="event-card-body">
  <div class="event-card-meta">
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true">
  <path d="M8 2v3">
  </path>
  <path d="M16 2v3">
  </path>
  <rect x="3" y="3" width="18" height="18" rx="2">
  </rect>
  <path d="M3 9h18">
  </path>
  <path d="M8 13h.01">
  </path>
  <path d="M12 13h.01">
  </path>
  <path d="M16 13h.01">
  </path>
  <path d="M8 17h.01">
  </path>
  <path d="M12 17h.01">
  </path>
  <path d="M16 17h.01">
  </path>
  </svg> APR 02, 2026</span>
  <span>
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock" aria-hidden="true">
  <circle cx="12" cy="12" r="10">
  </circle>
  <path d="M12 6v6l4 2">
  </path>
  </svg> 9:30 AM</span>
  </div>
  <h3>Future Forward Summit</h3>
  <p class="event-card-location">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin" aria-hidden="true">
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
  </path>
  <circle cx="12" cy="10" r="3">
  </circle>
  </svg> Innovation Hall</p>
  <div class="event-card-footer">
  <span class="tag tag--navy">Technical</span>
  <span class="event-dept">Computer Science</span>
  </div>
  </div>
  </a>
  </div>
  </section>
  <section class="home-section container">
  <div style="border:1px solid var(--border);border-radius:var(--radius-lg);padding:var(--space-6);background:var(--surface)">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Announcements</p>
  <h2 class="section-title">Latest from campus</h2>
  </div>
  <div class="grid grid--3">
  <article class="news-card">
  <div class="news-card-meta">
  <span class="tag tag--navy">Events</span>
  <span class="news-date">MAR 02, 2026</span>
  </div>
  <h3>Aarohan 2026 registration now open</h3>
  <p>Students can register for performances and competitions until March 10.</p>
  </article>
  <article class="news-card">
  <div class="news-card-meta">
  <span class="tag tag--navy">Academics</span>
  <span class="news-date">FEB 21, 2026</span>
  </div>
  <h3>Internal assessment schedule released</h3>
  <p>Department-wise exam timetables are available on the academic portal.</p>
  </article>
  <article class="news-card">
  <div class="news-card-meta">
  <span class="tag tag--navy">Admissions</span>
  <span class="news-date">FEB 10, 2026</span>
  </div>
  <h3>Applications for 2026–27 batch</h3>
  <p>Admission enquiry counters are open Monday to Friday, 9 AM – 4 PM.</p>
  </article>
  <article class="news-card">
  <div class="news-card-meta">
  <span class="tag tag--navy">Campus</span>
  <span class="news-date">JAN 30, 2026</span>
  </div>
  <h3>New smart classrooms inaugurated</h3>
  <p>Twelve digitally equipped classrooms are now in use across blocks A and C.</p>
  </article>
  </div>
  </div>
  </section>
  <section class="home-section home-section--dark container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow" style="color:white">Achievements</p>
  <h2 class="section-title" style="color:white">Moments of pride</h2>
  </div>
  <div class="grid grid--3">
  <article class="card" style="background:rgba(255,255,255,0.05);border-color:rgba(255,255,255,0.1);padding:var(--space-5);border-radius:var(--radius-lg)">
  <h3 style="color:white;margin-bottom:var(--space-2)">Best Cultural Event</h3>
  <p style="color:rgba(255,255,255,0.7);font-size:14px">Aarohan 2025 brought 2,000 students together across 24 performances.</p>
  </article>
  <article class="card" style="background:rgba(255,255,255,0.05);border-color:rgba(255,255,255,0.1);padding:var(--space-5);border-radius:var(--radius-lg)">
  <h3 style="color:white;margin-bottom:var(--space-2)">Major Symposium</h3>
  <p style="color:rgba(255,255,255,0.7);font-size:14px">Future Forward connected students with leaders shaping responsible technology.</p>
  </article>
  <article class="card" style="background:rgba(255,255,255,0.05);border-color:rgba(255,255,255,0.1);padding:var(--space-5);border-radius:var(--radius-lg)">
  <h3 style="color:white;margin-bottom:var(--space-2)">Sports Championship</h3>
  <p style="color:rgba(255,255,255,0.7);font-size:14px">Hinduthan Athletics claimed the intercollegiate championship for the third year.</p>
  </article>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Careers</p>
  <h2 class="section-title">Placements &amp; industry ties</h2>
  </div>
  <div class="grid grid--4">
  <article class="card" style="padding:var(--space-5);border-radius:var(--radius-lg);background:var(--surface);border:1px solid var(--border)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2);font-family:var(--font-serif)">Career Development</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Resume clinics, mock interviews, and soft-skills workshops across departments.</p>
  </article>
  <article class="card" style="padding:var(--space-5);border-radius:var(--radius-lg);background:var(--surface);border:1px solid var(--border)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2);font-family:var(--font-serif)">Industry Connections</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Guest lectures and internships arranged with partner organizations.</p>
  </article>
  <article class="card" style="padding:var(--space-5);border-radius:var(--radius-lg);background:var(--surface);border:1px solid var(--border)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2);font-family:var(--font-serif)">Placement Support</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Campus drive coordination and career guidance from designated officers.</p>
  </article>
  <article class="card" style="padding:var(--space-5);border-radius:var(--radius-lg);background:var(--surface);border:1px solid var(--border)">
  <h3 style="font-size:18px;margin-bottom:var(--space-2);font-family:var(--font-serif)">Training &amp; Internships</h3>
  <p style="font-size:14px;color:var(--text-secondary)">Aptitude training and internships aligned with degree programs.</p>
  </article>
  </div>
  </section>
  <section class="home-section" style="background:var(--background)">
  <div class="container">
  <div class="section-header">
  <p class="eyebrow section-eyebrow">Our Partners</p>
  <h2 class="section-title">Top recruiters</h2>
  </div>
  <div class="flex flex-center" style="flex-wrap:wrap;gap:var(--space-5);opacity:0.6">
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">TCS</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Amazon</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Infosys</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">HDFC Bank</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Wipro</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Accenture</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Zoho</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Cognizant</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Deloitte</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">ICICI Bank</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Capgemini</span>
  <span style="font-family:var(--font-serif);font-size:20px;color:var(--navy);padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius)">Flipkart</span>
  </div>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Voices</p>
  <h2 class="section-title">What students say</h2>
  </div>
  <div class="grid grid--3">
  <article class="testimonial-card">
  <p class="testimonial-quote">“Education must ignite curiosity and inspire purpose. Hindusthan College stands as a beacon of learning that nurtures innovation, discipline, and compassion.”</p>
  <div class="testimonial-author">
  <strong>A.P.J Abdul Kalam</strong>
  <span>Former President of India</span>
  </div>
  </article>
  <article class="testimonial-card">
  <p class="testimonial-quote">“Hindusthan Institutions exemplify the true spirit of inclusive and value-based education. Their commitment to academic excellence, ethics, and social responsibility ensures every student evolves into a confident citizen.”</p>
  <div class="testimonial-author">
  <strong>Banwarilal Purohit</strong>
  <span>Former Governor of Tamil Nadu</span>
  </div>
  </article>
  <article class="testimonial-card">
  <p class="testimonial-quote">“Institutions like Hindusthan play an instrumental role in shaping the youth of our country. Their focus on discipline, holistic development, and real-world learning creates an environment where students grow in character and leadership.”</p>
  <div class="testimonial-author">
  <strong>K Rosaiah</strong>
  <span>Former Chief Minister of Andhra Pradesh</span>
  </div>
  </article>
  </div>
  </section>
  <section class="home-section container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow">Gallery</p>
  <h2 class="section-title">Campus moments</h2>
  </div>
  <div class="memories-grid">
  <a class="memory-tile" href="{{ route('events.show', 1) }}">
  <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Aarohan 2026" loading="lazy"/>
  <span>Aarohan 2026</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 2) }}">
  <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Future Forward Summit" loading="lazy"/>
  <span>Future Forward Summit</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 3) }}">
  <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Founders Day" loading="lazy"/>
  <span>Founders Day</span>
  </a>
  <a class="memory-tile" href="{{ route('events.show', 4) }}">
  <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Intercollegiate Athletics" loading="lazy"/>
  <span>Intercollegiate Athletics</span>
  </a>
  </div>
  </section>
  <section class="browse-section">
  <div>
  <p class="eyebrow">Departments</p>
  <h2>Explore our <em>departments</em>
  </h2>
  </div>
  <div class="department-list">
  <a href="{{ route('events') }}?department=Student%20Affairs">
  <span>01</span> Student Affairs <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  <a href="{{ route('events') }}?department=Computer%20Science">
  <span>02</span> Computer Science <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  <a href="{{ route('events') }}?department=Administration">
  <span>03</span> Administration <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  <a href="{{ route('events') }}?department=Physical%20Education">
  <span>04</span> Physical Education <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true">
  <path d="M5 12h14">
  </path>
  <path d="m12 5 7 7-7 7">
  </path>
  </svg>
  </a>
  </div>
  </section>
  <section style="background:#f5f6f8;padding:var(--space-9) 0">
  <div class="container">
  <div class="section-header section-header--left">
  <p class="eyebrow section-eyebrow" style="color:white">FAQ</p>
  <h2 class="section-title">Frequently asked questions</h2>
  <p class="section-subtitle">Quick answers about admissions, academics, and campus life.</p>
  </div>
  <div style="max-width:800px">
  <div class="faq">
  <div class="filter-pills">
  <button class="active">All</button>
  <button class="">Admissions</button>
  <button class="">Academics</button>
  <button class="">Campus</button>
  <button class="">Placements</button>
  </div>
  <div class="faq-list">
  <div class="faq-item ">
  <button class="faq-question" aria-expanded="false" style="color:#ffffff;-webkit-text-fill-color:#ffffff">
  <span style="color:#ffffff;-webkit-text-fill-color:#ffffff">When do applications open?</span>
  <span class="faq-toggle" style="color:#ffffff">+</span>
  </button>
  <div class="faq-answer">
  <p>Admission enquiry counters are open Monday to Friday, 9 AM to 4 PM.</p>
  </div>
  </div>
  <div class="faq-item ">
  <button class="faq-question" aria-expanded="false" style="color:#ffffff;-webkit-text-fill-color:#ffffff">
  <span style="color:#ffffff;-webkit-text-fill-color:#ffffff">Are scholarships available?</span>
  <span class="faq-toggle" style="color:#ffffff">+</span>
  </button>
  <div class="faq-answer">
  <p>Yes, merit-based and need-based scholarships are available.</p>
  </div>
  </div>
  <div class="faq-item ">
  <button class="faq-question" aria-expanded="false" style="color:#ffffff;-webkit-text-fill-color:#ffffff">
  <span style="color:#ffffff;-webkit-text-fill-color:#ffffff">How many programs are offered?</span>
  <span class="faq-toggle" style="color:#ffffff">+</span>
  </button>
  <div class="faq-answer">
  <p>Over 140+ programmes across arts, science, engineering, and technology.</p>
  </div>
  </div>
  <div class="faq-item ">
  <button class="faq-question" aria-expanded="false" style="color:#ffffff;-webkit-text-fill-color:#ffffff">
  <span style="color:#ffffff;-webkit-text-fill-color:#ffffff">Where are the campuses located?</span>
  <span class="faq-toggle" style="color:#ffffff">+</span>
  </button>
  <div class="faq-answer">
  <p>Coimbatore, Erode, and Salem across Tamil Nadu.</p>
  </div>
  </div>
  <div class="faq-item ">
  <button class="faq-question" aria-expanded="false" style="color:#ffffff;-webkit-text-fill-color:#ffffff">
  <span style="color:#ffffff;-webkit-text-fill-color:#ffffff">What is the placement record?</span>
  <span class="faq-toggle" style="color:#ffffff">+</span>
  </button>
  <div class="faq-answer">
  <p>85% of graduates receive a job offer while studying.</p>
  </div>
  </div>
  </div>
  </div>
  </div>
  </div>
  </section>
  <section class="cta-band">
  <h2>Your journey starts here.</h2>
  <p>Admissions for 2026-27 are open. Take the first step toward a transformative education.</p>
  <div class="hero-actions" style="justify-content:center">
  <a class="btn btn--primary btn--lg" href="{{ route('admissions') }}">Apply Now</a>
  <a class="btn btn--white btn--lg" href="{{ route('academics') }}">Explore Programs</a>
  </div>
  </section>
  </div>
  </div>
  </main>
  
@endsection
