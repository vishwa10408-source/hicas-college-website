<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A department newsletter issue (News page; the section shows once one exists). */
class Newsletter extends Model
{
    use IsSiteContent;

    protected $fillable = ['title', 'date', 'url', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return ['title' => $this->title, 'date' => $this->date, 'url' => $this->url];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
