<?php

namespace App\Rules;

use App\Support\PageContent;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Checks text typed in the page editor:
 * - every {placeholder} must be one the page knows (a typo would show up as "{deparment}");
 * - every [link text](address) must point to a page of this site or an https:// address;
 * - in link mode, the whole value must be such an address (or a placeholder holding one).
 */
class PageTextRule implements ValidationRule
{
    public function __construct(private readonly string $page, private readonly bool $link = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $known = PageContent::tokenNames($this->page);
        preg_match_all('/\{([a-z0-9_]+)\}/', $value, $m);
        $unknown = array_diff(array_unique($m[1]), $known);
        if ($unknown) {
            $fail('The :attribute uses an unknown placeholder: {'.implode('}, {', $unknown).'}. Check the spelling against the list at the top of the form.');

            return;
        }

        // placeholders are filled with sample values only to check the result is a real address
        $content = PageContent::for($this->page, array_fill_keys(PageContent::PAGES[$this->page][2] ?? [], 1));

        if ($this->link) {
            if (PageContent::href($content->plainText($value)) === null) {
                $fail('The :attribute must be a page of this site (for example "events" or "news#downloads"), an address starting with https://, an email link (mailto:...), a phone link (tel:...) or a placeholder such as {admissions_url}.');
            }

            return;
        }

        preg_match_all('/\[([^\]]+)\]\(([^)\s]+)\)/', $value, $links, PREG_SET_ORDER);
        foreach ($links as [, $text, $target]) {
            if (PageContent::href($content->plainText($target)) === null) {
                $fail("The link \"{$text}\" in :attribute does not point to a page of this site, an https:// address, mailto: or tel:.");

                return;
            }
        }
    }
}
