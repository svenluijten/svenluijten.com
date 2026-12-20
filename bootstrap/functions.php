<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

if (! function_exists('oggy')) {
    /**
     * The URL of the Open Graph image for a page. Oggy renders it once, stores it and returns its URL,
     * which never changes for the same title and subtitle, so it's cached forever. Returns null when
     * Oggy isn't configured or can't be reached; that isn't cached, so the next request tries again.
     */
    function oggy(string $title, string $subtitle): ?string
    {
        if (! config('services.oggy.key')) {
            return null;
        }

        try {
            return Cache::rememberForever('oggy:'.sha1(json_encode([$title, $subtitle])), fn () => Http::baseUrl(config('services.oggy.url'))
                ->withToken(config('services.oggy.key'))
                ->connectTimeout(2)
                ->timeout(10)
                ->post('/v1/images', ['params' => ['title' => $title, 'subtitle' => $subtitle]])
                ->throw()
                ->json('url'));
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}
