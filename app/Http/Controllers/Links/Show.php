<?php

namespace App\Http\Controllers\Links;

use App\Models\Link;
use App\Models\Scopes\PublishedScope;
use Illuminate\Contracts\View\View;

class Show
{
    public function __invoke(string $link): View
    {
        return view('links.show', [
            'link' => Link::query()
                ->withoutGlobalScope(PublishedScope::class)
                ->where('slug', $link)
                ->firstOrFail(),
        ]);
    }
}
