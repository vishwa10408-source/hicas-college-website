<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

class FacultyMember extends Model
{
    use IsSiteContent;

    protected $fillable = ['name', 'designation', 'qualification', 'specialisation', 'photo', 'profile', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        return [
            'name' => $this->name,
            'designation' => $this->designation,
            'qualification' => $this->qualification,
            'specialisation' => $this->specialisation,
            'photo' => $this->photo,
            'profile' => $this->profile,
        ];
    }

    public static function fromContent(array $item, int $order): array
    {
        return array_intersect_key($item, array_flip(['name', 'designation', 'qualification', 'specialisation', 'photo', 'profile']))
            + ['sort_order' => $order];
    }
}
