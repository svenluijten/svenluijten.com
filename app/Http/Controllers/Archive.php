<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\BlogPost;
use App\Models\Concert;
use Illuminate\Contracts\View\View;

class Archive
{
    public function __invoke(): View
    {
        // Query through the models, so that their `PublishedScope` keeps unpublished content out.
        $items = Article::query()->get(['title', 'slug', 'published_at'])
            ->concat(BlogPost::query()->get(['title', 'slug', 'published_at']))
            ->concat(Concert::query()->get(['title', 'slug', 'published_at', 'date']))
            ->sortByDesc('published_at')
            ->groupBy(fn (Article|BlogPost|Concert $item) => $item->published_at->year);

        $url = fn (Article|BlogPost|Concert $item): string => match ($item::class) {
            Article::class => route('articles.show', $item),
            BlogPost::class => route('blog.show', $item),
            Concert::class => $item->url,
        };

        return view('archive', ['items' => $items, 'url' => $url]);
    }
}
