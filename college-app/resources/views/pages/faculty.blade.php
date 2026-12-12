{{--
    Faculty page. Profiles come from config/department.php ('hod', 'faculty', 'faculty_achievements').
    Details that are not filled in are left out - never invent names or qualifications.
    Faculty cards and the achievements section appear automatically once entries are added.
    All other wording and page photos: config('pages.faculty'), edited in the admin panel (Page text & banners).
--}}
@extends('layouts.public')


@php
    $dept = config('department');
    $hod = $dept['hod'];
    $faculty = collect($dept['faculty'])->filter(fn ($member) => filled($member['name'] ?? null));
    $facultyAchievements = collect($dept['faculty_achievements'] ?? []);
    $teamSize = $faculty->count() + (filled($hod['name']) ? 1 : 0);
    // "Mrs. A. Rahamathunisha" -> "AR" (titles and dots ignored) for members without a photo
    // Vidwan ID from a profile link, when its research details are stored in config/faculty_research.php
    $vidwanId = function (?string $url) {
        preg_match('~vidwan\.inflibnet\.ac\.in/profile/(\d+)~', (string) $url, $m);
        return isset($m[1]) && config('faculty_research.profiles.'.$m[1]) ? (int) $m[1] : null;
    };
    $hodVidwan = $vidwanId($hod['profile'] ?? null);
    $initials = fn (string $name) => collect(preg_split('/[\s.]+/', preg_replace('/^(Mrs|Mr|Ms|Dr)\.?\s*/', '', $name)))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

@push('head')
  <script defer src="{{ asset('js/faculty.js') }}"></script>{{-- opens the research profile panels --}}
@endpush

