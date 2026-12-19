<?php
/**
 * ============================================================================
 * app/Show.php  (One Complete Planetarium Feature Show)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     Describes a whole show — *Sanctuary (Zero-G)* or *Mile Marker 98* —
 *     including its artwork, liner notes, and its ten chapters (`Track`s).
 *
 *   Two modern PHP features you will see here:
 *
 *   1. Asymmetric visibility — `public private(set)` (PHP 8.4+)
 *      Anyone may READ `$show->title`, but only code inside this class may
 *      WRITE it. It is a lighter-weight cousin of `readonly`.
 *
 *   2. Property hooks — `public string $url { get => ...; }` (PHP 8.4+)
 *      A "virtual" property that is calculated fresh each time it is read,
 *      instead of being stored. Templates can write `$show->url` exactly as if
 *      it were a normal value, while the class quietly builds the web address
 *      from the show's ID. (Hooks cannot live on `readonly` properties, which
 *      is why this class uses `private(set)` instead.)
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class Show
{
    /**
     * @param list<string> $linerNotes Paragraphs of album liner notes.
     * @param list<Track>  $tracks     The ten chapters, in running order.
     */
    public function __construct(
        public private(set) ShowId $id,
        public private(set) int $showNumber,
        public private(set) string $title,
        public private(set) string $subtitle,
        public private(set) string $moon,
        public private(set) string $voice,
        public private(set) string $tagline,
        public private(set) string $watchNote,
        public private(set) string $artist,
        public private(set) string $premiereDate,
        public private(set) string $genre,
        public private(set) string $description,
        public private(set) array $linerNotes,
        public private(set) string $artwork,
        public private(set) string $socialPreview,
        public private(set) string $listenUrl,
        public private(set) int $totalSeconds,
        public private(set) array $tracks,
    ) {
    }

    // ------------------------------------------------------------------
    // Virtual (hooked) properties — calculated on demand, never stored.
    // ------------------------------------------------------------------

    /** The printed program page, e.g. `/shows/sanctuary-zero-g`. */
    public string $url {
        get => '/shows/' . $this->id->value;
    }

    /** The Dome Theater page that plays the show, e.g. `/dome/mile-marker-98`. */
    public string $domeUrl {
        get => '/dome/' . $this->id->value;
    }

    /** Friendly running time, e.g. "55 minutes". `intdiv` = whole-number division. */
    public string $runtimeLabel {
        get => intdiv($this->totalSeconds, 60) . ' minutes';
    }

    /** "Show 1", "Show 2" — handy for badges. */
    public string $showLabel {
        get => 'Show ' . $this->showNumber;
    }

    /**
     * Builds a Show from one entry of `data/shows.json`.
     * `array_map(Track::fromArray(...), ...)` uses PHP's "first-class callable"
     * syntax: `Track::fromArray(...)` (with literal dots) means "the function
     * itself", passed along so `array_map` can call it once per chapter.
     */
    public static function fromArray(array $row): self
    {
        return new self(
            id: ShowId::from((string) $row['slug']),
            showNumber: (int) $row['showNumber'],
            title: (string) $row['title'],
            subtitle: (string) $row['subtitle'],
            moon: (string) $row['moon'],
            voice: (string) $row['voice'],
            tagline: (string) $row['tagline'],
            watchNote: (string) $row['watchNote'],
            artist: (string) $row['artist'],
            premiereDate: (string) $row['premiereDate'],
            genre: (string) $row['genre'],
            description: (string) $row['description'],
            linerNotes: array_values((array) $row['linerNotes']),
            artwork: (string) $row['artwork'],
            socialPreview: (string) $row['socialPreview'],
            listenUrl: (string) $row['listenUrl'],
            totalSeconds: (int) $row['totalSeconds'],
            tracks: array_map(Track::fromArray(...), (array) $row['tracks']),
        );
    }

    /**
     * Returns chapter number `$n` (1-based), or `null` if it does not exist.
     */
    public function chapter(int $n): ?Track
    {
        // Arrays count from 0, chapters count from 1, so subtract one.
        return $this->tracks[$n - 1] ?? null;
    }
}
