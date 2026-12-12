{{--
    A label / value table that shows ONLY the facts that are filled in.
    Empty (null) values are skipped, and if nothing is filled in the whole table disappears,
    so a missing fact never leaves a gap or a placeholder on the page.

    Usage:   <x-facts class="details--spaced" :items="[
                 'Programme' => 'B.Sc. IT',
                 'Intake'    => $facts['intake'],                                  // hidden while null
                 'Email'     => ['text' => $email, 'href' => 'mailto:'.$email],    // shown as a link
             ]" />
--}}
@props(['items' => []])

@php
    $rows = collect($items)->filter(fn ($value) => is_array($value) ? filled($value['text'] ?? null) : filled($value));
@endphp

@if ($rows->isNotEmpty())
  <dl {{ $attributes->class('details') }}>
    @foreach ($rows as $label => $value)
      <div>
        <dt>{{ $label }}</dt>
        <dd>
          @if (is_array($value) && ! empty($value['href']))
            <a href="{{ $value['href'] }}">{{ $value['text'] }}</a>
          @else
            {{ is_array($value) ? $value['text'] : $value }}
          @endif
        </dd>
      </div>
    @endforeach
  </dl>
@endif
