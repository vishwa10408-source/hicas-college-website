<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Support\PageContent;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Saves an enquiry from the Contact page form (M4).
 *
 * Spam and duplicate protection (no third-party service, nothing to install):
 * - honeypot: a hidden "website" field people never see; bots that fill it are ignored
 * - time check: the form carries the (encrypted) time it was opened; a form sent within
 *   MIN_SECONDS is treated as automatic and ignored
 * - rate limit: at most MAX_PER_HOUR enquiries per hour from one IP address
 * - duplicates: the same email + subject + message within 24 hours is saved only once
 *   (double-clicks, refresh after sending, repeated sending)
 * Ignored spam gets the normal "thank you" answer, so bots learn nothing.
 * After saving, the page redirects (post / redirect / get), so a refresh cannot send again.
 */
class EnquiryController extends Controller
{
    public const MIN_SECONDS = 3;

    /** A form older than this must be reloaded, so a bot cannot reuse one token forever. */
    public const MAX_AGE_SECONDS = 6 * 3600;

    public const MAX_PER_HOUR = 5;

    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $text = PageContent::for('contact');
        $back = fn () => redirect()->to(route('contact').'#enquiry');
        $data = $request->validated();

        $key = 'enquiry:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_HOUR)) {
            return $back()->withInput()->with('enquiry_error', $text->plain('enquiry.too_many'));
        }

        try {
            $started = (int) Crypt::decryptString($data['started']);
        } catch (DecryptException) {
            return $back()->withInput()->with('enquiry_error', $text->plain('enquiry.expired'));
        }
        if (now()->timestamp - $started > self::MAX_AGE_SECONDS) {   // typed text is kept; the reloaded form has a fresh token
            return $back()->withInput()->with('enquiry_error', $text->plain('enquiry.expired'));
        }

        $isSpam = filled($data['website'] ?? null) || now()->timestamp - $started < self::MIN_SECONDS;
        RateLimiter::hit($key, 3600);
        if ($isSpam) {
            return $back()->with('enquiry_sent', $text->plain('enquiry.success'));
        }

        $fingerprint = Enquiry::fingerprintOf($data['email'], $data['subject'], $data['message']);
        $earlier = Enquiry::query()->where('fingerprint', $fingerprint)->where('created_at', '>=', now()->subDay())->exists();
        if ($earlier) {
            return $back()->with('enquiry_sent', $text->plain('enquiry.duplicate'));
        }

        $enquiry = new Enquiry([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'subject' => $data['subject'],
            'message' => $data['message'],
        ]);
        $enquiry->fingerprint = $fingerprint;
        $enquiry->ip_address = $request->ip();
        try {
            $enquiry->save();
        } catch (QueryException $e) {
            report($e);

            return $back()->withInput()->with('enquiry_error', $text->plain('enquiry.failed'));
        }

        return $back()->with('enquiry_sent', $text->plain('enquiry.success'));
    }
}