@php
    // all wording and page photos: config('pages.faculty'), edited in the admin panel
    $page = \App\Support\PageContent::for('faculty', ['faculty_count' => $teamSize, 'hod_name' => filled($hod['name']) ? $hod['name'] : null]);
    if (! filled($hod['name'])) {
        $page = \App\Support\PageContent::for('faculty', ['faculty_count' => $teamSize, 'hod_name' => $page->plain('team.hod_fallback')]);
    }
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  {{-- Head of the Department -------------------------------------------------------}}
  <section class="section" aria-labelledby="hod-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('hod.label') }}</p>
        <h2 id="hod-title">{{ $page->t('hod.title') }}</h2>
      </div>
      @include('partials.hod-card')
    </div>
  </section>

  {{-- Teaching faculty: shown as soon as names are added in config/department.php ---------}}
  @if ($faculty->isNotEmpty())
    <section class="section section--mint" id="team" aria-labelledby="team-title">
      <div class="container">
        <div class="section-head">
          <p class="section-label">{{ $page->t('team.label') }}</p>
          <h2 id="team-title">{{ $page->t('team.title') }}</h2>
          <p class="lede">{{ $page->t('team.lede') }}</p>
        </div>
        <ul class="faculty-grid">
          @foreach ($faculty as $member)
            <li class="faculty-card">
              <div class="faculty-card__photo">
                @if ($member['photo'] ?? null)
                  <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" width="195" height="245" loading="lazy">
                @else
                  <span class="faculty-card__initials" aria-hidden="true">{{ $initials($member['name']) }}</span>
                @endif
              </div>
              <div class="faculty-card__body">
                <h3>{{ $member['name'] }}</h3>
                <p class="faculty-card__role">{{ filled($member['designation'] ?? null) ? $member['designation'] : $page->plain('team.designation_fallback') }}</p>
                <p class="faculty-card__dept">{{ $dept['name'] }}</p>
                @if (filled($member['qualification'] ?? null))
                  <p class="faculty-card__meta">{{ $member['qualification'] }}</p>
                @endif
                @if (filled($member['specialisation'] ?? null))
                  <p class="faculty-card__meta">{{ $member['specialisation'] }}</p>
                @endif
                @if (! empty($member['profile']))
                  @php $id = $vidwanId($member['profile']); @endphp
                  <a class="faculty-card__link" href="{{ $member['profile'] }}" target="_blank" rel="noopener" @if ($id) data-rp-open="rp-{{ $id }}" @endif>{{ $page->t('team.research_link_text') }} <x-icon name="arrow-up-right" size="14" /></a>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
        {{-- one research-profile panel per staff member with a Vidwan profile (HOD first) --}}
        @if ($hodVidwan)
          @include('partials.research-profile', ['person' => $hod, 'vidwanId' => $hodVidwan])
        @endif
        @foreach ($faculty as $member)
          @if ($id = $vidwanId($member['profile'] ?? null))
            @include('partials.research-profile', ['person' => $member, 'vidwanId' => $id])
          @endif
        @endforeach
        <p class="source-note"><x-icon name="link" size="16" /> {{ $page->t('team.source') }}</p>
      </div>
    </section>
  @endif

  {{-- How faculty support students --}}
  <section @class(['section', 'section--mint' => $faculty->isEmpty()]) aria-labelledby="support-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('support.label') }}</p>
        <h2 id="support-title">{{ $page->t('support.title') }}</h2>
        <p class="lede">{{ $page->t('support.lede') }}</p>
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('support.items', []) as $item)
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span>
            <h3>{{ $page->format($item['title']) }}</h3>
            <p>{{ $page->format($item['text']) }}</p>
          </article>
        @endforeach
      </div>
      @if ($faculty->isEmpty())
        <x-soon class="soon--spaced" icon="users" :title="$page->plain('support.soon_title')"
                :link="route('contact')" :link-text="$page->plain('support.soon_link_text')">
          {{ $page->t('support.soon_text') }}
        </x-soon>
      @endif
    </div>
  </section>

  {{-- Faculty achievements: shown only when entries exist in config/department.php ----------}}
  @if ($facultyAchievements->isNotEmpty())
    <section class="section section--cream" id="achievements" aria-labelledby="fac-ach-title">
      <div class="container">
        <div class="section-head section-head--center">
          <p class="section-label">{{ $page->t('achievements.label') }}</p>
          <h2 id="fac-ach-title">{{ $page->t('achievements.title') }}</h2>
        </div>
        <ul class="grid grid--3">
          @foreach ($facultyAchievements as $item)
            <li class="card">
              <p class="card-meta">{{ filled($item['type'] ?? null) ? $item['type'] : $page->plain('achievements.type_fallback') }}@if (! empty($item['year'])) &middot; {{ $item['year'] }}@endif</p>
              <h3>{{ $item['title'] }}</h3>
              @if (! empty($item['people']))
                <p class="person__meta">{{ $item['people'] }}</p>
              @endif
              @if (! empty($item['text']))
                <p>{{ $item['text'] }}</p>
              @endif
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- Faculty in events --}}
  <section class="section" aria-labelledby="fac-events-title">
    <div class="container split">
      <div class="photo-stack" data-gallery>
        @foreach ($page->get('mentors.photos', []) as $photo)
          @php $caption = $page->plainText($photo['caption'] ?? ''); @endphp
          <figure>
            <button type="button" class="tile" data-full="{{ asset(\App\Support\PageContent::large($photo['image']) ?? $photo['image']) }}" data-caption="{{ $caption }}">
              <img src="{{ asset($photo['image']) }}" alt="{{ $caption }}" loading="lazy">
              <span class="tile__cap" aria-hidden="true">{{ $caption }}</span>
            </button>
          </figure>
        @endforeach
      </div>
      <div class="prose">
        <p class="section-label">{{ $page->t('mentors.label') }}</p>
        <h2 id="fac-events-title">{{ $page->t('mentors.title') }}</h2>
        <p class="lede">{{ $page->t('mentors.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('mentors.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('events') }}">{{ $page->t('mentors.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
      </div>
    </div>
  </section>

  {{-- Tips for students --}}
  <section class="section section--grey" aria-labelledby="tips-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('tips.label') }}</p>
        <h2 id="tips-title">{{ $page->t('tips.title') }}</h2>
        <p class="lede">{{ $page->t('tips.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('tips.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('tips.image')) }}" alt="{{ $page->plain('tips.alt') }}"{{ \App\Support\PageContent::size($page->get('tips.image')) }} loading="lazy">
      </figure>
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
          <a class="btn btn--primary" href="{{ route('contact') }}">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('programme') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
