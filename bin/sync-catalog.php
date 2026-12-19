<?php
/**
 * ============================================================================
 * bin/sync-catalog.php  (Planetarium Show Data Refresher — Command-Line Tool)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     A small PHP program you run from the Terminal (not from a web browser):
 *
 *         php bin/sync-catalog.php
 *
 *     It copies the two Planetarium albums — *Sanctuary (Zero-G)* and
 *     *Mile Marker 98* — out of The Listening Room's master music catalog and
 *     saves them into `data/shows.json`, the only data file the Planetarium
 *     website reads.
 *
 *   Why does it exist?
 *     `music.raggiesoft.com` owns the "single source of truth" for every song
 *     (titles, running times, audio links, story notes). Instead of retyping
 *     that information by hand (and risking typos that drift out of sync),
 *     this script re-copies it whenever the catalog changes.
 *
 *   What inputs feed into it?
 *     1. `../music/src/lib/data/musicCatalog.json` — the master catalog.
 *     2. The timed-lyrics files (`*.vtt`) for every song, read straight from
 *        the local `raggiesoft-assets` folder. We convert each one into a
 *        simple list of `{ start, end, text }` "cues" so the Dome Theater can
 *        show synced lyrics without the browser downloading anything extra.
 *
 *   What output does it produce?
 *     `data/shows.json` — a tidy, website-ready file with exactly two shows.
 *
 *   What is a "command-line interface" (CLI) script?
 *     PHP can run in two places: inside a web server (answering browser
 *     requests) or directly in a Terminal. The constant `PHP_SAPI` tells us
 *     which one is running; we refuse to run inside a web server so visitors
 *     can never trigger this script from the internet.
 * ============================================================================
 */

declare(strict_types=1);
// ^ `strict_types=1` tells PHP to stop silently converting values between types
//   (for example, the string "5" into the number 5). Mistakes become loud errors
//   instead of quiet bugs, which is much easier to debug.

// --------------------------------------------------------------------------
// STEP 0: Safety guard — only run from the Terminal.
// --------------------------------------------------------------------------
if (PHP_SAPI !== 'cli') {
    // `http_response_code(403)` would mean "Forbidden" if a browser ever reached us.
    http_response_code(403);
    exit('This tool only runs from the command line.');
}

// --------------------------------------------------------------------------
// STEP 1: Work out where all the files live.
// --------------------------------------------------------------------------
// `__DIR__` is a "magic constant" holding the folder this file lives in
// (`.../planetarium/bin`). `dirname(__DIR__)` climbs up one level to the
// Planetarium project root.
$projectRoot = dirname(__DIR__);

// The Listening Room lives in a sibling folder: `subdomains/music/`.
$catalogPath = $projectRoot . '/../music/src/lib/data/musicCatalog.json';

// The shared asset library (`raggiesoft-assets`) sits three folders higher:
// planetarium -> subdomains -> raggiesoft.com -> raggiesoft-servers.
$assetsRoot = $projectRoot . '/../../../raggiesoft-assets/engine-room-records/artists/the-stardust-engine';

// Where we save the finished data file.
$outputPath = $projectRoot . '/data/shows.json';

// --------------------------------------------------------------------------
// STEP 2: Describe the two shows we care about.
// --------------------------------------------------------------------------
// Each entry maps the catalog's album "slug" (its URL-friendly ID) to the
// shorter slug the Planetarium uses in its own web addresses, plus the
// in-universe facts that only the Planetarium needs.
$showDefinitions = [
    [
        'albumSlug' => '2003-sanctuary-zero-g',
        'showSlug'  => 'sanctuary-zero-g',
        'showNumber' => 1,
        'moon'      => 'Moon 1',
        'voice'     => 'Cassidy O\'Connell',
        'tagline'   => 'Cassidy\'s weightless orbit. A quiet sanctuary in the endless black.',
        'watchNote' => 'Watch first',
    ],
    [
        'albumSlug' => '2003-mile-marker-98',
        'showSlug'  => 'mile-marker-98',
        'showNumber' => 2,
        'moon'      => 'Moon 2',
        'voice'     => 'Ryan O\'Connell',
        'tagline'   => 'Ryan\'s long road home, retold as a rescue among the stars.',
        'watchNote' => 'Watch second',
    ],
];

