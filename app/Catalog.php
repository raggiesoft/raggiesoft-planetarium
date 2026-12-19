<?php
/**
 * ============================================================================
 * app/Catalog.php  (Loads the Show Data File Once Per Page Request)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The single place that reads `data/shows.json` and turns it into `Show`
 *     objects the templates can use. Pages ask the Catalog for a show
 *     (`$catalog->show(ShowId::Sanctuary)`) instead of opening the file
 *     themselves.
 *
 *   Why load it only once?
 *     The data file is about a quarter of a megabyte (it includes every timed
 *     lyric line). Reading and decoding it costs time, so the constructor
 *     does it exactly once and keeps the results in memory for the rest of
 *     the request.
 *
 *   Why a flat file instead of a database?
 *     There are only two shows and they change rarely. A plain JSON file is
 *     faster, simpler to back up, and can be reviewed in Git like any other
 *     source file.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class Catalog
{
    /** @var array<string, Show> Shows keyed by their slug. */
    private array $shows = [];

    public function __construct(string $dataFile)
    {
        // `is_readable` checks that the file exists AND that PHP may open it.
        if (!is_readable($dataFile)) {
            throw new \RuntimeException('Show data file is missing. Run: php bin/sync-catalog.php');
        }
        $data = json_decode((string) file_get_contents($dataFile), true, 512, JSON_THROW_ON_ERROR);

        foreach ($data['shows'] ?? [] as $row) {
            $show = Show::fromArray($row);
            // Store each show under its slug string so lookups are instant.
            $this->shows[$show->id->value] = $show;
        }
    }

    /** Returns one show by its enum case. */
    public function show(ShowId $id): Show
    {
        return $this->shows[$id->value]
            ?? throw new \RuntimeException("Show not loaded: {$id->value}");
        // ^ `?? throw` (PHP 8.0+): "use the value on the left, or, if it is
        //   missing, stop with this error."
    }

    /**
     * Both shows, in double-feature order (Show 1 first).
     * @return list<Show>
     */
    public function all(): array
    {
        $list = array_values($this->shows);
        // `usort` sorts in place using our comparison function. The
        // "spaceship" operator `<=>` returns -1, 0, or 1 — exactly what
        // sorting functions expect.
        usort($list, static fn (Show $a, Show $b) => $a->showNumber <=> $b->showNumber);
        return $list;
    }
}
