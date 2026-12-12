{{--
    One SPYDER competition card with its rules in a <details> (opens without JavaScript).
    @include('partials.spyder-event', ['event' => $event])   - $event from config/spyder.php 'events'
--}}
@php
    // wording: Page text & banners > SPYDER page > Events
    $wording = \App\Support\PageContent::for('spyder', ['rule_count' => count($event['rules'])]);
@endphp
<li class="event-card" id="{{ $event['slug'] }}">
  <div class="event-card__body">
    <div class="event-card__top">
      <span class="card__icon"><x-icon :name="$event['icon']" size="24" /></span>
      <span class="kind-badge kind-badge--{{ $event['kind'] }}">{{ $wording->t($event['kind'] === 'technical' ? 'events.kind_technical' : 'events.kind_non_technical') }}</span>
    </div>
    <h3>{{ $event['name'] }}</h3>
    <p>{{ $event['summary'] }}</p>
    <ul class="event-card__facts">
      <li><x-icon name="users" size="15" /> {{ $event['team'] }}</li>
      @if ($event['duration'])
        <li><x-icon name="clock" size="15" /> {{ $event['duration'] }}</li>
      @endif
    </ul>
  </div>
  <details>
    <summary>{{ $wording->t('events.rules_button_count') }} <x-icon name="chevron-down" size="18" /></summary>
    <ol class="rules">
      @foreach ($event['rules'] as $rule)
        <li>{{ $rule }}</li>
      @endforeach
    </ol>
  </details>
</li>
