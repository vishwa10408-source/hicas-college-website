{{--
    Shared look for the error pages below (403, 419, 429, 500, 503), shown by Laravel when
    APP_DEBUG is off. Deliberately stand-alone: no database, no page text from the admin
    panel, no site header - so it still works when the database itself is the problem.
    The 404 page (errors/404.blade.php) uses the full website layout instead.
--}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title') | Department of Information Technology</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/trust-logo-favicon.png') }}">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
  <main class="not-found">
    <div class="container">
      <div class="code-window" aria-hidden="true">
        <div class="code-window__bar"><i></i><i></i><i></i><span>request.log</span></div>
<pre><code><span class="tok-c"># status</span>
<span class="tok-f">@yield('code')</span> <span class="tok-s">"@yield('status')"</span></code></pre>
      </div>
      <h1>@yield('title')</h1>
      <p>@yield('message')</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="{{ url('/') }}">Back to the home page</a>
      </div>
    </div>
  </main>
</body>
</html>
