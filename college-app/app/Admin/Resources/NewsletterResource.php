<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Newsletter;
use Illuminate\Database\Eloquent\Model;

class NewsletterResource extends Resource
{
    public static function model(): string
    {
        return Newsletter::class;
    }

    public static function slug(): string
    {
        return 'newsletters';
    }

    public static function label(): string
    {
        return 'Newsletters';
    }

    public static function singular(): string
    {
        return 'newsletter';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'newspaper';
    }

    public static function description(): ?string
    {
        return 'Department newsletter issues on the News page. The section appears once an issue is added.';
    }

    public static function fields(): array
    {
        return [
            Field::text('title', 'Title')->required()->help('e.g. "Newsletter - Odd semester 2026".'),
            Field::date('date', 'Date'),
            Field::link('url', 'Newsletter file or link')->required()->acceptsFile()->help('Upload the PDF below, or give a full https:// address.'),
        ];
    }

    public static function columns(): array
    {
        return ['date' => 'Date', 'title' => 'Title'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('news');
    }
}
