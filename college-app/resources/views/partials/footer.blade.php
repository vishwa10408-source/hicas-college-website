{{-- Site footer, shared by every page. Contact details come from config/department.php;
     all wording and links: Page text & banners > Header, footer & shared text (config('pages.site')). --}}
@php
    $dept = config('department');
    $site = \App\Support\PageContent::for('site');
@endphp
<footer class="site-footer">
  <div class="container">
    <div class="site-footer__grid">
      <div class="site-footer__about">
        <a class="site-footer__brand" href="{{ route('home') }}">
          <img src="{{ asset('assets/images/logo-light.png') }}" alt="{{ $site->plain('footer.logo_alt') }}" width="720" height="147" loading="lazy">
        </a>
        <p class="site-footer__dept">{{ $dept['name'] }}</p>
        <p>{{ $site->t('footer.about') }}</p>
        <ul class="social" aria-label="Hindusthan Educational Institutions on social media">
          <li><a href="{{ $dept['links']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram" size="18" /></a></li>
          <li><a href="{{ $dept['links']['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><x-icon name="linkedin" size="18" /></a></li>
          <li><a href="{{ $dept['links']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><x-icon name="youtube" size="18" /></a></li>
        </ul>
      </div>

      <nav class="site-footer__col" aria-label="Department">
        <h2>{{ $site->t('footer.department_heading') }}</h2>
        <ul>
          @foreach ($site->get('footer.department_links', []) as $item)
            @include('partials.footer-link', ['item' => $item])
          @endforeach
        </ul>
      </nav>

      <nav class="site-footer__col" aria-label="Students and events">
        <h2>{{ $site->t('footer.students_heading') }}</h2>
        <ul>
          @foreach ($site->get('footer.students_links', []) as $item)
            @include('partials.footer-link', ['item' => $item])
          @endforeach
        </ul>
      </nav>

      <div class="site-footer__col">
        <h2>{{ $site->t('footer.contact_heading') }}</h2>
        <ul class="site-footer__contact">
          <li><x-icon name="map-pin" size="16" /> <span>{!! collect(preg_split('/\R/', (string) $site->get('footer.address')))->map(fn ($line) => $site->format($line)->toHtml())->implode('<br>') !!}</span></li>
          <li><x-icon name="phone" size="16" /> <a href="tel:{{ preg_replace('/[^+\d]/', '', $dept['contact']['phone']) }}">{{ $dept['contact']['phone'] }}</a></li>
          <li><x-icon name="mail" size="16" /> <a href="mailto:{{ $dept['contact']['email'] }}">{{ $dept['contact']['email'] }}</a></li>
          <li><x-icon name="sparkles" size="16" /> <a href="mailto:{{ $dept['contact']['spyder_email'] }}">{{ $dept['contact']['spyder_email'] }}</a></li>
        </ul>
        <a class="site-footer__more" href="{{ route('contact') }}">{{ $site->t('footer.contact_link_text') }} <x-icon name="arrow-right" size="15" /></a>
      </div>
    </div>

    <div class="site-footer__bottom">
      <p>{{ $site->t('footer.copyright') }}</p>
      <a href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">{{ $site->t('footer.college_link_text') }} <x-icon name="arrow-up-right" size="13" /></a>
    </div>
  </div>
</footer>
