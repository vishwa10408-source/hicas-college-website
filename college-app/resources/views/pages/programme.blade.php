{{--
    B.Sc. IT programme: details, curriculum overview, skills, admissions, FAQ.
    The curriculum lists INDICATIVE subject areas; the official syllabus is the authority.
    All wording and page photos: config('pages.programme'), edited in the admin panel
    (Page text & banners). Programme facts (level, duration, intake, eligibility,
    syllabus) come from Courses > B.Sc. IT.
--}}
@extends('layouts.public')

@php
    $dept = config('department');
    $facts = $dept['programme_facts'];
    $page = \App\Support\PageContent::for('programme');

    // page sections in order: content key => element id (the ids are used by links on other pages)
    $sections = [
        'overview' => 'overview', 'who' => 'who', 'details' => 'details', 'curriculum' => 'curriculum',
        'learning' => 'learning', 'assessment' => 'assessment', 'skills' => 'skills', 'languages' => 'languages',
        'technologies' => 'technologies', 'activities' => 'activities', 'projects' => 'projects',
        'admissions' => 'admissions', 'faq' => 'faq',
    ];
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  <section class="section">
    <div class="container page-layout">
      <aside class="toc" aria-label="On this page">
        <p>{{ $page->t('toc_title') }}</p>
        <ul>
          @foreach ($sections as $key => $id)
            <li><a href="#{{ $id }}">{{ $page->t($key.'.toc') }}</a></li>
          @endforeach
        </ul>
      </aside>

      <div>
        <div class="content-block prose" id="overview">
          <p class="section-label">{{ $page->t('overview.label') }}</p>
          <h2>{{ $page->t('overview.title') }}</h2>
          <p class="lede">{{ $page->t('overview.lede') }}</p>
          <p>{{ $page->t('overview.text') }}</p>
          <x-campus-photo :src="$page->get('overview.image')" class="photo--inline" sizes="(max-width: 1100px) 100vw, 860px" :alt="$page->plain('overview.alt')" />
        </div>

        <div class="content-block" id="who">
          <p class="section-label">{{ $page->t('who.label') }}</p>
          <h2>{{ $page->t('who.title') }}</h2>
          <p class="lede">{{ $page->t('who.lede') }}</p>
          <ul class="check-list">
            @foreach ($page->get('who.points', []) as $point)
              <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
            @endforeach
          </ul>
        </div>

        <div class="content-block" id="details">
          <p class="section-label">{{ $page->t('details.label') }}</p>
          <h2>{{ $page->t('details.title') }}</h2>
          <x-facts class="details--spaced" :items="[
              $page->plain('details.programme') => $dept['programme'],
              $page->plain('details.level') => $facts['level'],
              $page->plain('details.duration') => $page->plain('details.duration_value'),
              $page->plain('details.intake') => $facts['intake'],
              $page->plain('details.eligibility') => $facts['eligibility'],
              $page->plain('details.affiliation') => $facts['affiliation'],
          ]" />
        </div>

        <div class="content-block" id="curriculum">
          <p class="section-label">{{ $page->t('curriculum.label') }}</p>
          <h2>{{ $page->t('curriculum.title') }}</h2>
          <p class="lede">{{ $page->t('curriculum.lede') }}</p>
          <div class="years">
            @foreach ($page->get('curriculum.years', []) as $year)
              <article class="year">
                <div>
                  <p class="year__label">{{ $page->format($year['label'] ?? '') }}</p>
                  <h3 class="year__title">{{ $page->format($year['title'] ?? '') }}</h3>
                  <p class="year__sem">{{ $page->format($year['sem'] ?? '') }}</p>
                </div>
                <ul>
                  @foreach ($year['items'] ?? [] as $item)
                    <li><x-icon name="check" size="16" /> {{ $page->format($item) }}</li>
                  @endforeach
                </ul>
              </article>
            @endforeach
          </div>
          <div class="note" role="note">
            <x-icon name="file-text" />
            <p>
              {{ $page->t('curriculum.note') }}
              @if ($facts['syllabus_url'])
                <a href="{{ \App\Support\SiteLink::href($facts['syllabus_url']) }}" target="_blank" rel="noopener">{{ $page->t('curriculum.syllabus_link_text') }}</a>.
              @else
                {{ $page->t('curriculum.no_syllabus') }}
              @endif
            </p>
          </div>
        </div>

        <div class="content-block" id="learning">
          <p class="section-label">{{ $page->t('learning.label') }}</p>
          <h2>{{ $page->t('learning.title') }}</h2>
          <p class="lede">{{ $page->t('learning.lede') }}</p>
          <x-campus-photo :src="$page->get('learning.image')" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" :caption="$page->plain('learning.caption')" :alt="$page->plain('learning.alt')" />
          <div class="grid grid--3">
            @foreach ($page->get('learning.cards', []) as $card)
              <article class="card">
                <span class="card__icon"><x-icon :name="$card['icon']" size="22" /></span>
                <h3>{{ $page->format($card['title']) }}</h3>
                <p>{{ $page->format($card['text']) }}</p>
              </article>
            @endforeach
          </div>
        </div>

        <div class="content-block prose" id="assessment">
          <p class="section-label">{{ $page->t('assessment.label') }}</p>
          <h2>{{ $page->t('assessment.title') }}</h2>
          <p class="lede">{{ $page->t('assessment.lede') }}</p>
          <ul class="check-list">
            @foreach ($page->get('assessment.points', []) as $point)
              <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
            @endforeach
          </ul>
          <div class="note" role="note">
            <x-icon name="file-text" />
            <p>{{ $page->t('assessment.note') }}</p>
          </div>
        </div>

        <div class="content-block" id="skills">
          <p class="section-label">{{ $page->t('skills.label') }}</p>
          <h2>{{ $page->t('skills.title') }}</h2>
          <p class="lede">{{ $page->t('skills.lede') }}</p>
          <div class="grid grid--3">
            @foreach ($page->get('skills.items', []) as $skill)
              <article class="card card--hover">
                <span class="card__icon"><x-icon :name="$skill['icon']" size="22" /></span>
                <h3>{{ $page->format($skill['title']) }}</h3>
                <p>{{ $page->format($skill['text']) }}</p>
              </article>
            @endforeach
          </div>
        </div>

        <div class="content-block" id="languages">
          <p class="section-label">{{ $page->t('languages.label') }}</p>
          <h2>{{ $page->t('languages.title') }}</h2>
          <p class="lede">{{ $page->t('languages.lede') }}</p>
          <div class="grid grid--2">
            @foreach ($page->get('languages.groups', []) as $group)
              <article class="card">
                <span class="card__icon"><x-icon :name="$group['icon']" size="22" /></span>
                <h3>{{ $page->format($group['title']) }}</h3>
                <ul class="tag-cloud tag-cloud--code tag-cloud--spaced">
                  @foreach ($group['tags'] ?? [] as $tag)<li>{{ $page->format($tag) }}</li>@endforeach
                </ul>
              </article>
            @endforeach
          </div>
          <p class="small-note">{{ $page->t('languages.note') }}</p>
        </div>

        <div class="content-block" id="technologies">
          <p class="section-label">{{ $page->t('technologies.label') }}</p>
          <h2>{{ $page->t('technologies.title') }}</h2>
          <p class="lede">{{ $page->t('technologies.lede') }}</p>
          <div class="grid grid--3">
            @foreach ($page->get('technologies.items', []) as $item)
              <article class="card card--hover"><span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span><h3>{{ $page->format($item['title']) }}</h3><p>{{ $page->format($item['text']) }}</p></article>
            @endforeach
          </div>
        </div>

        <div class="content-block" id="activities">
          <p class="section-label">{{ $page->t('activities.label') }}</p>
          <h2>{{ $page->t('activities.title') }}</h2>
          <p class="lede">{{ $page->t('activities.lede') }}</p>
          <x-campus-photo :src="$page->get('activities.image')" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" :caption="$page->plain('activities.caption')" :alt="$page->plain('activities.alt')" />
          <ul class="check-list">
            @foreach ($page->get('activities.points', []) as $point)
              <li><span class="check-list__icon"><x-icon :name="$point['icon']" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text'], 'em', 'text-link') }}</div></li>
            @endforeach
          </ul>
          <p class="more-link"><a class="text-link" href="{{ route('achievements') }}">{{ $page->t('activities.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
        </div>

        <div class="content-block" id="projects">
          <p class="section-label">{{ $page->t('projects.label') }}</p>
          <h2>{{ $page->t('projects.title') }}</h2>
          <p class="lede">{{ $page->t('projects.lede') }}</p>
          <x-campus-photo :src="$page->get('projects.image')" class="photo--inline photo--before" sizes="(max-width: 1100px) 100vw, 860px" :caption="$page->plain('projects.caption')" :alt="$page->plain('projects.alt')" />
          <div class="grid grid--2">
            @foreach ($page->get('projects.groups', []) as $group)
              <article class="card">
                <h3>{{ $page->format($group['title']) }}</h3>
                <ul class="chip-list">
                  @foreach ($group['ideas'] ?? [] as $idea)<li class="chip">{{ $page->format($idea) }}</li>@endforeach
                </ul>
              </article>
            @endforeach
          </div>
        </div>

        <div class="content-block" id="admissions">
          <p class="section-label">{{ $page->t('admissions.label') }}</p>
          <h2>{{ $page->t('admissions.title') }}</h2>
          <p class="lede">{{ $page->t('admissions.lede') }}</p>
          <ol class="steps">
            @foreach ($page->get('admissions.steps', []) as $step)
              <li><strong>{{ $page->format($step['title']) }}</strong><p>{{ $page->format($step['text']) }}</p></li>
            @endforeach
          </ol>
          <div class="hero__actions">
            <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('admissions.primary_button') }} <x-icon name="arrow-up-right" size="18" /></a>
            <a class="btn btn--ghost" href="{{ route('contact') }}">{{ $page->t('admissions.secondary_button') }}</a>
          </div>
        </div>

        <div class="content-block" id="faq">
          <p class="section-label">{{ $page->t('faq.label') }}</p>
          <h2>{{ $page->t('faq.title') }}</h2>
          <div class="details--spaced">@include('partials.faq')</div>
        </div>
      </div>
    </div>
  </section>
@endsection
