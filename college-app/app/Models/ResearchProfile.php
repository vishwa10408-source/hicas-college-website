<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A staff member's public research profile details as published on Vidwan (INFLIBNET). */
class ResearchProfile extends Model
{
    use IsSiteContent;

    protected $fillable = [
        'vidwan_id', 'name', 'designation', 'department', 'institution', 'qualifications', 'expertise',
        'experience', 'publications', 'orcid', 'scholar', 'researcherid', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'qualifications' => 'array',
            'expertise' => 'array',
            'publications' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function toContent(): array
    {
        return [
            'name' => $this->name,
            'designation' => $this->designation,
            'department' => $this->department,
            'institution' => $this->institution,
            'qualifications' => $this->qualifications,
            'expertise' => $this->expertise,
            'experience' => $this->experience,
            'publications' => $this->publications,
            'orcid' => $this->orcid,
            'scholar' => $this->scholar,
            'researcherid' => $this->researcherid,
        ];
    }

    public static function fromContent(int|string $vidwanId, array $item, int $order): array
    {
        return ['vidwan_id' => (string) $vidwanId] + $item + ['sort_order' => $order];
    }
}
