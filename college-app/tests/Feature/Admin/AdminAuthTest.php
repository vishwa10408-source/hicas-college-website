<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Module M1: admin sign-in, sign-out, access control, profile and password. */
class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Correct-Horse-42';

    private function admin(array $attributes = []): User
    {
        return User::factory()->admin()->create(['password' => self::PASSWORD] + $attributes);
    }

    public function test_guests_are_sent_to_the_login_page_from_every_admin_page(): void
    {
        foreach (['/admin', '/admin/profile'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->put('/admin/profile', ['name' => 'X', 'email' => 'x@example.com'])->assertRedirect(route('admin.login'));
    }

    public function test_login_page_is_private_and_has_a_csrf_protected_form(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('name="_token"', false)
            ->assertSee('action="'.route('admin.login.store').'"', false)
            ->assertDontSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_an_admin_can_sign_in_and_sees_the_dashboard(): void
    {
        $admin = $this->admin(['email' => 'hod@example.com', 'name' => 'Test Admin']);

        // email is matched case-insensitively and trimmed
        $this->post('/admin/login', ['email' => '  HOD@example.com ', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);

        $this->get('/admin')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Welcome, Test Admin')
            ->assertSee('action="'.route('admin.logout').'"', false);

        $this->assertStringContainsString('no-store', $this->get('/admin')->headers->get('Cache-Control'));
    }

    public function test_wrong_password_and_unknown_email_get_the_same_message(): void
    {
        $this->admin(['email' => 'hod@example.com']);

        foreach ([['hod@example.com', 'wrong-password'], ['nobody@example.com', self::PASSWORD]] as [$email, $password]) {
            $this->from('/admin/login')->post('/admin/login', ['email' => $email, 'password' => $password])
                ->assertRedirect('/admin/login')
                ->assertSessionHasErrors(['email' => 'These details do not match an admin account.']);
        }
        $this->assertGuest();
    }

    public function test_login_validates_its_fields(): void
    {
        $this->post('/admin/login', ['email' => 'not-an-email', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_a_normal_user_cannot_sign_in_or_open_admin_pages(): void
    {
        $user = User::factory()->create(['email' => 'student@example.com', 'password' => self::PASSWORD]);

        $this->post('/admin/login', ['email' => 'student@example.com', 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // even if such a user had a session, the admin middleware refuses and signs them out
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->assertGuest();
    }

    public function test_sign_in_is_locked_after_five_wrong_attempts(): void
    {
        $this->admin(['email' => 'hod@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => 'wrong']);
        }

        // even the right password is refused while locked
        $response = $this->post('/admin/login', ['email' => 'hod@example.com', 'password' => self::PASSWORD]);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many sign-in attempts', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_signed_in_admins_are_sent_from_the_login_page_to_the_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/admin/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_logout_signs_out_and_needs_post(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/logout')->assertStatus(405);
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_update_name_and_email(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($admin)->put('/admin/profile', ['name' => 'New Name', 'email' => 'taken@example.com'])
            ->assertSessionHasErrorsIn('profile', 'email');

        $this->actingAs($admin)->put('/admin/profile', ['name' => 'New Name', 'email' => 'new@example.com'])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('status', 'Profile updated.');

        $this->assertSame(['New Name', 'new@example.com'], [$admin->fresh()->name, $admin->fresh()->email]);
        $this->assertSame('taken@example.com', $other->fresh()->email);
    }

    public function test_profile_form_cannot_grant_admin_rights(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        // extra fields are ignored: only name and email are ever saved
        $this->actingAs($admin)->put('/admin/profile', ['name' => 'A', 'email' => 'a@example.com', 'is_admin' => 0, 'id' => $user->id]);

        $this->assertTrue($admin->fresh()->is_admin);
        $this->assertFalse((bool) $user->fresh()->is_admin);
    }

    public function test_password_change_needs_the_current_password_and_a_strong_new_one(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->put('/admin/profile/password', ['current_password' => 'wrong', 'password' => 'Brand-New-Pass-9', 'password_confirmation' => 'Brand-New-Pass-9'])
            ->assertSessionHasErrorsIn('password', 'current_password');

        $this->put('/admin/profile/password', ['current_password' => self::PASSWORD, 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrorsIn('password', 'password');

        $this->put('/admin/profile/password', ['current_password' => self::PASSWORD, 'password' => 'alllowercase123', 'password_confirmation' => 'alllowercase123'])
            ->assertSessionHasErrorsIn('password', 'password');

        $this->put('/admin/profile/password', ['current_password' => self::PASSWORD, 'password' => 'Brand-New-Pass-9', 'password_confirmation' => 'Different-Pass-9'])
            ->assertSessionHasErrorsIn('password', 'password');

        $this->assertTrue(Hash::check(self::PASSWORD, $admin->fresh()->password));

        $this->put('/admin/profile/password', ['current_password' => self::PASSWORD, 'password' => 'Brand-New-Pass-9', 'password_confirmation' => 'Brand-New-Pass-9'])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('status', 'Password changed.');

        $stored = $admin->fresh()->password;
        $this->assertTrue(Hash::check('Brand-New-Pass-9', $stored));
        $this->assertStringStartsWith('$2y$', $stored, 'Password must be stored as a bcrypt hash.');
    }

    public function test_admin_create_command_makes_a_hashed_admin_account(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email address', 'Office@Example.com')
            ->expectsQuestion('Full name', 'Department Office')
            ->expectsQuestion('Password (min. 10 characters, upper and lower case letters and a number)', 'Office-Pass-2026')
            ->expectsQuestion('Type the password again', 'Office-Pass-2026')
            ->assertSuccessful();

        $user = User::where('email', 'office@example.com')->firstOrFail();
        $this->assertTrue($user->is_admin);
        $this->assertNotSame('Office-Pass-2026', $user->password);
        $this->assertTrue(Hash::check('Office-Pass-2026', $user->password));
    }

    public function test_admin_create_command_rejects_a_weak_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email address', 'office@example.com')
            ->expectsQuestion('Full name', 'Department Office')
            ->expectsQuestion('Password (min. 10 characters, upper and lower case letters and a number)', 'weak')
            ->expectsQuestion('Type the password again', 'weak')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'office@example.com']);
    }

    public function test_the_public_site_has_no_link_to_the_admin_panel(): void
    {
        foreach (['/', '/about', '/contact'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('/admin', false);
        }
    }
}
