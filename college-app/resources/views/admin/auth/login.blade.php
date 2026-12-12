@php $dept = config('department'); @endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin sign in | {{ $dept['short_name'] }}</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/trust-logo-favicon.png') }}">
  <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/lexend/lexend-latin.woff2') }}" crossorigin>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="adm adm--auth">
  <main class="adm-auth">
    <div class="adm-auth__card">
      <img class="adm-auth__logo" src="{{ asset('assets/images/logo-dark.png') }}" alt="Hindusthan Educational Institutions" width="720" height="147">
      <h1>Admin sign in</h1>
      <p class="adm-auth__sub">{{ $dept['name'] }} &middot; {{ $dept['college'] }}</p>

      @include('admin.partials.flash')

      <form method="POST" action="{{ route('admin.login.store') }}" class="adm-form" novalidate>
        @csrf
        <div @class(['adm-field', 'has-error' => $errors->has('email')])>
          <label for="email">Email address</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="255"
                 @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
          @error('email')<p class="adm-field__error" id="email-error">{{ $message }}</p>@enderror
        </div>
        <div @class(['adm-field', 'has-error' => $errors->has('password')])>
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required autocomplete="current-password" maxlength="255"
                 @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
          @error('password')<p class="adm-field__error" id="password-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="adm-btn adm-btn--primary adm-btn--block"><x-icon name="lock" size="18" /> Sign in</button>
      </form>

      <a class="adm-auth__back" href="{{ route('home') }}"><x-icon name="arrow-left" size="16" /> Back to the website</a>
    </div>
  </main>
</body>
</html>
