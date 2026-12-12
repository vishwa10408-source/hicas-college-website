@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
  <section class="adm-card adm-welcome">
    <div>
      <h2>Welcome, {{ $user->name }}</h2>
      <p>You are signed in to the admin panel of the {{ config('department.name') }} website.</p>
      @if ($user->last_login_at)
        <p class="adm-muted">Signed in {{ $user->last_login_at->timezone(config('app.timezone'))->format('j M Y, g:i a') }}.</p>
      @endif
    </div>
    <div class="adm-welcome__links">
      <a class="adm-btn adm-btn--primary" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" size="18" /> View website</a>
      <a class="adm-btn adm-btn--ghost" href="{{ route('admin.profile.edit') }}"><x-icon name="user" size="18" /> My profile</a>
    </div>
  </section>
@endsection
