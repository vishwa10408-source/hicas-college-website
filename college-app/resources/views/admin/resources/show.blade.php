{{-- One module entry, read-only, with Edit / Delete. --}}
@extends('layouts.admin')

@php
    use App\Support\SiteLink;
    use Illuminate\Support\Carbon;

    $publicUrl = $resource::publicUrl($item);
@endphp

@section('title', ucfirst($resource::singular()).': '.\Illuminate\Support\Str::limit($resource::title($item), 60))

@section('actions')
  <a class="adm-btn adm-btn--ghost" href="{{ route('admin.resources.index', $resource::slug()) }}"><x-icon name="arrow-left" size="18" /> {{ $resource::label() }}</a>
  @if ($publicUrl)
    <a class="adm-btn adm-btn--ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener"><x-icon name="eye" size="18" /> View on website</a>
  @endif
  <a class="adm-btn adm-btn--primary" href="{{ route('admin.resources.edit', [$resource::slug(), $item->getKey()]) }}"><x-icon name="pencil" size="18" /> Edit</a>
@endsection

@section('content')
  <section class="adm-card">
    <dl class="adm-details">
      @foreach ($resource::allFields() as $field)
        @php $value = $resource::formValue($item, $field); @endphp
        <div>
          <dt>{{ $field->label }}</dt>
          <dd>
            @if (blank($value) && $value !== 0)
              <span class="adm-muted">(empty)</span>
            @elseif ($field->type === 'image')
              <img class="adm-details__img" src="{{ asset($value) }}" alt="{{ $field->label }}">
            @elseif ($field->type === 'imagepair')
              <img class="adm-details__img" src="{{ asset($value['sm']) }}" alt="{{ $field->label }}" width="{{ $value['w'] }}" height="{{ $value['h'] }}">
            @elseif ($field->type === 'select')
              {{ $field->options[$value] ?? $value }}
            @elseif ($field->type === 'date')
              {{ Carbon::parse($value)->format('j F Y') }}
            @elseif ($field->type === 'lines')
              <ul>@foreach ($value as $line)<li>{{ $line }}</li>@endforeach</ul>
            @elseif ($field->type === 'rows')
              <ul>@foreach ($value as $row)<li>{{ implode(' · ', array_filter(array_map(fn ($v) => (string) $v, $row), 'strlen')) }}</li>@endforeach</ul>
            @elseif ($field->type === 'repeater')
              <ol>
                @foreach ($value as $entry)
                  <li>{{ implode(' · ', array_filter(array_map(fn ($v) => is_array($v) ? implode(', ', $v) : (string) $v, $entry), 'strlen')) }}</li>
                @endforeach
              </ol>
            @elseif (in_array($field->type, ['url', 'link', 'anchor'], true) && is_string($value))
              @php $href = str_starts_with($value, '#') ? null : rescue(fn () => SiteLink::href($value), null, false); @endphp
              @if ($href)<a href="{{ $href }}" target="_blank" rel="noopener">{{ $value }}</a>@else{{ $value }}@endif
            @elseif ($field->type === 'icon')
              <x-icon :name="$value" size="20" /> {{ $value }}
            @else
              <span class="adm-pre">{{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value }}</span>
            @endif
          </dd>
        </div>
      @endforeach
      <div>
        <dt>Last changed</dt>
        <dd>{{ $item->updated_at?->timezone(config('app.display_timezone'))->format('j M Y, g:i a') ?? '(unknown)' }}</dd>
      </div>
    </dl>
  </section>

  @if ($resource::canDelete())
    <form method="POST" action="{{ route('admin.resources.destroy', [$resource::slug(), $item->getKey()]) }}" class="adm-danger-zone"
          data-confirm="Delete {{ $resource::singular() }} &quot;{{ \Illuminate\Support\Str::limit($resource::title($item), 60) }}&quot;? It will be removed from the website. This cannot be undone.">
      @csrf
      @method('DELETE')
      <button type="submit" class="adm-btn adm-btn--danger"><x-icon name="trash" size="18" /> Delete this {{ $resource::singular() }}</button>
    </form>
  @endif
@endsection
