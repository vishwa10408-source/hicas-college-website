<?php

namespace App\Admin;

use App\Admin\Settings\ContactDetails;
use App\Admin\Settings\SettingsPage;
use App\Models\Enquiry;
use App\Models\SiteSetting;
use App\Support\PageContent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Numbers and lists for the admin dashboard (M5).
 *
 * Everything is counted from the database on every visit - there are no stored,
 * typed-in or sample numbers. Each item carries the admin page it links to.
 */
final class Dashboard
{
    /** Content modules that also get a statistic card at the top (sidebar slugs). */
    public const KEY_MODULES = ['faculty', 'department-events', 'notices', 'newsletters', 'gallery', 'achievements'];

    /** Bars in the enquiries chart; each bar is 7 days. */
    public const CHART_WEEKS = 8;

    /** Entries in "Latest enquiries" and "Recently updated". */
    public const LIST_SIZE = 5;

    public const RECENT_SIZE = 8;

    /**
     * Enquiry numbers. "This week" is the last 7 days - the same rule as the
     * inbox's "Last 7 days" filter, so the number matches the page it links to.
     *
     * @return array{total: int, unread: int, week: int, latest: Collection<int, Enquiry>, weeks: list<array{from: Carbon, to: Carbon, count: int}>, max: int, scale: int, inChart: int}
     */
    public static function enquiries(): array
    {
        $now = now();
        $since = $now->copy()->subDays(7 * self::CHART_WEEKS);
        $dates = Enquiry::query()->where('created_at', '>=', $since)->pluck('created_at')
            ->map(fn ($date) => Carbon::parse($date));

        $weeks = [];
        for ($i = self::CHART_WEEKS - 1; $i >= 0; $i--) {
            $from = $now->copy()->subDays(7 * ($i + 1));
            $to = $now->copy()->subDays(7 * $i);
            $weeks[] = [
                'from' => $from,
                'to' => $to,
                // the newest bar has no upper limit (same as the inbox filter)
                'count' => $dates->filter(fn (Carbon $d) => $d->gte($from) && ($i === 0 || $d->lt($to)))->count(),
            ];
        }

        $max = max(array_column($weeks, 'count'));

        return [
            'total' => Enquiry::query()->count(),
            'unread' => Enquiry::query()->unread()->count(),
            'week' => $weeks[self::CHART_WEEKS - 1]['count'],
            'latest' => Enquiry::query()->latest()->latest('id')->limit(self::LIST_SIZE)->get(),
            'weeks' => $weeks,
            'max' => $max,
            'scale' => self::niceCeiling($max),
            'inChart' => array_sum(array_column($weeks, 'count')),
        ];
    }

    /**
     * One row per content module, in sidebar order.
     *
     * @return list<array{slug: string, label: string, group: string, icon: string, count: int, updated: ?Carbon, url: string, create: ?string, createLabel: string}>
     */
    public static function content(): array
    {
        $rows = [];
        foreach (AdminPanel::resources() as $slug => $resource) {
            $updated = $resource::query()->max('updated_at');
            $rows[] = [
                'slug' => $slug,
                'label' => $resource::label(),
                'group' => $resource::group(),
                'icon' => $resource::icon(),
                'count' => $resource::query()->count(),
                'updated' => $updated ? Carbon::parse($updated) : null,
                'url' => route('admin.resources.index', $slug),
                'create' => $resource::canCreate() ? route('admin.resources.create', $slug) : null,
                'createLabel' => 'Add '.$resource::singular(),
            ];
        }

        // same order as the sidebar: by group, then the module order inside the group
        $position = array_flip(array_keys(AdminPanel::resources()));
        usort($rows, fn ($a, $b) => [AdminPanel::groupPosition($a['group']), $position[$a['slug']]]
            <=> [AdminPanel::groupPosition($b['group']), $position[$b['slug']]]);

        return $rows;
    }

    /**
     * When each settings form and the page text were last saved.
     *
     * @return list<array{label: string, icon: string, updated: ?Carbon, url: string, note: ?string}>
     */
    public static function settings(): array
    {
        $rows = [];
        foreach (AdminPanel::settingsPages() as $slug => $page) {
            $rows[] = [
                'label' => $page::label(),
                'icon' => $page::icon(),
                'updated' => self::settingsUpdated($page),
                'url' => route('admin.settings.edit', $slug),
                'note' => null,
            ];
        }

        $pages = SiteSetting::query()->where('group', 'pages')->whereIn('key', array_keys(PageContent::PAGES));
        $updated = (clone $pages)->max('updated_at');
        $rows[] = [
            'label' => 'Page text & banners',
            'icon' => 'layout',
            'updated' => $updated ? Carbon::parse($updated) : null,
            'url' => route('admin.pages.index'),
            'note' => count(PageContent::PAGES).' pages',
        ];

        return $rows;
    }

