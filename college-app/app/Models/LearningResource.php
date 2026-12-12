<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A free academic resource link (News page). */
class LearningResource extends Model
{
    use IsSiteContent;

    protected $fillable = ['title', 'text', 'url', 'icon', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return ['title' => $this->title, 'text' => $this->text, 'url' => $this->url, 'icon' => $this->icon];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
