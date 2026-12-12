<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A company where IT alumni are placed (Careers page logos). */
class Recruiter extends Model
{
    use IsSiteContent;

    protected $fillable = ['name', 'logo', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return ['name' => $this->name, 'logo' => $this->logo];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
