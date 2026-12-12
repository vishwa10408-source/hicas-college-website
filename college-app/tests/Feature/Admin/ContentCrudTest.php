<?php

namespace Tests\Feature\Admin;

use App\Admin\PageEditor;
use App\Admin\Settings\ContactDetails;
use App\Admin\Settings\DepartmentProfile;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Download;
use App\Models\FacultyMember;
use App\Models\GalleryPhoto;
use App\Models\Programme;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\Concerns\SeedsSiteContent;
use Tests\Feature\Admin\Concerns\BuildsAdminForms;
use Tests\TestCase;

/** Add / view / edit / delete, uploads, validation and access rules of the content modules. */
class ContentCrudTest extends TestCase
{
    use BuildsAdminForms;
    use RefreshDatabase;
    use SeedsSiteContent;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function signIn(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        return $admin;
    }

    private function stored(?string $path): bool
    {
        return $path !== null && Storage::disk('public')->exists(Str::after($path, 'storage/'));
    }

    // ---- access --------------------------------------------------------------------

    public function test_guests_and_non_admins_cannot_use_the_content_modules(): void
    {
        $urls = [
            route('admin.resources.index', 'faculty'), route('admin.resources.create', 'gallery'),
            route('admin.settings.edit', 'department'), route('admin.pages.index'), route('admin.pages.edit', 'home'),
        ];
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post(route('admin.resources.store', 'faculty'), ['name' => 'X', 'designation' => 'Y'])->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create());   // signed in, but not an admin
        $this->get($urls[0])->assertForbidden();
        $this->actingAs(User::factory()->create());   // the refused account was signed out; try again
        $this->delete(route('admin.resources.destroy', ['faculty', FacultyMember::query()->value('id')]))->assertForbidden();
        $this->assertSame(14, FacultyMember::query()->count());
    }

    public function test_unknown_modules_pages_and_entries_are_not_found(): void
    {
        $this->signIn();
        $this->get('/admin/content/users')->assertNotFound();
        $this->get('/admin/settings/database')->assertNotFound();
        $this->get('/admin/pages/admin')->assertNotFound();
        $this->get(route('admin.resources.edit', ['faculty', 999999]))->assertNotFound();
        $this->get('/admin/content/faculty/abc')->assertNotFound();
    }

    public function test_courses_can_be_edited_but_not_added_or_deleted(): void
    {
        $this->signIn();
        $ug = Programme::query()->where('type', Programme::UG)->firstOrFail();

        $this->get(route('admin.resources.index', 'courses'))->assertOk()->assertDontSee('Add course')->assertDontSee('Delete');
        $this->get(route('admin.resources.create', 'courses'))->assertNotFound();
        $this->post(route('admin.resources.store', 'courses'), ['name' => 'X'])->assertNotFound();
        $this->delete(route('admin.resources.destroy', ['courses', $ug->id]))->assertNotFound();
        $this->assertSame(2, Programme::query()->count());
    }

    // ---- add / view / edit / delete with a photo ---------------------------------------

    public function test_a_faculty_member_can_be_added_viewed_edited_and_deleted_with_photo(): void
    {
        $this->signIn();

        $this->post(route('admin.resources.store', 'faculty'), [
            'name' => 'Dr. Test Member', 'designation' => 'Assistant Professor', 'qualification' => 'M.Sc., Ph.D.',
            'photo_upload' => UploadedFile::fake()->image('portrait.jpg', 900, 1200),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.resources.index', 'faculty'))
            ->assertSessionHas('status', 'Faculty member "Dr. Test Member" added.');

        $member = FacultyMember::query()->where('name', 'Dr. Test Member')->firstOrFail();
        $this->assertSame(15, $member->sort_order, 'added at the end of the list');
        $this->assertStringStartsWith('storage/uploads/faculty/', $member->photo);
        $this->assertStringEndsWith('.webp', $member->photo);
        $this->assertTrue($this->stored($member->photo));
        [$width] = getimagesizefromstring(Storage::disk('public')->get(Str::after($member->photo, 'storage/')));
        $this->assertSame(600, $width, 'resized to the module width');

        // the website shows it straight away
        $this->get(route('faculty'))->assertOk()->assertSee('Dr. Test Member')->assertSee($member->photo);

        // view + edit pages
        $this->get(route('admin.resources.show', ['faculty', $member->id]))->assertOk()->assertSee('M.Sc., Ph.D.');
        $this->get(route('admin.resources.edit', ['faculty', $member->id]))->assertOk()->assertSee($member->photo);

        // replace the photo: the old file is deleted
        $oldPhoto = $member->photo;
        $this->put(route('admin.resources.update', ['faculty', $member->id]), [
            'name' => 'Dr. Test Member', 'designation' => 'Associate Professor', 'sort_order' => 2,
            'photo_current' => $oldPhoto, 'photo_upload' => UploadedFile::fake()->image('new.png', 500, 500),
        ])->assertSessionHasNoErrors();
        $member->refresh();
        $this->assertSame('Associate Professor', $member->designation);
        $this->assertSame(2, $member->sort_order);
        $this->assertNotSame($oldPhoto, $member->photo);
        $this->assertFalse($this->stored($oldPhoto));
        $this->assertTrue($this->stored($member->photo));
        $this->get(route('faculty'))->assertSee('Associate Professor');

        // remove the photo
        $photo = $member->photo;
        $this->put(route('admin.resources.update', ['faculty', $member->id]), [
            'name' => 'Dr. Test Member', 'designation' => 'Associate Professor', 'sort_order' => 2,
            'photo_current' => $photo, 'photo_remove' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertNull($member->fresh()->photo);
        $this->assertFalse($this->stored($photo));

        // delete
        $this->delete(route('admin.resources.destroy', ['faculty', $member->id]))
            ->assertRedirect(route('admin.resources.index', 'faculty'))
            ->assertSessionHas('status', 'Faculty member "Dr. Test Member" deleted.');
        $this->assertNull(FacultyMember::query()->find($member->id));
        $this->get(route('faculty'))->assertDontSee('Dr. Test Member');
    }

    public function test_deleting_an_entry_never_deletes_the_sites_original_images(): void
    {
        $this->signIn();
        $member = FacultyMember::query()->whereNotNull('photo')->where('photo', 'like', 'assets/%')->firstOrFail();
        $this->assertFileExists(public_path($member->photo));

        $this->delete(route('admin.resources.destroy', ['faculty', $member->id]))->assertRedirect();

        $this->assertFileExists(public_path($member->photo));
    }

    public function test_an_achievement_photo_is_stored_in_two_sizes_and_shown_on_the_website(): void
    {
        $this->signIn();
        $fields = [
            'slug' => 'test-hackathon-2026', 'date' => '2026-11-20', 'category' => 'technical',
            'title' => 'Test Hackathon 2026', 'result' => 'First prize',
        ];

        // the photo is required for a new achievement
        $this->post(route('admin.resources.store', 'achievements'), $fields)->assertSessionHasErrors('image_upload');

        $this->post(route('admin.resources.store', 'achievements'), $fields + [
            'image_upload' => UploadedFile::fake()->image('team.jpg', 2400, 1800),
        ])->assertSessionHasNoErrors();

        $item = Achievement::query()->where('slug', 'test-hackathon-2026')->firstOrFail();
        $this->assertSame([760, 570], [$item->image_w, $item->image_h]);
        $this->assertTrue($this->stored($item->image_sm));
        $this->assertTrue($this->stored($item->image_lg));
        $this->get(route('achievements'))->assertSee('Test Hackathon 2026')->assertSee($item->image_sm);

        // the web address name must be unique
        $this->post(route('admin.resources.store', 'achievements'), $fields + [
            'image_upload' => UploadedFile::fake()->image('team.jpg', 800, 600),
        ])->assertSessionHasErrors('slug');

        $this->delete(route('admin.resources.destroy', ['achievements', $item->id]));
        $this->assertFalse($this->stored($item->image_sm));
        $this->assertFalse($this->stored($item->image_lg));
        $this->get(route('achievements'))->assertDontSee('Test Hackathon 2026');
    }

    public function test_image_uploads_are_validated(): void
    {
        $this->signIn();
        $base = ['collection' => 'photos', 'category' => array_key_first(config('gallery.categories')), 'caption' => 'Test photo'];

        $bad = [
            'a PDF' => UploadedFile::fake()->create('photo.pdf', 100, 'application/pdf'),
            'a script named .jpg' => UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo 1;'),
            'too large (6 MB)' => UploadedFile::fake()->image('big.jpg', 1000, 1000)->size(6000),
            'too small (40 px)' => UploadedFile::fake()->image('tiny.jpg', 40, 40),
        ];
        foreach ($bad as $case => $file) {
            $this->post(route('admin.resources.store', 'gallery'), $base + ['image_upload' => $file])
                ->assertSessionHasErrors('image_upload', null, 'default');
            $this->assertSame(0, GalleryPhoto::query()->where('caption', 'Test photo')->count(), $case);
        }
        $this->assertSame([], Storage::disk('public')->allFiles(), 'nothing stored for rejected files');
    }

    // ---- validation, links and documents ---------------------------------------------

    public function test_required_fields_and_links_are_checked(): void
    {
        $this->signIn();

        $this->post(route('admin.resources.store', 'faculty'), ['name' => '', 'designation' => ''])
            ->assertSessionHasErrors(['name', 'designation']);

        $notice = ['date' => '2026-12-01', 'title' => 'Test notice'];
        $this->post(route('admin.resources.store', 'notices'), $notice + ['link' => 'javascript:alert(1)'])->assertSessionHasErrors('link');
        $this->post(route('admin.resources.store', 'notices'), $notice + ['link' => 'no-such-page'])->assertSessionHasErrors('link');
        $this->post(route('admin.resources.store', 'notices'), $notice + ['link' => 'admin.dashboard'])->assertSessionHasErrors('link');
        $this->post(route('admin.resources.store', 'notices'), array_merge($notice, ['date' => '01/12/2026']))->assertSessionHasErrors('date');
        $this->assertSame(0, Announcement::query()->where('title', 'Test notice')->count());

        $this->post(route('admin.resources.store', 'notices'), $notice + ['link' => 'events#schedule'])->assertSessionHasNoErrors();
        $this->get(route('news'))->assertSee('Test notice')->assertSee(route('events').'#schedule');
    }

    public function test_a_download_can_be_an_uploaded_pdf(): void
    {
        $this->signIn();
        $pdf = UploadedFile::fake()->createWithContent('syllabus.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");

        $this->post(route('admin.resources.store', 'downloads'), [
            'title' => 'Test syllabus', 'meta' => 'PDF', 'icon' => 'file-text', 'url_upload' => $pdf,
        ])->assertSessionHasNoErrors();

        $download = Download::query()->where('title', 'Test syllabus')->firstOrFail();
        $this->assertStringStartsWith('storage/uploads/files/', $download->url);
        $this->assertTrue($this->stored($download->url));
        $this->get(route('news'))->assertSee('Test syllabus')->assertSee(asset($download->url));
    }

    public function test_list_search_and_filters(): void
    {
        $this->signIn();
        $member = FacultyMember::query()->orderBy('id')->firstOrFail();

        $this->get(route('admin.resources.index', ['faculty', 'q' => $member->name]))->assertOk()->assertSee($member->name)->assertSee('Showing 1–1 of 1');
        $this->get(route('admin.resources.index', ['faculty', 'q' => '%']))->assertOk()->assertSee('No faculty members match your search.');
        $this->get(route('admin.resources.index', ['faculty', 'q' => "' OR 1=1 --"]))->assertOk()->assertSee('No faculty members match your search.');

        $spyder = GalleryPhoto::query()->where('collection', 'spyder')->count();
        $this->get(route('admin.resources.index', ['gallery', 'collection' => 'spyder']))->assertOk()->assertSee("of {$spyder}");
        // an unknown filter value is ignored
        $this->get(route('admin.resources.index', ['gallery', 'collection' => 'x']))->assertOk()->assertSee('of '.GalleryPhoto::query()->count());
    }

    // ---- settings and page text ---------------------------------------------------------

    public function test_settings_changes_show_on_the_website_and_in_page_text(): void
    {
        $this->signIn();

        $input = $this->storedFormInput(DepartmentProfile::fields());
        $input['department__vision'] = 'A tested vision statement.';
        $this->put(route('admin.settings.update', 'department'), $input)->assertSessionHasNoErrors();
        $this->get(route('about'))->assertSee('A tested vision statement.');

        // the contact phone is a {phone} placeholder in the Contact banner
        $input = $this->storedFormInput(ContactDetails::fields());
        $input['department__contact__phone'] = '+91 99999 00000';
        $this->put(route('admin.settings.update', 'contact'), $input)->assertSessionHasNoErrors();
        $this->get(route('contact'))->assertSee('+91 99999 00000');
    }

    public function test_page_text_changes_show_immediately_and_are_escaped(): void
    {
        $this->signIn();
        $fields = PageEditor::fields('home');

        $input = $this->storedFormInput($fields);
        $input['pages__home__hero__title'] = 'Build *real* software at {college}';
        $input['pages__home__about__text'] = 'Plain <script>alert(1)</script> text with **bold**.';
        $this->put(route('admin.pages.update', 'home'), $input)->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Home page text saved. The website shows the changes now.');

        $this->get(route('home'))->assertOk()
            ->assertSee('Build <em>real</em> software at Hindusthan College of Arts &amp; Science', false)
            ->assertSee('Plain &lt;script&gt;alert(1)&lt;/script&gt; text with <strong>bold</strong>.', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_page_text_placeholders_and_links_are_checked(): void
    {
        $this->signIn();
        $input = $this->storedFormInput(PageEditor::fields('home'));

        $bad = $input;
        $bad['pages__home__hero__title'] = 'Welcome to {colege}';
        $this->put(route('admin.pages.update', 'home'), $bad)->assertSessionHasErrors('pages__home__hero__title');

        $bad = $input;
        $bad['pages__home__about__text'] = 'See [this](javascript:alert)';
        $this->put(route('admin.pages.update', 'home'), $bad)->assertSessionHasErrors('pages__home__about__text');

        $bad = $input;
        $bad['pages__home__quick__links'][0]['link'] = 'not-a-page';
        $this->put(route('admin.pages.update', 'home'), $bad)->assertSessionHasErrors('pages__home__quick__links.0.link');

        $bad = $input;
        $bad['pages__home__meta__description'] = '';
        $this->put(route('admin.pages.update', 'home'), $bad)->assertSessionHasErrors('pages__home__meta__description');

        $this->assertSame(config('pages.home.hero.title'), (require config_path('pages.php'))['home']['hero']['title']);
    }

    public function test_page_list_items_can_be_added_and_removed(): void
    {
        $this->signIn();
        $input = $this->storedFormInput(PageEditor::fields('faq'));
        $count = count($input['pages__faq__items']);

        $input['pages__faq__items'][0]['_delete'] = '1';
        $input['pages__faq__items'][] = ['question' => 'Is there a test question?', 'answer' => 'Yes, see [Contact](contact).'];
        $input['pages__faq__items'][] = ['question' => '', 'answer' => ''];   // the blank "add" row
        $this->put(route('admin.pages.update', 'faq'), $input)->assertSessionHasNoErrors();

        $items = SiteSetting::query()->where(['group' => 'pages', 'key' => 'faq'])->first()->value['items'];
        $this->assertCount($count, $items);
        $this->assertSame('Is there a test question?', end($items)['question']);
        $this->get(route('home'))->assertSee('Is there a test question?')
            ->assertSee('Yes, see <a href="'.route('contact').'">Contact</a>.', false)
            ->assertDontSee('What is B.Sc. Information Technology?');
    }

    public function test_page_photos_can_be_replaced_but_photo_sets_do_not_grow(): void
    {
        $this->signIn();
        $input = $this->storedFormInput(PageEditor::fields('faculty'));
        $input['pages__faculty__hero__image_upload'] = UploadedFile::fake()->image('banner.jpg', 2000, 1000);
        $this->put(route('admin.pages.update', 'faculty'), $input)->assertSessionHasNoErrors();

        $image = SiteSetting::query()->where(['group' => 'pages', 'key' => 'faculty'])->first()->value['hero']['image'];
        $this->assertStringStartsWith('storage/uploads/pages/', $image);
        $this->assertTrue($this->stored($image));
        $this->get(route('faculty'))->assertSee(asset($image));
        $this->assertFileExists(public_path('assets/images/spyder/spyder-2021-dais-lg.webp'), 'the original photo is kept');

        // replacing it again deletes the previous upload
        $input = $this->storedFormInput(PageEditor::fields('faculty'));
        $input['pages__faculty__hero__image_upload'] = UploadedFile::fake()->image('banner2.jpg', 1800, 900);
        $this->put(route('admin.pages.update', 'faculty'), $input)->assertSessionHasNoErrors();
        $this->assertFalse($this->stored($image));

        // the three Home banner photos stay three
        $input = $this->storedFormInput(PageEditor::fields('home'));
        $input['pages__home__hero__photos'][] = ['alt' => 'Extra photo', 'image_current' => 'assets/images/site/seminar-hall.jpg'];
        $this->put(route('admin.pages.update', 'home'), $input)->assertSessionHasNoErrors();
        $this->assertCount(3, SiteSetting::query()->where(['group' => 'pages', 'key' => 'home'])->first()->value['hero']['photos']);
    }
}
