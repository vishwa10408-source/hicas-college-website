{{--
    Placement figures from config/department.php ('placement_stats').
    Shows nothing until verified figures are added - placement numbers are never estimated.

    Usage:   @include('partials.placement-stats')
--}}
@php $placementStats = config('department.placement_stats', []); @endphp

@if (! empty($placementStats))
  <dl class="stat-cards stat-cards--spaced">
    @foreach ($placementStats as $stat)
      <div class="stat-card" data-counter><dt class="sr-only">{{ $stat['label'] }}</dt><dd><strong>{{ $stat['value'] }}</strong><span>{{ $stat['label'] }}</span></dd></div>
    @endforeach
  </dl>
@endif
