{{-- "Page not found" page. Laravel shows this automatically for any unknown address. --}}
@extends('layouts.public')

@section('title', 'Page not found')

@section('content')
  <section class="not-found">
    <div class="container">
      <div class="code-window" aria-hidden="true">
        <div class="code-window__bar"><i></i><i></i><i></i><span>request.log</span></div>
<pre><code><span class="tok-k">GET</span> {{ Str::limit('/'.ltrim(request()->path(), '/'), 40) }}
<span class="tok-c"># status</span>
<span class="tok-f">404</span> <span class="tok-s">"Not Found"</span></code></pre>
      </div>
      <h1>This page could not be found</h1>
      <p>The address may be mistyped, or the page may have moved during the website redesign.</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="{{ route('home') }}"><x-icon name="arrow-left" size="18" /> Back to home</a>
        <a class="btn btn--ghost" href="{{ route('contact') }}">Contact us</a>
      </div>
    </div>
  </section>
@endsection
