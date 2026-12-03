<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageMedia extends Model
{
    protected $fillable = ['page_id', 'key', 'mime', 'data'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public static function for(int $pageId, string $key): ?self
    {
        static $cache = [];
        $cacheKey = $pageId.'|'.$key;
        if (! array_key_exists($cacheKey, $cache)) {
            $cache[$cacheKey] = static::where('page_id', $pageId)->where('key', $key)->first();
        }

        return $cache[$cacheKey];
    }
}
