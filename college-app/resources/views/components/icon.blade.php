{{--
    Reusable line icon (shapes from the open-source Lucide icon set, ISC licence).

    Usage:   <x-icon name="code" />               default 20px
             <x-icon name="shield" size="28" />

    Icons are decorative (aria-hidden), so always put real text next to them.
    The SVG paths below are fixed strings written by us, never user input,
    which is why it is safe to print them unescaped with {!! !!}.
--}}
@props(['name', 'size' => 20])

@php
    $icons = \App\Support\Icons::paths();

    if (! array_key_exists($name, $icons)) {
        throw new InvalidArgumentException("Unknown icon [{$name}]. Add it to app/Support/Icons.php.");
    }
@endphp

<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>{!! $icons[$name] !!}</svg>
