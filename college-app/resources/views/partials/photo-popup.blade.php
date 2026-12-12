{{--
    Event photo popup: a floating "Gallery" button and a dialog with one event's photos.
    Used by the HiLARICAS and SPYDER pages (inside .hx-page / .sp-page, so it takes that
    page's colours). Each photo opens in the full-screen viewer (partials/photo-viewer),
    which only moves through THIS album. Behaviour: public/js/photo-viewer.js part B.

    @include('partials.photo-popup', [
        'id' => 'hx-gallery',              // unique id of the dialog
        'event' => 'HiLARICAS',            // event name, used in labels
        'photos' => config('gallery.hilaricas'),
        'logo' => ['src' => '...', 'w' => 1499, 'h' => 250],   // optional: event logo in the header
        'source' => ['label' => 'hilaricas.com', 'url' => 'https://...'],  // optional credit
    ])
--}}
@php
    $count = count($photos);
    // wording: Page text & banners > Header, footer & shared text > Photo popup
    $popup = \App\Support\PageContent::for('site', ['event' => $event, 'count' => $count]);
@endphp
@if ($count)
  <button type="button" class="pg-fab" data-pg-open="{{ $id }}" aria-haspopup="dialog" hidden>
    <span class="pg-fab__icon" aria-hidden="true"><x-icon name="image" size="22" /></span>
    <span class="pg-fab__text">{{ $popup->t('photo_popup.button') }} <b>{{ $count }}</b></span>
    <span class="sr-only"> - open the {{ $event }} photo gallery</span>
  </button>

  <dialog class="pg-popup" id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <div class="pg-popup__panel">
      <header class="pg-popup__head">
        <div class="pg-popup__brand">
          @isset($logo)
            <img class="pg-popup__logo" src="{{ asset($logo['src']) }}" alt="" width="{{ $logo['w'] }}" height="{{ $logo['h'] }}">
          @endisset
          <div>
            <p class="pg-popup__kicker">{{ $popup->t('photo_popup.kicker') }}</p>
            <h2 id="{{ $id }}-title">{{ $popup->t('photo_popup.title') }}</h2>
          </div>
        </div>
        <button type="button" class="pg-popup__close" data-pg-close aria-label="Close the {{ $event }} gallery"><x-icon name="x" size="22" /></button>
      </header>

      <div class="pg-popup__body">
        <ul class="pg-grid" data-gx-album aria-label="{{ $event }} photos">
          @foreach ($photos as $photo)
            @php($meta = $photo['year'] ? $event.' '.$photo['year'] : $event)
            <li class="pg-thumb">
              <a href="{{ asset($photo['image']['lg']) }}" data-gx-open data-sm="{{ asset($photo['image']['sm']) }}"
                 data-w="{{ $photo['image']['w'] }}" data-h="{{ $photo['image']['h'] }}"
                 data-title="{{ $photo['caption'] }}" data-meta="{{ $meta }}" data-label="{{ $event }} gallery">
                <img src="{{ asset($photo['image']['sm']) }}" alt="{{ $photo['caption'] }}" width="{{ $photo['image']['w'] }}" height="{{ $photo['image']['h'] }}" loading="lazy" decoding="async">
                <span class="pg-thumb__shade" aria-hidden="true"></span>
                <span class="pg-thumb__zoom" aria-hidden="true"><x-icon name="maximize" size="16" /></span>
                @if ($photo['year'])
                  <span class="pg-thumb__year" aria-hidden="true">{{ $photo['year'] }}</span>
                @endif
              </a>
            </li>
          @endforeach
        </ul>
        @isset($source)
          <p class="pg-popup__note">{{ $popup->t('photo_popup.note') }} <a href="{{ $source['url'] }}" target="_blank" rel="noopener">{{ $source['label'] }}</a></p>
        @endisset
      </div>
    </div>
  </dialog>
@endif
