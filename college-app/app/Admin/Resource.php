<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Describes one admin module that manages a list (faculty, notices, gallery ...).
 * Admin\ResourceController uses it to show the list, search, filter, and to
 * add, view, edit and delete entries. Each module is a small subclass.
 */
abstract class Resource
{
    /** @return class-string<Model> */
    abstract public static function model(): string;

    /** URL part and route parameter, e.g. 'faculty' -> /admin/faculty */
    abstract public static function slug(): string;

    /** Plural name, e.g. 'Faculty members' */
    abstract public static function label(): string;

    /** Singular name, e.g. 'faculty member' */
    abstract public static function singular(): string;

    /** @return list<Field> */
    abstract public static function fields(): array;

    /** Sidebar group heading */
    public static function group(): string
    {
        return 'Content';
    }

    public static function icon(): string
    {
        return 'file-text';
    }

    /** One line under the page title explaining where the content appears. */
    public static function description(): ?string
    {
        return null;
    }

    /** Table columns: attribute => heading. 'image' columns show a thumbnail. */
    public static function columns(): array
    {
        return ['title' => 'Title'];
    }

    /** Attributes searched by the search box. */
    public static function searchable(): array
    {
        return array_keys(static::columns());
    }

    /** Drop-down filters: attribute => [label, [value => text]] */
    public static function filters(): array
    {
        return [];
    }

    /** Base query (e.g. only SPYDER events). */
    public static function query(): Builder
    {
        return static::model()::query();
    }

    /** Order of the admin list: website order, or newest first for dated lists. */
    public static function orderIndex(Builder $query): Builder
    {
        return static::sortable()
            ? $query->orderBy('sort_order')->orderBy('id')
            : $query->orderByDesc('date')->orderByDesc('id');
    }

    /** Fixed attributes for new entries (e.g. festival = spyder). */
    public static function defaults(): array
    {
        return [];
    }

    public static function canCreate(): bool
    {
        return true;
    }

    public static function canDelete(): bool
    {
        return true;
    }

    /** Lists shown on the website in a set order have a "Position" field. */
    public static function sortable(): bool
    {
        return true;
    }

    /** Name of one entry in messages: "Dr. M. Karthi" */
    public static function title(Model $model): string
    {
        // the first column that is text (not a photo, logo or date)
        $types = collect(static::allFields())->mapWithKeys(fn (Field $f) => [$f->name => $f->type]);
        $column = collect(array_keys(static::columns()))
            ->first(fn ($c) => ! in_array($types[$c] ?? null, ['image', 'imagepair', 'date'], true) && ! in_array($c, ['photo', 'logo', 'image'], true));

        return (string) (($column ? $model->getAttribute($column) : null) ?? static::singular().' #'.$model->getKey());
    }

    /** Public page where the entry appears (shown as "View on website"). */
    public static function publicUrl(Model $model): ?string
    {
        return null;
    }

    /** The value a field shows in the form. */
    public static function formValue(Model $model, Field $field): mixed
    {
        if ($field->type === 'imagepair') {
            return $model->getAttribute($field->name.'_sm') ? [
                'sm' => $model->getAttribute($field->name.'_sm'),
                'lg' => $model->getAttribute($field->name.'_lg'),
                'w' => $model->getAttribute($field->name.'_w'),
                'h' => $model->getAttribute($field->name.'_h'),
            ] : null;
        }

        return $model->getAttribute($field->name);
    }

    /** Puts a field's new value on the model. */
    public static function fill(Model $model, Field $field, mixed $value): void
    {
        if ($field->type === 'imagepair') {
            foreach (['sm', 'lg', 'w', 'h'] as $part) {
                $model->setAttribute($field->name.'_'.$part, $value[$part] ?? null);
            }

            return;
        }

        $model->setAttribute($field->name, $value);
    }

    /** Extra checks after the field rules (e.g. a unique slug). */
    public static function extraRules(?Model $model): array
    {
        return [];
    }

    /** Position field added to every sortable module. */
    public static function allFields(): array
    {
        $fields = static::fields();
        if (static::sortable()) {
            $fields[] = Field::number('sort_order', 'Position in the list')
                ->help('Lower numbers appear first. Leave empty to add at the end.');
        }

        return $fields;
    }
}
