<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** An "Important downloads" entry (News page). A null url is not shown. */
class Download extends Model
{
    use IsSiteContent;

    protected $fillable = ['title', 'meta', 'icon', 'url', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return ['title' => $this->title, 'meta' => $this->meta, 'icon' => $this->icon, 'url' => $this->url];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
