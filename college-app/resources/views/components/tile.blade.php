{{--
    Gallery photo tile: a thumbnail button that opens the large photo in the shared viewer
    (it must sit inside a [data-gallery] block).

    Usage:   <x-tile :image="$photo['image']" :caption="$photo['caption']" badge="SPYDER 2026" />
             $image = ['sm' => thumbnail path, 'lg' => large path, 'w' => width, 'h' => height]
--}}
@props(['image', 'caption', 'badge' => null])
<button type="button" class="tile" data-full="{{ asset($image['lg']) }}" data-caption="{{ $caption }}">
  <img src="{{ asset($image['sm']) }}" alt="{{ $caption }}" width="{{ $image['w'] }}" height="{{ $image['h'] }}" loading="lazy">
  @if ($badge)
    <span class="tile__badge">{{ $badge }}</span>
  @endif
  <span class="tile__zoom"><x-icon name="maximize" size="16" /></span>
  <span class="tile__cap" aria-hidden="true">{{ $caption }}</span>
</button>
