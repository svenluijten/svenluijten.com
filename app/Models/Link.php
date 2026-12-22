<?php

namespace App\Models;

use App\Models\Concerns\HasFeed;
use App\Models\Concerns\HasMarkdownContent;
use App\Models\Concerns\HasUlids;
use App\Models\Scopes\PublishedScope;
use App\Support\Markdown\StripMarkdown;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[ScopedBy(PublishedScope::class)]
class Link extends Model
{
    use HasFeed;
    use HasMarkdownContent;
    use HasUlids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_at' => 'immutable_datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function subjectDomain(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::chopStart(parse_url($this->subject_url, PHP_URL_HOST), 'www.'),
        );
    }

    protected function preview(): Attribute
    {
        return Attribute::make(
            get: function () {
                $text = StripMarkdown::make()->execute($this->attributes['content']);

                // Not Str::limit() with preserveWords: it strips tags, which drops everything after a "<".
                return Str::length($text) <= 120
                    ? $text
                    : Str::beforeLast(Str::substr($text, 0, 121), ' ').'...';
            },
        )->shouldCache();
    }
}
