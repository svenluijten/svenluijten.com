<?php

namespace App\Http\Controllers\Links;

use App\Models\Link;
use Illuminate\Contracts\View\View;

class Index
{
    public function __invoke(): View
    {
        $links = Link::query()
            ->latest('published_at')
            ->get();

        return view('links.index', [
            'links' => $links->groupBy(fn (Link $link) => $link->published_at->format('Y')),
        ]);
    }
}
