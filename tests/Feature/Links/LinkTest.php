<?php

namespace Tests\Feature\Links;

use App\Models\Link;
use Database\Factories\LinkFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_stores_long_subject_urls(): void
    {
        $url = 'https://example.com/'.str_repeat('a', 500);

        $link = LinkFactory::new()->create(['subject_url' => $url]);

        $this->assertSame($url, $link->fresh()->subject_url);
    }

    public function test_it_exposes_the_subject_domain(): void
    {
        $link = LinkFactory::new()->make(['subject_url' => 'https://www.example.com/post?a=1']);

        $this->assertSame('example.com', $link->subject_domain);
    }

    public function test_its_preview_ends_on_a_whole_word(): void
    {
        $link = LinkFactory::new()->make(['content' => str_repeat('extraordinary ', 20)]);

        $this->assertStringEndsWith(' extraordinary...', $link->preview);
    }

    public function test_long_previews_keep_text_after_a_less_than_sign(): void
    {
        $link = LinkFactory::new()->make(['content' => 'I <3 this article so much. '.str_repeat('More words. ', 30)]);

        $this->assertStringStartsWith('I <3 this article so much. More words.', $link->preview);
        $this->assertStringEndsWith('...', $link->preview);
    }

    public function test_it_hides_drafts_and_scheduled_links(): void
    {
        $published = LinkFactory::new()->create();
        $draft = LinkFactory::new()->draft()->create();
        $scheduled = LinkFactory::new()->scheduled()->create();

        $visible = Link::query()->whereKey([$published->id, $draft->id, $scheduled->id])->pluck('id')->all();

        $this->assertSame([$published->id], $visible);
    }

    public function test_it_can_have_a_custom_feed_id(): void
    {
        $link = LinkFactory::new()->create();

        $link->feedData()->create(['identifier' => 'custom']);

        $this->assertSame('custom', $link->fresh()->feed_id);
    }
}
