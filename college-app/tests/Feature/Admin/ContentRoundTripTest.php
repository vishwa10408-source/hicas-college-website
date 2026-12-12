<?php

namespace Tests\Feature\Admin;

use App\Admin\AdminPanel;
use App\Admin\PageEditor;
use App\Admin\SettingsStore;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSiteContent;
use Tests\Feature\Admin\Concerns\BuildsAdminForms;
use Tests\TestCase;

/**
 * Every admin form opens with the real content, and saving it without changes
 * leaves the content exactly as it was (no data lost, reordered or retyped).
 */
class ContentRoundTripTest extends TestCase
{
    use BuildsAdminForms;
    use RefreshDatabase;
    use SeedsSiteContent;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_every_module_list_add_view_and_edit_page_opens(): void
    {
        $this->actingAs($this->admin());

        foreach (AdminPanel::resources() as $slug => $resource) {
            $this->get(route('admin.resources.index', $slug))->assertOk()->assertSee($resource::label());

            $item = $resource::query()->orderBy('id')->first();
            if ($item === null) {
                // e.g. newsletters: none published yet, so the list shows its empty state
                $this->get(route('admin.resources.index', $slug))->assertSee('No '.strtolower($resource::label()).' yet.');
            } else {
                $this->get(route('admin.resources.show', [$slug, $item->getKey()]))->assertOk();
                $this->get(route('admin.resources.edit', [$slug, $item->getKey()]))->assertOk()->assertSee('Save changes');
            }

            $resource::canCreate()
                ? $this->get(route('admin.resources.create', $slug))->assertOk()
                : $this->get(route('admin.resources.create', $slug))->assertNotFound();
        }
    }

    public function test_saving_every_module_entry_unchanged_keeps_it_identical(): void
    {
        $this->actingAs($this->admin());

        foreach (AdminPanel::resources() as $slug => $resource) {
            foreach ($resource::query()->orderBy('id')->get() as $item) {
                $before = collect($item->getAttributes())->except(['updated_at'])->all();
                $values = collect($resource::allFields())->mapWithKeys(fn ($f) => [$f->name => $resource::formValue($item, $f)])->all();

                $this->put(route('admin.resources.update', [$slug, $item->getKey()]), $this->formInput($resource::allFields(), $values))
                    ->assertSessionHasNoErrors()
                    ->assertRedirect(route('admin.resources.index', $slug));

                $after = collect($item->fresh()->getAttributes())->except(['updated_at'])->all();
                $this->assertSame($before, $after, "{$slug} #{$item->getKey()} changed when saved unchanged");
            }
        }
    }

    public function test_saving_every_settings_page_unchanged_keeps_the_content_identical(): void
    {
        $this->actingAs($this->admin());
        $before = $this->settings();

        foreach (AdminPanel::settingsPages() as $slug => $page) {
            $this->get(route('admin.settings.edit', $slug))->assertOk()->assertSee($page::label());

            $values = app(SettingsStore::class)->get(array_map(fn ($f) => $f->name, $page::fields()));
            $this->put(route('admin.settings.update', $slug), $this->formInput($page::fields(), $values))
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('admin.settings.edit', $slug));
        }

        $this->assertSame($before, $this->settings());
    }

    public function test_saving_every_page_text_form_unchanged_keeps_the_content_identical(): void
    {
        $this->actingAs($this->admin());
        $before = $this->settings();

        $this->get(route('admin.pages.index'))->assertOk();
        foreach (array_keys(PageContent::PAGES) as $page) {
            $fields = PageEditor::fields($page);
            $this->assertNotEmpty($fields, $page);
            $this->get(route('admin.pages.edit', $page))->assertOk()->assertSee('Save changes');

            $values = app(SettingsStore::class)->get(array_map(fn ($f) => $f->name, $fields));
            $this->put(route('admin.pages.update', $page), $this->formInput($fields, $values))
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('admin.pages.edit', $page));
        }

        $this->assertSame($before, $this->settings());
    }

    public function test_submitting_the_rendered_forms_unchanged_keeps_everything_identical(): void
    {
        // the forms exactly as a browser sends them (blank "add" items, drop-downs, hidden fields)
        $this->actingAs($this->admin());
        $settings = $this->settings();

        $urls = array_merge(
            array_map(fn ($page) => route('admin.pages.edit', $page), array_keys(PageContent::PAGES)),
            array_map(fn ($slug) => route('admin.settings.edit', $slug), array_keys(AdminPanel::settingsPages())),
        );
        foreach ($urls as $url) {
            [$action, $data] = $this->renderedForm($url);
            $this->post($action, $data)->assertSessionHasNoErrors()->assertRedirect($url);
        }
        $this->assertSame($settings, $this->settings());

        foreach (AdminPanel::resources() as $slug => $resource) {
            foreach ($resource::query()->orderBy('id')->limit(5)->get() as $item) {
                $before = collect($item->getAttributes())->except(['updated_at'])->all();
                [$action, $data] = $this->renderedForm(route('admin.resources.edit', [$slug, $item->getKey()]));
                $this->post($action, $data)->assertSessionHasNoErrors();
                $this->assertSame($before, collect($item->fresh()->getAttributes())->except(['updated_at'])->all(), "{$slug} #{$item->getKey()}");
            }
        }
    }

    public function test_the_page_editor_covers_every_text_of_every_page(): void
    {
        // every value in config/pages.php must be reachable through some form field
        $covered = [];
        foreach (array_keys(PageContent::PAGES) as $page) {
            foreach (PageEditor::fields($page) as $field) {
                $covered[] = $field->name;
            }
        }
        $leaves = [];
        $walk = function ($value, string $path) use (&$walk, &$leaves) {
            if (is_array($value) && ! array_is_list($value)) {
                foreach ($value as $k => $v) {
                    $walk($v, "{$path}.{$k}");
                }

                return;
            }
            $leaves[] = $path;     // a text, or a whole list edited by one field
        };
        foreach (require config_path('pages.php') as $page => $content) {
            $walk($content, "pages.{$page}");
        }

        $this->assertSame([], array_values(array_diff($leaves, $covered)));
    }

    // ---------------------------------------------------------------------------------

    /** All stored settings, decoded. */
    private function settings(): array
    {
        return SiteSetting::query()->orderBy('group')->orderBy('key')->get()
            ->mapWithKeys(fn ($s) => [$s->group.'.'.$s->key => $s->value])->all();
    }
}
