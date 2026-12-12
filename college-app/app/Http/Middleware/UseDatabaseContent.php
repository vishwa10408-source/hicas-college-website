<?php

namespace App\Http\Middleware;

use App\Support\SiteContent;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Before a page is built, loads the website content from the database
 * (see App\Support\SiteContent). Registered as global middleware so error
 * pages (404) show the same, current content as every other page.
 */
class UseDatabaseContent
{
    public function __construct(private readonly SiteContent $content) {}

    public function handle(Request $request, Closure $next): Response
    {
        $this->content->apply();

        return $next($request);
    }
}
