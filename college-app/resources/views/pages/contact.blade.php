{{--
    Contact page. College-level details are real (from the existing site);
    department-level details appear once they are filled in.
    No contact form yet - a working, validated form is planned for a later module.
--}}
@extends('layouts.public')

@section('title', 'Contact')
@section('description', 'Contact the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.')

@php
    $dept = config('department');
    $c = $dept['contact'];
    $tel = fn (?string $number) => $number ? preg_replace('/[^+\d]/', '', $number) : null;
@endphp

@section('content')
  @include('partials.page-hero', [
      'eyebrow' => 'Contact',
      'title' => 'Get in touch',
      'lede' => 'Questions about the programme, admissions, SPYDER or the department? Here is how to reach us.',
      'image' => 'assets/images/site/campus-building.jpg',
      'chips' => [
          ['icon' => 'map-pin', 'text' => $c['address'].' - '.$c['postcode']],
          ['icon' => 'phone', 'text' => $c['phone']],
          ['icon' => 'mail', 'text' => $c['spyder_email']],
      ],
  ])

  <section class="section">
    <div class="container">
      <div class="grid grid--4">
        <article class="contact-card">
          <span class="contact-card__icon"><x-icon name="map-pin" /></span>
          <div>
            <h3>Address</h3>
            <p>{{ $dept['name'] }},<br>{{ $dept['college'] }} ({{ $dept['programme_facts']['affiliation'] }}),<br>{{ $c['address'] }} - {{ $c['postcode'] }}</p>
            <a class="text-link" href="{{ $c['map_url'] }}" target="_blank" rel="noopener">Open in Google Maps <x-icon name="arrow-up-right" size="15" /></a>
          </div>
        </article>
        <article class="contact-card">
          <span class="contact-card__icon"><x-icon name="phone" /></span>
          <div>
            <h3>Phone</h3>
            <p><a href="tel:{{ $tel($c['phone']) }}">{{ $c['phone'] }}</a></p>
            <p class="person__meta">College office</p>
          </div>
        </article>
        <article class="contact-card">
          <span class="contact-card__icon"><x-icon name="mail" /></span>
          <div>
            <h3>Email</h3>
            <p><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></p>
            <p class="person__meta">General enquiries</p>
          </div>
        </article>
        <article class="contact-card">
          <span class="contact-card__icon"><x-icon name="sparkles" /></span>
          <div>
            <h3>SPYDER symposium</h3>
            <p><a href="mailto:{{ $c['spyder_email'] }}">{{ $c['spyder_email'] }}</a></p>
            <p class="person__meta">Event registration, rules and certificates</p>
            <a class="text-link" href="{{ route('events') }}">SPYDER details <x-icon name="arrow-right" size="15" /></a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--mint">
    <div class="container split split--top">
      <div class="prose">
        <p class="section-label">Department Office</p>
        <h2>{{ $dept['name'] }}</h2>
        <p class="lede">For questions about the {{ $dept['programme'] }} programme, classes or department activities.</p>
        @php
            $office = [
                'Location' => $c['office_location'],
                'Office hours' => $c['office_hours'],
                'Department email' => ['text' => $c['department_email'], 'href' => 'mailto:'.$c['department_email']],
                'Department phone' => ['text' => $c['department_phone'], 'href' => 'tel:'.$tel($c['department_phone'])],
            ];
            $hasOffice = filled($c['office_location']) || filled($c['office_hours']) || filled($c['department_email']) || filled($c['department_phone']);
        @endphp
        @if ($hasOffice)
          <x-facts class="details--spaced" :items="$office" />
        @else
          {{-- Until the department's own office details are added, list the channels that reach it today --}}
          <ul class="check-list">
            <li><span class="check-list__icon"><x-icon name="phone" size="16" /></span><div><strong>Call the college office</strong><a href="tel:{{ $tel($c['phone']) }}">{{ $c['phone'] }}</a>, and ask for the {{ $dept['name'] }}.</div></li>
            <li><span class="check-list__icon"><x-icon name="mail" size="16" /></span><div><strong>Email the college</strong><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a>, mentioning "{{ $dept['programme_short'] }}" in the subject.</div></li>
            <li><span class="check-list__icon"><x-icon name="sparkles" size="16" /></span><div><strong>{{ config('spyder.name') }} &amp; events</strong><a href="mailto:{{ $c['spyder_email'] }}">{{ $c['spyder_email'] }}</a> for symposium registration, rules and certificates.</div></li>
          </ul>
        @endif
      </div>
      <div class="media-stack">
        <x-campus-photo name="campus-aerial-gardens" class="photo--landscape" caption="{{ $dept['city'] }} campus" alt="Aerial view of the {{ $dept['college'] }} campus with its gardens and pathways" />
      <div class="card">
        <span class="card__icon"><x-icon name="graduation-cap" size="24" /></span>
        <h3>Admission enquiries</h3>
        <p>Applications to {{ $dept['college'] }} are made through the official admission portal, which also has the latest admission information.</p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Admission portal <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost" href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">College website</a>
        </div>
      </div>
      </div>
    </div>
  </section>

  {{-- Who to contact for what --}}
  <section class="section" aria-labelledby="who-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Quick Guide</p>
        <h2 id="who-title">Who to contact for what</h2>
        <p class="lede">Reaching the right office first gets you a faster answer.</p>
      </div>
      <div class="grid grid--4">
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="graduation-cap" size="22" /></span>
          <h3>Admissions</h3>
          <p>Applications, dates and the admission process.</p>
          <a class="text-link" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Admission portal <x-icon name="arrow-up-right" size="15" /></a>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="book-open" size="22" /></span>
          <h3>Programme &amp; classes</h3>
          <p>Questions about the B.Sc. IT course, subjects and department activities.</p>
          <a class="text-link" href="{{ route('programme') }}">About the programme <x-icon name="arrow-right" size="15" /></a>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="building" size="22" /></span>
          <h3>College office</h3>
          <p>Fees, certificates, documents and general college matters.</p>
          <a class="text-link" href="tel:{{ $tel($c['phone']) }}">Call {{ $c['phone'] }} <x-icon name="arrow-right" size="15" /></a>
        </article>
        <article class="card card--hover">
          <span class="card__icon"><x-icon name="map-pin" size="22" /></span>
          <h3>Visiting campus</h3>
          <p>Call ahead to confirm timings and whom to meet before you travel.</p>
          <a class="text-link" href="{{ $c['map_url'] }}" target="_blank" rel="noopener">Get directions <x-icon name="arrow-up-right" size="15" /></a>
        </article>
      </div>
    </div>
  </section>

  {{-- Contact FAQ --}}
  <section class="section section--grey" aria-labelledby="contact-faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">Questions &amp; Answers</p>
        <h2 id="contact-faq-title">Common questions</h2>
      </div>
      <div class="faq">
        <details>
          <summary>Where can I find admission dates and fees? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer">
            <p>The latest admission information is published on the
              <a href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">college admission portal</a>.
              For fee details, please call the college office.</p>
          </div>
        </details>
        <details>
          <summary>Can I visit the campus before applying? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer">
            <p>Please call the college office on <a href="tel:{{ $tel($c['phone']) }}">{{ $c['phone'] }}</a>
              to check visiting timings before you travel.</p>
          </div>
        </details>
        <details>
          <summary>I have a question about the B.Sc. IT syllabus. Who should I ask? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer">
            <p>Start with the <a href="{{ route('programme') }}">programme page</a>, which has a year-by-year overview.
              For anything else, contact the department office using the details above.</p>
          </div>
        </details>
        <details>
          <summary>How quickly will I get a reply to my email? <x-icon name="chevron-down" /></summary>
          <div class="faq__answer">
            <p>Response times can vary. For urgent matters, calling the college office is usually the fastest option.</p>
          </div>
        </details>
      </div>
    </div>
  </section>
@endsection
