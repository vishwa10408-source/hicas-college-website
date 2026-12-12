{{--
  A photo from public/assets/images/{folder}/ (each photo exists as NAME-sm.webp and NAME-lg.webp).
  Usage: <x-campus-photo name="students-coding" alt="What the photo shows" caption="Optional caption" class="photo--landscape" />
         <x-campus-photo folder="spyder" name="spyder-2019-stage" alt="..." />
         <x-campus-photo src="storage/uploads/pages/abc.webp" alt="..." />   (any image under public/, e.g. one uploaded in the admin panel)
  The phone-sized file is used on small screens and the large one on wide or high-density screens;
  width/height come from the file itself, so the page does not jump while the photo loads.
--}}
@props(['name' => null, 'alt', 'caption' => null, 'folder' => 'campus', 'src' => null, 'sizes' => '(max-width: 860px) 100vw, 50vw'])
@php
  $sm = $src ?? "assets/images/{$folder}/{$name}-sm.webp";
  $lg = $src ? \App\Support\PageContent::large($src) : "assets/images/{$folder}/{$name}-lg.webp";
  $size = \App\Support\PageContent::dimensions($sm);
  $lgWidth = $lg ? (\App\Support\PageContent::dimensions($lg)[0] ?? null) : null;
@endphp
<figure {{ $attributes->class(['photo']) }}>
  <img src="{{ asset($sm) }}"
       @if ($lgWidth && $size) srcset="{{ asset($sm) }} {{ $size[0] }}w, {{ asset($lg) }} {{ $lgWidth }}w"
       sizes="{{ $sizes }}" @endif
       alt="{{ $alt }}" @if ($size) width="{{ $size[0] }}" height="{{ $size[1] }}" @endif loading="lazy" decoding="async">
  @if ($caption)
    <figcaption>{{ $caption }}</figcaption>
  @endif
</figure>
