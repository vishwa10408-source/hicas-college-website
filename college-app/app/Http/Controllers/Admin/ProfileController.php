<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** The signed-in admin's own name, email and password. */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->fill($data)->save();

        return redirect()->route('admin.profile.edit')->with('status', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', self::passwordRule()],
        ], [
            'current_password.current_password' => 'Your current password is not correct.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        // the "hashed" cast on the User model stores it with bcrypt
        $request->user()->update(['password' => $data['password']]);

        // anyone else signed in to this account (e.g. a stolen session) is signed out
        Auth::logoutOtherDevices($data['password']);

        // a new session id after a password change
        $request->session()->regenerate();

        return redirect()->route('admin.profile.edit')->with('status', 'Password changed.');
    }

    /** Admin password policy, shared with the admin:create command. */
    public static function passwordRule(): Password
    {
        return Password::min(10)->letters()->mixedCase()->numbers();
    }
}
