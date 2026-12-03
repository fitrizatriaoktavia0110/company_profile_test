<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageText extends Model
{
    protected $fillable = ['page_id', 'key', 'value'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public static function valueFor(int $pageId, string $key): ?string
    {
        static $cache = [];
        if (! array_key_exists($pageId, $cache)) {
            $cache[$pageId] = static::where('page_id', $pageId)->pluck('value', 'key')->all();
        }

        return $cache[$pageId][$key] ?? null;
    }
}
