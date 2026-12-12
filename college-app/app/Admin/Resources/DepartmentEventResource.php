<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\DepartmentEvent;
use Illuminate\Database\Eloquent\Model;

class DepartmentEventResource extends Resource
{
    public static function model(): string
    {
        return DepartmentEvent::class;
    }

    public static function slug(): string
    {
        return 'department-events';
    }

    public static function label(): string
    {
        return 'Department events';
    }

    public static function singular(): string
    {
        return 'department event';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'calendar';
    }

    public static function description(): ?string
    {
        return 'The "Department events" list on the Events page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('title', 'Title')->required(),
            Field::date('date', 'Date')->required(),
            Field::text('type', 'Type')->max(150)->help('e.g. "Guest lecture", "Workshop".'),
            Field::textarea('summary', 'Summary')->max(1000),
            Field::anchor('link', 'Link')->help('Optional: a section of the Events page such as "#hilaricas-2026", or a full https:// address.'),
        ];
    }

    public static function columns(): array
    {
        return ['date' => 'Date', 'title' => 'Title', 'type' => 'Type'];
    }

    public static function title(Model $model): string
    {
        return $model->title;
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('events');
    }
}
