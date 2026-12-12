<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A logo in the home page "Rankings & Recognition" strip. */
class RankingItem extends Model
{
    use IsSiteContent;

    protected $fillable = ['label', 'text', 'logo', 'alt', 'w', 'h', 'sort_order'];

    protected function casts(): array
    {
        return ['w' => 'integer', 'h' => 'integer', 'sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'label' => $this->label,
            'text' => $this->text,
            'logo' => $this->logo,
            'alt' => $this->alt,
            'w' => $this->w,
            'h' => $this->h,
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
