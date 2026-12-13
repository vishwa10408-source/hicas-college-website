{{--
    About the department. Vision & mission are marked as drafts until the department confirms them.
    All wording and page photos: config('pages.about'), edited in the admin panel (Page text & banners);
    {tokens} in that text are filled in by App\Support\PageContent.
    History milestones can point to an Achievements entry and then use its title / description.
--}}
@extends('layouts.public')

@php
    use App\Support\PageContent;
    use App\Support\SiteLink;

    $page = PageContent::for('about');
    $dept = config('department');
    $hod = $dept['hod'];
    $ach = collect(config('achievements.items'))->keyBy('slug');

    // milestones: [year, title, text]; an empty title / text comes from the linked achievement
    $milestones = collect($page->get('history.milestones', []))->map(fn ($m) => [
        $page->plainText($m['year'] ?? ''),
        filled($m['title'] ?? null) ? $page->format($m['title']) : ($ach[$m['achievement'] ?? '']['title'] ?? ''),
        filled($m['text'] ?? null) ? $page->format($m['text']) : ($ach[$m['achievement'] ?? '']['text'] ?? ''),
    ]);
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  {{-- College management (config/management.php, from the official "About the Trust" page) --}}
  @php $mgmt = config('management'); @endphp
  <section class="section mgmt" aria-labelledby="mgmt-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('management.label') }}</p>
        <h2 id="mgmt-title">{{ $mgmt['trust'] }}</h2>
        <p>{{ $page->t('management.text') }}</p>
      </div>
      <ul class="grid grid--4 mgmt__grid">
        @foreach ($mgmt['members'] as $member)
          <li class="person mgmt__card">
            <figure class="person__photo">
              <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="480" height="480" loading="lazy" decoding="async">
              @if (filled($member['role']))
                <span class="person__badge">{{ $member['role'] }}</span>
              @endif
            </figure>
            <div class="person__body">
              <h3 class="person__name">{{ $member['name'] }}</h3>
              <p class="person__meta" id="mgmt-text-{{ $loop->iteration }}">{{ $member['text'] }}</p>
              {{-- "Read more": site.js shows it only when the text is longer than the preview --}}
              <button type="button" class="mgmt__more" aria-controls="mgmt-text-{{ $loop->iteration }}" aria-expanded="false"
                      data-clamp-toggle data-more="{{ $page->plain('management.read_more') }}" data-less="{{ $page->plain('management.read_less') }}" hidden>{{ $page->plain('management.read_more') }}</button>
            </div>
          </li>
        @endforeach
      </ul>
      <p class="mgmt__source">
        {{ $page->t('management.source') }}
      </p>
    </div>
  </section>

  {{-- Overview --}}
  <section class="section">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('overview.label') }}</p>
        <h2>{{ $page->t('overview.title') }}</h2>
        <p class="lede">{{ $page->t('overview.lede') }}</p>
        @foreach ($page->get('overview.paragraphs', []) as $paragraph)
          <p>{{ $page->format($paragraph) }}</p>
        @endforeach
        <x-facts class="details--spaced" :items="collect($page->get('overview.facts', []))->mapWithKeys(fn ($f) => [$page->plainText($f['label'] ?? '') => $page->plainText($f['value'] ?? '')])->all()" />
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('overview.image')) }}" alt="{{ $page->plain('overview.alt') }}"{{ PageContent::size($page->get('overview.image')) }} loading="lazy">
        @if (filled($page->get('overview.caption')))
          <figcaption>{{ $page->t('overview.caption') }}</figcaption>
        @endif
      </figure>
    </div>
  </section>

  {{-- Vision & mission: the official wording from config/department.php when it is filled in;
       until then the section describes the department's focus (not presented as an official statement). --}}
  @php
      $official = filled($dept['vision'] ?? null) && ! empty($dept['mission'] ?? []);
      $vision = $official ? $dept['vision'] : $page->plain('vision.draft_aim');
      $mission = $official ? $dept['mission'] : array_map($page->plainText(...), $page->get('vision.draft_points', []));
  @endphp
  <section class="section section--mint" aria-labelledby="vision-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t($official ? 'vision.label' : 'vision.label_draft') }}</p>
          <h2 id="vision-title">{{ $page->t('vision.title') }}</h2>
        </div>
        <x-campus-photo :src="$page->get('vision.image')" :caption="$page->plain('vision.caption')" :alt="$page->plain('vision.alt')" />
      </div>
      <div class="grid grid--2">
        <article class="card">
          <span class="card__icon"><x-icon name="eye" size="24" /></span>
          <h3>{{ $page->t($official ? 'vision.vision_heading' : 'vision.vision_heading_draft') }}</h3>
          <p>{{ $vision }}</p>
          <dl class="aim-stats">
            <div><dt>{{ $page->t('vision.established') }}</dt><dd>{{ $dept['department_founded'] }}</dd></div>
            <div data-counter><dt>{{ $page->t('vision.graduates') }}</dt><dd>{{ $dept['graduates_per_year'] }}</dd></div>
          </dl>
        </article>
        <article class="card">
          <span class="card__icon"><x-icon name="target" size="24" /></span>
          <h3>{{ $page->t($official ? 'vision.mission_heading' : 'vision.mission_heading_draft') }}</h3>
          <ul class="check-list check-list--flush">
            @foreach ($mission as $point)
              <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $point }}</div></li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </section>

  {{-- Head of the Department --}}
  <section class="section" aria-labelledby="hod-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('hod.label') }}</p>
        <h2 id="hod-title">{{ $page->t(filled($hod['message']) ? 'hod.title' : 'hod.title_no_message') }}</h2>
      </div>
      @include('partials.hod-card', ['action' => ['href' => route('faculty'), 'text' => $page->plain('hod.button')]])
    </div>
  </section>

  {{-- Programme goals --}}
  <section class="section section--grey" aria-labelledby="goals-title">
    <div class="container">
      <div class="section-head section-head--media section-head--flip">
        <div>
          <p class="section-label">{{ $page->t('goals.label') }}</p>
          <h2 id="goals-title">{{ $page->t('goals.title') }}</h2>
          <p class="lede">{{ $page->t('goals.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('goals.image')" :caption="$page->plain('goals.caption')" :alt="$page->plain('goals.alt')" />
      </div>
      <ul class="journey journey--auto">
        @foreach ($page->get('goals.items', []) as $goal)
          <li class="journey__step">
            <span class="card__icon"><x-icon :name="$goal['icon']" size="22" /></span>
            <h3>{{ $page->format($goal['title']) }}</h3>
            <p>{{ $page->format($goal['text']) }}</p>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- How we teach --}}
  <section class="section" aria-labelledby="approach-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('approach.label') }}</p>
          <h2 id="approach-title">{{ $page->t('approach.title') }}</h2>
          <p class="lede">{{ $page->t('approach.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('approach.image')" :caption="$page->plain('approach.caption')" :alt="$page->plain('approach.alt')" />
      </div>
      <ol class="steps">
        @foreach ($page->get('approach.steps', []) as $step)
          <li><strong>{{ $page->format($step['title']) }}</strong><p>{{ $page->format($step['text']) }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Values --}}
  <section class="section section--cream" aria-labelledby="values-title">
    <div class="container">
      <div class="section-head section-head--media section-head--flip">
        <div>
          <p class="section-label">{{ $page->t('values.label') }}</p>
          <h2 id="values-title">{{ $page->t('values.title') }}</h2>
        </div>
        <x-campus-photo :src="$page->get('values.image')" :caption="$page->plain('values.caption')" :alt="$page->plain('values.alt')" />
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('values.items', []) as $value)
          <article class="card">
            <span class="card__icon"><x-icon :name="$value['icon']" size="22" /></span>
            <h3>{{ $page->format($value['title']) }}</h3>
            <p>{{ $page->format($value['text']) }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- History --}}
  <section class="section section--sky" aria-labelledby="history-title">
    <div class="container split split--top">
      <div>
        <p class="section-label">{{ $page->t('history.label') }}</p>
        <h2 id="history-title">{{ $page->t('history.title') }}</h2>
        <p class="lede">{{ $page->t('history.lede') }}</p>
        <figure class="photo photo--landscape photo--spaced">
          <img src="{{ asset($page->get('history.image')) }}" alt="{{ $page->plain('history.alt') }}" loading="lazy">
          @if (filled($page->get('history.caption')))
            <figcaption>{{ $page->t('history.caption') }}</figcaption>
          @endif
        </figure>
      </div>
      <ol class="timeline timeline--year">
        @foreach ($milestones as [$year, $title, $text])
          <li>
            <span class="timeline__icon">{{ $year }}</span>
            <div class="timeline__card">
              <h3>{{ $title }}</h3>
              <p>{{ $text }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Infrastructure & learning environment --}}
  <section class="section" aria-labelledby="infra-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('infrastructure.label') }}</p>
          <h2 id="infra-title">{{ $page->t('infrastructure.title') }}</h2>
          <p class="lede">{{ $page->t('infrastructure.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('infrastructure.image')" :caption="$page->plain('infrastructure.caption')" :alt="$page->plain('infrastructure.alt')" />
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('infrastructure.cards', []) as $card)
          @php $link = $page->plainText($card['link'] ?? ''); @endphp
          <a class="card card--hover" href="{{ PageContent::href($link) ?? '#' }}" @if (SiteLink::isExternal($link)) target="_blank" rel="noopener" @endif>
            <span class="card__icon"><x-icon :name="$card['icon']" size="22" /></span>
            <h3>{{ $page->format($card['title']) }}</h3>
            <p>{{ $page->format($card['text']) }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Career opportunities --}}
  <section class="section section--mint" aria-labelledby="career-title">
    <div class="container">
      <div class="section-head section-head__row">
        <div>
          <p class="section-label">{{ $page->t('careers.label') }}</p>
          <h2 id="career-title">{{ $page->t('careers.title') }}</h2>
          <p class="lede">{{ $page->t('careers.lede') }}</p>
        </div>
        <a class="btn btn--ghost" href="{{ route('careers') }}">{{ $page->t('careers.button') }} <x-icon name="arrow-right" size="18" /></a>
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
      <p class="source-note"><x-icon name="link" size="16" /> {{ $page->t('careers.source') }}</p>
    </div>
  </section>

  {{-- About the college --}}
  <section class="section" aria-labelledby="college-title">
    <div class="container split">
      <x-campus-photo :src="$page->get('college.image')" class="photo--landscape" :alt="$page->plain('college.alt')" />
      <div class="prose">
        <p class="section-label">{{ $page->t('college.label') }}</p>
        <h2 id="college-title">{{ $page->t('college.title') }}</h2>
        <p class="lede">{{ $page->t('college.lede') }}</p>
        <p>{{ $page->t('college.text') }}</p>
        <a class="text-link" href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">{{ $page->t('college.link_text') }} <x-icon name="arrow-up-right" size="15" /></a>
      </div>
    </div>
  </section>

  {{-- Next steps --}}
  <section class="section section--tight">
    <div class="container">
      <div class="cta">
        <div>
          <h2>{{ $page->t('cta.title') }}</h2>
          <p>{{ $page->t('cta.text') }}</p>
        </div>
        <div class="cta__actions">
          <a class="btn btn--primary" href="{{ route('programme') }}">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('faculty') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
