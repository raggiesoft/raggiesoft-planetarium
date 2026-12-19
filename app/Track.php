<?php
/**
 * ============================================================================
 * app/Track.php  (One Chapter of a Planetarium Show)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     A "class" describing a single chapter (song) inside a show: its title,
 *     running time, audio links, story note, and timed lyric lines.
 *
 *   What does `readonly class` mean?
 *     Once a Track object is created, none of its values can ever be changed.
 *     That makes the code safer: a template cannot accidentally overwrite a
 *     song title while it is printing the page.
 *
 *   What is "constructor property promotion"?
 *     Writing `public string $title` directly inside the constructor's
 *     parentheses both declares the property AND fills it in, saving a lot of
 *     repetitive `$this->title = $title;` lines.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final readonly class Track
{
    /**
     * @param int    $number     Chapter number within the show (1–10).
     * @param string $title      Chapter title, e.g. "The Penumbra".
     * @param string $slug       URL-friendly ID used by The Listening Room.
     * @param string $duration   Human running time, e.g. "6:00".
     * @param int    $seconds    The same running time in seconds.
     * @param string $audioUrl   Standard-quality MP3 on the asset library.
     * @param string $hqAudioUrl Studio-quality MP3 on the asset library.
     * @param string $listenUrl  This song's page on music.raggiesoft.com.
     * @param string $storyHtml  Short story note (trusted, pre-cleaned HTML).
     * @param array<int, array{start: float, end: float, text: string}> $cues
     *                           Timed lyric lines for the Dome Theater.
     * @param array<int, array{start: float, src: string, alt: string, kicker: string, caption: string, motion: string}> $cinemaScenes
     *                           Timed Story Cinema™ widescreen scenes from tracks.json.
     */
    public function __construct(
        public int $number,
        public string $title,
        public string $slug,
        public string $duration,
        public int $seconds,
        public string $audioUrl,
        public string $hqAudioUrl,
        public string $listenUrl,
        public string $storyHtml,
        public array $cues,
        public array $cinemaScenes = [],
    ) {
    }

    /**
     * Builds a Track from one entry of `data/shows.json`.
     * A "static factory" is a function you call on the class itself
     * (`Track::fromArray($row)`) to create a new object.
     */
    public static function fromArray(array $row): self
    {
        return new self(
            number: (int) $row['number'],          // Named arguments (`number:`) make
            title: (string) $row['title'],         // long constructor calls readable.
            slug: (string) $row['slug'],
            duration: (string) $row['duration'],
            seconds: (int) $row['seconds'],
            audioUrl: (string) $row['audioUrl'],
            hqAudioUrl: (string) $row['hqAudioUrl'],
            listenUrl: (string) $row['listenUrl'],
            storyHtml: (string) $row['storyHtml'],
            cues: (array) $row['cues'],
            cinemaScenes: (array) ($row['cinemaScenes'] ?? []),
        );
    }

    /**
     * The first real sung line of the chapter (skipping bracketed stage
     * directions like "[Instrumental Intro]"), used as a teaser quote.
     */
    public function firstLyric(): string
    {
        foreach ($this->cues as $cue) {
            $text = trim($cue['text']);
            // `str_starts_with($text, '[')` = "is this a stage direction?"
            if ($text !== '' && !str_starts_with($text, '[') && !str_starts_with($text, '(')) {
                return $text;
            }
        }
        return '';
    }
}
