{{-- Add / edit form of one module entry. $item is null when adding. --}}
@extends('layouts.admin')

@php
    $editing = $item !== null;
    $action = $editing
        ? route('admin.resources.update', [$resource::slug(), $item->getKey()])
        : route('admin.resources.store', $resource::slug());
    $publicUrl = $editing ? $resource::publicUrl($item) : null;
@endphp

@section('title', $editing ? 'Edit '.$resource::singular() : 'Add '.$resource::singular())

@section('actions')
  <a class="adm-btn adm-btn--ghost" href="{{ route('admin.resources.index', $resource::slug()) }}"><x-icon name="arrow-left" size="18" /> {{ $resource::label() }}</a>
  @if ($publicUrl)
    <a class="adm-btn adm-btn--ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener"><x-icon name="eye" size="18" /> View on website</a>
  @endif
@endsection

@section('content')
  @if ($editing)
    <p class="adm-lede">Editing <strong>{{ $resource::title($item) }}</strong>. Changes show on the website as soon as they are saved.</p>
  @elseif ($resource::description())
    <p class="adm-lede">{{ $resource::description() }}</p>
  @endif

  @if ($errors->any())
    <div class="adm-alert adm-alert--error" role="alert"><x-icon name="alert-circle" size="18" /> <span>Please correct the {{ $errors->count() === 1 ? 'highlighted field' : $errors->count().' highlighted fields' }}. Nothing has been saved yet.</span></div>
  @endif

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="adm-form adm-form--content" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="adm-card adm-form">
      <div class="adm-form-grid">
        @foreach ($resource::allFields() as $field)
          <div @class(['adm-form-grid__wide' => $field->wide || in_array($field->type, ['image', 'imagepair', 'repeater'], true)])>
            @include('admin.form.field', ['field' => $field, 'value' => $values[$field->name] ?? ($resource::defaults()[$field->name] ?? null)])
          </div>
        @endforeach
      </div>
    </section>

    <div class="adm-form__actions adm-form__actions--sticky">
      <button type="submit" class="adm-btn adm-btn--primary"><x-icon name="check" size="18" /> {{ $editing ? 'Save changes' : 'Add '.$resource::singular() }}</button>
      @if (! $editing && $resource::canCreate())
        <button type="submit" name="_after" value="new" class="adm-btn adm-btn--ghost">Save and add another</button>
      @endif
      <a class="adm-btn adm-btn--ghost" href="{{ route('admin.resources.index', $resource::slug()) }}">Cancel</a>
    </div>
  </form>
@endsection
