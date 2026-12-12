<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AnnouncementResource extends Resource
{
    public static function model(): string
    {
        return Announcement::class;
    }

    public static function slug(): string
    {
        return 'notices';
    }

    public static function label(): string
    {
        return 'Notices & announcements';
    }

    public static function singular(): string
    {
        return 'notice';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'megaphone';
    }

    public static function description(): ?string
    {
        return 'Shown newest first on the News page; the five newest also appear on the Home page.';
    }

    public static function sortable(): bool
    {
        return false;
    }

    public static function fields(): array
    {
        return [
            Field::date('date', 'Date')->required(),
            Field::text('tag', 'Tag')->max(100)->help('A short label, e.g. "Deadline", "Achievement".'),
            Field::text('title', 'Title')->required(),
            Field::textarea('text', 'Text')->max(1000),
            Field::link('link', 'Link')->help('Optional: a page of this site such as "events" or "achievements#devfest-2025", or a full https:// address.'),
        ];
    }

    public static function columns(): array
    {
        return ['date' => 'Date', 'title' => 'Title', 'tag' => 'Tag'];
    }

    public static function query(): Builder
    {
        return Announcement::query();
    }

    public static function title(Model $model): string
    {
        return $model->title;
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('news');
    }
}
