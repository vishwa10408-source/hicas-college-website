<?php

namespace Tests\Feature;

use App\Http\Controllers\Public\EnquiryController;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/** M4: the enquiry form on the Contact page (validation, saving, spam and duplicate protection). */
class EnquiryFormTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSiteContent;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('enquiry:127.0.0.1');
    }

    /** A complete, valid form as a person sends it (opened 20 seconds ago). */
    private function form(array $changes = []): array
    {
        return array_merge([
            'name' => 'Priya Raman',
            'email' => 'priya@example.org',
            'phone' => '+91 98765 43210',
            'subject' => 'B.Sc. IT admission',
            'message' => "Hello,\nwhat is the eligibility for the B.Sc. IT programme?",
            'website' => '',
            'started' => Crypt::encryptString((string) now()->subSeconds(20)->timestamp),
        ], $changes);
    }

    private function send(array $changes = []): TestResponse
    {
        return $this->from(route('contact'))->post(route('contact.enquiry'), $this->form($changes));
    }

    public function test_the_contact_page_shows_the_enquiry_form(): void
    {
        $html = $this->get(route('contact'))->assertOk()->getContent();

        $this->assertStringContainsString('id="enquiry"', $html);
        $this->assertStringContainsString('action="'.route('contact.enquiry').'"', $html);
        $this->assertMatchesRegularExpression('~<input type="hidden" name="_token" value="[^"]+"~', $html);
        foreach (['name', 'email', 'phone', 'subject'] as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $html);
        }
        $this->assertStringContainsString('<textarea id="enq-message" name="message"', $html);
        // browser checks
        $this->assertMatchesRegularExpression('~id="enq-name" type="text" name="name" value="" required minlength="2" maxlength="100" pattern="[^"]+"~', $html);
        $this->assertStringContainsString('type="email" name="email" value="" required', $html);
        $this->assertStringContainsString('required minlength="10" maxlength="3000"', $html);
        // spam checks: honeypot + encrypted start time
        $this->assertStringContainsString('name="website" value="" tabindex="-1"', $html);
        $this->assertMatchesRegularExpression('~name="started" value="[^"]{20,}"~', $html);
        $this->assertStringContainsString('Send enquiry', $html);
        $this->assertStringContainsString('js/enquiry.js', $html);
    }

    public function test_a_valid_enquiry_is_saved_and_the_visitor_is_thanked(): void
    {
        $this->send()->assertRedirect(route('contact').'#enquiry')->assertSessionHasNoErrors();

        $enquiry = Enquiry::query()->sole();
        $this->assertSame('Priya Raman', $enquiry->name);
        $this->assertSame('priya@example.org', $enquiry->email);
        $this->assertSame('+91 98765 43210', $enquiry->phone);
        $this->assertSame('B.Sc. IT admission', $enquiry->subject);
        $this->assertSame("Hello,\nwhat is the eligibility for the B.Sc. IT programme?", $enquiry->message);
        $this->assertNull($enquiry->read_at);
        $this->assertSame('127.0.0.1', $enquiry->ip_address);

        $this->get(route('contact'))
            ->assertSee('Thank you! Your enquiry has been sent to the department.')
            ->assertSee('role="status"', false)
            ->assertSee('name="name" value=""', false);   // the form is empty again
    }

    public function test_input_is_tidied_before_saving(): void
    {
        $this->send(['name' => '  Priya Raman ', 'email' => ' Priya@Example.ORG ', 'phone' => '', 'message' => "Line one\r\nLine two is here"]);

        $enquiry = Enquiry::query()->sole();
        $this->assertSame('Priya Raman', $enquiry->name);
        $this->assertSame('priya@example.org', $enquiry->email);
        $this->assertNull($enquiry->phone);
        $this->assertSame("Line one\nLine two is here", $enquiry->message);
    }

    public function test_invalid_input_is_rejected_with_messages_and_the_typed_values_kept(): void
    {
        $cases = [
            'name' => ['', 'R2D2', str_repeat('a', 101)],
            'email' => ['', 'not-an-email', 'a@'],
            'phone' => ['12', 'call me', '98765-43210-99999-1234'],
            'subject' => ['', 'Hi'],
            'message' => ['', 'Too short', str_repeat('x', 3001)],
        ];
        foreach ($cases as $field => $values) {
            foreach ($values as $value) {
                $this->send([$field => $value])->assertRedirect(route('contact').'#enquiry')->assertSessionHasErrors($field);
            }
        }
        $this->assertSame(0, Enquiry::query()->count());

        // the page shows the error next to the field, marks it invalid and keeps what was typed
        $this->send(['email' => 'not-an-email', 'subject' => 'Keep this subject']);
        $this->get(route('contact'))
            ->assertSee('Please enter a valid email address')
            ->assertSee('Please check the highlighted fields.')
            ->assertSee('aria-invalid="true" aria-describedby="enq-email-error"', false)
            ->assertSee('value="Keep this subject"', false);
    }

    public function test_the_honeypot_and_too_fast_forms_are_not_saved_but_look_successful(): void
    {
        $this->send(['website' => 'https://spam.example'])->assertSessionHas('enquiry_sent');
        $this->send(['started' => Crypt::encryptString((string) now()->timestamp)])->assertSessionHas('enquiry_sent');
        $this->send(['started' => Crypt::encryptString((string) now()->subSeconds(EnquiryController::MIN_SECONDS - 1)->timestamp)])->assertSessionHas('enquiry_sent');

        $this->assertSame(0, Enquiry::query()->count());
    }

    public function test_a_tampered_or_missing_start_time_is_rejected(): void
    {
        $this->send(['started' => 'not-encrypted'])->assertSessionHas('enquiry_error');
        $this->send(['started' => ''])->assertSessionHasErrors('started');
        $this->assertSame(0, Enquiry::query()->count());

        $this->send(['started' => 'not-encrypted']);
        $this->get(route('contact'))->assertSee('Please reload the page and try again.')->assertSee('role="alert"', false);
    }

    public function test_the_same_enquiry_sent_twice_is_saved_once(): void
    {
        $this->send();
        // a double click / refresh / second send, with different spacing and capitals
        $this->send(['email' => 'PRIYA@example.org', 'message' => 'Hello,   what is the ELIGIBILITY for the B.Sc. IT programme?'])
            ->assertSessionHas('enquiry_sent', 'We have already received this enquiry, thank you. There is no need to send it again.');
        $this->assertSame(1, Enquiry::query()->count());

        // a different message is a new enquiry
        $this->send(['message' => 'And what are the fees for the programme, please?']);
        $this->assertSame(2, Enquiry::query()->count());

        // the same one again a day later is saved again
        $this->travel(25)->hours();
        RateLimiter::clear('enquiry:127.0.0.1');
        $this->send();
        $this->assertSame(3, Enquiry::query()->count());
    }

    public function test_one_visitor_can_send_only_a_few_enquiries_an_hour(): void
    {
        for ($i = 1; $i <= EnquiryController::MAX_PER_HOUR; $i++) {
            $this->send(['message' => "Question number {$i} about the programme."])->assertSessionHas('enquiry_sent');
        }
        $this->send(['message' => 'One more question about the programme.'])
            ->assertSessionHas('enquiry_error', 'You have sent several enquiries in a short time. Please wait a while and try again, or call the college office.');
        $this->assertSame(EnquiryController::MAX_PER_HOUR, Enquiry::query()->count());

        $this->travel(61)->minutes();
        $this->send(['message' => 'One more question about the programme.'])->assertSessionHas('enquiry_sent');
        $this->assertSame(EnquiryController::MAX_PER_HOUR + 1, Enquiry::query()->count());
    }

    public function test_only_the_form_fields_are_saved(): void
    {
        $this->send(['read_at' => now()->toDateTimeString(), 'id' => 999, 'fingerprint' => 'x', 'ip_address' => '1.2.3.4']);

        $enquiry = Enquiry::query()->sole();
        $this->assertNull($enquiry->read_at);
        $this->assertNotSame(999, $enquiry->id);
        $this->assertSame(64, strlen($enquiry->fingerprint));
        $this->assertSame('127.0.0.1', $enquiry->ip_address);
    }

    public function test_the_form_wording_is_page_text_edited_in_the_admin_panel(): void
    {
        $this->setContent('pages.contact.enquiry.button', 'Send my question');
        $this->setContent('pages.contact.enquiry.success', 'Got it, thanks!');

        $this->get(route('contact'))->assertSee('Send my question');
        $this->send()->assertSessionHas('enquiry_sent', 'Got it, thanks!');
    }

    public function test_the_contact_page_only_accepts_posts_for_the_form(): void
    {
        $this->put(route('contact'), $this->form())->assertStatus(405);
        $this->get(route('contact.enquiry'))->assertOk();   // the same address shows the page
    }
}
