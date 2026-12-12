{{--
  A photo from public/assets/images/{folder}/ (each photo exists as NAME-sm.webp and NAME-lg.webp).
  Usage: <x-campus-photo name="students-coding" alt="What the photo shows" caption="Optional caption" class="photo--landscape" />
         <x-campus-photo folder="spyder" name="spyder-2019-stage" alt="..." />
  The phone-sized file is used on small screens and the large one on wide or high-density screens;
  width/height come from the file itself, so the page does not jump while the photo loads.
--}}
@props(['name', 'alt', 'caption' => null, 'folder' => 'campus', 'sizes' => '(max-width: 860px) 100vw, 50vw'])
@php
  $sm = "assets/images/{$folder}/{$name}-sm.webp";
  $lg = "assets/images/{$folder}/{$name}-lg.webp";
  [$w, $h] = getimagesize(public_path($sm));
  $lgWidth = getimagesize(public_path($lg))[0];
@endphp
<figure {{ $attributes->class(['photo']) }}>
  <img src="{{ asset($sm) }}"
       srcset="{{ asset($sm) }} {{ $w }}w, {{ asset($lg) }} {{ $lgWidth }}w"
       sizes="{{ $sizes }}"
       alt="{{ $alt }}" width="{{ $w }}" height="{{ $h }}" loading="lazy" decoding="async">
  @if ($caption)
    <figcaption>{{ $caption }}</figcaption>
  @endif
</figure>
