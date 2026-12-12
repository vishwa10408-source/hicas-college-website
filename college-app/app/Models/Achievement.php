<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A student / department achievement (Achievements page and highlights). */
class Achievement extends Model
{
    use IsSiteContent;

    protected $fillable = [
        'slug', 'date', 'category', 'title', 'result', 'people', 'event', 'text',
        'image_sm', 'image_lg', 'image_w', 'image_h', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['image_w' => 'integer', 'image_h' => 'integer', 'sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'slug' => $this->slug,
            'date' => $this->date,
            'category' => $this->category,
            'title' => $this->title,
            'result' => $this->result,
            'people' => $this->people,
            'event' => $this->event,
            'text' => $this->text,
            'image' => $this->imageArray(),
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        $image = $item['image'] ?? null;
        unset($item['image']);

        return $item + static::imageColumns($image) + ['sort_order' => $order];
    }
}
