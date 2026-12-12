<?php

namespace App\Models\Concerns;

use App\Support\SiteContent;
use Illuminate\Database\Eloquent\Builder;

/**
 * Shared by every website-content model:
 * - ordered(): the order the entries appear on the website (sort_order, then id)
 * - any create / update / delete clears the cached website content, so the
 *   public pages show the change on the next visit.
 */
trait IsSiteContent
{
    protected static function bootIsSiteContent(): void
    {
        static::saved(fn () => SiteContent::flush());
        static::deleted(fn () => SiteContent::flush());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Image arrays used by the website: ['sm' => ..., 'lg' => ..., 'w' => ..., 'h' => ...]. */
    protected function imageArray(): array
    {
        return ['sm' => $this->image_sm, 'lg' => $this->image_lg, 'w' => $this->image_w, 'h' => $this->image_h];
    }

    /** @return array{image_sm: ?string, image_lg: ?string, image_w: ?int, image_h: ?int} */
    protected static function imageColumns(?array $image): array
    {
        return [
            'image_sm' => $image['sm'] ?? null,
            'image_lg' => $image['lg'] ?? null,
            'image_w' => $image['w'] ?? null,
            'image_h' => $image['h'] ?? null,
        ];
    }
}
