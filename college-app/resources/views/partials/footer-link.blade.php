{{-- One footer link: ['label' => ..., 'link' => route name, https:// address or {placeholder}]. --}}
@php
    $href = \App\Support\PageContent::href($site->plainText($item['link'] ?? ''));
    $external = \App\Support\SiteLink::isExternal($site->plainText($item['link'] ?? ''));
@endphp
@if ($href)
  <li><a href="{{ $href }}"@if ($external) target="_blank" rel="noopener"@endif>{{ $site->format($item['label'] ?? '') }}@if ($external) <x-icon name="arrow-up-right" size="13" />@endif</a></li>
@endif