// --------------------------------------------------------------------------
// STEP 3: Load the master catalog.
// --------------------------------------------------------------------------
if (!is_file($catalogPath)) {
    // `fwrite(STDERR, ...)` prints to the Terminal's error stream (shown in red
    // by many terminals) instead of normal output.
    fwrite(STDERR, "Could not find the music catalog at: {$catalogPath}\n");
    exit(1); // A non-zero exit code tells other scripts "this failed".
}

// `file_get_contents` reads the whole file into one big string, then
// `json_decode(..., true, 512, JSON_THROW_ON_ERROR)` turns that JSON text into
// PHP arrays. `JSON_THROW_ON_ERROR` makes broken JSON stop the script loudly.
$catalog = json_decode((string) file_get_contents($catalogPath), true, 512, JSON_THROW_ON_ERROR);

/**
 * Searches the catalog (no matter how deeply nested) for the album whose
 * `slug` matches. We search recursively because the catalog groups albums
 * under artists, and we do not want to depend on that exact nesting.
 *
 * @param mixed  $node The current piece of the catalog we are looking inside.
 * @param string $slug The album slug we are hunting for.
 * @return array|null The album array, or `null` if it was not found.
 */
function findAlbum(mixed $node, string $slug): ?array
{
    // Only arrays can contain albums, so anything else is a dead end.
    if (!is_array($node)) {
        return null;
    }
    // An album is an array that has a matching slug AND a list of tracks.
    if (($node['slug'] ?? null) === $slug && isset($node['tracks']) && is_array($node['tracks'])) {
        return $node;
    }
    // Otherwise, look inside every child value one by one.
    foreach ($node as $child) {
        $found = findAlbum($child, $slug);
        if ($found !== null) {
            return $found;
        }
    }
    return null;
}

/**
 * Converts a WebVTT timestamp such as `00:01:14.200` into plain seconds
 * (`74.2`), which is what the browser's audio player reports while playing.
 */
function vttTimeToSeconds(string $stamp): float
{
    // `explode(':', ...)` splits "00:01:14.200" into ["00", "01", "14.200"].
    $parts = array_map('floatval', explode(':', trim($stamp)));
    // Some files omit the hours ("01:14.200"); `array_pad` adds a leading 0.
    while (count($parts) < 3) {
        array_unshift($parts, 0.0);
    }
    [$hours, $minutes, $seconds] = $parts;
    return round($hours * 3600 + $minutes * 60 + $seconds, 3);
}

/**
 * Reads one `.vtt` timed-lyrics file and returns a list of cues.
 *
 * How WebVTT files look:
 *     WEBVTT
 *     NOTE ...comment lines...
 *
 *     00:00:43.428 --> 00:00:48.500
 *     We crossed the line into the dark
 *
 * Each "block" (separated by blank lines) has a timing line with `-->` and
 * then one or more lines of text.
 */
function parseVtt(string $path): array
{
    if (!is_file($path)) {
        return [];
    }
    // Normalize Windows line endings (`\r\n`) to plain `\n` first.
    $text = str_replace(["\r\n", "\r"], "\n", (string) file_get_contents($path));
    // `preg_split('/\n{2,}/', ...)` cuts the file wherever two or more line
    // breaks in a row appear — that is, at every blank line between blocks.
    $blocks = preg_split('/\n{2,}/', $text) ?: [];
    $cues = [];
    foreach ($blocks as $block) {
        $lines = array_values(array_filter(explode("\n", trim($block)), static fn ($l) => $l !== ''));
        // Find the timing line (the one containing the `-->` arrow).
        foreach ($lines as $i => $line) {
            if (str_contains($line, '-->')) {
                [$start, $end] = array_map('trim', explode('-->', $line, 2));
                // Some timing lines carry extra settings after the end time
                // ("00:00:48.500 align:center"); keep only the timestamp itself.
                $end = strtok($end, ' ') ?: $end;
                // Everything after the timing line is the lyric text.
                $cueText = implode("\n", array_slice($lines, $i + 1));
                if ($cueText !== '') {
                    $cues[] = [
                        'start' => vttTimeToSeconds($start),
                        'end'   => vttTimeToSeconds($end),
                        'text'  => $cueText,
                    ];
                }
                break;
            }
        }
    }
    return $cues;
}

