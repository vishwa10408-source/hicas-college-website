{{--
    One achievement from config/achievements.php, as a card with its photo.
    The photo opens in the shared viewer when the list sits inside a [data-gallery] block,
    and the card works with the category filter (data-filter-item / data-category).

    Usage:   <x-ach-card :item="$item" :label="$categories[$item['category']]" />
--}}
@props(['item', 'label'])
@php $date = \Illuminate\Support\Carbon::parse($item['date']); @endphp
<li class="ach-card" id="{{ $item['slug'] }}" data-cat="{{ $item['category'] }}" data-filter-item data-category="{{ $item['category'] }}">
  <button type="button" class="ach-card__media" data-full="{{ asset($item['image']['lg']) }}" data-caption="{{ $item['title'] }} ({{ $date->format('j M Y') }})">
    <img src="{{ asset($item['image']['sm']) }}" alt="Photo: {{ $item['title'] }}" width="{{ $item['image']['w'] }}" height="{{ $item['image']['h'] }}" loading="lazy">
    <span class="ach-card__cat">{{ $label }}</span>
  </button>
  <div class="ach-card__body">
    <time class="ach-card__date" datetime="{{ $date->toDateString() }}">{{ $date->format('j M Y') }}</time>
    <h3 class="ach-card__title">{{ $item['title'] }}</h3>
    <p class="ach-card__result"><x-icon name="award" size="15" /> {{ $item['result'] }}</p>
    <p class="ach-card__people">{{ $item['people'] }}</p>
    <p class="ach-card__text">{{ $item['text'] }}</p>
    <p class="ach-card__event"><x-icon name="map-pin" size="14" /> <span>{{ $item['event'] }}</span></p>
  </div>
</li>
