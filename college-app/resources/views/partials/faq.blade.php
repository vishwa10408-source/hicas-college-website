{{--
    Frequently asked questions (used on Home and Programme).
    Uses native <details>/<summary>, so it opens and closes without JavaScript.
    Answers avoid unconfirmed facts and point to the official source instead.
    Questions and answers: config('pages.faq'), edited in the admin panel (Page text & banners).
--}}
@php $faq = \App\Support\PageContent::for('faq'); @endphp
<div class="faq">
  @foreach ($faq->get('items', []) as $item)
    <details>
      <summary>{{ $faq->format($item['question'] ?? '') }} <x-icon name="chevron-down" /></summary>
      <div class="faq__answer">
        <p>{{ $faq->format($item['answer'] ?? '') }}</p>
      </div>
    </details>
  @endforeach
</div>
