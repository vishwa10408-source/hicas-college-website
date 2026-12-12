<?php

namespace Tests\Feature;

use App\Admin\Field;
use App\Http\Controllers\Public\EnquiryController;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\ImageUploader;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ViewErrorBag;
use RuntimeException;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/** M6: security review fixes. */
class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSiteContent;

    private const PASSWORD = 'Correct-Horse-42';

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('login-ip|127.0.0.1');
        RateLimiter::clear('enquiry:127.0.0.1');
    }

    private function admin(array $attributes = []): User
    {
        return User::factory()->admin()->create(['password' => self::PASSWORD] + $attributes);
    }

    public function test_pages_send_browser_security_headers(): void
    {
        foreach (['/', '/contact', '/admin/login', '/no-such-page'] as $url) {
            $response = $this->get($url);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
            $response->assertHeaderMissing('Strict-Transport-Security');   // only on the live HTTPS site
        }
    }

    public function test_one_address_trying_many_emails_is_locked(): void
    {
        $this->admin(['email' => 'hod@example.com']);

        // 20 failures, each with a different email (the per-email lock never triggers)
        for ($i = 1; $i <= 20; $i++) {
            $this->post('/admin/login', ['email' => "guess{$i}@example.com", 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        // now even the real admin's correct password is refused from this address
        $response = $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => self::PASSWORD]);
        $response->assertSessionHasErrors('email');
        $errors = session('errors');   // an error bag, or its stored array form after many requests in one test
        $message = $errors instanceof ViewErrorBag ? $errors->first('email') : data_get($errors, 'default.messages.email.0');
        $this->assertStringContainsString('Too many sign-in attempts', (string) $message);
        $this->assertGuest();

        // ... until the 10-minute window has passed
        $this->travel(601)->seconds();
        $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_the_email_lock_lasts_five_minutes(): void
    {
        $this->admin(['email' => 'hod@example.com']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => 'wrong']);
        }

        $this->travel(2)->minutes();
        $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => self::PASSWORD]);
        $this->assertGuest();

        $this->travel(4)->minutes();
        $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_a_session_from_before_a_password_change_is_signed_out(): void
    {
        $admin = $this->admin();

        // a session that was signed in with the old password (e.g. a stolen one)
        $this->actingAs($admin)->withSession(['password_hash_web' => 'hash-of-the-old-password'])
            ->get('/admin')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // the admin who changes the password stays signed in
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->put('/admin/profile/password', ['current_password' => self::PASSWORD, 'password' => 'Brand-New-Pass-9', 'password_confirmation' => 'Brand-New-Pass-9'])
            ->assertRedirect(route('admin.profile.edit'));
        $this->get('/admin')->assertOk();
        $this->assertAuthenticatedAs($admin);
    }

    public function test_a_kept_image_path_cannot_climb_out_of_its_folder(): void
    {
        $rules = Field::image('photo', 'Photo')->validationRules();
        $check = fn (string $path) => Validator::make(['photo_current' => $path], $rules)->passes();

        $this->assertTrue($check('assets/images/management/priya.webp'));
        $this->assertTrue($check('storage/uploads/faculty/9b1f2c.webp'));
        $this->assertFalse($check('storage/uploads/../../.env.png'));
        $this->assertFalse($check('assets/../storage/uploads/x.webp'));
        $this->assertFalse($check('/etc/passwd.png'));
    }

    public function test_a_very_old_enquiry_form_must_be_reloaded(): void
    {
        $form = [
            'name' => 'Priya Raman', 'email' => 'priya@example.org', 'phone' => '', 'subject' => 'Admission question',
            'message' => 'What is the eligibility for B.Sc. IT?', 'website' => '',
            'started' => Crypt::encryptString((string) now()->subSeconds(EnquiryController::MAX_AGE_SECONDS + 60)->timestamp),
        ];

        $this->from(route('contact'))->post(route('contact.enquiry'), $form)
            ->assertSessionHas('enquiry_error', 'The form could not be sent. Please reload the page and try again.')
            ->assertSessionHasInput('message', 'What is the eligibility for B.Sc. IT?');
        $this->assertSame(0, Enquiry::query()->count());

        // a form opened an hour ago is still fine
        $form['started'] = Crypt::encryptString((string) now()->subHour()->timestamp);
        $this->from(route('contact'))->post(route('contact.enquiry'), $form)->assertSessionHas('enquiry_sent');
        $this->assertSame(1, Enquiry::query()->count());
    }

    public function test_enquiry_emails_with_hidden_mail_headers_are_refused(): void
    {
        $form = fn (string $email) => [
            'name' => 'Priya Raman', 'email' => $email, 'subject' => 'Admission question',
            'message' => 'What is the eligibility for B.Sc. IT?', 'website' => '',
            'started' => Crypt::encryptString((string) now()->subSeconds(20)->timestamp),
        ];

        $this->from(route('contact'))->post(route('contact.enquiry'), $form('"x?cc=someone@evil.example&"@example.com'))
            ->assertSessionHasErrors('email');
        $this->from(route('contact'))->post(route('contact.enquiry'), $form('priya.raman+college@example.org'))
            ->assertSessionHasNoErrors();
    }

    public function test_an_image_too_big_to_process_gets_a_message_instead_of_a_crash(): void
    {
        Storage::fake('public');
        // a PNG whose header says 9000 x 9000 pixels (~800 MB to decode); no pixel data is needed
        $ihdr = 'IHDR'.pack('NNCCCCC', 9000, 9000, 8, 2, 0, 0, 0);
        $png = "\x89PNG\r\n\x1a\n".pack('N', 13).$ihdr.pack('N', crc32($ihdr));
        $path = tempnam(sys_get_temp_dir(), 'png');
        file_put_contents($path, $png);

        try {
            (new ImageUploader)->store(new UploadedFile($path, 'huge.png', 'image/png', null, true), 'gallery');
            $this->fail('A 9000 x 9000 image must be refused.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('9000 × 9000 pixels, which is too large to process', $e->getMessage());
        } finally {
            @unlink($path);
        }
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_error_pages_are_friendly_and_do_not_need_the_database(): void
    {
        config(['app.debug' => false]);
        Route::middleware('web')->group(function () {
            Route::get('/_test/500', fn () => throw new Exception('boom'));
            Route::get('/_test/419', fn () => throw new TokenMismatchException);
            Route::get('/_test/429', fn () => abort(429));
            Route::get('/_test/503', fn () => abort(503));
        });

        $this->get('/_test/500')->assertStatus(500)->assertSee('Something went wrong')->assertDontSee('boom');
        $this->get('/_test/419')->assertStatus(419)->assertSee('This page has expired');
        $this->get('/_test/429')->assertStatus(429)->assertSee('Too many requests');
        $this->get('/_test/503')->assertStatus(503)->assertSee('Back soon');

        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden()->assertSee('Access denied');
    }
}
