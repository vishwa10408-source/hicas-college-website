{{--
    SPYDER "Who can take part" cards with gold ornamental corners, shared by
    pages/spyder.blade.php and pages/events.blade.php (styles: site.css "gold-cards").
    Content: config/spyder.php 'categories' + a last card for 'registration_deadline'.
    Neutral + gold colours only, so it looks the same inside and outside the SPYDER page.
--}}
@php
    $spyder = config('spyder');
    $deadline = \Illuminate\Support\Carbon::parse($spyder['registration_deadline'], 'Asia/Kolkata');
    $registrationOpen = ! $deadline->copy()->endOfDay()->isPast();
    $wording = \App\Support\PageContent::for('spyder');   // Page text & banners > SPYDER page > Who
@endphp
<div class="gold-cards">
  @foreach ($spyder['categories'] as $category)
    <article class="gold-card">
      @include('partials.gold-card-frame')
      <h3 class="gold-card__title">{{ $category['title'] }}</h3>
      <p class="gold-card__text">{{ $category['audience'] }}</p>
      <p class="gold-card__date">{{ $category['dates'] }}</p>
    </article>
  @endforeach
  <article class="gold-card gold-card--deadline">
    @include('partials.gold-card-frame')
    <h3 class="gold-card__title">{{ $wording->t('who.deadline_title') }}</h3>
    <p class="gold-card__text">
      {{ $wording->t($registrationOpen ? 'who.deadline_open' : 'who.deadline_closed') }}
    </p>
    <p class="gold-card__date"><time datetime="{{ $deadline->toDateString() }}">{{ $deadline->format('d F Y') }}</time></p>
  </article>
</div>
