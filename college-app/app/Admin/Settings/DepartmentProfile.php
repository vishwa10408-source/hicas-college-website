<?php

namespace App\Admin\Settings;

use App\Admin\Field;

class DepartmentProfile extends SettingsPage
{
    public static function slug(): string
    {
        return 'department';
    }

    public static function label(): string
    {
        return 'Department profile';
    }

    public static function group(): string
    {
        return 'Department';
    }

    public static function icon(): string
    {
        return 'building';
    }

    public static function description(): ?string
    {
        return 'Name, history, vision and mission, Head of the Department, labs and association, used across the whole website.';
    }

    public static function publicUrl(): ?string
    {
        return route('about');
    }

    public static function sections(): array
    {
        return [
            'department.name' => 'Names and history',
            'department.vision' => 'Vision and mission',
            'department.hod.name' => 'Head of the Department',
            'department.labs.count' => 'Labs (each detail is shown once filled in)',
            'department.association.name' => 'Student association',
            'department.faculty_achievements' => 'Faculty achievements and placement figures',
        ];
    }

    public static function fields(): array
    {
        return [
            Field::text('department.name', 'Department name')->required(),
            Field::text('department.short_name', 'Short name')->required()->max(100),
            Field::text('department.college', 'College name')->required(),
            Field::text('department.city', 'City')->required()->max(100),
            Field::number('department.college_founded', 'College founded (year)')->required()->rules(['between:1900,2100']),
            Field::number('department.trust_founded', 'Trust founded (year)')->required()->rules(['between:1900,2100']),
            Field::number('department.department_founded', 'Department established (year)')->required()->rules(['between:1900,2100']),
            Field::text('department.graduates_per_year', 'Graduates per year')->required()->max(20)->help('e.g. "170+".'),
            Field::url('department.source_url', 'Source of these facts'),

            Field::textarea('department.vision', 'Vision')->required()->max(2000),
            Field::lines('department.mission', 'Mission')->required()->help('One mission statement per line.'),

            Field::text('department.hod.name', 'Name')->required()->max(150),
            Field::text('department.hod.designation', 'Designation')->required()->max(150),
            Field::url('department.hod.profile', 'Research profile link (Vidwan)'),
            Field::text('department.hod.qualification', 'Qualification'),
            Field::email('department.hod.email', 'Email'),
            Field::image('department.hod.photo', 'Photo')->folder('faculty', 600),
            Field::textarea('department.hod.message', 'Welcome message')->max(3000)->help('The HOD\'s own words. Shown on the About page once filled in.'),

            Field::text('department.labs.count', 'Laboratories')->help('e.g. "2 computer laboratories".'),
            Field::text('department.labs.systems', 'Computers')->help('e.g. "120 computers".'),
            Field::text('department.labs.operating_systems', 'Operating systems'),
            Field::text('department.labs.internet', 'Internet'),
            Field::image('department.labs.photo', 'Lab photo')->folder('facilities'),

            Field::text('department.association.name', 'Association name'),
            Field::text('department.association.clubs', 'Clubs'),

            Field::repeater('department.faculty_achievements', 'Faculty achievements')->fields([
                Field::text('title', 'Title')->required(),
                Field::number('year', 'Year'),
                Field::text('type', 'Type')->help('e.g. "Publication", "FDP".'),
                Field::text('people', 'People'),
                Field::text('text', 'Description'),
            ])->help('Publications, FDPs, projects or awards. The section appears on the Faculty page once one is added.'),
            Field::repeater('department.placement_stats', 'Placement figures')->fields([
                Field::text('value', 'Figure')->required()->max(30)->help('e.g. "85%".'),
                Field::text('label', 'Label')->required()->help('e.g. "Students placed, 2025 batch".'),
            ])->help('Verified figures only. Shown on the Achievements and Careers pages.'),
        ];
    }
}
