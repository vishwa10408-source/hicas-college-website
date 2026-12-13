{{--
    Brand loader markup, sent with the page as the FIRST thing in <body>, so the loader is
    on screen from the browser's very first paint (before any page content can show).
    It is the exact markup that public/js/loader.js used to create (and still creates as a
    fallback), plus the backdrop layer from public/js/loader-backdrop.js. Look and animations
    come from loader.css / loader-backdrop.css, unchanged. loader.js closes it.
--}}
<div class="brand-loader" role="status" aria-live="polite" aria-label="Loading Hindusthan College website">
  <div class="brand-loader__backdrop" aria-hidden="true">
    <span class="brand-loader__dust"></span>
    <span class="brand-loader__streak"></span>
    <span class="brand-loader__streak"></span>
    <span class="brand-loader__streak"></span>
    <span class="brand-loader__word">Hindusthan</span>
  </div>
  <div class="brand-loader__content">
    <div class="brand-loader__mark">
      <span class="brand-loader__orbit" aria-hidden="true"></span>
      <img src="{{ asset('assets/images/hindusthan_logo.png') }}" alt="Hindusthan College of Arts &amp; Science">
    </div>
    <p class="brand-loader__caption">A tradition of excellence</p>
    <div class="brand-loader__progress" aria-hidden="true"><span></span></div>
    <p class="brand-loader__status">Preparing your experience<span></span></p>
  </div>
</div>
