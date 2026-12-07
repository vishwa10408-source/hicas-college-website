<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Public department pages.
 *
 * Module 2: each department still has its own static Blade file.
 * Module 4: this will load the department from the database instead.
 */
class DepartmentController extends Controller
{
    /** Department slugs that have a page. Also used by the route to reject anything else. */
    public const SLUGS = ['administration', 'computer-science', 'physical-education', 'student-affairs'];

    public function show(string $slug): View
    {
        // The route only accepts slugs from SLUGS, so this view always exists.
        return view("pages.departments.{$slug}");
    }
}
