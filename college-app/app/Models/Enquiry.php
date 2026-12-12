<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * An enquiry sent from the Contact page (M4). Read in the admin panel: Inbox > Enquiries.
 * read_at and fingerprint are set in code only (not fillable from a form).
 */
class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    /** Same sender, subject and message (ignoring case and spacing) = the same enquiry. */
    public static function fingerprintOf(string $email, string $subject, string $message): string
    {
        $normal = fn (string $text) => mb_strtolower(trim(preg_replace('/\s+/u', ' ', $text)));

        return hash('sha256', $normal($email)."\n".$normal($subject)."\n".$normal($message));
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->whereNotNull('read_at');
    }
}
