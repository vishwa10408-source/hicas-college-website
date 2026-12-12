<?php

namespace Tests\Feature\Admin\Concerns;

use App\Admin\Field;
use App\Admin\SettingsStore;

/** Builds the request an admin form sends (mirrors resources/views/admin/form/field.blade.php). */
trait BuildsAdminForms
{
    /**
     * @param  list<Field>  $fields
     * @param  array<string, mixed>  $values  field name => value shown in the form
     */
    protected function formInput(array $fields, array $values): array
    {
        $input = [];
        foreach ($fields as $field) {
            $this->addInput($input, $field, $values[$field->name] ?? null);
        }

        return $input;
    }

    /** The unchanged form of a settings / page-text form, as currently stored. */
    protected function storedFormInput(array $fields): array
    {
        return $this->formInput($fields, app(SettingsStore::class)->get(array_map(fn ($f) => $f->name, $fields)));
    }

    /**
     * Reads the main admin form on $url the way a browser does (every input, checked
     * box, selected option and text box, including the blank "add" items) and returns
     * [action, data] for submitting it unchanged.
     *
     * @return array{0: string, 1: array}
     */
    protected function renderedForm(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
        $xpath = new \DOMXPath($dom);
        $form = $xpath->query('//form[contains(@class, "adm-form--content")]')->item(0);
        $this->assertNotNull($form, "form on {$url}");

        $pairs = [];
        foreach ($xpath->query('.//input | .//select | .//textarea', $form) as $el) {
            $name = $el->getAttribute('name');
            if ($name === '' || $el->hasAttribute('disabled')) {
                continue;
            }
            if ($el->nodeName === 'textarea') {
                // browsers drop one leading newline and send line breaks as \r\n
                $text = preg_replace('/^\r?\n/', '', $el->textContent);
                $pairs[] = [$name, str_replace("\n", "\r\n", str_replace("\r\n", "\n", $text))];
            } elseif ($el->nodeName === 'select') {
                $options = $xpath->query('.//option', $el);
                $selected = $xpath->query('.//option[@selected]', $el)->item(0) ?? $options->item(0);
                $pairs[] = [$name, $selected?->getAttribute('value') ?? ''];
            } else {
                $type = strtolower($el->getAttribute('type') ?: 'text');
                if ($type === 'file' || $type === 'submit' || $type === 'button' || (in_array($type, ['checkbox', 'radio'], true) && ! $el->hasAttribute('checked'))) {
                    continue;
                }
                // browsers remove line breaks from one-line boxes
                $value = $el->getAttribute('value');
                $pairs[] = [$name, in_array($type, ['text', 'email', 'url', 'search', 'tel', 'password'], true) ? str_replace(["\r", "\n"], '', $value) : $value];
            }
        }

        $query = implode('&', array_map(fn ($p) => urlencode($p[0]).'='.urlencode($p[1]), $pairs));
        parse_str($query, $data);

        return [$form->getAttribute('action'), $data];
    }

    private function addInput(array &$input, Field $field, mixed $value): void
    {
        $key = $field->key();

        match ($field->type) {
            'image' => $value ? $input[$key.'_current'] = $value : null,
            'imagepair' => null,
            'lines', 'rows' => $input[$key] = $field->displayText($value),
            'repeater' => $input[$key] = array_map(function ($item) use ($field) {
                $sub = [];
                foreach ($field->fields as $f) {
                    $this->addInput($sub, $f, $item[$f->name] ?? null);
                }

                return $sub;
            }, array_values((array) $value)),
            default => $input[$key] = $value === null ? '' : (string) $value,
        };
    }
}
