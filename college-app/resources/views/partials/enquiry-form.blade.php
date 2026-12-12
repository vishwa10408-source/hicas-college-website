{{--
    Contact page enquiry form (M4). Sent to App\Http\Controllers\Public\EnquiryController,
    which validates it again on the server and saves it for the admin inbox.
    Wording: config('pages.contact.enquiry'), edited in the admin panel (Page text & banners > Contact).
    Browser checks: required / type / pattern / length attributes; public/js/enquiry.js stops a
    second click while sending. Spam checks: the hidden "website" field and the encrypted "started" time.

    Usage: @include('partials.enquiry-form', ['page' => $page])
--}}
@php
    $field = fn (string $name) => $errors->has($name) ? ['aria-invalid' => 'true', 'aria-describedby' => 'enq-'.$name.'-error'] : [];
    $attrs = fn (string $name) => new \Illuminate\Support\HtmlString(collect($field($name))->map(fn ($v, $k) => $k.'="'.e($v).'"')->implode(' '));
@endphp
<div class="enquiry-card" id="enquiry-form">
  <h3 class="enquiry-card__title"><x-icon name="mail" size="22" /> {{ $page->t('enquiry.form_title') }}</h3>

  @if (session('enquiry_sent'))
    <div class="enquiry-alert enquiry-alert--ok" role="status" tabindex="-1" data-enquiry-focus>
      <x-icon name="check" size="20" /> <p>{{ session('enquiry_sent') }}</p>
    </div>
  @endif
  @if (session('enquiry_error'))
    <div class="enquiry-alert enquiry-alert--error" role="alert" tabindex="-1" data-enquiry-focus>
      <x-icon name="alert-circle" size="20" /> <p>{{ session('enquiry_error') }}</p>
    </div>
  @elseif ($errors->any())
    <div class="enquiry-alert enquiry-alert--error" role="alert" tabindex="-1" data-enquiry-focus>
      <x-icon name="alert-circle" size="20" /> <p>{{ $page->t('enquiry.errors_title') }}</p>
    </div>
  @endif

  <form class="enquiry-form" method="POST" action="{{ route('contact.enquiry') }}" data-enquiry-form>
    @csrf
    <input type="hidden" name="started" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
    {{-- honeypot: hidden from people (and screen readers); bots that fill it are ignored --}}
    <div class="enquiry-form__trap" aria-hidden="true">
      <label for="enq-website">Website</label>
      <input id="enq-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
    </div>

    <p class="enquiry-form__note">{{ $page->t('enquiry.required_note') }}</p>

    <div class="enquiry-form__row">
      <div @class(['enquiry-field', 'has-error' => $errors->has('name')])>
        <label for="enq-name">{{ $page->t('enquiry.name_label') }} <span aria-hidden="true">*</span></label>
        <input id="enq-name" type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" pattern="[\p{L}\p{M} .'\-]+" title="Letters, spaces, dots, apostrophes and hyphens only" autocomplete="name" {{ $attrs('name') }}>
        @error('name')<p class="enquiry-field__error" id="enq-name-error">{{ $message }}</p>@enderror
      </div>
      <div @class(['enquiry-field', 'has-error' => $errors->has('email')])>
        <label for="enq-email">{{ $page->t('enquiry.email_label') }} <span aria-hidden="true">*</span></label>
        <input id="enq-email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email" inputmode="email" {{ $attrs('email') }}>
        @error('email')<p class="enquiry-field__error" id="enq-email-error">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="enquiry-form__row">
      <div @class(['enquiry-field', 'has-error' => $errors->has('phone')])>
        <label for="enq-phone">{{ $page->t('enquiry.phone_label') }} <span class="enquiry-field__optional">({{ $page->t('enquiry.optional') }})</span></label>
        <input id="enq-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="20" pattern="\+?[0-9][0-9 \(\)\-]{5,18}[0-9]" title="Digits, spaces, + ( ) and - only, e.g. +91 98765 43210" autocomplete="tel" inputmode="tel" {{ $attrs('phone') }}>
        @error('phone')<p class="enquiry-field__error" id="enq-phone-error">{{ $message }}</p>@enderror
      </div>
      <div @class(['enquiry-field', 'has-error' => $errors->has('subject')])>
        <label for="enq-subject">{{ $page->t('enquiry.subject_label') }} <span aria-hidden="true">*</span></label>
        <input id="enq-subject" type="text" name="subject" value="{{ old('subject') }}" required minlength="3" maxlength="150" {{ $attrs('subject') }}>
        @error('subject')<p class="enquiry-field__error" id="enq-subject-error">{{ $message }}</p>@enderror
      </div>
    </div>

    <div @class(['enquiry-field', 'has-error' => $errors->has('message')])>
      <label for="enq-message">{{ $page->t('enquiry.message_label') }} <span aria-hidden="true">*</span></label>
      <textarea id="enq-message" name="message" rows="6" required minlength="10" maxlength="3000" data-enquiry-count {{ $attrs('message') }}>{{ old('message') }}</textarea>
      <p class="enquiry-field__count" aria-live="polite" data-enquiry-counter hidden></p>
      @error('message')<p class="enquiry-field__error" id="enq-message-error">{{ $message }}</p>@enderror
    </div>
    @error('started')<p class="enquiry-field__error">{{ $message }}</p>@enderror

    <div class="enquiry-form__foot">
      <p class="enquiry-form__privacy"><x-icon name="shield" size="16" /> {{ $page->t('enquiry.privacy') }}</p>
      <button type="submit" class="btn btn--primary" data-sending="{{ $page->plain('enquiry.sending') }}">
        <span data-enquiry-label>{{ $page->t('enquiry.button') }}</span> <x-icon name="arrow-right" size="18" />
      </button>
    </div>
  </form>
</div>
