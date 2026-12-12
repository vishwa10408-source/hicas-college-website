{{--
    "To be updated" badge - marks information the department has not confirmed yet,
    so a placeholder can never be mistaken for a real fact.

    Usage:   <x-tbu />                     → To be updated
             <x-tbu label="Photo to be added" />
--}}
@props(['label' => 'To be updated'])

<span {{ $attributes->class('tbu') }}>{{ $label }}</span>
