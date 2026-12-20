<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OggyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.oggy.url' => 'https://oggy.test', 'services.oggy.key' => 'oggy_test_key']);
        Http::preventStrayRequests();
    }

    public function test_it_returns_the_image_url_from_oggy(): void
    {
        Http::fake(['oggy.test/v1/images' => Http::response(['url' => 'https://images.test/abc.png', 'created' => true])]);

        $this->assertSame('https://images.test/abc.png', oggy('Hello', 'World'));

        Http::assertSent(fn (Request $request) => $request->url() === 'https://oggy.test/v1/images'
            && $request->hasHeader('Authorization', 'Bearer oggy_test_key')
            && $request['params'] === ['title' => 'Hello', 'subtitle' => 'World']);
    }

    public function test_it_asks_oggy_once_per_title_and_subtitle(): void
    {
        Http::fake(['oggy.test/*' => Http::response(['url' => 'https://images.test/abc.png'])]);

        oggy('Hello', 'World');
        oggy('Hello', 'World');
        oggy('Hello', 'Again');

        Http::assertSentCount(2);
    }

    public function test_it_returns_null_when_oggy_fails_and_tries_again_next_time(): void
    {
        Http::fakeSequence('oggy.test/*')
            ->push(['error' => 'Internal server error'], 500)
            ->push(['url' => 'https://images.test/abc.png']);

        $this->assertNull(oggy('Hello', 'World'));
        $this->assertSame('https://images.test/abc.png', oggy('Hello', 'World'));
    }

    public function test_it_does_not_call_oggy_without_a_key(): void
    {
        config(['services.oggy.key' => null]);
        Http::fake();

        $this->assertNull(oggy('Hello', 'World'));

        Http::assertNothingSent();
    }

    public function test_pages_link_the_image_in_their_open_graph_tags(): void
    {
        $this->withoutVite();
        Http::fake(['oggy.test/*' => Http::response(['url' => 'https://images.test/abc.png'])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta property="og:image" content="https://images.test/abc.png">', false)
            ->assertSee('<meta property="og:image:alt"', false);
    }

    public function test_pages_leave_out_the_image_when_oggy_is_unavailable(): void
    {
        $this->withoutVite();
        config(['services.oggy.key' => null]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('og:image', false);
    }
}
