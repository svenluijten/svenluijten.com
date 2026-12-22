<?php

namespace Tests\Feature\Links;

use App\Models\Link;
use Database\Factories\LinkFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LinkPagesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['services.oggy.key' => null]);
    }

    public function test_the_index_links_to_the_subject_and_the_permalink(): void
    {
        $link = LinkFactory::new()->create(['subject_url' => 'https://example.com/the-subject']);

        $this->get('/links')
            ->assertOk()
            ->assertSee('href="https://example.com/the-subject"', false)
            ->assertSee('href="'.route('links.show', $link).'"', false);
    }

    public function test_the_index_leaves_out_unpublished_links(): void
    {
        LinkFactory::new()->draft()->create(['title' => 'An unfinished draft']);
        LinkFactory::new()->scheduled()->create(['title' => 'A link for tomorrow']);

        $this->get('/links')
            ->assertOk()
            ->assertDontSee('An unfinished draft')
            ->assertDontSee('A link for tomorrow');
    }

    public function test_the_index_has_no_pinned_header(): void
    {
        // Clippings have gaps between them, so a pinned header would show through.
        $this->get('/links')->assertOk()->assertDontSee('header-fade', false);
    }

    public function test_the_index_previews_long_commentary(): void
    {
        LinkFactory::new()->create(['content' => str_repeat('Quite a lot to say. ', 20).'The very end.']);

        $this->get('/links')
            ->assertSeeText('Quite a lot to say.')
            ->assertSeeText('Read the rest')
            ->assertDontSeeText('The very end.');
    }

    public function test_the_index_shows_short_commentary_in_full(): void
    {
        Link::query()->withoutGlobalScopes()->delete();
        LinkFactory::new()->create(['content' => "Yes. **All** of this.\n\n> Quoted words"]);

        $this->get('/links')
            ->assertSeeText('Yes. All of this. Quoted words')
            ->assertDontSeeText('Read the rest');
    }

    public function test_the_index_groups_links_by_year_without_overlapping(): void
    {
        Link::query()->withoutGlobalScopes()->delete();
        LinkFactory::new()->create(['published_at' => '2025-06-01']);
        $newest = LinkFactory::new()->create(['published_at' => '2026-06-30']);
        LinkFactory::new()->count(6)->create(['published_at' => '2026-06-01']);

        $years = $this->get('/links')->assertOk()->viewData('years');

        $this->assertSame([2026, 2025], $years->keys()->all());
        $this->assertTrue($years[2026]->first()['link']->is($newest));

        foreach ($years[2026]->groupBy('lane') as $clippings) {
            $end = 0;

            foreach ($clippings as $clipping) {
                $this->assertGreaterThanOrEqual($end, $clipping['column']);
                $end = $clipping['column'] + $clipping['span'];
            }
        }
    }

    public function test_a_link_page_shows_its_subject_and_commentary(): void
    {
        $link = LinkFactory::new()->create([
            'subject_url' => 'https://www.example.com/the-subject',
            'content' => 'This is **great**',
        ]);

        $this->get(route('links.show', $link))
            ->assertOk()
            ->assertSee('href="https://www.example.com/the-subject"', false)
            ->assertSeeText('example.com')
            ->assertSee('<strong>great</strong>', false);
    }

    public function test_a_draft_is_viewable_by_slug(): void
    {
        $this->get(route('links.show', LinkFactory::new()->draft()->create()))->assertOk();
    }

    public function test_an_unknown_link_is_not_found(): void
    {
        $this->get('/links/this-link-does-not-exist')->assertNotFound();
    }

    public function test_the_explore_page_lists_the_link_blog(): void
    {
        $this->get('/explore')
            ->assertOk()
            ->assertSee('href="'.url('/links').'"', false);
    }
}
