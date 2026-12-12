<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Model;

class GalleryPhotoResource extends Resource
{
    public const COLLECTIONS = ['photos' => 'Department photos', 'spyder' => 'SPYDER', 'hilaricas' => 'HiLARICAS'];

    public static function model(): string
    {
        return GalleryPhoto::class;
    }

    public static function slug(): string
    {
        return 'gallery';
    }

    public static function label(): string
    {
        return 'Gallery photos';
    }

    public static function singular(): string
    {
        return 'photo';
    }

    public static function group(): string
    {
        return 'Media & recognition';
    }

    public static function icon(): string
    {
        return 'image';
    }

    public static function description(): ?string
    {
        return 'Photos on the Gallery page, by album. SPYDER and HiLARICAS photos are grouped by year.';
    }

    public static function fields(): array
    {
        return [
            Field::select('collection', 'Album')->required()->options(self::COLLECTIONS),
            Field::select('category', 'Category (Department photos only)')->options(config('gallery.categories', []))
                ->rules(['required_if:collection,photos']),
            Field::number('year', 'Year (SPYDER / HiLARICAS)')->rules(['required_if:collection,spyder', 'nullable', 'between:1998,2100']),
            Field::text('caption', 'Caption')->required(),
            Field::imagepair('image', 'Photo')->required()->folder('gallery')->help('Saved in two sizes automatically (thumbnail and full-screen view).'),
        ];
    }

    public static function columns(): array
    {
        return ['image' => 'Photo', 'caption' => 'Caption', 'collection' => 'Album', 'year' => 'Year'];
    }

    public static function searchable(): array
    {
        return ['caption'];
    }

    public static function filters(): array
    {
        return ['collection' => ['Album', self::COLLECTIONS]];
    }

    public static function title(Model $model): string
    {
        return $model->caption;
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('gallery').($model->collection === 'photos' ? '' : '#'.$model->collection);
    }
}
