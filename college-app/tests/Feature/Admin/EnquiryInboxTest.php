<?php

namespace Tests\Feature\Admin;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/** M4: the admin inbox for Contact page enquiries. */
class EnquiryInboxTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSiteContent;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_the_inbox_is_for_signed_in_admins_only(): void
    {
        $enquiry = Enquiry::factory()->create();
        $requests = [
            ['get', route('admin.enquiries.index')],
            ['get', route('admin.enquiries.show', $enquiry)],
            ['patch', route('admin.enquiries.read', $enquiry)],
            ['patch', route('admin.enquiries.unread', $enquiry)],
            ['delete', route('admin.enquiries.destroy', $enquiry)],
        ];

        foreach ($requests as [$method, $url]) {
            $this->$method($url)->assertRedirect(route('admin.login'));
        }

        // signed in, but not an admin: refused (and signed out, so sign in again for each try)
        $user = User::factory()->create();
        foreach ($requests as [$method, $url]) {
            $this->actingAs($user)->$method($url)->assertForbidden();
        }

        $this->assertModelExists($enquiry);
        $this->assertNull($enquiry->fresh()->read_at);
    }

    public function test_the_list_shows_enquiries_newest_first_with_the_unread_count(): void
    {
        Enquiry::factory()->read()->create(['subject' => 'Older question', 'created_at' => now()->subDays(3)]);
        Enquiry::factory()->create(['subject' => 'Newest question', 'name' => 'Arun K', 'created_at' => now()]);
        Enquiry::factory()->create(['subject' => 'Middle question', 'created_at' => now()->subDay()]);

        $html = $this->actingAs($this->admin())->get(route('admin.enquiries.index'))->assertOk()
            ->assertSee('3 enquiries, <strong>2 unread</strong>', false)
            ->assertSee('<span class="adm-side__count">2<span class="adm-sr"> unread</span></span>', false)
            ->assertSeeInOrder(['Newest question', 'Middle question', 'Older question'])
            ->getContent();

        $this->assertSame(2, substr_count($html, '<tr class="is-unread">'));
        $this->assertSame(2, substr_count($html, 'adm-badge--new">Unread'));
    }

    public function test_the_list_can_be_searched_and_filtered(): void
    {
        Enquiry::factory()->create(['name' => 'Meena S', 'subject' => 'Fees', 'message' => 'What are the fees?']);
        Enquiry::factory()->read()->create(['email' => 'karthik@example.org', 'subject' => 'Hostel', 'message' => 'Is there a hostel?']);
        Enquiry::factory()->create(['subject' => 'SPYDER registration', 'message' => 'How do I register for 100% of the events?', 'created_at' => now()->subDays(40)]);

        $this->actingAs($this->admin());
        $list = fn (array $query) => $this->get(route('admin.enquiries.index', $query))->assertOk();

        $list(['q' => 'meena'])->assertSee('Fees')->assertDontSee('Hostel')->assertDontSee('SPYDER registration');
        $list(['q' => 'karthik@'])->assertSee('Hostel')->assertDontSee('Fees');
        $list(['q' => 'hostel?'])->assertSee('Hostel');                       // message text
        $list(['q' => '100%'])->assertSee('SPYDER registration')->assertDontSee('Fees');   // % matched literally
        $list(['q' => '%'])->assertSee('SPYDER registration')->assertDontSee('Fees');
        $list(['status' => 'read'])->assertSee('Hostel')->assertDontSee('Fees');
        $list(['status' => 'unread'])->assertSee('Fees')->assertSee('SPYDER registration')->assertDontSee('Hostel');
        $list(['period' => '30'])->assertSee('Fees')->assertSee('Hostel')->assertDontSee('SPYDER registration');
        $list(['period' => '30', 'status' => 'unread'])->assertSee('Fees')->assertDontSee('Hostel')->assertDontSee('SPYDER registration');
        $list(['q' => 'nothing like this'])->assertSee('No enquiries match your search.');
        // unknown filter values are ignored
        $list(['status' => 'bogus', 'period' => '9999'])->assertSee('Fees')->assertSee('Hostel')->assertSee('SPYDER registration');
    }

    public function test_the_list_has_pages_of_twenty(): void
    {
        Enquiry::factory()->count(25)->sequence(fn ($s) => ['subject' => 'Question '.str_pad((string) $s->index, 2, '0', STR_PAD_LEFT), 'created_at' => now()->subMinutes($s->index)])->create();
        $this->actingAs($this->admin());

        $first = $this->get(route('admin.enquiries.index'))->assertOk()
            ->assertSee('Showing 1–20 of 25')->assertSee('Page 1 of 2')
            ->assertSee('Question 00')->assertSee('Question 19')->assertDontSee('Question 20');
        $this->assertStringContainsString('page=2', $first->getContent());

        $this->get(route('admin.enquiries.index', ['page' => 2]))->assertOk()
            ->assertSee('Showing 21–25 of 25')->assertSee('Question 24')->assertDontSee('Question 19');

        // filters stay when moving between pages
        $html = $this->get(route('admin.enquiries.index', ['status' => 'unread']))->getContent();
        $this->assertStringContainsString('status=unread&amp;page=2', $html);
    }

    public function test_opening_an_enquiry_shows_everything_and_marks_it_read(): void
    {
        $enquiry = Enquiry::factory()->create([
            'name' => 'Divya P', 'email' => 'divya@example.org', 'phone' => '+91 90000 12345',
            'subject' => 'Lab timings', 'message' => "First line\nSecond line", 'ip_address' => '203.0.113.9',
        ]);

        $this->actingAs($this->admin())->get(route('admin.enquiries.show', $enquiry))->assertOk()
            ->assertSee('Divya P')
            ->assertSee('<a href="mailto:divya@example.org?subject=Re%3A%20Lab%20timings">divya@example.org</a>', false)
            ->assertSee('<a href="tel:+919000012345">+91 90000 12345</a>', false)
            ->assertSee('Lab timings')
            ->assertSee("First line\nSecond line")
            ->assertSee('203.0.113.9')
            ->assertSee('Mark as unread')
            ->assertSee('data-confirm="Delete the enquiry from Divya P', false);

        $this->assertNotNull($enquiry->fresh()->read_at);
        $this->get(route('admin.enquiries.index'))->assertSee('0 unread');
    }

    public function test_enquiry_text_is_shown_as_text_never_as_html(): void
    {
        $enquiry = Enquiry::factory()->create([
            'name' => "O'Brien <b>",
            'subject' => '<script>alert(1)</script>',
            'message' => '<img src=x onerror=alert(1)>',
        ]);
        $this->actingAs($this->admin());

        foreach ([route('admin.enquiries.index'), route('admin.enquiries.show', $enquiry)] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
            $this->assertStringNotContainsString('<img src=x onerror', $html);
            $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        }
    }

    public function test_enquiries_can_be_marked_read_and_unread(): void
    {
        $enquiry = Enquiry::factory()->create(['name' => 'Ravi T']);
        $this->actingAs($this->admin());

        $this->from(route('admin.enquiries.index'))->patch(route('admin.enquiries.read', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'))->assertSessionHas('status', 'Enquiry from Ravi T marked as read.');
        $this->assertNotNull($enquiry->fresh()->read_at);

        $this->patch(route('admin.enquiries.unread', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'))->assertSessionHas('status', 'Enquiry from Ravi T marked as unread.');
        $this->assertNull($enquiry->fresh()->read_at);

        $this->get(route('admin.enquiries.index'))->assertSee('Enquiry from Ravi T marked as unread.')->assertSee('Mark read');
    }

    public function test_an_enquiry_can_be_deleted(): void
    {
        [$keep, $delete] = Enquiry::factory()->count(2)->create();
        $this->actingAs($this->admin());

        $this->get(route('admin.enquiries.index'))
            ->assertSee('action="'.route('admin.enquiries.destroy', $delete).'"', false)
            ->assertSee('data-confirm="Delete the enquiry from', false);

        $this->delete(route('admin.enquiries.destroy', $delete))
            ->assertRedirect(route('admin.enquiries.index'))->assertSessionHas('status', 'Enquiry from '.$delete->name.' deleted.');
        $this->assertModelMissing($delete);
        $this->assertModelExists($keep);
    }

    public function test_unknown_enquiries_are_not_found(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/enquiries/999')->assertNotFound();
        $this->get('/admin/enquiries/abc')->assertNotFound();
        $this->delete('/admin/enquiries/999')->assertNotFound();
    }

    public function test_an_enquiry_sent_on_the_website_arrives_in_the_inbox(): void
    {
        // the whole workflow: visitor sends -> admin sees it unread -> opens it -> deletes it
        $this->from(route('contact'))->post(route('contact.enquiry'), [
            'name' => 'Visitor Name', 'email' => 'visitor@example.org', 'phone' => '',
            'subject' => 'Workflow check', 'message' => 'Is the enquiry inbox working?',
            'website' => '', 'started' => Crypt::encryptString((string) now()->subMinute()->timestamp),
        ])->assertSessionHas('enquiry_sent');

        $this->actingAs($this->admin());
        $this->get(route('admin.dashboard'))->assertSee('<span class="adm-side__count">1', false);
        $this->get(route('admin.enquiries.index'))->assertSee('Workflow check')->assertSee('1 unread', false);

        $enquiry = Enquiry::query()->sole();
        $this->get(route('admin.enquiries.show', $enquiry))->assertSee('Is the enquiry inbox working?');
        $this->get(route('admin.dashboard'))->assertDontSee('adm-side__count');

        $this->delete(route('admin.enquiries.destroy', $enquiry));
        $this->assertSame(0, Enquiry::query()->count());
    }
}
