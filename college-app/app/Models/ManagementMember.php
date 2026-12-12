<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A member of the college management / trust (About page). */
class ManagementMember extends Model
{
    use IsSiteContent;

    protected $fillable = ['name', 'role', 'text', 'photo', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return ['name' => $this->name, 'role' => $this->role, 'text' => $this->text, 'photo' => $this->photo];
    }

    public static function fromContent(array $item, int $order): array
    {
        return $item + ['sort_order' => $order];
    }
}
