<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A notice / announcement (News page, newest ones on Home). */
class Announcement extends Model
{
    use IsSiteContent;

    protected $fillable = ['date', 'tag', 'title', 'text', 'link', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'date' => $this->date,
            'tag' => $this->tag,
            'title' => $this->title,
            'text' => $this->text,
            'link' => $this->link,
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
