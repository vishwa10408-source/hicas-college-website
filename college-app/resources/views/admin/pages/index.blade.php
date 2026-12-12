@extends('layouts.admin')

@section('title', 'Page text & banners')

@section('content')
  <p class="adm-lede">The fixed wording and photos of each public page: banner title, intro sentence and photo, the search-engine description, and all the text of the Home and About pages. Changes show on the website as soon as they are saved.</p>

  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr><th scope="col">Page</th><th scope="col">What can be edited</th><th scope="col"><span class="adm-sr">Actions</span></th></tr>
      </thead>
      <tbody>
        @foreach ($pages as $key => [$label, $route])
          @php
              $content = config('pages.'.$key, []);
              $parts = match (true) {
                  $key === 'faq' => 'Questions and answers',
                  in_array($key, ['home', 'about'], true) => 'All text and photos of the page',
                  isset($content['hero']) => 'Banner and search-engine text',
                  default => 'Browser tab title and search-engine text',
              };
          @endphp
          <tr>
            <td><strong>{{ $label }}</strong></td>
            <td class="adm-muted">{{ $parts }}</td>
            <td>
              <div class="adm-table__actions">
                <a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ route($route) }}" target="_blank" rel="noopener"><x-icon name="eye" size="16" /> View</a>
                <a class="adm-btn adm-btn--primary adm-btn--sm" href="{{ route('admin.pages.edit', $key) }}"><x-icon name="pencil" size="16" /> Edit</a>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
