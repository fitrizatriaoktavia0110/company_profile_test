<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PageMedia;

class MediaController extends Controller
{
    public function show(int $page, string $key)
    {
        $media = PageMedia::where('page_id', $page)->where('key', $key)->firstOrFail();

        return response(base64_decode($media->data))
            ->header('Content-Type', $media->mime)
            ->header('Cache-Control', 'public, max-age=300');
    }
}
