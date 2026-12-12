{{--
    Full-screen photo viewer (lightbox), shared by the Gallery, HiLARICAS and SPYDER pages.
    Opened by public/js/photo-viewer.js for any link with data-gx-open; it only moves through
    the photos of the same album ([data-gx-album]) or grid ([data-gx-grid]).
    Usage: @include('partials.photo-viewer') once per page, and load js/photo-viewer.js.
    Placed inside .hx-page / .sp-page it takes that page's accent colour.
--}}
  <dialog class="gx-viewer" data-gx-viewer aria-label="Photo viewer">
    <div class="gx-viewer__ambient" aria-hidden="true"><img alt=""></div>
    <div class="gx-viewer__top">
      <p class="gx-viewer__count"><span data-gx-label></span> <b data-gx-count></b></p>
      <div class="gx-viewer__tools">
        <button type="button" class="gx-viewer__btn" data-gx-fullscreen aria-label="Full screen" hidden><x-icon name="maximize" size="18" /></button>
        <button type="button" class="gx-viewer__btn" data-gx-close aria-label="Close viewer"><x-icon name="x" size="20" /></button>
      </div>
    </div>
    <div class="gx-viewer__stage" data-gx-stage>
      <img class="gx-viewer__img" data-gx-img alt="">
      <span class="gx-viewer__spinner" aria-hidden="true"></span>
      <button type="button" class="gx-viewer__nav gx-viewer__nav--prev" data-gx-prev aria-label="Previous photo"><x-icon name="chevron-left" size="26" /></button>
      <button type="button" class="gx-viewer__nav gx-viewer__nav--next" data-gx-next aria-label="Next photo"><x-icon name="chevron-right" size="26" /></button>
    </div>
    <div class="gx-viewer__bottom">
      <div class="gx-viewer__caption" aria-live="polite">
        <p class="gx-viewer__title" data-gx-title></p>
        <p class="gx-viewer__meta" data-gx-meta></p>
      </div>
      <div class="gx-viewer__strip" data-gx-strip></div>
    </div>
  </dialog>
