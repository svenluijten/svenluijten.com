<?php

namespace Tests\Feature\Links;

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
