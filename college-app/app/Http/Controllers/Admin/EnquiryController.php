<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin inbox for Contact page enquiries (M4): list with search, filters and pages,
 * full details, mark read / unread, delete. Signed-in admins only (routes/admin.php).
 * Opening an enquiry marks it as read; "Mark as unread" puts it back.
 */
class EnquiryController extends Controller
{
    public const PER_PAGE = 20;

    /** Status filter: value => label. */
    public const STATUSES = ['unread' => 'Unread', 'read' => 'Read'];

    /** Period filter: value => [label, days]. */
    public const PERIODS = ['7' => ['Last 7 days', 7], '30' => ['Last 30 days', 30], '365' => ['Last 12 months', 365]];

    public function index(Request $request): View
    {
        $query = Enquiry::query();

        // search: the typed text is a bound parameter (no SQL injection); % and _ are matched
        // literally (escaped with "!", which works the same in MySQL and SQLite)
        $search = trim(mb_substr((string) $request->query('q'), 0, 100));
        if ($search !== '') {
            $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
            $query->where(function ($q) use ($term) {
                foreach (['name', 'email', 'phone', 'subject', 'message'] as $column) {
                    $q->orWhereRaw($column." LIKE ? ESCAPE '!'", [$term]);   // fixed column names only
                }
            });
        }

        $status = $request->query('status');
        if ($status === 'unread') {
            $query->unread();
        } elseif ($status === 'read') {
            $query->read();
        } else {
            $status = null;
        }

        $period = $request->query('period');
        if (is_string($period) && isset(self::PERIODS[$period])) {
            $query->where('created_at', '>=', now()->subDays(self::PERIODS[$period][1]));
        } else {
            $period = null;
        }

        return view('admin.enquiries.index', [
            'enquiries' => $query->latest()->latest('id')->paginate(self::PER_PAGE)->withQueryString(),
            'search' => $search,
            'status' => $status,
            'period' => $period,
            'total' => Enquiry::query()->count(),
            'unread' => Enquiry::query()->unread()->count(),
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        if (! $enquiry->isRead()) {
            $enquiry->forceFill(['read_at' => now()])->save();
        }

        return view('admin.enquiries.show', ['enquiry' => $enquiry]);
    }

    public function markRead(Enquiry $enquiry): RedirectResponse
    {
        if (! $enquiry->isRead()) {
            $enquiry->forceFill(['read_at' => now()])->save();
        }

        return back()->with('status', 'Enquiry from '.$enquiry->name.' marked as read.');
    }

    public function markUnread(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->forceFill(['read_at' => null])->save();

        // the detail page would mark it read again at once, so go back to the list
        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry from '.$enquiry->name.' marked as unread.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry from '.$enquiry->name.' deleted.');
    }
}
