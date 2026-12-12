<?php

namespace App\Admin;

use App\Support\ImageUploader;
use Illuminate\Http\Request;

/**
 * Validates a submitted admin form and works out the new values, including
 * image uploads. After a successful save, uploaded files that are no longer
 * used are deleted (only files under storage/uploads/, never the site's
 * original images).
 */
class FormProcessor
{
    public function __construct(private readonly ImageUploader $uploader) {}

    /**
     * @param  list<Field>  $fields
     * @param  array<string, mixed>  $current  field name => stored value
     * @return array<string, mixed> field name => new value
     */
    public function process(Request $request, array $fields, array $current, array $extraRules = []): array
    {
        $rules = $extraRules;
        $names = [];
        foreach ($fields as $field) {
            $rules += $field->validationRules(null, ! empty($current[$field->name]));
            $names += $field->attributeNames();
        }

        $request->validate($rules, [
            '*.required_without' => 'Please choose an image for :attribute.',
            '*.dimensions' => 'The :attribute must be between 80 and 8000 pixels wide and high.',
        ], $names);

        $input = $request->all();
        $values = [];
        foreach ($fields as $field) {
            $values[$field->name] = $field->value($input, $request, $current[$field->name] ?? null, $this->uploader);
        }

        return $values;
    }

    /** Deletes uploads that were in $before but are not in $after. */
    public function deleteReplacedUploads(mixed $before, mixed $after): void
    {
        $kept = $this->uploads($after);
        foreach (array_diff($this->uploads($before), $kept) as $path) {
            $this->uploader->delete($path);
        }
    }

    /** Deletes every upload in $value (when an entry is deleted). */
    public function deleteUploads(mixed $value): void
    {
        foreach ($this->uploads($value) as $path) {
            $this->uploader->delete($path);
        }
    }

    /** @return list<string> */
    private function uploads(mixed $value): array
    {
        $found = [];
        $value = is_array($value) ? $value : [$value];
        array_walk_recursive($value, function ($v) use (&$found) {
            if (ImageUploader::isUpload($v)) {
                $found[] = $v;
            }
        });

        return array_values(array_unique($found));
    }
}
