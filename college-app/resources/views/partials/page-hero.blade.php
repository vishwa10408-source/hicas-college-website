{{--
    Banner at the top of every inner page (everything except Home).

    @include('partials.page-hero', [
        'eyebrow' => 'Programme',                  // page name shown in the breadcrumb
        'title'   => 'B.Sc. Information Technology',
        'lede'    => 'One or two sentences...',
        // optional:
        'image'   => 'assets/images/spyder/spyder-2026-stage-lg.webp',   // real photo behind the text
        'chips'   => [['icon' => 'calendar', 'text' => 'Since 2007'], ...], // small facts under the text
    ])
--}}
<section @class(['page-hero', 'page-hero--photo' => ! empty($image)])>
  @if (! empty($image))
    <figure class="page-hero__photo" aria-hidden="true">
      <img src="{{ asset($image) }}" alt="" fetchpriority="high">
    </figure>
  @endif
  <div class="container page-hero__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <ol>
        <li><a href="{{ route('home') }}">{{ \App\Support\PageContent::for('site')->t('breadcrumb_home') }}</a></li>
        <li aria-current="page">{{ $eyebrow }}</li>
      </ol>
    </nav>
    <h1>{{ $title }}</h1>
    @isset($lede)
      <p class="page-hero__lede">{{ $lede }}</p>
    @endisset
    @if (! empty($chips))
      <ul class="hero-chips">
        @foreach ($chips as $chip)
          <li><x-icon :name="$chip['icon']" size="16" /> {{ $chip['text'] }}</li>
        @endforeach
      </ul>
    @endif
  </div>
</section>
