<?php
/**
 * ============================================================================
 * app/SkyTonight.php  (Real Moon Phase & Twilight Times over Blacksburg)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The math behind the "Tonight's Sky" page. Every time someone opens that
 *     page, the server works out — for the real, current date in Blacksburg,
 *     Virginia:
 *       • how full the Moon is and what its phase is called,
 *       • when the next full and new moons arrive,
 *       • sunset and the three stages of twilight (when the sky gets dark
 *         enough for stars),
 *       • which bright constellations ride high this month,
 *       • and a chapter from the dome that matches tonight's Moon.
 *     It also draws a little picture of tonight's Moon as an SVG image.
 *
 *   How do we know the Moon's phase without a telescope?
 *     The Moon repeats its phases every 29.530588853 days on average (the
 *     "synodic month"). If we know one exact new moon in history — here,
 *     January 6, 2000 at 18:14 UTC — we can count how many days have passed
 *     since then, divide by 29.53..., and the leftover fraction tells us how
 *     far through the current cycle we are: 0 = new, 0.5 = full, back to 1.
 *     Real orbits wobble a bit, so this "mean moon" can be off by several
 *     hours, which is plenty accurate for planning a night of stargazing.
 *
 *   How do we know when the sky gets dark?
 *     PHP has a built-in astronomy helper, `date_sun_info()`, that takes a
 *     date plus a latitude & longitude and returns sunrise, sunset, and the
 *     twilight times. We pass Blacksburg's coordinates.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final readonly class SkyTonight
{
    // Blacksburg, Virginia (approximate town center).
    private const float LATITUDE = 37.2296;
    private const float LONGITUDE = -80.4139;

    // Average days from one new moon to the next.
    private const float SYNODIC_MONTH = 29.530588853;

    // A known new moon: 2000-01-06 18:14 UTC, as a Unix timestamp
    // (seconds since January 1, 1970 UTC — the way computers count time).
    private const int REFERENCE_NEW_MOON = 947182440;

    /**
     * @param array<string, \DateTimeImmutable|null> $sun Named sun & twilight events.
     * @param list<string> $constellations Bright patterns to look for this month.
     * @param array{show: ShowId, chapter: int, why: string} $suggestion Matching dome chapter.
     */
    public function __construct(
        public \DateTimeImmutable $now,
        public float $cycleFraction,     // 0.0 (new) … 0.5 (full) … 1.0 (new again)
        public float $ageDays,           // Days since the last new moon.
        public float $illumination,      // 0.0 (dark) … 1.0 (fully lit).
        public string $phaseName,        // e.g. "Waxing Crescent".
        public bool $waxing,             // Growing (true) or shrinking (false)?
        public \DateTimeImmutable $nextFull,
        public \DateTimeImmutable $nextNew,
        public array $sun,
        public array $constellations,
        public array $suggestion,
        public string $whenToLook,
    ) {
    }

    /** Builds tonight's sky report for Blacksburg at the given moment. */
    public static function forBlacksburg(\DateTimeImmutable $now): self
    {
        $tz = new \DateTimeZone('America/New_York');
        $now = $now->setTimezone($tz);

        // ---------------- 1. Moon phase ----------------------------------
        $daysSinceReference = ($now->getTimestamp() - self::REFERENCE_NEW_MOON) / 86400;
        // `fmod` = remainder after division, for decimal numbers.
        $ageDays = fmod($daysSinceReference, self::SYNODIC_MONTH);
        if ($ageDays < 0) {
            $ageDays += self::SYNODIC_MONTH; // Dates before 2000 would go negative.
        }
        $fraction = $ageDays / self::SYNODIC_MONTH;

        // How much of the Moon's face is lit: (1 − cos(angle)) ÷ 2.
        // At new moon the angle is 0 (cos = 1 → 0% lit); at full moon it is
        // 180° (cos = −1 → 100% lit).
        $illumination = (1 - cos(2 * M_PI * $fraction)) / 2;

        // ---------------- 2. Next full & new moons ------------------------
        $daysToFull = (0.5 - $fraction) * self::SYNODIC_MONTH;
        if ($daysToFull < 0.25) {
            $daysToFull += self::SYNODIC_MONTH; // Already past this cycle's full moon.
        }
        $daysToNew = (1 - $fraction) * self::SYNODIC_MONTH;
        if ($daysToNew < 0.25) {
            $daysToNew += self::SYNODIC_MONTH;
        }
        $nextFull = $now->modify('+' . (int) round($daysToFull * 86400) . ' seconds');
        $nextNew = $now->modify('+' . (int) round($daysToNew * 86400) . ' seconds');

        // ---------------- 3. Sun & twilight -------------------------------
        // Ask about local noon today, so we get THIS evening's sunset.
        $noon = $now->setTime(12, 0);
        $info = date_sun_info($noon->getTimestamp(), self::LATITUDE, self::LONGITUDE);
        // Convert each raw timestamp into a friendly date object (or `null`
        // if the event does not happen, which can occur near the poles).
        $toDate = static fn (int|bool $ts): ?\DateTimeImmutable =>
            is_int($ts) ? (new \DateTimeImmutable('@' . $ts))->setTimezone($tz) : null;

        $sun = [
            'sunset'           => $toDate($info['sunset']),
            'civilDusk'        => $toDate($info['civil_twilight_end']),
            'nauticalDusk'     => $toDate($info['nautical_twilight_end']),
            'astronomicalDusk' => $toDate($info['astronomical_twilight_end']),
            'sunrise'          => $toDate(date_sun_info($noon->modify('+1 day')->getTimestamp(), self::LATITUDE, self::LONGITUDE)['sunrise']),
        ];

        $phaseName = self::phaseName($fraction);
        $waxing = $fraction < 0.5;

        return new self(
            now: $now,
            cycleFraction: $fraction,
            ageDays: $ageDays,
            illumination: $illumination,
            phaseName: $phaseName,
            waxing: $waxing,
            nextFull: $nextFull,
            nextNew: $nextNew,
            sun: $sun,
            constellations: self::constellationsFor((int) $now->format('n')),
            suggestion: self::suggestionFor($phaseName),
            whenToLook: self::whenToLook($phaseName),
        );
    }

    /** Names the phase from the cycle fraction (eight traditional phases). */
    private static function phaseName(float $f): string
    {
        // `match (true)` picks the first range the fraction falls into.
        return match (true) {
            $f < 0.0339 => 'New Moon',
            $f < 0.216  => 'Waxing Crescent',
            $f < 0.284  => 'First Quarter',
            $f < 0.466  => 'Waxing Gibbous',
            $f < 0.534  => 'Full Moon',
            $f < 0.716  => 'Waning Gibbous',
            $f < 0.784  => 'Last Quarter',
            $f < 0.966  => 'Waning Crescent',
            default     => 'New Moon',
        };
    }

    /** Plain-language advice on where & when to find the Moon tonight. */
    private static function whenToLook(string $phase): string
    {
        return match ($phase) {
            'New Moon'        => 'The Moon is hidden near the Sun tonight, so the sky is as dark as it gets. It is a perfect night for faint stars and the Milky Way.',
            'Waxing Crescent' => 'Look low in the west shortly after sunset for a thin, smiling crescent. It sets early in the evening.',
            'First Quarter'   => 'The Moon is high in the south at sunset and sets around midnight. The line between light and shadow is the best place to spot craters with binoculars.',
            'Waxing Gibbous'  => 'The Moon is already up in the east as the sky darkens and stays out most of the night.',
            'Full Moon'       => 'The Moon rises in the east around sunset and shines all night long. Its bright glow washes out fainter stars.',
            'Waning Gibbous'  => 'The Moon rises a few hours after dark. Early evening is a good window for stars before it comes up.',
            'Last Quarter'    => 'The Moon rises around midnight, so the evening sky stays dark. Early risers will find it high in the south at dawn.',
            default           => 'Look low in the east just before sunrise for a thin crescent. Evenings are dark and great for stargazing.',
        };
    }

    /**
     * Bright constellations well placed in the evening (around 9 PM) for
     * mid-northern latitudes like Virginia's, by month (1 = January).
     * @return list<string>
     */
    private static function constellationsFor(int $month): array
    {
        return match ($month) {
            1  => ['Orion, the Hunter, with his three-star belt', 'Taurus and the Pleiades star cluster', 'Gemini\'s twin stars Castor and Pollux', 'Auriga and bright golden Capella'],
            2  => ['Orion high in the south', 'Canis Major and Sirius, the brightest star in the night sky', 'Gemini overhead', 'Auriga and Capella'],
            3  => ['Gemini high in the west', 'Cancer and the Beehive star cluster', 'Leo rising in the east', 'Orion sinking in the west'],
            4  => ['Leo, the Lion, with its backwards-question-mark mane', 'The Big Dipper riding high in the north', 'Cancer and the Beehive cluster'],
            5  => ['Boötes and orange Arcturus (follow the arc of the Big Dipper\'s handle)', 'Virgo and blue-white Spica', 'Leo in the west', 'The Big Dipper overhead'],
            6  => ['Arcturus high overhead', 'Corona Borealis, the Northern Crown', 'Hercules', 'Scorpius and red Antares rising in the south'],
            7  => ['Scorpius low in the south', 'Sagittarius, the "Teapot", near the bright center of the Milky Way', 'The Summer Triangle rising in the east'],
            8  => ['The Summer Triangle: Vega, Deneb and Altair', 'The Milky Way stretching through Cygnus', 'Sagittarius and Scorpius in the south'],
            9  => ['The Summer Triangle overhead', 'Cygnus, the Swan, flying along the Milky Way', 'Pegasus rising in the east'],
            10 => ['The Great Square of Pegasus', 'Andromeda and its faint galaxy, 2.5 million light-years away', 'Cassiopeia\'s W shape in the north'],
            11 => ['Andromeda and Perseus', 'Cassiopeia high in the north', 'The Pleiades rising in the east'],
            default => ['The Pleiades, a tiny dipper of blue stars', 'Taurus and orange Aldebaran', 'Orion climbing in the east', 'Perseus and Auriga overhead'],
        };
    }

    /**
     * Pairs tonight's Moon with a dome chapter that echoes it.
     * @return array{show: ShowId, chapter: int, why: string}
     */
    private static function suggestionFor(string $phase): array
    {
        return match ($phase) {
            'New Moon'        => ['show' => ShowId::Sanctuary, 'chapter' => 7, 'why' => 'A dark, moonless sky is the closest thing on Earth to drifting through the Penumbra.'],
            'Waxing Crescent' => ['show' => ShowId::Sanctuary, 'chapter' => 2, 'why' => 'A young Moon climbing out of the sunset glow feels like a ship making its closest approach.'],
            'First Quarter'   => ['show' => ShowId::Sanctuary, 'chapter' => 1, 'why' => '"Half in the shadow, half in the light." Tonight\'s half-lit Moon is tidally locked too, always showing Earth the same face.'],
            'Waxing Gibbous'  => ['show' => ShowId::Sanctuary, 'chapter' => 8, 'why' => 'A bright, growing Moon over a warm, welcoming planet. That\'s the Goldilocks Zone.'],
            'Full Moon'       => ['show' => ShowId::Sanctuary, 'chapter' => 4, 'why' => 'On a full Moon you can see the dark patch of the Sea of Tranquility with your own eyes. No telescope needed.'],
            'Waning Gibbous'  => ['show' => ShowId::MileMarker, 'chapter' => 1, 'why' => 'A late-rising Moon pulling at the edge of the night, like a ship crossing the Roche limit.'],
            'Last Quarter'    => ['show' => ShowId::MileMarker, 'chapter' => 7, 'why' => 'The Moon has turned its other side toward the light, the same shadow seen from a second orbit.'],
            default           => ['show' => ShowId::MileMarker, 'chapter' => 10, 'why' => 'A thin crescent before dawn means the long night is ending. Welcome home.'],
        };
    }

    /**
     * Draws tonight's Moon as an SVG image (a vector drawing made of shapes).
     *
     * How the drawing works: the lit part of the Moon is outlined by two
     * curves — the round outer edge (the "limb") on the sunny side, and the
     * "terminator", the line between day and night, which is half of an
     * ellipse. The ellipse's width shrinks to nothing at the quarter phases
     * (a straight line) and widens to a full circle at new and full moon.
     */
    public function moonSvg(int $size = 220): string
    {
        $r = $size / 2 - 6;            // Moon radius (leave a little margin).
        $cx = $size / 2;
        $cy = $size / 2;
        $k = cos(2 * M_PI * $this->cycleFraction); // 1 at new, −1 at full.
        $rx = abs($k) * $r;            // Terminator ellipse's horizontal radius.

        $top = sprintf('%.2f,%.2f', $cx, $cy - $r);
        $bottom = sprintf('%.2f,%.2f', $cx, $cy + $r);

        if ($this->waxing) {
            // Lit on the right: right-hand limb from top to bottom (clockwise)…
            $limb = "A {$r},{$r} 0 0 1 {$bottom}";
            // …then back up along the terminator. Crescent bulges right (sweep 0),
            // gibbous bulges left (sweep 1).
            $sweep = $k > 0 ? 0 : 1;
        } else {
            // Lit on the left: left-hand limb from top to bottom (counter-clockwise).
            $limb = "A {$r},{$r} 0 0 0 {$bottom}";
            $sweep = $k > 0 ? 1 : 0;
        }
        $terminator = sprintf('A %.2f,%.2f 0 0 %d %s', $rx, $r, $sweep, $top);
        $litPath = "M {$top} {$limb} {$terminator} Z";

        $percent = (int) round($this->illumination * 100);
        $label = View::e("{$this->phaseName}, about {$percent} percent lit");

        // `<<<SVG ... SVG;` is a "heredoc": a multi-line string where `{$var}`
        // placeholders are filled in automatically.
        return <<<SVG
<svg class="moon-svg" viewBox="0 0 {$size} {$size}" width="{$size}" height="{$size}" role="img" aria-label="{$label}">
  <defs>
    <radialGradient id="moonLit" cx="40%" cy="35%" r="75%">
      <stop offset="0%" stop-color="#fffbea"/>
      <stop offset="70%" stop-color="#e9dfc4"/>
      <stop offset="100%" stop-color="#c9bc9a"/>
    </radialGradient>
  </defs>
  <circle cx="{$cx}" cy="{$cy}" r="{$r}" fill="#1b2236" stroke="#3a4560" stroke-width="1.5"/>
  <path d="{$litPath}" fill="url(#moonLit)"/>
</svg>
SVG;
    }
}
