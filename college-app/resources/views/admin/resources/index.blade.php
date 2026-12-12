{{-- List of one module (App\Admin\Resource): search, filters, table, pagination. --}}
@extends('layouts.admin')

@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;

    $fields = collect($resource::allFields())->keyBy('name');
    $filters = $resource::filters();
    $filtered = $search !== '' || collect($filters)->keys()->contains(fn ($c) => filled(request($c)));
    $isPicture = fn (string $column) => in_array($fields[$column]->type ?? null, ['image', 'imagepair'], true) || in_array($column, ['photo', 'logo', 'image'], true);
    // the first text column links to the edit form
    $titleColumn = collect(array_keys($resource::columns()))->first(fn ($c) => ! $isPicture($c) && ($fields[$c]->type ?? null) !== 'date');
@endphp

@section('title', $resource::label())

@section('actions')
  @if ($resource::canCreate())
    <a class="adm-btn adm-btn--primary" href="{{ route('admin.resources.create', $resource::slug()) }}"><x-icon name="plus" size="18" /> Add {{ $resource::singular() }}</a>
  @endif
@endsection

@section('content')
  @if ($resource::description())
    <p class="adm-lede">{{ $resource::description() }}</p>
  @endif

  <form method="GET" action="{{ route('admin.resources.index', $resource::slug()) }}" class="adm-toolbar" role="search">
    <div class="adm-field">
      <label for="q" class="adm-sr">Search {{ strtolower($resource::label()) }}</label>
      <input id="q" type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Search {{ strtolower($resource::label()) }}">
    </div>
    @foreach ($filters as $column => [$label, $options])
      <div class="adm-field adm-toolbar__filter">
        <label for="filter-{{ $column }}" class="adm-sr">{{ $label }}</label>
        <select id="filter-{{ $column }}" name="{{ $column }}">
          <option value="">All: {{ strtolower($label) }}</option>
          @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) request($column) === (string) $value)>{{ $text }}</option>
          @endforeach
        </select>
      </div>
    @endforeach
    <button type="submit" class="adm-btn adm-btn--ghost"><x-icon name="search" size="18" /> Search</button>
    @if ($filtered)
      <a class="adm-btn adm-btn--ghost" href="{{ route('admin.resources.index', $resource::slug()) }}"><x-icon name="x" size="18" /> Clear</a>
    @endif
  </form>

  <div class="adm-table-wrap">
    @if ($items->isEmpty())
      <p class="adm-empty">
        @if ($filtered)
          No {{ strtolower($resource::label()) }} match your search.
        @else
          No {{ strtolower($resource::label()) }} yet.
          @if ($resource::canCreate())<a href="{{ route('admin.resources.create', $resource::slug()) }}">Add the first one</a>.@endif
        @endif
      </p>
    @else
      <table class="adm-table">
        <thead>
          <tr>
            @foreach ($resource::columns() as $heading)
              <th scope="col">{{ $heading }}</th>
            @endforeach
            <th scope="col"><span class="adm-sr">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($items as $item)
            <tr>
              @foreach ($resource::columns() as $column => $heading)
                @php
                    $field = $fields[$column] ?? null;
                    $raw = $field?->type === 'imagepair' ? $item->getAttribute($column.'_sm') : $item->getAttribute($column);
                @endphp
                <td>
                  @if ($isPicture($column))
                    @if (filled($raw))
                      <img class="adm-table__thumb" src="{{ asset($raw) }}" alt="" loading="lazy">
                    @else
                      <span class="adm-muted">none</span>
                    @endif
                  @elseif ($field?->type === 'select')
                    {{ $field->options[$raw] ?? $raw }}
                  @elseif ($field?->type === 'date' && filled($raw))
                    <span class="adm-nowrap">{{ Carbon::parse($raw)->format('j M Y') }}</span>
                  @elseif ($column === $titleColumn)
                    <a class="adm-table__title" href="{{ route('admin.resources.edit', [$resource::slug(), $item->getKey()]) }}">{{ Str::limit((string) $raw, 90) }}</a>
                  @else
                    {{ is_array($raw) ? count($raw).' items' : Str::limit((string) $raw, 70) }}
                  @endif
                </td>
              @endforeach
              <td>
                <div class="adm-table__actions">
                  <a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ route('admin.resources.show', [$resource::slug(), $item->getKey()]) }}" aria-label="View {{ $resource::title($item) }}"><x-icon name="eye" size="16" /> View</a>
                  <a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ route('admin.resources.edit', [$resource::slug(), $item->getKey()]) }}" aria-label="Edit {{ $resource::title($item) }}"><x-icon name="pencil" size="16" /> Edit</a>
                  @if ($resource::canDelete())
                    <form method="POST" action="{{ route('admin.resources.destroy', [$resource::slug(), $item->getKey()]) }}"
                          data-confirm="Delete {{ $resource::singular() }} &quot;{{ Str::limit($resource::title($item), 60) }}&quot;? It will be removed from the website. This cannot be undone.">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm" aria-label="Delete {{ $resource::title($item) }}"><x-icon name="trash" size="16" /> Delete</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  @if ($items->total() > 0)
    <div class="adm-pager">
      <span>Showing {{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ $items->total() }}</span>
      @if ($items->hasPages())
        <div class="adm-pager__links">
          @if ($items->previousPageUrl())<a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ $items->previousPageUrl() }}"><x-icon name="chevron-left" size="16" /> Previous</a>@endif
          @if ($items->nextPageUrl())<a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ $items->nextPageUrl() }}">Next <x-icon name="chevron-right" size="16" /></a>@endif
        </div>
      @endif
    </div>
  @endif
@endsection