/**
 * Keeps only a small, safe set of HTML tags from the catalog's story notes,
 * and normalizes any legacy `®` on "The Cosmic Tidal Lock Sound" to common-law `™`.
 */
function cleanHtml(string $html): string
{
    $clean = strip_tags($html, '<p><em><strong><br><ul><ol><li>');
    return str_replace('Cosmic Tidal Lock Sound®', 'Cosmic Tidal Lock Sound™', $clean);
}

/**
 * Converts a Story Cinema™ `start` timestamp (such as `"2:04"` or `"00:00:34.657"`)
 * into seconds (`124.0` or `34.657`).
 */
function sceneStartToSeconds(int|float|string $stamp): float
{
    if (is_int($stamp) || is_float($stamp)) {
        return round((float) $stamp, 3);
    }
    return str_contains($stamp, ':') ? vttTimeToSeconds($stamp) : round((float) $stamp, 3);
}

/**
 * Reads an album's `tracks.json` file from `raggiesoft-assets` and indexes any
 * `stageMedia` scenes by `fileName`, normalizing relative `/...` paths onto
 * `https://assets.raggiesoft.com/...` and cycling gentle Ken Burns camera
 * motions when a scene omits an explicit `motion` key.
 *
 * @return array<string, list<array{start: float, src: string, alt: string, kicker: string, caption: string, motion: string}>>
 */
function loadAlbumCinemaScenes(string $tracksJsonPath): array
{
    if (!is_file($tracksJsonPath)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents($tracksJsonPath), true, 512, JSON_THROW_ON_ERROR);
    $motions = ['push-in', 'float', 'pan-right', 'pull-out', 'pan-left', 'drift-up-right'];
    $byFile = [];
    foreach ($decoded['tracks'] ?? [] as $rawTrack) {
        $fn = (string) ($rawTrack['fileName'] ?? '');
        $media = $rawTrack['stageMedia'] ?? [];
        if ($fn === '' || !is_array($media) || $media === []) {
            continue;
        }
        $scenes = [];
        foreach (array_values($media) as $idx => $item) {
            if (!is_array($item) || ($item['kind'] ?? 'image') !== 'image') {
                continue;
            }
            $src = trim((string) ($item['src'] ?? ''));
            if ($src === '') {
                continue;
            }
            if (str_starts_with($src, '/')) {
                $src = 'https://assets.raggiesoft.com' . $src;
            }
            $scenes[] = [
                'start'   => sceneStartToSeconds($item['start'] ?? 0),
                'src'     => $src,
                'alt'     => (string) ($item['alt'] ?? ''),
                'kicker'  => (string) ($item['kicker'] ?? ''),
                'caption' => (string) ($item['caption'] ?? ''),
                'motion'  => (string) ($item['motion'] ?? $motions[$idx % count($motions)]),
            ];
        }
        if ($scenes !== []) {
            $byFile[$fn] = $scenes;
        }
    }
    return $byFile;
}

/**
 * Converts a running time like "5:29" into seconds (329).
 */
function durationToSeconds(string $duration): int
{
    $parts = array_map('intval', explode(':', $duration));
    return count($parts) === 2 ? $parts[0] * 60 + $parts[1] : 0;
}

