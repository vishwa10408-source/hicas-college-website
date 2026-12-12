{{--
    A saved time shown as "3 hours ago", with the exact local date and time on hover.
    @include('admin.partials.when', ['at' => $carbonOrNull, 'never' => 'never'])   (never = text when empty)
--}}
@php $local = $at?->copy()->timezone(config('app.display_timezone')); @endphp
@if ($at)<time datetime="{{ $at->toIso8601String() }}" title="{{ $local->format('j M Y, g:i a') }}">{{ $at->diffForHumans() }}</time>@else<span class="adm-muted">{{ $never ?? 'Never' }}</span>@endif
