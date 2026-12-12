{{--
    Contact page. Addresses, phone numbers and emails come from Department profile > Contact
    (as {placeholders}); department-level office details appear once they are filled in.
    All wording, links and the campus photo: config('pages.contact'), edited in the admin panel
    (Page text & banners).
    Enquiry form (M4): partials/enquiry-form, saved by Public\EnquiryController, read in the admin inbox.
--}}
@extends('layouts.public')


@php
    use App\Support\PageContent;
    use App\Support\SiteLink;

    $dept = config('department');
    $c = $dept['contact'];
    $tel = fn (?string $number) => $number ? preg_replace('/[^+\d]/', '', $number) : null;
    $page = PageContent::for('contact');
    // a card's text may run over several lines (e.g. the address)
    $lines = fn (?string $text) => new \Illuminate\Support\HtmlString(collect(preg_split('/\R/', (string) $text))->map(fn ($line) => $page->format($line)->toHtml())->implode('<br>'));
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@push('head')
  <script defer src="{{ asset('js/enquiry.js') }}"></script>
@endpush

@section('content')
  @include('partials.page-hero', $page->hero())

  <section class="section">
    <div class="container">
      <div class="grid grid--4">
        @foreach ($page->get('cards', []) as $card)
          @php $href = filled($card['link'] ?? null) ? PageContent::href($page->plainText($card['link'])) : null; $ext = SiteLink::isExternal($page->plainText($card['link'] ?? '')); @endphp
          <article class="contact-card">
            <span class="contact-card__icon"><x-icon :name="$card['icon']" /></span>
            <div>
              <h3>{{ $page->format($card['title']) }}</h3>
              <p>{{ $lines($card['text'] ?? '') }}</p>
              @if (filled($card['note'] ?? null))
                <p class="person__meta">{{ $page->format($card['note']) }}</p>
              @endif
              @if ($href && filled($card['link_text'] ?? null))
                <a class="text-link" href="{{ $href }}" @if ($ext) target="_blank" rel="noopener" @endif>{{ $page->format($card['link_text']) }} <x-icon :name="$ext ? 'arrow-up-right' : 'arrow-right'" size="15" /></a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Enquiry form (M4): saved for the admin inbox -------------------------------------}}
  <section class="section section--cream" id="enquiry" aria-labelledby="enquiry-title">
    <div class="container split split--top enquiry">
      <div class="prose">
        <p class="section-label">{{ $page->t('enquiry.label') }}</p>
        <h2 id="enquiry-title">{{ $page->t('enquiry.title') }}</h2>
        <p class="lede">{{ $page->t('enquiry.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('enquiry.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div>{{ $page->format($point) }}</div></li>
          @endforeach
        </ul>
      </div>
      @include('partials.enquiry-form', ['page' => $page])
    </div>
  </section>

  <section class="section section--mint">
    <div class="container split split--top">
      <div class="prose">
        <p class="section-label">{{ $page->t('office.label') }}</p>
        <h2>{{ $page->t('office.title') }}</h2>
        <p class="lede">{{ $page->t('office.lede') }}</p>
        @php
            $office = [
                $page->plain('office.location_label') => $c['office_location'],
                $page->plain('office.hours_label') => $c['office_hours'],
                $page->plain('office.email_label') => ['text' => $c['department_email'], 'href' => 'mailto:'.$c['department_email']],
                $page->plain('office.phone_label') => ['text' => $c['department_phone'], 'href' => 'tel:'.$tel($c['department_phone'])],
            ];
            $hasOffice = filled($c['office_location']) || filled($c['office_hours']) || filled($c['department_email']) || filled($c['department_phone']);
        @endphp
        @if ($hasOffice)
          <x-facts class="details--spaced" :items="$office" />
        @else
          {{-- Until the department's own office details are added, list the channels that reach it today --}}
          <ul class="check-list">
            @foreach ($page->get('office.channels', []) as $channel)
              <li><span class="check-list__icon"><x-icon :name="$channel['icon']" size="16" /></span><div><strong>{{ $page->format($channel['title']) }}</strong>{{ $page->format($channel['text']) }}</div></li>
            @endforeach
          </ul>
        @endif
      </div>
      <div class="media-stack">
        <x-campus-photo :src="$page->get('office.image')" class="photo--landscape" :caption="$page->plain('office.caption')" :alt="$page->plain('office.alt')" />
      <div class="card">
        <span class="card__icon"><x-icon name="graduation-cap" size="24" /></span>
        <h3>{{ $page->t('admission.title') }}</h3>
        <p>{{ $page->t('admission.text') }}</p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">{{ $page->t('admission.primary_button') }} <x-icon name="arrow-up-right" size="18" /></a>
          <a class="btn btn--ghost" href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">{{ $page->t('admission.secondary_button') }}</a>
        </div>
      </div>
      </div>
    </div>
  </section>

  {{-- Who to contact for what --}}
  <section class="section" aria-labelledby="who-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('guide.label') }}</p>
        <h2 id="who-title">{{ $page->t('guide.title') }}</h2>
        <p class="lede">{{ $page->t('guide.lede') }}</p>
      </div>
      <div class="grid grid--4">
        @foreach ($page->get('guide.items', []) as $item)
          @php $href = filled($item['link'] ?? null) ? PageContent::href($page->plainText($item['link'])) : null; $ext = SiteLink::isExternal($page->plainText($item['link'] ?? '')); @endphp
          <article class="card card--hover">
            <span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span>
            <h3>{{ $page->format($item['title']) }}</h3>
            <p>{{ $page->format($item['text']) }}</p>
            @if ($href && filled($item['link_text'] ?? null))
              <a class="text-link" href="{{ $href }}" @if ($ext) target="_blank" rel="noopener" @endif>{{ $page->format($item['link_text']) }} <x-icon :name="$ext ? 'arrow-up-right' : 'arrow-right'" size="15" /></a>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Contact FAQ --}}
  <section class="section section--grey" aria-labelledby="contact-faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('faq.label') }}</p>
        <h2 id="contact-faq-title">{{ $page->t('faq.title') }}</h2>
      </div>
      <div class="faq">
        @foreach ($page->get('faq.items', []) as $item)
          <details>
            <summary>{{ $page->format($item['question']) }} <x-icon name="chevron-down" /></summary>
            <div class="faq__answer">
              <p>{{ $page->format($item['answer']) }}</p>
            </div>
          </details>
        @endforeach
      </div>
    </div>
  </section>
@endsection
