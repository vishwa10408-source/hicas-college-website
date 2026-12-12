<?php

namespace Tests\Feature\Admin;

use App\Admin\AdminPanel;
use App\Admin\Dashboard;
use App\Models\Announcement;
use App\Models\Enquiry;
use App\Models\FacultyMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/** M5: the admin dashboard - every number is counted from the database. */
class DashboardTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSiteContent;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function dashboard(): string
    {
        return $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()->getContent();
    }

    private function stat(string $html, string $name): ?int
    {
        return preg_match('~data-stat="'.preg_quote($name, '~').'">(\d+)<~', $html, $m) ? (int) $m[1] : null;
    }

    private function moduleCount(string $html, string $slug): ?int
    {
        return preg_match('~data-module="'.preg_quote($slug, '~').'">.*?adm-meter__num">(\d+)<~s', $html, $m) ? (int) $m[1] : null;
    }

    public function test_the_dashboard_is_for_signed_in_admins_only(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_enquiry_numbers_come_from_the_database_and_link_to_the_inbox(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 12:00:00'));
        Enquiry::factory()->count(2)->create(['created_at' => now()->subDay()]);          // unread, this week
        Enquiry::factory()->read()->create(['created_at' => now()->subDays(3)]);           // read, this week
        Enquiry::factory()->create(['created_at' => now()->subDays(10)]);                  // unread, older
        Enquiry::factory()->read()->create(['created_at' => now()->subDays(60)]);          // read, before the chart

        $html = $this->dashboard();

        $this->assertSame(5, $this->stat($html, 'enquiries-total'));
        $this->assertSame(3, $this->stat($html, 'enquiries-unread'));
        $this->assertSame(3, $this->stat($html, 'enquiries-week'));
        $this->assertStringContainsString('href="'.e(route('admin.enquiries.index', ['status' => 'unread'])).'"', $html);
        $this->assertStringContainsString('href="'.e(route('admin.enquiries.index', ['period' => '7'])).'"', $html);

        // the "this week" card and the inbox filter it links to agree
        $this->get(route('admin.enquiries.index', ['period' => '7']))->assertSee('Showing 1–3 of 3');
        $this->get(route('admin.enquiries.index', ['status' => 'unread']))->assertSee('Showing 1–3 of 3');

        // chart: 8 weeks of 7 days, oldest first; the 60-day-old enquiry is outside it
        preg_match('~data-chart-table>.*?</table>~s', $html, $table);
        preg_match_all('~<td>(\d+)</td>~', $table[0], $counts);
        $this->assertSame(['0', '0', '0', '0', '0', '0', '1', '3'], $counts[1]);
        $this->assertStringContainsString('data-tip="5 Dec – 12 Dec: 3 enquiries"', $html);
        $this->assertStringNotContainsString('No enquiries in the last', $html);
    }

    public function test_latest_enquiries_show_the_five_newest_with_links(): void
    {
        $enquiries = collect(range(1, 7))->map(fn ($i) => Enquiry::factory()->create([
            'subject' => "Question number {$i}",
            'created_at' => now()->subHours(10 - $i),
        ]));

        $html = $this->dashboard();
        preg_match('~data-latest-enquiries>.*?</ul>~s', $html, $list);

        foreach ($enquiries->slice(2) as $enquiry) {
            $this->assertStringContainsString('href="'.route('admin.enquiries.show', $enquiry).'"', $list[0]);
        }
        $this->assertStringNotContainsString('Question number 1<', $list[0]);
        $this->assertStringNotContainsString('Question number 2<', $list[0]);
        $this->assertLessThan(strpos($list[0], 'Question number 6'), strpos($list[0], 'Question number 7'));   // newest first
    }

    public function test_an_empty_inbox_says_so_instead_of_showing_numbers_it_does_not_have(): void
    {
        $html = $this->dashboard();

        $this->assertSame(0, $this->stat($html, 'enquiries-total'));
        $this->assertSame(0, $this->stat($html, 'enquiries-unread'));
        $this->assertSame(0, $this->stat($html, 'enquiries-week'));
        $this->assertStringContainsString('No enquiries yet.', $html);
        $this->assertStringContainsString('No enquiries in the last 8 weeks', $html);
        $this->assertStringContainsString('Open the inbox', $html);
    }

    public function test_content_numbers_match_every_module_and_change_with_the_database(): void
    {
        $html = $this->dashboard();
        $total = 0;

        foreach (AdminPanel::resources() as $slug => $resource) {
            $count = $resource::query()->count();
            $total += $count;
            $this->assertSame($count, $this->moduleCount($html, $slug), "count for {$slug}");
            $this->assertStringContainsString('href="'.route('admin.resources.index', $slug).'"', $html);
        }
        foreach (Dashboard::KEY_MODULES as $slug) {
            $this->assertSame(AdminPanel::resources()[$slug]::query()->count(), $this->stat($html, "content-{$slug}"), "card for {$slug}");
        }
        $this->assertSame($total, $this->stat($html, 'content-total'));
        $this->assertGreaterThan(0, $total);

        $before = Announcement::query()->count();
        Announcement::query()->create(['date' => '2026-12-20', 'tag' => 'Notice', 'title' => 'A brand new notice', 'text' => 'Details.']);
        FacultyMember::query()->first()->delete();

        $html = $this->get(route('admin.dashboard'))->getContent();
        $this->assertSame($before + 1, $this->stat($html, 'content-notices'));
        $this->assertSame($before + 1, $this->moduleCount($html, 'notices'));
        $this->assertSame(FacultyMember::query()->count(), $this->stat($html, 'content-faculty'));
        $this->assertSame($total, $this->stat($html, 'content-total'));   // +1 notice, -1 faculty member
    }

    public function test_recently_updated_and_last_change_show_the_latest_save(): void
    {
        $member = FacultyMember::query()->first();
        $this->travel(2)->hours();
        $member->update(['name' => 'Dr. Renamed For The Test']);

        $html = $this->dashboard();
        preg_match('~data-recent>.*?</ul>~s', $html, $recent);
        preg_match('~<li>.*?</li>~s', $recent[0], $first);

        $this->assertStringContainsString('Dr. Renamed For The Test', $first[0]);
        $this->assertStringContainsString('href="'.route('admin.resources.show', ['faculty', $member->id]).'"', $first[0]);
        $this->assertStringContainsString('Faculty members · edited', $first[0]);
        $this->assertMatchesRegularExpression('~data-last-change>Website content last changed\s*<time[^>]*>[^<]+</time>:\s*<a href="'.preg_quote(route('admin.resources.show', ['faculty', $member->id]), '~').'">Faculty members: Dr\. Renamed For The Test</a>~', $html);
    }

    public function test_page_text_and_settings_show_when_they_were_last_saved(): void
    {
        $html = $this->dashboard();
        preg_match('~data-settings>.*?</ul>~s', $html, $list);

        foreach (array_keys(AdminPanel::settingsPages()) as $slug) {
            $this->assertStringContainsString('href="'.route('admin.settings.edit', $slug).'"', $list[0]);
        }
        $this->assertStringContainsString('href="'.route('admin.pages.index').'"', $list[0]);
        $this->assertStringContainsString('16 pages · saved', $list[0]);
        $this->assertStringContainsString('<time datetime=', $list[0]);
    }

    public function test_every_dashboard_link_into_the_admin_area_opens(): void
    {
        Enquiry::factory()->create();
        $html = $this->dashboard();

        preg_match_all('~href="('.preg_quote(url('/admin'), '~').'[^"#]*)~', $html, $m);
        $links = array_unique(array_map('html_entity_decode', $m[1]));
        $this->assertGreaterThan(30, count($links));

        foreach ($links as $link) {
            $this->get($link)->assertOk();
        }
    }

    public function test_admin_times_are_shown_in_local_time(): void
    {
        $enquiry = Enquiry::factory()->create(['created_at' => Carbon::parse('2026-12-12 11:43:00', 'UTC')]);

        $this->actingAs($this->admin())->get(route('admin.enquiries.index'))->assertSee('5:13 PM');
        $this->get(route('admin.enquiries.show', $enquiry))->assertSee('12 December 2026, 5:13 PM');
    }
}
