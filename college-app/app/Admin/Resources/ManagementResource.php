<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\ManagementMember;
use Illuminate\Database\Eloquent\Model;

class ManagementResource extends Resource
{
    public static function model(): string
    {
        return ManagementMember::class;
    }

    public static function slug(): string
    {
        return 'management';
    }

    public static function label(): string
    {
        return 'Management';
    }

    public static function singular(): string
    {
        return 'management member';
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
        return 'The college management at the top of the About page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('name', 'Name')->required()->max(150)->help('Spelled exactly as on the official college website.'),
            Field::text('role', 'Role')->max(150)->help('Only if the official website states it.'),
            Field::textarea('text', 'Description')->max(1000),
            Field::image('photo', 'Photo')->folder('management', 480),
        ];
    }

    public static function columns(): array
    {
        return ['photo' => 'Photo', 'name' => 'Name', 'role' => 'Role'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('about');
    }
}
