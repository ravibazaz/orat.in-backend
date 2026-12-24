<?php

namespace App\Http\Controllers\web_api;

use App\Http\Controllers\admin\MediaController;
use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Support\Facades\Cache;

class MediaApiController extends Controller
{
    /**
     * Alt text set in admin → Media Library, as { "lowercase file name": "alt" }.
     * The shop applies it to every <img> showing that file. Cached; cleared when an alt changes.
     */
    public function alts()
    {
        $map = Cache::remember(MediaController::ALT_CACHE_KEY, 600, function () {
            return Media::whereNotNull('alt')->where('alt', '!=', '')
                ->pluck('alt', 'filename')
                ->mapWithKeys(fn ($alt, $file) => [mb_strtolower($file) => $alt])
                ->all();
        });
        return response()->json(['success' => true, 'data' => (object) $map])
            ->header('Cache-Control', 'public, max-age=300');
    }
}
