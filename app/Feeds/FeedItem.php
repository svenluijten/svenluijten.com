<?php

namespace App\Feeds;

use DateTimeInterface;

readonly class FeedItem
{
    public function __construct(
        public string $id,
        public string $title,
        public string $url,
        public string $content,
        public DateTimeInterface $updated,
        public DateTimeInterface $published,
        /** This site's page about the item, for items whose URL points elsewhere. */
        public ?string $permalink = null,
        /** The rendered content. Left out of the feed when null. */
        public ?string $html = null,
    ) {}
}
