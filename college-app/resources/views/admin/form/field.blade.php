{{--
    One admin form input (any App\Admin\Field type).
    @include('admin.form.field', ['field' => $field, 'value' => $storedValue])
    Inside a repeater item: also 'prefix' => 'items[2]' (HTML name) and 'dot' => 'items.2' (validation key).
    Everything typed by admins is escaped with {{ }} when it is shown again.
--}}
@php
    use App\Support\Icons;

    $prefix ??= null;
    $dot ??= null;
    $base = $field->key();                                  // a.b.c -> a__b__c
    $name = $field->input($prefix);
    $sibling = fn (string $suffix) => $prefix === null ? $base.$suffix : $prefix.'['.$base.$suffix.']';   // name_upload, name_current ...
    $key = $dot === null ? $base : $dot.'.'.$base;          // for old() and $errors
    $id = 'f-'.preg_replace('/[^A-Za-z0-9_-]/', '-', $key);
    $old = old($key);
    $shown = $old ?? (in_array($field->type, ['lines', 'rows'], true) ? $field->displayText($value) : $value);
    $error = $errors->first($key) ?: $errors->first($key.'_upload') ?: $errors->first($key.'_current');
    $helpId = $field->help ? $id.'-help' : null;
    $isImage = in_array($field->type, ['image', 'imagepair'], true);
    $current = $field->type === 'imagepair' ? ($value['sm'] ?? null) : ($isImage ? (old($key.'_current') ?? $value) : null);
@endphp

@if ($field->type === 'repeater')
  @php
      $items = is_array($old) ? $old : (is_array($value) ? array_values($value) : []);
      if (! $field->fixed && ! is_array($old)) {
          $items[] = [];                                    // an empty item to add a new one
      }
  @endphp
  <fieldset class="adm-repeater" id="{{ $id }}">
    <legend>{{ $field->label }}</legend>
    @if ($field->help)<p class="adm-field__help">{{ $field->help }}</p>@endif
    @if ($error)<p class="adm-field__error">{{ $error }}</p>@endif
    @foreach ($items as $i => $item)
      @php $isNew = ! $field->fixed && $loop->last && ! is_array($old); @endphp
      <div @class(['adm-repeater__item', 'adm-repeater__item--new' => $isNew])>
        <p class="adm-repeater__title">{{ $isNew ? 'Add a new item' : 'Item '.($loop->iteration) }}</p>
        <div class="adm-form-row">
          @foreach ($field->fields as $sub)
            <div @class(['adm-repeater__cell', 'adm-repeater__cell--wide' => $sub->wide || in_array($sub->type, ['image', 'imagepair'], true)])>
              @include('admin.form.field', ['field' => $sub, 'value' => is_array($item) ? ($item[$sub->name] ?? null) : null, 'prefix' => $name.'['.$i.']', 'dot' => $key.'.'.$i])
            </div>
          @endforeach
        </div>
        @if (! $field->fixed && ! $isNew)
          <label class="adm-check adm-repeater__remove"><input type="checkbox" name="{{ $name }}[{{ $i }}][_delete]" value="1" @checked(! empty($item['_delete']))> Remove this item</label>
        @endif
      </div>
    @endforeach
  </fieldset>
@else
  <div @class(['adm-field', 'has-error' => $error])>
    <label for="{{ $id }}">{{ $field->label }}@if ($field->required && ! $isImage) <span class="adm-req" aria-hidden="true">*</span>@endif</label>

    @switch($field->type)
      @case('textarea')
      @case('lines')
      @case('rows')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field->type === 'textarea' ? 4 : max(3, min(12, substr_count((string) $shown, "\n") + 2)) }}"
                  @if ($field->type === 'textarea') maxlength="{{ $field->max }}" @endif
                  @if ($helpId) aria-describedby="{{ $helpId }}" @endif @required($field->required)>{{ $shown }}</textarea>
        @if ($field->type === 'rows')
          <p class="adm-field__help">One entry per line; separate the parts with " | " in this order: {{ implode(' | ', array_map(fn ($c) => explode(':', $c)[0], $field->columns)) }}.</p>
        @endif
        @break

      @case('select')
        <select id="{{ $id }}" name="{{ $name }}" @required($field->required) @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
          @if (! $field->required || blank($shown))<option value="">{{ $field->required ? '(choose)' : '(none)' }}</option>@endif
          @foreach ($field->options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $shown === (string) $optionValue)>{{ $optionLabel }}</option>
          @endforeach
        </select>
        @break

      @case('icon')
        <div class="adm-icon-pick">
          <span class="adm-icon-pick__preview" aria-hidden="true">@if (Icons::exists((string) $shown))<x-icon :name="$shown" size="22" />@endif</span>
          <select id="{{ $id }}" name="{{ $name }}" @required($field->required)>
            @if (! $field->required || blank($shown))<option value="">{{ $field->required ? '(choose)' : '(none)' }}</option>@endif
            @foreach (Icons::names() as $icon)
              <option value="{{ $icon }}" @selected($shown === $icon)>{{ $icon }}</option>
            @endforeach
          </select>
        </div>
        @break

      @case('image')
      @case('imagepair')
        <div @class(['adm-preview', 'adm-preview--contain' => str_contains((string) $current, 'logo') || str_ends_with((string) $current, '.png')])>
          <img id="{{ $id }}-preview" src="{{ $current ? asset($current) : '' }}" alt="Current {{ strtolower($field->label) }}" @if (! $current) hidden @endif>
          <div class="adm-preview__controls">
            <input id="{{ $id }}" type="file" name="{{ $sibling('_upload') }}"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-preview="{{ $id }}-preview"
                   @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
            @if ($field->type === 'image' && $current)
              <input type="hidden" name="{{ $sibling('_current') }}" value="{{ $current }}">
            @endif
            @if ($current && ! $field->required)
              <label class="adm-check"><input type="checkbox" name="{{ $sibling('_remove') }}" value="1" @checked(old($key.'_remove'))> Remove this picture</label>
            @endif
            @if (! $current)<p class="adm-field__help">No picture yet.@if ($field->required) A picture is required.@endif</p>@endif
          </div>
        </div>
        @break

      @default
        @php
            $inputType = match ($field->type) { 'email' => 'email', 'number' => 'number', 'date' => 'date', 'url' => $field->acceptsFile ? 'text' : 'url', default => 'text' };
        @endphp
        <input id="{{ $id }}" type="{{ $inputType }}" name="{{ $name }}" value="{{ is_scalar($shown) ? $shown : '' }}"
               @if ($inputType === 'number') min="0" step="1" @else maxlength="{{ $field->max }}" @endif
               @if ($helpId) aria-describedby="{{ $helpId }}" @endif @required($field->required)>
        @if ($field->acceptsFile)
          <label class="adm-upload-alt">or upload a document (PDF or Word, up to 10 MB):
            <input type="file" name="{{ $sibling('_upload') }}" accept=".pdf,.doc,.docx">
          </label>
        @endif
    @endswitch

    @if ($field->help)<p class="adm-field__help" id="{{ $helpId }}">{{ $field->help }}</p>@endif
    @if ($error)<p class="adm-field__error">{{ $error }}</p>@endif
  </div>
@endif
