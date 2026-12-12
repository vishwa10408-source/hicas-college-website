<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Browser security headers on every web page (M6).
 *
 * - X-Frame-Options: other websites cannot show these pages inside a frame
 *   (prevents "clickjacking" - tricking someone into clicking a hidden page).
 * - X-Content-Type-Options: browsers must not guess a file's type (an uploaded
 *   file is never run as a script).
 * - Referrer-Policy: other sites only learn the domain a visitor came from.
 * - Permissions-Policy: the site never asks for the camera, microphone or location.
 * - Strict-Transport-Security: only on the live HTTPS site, so browsers always
 *   use HTTPS there (never sent on http://localhost while developing).
 *
 * Headers already set by a controller are left alone.
 */
class SecurityHeaders
{
    private const HEADERS = [
        'X-Frame-Options' => 'SAMEORIGIN',
        'X-Content-Type-Options' => 'nosniff',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach (self::HEADERS as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        if ($request->isSecure() && app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
