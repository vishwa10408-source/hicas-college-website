<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\RankingItem;
use Illuminate\Database\Eloquent\Model;

class RankingResource extends Resource
{
    public static function model(): string
    {
        return RankingItem::class;
    }

    public static function slug(): string
    {
        return 'rankings';
    }

    public static function label(): string
    {
        return 'Rankings & recognition';
    }

    public static function singular(): string
    {
        return 'ranking';
    }

    public static function group(): string
    {
        return 'Media & recognition';
    }

    public static function icon(): string
    {
        return 'award';
    }

    public static function description(): ?string
    {
        return 'Logos in the scrolling "Rankings & Recognition" strip on the Home page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('label', 'Label')->required()->max(100)->help('e.g. "NAAC A++".'),
            Field::text('text', 'Text')->max(150)->help('e.g. "Accredited Institutions".'),
            Field::image('logo', 'Logo')->required()->folder('rankings', 600),
            Field::text('alt', 'Logo description (for screen readers)'),
        ];
    }

    public static function columns(): array
    {
        return ['logo' => 'Logo', 'label' => 'Label', 'text' => 'Text'];
    }

    /** The strip needs the logo's size: it is read from the image itself. */
    public static function fill(Model $model, Field $field, mixed $value): void
    {
        parent::fill($model, $field, $value);

        if ($field->name === 'logo' && $value && $model->isDirty('logo') && is_file(public_path($value))) {
            [$model->w, $model->h] = getimagesize(public_path($value));
        }
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('home');
    }
}
