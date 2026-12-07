<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Public event detail pages.
 *
 * Module 2: each event still has its own static Blade file.
 * Module 4: this will load the event from the database instead.
 */
class EventController extends Controller
{
    /** Event IDs that have a page. Also used by the route to reject anything else. */
    public const IDS = ['1', '2', '3', '4'];

    public function show(int $id): View
    {
        return view("pages.events.{$id}");
    }
}