    /**
     * The latest changes across all content, page text and settings, newest first.
     * "Added" = never edited since it was created; otherwise "Edited".
     *
     * @param  list<array{label: string, icon: string, updated: ?Carbon, url: string, note: ?string}>  $settings  from settings()
     * @return list<array{title: string, where: string, icon: string, at: Carbon, added: bool, url: string}>
     */
    public static function recent(array $settings): array
    {
        $items = collect();

        foreach (AdminPanel::resources() as $slug => $resource) {
            $model = $resource::model();
            $latest = $resource::query()->whereNotNull('updated_at')
                ->orderByDesc('updated_at')->orderByDesc((new $model)->getKeyName())
                ->limit(self::RECENT_SIZE)->get();

            foreach ($latest as $item) {
                $items->push([
                    'title' => $resource::title($item),
                    'where' => $resource::label(),
                    'icon' => $resource::icon(),
                    'at' => $item->updated_at,
                    'added' => $item->created_at !== null && $item->created_at->eq($item->updated_at),
                    'url' => route('admin.resources.show', [$slug, $item->getKey()]),
                ]);
            }
        }

        $pageRows = SiteSetting::query()->where('group', 'pages')->whereIn('key', array_keys(PageContent::PAGES))
            ->whereNotNull('updated_at')->orderByDesc('updated_at')->limit(self::RECENT_SIZE)->get();
        foreach ($pageRows as $row) {
            $items->push([
                'title' => PageEditor::label($row->key),
                'where' => 'Page text',
                'icon' => 'layout',
                'at' => $row->updated_at,
                'added' => $row->created_at !== null && $row->created_at->eq($row->updated_at),
                'url' => route('admin.pages.edit', $row->key),
            ]);
        }

        foreach ($settings as $row) {
            if ($row['updated'] !== null && $row['note'] === null) {   // settings forms (page text is listed per page above)
                $items->push([
                    'title' => $row['label'],
                    'where' => 'Settings',
                    'icon' => $row['icon'],
                    'at' => $row['updated'],
                    'added' => false,
                    'url' => $row['url'],
                ]);
            }
        }

        return $items->sortByDesc(fn ($item) => $item['at']->getTimestamp())->take(self::RECENT_SIZE)->values()->all();
    }

    /**
     * Shortcuts to everyday tasks. Only links to pages that exist are listed.
     *
     * @return list<array{label: string, icon: string, url: string, external?: bool}>
     */
    public static function quickLinks(int $unread): array
    {
        $links = [[
            'label' => $unread > 0 ? 'Read new enquiries' : 'Open the inbox',
            'icon' => 'inbox',
            'url' => $unread > 0 ? route('admin.enquiries.index', ['status' => 'unread']) : route('admin.enquiries.index'),
        ]];

        $add = [
            'notices' => ['Post a notice', 'megaphone'],
            'department-events' => ['Add a department event', 'calendar'],
            'faculty' => ['Add a faculty member', 'users'],
            'gallery' => ['Add a gallery photo', 'image'],
        ];
        $resources = AdminPanel::resources();
        foreach ($add as $slug => [$label, $icon]) {
            if (isset($resources[$slug]) && $resources[$slug]::canCreate()) {
                $links[] = ['label' => $label, 'icon' => $icon, 'url' => route('admin.resources.create', $slug)];
            }
        }

        $links[] = ['label' => 'Edit page text', 'icon' => 'layout', 'url' => route('admin.pages.index')];
        if (isset(AdminPanel::settingsPages()[ContactDetails::slug()])) {
            $links[] = ['label' => 'Contact details', 'icon' => 'phone', 'url' => route('admin.settings.edit', ContactDetails::slug())];
        }
        $links[] = ['label' => 'View website', 'icon' => 'globe', 'url' => route('home'), 'external' => true];

        return $links;
    }

    /** Latest save of any value the settings form edits ("group.key[.more]" field names). */
    private static function settingsUpdated(string $page): ?Carbon
    {
        /** @var class-string<SettingsPage> $page */
        $pairs = collect($page::fields())
            ->map(fn (Field $field) => explode('.', $field->name, 3))
            ->filter(fn (array $parts) => count($parts) >= 2)
            ->map(fn (array $parts) => [$parts[0], $parts[1]])
            ->unique(fn (array $pair) => implode('.', $pair))
            ->values();

        if ($pairs->isEmpty()) {
            return null;
        }

        $updated = SiteSetting::query()
            ->where(function ($query) use ($pairs) {
                foreach ($pairs as [$group, $key]) {
                    $query->orWhere(fn ($q) => $q->where('group', $group)->where('key', $key));
                }
            })
            ->max('updated_at');

        return $updated ? Carbon::parse($updated) : null;
    }

    /** Top of the chart's scale: at least 1, rounded up to a readable number. */
    private static function niceCeiling(int $max): int
    {
        if ($max <= 5) {
            return max(1, $max);
        }
        $step = $max <= 20 ? 5 : ($max <= 100 ? 10 : 10 ** (int) floor(log10($max)));

        return (int) (ceil($max / $step) * $step);
    }
}
