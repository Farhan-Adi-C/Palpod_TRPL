<?php

namespace App\Services;

class YouTubeUrlParser
{
    private const ALLOWED_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'music.youtube.com',
        'youtu.be',
        'www.youtu.be',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
    ];

    /**
     * Extract an 11-character YouTube video ID from a supported URL, or null if invalid.
     */
    public function extractId(?string $url): ?string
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

        $path = trim((string) ($parts['path'] ?? ''), '/');

        if (str_contains($host, 'youtu.be')) {
            $segment = explode('/', $path)[0] ?? '';

            return $this->isValidId($segment) ? $segment : null;
        }

        if ($path === 'watch' && ! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            $videoId = isset($query['v']) && is_string($query['v']) ? trim($query['v']) : '';

            return $this->isValidId($videoId) ? $videoId : null;
        }

        $segments = explode('/', $path);

        if (count($segments) >= 2 && in_array($segments[0], ['shorts', 'embed', 'live'], true)) {
            return $this->isValidId($segments[1]) ? $segments[1] : null;
        }

        return null;
    }

    /**
     * Validate that a candidate YouTube video ID is strictly 11 URL-safe characters.
     */
    public function isValidId(string $candidate): bool
    {
        return preg_match('/^[A-Za-z0-9_-]{11}$/', $candidate) === 1;
    }
}
