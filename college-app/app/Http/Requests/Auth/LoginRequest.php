<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Validates the admin sign-in form and blocks password guessing:
 * - 5 wrong attempts for the same email + IP address lock that pair for 5 minutes;
 * - 20 wrong attempts from one IP address (any emails) within 10 minutes lock that address.
 * There is deliberately no lock on an email alone: someone else could then keep the
 * real admin locked out. The error never says whether the email or the password was wrong.
 */
class LoginRequest extends FormRequest
{
    public const MAX_ATTEMPTS = 5;

    /** Seconds an email + address pair stays locked after MAX_ATTEMPTS failures. */
    public const LOCKOUT_SECONDS = 300;

    /** Failed sign-ins allowed from one address (any email) within IP_WINDOW seconds. */
    public const MAX_ATTEMPTS_PER_IP = 20;

    public const IP_WINDOW = 600;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Signs in an admin account, or throws a validation error.
     * Only users with is_admin = true can sign in here.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = [
            'email' => $this->string('email')->lower()->trim()->value(),
            'password' => $this->string('password')->value(),
            'is_admin' => true,
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($this->throttleKey(), self::LOCKOUT_SECONDS);
            RateLimiter::hit($this->ipKey(), self::IP_WINDOW);   // trying many emails from one address

            throw ValidationException::withMessages([
                'email' => 'These details do not match an admin account.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function ensureIsNotRateLimited(): void
    {
        $key = match (true) {
            RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS) => $this->throttleKey(),
            RateLimiter::tooManyAttempts($this->ipKey(), self::MAX_ATTEMPTS_PER_IP) => $this->ipKey(),
            default => null,
        };
        if ($key === null) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => "Too many sign-in attempts. Please try again in {$seconds} seconds.",
        ]);
    }

    private function ipKey(): string
    {
        return 'login-ip|'.$this->ip();
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')->trim()->value()).'|'.$this->ip());
    }
}
