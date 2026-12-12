<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/**
 * One website setting: a single value or nested structure from a content group,
 * e.g. group 'department', key 'vision'. The value is stored as JSON text and
 * comes back exactly as saved (strings, numbers, null, lists, key order).
 */
class SiteSetting extends Model
{
    use IsSiteContent;

    protected $fillable = ['group', 'key', 'value'];

    public function getValueAttribute(?string $json): mixed
    {
        return $json === null ? null : json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }

    public function setValueAttribute(mixed $value): void
    {
        $this->attributes['value'] = json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }
}
