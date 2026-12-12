@extends('layouts.admin')

@section('title', 'Dashboard')

{{--
    Admin dashboard (M5). Every number comes from the database on each visit
    (App\Admin\Dashboard) and links to the page where it can be managed.
--}}
@php
    $tz = config('app.display_timezone');
    $lastChange = $recent[0] ?? null;
    $plural = fn (int $n, string $one, string $many) => $n === 1 ? $one : $many;
@endphp

@section('content')
  <section class="adm-card adm-welcome">
    <div>
      <h2>Welcome, {{ $user->name }}</h2>
      <p>You are signed in to the admin panel of the {{ config('department.name') }} website.</p>
      @if ($user->last_login_at)
        <p class="adm-muted">Signed in {{ $user->last_login_at->copy()->timezone($tz)->format('j M Y, g:i a') }}.</p>
      @endif
      @if ($lastChange)
        <p class="adm-muted" data-last-change>Website content last changed @include('admin.partials.when', ['at' => $lastChange['at']]): <a href="{{ $lastChange['url'] }}">{{ $lastChange['where'] }}: {{ Str::limit($lastChange['title'], 60) }}</a>.</p>
      @endif
    </div>
    <div class="adm-welcome__links">
      <a class="adm-btn adm-btn--primary" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" size="18" /> View website</a>
      <a class="adm-btn adm-btn--ghost" href="{{ route('admin.profile.edit') }}"><x-icon name="user" size="18" /> My profile</a>
    </div>
  </section>

  {{-- ---- Enquiries ------------------------------------------------------- --}}
  <h2 class="adm-dash__heading">Enquiries</h2>
  <div class="adm-stats adm-dash__stats adm-dash__stats--4">
    <a class="adm-stat" href="{{ route('admin.enquiries.index') }}">
      <span class="adm-stat__icon"><x-icon name="inbox" size="22" /></span>
      <span><span class="adm-stat__num" data-stat="enquiries-total">{{ $enquiries['total'] }}</span><span class="adm-stat__label">Total enquiries</span></span>
    </a>
    <a @class(['adm-stat', 'adm-stat--alert' => $enquiries['unread'] > 0]) href="{{ route('admin.enquiries.index', ['status' => 'unread']) }}">
      <span class="adm-stat__icon"><x-icon name="mail" size="22" /></span>
      <span><span class="adm-stat__num" data-stat="enquiries-unread">{{ $enquiries['unread'] }}</span><span class="adm-stat__label">Unread</span></span>
    </a>
    <a class="adm-stat" href="{{ route('admin.enquiries.index', ['period' => '7']) }}">
      <span class="adm-stat__icon"><x-icon name="calendar" size="22" /></span>
      <span><span class="adm-stat__num" data-stat="enquiries-week">{{ $enquiries['week'] }}</span><span class="adm-stat__label">This week <span class="adm-stat__meta">last 7 days</span></span></span>
    </a>
    <a class="adm-stat" href="#dash-content">
      <span class="adm-stat__icon"><x-icon name="layers" size="22" /></span>
      <span><span class="adm-stat__num" data-stat="content-total">{{ $contentTotal }}</span><span class="adm-stat__label">Content items <span class="adm-stat__meta">in {{ count($content) }} sections</span></span></span>
    </a>
  </div>

  <div class="adm-dash__row">
    <section class="adm-card adm-dash__chart" aria-labelledby="dash-chart-title">
      <h2 class="adm-card__title" id="dash-chart-title">Enquiries per week</h2>
      <p class="adm-dash__sub">Last {{ count($enquiries['weeks']) }} weeks. Each bar is 7 days, ending on the date shown; the last bar is "this week".</p>

      <div class="adm-chart" aria-hidden="true">
        <div class="adm-chart__plot">
          <span class="adm-chart__tick adm-chart__tick--top">{{ $enquiries['scale'] }}</span>
          <span class="adm-chart__tick adm-chart__tick--mid"></span>
          <span class="adm-chart__tick adm-chart__tick--zero">0</span>
          <div class="adm-chart__bars">
            @foreach ($enquiries['weeks'] as $week)
              @php
                  $from = $week['from']->copy()->timezone($tz);
                  $to = $week['to']->copy()->timezone($tz);
                  $range = $from->format('j M').' – '.$to->format('j M');
              @endphp
              <div class="adm-chart__slot" data-tip="{{ $range }}: {{ $week['count'] }} {{ $plural($week['count'], 'enquiry', 'enquiries') }}">
                <span @class(['adm-chart__bar', 'is-empty' => $week['count'] === 0]) style="--v: {{ round($week['count'] / $enquiries['scale'], 4) }}">
                  @if ($loop->last || ($week['count'] > 0 && $week['count'] === $enquiries['max']))
                    <span class="adm-chart__val">{{ $week['count'] }}</span>
                  @endif
                </span>
              </div>
            @endforeach
          </div>
          @if ($enquiries['inChart'] === 0)
            <p class="adm-chart__empty">No enquiries in the last {{ count($enquiries['weeks']) }} weeks</p>
          @endif
        </div>
        <div class="adm-chart__labels">
          @foreach ($enquiries['weeks'] as $week)
            <span>{{ $loop->last ? 'This week' : $week['to']->copy()->timezone($tz)->format('j M') }}</span>
          @endforeach
        </div>
      </div>

      <details class="adm-dash__table-view">
        <summary>Show as a table</summary>
        <table class="adm-table" data-chart-table>
          <caption class="adm-sr">Enquiries per week, last {{ count($enquiries['weeks']) }} weeks</caption>
          <thead><tr><th scope="col">Week</th><th scope="col">Enquiries</th></tr></thead>
          <tbody>
            @foreach ($enquiries['weeks'] as $week)
              <tr>
                <td>{{ $week['from']->copy()->timezone($tz)->format('j M') }} – {{ $week['to']->copy()->timezone($tz)->format('j M Y') }}{{ $loop->last ? ' (this week)' : '' }}</td>
                <td>{{ $week['count'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </details>
    </section>

    <section class="adm-card adm-dash__latest" aria-labelledby="dash-latest-title">
      <div class="adm-dash__card-head">
        <h2 class="adm-card__title" id="dash-latest-title">Latest enquiries</h2>
        <a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ route('admin.enquiries.index') }}">View all <x-icon name="arrow-right" size="16" /></a>
      </div>
      @if ($enquiries['latest']->isEmpty())
        <p class="adm-empty">No enquiries yet. Messages sent with the <a href="{{ route('contact') }}#enquiry" target="_blank" rel="noopener">Contact page form</a> will appear here.</p>
      @else
        <ul class="adm-dash__list" data-latest-enquiries>
          @foreach ($enquiries['latest'] as $enquiry)
            <li @class(['is-unread' => ! $enquiry->isRead()])>
              <a class="adm-dash__item" href="{{ route('admin.enquiries.show', $enquiry) }}">
                <span class="adm-dash__item-main">
                  <span class="adm-dash__item-title">{{ Str::limit($enquiry->subject, 60) }}</span>
                  <span class="adm-dash__item-meta">{{ $enquiry->name }} · @include('admin.partials.when', ['at' => $enquiry->created_at])</span>
                </span>
                @if ($enquiry->isRead())
                  <span class="adm-badge">Read</span>
                @else
                  <span class="adm-badge adm-badge--new">Unread</span>
                @endif
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    </section>
  </div>

  {{-- ---- Quick links ----------------------------------------------------- --}}
  <section class="adm-card adm-dash__quick" aria-labelledby="dash-quick-title">
    <h2 class="adm-card__title" id="dash-quick-title">Quick links</h2>
    <ul class="adm-quick">
      @foreach ($quickLinks as $link)
        <li>
          <a class="adm-quick__link" href="{{ $link['url'] }}" @if (! empty($link['external'])) target="_blank" rel="noopener" @endif>
            <span class="adm-quick__icon"><x-icon :name="$link['icon']" size="18" /></span>
            {{ $link['label'] }}
            @if (! empty($link['external']))<x-icon name="arrow-up-right" size="14" class="adm-side__ext" /><span class="adm-sr"> (opens in a new tab)</span>@endif
          </a>
        </li>
      @endforeach
    </ul>
  </section>

  {{-- ---- Content --------------------------------------------------------- --}}
  <h2 class="adm-dash__heading" id="dash-content">Website content</h2>
  <div class="adm-stats adm-dash__stats adm-dash__stats--3">
    @foreach ($keyModules as $module)
      <a class="adm-stat" href="{{ $module['url'] }}">
        <span class="adm-stat__icon"><x-icon :name="$module['icon']" size="22" /></span>
        <span>
          <span class="adm-stat__num" data-stat="content-{{ $module['slug'] }}">{{ $module['count'] }}</span>
          <span class="adm-stat__label">{{ $module['label'] }}</span>
          <span class="adm-stat__meta">@if ($module['updated'])Updated @include('admin.partials.when', ['at' => $module['updated']])@else No entries yet @endif</span>
        </span>
      </a>
    @endforeach
  </div>

  <div class="adm-dash__row adm-dash__row--wide">
    <section class="adm-card" aria-labelledby="dash-sections-title">
      <h2 class="adm-card__title" id="dash-sections-title">All content sections</h2>
      <div class="adm-table-wrap adm-dash__table">
        <table class="adm-table" data-content-table>
          <caption class="adm-sr">Number of items and last update for each content section</caption>
          <thead>
            <tr><th scope="col">Section</th><th scope="col">Items</th><th scope="col">Last updated</th><th scope="col"><span class="adm-sr">Actions</span></th></tr>
          </thead>
          @foreach (collect($content)->groupBy('group') as $group => $rows)
            <tbody>
              <tr class="adm-dash__group"><th scope="colgroup" colspan="4">{{ $group }}</th></tr>
              @foreach ($rows as $row)
                <tr data-module="{{ $row['slug'] }}">
                  <th scope="row"><a class="adm-table__title" href="{{ $row['url'] }}">{{ $row['label'] }}</a></th>
                  <td>
                    <span class="adm-meter">
                      <span class="adm-meter__num">{{ $row['count'] }}</span>
                      <span class="adm-meter__track" aria-hidden="true"><span class="adm-meter__fill" style="--v: {{ round($row['count'] / $contentMax, 4) }}"></span></span>
                    </span>
                  </td>
                  <td class="adm-nowrap">@include('admin.partials.when', ['at' => $row['updated']])</td>
                  <td>
                    @if ($row['create'])
                      <div class="adm-table__actions"><a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ $row['create'] }}"><x-icon name="plus" size="16" /> Add<span class="adm-sr"> {{ Str::after($row['createLabel'], 'Add ') }}</span></a></div>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          @endforeach
        </table>
      </div>
    </section>

    <div class="adm-dash__side">
      <section class="adm-card" aria-labelledby="dash-recent-title">
        <h2 class="adm-card__title" id="dash-recent-title">Recently updated</h2>
        @if ($recent === [])
          <p class="adm-empty">Nothing has been saved yet.</p>
        @else
          <ul class="adm-dash__list" data-recent>
            @foreach ($recent as $item)
              <li>
                <a class="adm-dash__item" href="{{ $item['url'] }}">
                  <span class="adm-quick__icon"><x-icon :name="$item['icon']" size="16" /></span>
                  <span class="adm-dash__item-main">
                    <span class="adm-dash__item-title">{{ Str::limit($item['title'], 55) }}</span>
                    <span class="adm-dash__item-meta">{{ $item['where'] }} · {{ $item['added'] ? 'added' : 'edited' }} @include('admin.partials.when', ['at' => $item['at']])</span>
                  </span>
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </section>

      <section class="adm-card" aria-labelledby="dash-settings-title">
        <h2 class="adm-card__title" id="dash-settings-title">Page text & settings</h2>
        <ul class="adm-dash__list" data-settings>
          @foreach ($settings as $row)
            <li>
              <a class="adm-dash__item" href="{{ $row['url'] }}">
                <span class="adm-quick__icon"><x-icon :name="$row['icon']" size="16" /></span>
                <span class="adm-dash__item-main">
                  <span class="adm-dash__item-title">{{ $row['label'] }}</span>
                  <span class="adm-dash__item-meta">{{ $row['note'] ? $row['note'].' · ' : '' }}saved @include('admin.partials.when', ['at' => $row['updated'], 'never' => 'never'])</span>
                </span>
              </a>
            </li>
          @endforeach
        </ul>
      </section>
    </div>
  </div>
@endsection
