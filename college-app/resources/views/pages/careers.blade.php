{{--
    Placements & careers. Recruiters come from the Recruiters module and placement figures
    from Department profile (shown only once verified numbers are added).
    All wording and page photos: config('pages.careers'), edited in the admin panel
    (Page text & banners).
--}}
@extends('layouts.public')

@php
    $dept = config('department');
    $page = \App\Support\PageContent::for('careers');
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  {{-- Recruiters --}}
  <section class="section" id="recruiters" aria-labelledby="recruiters-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('recruiters.label') }}</p>
          <h2 id="recruiters-title">{{ $page->t('recruiters.title') }}</h2>
          <p class="lede">{{ $page->t('recruiters.lede') }}</p>
        </div>
      </div>
      <ul class="logo-wall">
        @foreach ($dept['recruiters'] as $company)
          <li>
            @if ($company['logo'])
              <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" width="196" height="102" loading="lazy">
            @else
              <span class="logo-wall__name">{{ $company['name'] }}</span>
            @endif
          </li>
        @endforeach
      </ul>
      <ol class="steps steps--spaced">
        @foreach ($page->get('recruiters.steps', []) as $step)
          <li><strong>{{ $page->format($step['title']) }}</strong><p>{{ $page->format($step['text']) }}</p></li>
        @endforeach
      </ol>
      @include('partials.placement-stats')
      <p class="source-note"><x-icon name="link" size="16" /> {{ $page->t('recruiters.source') }}</p>
    </div>
  </section>

  {{-- Roles --}}
  <section class="section section--grey">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('roles.label') }}</p>
          <h2>{{ $page->t('roles.title') }}</h2>
          <p class="lede">{{ $page->t('roles.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('roles.image')" :alt="$page->plain('roles.alt')" />
      </div>
      <div class="grid grid--3">
        @foreach ($page->get('roles.items', []) as $role)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$role['icon']" size="22" /></span>
            <h3>{{ $page->format($role['title']) }}</h3>
            <p>{{ $page->format($role['text']) }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Placement support --}}
  <section class="section section--mint" aria-labelledby="placement-title">
    <div class="container split">
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('preparation.image')) }}" alt="{{ $page->plain('preparation.alt') }}"{{ \App\Support\PageContent::size($page->get('preparation.image')) }} loading="lazy">
      </figure>
      <div class="prose">
        <p class="section-label">{{ $page->t('preparation.label') }}</p>
        <h2 id="placement-title">{{ $page->t('preparation.title') }}</h2>
        <p class="lede">{{ $page->t('preparation.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('preparation.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="#recruiters">{{ $page->t('preparation.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
      </div>
    </div>
  </section>

  {{-- Skills employers look for --}}
  <section class="section" aria-labelledby="employers-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('employability.label') }}</p>
        <h2 id="employers-title">{{ $page->t('employability.title') }}</h2>
        <p class="lede">{{ $page->t('employability.lede') }}</p>
      </div>
      <div class="grid grid--2">
        @foreach ($page->get('employability.groups', []) as $group)
          <article class="card">
            <span class="card__icon"><x-icon :name="$group['icon']" size="22" /></span>
            <h3>{{ $page->format($group['title']) }}</h3>
            <ul class="chip-list">
              @foreach ($group['skills'] ?? [] as $skill)<li class="chip">{{ $page->format($skill) }}</li>@endforeach
            </ul>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Portfolio, year by year --}}
  <section class="section section--grey" aria-labelledby="portfolio-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('roadmap.label') }}</p>
        <h2 id="portfolio-title">{{ $page->t('roadmap.title') }}</h2>
        <p class="lede">{{ $page->t('roadmap.lede') }}</p>
      </div>
      <div class="journey">
        @foreach ($page->get('roadmap.years', []) as $year)
          <article class="journey__step">
            <span class="journey__year">{{ $page->format($year['year']) }}</span>
            <h3>{{ $page->format($year['title']) }}</h3>
            <ul>
              @foreach ($year['items'] ?? [] as $item)
                <li><x-icon name="check" size="15" /> {{ $page->format($item) }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Internships --}}
  <section class="section section--cream" id="internships" aria-labelledby="intern-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('internships.label') }}</p>
        <h2 id="intern-title">{{ $page->t('internships.title') }}</h2>
        <p class="lede">{{ $page->t('internships.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('internships.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('internships.image')) }}" alt="{{ $page->plain('internships.alt') }}"{{ \App\Support\PageContent::size($page->get('internships.image')) }} loading="lazy">
      </figure>
    </div>
  </section>

  {{-- Higher studies --}}
  <section class="section" aria-labelledby="higher-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('higher_studies.label') }}</p>
          <h2 id="higher-title">{{ $page->t('higher_studies.title') }}</h2>
          <p class="lede">{{ $page->t('higher_studies.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('higher_studies.image')" :alt="$page->plain('higher_studies.alt')" :caption="$page->plain('higher_studies.caption')" />
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('higher_studies.courses', []) as $course)
          <article class="card card--hover">
            <span class="card__icon"><x-icon name="graduation-cap" size="22" /></span>
            <h3>{{ $page->format($course['title']) }}</h3>
            <p>{{ $page->format($course['text']) }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Certifications --}}
  <section class="section section--sky" aria-labelledby="cert-title">
    <div class="container split">
      <div>
        <p class="section-label">{{ $page->t('certifications.label') }}</p>
        <h2 id="cert-title">{{ $page->t('certifications.title') }}</h2>
        <p class="lede">{{ $page->t('certifications.lede') }}</p>
      </div>
      <ul class="cert-list">
        @foreach ($page->get('certifications.items', []) as $certification)
          <li class="cert"><x-icon name="award" size="18" /> {{ $page->format($certification) }}</li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Interview checklist --}}
  <section class="section section--mint" aria-labelledby="interview-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('interview.label') }}</p>
        <h2 id="interview-title">{{ $page->t('interview.title') }}</h2>
      </div>
      <div class="grid grid--3">
        @foreach ($page->get('interview.stages', []) as $stage)
          <article class="card">
            <span class="card__icon"><x-icon :name="$stage['icon']" size="22" /></span>
            <h3>{{ $page->format($stage['title']) }}</h3>
            <ul class="check-list check-list--flush">
              @foreach ($stage['items'] ?? [] as $item)
                <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $page->format($item) }}</div></li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>{{ $page->t('cta.title') }}</h2>
          <p>{{ $page->t('cta.text') }}</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('programme') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
