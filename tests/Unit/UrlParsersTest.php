<?php

namespace Tests\Unit;

use App\Services\SpotifyUrlParser;
use App\Services\YouTubeUrlParser;
use PHPUnit\Framework\TestCase;

class UrlParsersTest extends TestCase
{
    public function test_youtube_url_parser_extracts_id_from_all_supported_formats(): void
    {
        $parser = new YouTubeUrlParser;

        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://www.youtube.com/watch?v=nHlRu9JUhFo'));
        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://m.youtube.com/watch?v=nHlRu9JUhFo&t=42s'));
        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://youtu.be/nHlRu9JUhFo?si=abc123'));
        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://www.youtube.com/shorts/nHlRu9JUhFo'));
        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://www.youtube.com/embed/nHlRu9JUhFo'));
        $this->assertSame('nHlRu9JUhFo', $parser->extractId('https://www.youtube-nocookie.com/embed/nHlRu9JUhFo'));
    }

    public function test_youtube_url_parser_rejects_malformed_or_unsupported_urls(): void
    {
        $parser = new YouTubeUrlParser;

        $this->assertNull($parser->extractId(null));
        $this->assertNull($parser->extractId(''));
        $this->assertNull($parser->extractId('not-a-url'));
        $this->assertNull($parser->extractId('https://vimeo.com/123456789'));
        $this->assertNull($parser->extractId('https://www.youtube.com/watch?v=too_short'));
        $this->assertNull($parser->extractId('https://www.youtube.com/channel/UC12345678901'));
    }

    public function test_spotify_url_parser_extracts_episode_id_and_rejects_other_types(): void
    {
        $parser = new SpotifyUrlParser;

        $this->assertSame(
            '4rOoJ6Egrf8K2IrywzwOMk',
            $parser->extractEpisodeId('https://open.spotify.com/episode/4rOoJ6Egrf8K2IrywzwOMk?si=xyz999'),
        );
        $this->assertSame(
            '4rOoJ6Egrf8K2IrywzwOMk',
            $parser->extractEpisodeId('https://open.spotify.com/intl-id/episode/4rOoJ6Egrf8K2IrywzwOMk'),
        );
        $this->assertSame(
            '4rOoJ6Egrf8K2IrywzwOMk',
            $parser->extractEpisodeId('https://open.spotify.com/embed/episode/4rOoJ6Egrf8K2IrywzwOMk'),
        );

        $this->assertNull($parser->extractEpisodeId(null));
        $this->assertNull($parser->extractEpisodeId('https://open.spotify.com/track/4rOoJ6Egrf8K2IrywzwOMk'));
        $this->assertNull($parser->extractEpisodeId('https://open.spotify.com/show/4rOoJ6Egrf8K2IrywzwOMk'));
        $this->assertNull($parser->extractEpisodeId('https://spotify.example.com/episode/4rOoJ6Egrf8K2IrywzwOMk'));
    }
}
