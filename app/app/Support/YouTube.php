<?php

namespace App\Support;

final class YouTube
{
    /** Accepts youtube.com/watch?v=, youtu.be/, /shorts/, /embed/, /live/ and music.youtube.com links. */
    private const PATTERN = '~^(?:https?://)?(?:www\.|m\.|music\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#/].*)?$~i';

    public static function videoId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        return preg_match(self::PATTERN, trim($url), $m) ? $m[1] : null;
    }

    public static function embedUrl(?string $url): ?string
    {
        $id = self::videoId($url);

        return $id ? "https://www.youtube-nocookie.com/embed/{$id}?rel=0" : null;
    }
}
