<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\FacultyMember;
use Illuminate\Database\Eloquent\Model;

class FacultyResource extends Resource
{
    public static function model(): string
    {
        return FacultyMember::class;
    }

    public static function slug(): string
    {
        return 'faculty';
    }

    public static function label(): string
    {
        return 'Faculty members';
    }

    public static function singular(): string
    {
        return 'faculty member';
    }

    public static function group(): string
    {
        return 'Department';
    }

    public static function icon(): string
    {
        return 'users';
    }

    public static function description(): ?string
    {
        return 'Staff cards on the Faculty page. The Head of the Department is edited in Department profile.';
    }

    public static function fields(): array
    {
        return [
            Field::text('name', 'Name')->required()->max(150)->help('With title, as on the official college website, e.g. "Dr. M. Karthi".'),
            Field::text('designation', 'Designation')->required()->max(150),
            Field::text('qualification', 'Qualification')->help('Shown only when filled in.'),
            Field::text('specialisation', 'Specialisation')->help('Shown only when filled in.'),
            Field::image('photo', 'Photo')->folder('faculty', 600)->help('A portrait photo. JPG, PNG or WebP, up to 5 MB.'),
            Field::url('profile', 'Research profile link')->help('Public Vidwan page, e.g. https://vidwan.inflibnet.ac.in/profile/172384. Add the details in Research profiles.'),
        ];
    }

    public static function columns(): array
    {
        return ['photo' => 'Photo', 'name' => 'Name', 'designation' => 'Designation'];
    }

    public static function searchable(): array
    {
        return ['name', 'designation'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('faculty');
    }
}
