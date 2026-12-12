<?php

namespace App\Admin;

use App\Models\Enquiry;

/**
 * Every admin module, in sidebar order. Adding a module = one line here.
 */
final class AdminPanel
{
    /** Sidebar group order (the dashboard's content table uses the same order). */
    public const GROUP_ORDER = ['Inbox', 'Department', 'Website pages', 'News & events', 'SPYDER & HiLARICAS', 'Media & recognition', 'Settings'];

    /** @return array<string, class-string<resource>> slug => resource */
    public static function resources(): array
    {
        $list = [
            Resources\FacultyResource::class,
            Resources\ResearchProfileResource::class,
            Resources\ProgrammeResource::class,
            Resources\ManagementResource::class,
            Resources\AnnouncementResource::class,
            Resources\DepartmentEventResource::class,
            Resources\FeaturedEventResource::class,
            Resources\NewsletterResource::class,
            Resources\DownloadResource::class,
            Resources\LearningResourceResource::class,
            Resources\SpyderEventResource::class,
            Resources\HilaricasEventResource::class,
            Resources\GalleryPhotoResource::class,
            Resources\AchievementResource::class,
            Resources\RankingResource::class,
            Resources\RecruiterResource::class,
        ];

        return collect($list)->mapWithKeys(fn ($r) => [$r::slug() => $r])->all();
    }

    /** @return array<string, class-string<Settings\SettingsPage>> slug => settings page */
    public static function settingsPages(): array
    {
        $list = [
            Settings\DepartmentProfile::class,
            Settings\ContactDetails::class,
            Settings\SpyderDetails::class,
            Settings\HilaricasDetails::class,
            Settings\SectionSources::class,
        ];

        return collect($list)->mapWithKeys(fn ($s) => [$s::slug() => $s])->all();
    }

    /**
     * Sidebar: group heading => list of [label, icon, url, active-pattern].
     *
     * @return array<string, list<array{label: string, icon: string, url: string, active: bool, badge?: int}>>
     */
    public static function navigation(): array
    {
        $nav = [];
        $current = request()->route('resource') ?? request()->route('page');

        $nav['Inbox'][] = [
            'label' => 'Enquiries', 'icon' => 'inbox',
            'url' => route('admin.enquiries.index'),
            'active' => request()->routeIs('admin.enquiries.*'),
            'badge' => Enquiry::query()->unread()->count(),   // unread enquiries
        ];

        foreach (self::settingsPages() as $slug => $page) {
            $nav[$page::group()][] = [
                'label' => $page::label(), 'icon' => $page::icon(),
                'url' => route('admin.settings.edit', $slug),
                'active' => request()->routeIs('admin.settings.*') && $current === $slug,
            ];
        }
        $nav['Website pages'][] = [
            'label' => 'Page text & banners', 'icon' => 'layout',
            'url' => route('admin.pages.index'),
            'active' => request()->routeIs('admin.pages.*'),
        ];
        foreach (self::resources() as $slug => $resource) {
            $nav[$resource::group()][] = [
                'label' => $resource::label(), 'icon' => $resource::icon(),
                'url' => route('admin.resources.index', $slug),
                'active' => request()->routeIs('admin.resources.*') && $current === $slug,
            ];
        }

        uksort($nav, fn ($a, $b) => self::groupPosition($a) <=> self::groupPosition($b));

        return $nav;
    }

    public static function groupPosition(string $group): int
    {
        $i = array_search($group, self::GROUP_ORDER, true);

        return $i === false ? 99 : $i;
    }
}