// --------------------------------------------------------------------------
// STEP 4: Build the website-ready data for each show.
// --------------------------------------------------------------------------
$shows = [];
foreach ($showDefinitions as $def) {
    $album = findAlbum($catalog, $def['albumSlug']);
    if ($album === null) {
        fwrite(STDERR, "Album not found in catalog: {$def['albumSlug']}\n");
        exit(1);
    }

    $albumCinema = loadAlbumCinemaScenes($assetsRoot . '/' . $def['albumSlug'] . '/tracks.json');
    $tracks = [];
    $totalSeconds = 0;
    foreach ($album['tracks'] as $track) {
        $seconds = durationToSeconds((string) ($track['duration'] ?? '0:00'));
        $totalSeconds += $seconds;
        $fileName = (string) ($track['fileName'] ?? '');

        $tracks[] = [
            'number'       => (int) ($track['track'] ?? 0),
            'title'        => (string) ($track['title'] ?? ''),
            'slug'         => (string) ($track['slug'] ?? ''),
            'duration'     => (string) ($track['duration'] ?? ''),
            'seconds'      => $seconds,
            // `strtok($url, '?')` drops any `?v=...` cache-busting suffix so we
            // can add our own consistently later if needed.
            'audioUrl'     => (string) ($track['audioUrl'] ?? ''),
            'hqAudioUrl'   => (string) ($track['hqAudioUrl'] ?? ''),
            'listenUrl'    => 'https://music.raggiesoft.com/the-stardust-engine/' . $def['albumSlug'] . '/' . ($track['slug'] ?? ''),
            'storyHtml'    => cleanHtml((string) ($track['loreNoteHtml'] ?? '')),
            // Pipe operator (`|>`, new in PHP 8.5): feeds the value on the left
            // into the function on the right, reading top-to-bottom like a
            // recipe. Here: build the file path, then parse it into cues.
            'cues'         => ($assetsRoot . '/' . $def['albumSlug'] . '/lyrics/' . $fileName . '.vtt') |> parseVtt(...),
            'cinemaScenes' => $albumCinema[$fileName] ?? [],
        ];
    }

    $shows[] = [
        'slug'         => $def['showSlug'],
        'albumSlug'    => $def['albumSlug'],
        'showNumber'   => $def['showNumber'],
        'moon'         => $def['moon'],
        'voice'        => $def['voice'],
        'tagline'      => $def['tagline'],
        'watchNote'    => $def['watchNote'],
        'title'        => (string) ($album['title'] ?? ''),
        'subtitle'     => (string) ($album['subtitle'] ?? ''),
        'artist'       => (string) ($album['artist'] ?? 'The Stardust Engine'),
        'year'         => (string) ($album['year'] ?? '2003'),
        'premiereDate' => (string) ($album['temporalCoverage'] ?? '2003-10-10'),
        'genre'        => (string) ($album['genre'] ?? ''),
        'description'  => (string) ($album['description'] ?? ''),
        'linerNotes'   => array_values(array_map('strval', $album['linerNotes'] ?? [])),
        'artwork'      => (string) ($album['artwork'] ?? ''),
        'socialPreview' => (string) ($album['socialPreview'] ?? ''),
        'listenUrl'    => 'https://music.raggiesoft.com/the-stardust-engine/' . $def['albumSlug'],
        'totalSeconds' => $totalSeconds,
        'tracks'       => $tracks,
    ];
}

// --------------------------------------------------------------------------
// STEP 5: Save the result.
// --------------------------------------------------------------------------
// `JSON_PRETTY_PRINT` adds indentation so humans can read diffs in Git;
// `JSON_UNESCAPED_SLASHES` / `JSON_UNESCAPED_UNICODE` keep URLs and curly
// quotes readable instead of turning them into `\/` and `\u2019` codes.
$json = json_encode(
    ['generatedFrom' => 'music.raggiesoft.com catalog', 'shows' => $shows],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
);

// Make sure the `data/` folder exists (`0775` = owner & group may write).
if (!is_dir(dirname($outputPath))) {
    mkdir(dirname($outputPath), 0775, true);
}
file_put_contents($outputPath, $json . "\n");

// Print a friendly summary so you know it worked.
foreach ($shows as $show) {
    $cueCount = array_sum(array_map(static fn ($t) => count($t['cues']), $show['tracks']));
    printf("  ✓ Show %d: %s — %d chapters, %d lyric cues\n", $show['showNumber'], $show['title'], count($show['tracks']), $cueCount);
}
echo "Saved: data/shows.json\n";
