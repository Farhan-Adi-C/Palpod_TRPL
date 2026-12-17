<?php

namespace App\Services;

class SpotifyUrlParser
{
    private const ALLOWED_HOSTS = [
        'open.spotify.com',
    ];

    /**
     * Extract a Spotify episode ID from a supported open.spotify.com episode URL, or null if invalid.
     */
    public function extractEpisodeId(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $trimmed = trim($url);

        if ($trimmed === '') {
            return null;
        }

        $parts = parse_url($trimmed);

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower($parts['scheme']);

        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($parts['host']);

        if (! in_array($host, self::ALLOWED_HOSTS, true)) {
            return null;
        }

        $segments = array_values(array_filter(explode('/', trim((string) ($parts['path'] ?? ''), '/'))));

        // Support: /episode/{id}, /embed/episode/{id}, /intl-xx/episode/{id}
        $episodeIndex = array_search('episode', $segments, true);

        if ($episodeIndex === false) {
            return null;
        }

        $candidate = $segments[$episodeIndex + 1] ?? '';

        return $this->isValidEpisodeId($candidate) ? $candidate : null;
    }

    /**
     * Validate that a candidate Spotify episode ID consists of alphanumeric characters.
     */
    public function isValidEpisodeId(string $candidate): bool
    {
        return preg_match('/^[A-Za-z0-9]{10,40}$/', $candidate) === 1;
    }
}
