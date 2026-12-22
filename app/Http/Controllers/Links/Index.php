<?php

namespace App\Http\Controllers\Links;

use App\Models\Link;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Index
{
    public function __invoke(): View
    {
        $links = Link::query()
            ->latest('published_at')
            ->get();

        return view('links.index', [
            'years' => $links
                ->groupBy(fn (Link $link) => $link->published_at->format('Y'))
                ->map($this->layOut(...)),
        ]);
    }

    /**
     * Lays a year's links out in two lanes that scroll sideways, like masonry on its side: each link, newest first,
     * goes in whichever lane is shorter so far. Columns and spans are in the narrow grid columns of `.clippings`.
     *
     * @param  Collection<int, Link>  $links
     * @return Collection<int, array{link: Link, size: string, lane: int, column: int, span: int}>
     */
    private function layOut(Collection $links): Collection
    {
        // The lower lane starts further in, so the clippings in both lanes don't line up.
        $nextColumn = [1 => 1, 2 => 6];

        return $links->map(function (Link $link) use (&$nextColumn) {
            $size = match (true) {
                Str::length($link->title) < 24 => 'short',
                Str::length($link->title) > 60 => 'long',
                default => 'medium',
            };

            $span = ['short' => 34, 'medium' => 40, 'long' => 47][$size] + ($link->id % 3 - 1) * 2;
            $lane = $nextColumn[1] <= $nextColumn[2] ? 1 : 2;
            $column = $nextColumn[$lane];
            $nextColumn[$lane] += $span;

            return compact('link', 'size', 'lane', 'column', 'span');
        });
    }
}
