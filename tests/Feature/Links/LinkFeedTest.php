<?php

namespace Tests\Feature\Links;

use App\Models\Link;
use Database\Factories\BlogPostFactory;
use Database\Factories\LinkFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\File;
use SimpleXMLElement;
use Tests\TestCase;

class LinkFeedTest extends TestCase
{
    use DatabaseTransactions;

    private string $temporaryStoragePath;

    protected function setUp(): void
    {
        parent::setUp();

        // Generating feeds writes to storage, so keep it away from the real ones.
        $this->temporaryStoragePath = sys_get_temp_dir().'/link-feed-test-'.uniqid();
        File::makeDirectory($this->temporaryStoragePath.'/feeds', recursive: true);
        $this->app->useStoragePath($this->temporaryStoragePath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->temporaryStoragePath);

        parent::tearDown();
    }

    public function test_link_entries_point_to_the_subject(): void
    {
        $link = LinkFactory::new()->create(['subject_url' => 'https://example.com/?a=1&b=2']);

        $this->artisan('app:generate-feeds')->assertSuccessful();

        foreach (['links', 'all'] as $feed) {
            $entry = $this->entry($feed, $link->title);

            $this->assertSame([
                'alternate' => 'https://example.com/?a=1&b=2',
                'related' => route('links.show', $link),
            ], $this->linksOf($entry));
        }
    }

    public function test_link_entries_contain_the_commentary_and_permalink(): void
    {
        $link = LinkFactory::new()->create(['content' => 'This is **great**']);

        $this->artisan('app:generate-feeds')->assertSuccessful();

        $content = $this->entry('links', $link->title)->content;

        $this->assertSame('html', (string) $content['type']);
        $this->assertSame(url('/'), (string) $content->attributes('xml', true)['base']);
        $this->assertStringContainsString('<strong>great</strong>', (string) $content);
        $this->assertStringContainsString('<a href="'.route('links.show', $link).'">', (string) $content);
    }

    public function test_unpublished_links_are_left_out(): void
    {
        LinkFactory::new()->draft()->create(['title' => 'An unfinished draft']);
        LinkFactory::new()->scheduled()->create(['title' => 'A link for tomorrow']);

        $this->artisan('app:generate-feeds')->assertSuccessful();

        foreach (['links', 'all'] as $feed) {
            $this->assertNull($this->entry($feed, 'An unfinished draft'));
            $this->assertNull($this->entry($feed, 'A link for tomorrow'));
        }
    }

    public function test_other_entries_stay_unchanged(): void
    {
        $blogPost = BlogPostFactory::new()->create(['published_at' => now()->subDay()]);

        $this->artisan('app:generate-feeds')->assertSuccessful();

        $entry = $this->entry('blog-posts', $blogPost->title);

        $this->assertCount(0, $entry->content);
        $this->assertSame(['alternate' => route('blog.show', $blogPost)], $this->linksOf($entry));
    }

    public function test_an_empty_links_feed_is_valid(): void
    {
        Link::query()->withoutGlobalScopes()->delete();

        $this->artisan('app:generate-feeds')->assertSuccessful();

        $feed = $this->feed('links');

        $this->assertCount(0, $feed->entry);
        $this->assertNotEmpty((string) $feed->updated);
    }

    public function test_the_feed_is_listed(): void
    {
        $this->withoutVite();
        config(['services.oggy.key' => null]);

        $this->get('/feeds')->assertSee('/feeds/links.xml');
        $this->get('/explore')->assertSee('/feeds/links.xml');
    }

    private function feed(string $name): SimpleXMLElement
    {
        $path = "{$this->temporaryStoragePath}/feeds/{$name}.xml";
        $this->assertFileExists($path);

        return simplexml_load_file($path);
    }

    private function entry(string $feed, string $title): ?SimpleXMLElement
    {
        foreach ($this->feed($feed)->entry as $entry) {
            if ((string) $entry->title === $title) {
                return $entry;
            }
        }

        return null;
    }

    /**
     * @return array<string, string> URLs keyed by their "rel".
     */
    private function linksOf(SimpleXMLElement $entry): array
    {
        $links = [];

        foreach ($entry->link as $link) {
            $links[(string) $link['rel']] = (string) $link['href'];
        }

        return $links;
    }
}
