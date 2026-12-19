<?php
/**
 * ============================================================================
 * app/ShowId.php  (The Two Planetarium Shows, as an "Enum")
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is an enum?
 *     An "enumeration" is a fixed, named list of allowed choices. The
 *     Planetarium currently runs exactly two shows, so instead of passing
 *     loose strings like "sanctuary-zero-g" around (where a typo such as
 *     "sanctuary-zerog" would silently break things), the rest of the code
 *     uses `ShowId::Sanctuary` or `ShowId::MileMarker`. PHP itself guarantees
 *     nothing else can sneak in.
 *
 *   What is a "backed" enum?
 *     `enum ShowId: string` means every case is backed by a real string value
 *     (the URL slug). `ShowId::tryFrom('mile-marker-98')` turns a slug from the
 *     web address back into the matching case, or returns `null` if the slug
 *     is unknown — perfect for turning bad URLs into a friendly 404 page.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

enum ShowId: string
{
    // Show 1 — watch first. Cassidy's weightless "Moon 1" orbit.
    case Sanctuary = 'sanctuary-zero-g';

    // Show 2 — watch second. Ryan's "Moon 2" journey home.
    case MileMarker = 'mile-marker-98';

    /**
     * Which show comes next in the double feature?
     * `match` is like a tidy `switch` statement that returns a value.
     * Show 1 leads to Show 2; Show 2 ends the evening (`null`).
     */
    public function next(): ?self
    {
        return match ($this) {
            self::Sanctuary  => self::MileMarker,
            self::MileMarker => null,
        };
    }

    /**
     * Which show came before this one? (Used for "Back to Show 1" links.)
     */
    public function previous(): ?self
    {
        return match ($this) {
            self::Sanctuary  => null,
            self::MileMarker => self::Sanctuary,
        };
    }
}
