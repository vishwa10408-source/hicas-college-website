<?php

namespace App\Admin;

use App\Rules\SiteLinkRule;
use App\Support\Icons;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * One input in an admin form: what it is called, what type it is, how it is
 * validated, and how the submitted value is turned into the stored value.
 *
 * Types:
 *  text, textarea, email, number, date (YYYY-MM-DD), url (https://...),
 *  anchor (#section or https://...), link (page name or https://, see SiteLinkRule),
 *  select (fixed options), icon (one of the site icons),
 *  lines (a list of strings, one per line), rows (a list of records, one per line,
 *  columns separated by " | "), image (one picture: upload / keep / remove),
 *  imagepair (a photo stored in two sizes: image_sm, image_lg, image_w, image_h),
 *  repeater (a list of records, each with its own sub-fields).
 */
final class Field
{
    public bool $required = false;

    public ?string $help = null;

    public array $options = [];

    public int $max = 255;

    /** for 'rows': column names, e.g. ['degree', 'year:int', 'institution'] */
    public array $columns = [];

    /** for 'repeater': the fields of one item */
    public array $fields = [];

    /** for 'image'/'imagepair': upload folder and largest width */
    public string $folder = 'images';

    public int $maxWidth = 1600;

    public array $extraRules = [];

    /** 'lines' whose entries are whole numbers (e.g. prize amounts) */
    public bool $integers = false;

    /** 'url' / 'link' fields that also accept an uploaded document (PDF, Word) */
    public bool $acceptsFile = false;

    public bool $wide = false;

    /** 'repeater' whose number of items is fixed by the page layout (no add / remove) */
    public bool $fixed = false;

    private function __construct(public string $name, public string $label, public string $type) {}

    public static function make(string $type, string $name, string $label): self
    {
        $field = new self($name, $label, $type);
        if (in_array($type, ['textarea', 'lines', 'rows', 'repeater'], true)) {
            $field->max = $type === 'textarea' ? 5000 : 500;
            $field->wide = true;
        }
        if (in_array($type, ['url', 'anchor', 'link'], true)) {
            $field->max = 500;
        }

        return $field;
    }

    public static function __callStatic(string $type, array $args): self
    {
        return self::make($type, ...$args);
    }

    public function required(bool $required = true): self
    {
        $this->required = $required;

        return $this;
    }

    public function help(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function options(array $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function max(int $max): self
    {
        $this->max = $max;

        return $this;
    }

    public function columns(array $columns): self
    {
        $this->columns = $columns;

        return $this;
    }

    /** @param  list<Field>  $fields */
    public function fields(array $fields): self
    {
        $this->fields = $fields;

        return $this;
    }

    public function folder(string $folder, int $maxWidth = 1600): self
    {
        $this->folder = $folder;
        $this->maxWidth = $maxWidth;

        return $this;
    }

    public function rules(array $rules): self
    {
        $this->extraRules = $rules;

        return $this;
    }

    public function integers(): self
    {
        $this->integers = true;

        return $this;
    }

    public function acceptsFile(): self
    {
        $this->acceptsFile = true;

        return $this;
    }

    public function fixed(bool $fixed = true): self
    {
        $this->fixed = $fixed;

        return $this;
    }

    public function wide(bool $wide = true): self
    {
        $this->wide = $wide;

        return $this;
    }

    /** HTML input name for a (possibly dotted) field name: a.b.c -> a__b__c */
    public function input(?string $prefix = null): string
    {
        $base = str_replace('.', '__', $this->name);

        return $prefix === null ? $base : $prefix.'['.$base.']';
    }

    /** Validation key matching input(): name or prefix.*.name */
    public function key(?string $prefix = null): string
    {
        $base = str_replace('.', '__', $this->name);

        return $prefix === null ? $base : $prefix.'.'.$base;
    }

    // ---- validation -----------------------------------------------------------------

    /**
     * @param  bool  $hasValue  an image field that already has a picture is not "required" again
     * @return array<string, array>
     */
    public function validationRules(?string $prefix = null, bool $hasValue = false): array
    {
        $key = $this->key($prefix);
        $presence = $this->required ? 'required' : 'nullable';

        $rules = match ($this->type) {
            'text' => [$key => [$presence, 'string', 'max:'.$this->max]],
            'textarea' => [$key => [$presence, 'string', 'max:'.$this->max]],
            'email' => [$key => [$presence, 'string', 'email', 'max:'.$this->max]],
            'number' => [$key => [$presence, 'integer', 'min:0', 'max:1000000']],
            'date' => [$key => [$presence, 'date_format:Y-m-d']],
            'url' => [$key => [$presence, 'string', 'url:https,http', 'max:'.$this->max]],
            'anchor' => [$key => [$presence, 'string', 'max:'.$this->max, 'regex:~^(#[A-Za-z0-9_-]+|https?://\S+)$~']],
            'link' => [$key => [$presence, 'string', 'max:'.$this->max, new SiteLinkRule]],
            'select' => [$key => [$presence, 'string', Rule::in(array_map('strval', array_keys($this->options)))]],
            'icon' => [$key => [$presence, 'string', Rule::in(Icons::names())]],
            'lines', 'rows' => [$key => [$presence, 'string', 'max:20000']],
            'image', 'imagepair' => [
                $key.'_upload' => [($this->required && ! $hasValue) ? 'required_without:'.$key.'_current' : 'nullable', ...ImageUploader::rules()],
                $key.'_current' => ['nullable', 'string', 'max:255', 'regex:~^(assets|storage/uploads)/(?!.*\.\.)[A-Za-z0-9/_.-]+\.(webp|png|jpe?g|gif|svg)$~'],
                $key.'_remove' => ['nullable', 'boolean'],
            ],
            'repeater' => [$key => ['nullable', 'array', 'max:100']],
            default => [],
        };

        if ($this->acceptsFile) {
            $rules[$key.'_upload'] = ['nullable', 'file', 'mimes:pdf,doc,docx', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'max:10240'];
            $rules[$key][] = 'regex:~^(https?://\S+|storage/uploads/files/[A-Za-z0-9._-]+|[a-z0-9-]+(#[A-Za-z0-9_-]+)?)$~';
        }
        if ($this->integers && isset($rules[$key])) {
            $rules[$key][] = 'regex:/^[\d\s]*$/';
        }

        if ($this->extraRules && isset($rules[$key])) {
            $rules[$key] = array_merge($rules[$key], $this->extraRules);
        }

        if ($this->type === 'repeater') {
            // sub-fields are checked per item; a required sub-field is required only when
            // something else in the same item is filled in, so a blank "add another" row is allowed
            $textSubs = array_values(array_filter($this->fields, fn (Field $s) => ! in_array($s->type, ['image', 'imagepair', 'repeater'], true)));
            foreach ($this->fields as $sub) {
                $others = array_map(fn (Field $s) => $s->key($key.'.*'), array_filter($textSubs, fn (Field $s) => $s !== $sub));
                foreach ($sub->validationRules($key.'.*', true) as $subKey => $subRules) {
                    $mapped = [];
                    foreach ($subRules as $r) {
                        if ($r === 'required') {
                            // may be empty (the blank "add" item), but not when the rest of its item is filled in
                            $mapped[] = 'nullable';
                            if ($others) {
                                $mapped[] = 'required_with:'.implode(',', $others);
                            }
                        } else {
                            $mapped[] = $r;
                        }
                    }
                    $rules[$subKey] = $mapped;
                }
            }
        }

        return $rules;
    }

    /** Human names for error messages ("The Photo field ..."). */
    public function attributeNames(?string $prefix = null): array
    {
        $key = $this->key($prefix);
        $names = [$key => $this->label, $key.'_upload' => $this->label, $key.'_current' => $this->label];
        if ($this->type === 'url' && $this->acceptsFile) {
            $names[$key] = $this->label;
        }
        foreach ($this->fields as $sub) {
            $names += $sub->attributeNames($key.'.*');
        }

        return $names;
    }

    // ---- reading the submitted value --------------------------------------------------

    /**
     * Turns the submitted input into the value to store.
     * $input is the request data (or one repeater item); $current is the stored value.
     */
    public function value(array $input, Request $request, mixed $current, ImageUploader $uploader, ?string $filePrefix = null): mixed
    {
        $key = str_replace('.', '__', $this->name);
        $raw = $input[$key] ?? null;
        $fileKey = ($filePrefix === null ? '' : $filePrefix.'.').$key.'_upload';

        return match ($this->type) {
            'number' => self::blank($raw) ? ($current === '' ? '' : null) : (int) $raw,
            'lines' => $this->integers ? array_map('intval', self::splitLines($raw)) : self::splitLines($raw),
            'rows' => array_map(fn (string $line) => $this->row($line), self::splitLines($raw)),
            'image' => $this->imageValue($input, $request, $key, $fileKey, $current, $uploader),
            'imagepair' => $this->imagePairValue($input, $request, $key, $fileKey, $current, $uploader),
            'repeater' => $this->repeaterValue(is_array($raw) ? $raw : [], $request, $current, $uploader, $filePrefix === null ? $key : $filePrefix.'.'.$key),
            default => $this->acceptsFile && ($file = $request->file($fileKey))
                ? $uploader->storeDocument($file)
                : (self::blank($raw) ? ($current === '' ? '' : null) : str_replace(["\r\n", "\r"], "\n", trim((string) $raw))),   // an empty value stays as it was stored; line breaks saved as \n
        };
    }

    private function imageValue(array $input, Request $request, string $key, string $fileKey, mixed $current, ImageUploader $uploader): ?string
    {
        if ($file = $request->file($fileKey)) {
            return $uploader->store($file, $this->folder, $this->maxWidth);
        }
        if (! empty($input[$key.'_remove'])) {
            return null;
        }

        return $input[$key.'_current'] ?? (is_string($current) ? $current : null);
    }

    /** @return ?array{sm: string, lg: string, w: int, h: int} */
    private function imagePairValue(array $input, Request $request, string $key, string $fileKey, mixed $current, ImageUploader $uploader): ?array
    {
        if ($file = $request->file($fileKey)) {
            return $uploader->storePair($file, $this->folder);
        }
        if (! empty($input[$key.'_remove'])) {
            return null;
        }

        return is_array($current) ? $current : null;
    }

    private function repeaterValue(array $items, Request $request, mixed $current, ImageUploader $uploader, string $filePrefix): array
    {
        $current = is_array($current) ? array_values($current) : [];
        $result = [];

        foreach ($items as $index => $item) {
            if (! is_array($item) || (! $this->fixed && ! empty($item['_delete']))) {
                continue;
            }
            if ($this->fixed && ! array_key_exists($index, $current)) {
                continue;   // a fixed list never grows
            }
            $old = $current[$index] ?? [];
            $record = [];
            foreach ($this->fields as $sub) {
                $record[$sub->name] = $sub->value($item, $request, $old[$sub->name] ?? null, $uploader, $filePrefix.'.'.$index);
            }
            // a completely empty row (e.g. the blank "add another" row) is ignored
            if (array_filter($record, fn ($v) => ! self::blank($v) && $v !== []) === []) {
                continue;
            }
            $result[] = $record;
        }

        return $result;
    }

    /** "BCA | 2001 | University" -> ['degree' => 'BCA', 'year' => 2001, 'institution' => 'University'] */
    private function row(string $line): array
    {
        $parts = array_map('trim', explode('|', $line));
        $row = [];
        foreach ($this->columns as $i => $column) {
            [$name, $cast] = array_pad(explode(':', $column, 2), 2, null);
            $value = $parts[$i] ?? '';
            $row[$name] = $value === '' ? null : ($cast === 'int' && is_numeric($value) ? (int) $value : $value);
        }

        return $row;
    }

    /** Value shown in the form for 'lines' / 'rows'. */
    public function displayText(mixed $value): string
    {
        if (! is_array($value)) {
            return (string) $value;
        }

        return implode("\n", array_map(
            fn ($item) => is_array($item) ? implode(' | ', array_map(fn ($v) => (string) $v, $item)) : (string) $item,
            $value,
        ));
    }

    public static function splitLines(mixed $raw): array
    {
        if (! is_string($raw)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $raw)), fn ($l) => $l !== ''));
    }

    public static function blank(mixed $value): bool
    {
        return $value === null || (is_string($value) && trim($value) === '');
    }
}
