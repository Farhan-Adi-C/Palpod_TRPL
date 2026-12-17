<?php

namespace Tests\Feature\Admin;

use App\Enums\CommentStatus;
use App\Enums\ContentStatus;
use App\Models\AudioPodcast;
use App\Models\Comment;
use App\Models\Podcast;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operations_manager_receives_403_on_content_and_comment_routes(): void
    {
        $opsManager = User::factory()->operationsManager()->create();
        $podcast = Podcast::factory()->create();
        $audio = AudioPodcast::factory()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($opsManager)->get(route('admin.podcasts.index'))->assertForbidden();
        $this->actingAs($opsManager)->get(route('admin.podcasts.create'))->assertForbidden();
        $this->actingAs($opsManager)->post(route('admin.podcasts.store'), [])->assertForbidden();
        $this->actingAs($opsManager)->get(route('admin.podcasts.edit', $podcast))->assertForbidden();
        $this->actingAs($opsManager)->delete(route('admin.podcasts.destroy', $podcast))->assertForbidden();

        $this->actingAs($opsManager)->get(route('admin.audio-podcasts.index'))->assertForbidden();
        $this->actingAs($opsManager)->get(route('admin.audio-podcasts.create'))->assertForbidden();
        $this->actingAs($opsManager)->delete(route('admin.audio-podcasts.destroy', $audio))->assertForbidden();

        $this->actingAs($opsManager)->get(route('admin.comments.index'))->assertForbidden();
        $this->actingAs($opsManager)->patch(route('admin.comments.approve', $comment))->assertForbidden();
        $this->actingAs($opsManager)->patch(route('admin.comments.reject', $comment))->assertForbidden();
        $this->actingAs($opsManager)->delete(route('admin.comments.destroy', $comment))->assertForbidden();
    }

    public function test_content_manager_can_crud_video_podcasts_and_rejects_duplicate_youtube_id(): void
    {
        $contentManager = User::factory()->contentManager()->create();

        $storeResponse = $this->actingAs($contentManager)->post(route('admin.podcasts.store'), [
            'youtube_url' => 'https://youtu.be/nHlRu9JUhFo?si=share',
            'title' => 'Episode Perdana Palpod',
            'subtitle' => 'Pembuka musim baru',
            'description' => 'Deskripsi lengkap episode perdana.',
            'duration_minutes' => 19,
            'duration_seconds_part' => 30,
            'is_featured' => '1',
            'status' => ContentStatus::Published->value,
        ]);

        $storeResponse->assertRedirect(route('admin.podcasts.index'));

        $podcast = Podcast::query()->where('youtube_id', 'nHlRu9JUhFo')->firstOrFail();
        $this->assertSame('episode-perdana-palpod', $podcast->slug);
        $this->assertSame(1170, $podcast->duration_seconds);
        $this->assertTrue($podcast->is_featured);

        // Duplicate YouTube ID should fail validation
        $duplicateResponse = $this->actingAs($contentManager)->post(route('admin.podcasts.store'), [
            'youtube_url' => 'https://www.youtube.com/watch?v=nHlRu9JUhFo',
            'title' => 'Duplikat Video',
            'status' => ContentStatus::Draft->value,
        ]);
        $duplicateResponse->assertSessionHasErrors('youtube_id');

        // Update
        $updateResponse = $this->actingAs($contentManager)->put(route('admin.podcasts.update', $podcast), [
            'youtube_url' => 'https://www.youtube.com/shorts/dQw4w9WgXcQ',
            'title' => 'Episode Perdana Revisi',
            'slug' => 'episode-perdana-revisi',
            'duration_minutes' => 25,
            'duration_seconds_part' => 0,
            'is_featured' => '0',
            'status' => ContentStatus::Published->value,
        ]);
        $updateResponse->assertRedirect(route('admin.podcasts.index'));

        $podcast->refresh();
        $this->assertSame('dQw4w9WgXcQ', $podcast->youtube_id);
        $this->assertSame('episode-perdana-revisi', $podcast->slug);
        $this->assertSame(1500, $podcast->duration_seconds);
        $this->assertFalse($podcast->is_featured);

        // Delete
        $this->actingAs($contentManager)
            ->delete(route('admin.podcasts.destroy', $podcast))
            ->assertRedirect(route('admin.podcasts.index'));

        $this->assertDatabaseMissing('podcasts', ['id' => $podcast->id]);
    }

    public function test_content_manager_can_crud_audio_podcasts_with_cover_upload_and_podcast_link(): void
    {
        Storage::fake('public');

        $superAdmin = User::factory()->superAdmin()->create();
        $video = Podcast::factory()->published()->create();

        $storeResponse = $this->actingAs($superAdmin)->post(route('admin.audio-podcasts.store'), [
            'spotify_url' => 'https://open.spotify.com/episode/4rOoJ6Egrf8K2IrywzwOMk?si=test123',
            'title' => 'Audio Episode Pertama',
            'description' => 'Versi audio di Spotify.',
            'duration_minutes' => 32,
            'duration_seconds_part' => 15,
            'podcast_id' => $video->id,
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 400, 400),
            'status' => ContentStatus::Published->value,
        ]);

        $storeResponse->assertRedirect(route('admin.audio-podcasts.index'));

        $audio = AudioPodcast::query()->where('spotify_episode_id', '4rOoJ6Egrf8K2IrywzwOMk')->firstOrFail();
        $this->assertSame($video->id, $audio->podcast_id);
        $this->assertSame(1935, $audio->duration_seconds);
        $this->assertNotNull($audio->cover_image_path);
        Storage::disk('public')->assertExists($audio->cover_image_path);

        $coverPath = $audio->cover_image_path;

        // Delete removes cover file too
        $this->actingAs($superAdmin)
            ->delete(route('admin.audio-podcasts.destroy', $audio))
            ->assertRedirect(route('admin.audio-podcasts.index'));

        $this->assertDatabaseMissing('audio_podcasts', ['id' => $audio->id]);
        Storage::disk('public')->assertMissing($coverPath);
    }

    public function test_content_manager_can_moderate_comments_and_sidebar_displays_pending_badge(): void
    {
        $contentManager = User::factory()->contentManager()->create();
        $podcast = Podcast::factory()->published()->create(['slug' => 'episode-moderasi']);

        $comment = Comment::factory()->pending()->create([
            'commentable_type' => Podcast::class,
            'commentable_id' => $podcast->id,
            'author_name' => 'Andi',
            'body' => 'Komentar bagus sekali!',
        ]);

        // Sidebar displays pending badge
        $this->actingAs($contentManager)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Komentar bagus sekali!');

        // Approve comment
        $this->actingAs($contentManager)
            ->from(route('admin.comments.index'))
            ->patch(route('admin.comments.approve', $comment))
            ->assertRedirect(route('admin.comments.index'));

        $comment->refresh();
        $this->assertSame(CommentStatus::Approved, $comment->status);
        $this->assertSame($contentManager->id, $comment->moderated_by);
        $this->assertNotNull($comment->moderated_at);

        // Public page now shows approved comment
        $this->get(route('podcast.show', $podcast->slug))
            ->assertOk()
            ->assertSee('Komentar bagus sekali!');

        // Reject comment
        $this->actingAs($contentManager)
            ->patch(route('admin.comments.reject', $comment))
            ->assertRedirect();

        $this->get(route('podcast.show', $podcast->slug))
            ->assertDontSee('Komentar bagus sekali!');

        // Delete comment
        $this->actingAs($contentManager)
            ->delete(route('admin.comments.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
