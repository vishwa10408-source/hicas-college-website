<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\ResearchProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ResearchProfileResource extends Resource
{
    public static function model(): string
    {
        return ResearchProfile::class;
    }

    public static function slug(): string
    {
        return 'research-profiles';
    }

    public static function label(): string
    {
        return 'Research profiles';
    }

    public static function singular(): string
    {
        return 'research profile';
    }

    public static function group(): string
    {
        return 'Department';
    }

    public static function icon(): string
    {
        return 'book-open';
    }

    public static function description(): ?string
    {
        return 'Vidwan details shown in the "Research profile" panel of a faculty card. The faculty member\'s profile link must use the same Vidwan ID.';
    }

    public static function fields(): array
    {
        return [
            Field::text('vidwan_id', 'Vidwan ID')->required()->max(20)->rules(['regex:/^\d+$/'])->help('The number at the end of the Vidwan address.'),
            Field::text('name', 'Name as listed on Vidwan')->required()->max(150),
            Field::text('designation', 'Designation on Vidwan')->max(150),
            Field::text('department', 'Department on Vidwan')->max(150),
            Field::text('institution', 'Institution')->max(150),
            Field::rows('qualifications', 'Qualifications')->columns(['degree', 'year:int', 'institution'])
                ->help('One per line: degree | year | institution, e.g. "PhD | 2016 | Manonmaniam Sundaranar University".'),
            Field::lines('expertise', 'Expertise')->help('One area per line.'),
            Field::text('experience', 'Total experience')->max(100),
            Field::number('publications', 'Publications listed'),
            Field::text('orcid', 'ORCID iD')->max(50)->rules(['regex:/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/']),
            Field::url('scholar', 'Google Scholar link'),
            Field::url('researcherid', 'Web of Science (ResearcherID) link'),
        ];
    }

    public static function columns(): array
    {
        return ['name' => 'Name', 'vidwan_id' => 'Vidwan ID', 'department' => 'Department'];
    }

    public static function extraRules(?Model $model): array
    {
        return ['vidwan_id' => [Rule::unique('research_profiles', 'vidwan_id')->ignore($model?->getKey())]];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('faculty');
    }
}
