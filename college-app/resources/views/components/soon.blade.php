{{--
    One short, tidy message for a section whose real content is not published yet.
    Use it sparingly - only where leaving the section out would confuse visitors.

    Usage:   <x-soon title="Faculty profiles are on their way"
                     :link="route('contact')" link-text="Contact the department">
                 Short sentence explaining what will appear here.
             </x-soon>
--}}
@props(['title', 'icon' => 'clock', 'link' => null, 'linkText' => null])

<div {{ $attributes->class('soon') }} role="note">
  <span class="soon__icon"><x-icon :name="$icon" size="22" /></span>
  <div class="soon__body">
    <p class="soon__title">{{ $title }}</p>
    @if ($slot->isNotEmpty())
      <p class="soon__text">{{ $slot }}</p>
    @endif
  </div>
  @if ($link)
    <a class="btn btn--ghost btn--sm soon__link" href="{{ $link }}">{{ $linkText }} <x-icon name="arrow-right" size="16" /></a>
  @endif
</div>
