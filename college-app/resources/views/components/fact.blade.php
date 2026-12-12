{{--
    Shows a fact from the config files - or NOTHING when it is not filled in yet.
    (Unconfirmed facts are hidden, never guessed.) The value is escaped with {{ }}.

    Usage:   <x-fact :value="config('department.programme_facts.intake')" />
--}}
@props(['value' => null])

@if (filled($value))
  <span {{ $attributes }}>{{ $value }}</span>
@endif
