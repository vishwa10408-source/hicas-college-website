<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/**
 * A gallery photo. 'collection' says which album it belongs to:
 * 'photos' (department photos, with a category), 'hilaricas' or 'spyder' (with a year).
 */
class GalleryPhoto extends Model
{
    use IsSiteContent;

    public const COLLECTIONS = ['photos', 'hilaricas', 'spyder'];

    protected $fillable = [
        'collection', 'category', 'year', 'caption', 'image_sm', 'image_lg', 'image_w', 'image_h', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['year' => 'integer', 'image_w' => 'integer', 'image_h' => 'integer', 'sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        $first = $this->collection === 'photos'
            ? ['category' => $this->category]
            : ['year' => $this->year];

        return $first + ['caption' => $this->caption, 'image' => $this->imageArray()];
    }

    public static function fromContent(string $collection, array $item, int $order): array
    {
        $image = $item['image'] ?? null;
        unset($item['image']);

        return ['collection' => $collection] + $item + static::imageColumns($image) + ['sort_order' => $order];
    }
}
