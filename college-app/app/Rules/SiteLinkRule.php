<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Route;

/**
 * A link typed in the admin panel must be one of:
 * - a full web address:            https://example.org/page
 * - a page of this website:        events, events#competitions, achievements#devfest-2025
 * - an uploaded file (if allowed): storage/uploads/files/....pdf
 *
 * Anything else (javascript:, data:, unknown page names) is refused, because
 * App\Support\SiteLink turns page names into addresses and an unknown name
 * would break the page that shows the link.
 */
class SiteLinkRule implements ValidationRule
{
    public function __construct(private readonly bool $allowExternal = true) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        if (preg_match('~^https?://~i', $value)) {
            if (! $this->allowExternal || filter_var($value, FILTER_VALIDATE_URL) === false) {
                $fail('The :attribute must be a valid web address starting with https://.');
            }

            return;
        }

        if (preg_match('~^storage/uploads/[a-z0-9/_-]+\.[a-z0-9]+$~', $value)) {
            return;
        }

        if (! preg_match('~^([a-z0-9-]+)(#[A-Za-z0-9_-]+)?$~', $value, $m)) {
            $fail('The :attribute must be a web address (https://...) or a page of this site such as "events" or "events#schedule".');

            return;
        }

        $route = Route::getRoutes()->getByName($m[1]);
        if (! $route || ! in_array('GET', $route->methods(), true) || $route->parameterNames() !== [] || str_starts_with($m[1], 'admin')) {
            $fail('The :attribute names a page that does not exist on this site: "'.$m[1].'". Use for example: '.implode(', ', self::pageNames()).'.');
        }
    }

    /** Public pages that can be linked by name. */
    public static function pageNames(): array
    {
        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => $r->getName() && in_array('GET', $r->methods(), true) && $r->parameterNames() === []
                && ! str_starts_with($r->getName(), 'admin') && ! str_starts_with($r->getName(), 'storage') && ! str_starts_with($r->getName(), 'generated'))
            ->map(fn ($r) => $r->getName())->values()->all();
    }
}
