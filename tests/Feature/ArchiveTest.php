<?php

namespace Tests\Feature;

use App\Models\Article;
use Database\Factories\BlogPostFactory;
use Database\Factories\ConcertFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ArchiveTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['services.oggy.key' => null]);
    }

    public function test_it_lists_published_content_of_every_type_by_year_with_the_newest_first(): void
    {
        Article::query()->create(['title' => 'An archived article', 'slug' => 'archived-article', 'published_at' => '1991-03-01']);
        BlogPostFactory::new()->create(['title' => 'An archived blog post', 'slug' => 'archived-blog-post', 'published_at' => '1991-02-01']);
        ConcertFactory::new()->create(['title' => 'An archived concert', 'slug' => 'archived-concert', 'date' => '1989-12-31', 'published_at' => '1990-01-01']);

        $this->get('/archive')
            ->assertOk()
            ->assertSeeInOrder([
                '1991',
                route('articles.show', 'archived-article'), 'An archived article',
                route('blog.show', 'archived-blog-post'), 'An archived blog post',
                '1990',
                route('concerts.show', ['date' => '1989-12-31', 'concert' => 'archived-concert']), 'An archived concert',
            ]);
    }

    public function test_it_leaves_out_drafts_and_scheduled_content(): void
    {
        foreach (['draft' => null, 'scheduled' => now()->addDay()] as $state => $publishedAt) {
            Article::query()->create(['title' => "A $state article", 'slug' => "$state-article", 'published_at' => $publishedAt]);
            BlogPostFactory::new()->create(['title' => "A $state blog post", 'slug' => "$state-blog-post", 'published_at' => $publishedAt]);
            ConcertFactory::new()->create(['title' => "A $state concert", 'slug' => "$state-concert", 'published_at' => $publishedAt]);
        }

        $response = $this->get('/archive')->assertOk();

        foreach (['draft', 'scheduled'] as $state) {
            $response->assertDontSee("A $state article")
                ->assertDontSee("A $state blog post")
                ->assertDontSee("A $state concert");
        }
    }
}
