<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A big department event shown as a feature block (Student Life, Home). */
class FeaturedEvent extends Model
{
    use IsSiteContent;

    protected $fillable = [
        'slug', 'name', 'tagline', 'type', 'date', 'venue', 'guests', 'summary', 'details',
        'highlights', 'image', 'image_alt', 'source_url', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'highlights' => 'array', 'sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'tagline' => $this->tagline,
            'type' => $this->type,
            'date' => $this->date,
            'venue' => $this->venue,
            'guests' => $this->guests,
            'summary' => $this->summary,
            'details' => $this->details,
            'highlights' => $this->highlights,
            'image' => $this->image,
            'image_alt' => $this->image_alt,
            'source_url' => $this->source_url,
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
