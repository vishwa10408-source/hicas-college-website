{{--
    Form for single values: settings pages (App\Admin\Settings) and page text (App\Admin\PageEditor).
    $fields, $values (field name => stored value), $sections (field name => heading), $action,
    $title, $description, $publicUrl, $back, $tokens (placeholders the text may use).
--}}
@extends('layouts.admin')

@section('title', $title)

@section('actions')
  @if ($back)
    <a class="adm-btn adm-btn--ghost" href="{{ $back }}"><x-icon name="arrow-left" size="18" /> All pages</a>
  @endif
  @if ($publicUrl)
    <a class="adm-btn adm-btn--ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener"><x-icon name="eye" size="18" /> View on website</a>
  @endif
@endsection

@section('content')
  @if ($description)
    <p class="adm-lede">{{ $description }}</p>
  @endif

  @if ($tokens)
    <details class="adm-card adm-tips">
      <summary><x-icon name="help-circle" size="18" /> Writing tips: placeholders, bold text and links</summary>
      <ul>
        <li>Words in curly brackets are filled in automatically from the other sections, so the page always shows the current value:
          @foreach ($tokens as $token)<code>{{ '{'.$token.'}' }}</code>@if (! $loop->last), @endif @endforeach.</li>
        <li><code>**bold**</code> makes text bold; <code>*highlighted*</code> uses the page's highlight style (for example the gold word in a banner title).</li>
        <li><code>[link text](events)</code> adds a link to a page of this site (or to an <code>https://</code> address).</li>
      </ul>
    </details>
  @endif

  @if ($errors->any())
    <div class="adm-alert adm-alert--error" role="alert"><x-icon name="alert-circle" size="18" /> <span>Please correct the {{ $errors->count() === 1 ? 'highlighted field' : $errors->count().' highlighted fields' }}. Nothing has been saved yet.</span></div>
  @endif

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="adm-form adm-form--content" novalidate>
    @csrf
    @method('PUT')

    <section class="adm-card">
      @foreach ($fields as $field)
        @if (isset($sections[$field->name]))
          @unless ($loop->first)
            </section><section class="adm-card">
          @endunless
          <h2 class="adm-card__title">{{ $sections[$field->name] }}</h2>
        @endif
        @include('admin.form.field', ['field' => $field, 'value' => $values[$field->name] ?? null])
      @endforeach
    </section>

    <div class="adm-form__actions adm-form__actions--sticky">
      <button type="submit" class="adm-btn adm-btn--primary"><x-icon name="check" size="18" /> Save changes</button>
      @if ($publicUrl)
        <a class="adm-btn adm-btn--ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener">View on website</a>
      @endif
    </div>
  </form>
@endsection
