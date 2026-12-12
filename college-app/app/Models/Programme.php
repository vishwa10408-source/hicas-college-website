<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/** A course of the department: type 'ug' (B.Sc. IT) or 'pg' (M.Sc. IT). */
class Programme extends Model
{
    use IsSiteContent;

    public const UG = 'ug';

    public const PG = 'pg';

    protected $fillable = [
        'type', 'name', 'short_name', 'level', 'duration', 'duration_phrase', 'semesters',
        'intake', 'eligibility', 'affiliation', 'syllabus_url', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['semesters' => 'integer', 'sort_order' => 'integer'];
    }

    /** The website's 'programme_facts' block (used for the main, UG programme). */
    public function facts(): array
    {
        return [
            'duration' => $this->duration,
            'duration_phrase' => $this->duration_phrase,
            'semesters' => $this->semesters,
            'level' => $this->level,
            'intake' => $this->intake,
            'eligibility' => $this->eligibility,
            'affiliation' => $this->affiliation,
            'syllabus_url' => $this->syllabus_url,
        ];
    }
}
