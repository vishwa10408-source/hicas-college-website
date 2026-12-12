{{-- "Page not found" page. Laravel shows this automatically for any unknown address. --}}
@extends('layouts.public')

@php $site = \App\Support\PageContent::for('site'); @endphp   {{-- wording: Page text & banners > Header, footer & shared text --}}

@section('title', $site->plain('not_found.browser_title'))

@section('content')
  <section class="not-found">
    <div class="container">
      <div class="code-window" aria-hidden="true">
        <div class="code-window__bar"><i></i><i></i><i></i><span>request.log</span></div>
<pre><code><span class="tok-k">GET</span> {{ Str::limit('/'.ltrim(request()->path(), '/'), 40) }}
<span class="tok-c"># status</span>
<span class="tok-f">404</span> <span class="tok-s">"Not Found"</span></code></pre>
      </div>
      <h1>{{ $site->t('not_found.title') }}</h1>
      <p>{{ $site->t('not_found.text') }}</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="{{ route('home') }}"><x-icon name="arrow-left" size="18" /> {{ $site->t('not_found.home_button') }}</a>
        <a class="btn btn--ghost" href="{{ route('contact') }}">{{ $site->t('not_found.contact_button') }}</a>
      </div>
    </div>
  </section>
@endsection
