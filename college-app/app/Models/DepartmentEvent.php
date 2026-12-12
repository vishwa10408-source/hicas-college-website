<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A department event listed on the Events page. */
class DepartmentEvent extends Model
{
    use IsSiteContent;

    protected $fillable = ['title', 'date', 'type', 'summary', 'link', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'title' => $this->title,
            'date' => $this->date,
            'type' => $this->type,
            'summary' => $this->summary,
            'link' => $this->link,
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
