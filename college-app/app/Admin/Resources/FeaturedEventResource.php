<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\FeaturedEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class FeaturedEventResource extends Resource
{
    public static function model(): string
    {
        return FeaturedEvent::class;
    }

    public static function slug(): string
    {
        return 'featured-events';
    }

    public static function label(): string
    {
        return 'Featured events';
    }

    public static function singular(): string
    {
        return 'featured event';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'star';
    }

    public static function description(): ?string
    {
        return 'Large event blocks on the Events and Student Corner pages; the first one also appears on the Home page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('slug', 'Web address name')->required()->max(100)->rules(['regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'])->help('Lower-case letters, digits and dashes, e.g. "hilaricas-2026". Used for links to the event.'),
            Field::text('name', 'Event name')->required(),
            Field::text('tagline', 'Tagline'),
            Field::text('type', 'Type')->max(150),
            Field::date('date', 'Date')->required(),
            Field::text('venue', 'Venue'),
            Field::text('guests', 'Guests'),
            Field::textarea('summary', 'Summary')->max(1000),
            Field::lines('details', 'Details')->help('One paragraph per line.'),
            Field::lines('highlights', 'Highlights')->help('One per line.'),
            Field::image('image', 'Poster / photo')->folder('events', 1200),
            Field::text('image_alt', 'Image description (for screen readers)')->max(500),
            Field::url('source_url', 'Source link')->help('Where the facts were published.'),
        ];
    }

    public static function columns(): array
    {
        return ['image' => 'Image', 'date' => 'Date', 'name' => 'Event'];
    }

    public static function searchable(): array
    {
        return ['name', 'type', 'venue'];
    }

    public static function extraRules(?Model $model): array
    {
        return ['slug' => [Rule::unique('featured_events', 'slug')->ignore($model?->getKey())]];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('events').'#'.$model->slug;
    }
}
