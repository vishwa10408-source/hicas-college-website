{{-- Site footer, shared by every page. Contact details come from config/department.php. --}}
@php $dept = config('department'); @endphp
<footer class="site-footer">
  <div class="container">
    <div class="site-footer__grid">
      <div class="site-footer__about">
        <a class="site-footer__brand" href="{{ route('home') }}">
          <img src="{{ asset('assets/images/logo-light.png') }}" alt="Hindusthan Educational Institutions" width="720" height="147" loading="lazy">
        </a>
        <p class="site-footer__dept">{{ $dept['name'] }}</p>
        <p>
          Established in {{ $dept['department_founded'] }}, the department offers the {{ $dept['programme'] }} and {{ $dept['pg_programme'] }}
          programmes at {{ $dept['college'] }}, {{ $dept['city'] }}, and hosts the SPYDER national-level technical symposium.
        </p>
        <ul class="social" aria-label="Hindusthan Educational Institutions on social media">
          <li><a href="{{ $dept['links']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram" size="18" /></a></li>
          <li><a href="{{ $dept['links']['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><x-icon name="linkedin" size="18" /></a></li>
          <li><a href="{{ $dept['links']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><x-icon name="youtube" size="18" /></a></li>
        </ul>
      </div>

      <nav class="site-footer__col" aria-label="Department">
        <h2>Department</h2>
        <ul>
          <li><a href="{{ route('about') }}">About the department</a></li>
          <li><a href="{{ route('programme') }}">Academics &amp; curriculum</a></li>
          <li><a href="{{ route('faculty') }}">Faculty</a></li>
          <li><a href="{{ route('facilities') }}">Labs &amp; facilities</a></li>
          <li><a href="{{ route('careers') }}">Placements &amp; careers</a></li>
          <li><a href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">Apply online <x-icon name="arrow-up-right" size="13" /></a></li>
        </ul>
      </nav>

      <nav class="site-footer__col" aria-label="Students and events">
        <h2>Students &amp; Events</h2>
        <ul>
          <li><a href="{{ route('spyder') }}">SPYDER symposium</a></li>
          <li><a href="{{ route('hilaricas') }}">HiLARICAS cultural fest</a></li>
          <li><a href="{{ route('events') }}">Events &amp; activities</a></li>
          <li><a href="{{ route('achievements') }}">Achievements</a></li>
          <li><a href="{{ route('gallery') }}">Photo gallery</a></li>
          <li><a href="{{ route('student-life') }}">Student Corner</a></li>
          <li><a href="{{ route('news') }}">News &amp; resources</a></li>
          <li><a href="{{ $dept['links']['spyder'] }}" target="_blank" rel="noopener">itspyder.in <x-icon name="arrow-up-right" size="13" /></a></li>
        </ul>
      </nav>

      <div class="site-footer__col">
        <h2>Contact</h2>
        <ul class="site-footer__contact">
          <li><x-icon name="map-pin" size="16" /> <span>{{ $dept['college'] }} (Autonomous),<br>{{ $dept['contact']['address'] }} - {{ $dept['contact']['postcode'] }}</span></li>
          <li><x-icon name="phone" size="16" /> <a href="tel:{{ preg_replace('/[^+\d]/', '', $dept['contact']['phone']) }}">{{ $dept['contact']['phone'] }}</a></li>
          <li><x-icon name="mail" size="16" /> <a href="mailto:{{ $dept['contact']['email'] }}">{{ $dept['contact']['email'] }}</a></li>
          <li><x-icon name="sparkles" size="16" /> <a href="mailto:{{ $dept['contact']['spyder_email'] }}">{{ $dept['contact']['spyder_email'] }}</a></li>
        </ul>
        <a class="site-footer__more" href="{{ route('contact') }}">All contact details <x-icon name="arrow-right" size="15" /></a>
      </div>
    </div>

    <div class="site-footer__bottom">
      <p>&copy; {{ now()->year }} {{ $dept['college'] }}. {{ $dept['name'] }}.</p>
      <a href="{{ $dept['links']['college'] }}" target="_blank" rel="noopener">hicas.ac.in <x-icon name="arrow-up-right" size="13" /></a>
    </div>
  </div>
</footer>
