<?php

namespace App\Http\Controllers\Links;

use App\Models\Link;
use Illuminate\Contracts\View\View;

class Index
{
    public function __invoke(): View
    {
        return view('links.index', [
            'years' => Link::query()
                ->latest('published_at')
                ->get()
                ->groupBy(fn (Link $link) => $link->published_at->format('Y')),
        ]);
    }
}
