@extends('layouts.admin')

@section('title', 'My profile')

@section('content')
  <div class="adm-grid-2">
    <section class="adm-card">
      <h2 class="adm-card__title">Profile details</h2>
      <form method="POST" action="{{ route('admin.profile.update') }}" class="adm-form" novalidate>
        @csrf
        @method('PUT')
        <div @class(['adm-field', 'has-error' => $errors->profile->has('name')])>
          <label for="name">Full name</label>
          <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name">
          @if ($errors->profile->has('name'))<p class="adm-field__error">{{ $errors->profile->first('name') }}</p>@endif
        </div>
        <div @class(['adm-field', 'has-error' => $errors->profile->has('email')])>
          <label for="email">Email address <span class="adm-muted">(used to sign in)</span></label>
          <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
          @if ($errors->profile->has('email'))<p class="adm-field__error">{{ $errors->profile->first('email') }}</p>@endif
        </div>
        <button type="submit" class="adm-btn adm-btn--primary">Save profile</button>
      </form>
    </section>

    <section class="adm-card">
      <h2 class="adm-card__title">Change password</h2>
      <form method="POST" action="{{ route('admin.profile.password') }}" class="adm-form" novalidate>
        @csrf
        @method('PUT')
        <div @class(['adm-field', 'has-error' => $errors->password->has('current_password')])>
          <label for="current_password">Current password</label>
          <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
          @if ($errors->password->has('current_password'))<p class="adm-field__error">{{ $errors->password->first('current_password') }}</p>@endif
        </div>
        <div @class(['adm-field', 'has-error' => $errors->password->has('password')])>
          <label for="password">New password</label>
          <input id="password" name="password" type="password" required autocomplete="new-password" aria-describedby="password-help">
          <p class="adm-field__help" id="password-help">At least 10 characters, with upper and lower case letters and a number.</p>
          @if ($errors->password->has('password'))<p class="adm-field__error">{{ $errors->password->first('password') }}</p>@endif
        </div>
        <div class="adm-field">
          <label for="password_confirmation">Confirm new password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
        <button type="submit" class="adm-btn adm-btn--primary"><x-icon name="lock" size="18" /> Change password</button>
      </form>
    </section>
  </div>
@endsection
