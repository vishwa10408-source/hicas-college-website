<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Programme;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Courses: the department's two programmes. The website shows the UG programme
 * (B.Sc. IT) in detail and names the PG programme (M.Sc. IT), so courses are
 * edited here but not added or deleted (a third course would not appear anywhere).
 */
class ProgrammeResource extends Resource
{
    public static function model(): string
    {
        return Programme::class;
    }

    public static function slug(): string
    {
        return 'courses';
    }

    public static function label(): string
    {
        return 'Courses';
    }

    public static function singular(): string
    {
        return 'course';
    }

    public static function group(): string
    {
        return 'Department';
    }

    public static function icon(): string
    {
        return 'graduation-cap';
    }

    public static function description(): ?string
    {
        return 'B.Sc. IT (undergraduate) and M.Sc. IT (postgraduate). The B.Sc. IT details appear on the Home and Academics pages.';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(): bool
    {
        return false;
    }

    public static function sortable(): bool
    {
        return false;
    }

    public static function orderIndex(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    public static function fields(): array
    {
        return [
            Field::text('name', 'Programme name')->required()->max(150),
            Field::text('short_name', 'Short name')->max(50)->help('e.g. "B.Sc. IT".'),
            Field::text('level', 'Level')->max(100)->help('e.g. "Undergraduate (UG)".'),
            Field::text('duration', 'Duration')->max(50)->help('e.g. "3 years".'),
            Field::text('duration_phrase', 'Duration in a sentence')->max(50)->help('Used as "a ___ degree", e.g. "three-year".'),
            Field::number('semesters', 'Semesters'),
            Field::text('intake', 'Intake')->max(100)->help('e.g. "120 seats".'),
            Field::textarea('eligibility', 'Eligibility')->max(1000),
            Field::text('affiliation', 'College status')->max(100)->help('e.g. "Autonomous".'),
            Field::url('syllabus_url', 'Official syllabus')->acceptsFile()->help('A web address, or upload the syllabus PDF below.'),
        ];
    }

    public static function columns(): array
    {
        return ['name' => 'Programme', 'type' => 'Level', 'intake' => 'Intake', 'duration' => 'Duration'];
    }

    public static function searchable(): array
    {
        return ['name', 'short_name'];
    }

    public static function title(Model $model): string
    {
        return $model->name;
    }

    public static function publicUrl(Model $model): ?string
    {
        return $model->type === Programme::UG ? route('programme') : route('about');
    }
}
