{{--
    Labs & facilities. Specific numbers (labs, systems) and the lab photo come from
    Department profile ('labs') and appear only once they are filled in.
    All wording and page photos: config('pages.facilities'), edited in the admin panel
    (Page text & banners).
--}}
@extends('layouts.public')

@php
    use App\Support\PageContent;

    $dept = config('department');
    $labs = $dept['labs'];
    $page = PageContent::for('facilities');
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  {{-- Computer labs --}}
  <section class="section">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('labs.label') }}</p>
        <h2>{{ $page->t('labs.title') }}</h2>
        <p class="lede">{{ $page->t('labs.lede') }}</p>
        <p>{{ $page->t('labs.text') }}</p>
        <x-facts class="details--spaced" :items="[
            $page->plain('labs.count') => $labs['count'],
            $page->plain('labs.systems') => $labs['systems'],
            $page->plain('labs.operating_systems') => $labs['operating_systems'],
            $page->plain('labs.internet') => $labs['internet'],
        ]" />
      </div>
      @if ($labs['photo'])
        <figure class="photo photo--landscape">
          <img src="{{ asset($labs['photo']) }}" alt="{{ $page->plain('labs.photo_alt') }}" loading="lazy">
        </figure>
      @else
        {{-- No lab photo yet: show what the labs are used for (replaced by the photo once added) --}}
        <aside class="lab-panel" aria-label="{{ $page->plain('labs.panel_label') }}">
          <p class="lab-panel__label"><x-icon name="monitor" size="18" /> {{ $page->t('labs.panel_title') }}</p>
          <ul class="lab-panel__list">
            @foreach ($page->get('labs.panel', []) as $item)
              <li><span><x-icon :name="$item['icon']" size="20" /></span><div><strong>{{ $page->format($item['title']) }}</strong>{{ $page->format($item['text']) }}</div></li>
            @endforeach
          </ul>
        </aside>
      @endif
    </div>
  </section>

  {{-- Tools --}}
  <section class="section section--mint" aria-labelledby="tools-title">
    <div class="container">
      <div class="section-head section-head--media">
        <div>
          <p class="section-label">{{ $page->t('tools.label') }}</p>
          <h2 id="tools-title">{{ $page->t('tools.title') }}</h2>
          <p class="lede">{{ $page->t('tools.lede') }}</p>
        </div>
        <x-campus-photo :src="$page->get('tools.image')" :alt="$page->plain('tools.alt')" />
      </div>
      <div class="journey journey--four">
        @foreach ($page->get('tools.groups', []) as $group)
          <article class="journey__step">
            <span class="card__icon"><x-icon :name="$group['icon']" size="22" /></span>
            <h3>{{ $page->format($group['title']) }}</h3>
            <ul>
              @foreach ($group['tools'] ?? [] as $tool)
                <li><x-icon name="check" size="15" /> {{ $page->format($tool) }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>
      <p class="journey__note">{{ $page->t('tools.note') }}</p>
    </div>
  </section>

  {{-- Campus resources --}}
  <section class="section" aria-labelledby="resources-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('resources.label') }}</p>
        <h2 id="resources-title">{{ $page->t('resources.title') }}</h2>
      </div>
      <div class="grid grid--3">
        @foreach ($page->get('resources.cards', []) as $card)
          <article class="card">
            <span class="card__icon"><x-icon :name="$card['icon']" size="22" /></span>
            <h3>{{ $page->format($card['title']) }}</h3>
            <p>{{ $page->format($card['text']) }}</p>
          </article>
        @endforeach
      </div>
      <div class="grid grid--2 details--spaced">
        {{-- photos not used elsewhere on the site, so nothing repeats the page banner or other pages --}}
        @foreach ($page->get('resources.photos', []) as $photo)
          @continue(blank($photo['image'] ?? null))
          <x-campus-photo :src="$photo['image']" class="photo--landscape" :caption="$page->plainText($photo['caption'] ?? '')" :alt="$page->plainText($photo['alt'] ?? '')" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- A typical lab session --}}
  <section class="section section--grey" aria-labelledby="session-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('session.label') }}</p>
        <h2 id="session-title">{{ $page->t('session.title') }}</h2>
        <p class="lede">{{ $page->t('session.lede') }}</p>
      </div>
      <ol class="steps">
        @foreach ($page->get('session.steps', []) as $step)
          <li><strong>{{ $page->format($step['title']) }}</strong><p>{{ $page->format($step['text']) }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Lab habits + home setup --}}
  <section class="section" aria-labelledby="habits-title">
    <div class="container grid grid--2">
      <div class="card">
        <span class="card__icon"><x-icon name="shield" size="22" /></span>
        <h3 id="habits-title">{{ $page->t('habits.title') }}</h3>
        <ul class="check-list check-list--flush">
          @foreach ($page->get('habits.items', []) as $habit)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $page->format($habit) }}</div></li>
          @endforeach
        </ul>
      </div>
      <div class="card">
        <span class="card__icon"><x-icon name="monitor" size="22" /></span>
        <h3>{{ $page->t('home_setup.title') }}</h3>
        <p>{{ $page->t('home_setup.text') }}</p>
        <ul class="chip-list">
          @foreach ($page->get('home_setup.tools', []) as $tool)<li class="chip">{{ $page->format($tool) }}</li>@endforeach
        </ul>
        <p class="small-note">{{ $page->t('home_setup.note') }}</p>
      </div>
    </div>
  </section>

  {{-- Event venues --}}
  <section class="section section--sky" aria-labelledby="venues-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('venues.label') }}</p>
        <h2 id="venues-title">{{ $page->t('venues.title') }}</h2>
        <p class="lede">{{ $page->t('venues.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('venues.items', []) as $venue)
            <li><span class="check-list__icon"><x-icon name="map-pin" size="16" /></span><div><strong>{{ $page->format($venue['title']) }}</strong>{{ $page->format($venue['text']) }}</div></li>
          @endforeach
        </ul>
        <p class="more-link"><a class="text-link" href="{{ route('events') }}">{{ $page->t('venues.link_text') }} <x-icon name="arrow-right" size="18" /></a></p>
      </div>
      <figure class="photo photo--landscape">
        <img src="{{ asset($page->get('venues.image')) }}" alt="{{ $page->plain('venues.alt') }}" loading="lazy">
        @if (filled($page->get('venues.caption')))
          <figcaption>{{ $page->t('venues.caption') }}</figcaption>
        @endif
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
          <a class="btn btn--primary" href="{{ route('programme') }}">{{ $page->t('cta.primary_button') }} <x-icon name="arrow-right" size="18" /></a>
          <a class="btn btn--ghost-light" href="{{ route('student-life') }}">{{ $page->t('cta.secondary_button') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
