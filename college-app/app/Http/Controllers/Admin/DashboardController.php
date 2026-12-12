<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin home page (M5): enquiry numbers and chart, latest enquiries, content
 * statistics, last-updated information and quick links - all counted from the
 * database on each visit (see App\Admin\Dashboard).
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $enquiries = Dashboard::enquiries();
        $content = Dashboard::content();
        $settings = Dashboard::settings();
        $recent = Dashboard::recent($settings);

        return view('admin.dashboard', [
            'user' => $request->user(),
            'enquiries' => $enquiries,
            'content' => $content,
            'keyModules' => collect($content)->whereIn('slug', Dashboard::KEY_MODULES)
                ->sortBy(fn ($row) => array_search($row['slug'], Dashboard::KEY_MODULES, true))->values()->all(),
            'contentTotal' => array_sum(array_column($content, 'count')),
            'contentMax' => max(1, ...array_column($content, 'count')),
            'settings' => $settings,
            'recent' => $recent,
            'quickLinks' => Dashboard::quickLinks($enquiries['unread']),
        ]);
    }
}
