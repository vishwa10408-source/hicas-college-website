<?php

namespace App\Models;

use App\Models\Concerns\IsSiteContent;
use Illuminate\Database\Eloquent\Model;

/**
 * A competition of SPYDER or HiLARICAS ('festival'). The two festivals use
 * different fields, so toContent() rebuilds each in its own original shape.
 * Rules and prizes are stored exactly as written and shown unchanged.
 */
class FestEvent extends Model
{
    use IsSiteContent;

    public const FESTIVALS = ['spyder', 'hilaricas'];

    protected $fillable = [
        'festival', 'code', 'slug', 'name', 'subtitle', 'english', 'lang', 'kind', 'icon', 'category', 'stage',
        'time', 'team', 'duration', 'topic', 'summary', 'rules', 'fit', 'prizes', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['rules' => 'array', 'prizes' => 'array', 'sort_order' => 'integer'];
    }

    public function toContent(): array
    {
        if ($this->festival === 'spyder') {
            return [
                'slug' => $this->slug,
                'name' => $this->name,
                'kind' => $this->kind,
                'icon' => $this->icon,
                'team' => $this->team,
                'duration' => $this->duration,
                'summary' => $this->summary,
                'rules' => $this->rules,
            ];
        }

        // HiLARICAS: subtitle, english/lang (Tamil events) and fit are optional
        // fields that only some events have; they are left out when empty.
        $event = ['code' => $this->code, 'slug' => $this->slug, 'name' => $this->name];
        if ($this->subtitle !== null) {
            $event['subtitle'] = $this->subtitle;
        }
        if ($this->english !== null) {
            $event['english'] = $this->english;
        }
        if ($this->lang !== null) {
            $event['lang'] = $this->lang;
        }
        $event += [
            'category' => $this->category,
            'stage' => $this->stage,
            'time' => $this->time,
            'team' => $this->team,
            'duration' => $this->duration,
            'topic' => $this->topic,
            'rules' => $this->rules,
        ];
        if ($this->fit !== null) {
            $event['fit'] = $this->fit;
        }
        $event['prizes'] = $this->prizes;

        return $event;
    }

    public static function fromContent(string $festival, array $item, int $order): array
    {
        return ['festival' => $festival] + $item + ['sort_order' => $order];
    }
}
