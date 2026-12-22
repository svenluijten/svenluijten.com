<?php

namespace Tests\Feature\Links;

use App\Filament\Resources\Links\Pages\CreateLink;
use App\Filament\Resources\Links\Pages\EditFeedLink;
use App\Filament\Resources\Links\Pages\EditLink;
use App\Models\User;
use Database\Factories\LinkFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class LinkResourceTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $email = 'website@svenluijten.com';

        $this->actingAs(User::query()->firstWhere('email', $email) ?? User::factory()->create(['email' => $email]));
    }

    public function test_it_creates_a_link(): void
    {
        Livewire::test(CreateLink::class)
            ->fillForm([
                'title' => 'The subject',
                'slug' => 'the-subject-of-this-test',
                'subject_url' => 'https://example.com/the-subject',
                'content' => 'This is **great**',
                'published_at' => '2026-01-02 03:04:05',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('links', [
            'title' => 'The subject',
            'slug' => 'the-subject-of-this-test',
            'subject_url' => 'https://example.com/the-subject',
            'content' => 'This is **great**',
            'published_at' => '2026-01-02 03:04:05',
        ]);
    }

    public function test_it_rejects_invalid_links(): void
    {
        $existing = LinkFactory::new()->create();

        Livewire::test(CreateLink::class)
            ->fillForm([
                'title' => 'The subject',
                'slug' => $existing->slug,
                'subject_url' => 'ftp://example.com/file',
                'content' => 'This is **great**',
            ])
            ->call('create')
            ->assertHasFormErrors(['slug', 'subject_url']);
    }

    public function test_it_edits_a_draft(): void
    {
        $link = LinkFactory::new()->draft()->create();

        Livewire::test(EditLink::class, ['record' => $link->ulid])
            ->fillForm(['title' => 'A better title'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('A better title', $link->fresh()->title);
    }

    public function test_editing_the_title_keeps_the_slug(): void
    {
        $link = LinkFactory::new()->create(['title' => 'Teh thing', 'slug' => 'teh-thing-of-this-test']);

        Livewire::test(EditLink::class, ['record' => $link->ulid])
            ->fillForm(['title' => 'The thing'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('teh-thing-of-this-test', $link->fresh()->slug);
    }

    public function test_a_new_link_gets_its_slug_from_the_title(): void
    {
        Livewire::test(CreateLink::class)
            ->fillForm(['title' => 'The thing'])
            ->assertSchemaStateSet(['slug' => 'the-thing']);
    }

    public function test_it_edits_the_feed_id(): void
    {
        $link = LinkFactory::new()->create();

        Livewire::test(EditFeedLink::class, ['record' => $link->ulid])
            ->fillForm(['feed_id' => 'custom'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('custom', $link->fresh()->feed_id);
    }
}
