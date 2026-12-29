<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Models\AudioPodcast;
use App\Models\Comment;
use App\Models\Podcast;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_public_pages_render_cleanly_when_database_is_empty(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Selamat datang di Palpod');
        $this->get(route('new-release'))->assertOk()->assertSee('Belum ada episode video');
        $this->get(route('audio-podcast'))->assertOk()->assertSee('Belum ada Audio Podcast');
    }

    public function test_home_displays_only_published_podcasts_and_audio_podcasts(): void
    {
        $featured = Podcast::factory()->featured()->create([
            'title' => 'Episode Unggulan Publik',
        ]);
        $draft = Podcast::factory()->draft()->create([
            'title' => 'Episode Draf Rahasia',
        ]);
        $audio = AudioPodcast::factory()->published()->create([
            'title' => 'Audio Spotify Publik',
        ]);
        $audioDraft = AudioPodcast::factory()->draft()->create([
            'title' => 'Audio Draf Rahasia',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($featured->title);
        $response->assertSee($audio->title);
        $response->assertDontSee($draft->title);
        $response->assertDontSee($audioDraft->title);
    }

    public function test_new_release_supports_search_and_popular_sorting(): void
    {
        Podcast::factory()->published()->create([
            'title' => 'Belajar Laravel 13',
            'view_count' => 150,
            'published_at' => now()->subDay(),
        ]);
        Podcast::factory()->published()->create([
            'title' => 'Podcast Teknologi Kampus',
            'view_count' => 5000,
            'published_at' => now()->subDays(5),
        ]);

        $this->get(route('new-release', ['q' => 'Laravel']))
            ->assertOk()
            ->assertSee('Belajar Laravel 13')
            ->assertDontSee('Podcast Teknologi Kampus');

        $popularResponse = $this->get(route('new-release', ['sort' => 'popular']));
        $popularResponse->assertOk();
        $popularResponse->assertSeeInOrder(['Podcast Teknologi Kampus', 'Belajar Laravel 13']);
    }

    public function test_podcast_detail_shows_youtube_embed_and_only_approved_comments(): void
    {
        $podcast = Podcast::factory()->published()->create([
            'youtube_id' => 'nHlRu9JUhFo',
            'slug' => 'palpod-kembali',
            'title' => 'Palpod Kembali',
        ]);

        Comment::factory()->approved()->create([
            'commentable_type' => Podcast::class,
            'commentable_id' => $podcast->id,
            'author_name' => 'Rina',
            'body' => 'Komentar resmi yang disetujui.',
        ]);
        Comment::factory()->pending()->create([
            'commentable_type' => Podcast::class,
            'commentable_id' => $podcast->id,
            'author_name' => 'Spammer',
            'body' => 'Komentar pending belum boleh muncul.',
        ]);

        $response = $this->get(route('podcast.show', $podcast->slug));

        $response->assertOk();
        $response->assertSee('https://www.youtube-nocookie.com/embed/nHlRu9JUhFo', false);
        $response->assertSee('Komentar resmi yang disetujui.');
        $response->assertDontSee('Komentar pending belum boleh muncul.');
    }

    public function test_draft_podcast_detail_returns_404(): void
    {
        $draft = Podcast::factory()->draft()->create(['slug' => 'rahasia-draf']);

        $this->get(route('podcast.show', $draft->slug))->assertNotFound();
    }

    public function test_audio_podcast_page_renders_spotify_embed_and_legacy_route_redirects_301(): void
    {
        $this->get('/audio_podcast')->assertRedirect('/audio-podcast')->assertStatus(301);

        $first = AudioPodcast::factory()->published()->create([
            'spotify_episode_id' => '4rOoJ6Egrf8K2IrywzwOMk',
            'slug' => 'audio-satu',
            'title' => 'Audio Satu',
            'published_at' => now()->subDay(),
        ]);
        $second = AudioPodcast::factory()->published()->create([
            'spotify_episode_id' => '7b8c9d0e1f2g3h4i5j6k7l',
            'slug' => 'audio-dua',
            'title' => 'Audio Dua',
            'published_at' => now()->subDays(3),
        ]);

        $this->get(route('audio-podcast'))
            ->assertOk()
            ->assertSee('Listen all episode Now!')
            ->assertSee($first->title)
            ->assertSee($second->title);

        $this->get(route('audio-podcast.show', $first->slug))
            ->assertOk()
            ->assertSee("https://open.spotify.com/embed/episode/{$first->spotify_episode_id}", false);

        $this->get(route('audio-podcast', ['episode' => $second->slug]))
            ->assertOk()
            ->assertSee("https://open.spotify.com/embed/episode/{$second->spotify_episode_id}", false);
    }

    public function test_guest_can_submit_comment_which_enters_pending_queue(): void
    {
        $podcast = Podcast::factory()->published()->create(['slug' => 'uji-komentar']);

        $response = $this->from(route('podcast.show', $podcast->slug))
            ->post(route('comments.store'), [
                'commentable_type' => 'podcast',
                'commentable_id' => $podcast->id,
                'author_name' => 'Budi Santoso',
                'body' => 'Episodenya sangat menginspirasi!',
                'website' => '',
            ]);

        $response->assertRedirect(route('podcast.show', $podcast->slug));
        $response->assertSessionHas('comment_submitted');

        $this->assertDatabaseHas('comments', [
            'commentable_type' => Podcast::class,
            'commentable_id' => $podcast->id,
            'author_name' => 'Budi Santoso',
            'status' => CommentStatus::Pending->value,
        ]);

        $this->get(route('podcast.show', $podcast->slug))
            ->assertDontSee('Episodenya sangat menginspirasi!');
    }

    public function test_guest_comment_honeypot_blocks_bot_submissions(): void
    {
        $podcast = Podcast::factory()->published()->create();

        $response = $this->post(route('comments.store'), [
            'commentable_type' => 'podcast',
            'commentable_id' => $podcast->id,
            'author_name' => 'Bot Spam',
            'body' => 'Klik link ini sekarang!',
            'website' => 'https://spam-site.example',
        ]);

        $response->assertSessionHasErrors('website');
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_guest_comment_submission_is_rate_limited(): void
    {
        $podcast = Podcast::factory()->published()->create();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('comments.store'), [
                'commentable_type' => 'podcast',
                'commentable_id' => $podcast->id,
                'author_name' => "Pendengar {$i}",
                'body' => "Komentar ke {$i} yang valid.",
                'website' => '',
            ])->assertRedirect();
        }

        $this->post(route('comments.store'), [
            'commentable_type' => 'podcast',
            'commentable_id' => $podcast->id,
            'author_name' => 'Pendengar 6',
            'body' => 'Komentar keenam dalam semenit.',
            'website' => '',
        ])->assertStatus(429);
    }
}
