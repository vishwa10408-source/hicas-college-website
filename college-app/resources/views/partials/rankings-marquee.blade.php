{{--
    "Our Rankings & Recognition": logo cards that scroll from right to left without end (config/rankings.php).
    The list is printed twice; the CSS moves the track by exactly one copy, so the loop has no jump.
    The second copy is hidden from screen readers. Hover or keyboard focus pauses it; visitors who
    ask for reduced motion get a still, wrapped row instead (site.css "Rankings marquee").
--}}
@php $rankings = config('rankings'); @endphp
<section class="rankings" aria-labelledby="rankings-title">
  <div class="container">
    <h2 id="rankings-title" class="rankings__title">{{ $rankings['title'] }}</h2>
    <p class="rankings__sub">{{ $rankings['group'] }}</p>
  </div>
  <div class="rankings__viewport" tabindex="0" aria-label="Rankings and recognition, scrolling list">
    <div class="rankings__track">
      @foreach ([false, true] as $isCopy)
        <ul class="rankings__list"@if ($isCopy) aria-hidden="true"@endif>
          @foreach ($rankings['items'] as $item)
            <li class="rank-card">
              <span class="rank-card__logo">
                <img src="{{ asset($item['logo']) }}" alt="{{ $isCopy ? '' : $item['alt'] }}" width="{{ $item['w'] }}" height="{{ $item['h'] }}" loading="lazy" decoding="async">
              </span>
              <span class="rank-card__text">
                <strong class="rank-card__label">{{ $item['label'] }}</strong>
                <span>{{ $item['text'] }}</span>
              </span>
            </li>
          @endforeach
        </ul>
      @endforeach
    </div>
  </div>
  <p class="rankings__source container">Source: <a href="{{ $rankings['source'] }}" target="_blank" rel="noopener">hindusthan.net</a></p>
</section>
