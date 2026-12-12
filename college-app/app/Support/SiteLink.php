<?php

namespace App\Support;

/**
 * Turns a link written in the config files into a real address.
 *
 *   'events'                 -> https://site/events
 *   'events#schedule'        -> https://site/events#schedule
 *   'https://example.org/x'  -> unchanged
 *
 * Writing route names (not URLs) in config keeps links working if a URL changes.
 */
class SiteLink
{
    public static function href(string $link): string
    {
        if (str_starts_with($link, 'https://') || str_starts_with($link, 'http://')) {
            return $link;
        }

        // a file uploaded in the admin panel (e.g. a syllabus PDF)
        if (str_starts_with($link, 'storage/uploads/')) {
            return asset($link);
        }

        [$name, $anchor] = array_pad(explode('#', $link, 2), 2, null);

        return route($name).($anchor !== null ? '#'.$anchor : '');
    }

    public static function isExternal(string $link): bool
    {
        return str_starts_with($link, 'https://') || str_starts_with($link, 'http://');
    }
}
