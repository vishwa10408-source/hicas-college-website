{{--
    News & resources: announcements, newsletters, downloads, learning resources and FAQ.
    Announcements, newsletters, downloads and resources: their own modules in the admin panel
    (config/news.php shape). All other wording and the notice-board photo: config('pages.news'),
    edited in the admin panel (Page text & banners). Links are route names (with #anchor) or
    full URLs, turned into addresses by App\Support\SiteLink / PageContent.
--}}
@extends('layouts.public')


@php
    use App\Support\PageContent;
    use App\Support\SiteLink;
    use Illuminate\Support\Carbon;

    $dept = config('department');
    $news = config('news');
    $announcements = collect($news['announcements'])->sortByDesc('date')->values();
    $downloads = collect($news['downloads'])->filter(fn ($doc) => filled($doc['url']));   // only real files / links
    $newsletters = collect($news['newsletters']);

    $page = PageContent::for('news', [
        'announcement_count' => $announcements->count(),
        'download_count' => $downloads->count(),
        'resource_count' => count($news['resources']),
    ]);
    $sections = ['announcements' => 'announcements', 'newsletters' => 'newsletters', 'downloads' => 'downloads', 'resources' => 'resources', 'links' => 'links', 'faq' => 'faq'];
@endphp

@section('title', $page->plain('meta.title'))
@section('description', $page->plain('meta.description'))

@section('content')
  @include('partials.page-hero', $page->hero())

  <nav class="subnav" aria-label="Sections of this page">
    <div class="container">
      <ul>
        @foreach ($sections as $key => $id)
          @continue($key === 'newsletters' && $newsletters->isEmpty())
          <li><a href="#{{ $id }}">{{ $page->t('subnav.'.$key) }}</a></li>
        @endforeach
      </ul>
    </div>
  </nav>

  {{-- Announcements ---------------------------------------------------------------}}
  <section class="section" id="announcements" aria-labelledby="announcements-title">
    <div class="container board">
      <div>
        <p class="section-label">{{ $page->t('announcements.label') }}</p>
        <h2 id="announcements-title">{{ $page->t('announcements.title') }}</h2>
        <p class="lede">{{ $page->t('announcements.lede') }}</p>
        <ul class="notice-list notice-list--spaced">
          @foreach ($announcements as $notice)
            @include('partials.notice', ['notice' => $notice])
          @endforeach
        </ul>
      </div>

      <aside>
        <article class="spotlight">
          <div class="spotlight__media">
            <img src="{{ asset($page->get('notice_board.image')) }}" alt="{{ $page->plain('notice_board.alt') }}" loading="lazy">
          </div>
          <div class="spotlight__body">
            <span class="status-pill is-past">{{ $page->t('notice_board.badge') }}</span>
            <h3>{{ $page->t('notice_board.title') }}</h3>
            <p>{{ $page->t('notice_board.text') }}</p>
            <ul class="meta-list">
              @foreach ($page->get('notice_board.contacts', []) as $contact)
                <li><x-icon :name="$contact['icon']" size="16" /> <span>{{ $page->format($contact['text']) }}</span></li>
              @endforeach
            </ul>
            <a class="btn btn--primary btn--sm" href="{{ route('events') }}">{{ $page->t('notice_board.button') }} <x-icon name="arrow-right" size="16" /></a>
          </div>
        </article>
      </aside>
    </div>
  </section>

  {{-- Newsletters: shown once an issue is added in the Newsletters module ------------------}}
  @if ($newsletters->isNotEmpty())
  <section class="section section--cream" id="newsletters" aria-labelledby="newsletters-title">
    <div class="container split">
      <div class="prose">
        <p class="section-label">{{ $page->t('newsletters.label') }}</p>
        <h2 id="newsletters-title">{{ $page->t('newsletters.title') }}</h2>
        <p class="lede">{{ $page->t('newsletters.lede') }}</p>
        <ul class="check-list">
          @foreach ($page->get('newsletters.points', []) as $point)
            <li><span class="check-list__icon"><x-icon name="check" size="16" /></span><div><strong>{{ $page->format($point['title']) }}</strong>{{ $page->format($point['text']) }}</div></li>
          @endforeach
        </ul>
      </div>
      <ul class="doc-list">
        @foreach ($newsletters as $issue)
          <li class="doc">
            <span class="doc__icon"><x-icon name="newspaper" /></span>
            <div><strong>{{ $issue['title'] }}</strong>@if (filled($issue['date'] ?? null))<span>{{ Carbon::parse($issue['date'])->format('F Y') }}</span>@endif</div>
            <a class="text-link" href="{{ SiteLink::href($issue['url']) }}" target="_blank" rel="noopener">{{ $page->t('newsletters.read_text') }} <x-icon name="arrow-up-right" size="15" /></a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>
  @endif

  {{-- Downloads -----------------------------------------------------------------------}}
  <section @class(['section', 'section--cream' => $newsletters->isEmpty()]) id="downloads" aria-labelledby="downloads-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('downloads.label') }}</p>
        <h2 id="downloads-title">{{ $page->t('downloads.title') }}</h2>
        <p class="lede">{{ $page->t('downloads.lede') }}</p>
      </div>
      <ul @class(['doc-list', 'doc-list--3' => $downloads->count() % 3 === 0, 'doc-list--2' => $downloads->count() % 3 !== 0])>
        @foreach ($downloads as $doc)
          <li class="doc">
            <span class="doc__icon"><x-icon :name="$doc['icon']" /></span>
            <div><strong>{{ $doc['title'] }}</strong><span>{{ $doc['meta'] }}</span></div>
            @if (SiteLink::isExternal($doc['url']))
              <a class="text-link" href="{{ $doc['url'] }}" target="_blank" rel="noopener">{{ $page->t('downloads.open_text') }} <x-icon name="arrow-up-right" size="15" /></a>
            @else
              <a class="text-link" href="{{ SiteLink::href($doc['url']) }}">{{ $page->t('downloads.view_text') }} <x-icon name="arrow-right" size="15" /></a>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Academic resources -------------------------------------------------------------------}}
  <section class="section section--mint" id="resources" aria-labelledby="resources-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('resources.label') }}</p>
        <h2 id="resources-title">{{ $page->t('resources.title') }}</h2>
        <p class="lede">{{ $page->t('resources.lede') }}</p>
      </div>
      <div class="grid grid--3">
        @foreach ($news['resources'] as $resource)
          <a class="card card--hover" href="{{ $resource['url'] }}" target="_blank" rel="noopener">
            <span class="card__icon"><x-icon :name="$resource['icon']" size="22" /></span>
            <h3>{{ $resource['title'] }} <x-icon name="arrow-up-right" size="16" class="inline-icon" /></h3>
            <p>{{ $resource['text'] }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Important links ------------------------------------------------------------------------}}
  <section class="section" id="links" aria-labelledby="links-title">
    <div class="container">
      <div class="section-head">
        <p class="section-label">{{ $page->t('quick_links.label') }}</p>
        <h2 id="links-title">{{ $page->t('quick_links.title') }}</h2>
      </div>
      <ul class="quick-grid">
        @foreach ($page->get('quick_links.items', []) as $item)
          @php $href = PageContent::href($page->plainText($item['link'] ?? '')); $ext = SiteLink::isExternal($page->plainText($item['link'] ?? '')); @endphp
          @continue(! $href)
          <li><a class="quick-link" href="{{ $href }}" @if ($ext) target="_blank" rel="noopener" @endif><span class="card__icon"><x-icon :name="$item['icon']" size="22" /></span><span><strong>{{ $page->format($item['title']) }}</strong><small>{{ $page->format($item['text']) }}</small></span><x-icon :name="$ext ? 'arrow-up-right' : 'arrow-right'" size="18" /></a></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- FAQ ------------------------------------------------------------------------------------}}
  <section class="section section--sky" id="faq" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head section-head--center">
        <p class="section-label">{{ $page->t('faq.label') }}</p>
        <h2 id="faq-title">{{ $page->t('faq.title') }}</h2>
      </div>
      <div class="faq">
        @foreach ($page->get('faq.items', []) as $item)
          <details>
            <summary>{{ $page->format($item['question']) }} <x-icon name="chevron-down" /></summary>
            <div class="faq__answer"><p>{{ $page->format($item['answer']) }}</p></div>
          </details>
        @endforeach
      </div>
    </div>
  </section>
@endsection
