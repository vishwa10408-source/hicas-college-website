<?php

namespace Tests\Feature\Admin;

use App\Admin\PageEditor;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\SiteContent;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\SeedsSiteContent;
use Tests\Feature\Admin\Concerns\BuildsAdminForms;
use Tests\TestCase;

/**
 * The body text of Programme, Labs & Facilities, Careers, Student Corner, News, Contact,
 * Events and Faculty is stored in the database and edited in Page text & banners:
 * a change saved through the real admin form shows on the public page at once.
 */
class PageBodyContentTest extends TestCase
{
    use BuildsAdminForms;
    use RefreshDatabase;
    use SeedsSiteContent;

    /**
     * Saves the page-text form of $page with the given changes, exactly as the admin would.
     *
     * @param  array<string, string|callable>  $changes  field name => new value, or a callback that changes a list
     */
    private function savePage(string $page, array $changes): TestResponse
    {
        $fields = PageEditor::fields($page);
        $input = $this->storedFormInput($fields);
        foreach ($changes as $name => $value) {
            $field = collect($fields)->firstWhere('name', $name);
            $this->assertNotNull($field, "no form field {$name}");
            $input[$field->key()] = is_callable($value) ? $value($input[$field->key()], $field) : $value;
        }

        return $this->put(route('admin.pages.update', $page), $input);
    }

    /** Sets sub-field $sub of item $index in a list (repeater) input. */
    private function item(int $index, string $sub, string $value): callable
    {
        return function (array $items, $field) use ($index, $sub, $value) {
            $key = collect($field->fields)->firstWhere('name', $sub)->key();
            $items[$index][$key] = $value;

            return $items;
        };
    }

    public static function pages(): array
    {
        return [
            'programme' => ['programme', 'pages.programme.curriculum.title', 'programme'],
            'facilities' => ['facilities', 'pages.facilities.tools.title', 'facilities'],
            'careers' => ['careers', 'pages.careers.roles.title', 'careers'],
            'student corner' => ['student-life', 'pages.student-life.first_year.title', 'student-life'],
            'news' => ['news', 'pages.news.faq.title', 'news'],
            'contact' => ['contact', 'pages.contact.guide.title', 'contact'],
            'events' => ['events', 'pages.events.prizes.title', 'events'],
            'faculty' => ['faculty', 'pages.faculty.support.title', 'faculty'],
        ];
    }

    #[DataProvider('pages')]
    public function test_an_admin_edit_of_the_page_body_shows_on_the_page(string $page, string $field, string $route): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $old = (string) data_get(config('pages'), substr($field, 6));
        $this->get(route($route))->assertOk()->assertSee($old);

        $this->savePage($page, [$field => 'Edited by the admin panel test'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.pages.edit', $page));

        $this->assertDatabaseHas('site_settings', ['group' => 'pages', 'key' => $page]);
        $this->get(route($route))->assertOk()
            ->assertSee('Edited by the admin panel test')
            ->assertDontSee($old);
    }

    public function test_list_items_links_and_photos_of_the_page_body_are_edited_too(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        // a card in a list, and its link (Student Corner coding activities)
        $this->savePage('student-life', [
            'pages.student-life.coding.items' => function ($items, $field) {
                $items = $this->item(0, 'title', 'Debugging marathon')($items, $field);

                return $this->item(0, 'link', 'contact')($items, $field);
            },
        ])->assertSessionHasNoErrors();
        $html = $this->get(route('student-life'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('~<a class="card card--hover" href="'.preg_quote(route('contact'), '~').'">\s*<span class="card__icon">.*?Debugging marathon~s', $html);

        // a question and an answer with an email link (News FAQ)
        $this->savePage('news', ['pages.news.faq.items' => $this->item(0, 'question', 'Who answers questions?')])->assertSessionHasNoErrors();
        $this->savePage('news', [
            'pages.news.faq.items' => $this->item(1, 'answer', 'Write to [the office](mailto:office@example.org).'),
        ])->assertSessionHasNoErrors();
        $this->get(route('news'))->assertOk()
            ->assertSee('Who answers questions?')
            ->assertSee('<a href="mailto:office@example.org">the office</a>', false);

        // an address over several lines, and a card without a link (Contact)
        $this->savePage('contact', [
            'pages.contact.cards' => function ($items, $field) {
                $items = $this->item(0, 'text', "Line one\nLine two")($items, $field);
                $items = $this->item(0, 'link', '')($items, $field);

                return $this->item(0, 'link_text', '')($items, $field);
            },
        ])->assertSessionHasNoErrors();
        $this->get(route('contact'))->assertOk()
            ->assertSee('<p>Line one<br>Line two</p>', false)
            ->assertDontSee('Open in Google Maps');

        // a heading that names the current SPYDER edition (Events, with a placeholder)
        $this->savePage('events', ['pages.events.organisers.ug_heading' => 'UG team of {spyder_name}'])->assertSessionHasNoErrors();
        $this->get(route('events'))->assertOk()->assertSee('UG team of '.config('spyder.name'));

        // the Head of the Department card is shared by About and Faculty
        $this->savePage('faculty', ['pages.faculty.hod_card.text' => 'The HOD leads the department.'])->assertSessionHasNoErrors();
        $this->get(route('about'))->assertOk()->assertSee('The HOD leads the department.');
        $this->get(route('faculty'))->assertOk()->assertSee('The HOD leads the department.');
    }

    public function test_links_in_page_text_are_checked(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $before = SiteSetting::query()->where(['group' => 'pages', 'key' => 'news'])->value('value');

        $this->savePage('news', ['pages.news.faq.items' => $this->item(0, 'answer', 'Write to [us](mailto:not-an-email).')])
            ->assertSessionHasErrors();
        $this->savePage('student-life', ['pages.student-life.coding.items' => $this->item(0, 'link', 'no-such-page')])
            ->assertSessionHasErrors();
        $this->savePage('news', ['pages.news.downloads.lede' => 'For {no_such_placeholder} participants.'])
            ->assertSessionHasErrors();

        $this->assertSame($before, SiteSetting::query()->where(['group' => 'pages', 'key' => 'news'])->value('value'));
    }

    public function test_a_stored_page_without_newer_sections_shows_them_from_the_defaults(): void
    {
        // a database saved before a section existed: the page still shows it, and the seeder stores it
        $row = SiteSetting::query()->where(['group' => 'pages', 'key' => 'careers'])->firstOrFail();
        $value = $row->value;
        $value['roles']['title'] = 'Kept: edited earlier';
        unset($value['interview']);
        $row->update(['value' => $value]);
        cache()->flush();

        $this->get(route('careers'))->assertOk()
            ->assertSee('Kept: edited earlier')
            ->assertSee('Your interview preparation checklist');

        $this->seed(ContentSeeder::class);
        $stored = $row->fresh()->value;
        $this->assertSame('Kept: edited earlier', $stored['roles']['title']);
        $this->assertArrayHasKey('interview', $stored);
        $this->assertSame(array_keys((require config_path('pages.php'))['careers']), array_keys($stored));
    }

    public function test_missing_keys_are_merged_without_touching_stored_values_or_lists(): void
    {
        $merged = SiteContent::withMissingKeys(
            ['a' => 'stored', 'list' => ['x'], 'extra' => 1],
            ['a' => 'default', 'b' => 'new', 'list' => ['y', 'z']],
        );

        $this->assertSame(['a' => 'stored', 'b' => 'new', 'list' => ['x'], 'extra' => 1], $merged);
    }
}
