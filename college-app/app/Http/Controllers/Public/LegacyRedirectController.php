<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * Keeps old links working: /about.html -> /about, /index.html -> /
 * (old pages that no longer exist are then redirected again by routes/web.php).
 *
 * Uses a 301 ("moved permanently") redirect so browsers and search engines
 * update to the new address. Any query string (?category=Sports) is kept.
 */
class LegacyRedirectController extends Controller
{
    public function __invoke(string $path): RedirectResponse
    {
        $target = $path === 'index' ? url('/') : url($path);

        $query = request()->getQueryString();
        if ($query !== null) {
            $target .= '?'.$query;
        }

        return redirect()->to($target, 301);
    }
}
