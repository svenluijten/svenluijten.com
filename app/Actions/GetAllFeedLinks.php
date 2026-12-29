<?php

namespace App\Actions;

use App\Feeds\FeedItem;
use App\Makeable;
use App\Models\Link;
use Illuminate\Support\Collection;

class GetAllFeedLinks
{
    use Makeable;

    /**
     * @return Collection<FeedItem>
     */
    public function execute(): Collection
    {
        return Link::query()
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->chunkMap(function (Link $link) {
                $permalink = route('links.show', $link);

                return new FeedItem(
                    id: $link->feed_id,
                    title: $link->title,
                    url: $link->subject_url,
                    content: $link->content,
                    updated: $link->updated_at,
                    published: $link->published_at,
                    permalink: $permalink,
                    html: $link->rendered_content.'<p><a href="'.e($permalink).'">Permalink</a></p>',
                );
            });
    }
}
