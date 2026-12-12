<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Download;
use Illuminate\Database\Eloquent\Model;

class DownloadResource extends Resource
{
    public static function model(): string
    {
        return Download::class;
    }

    public static function slug(): string
    {
        return 'downloads';
    }

    public static function label(): string
    {
        return 'Downloads';
    }

    public static function singular(): string
    {
        return 'download';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'download';
    }

    public static function description(): ?string
    {
        return '"Important downloads" on the News page. An entry without a file or link is not shown on the website.';
    }

    public static function fields(): array
    {
        return [
            Field::text('title', 'Title')->required(),
            Field::text('meta', 'Short description'),
            Field::icon('icon', 'Icon')->required(),
            Field::link('url', 'File or link')->acceptsFile()->help('Upload a PDF / Word file below, or give a page of this site (e.g. "events#competitions") or a full https:// address.'),
        ];
    }

    public static function columns(): array
    {
        return ['title' => 'Title', 'meta' => 'Description', 'url' => 'File / link'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('news').'#downloads';
    }
}
