{{--
    One announcement in a .notice-list (home "News & Events" and the News page).
    Calendar-style date (month strip, day, year), then tag, title and text; the whole row is clickable.
    Usage: @include('partials.notice', ['notice' => $notice])   - $notice from config/news.php
--}}
@php $noticeDate = \Illuminate\Support\Carbon::parse($notice['date']); @endphp
<li class="notice">
  <time class="notice__date" datetime="{{ $noticeDate->toDateString() }}">
    <span class="notice__month">{{ $noticeDate->format('M') }}</span>
    <strong>{{ $noticeDate->format('d') }}</strong>
    <span class="notice__year">{{ $noticeDate->format('Y') }}</span>
  </time>
  <div class="notice__body">
    <p class="notice__tag">{{ $notice['tag'] }}</p>
    <p class="notice__title"><a href="{{ \App\Support\SiteLink::href($notice['link']) }}">{{ $notice['title'] }}</a></p>
    <p>{{ $notice['text'] }}</p>
  </div>
  <span class="notice__go" aria-hidden="true"><x-icon name="chevron-right" size="18" /></span>
</li>
