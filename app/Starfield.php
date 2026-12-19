<?php
/**
 * ============================================================================
 * app/Starfield.php  (Paints the Night Sky as an SVG Image, on the Server)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     Generates the twinkling star backdrop used behind the Dome Theater and
 *     on every page when the House Lights are down. The web address
 *     `/starfield.svg` runs this code and returns a finished image.
 *
 *   What is SVG?
 *     "Scalable Vector Graphics" — an image written as text instructions
 *     ("draw a circle here, this big, this color") instead of a grid of
 *     pixels. It stays razor-sharp on any screen and, for a sky full of dots,
 *     is far smaller than a photo.
 *
 *   Why are the stars the same on every visit?
 *     Random numbers in computers are really "pseudo-random": a formula that
 *     produces a long, random-looking sequence from a starting number called
 *     a "seed". `mt_srand(2003)` plants the same seed every time (2003 — the
 *     year the Planetarium opened), so the "random" sky is identical for
 *     everyone. That lets Cloudflare and browsers cache the image for a year.
 *
 *   Accessibility:
 *     A few stars gently twinkle using CSS animation inside the SVG. If a
 *     visitor's device asks for reduced motion, the `@media
 *     (prefers-reduced-motion: reduce)` rule switches the twinkle off.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class Starfield
{
    /**
     * Builds the SVG text.
     *
     * @param int $width  Image width in SVG units.
     * @param int $height Image height in SVG units.
     * @param int $count  How many stars to scatter.
     */
    public static function svg(int $width = 1600, int $height = 1000, int $count = 420): string
    {
        mt_srand(2003); // Same seed every time = the same sky every time.

        $stars = [];
        for ($i = 0; $i < $count; $i++) {
            // `mt_rand(0, $width)` returns a whole number from 0 to $width.
            $x = mt_rand(0, $width);
            $y = mt_rand(0, $height);

            // Most stars are tiny; a few are bright. Squaring a 0–1 random
            // number skews results toward small values — just like the real
            // sky, where faint stars vastly outnumber bright ones.
            $roll = mt_rand(0, 1000) / 1000;
            $r = round(0.35 + ($roll ** 3) * 1.9, 2);

            // A few colour tints: blue-white hot stars, warm yellow-orange cooler stars.
            $tints = ['#ffffff', '#ffffff', '#ffffff', '#dfe8ff', '#cfe0ff', '#fff4d6', '#ffe2b8'];
            $fill = $tints[mt_rand(0, count($tints) - 1)];

            $opacity = round(0.45 + ($roll * 0.55), 2);

            // About one star in nine twinkles, each on its own delay so they
            // do not all pulse together.
            $twinkle = (mt_rand(0, 8) === 0)
                ? sprintf(' class="tw" style="animation-delay:%.1fs"', mt_rand(0, 60) / 10)
                : '';

            $stars[] = sprintf('<circle cx="%d" cy="%d" r="%.2f" fill="%s" opacity="%.2f"%s/>', $x, $y, $r, $fill, $opacity, $twinkle);
        }

        $starMarkup = implode("\n  ", $stars);

        // A faint, blurred diagonal band suggests the Milky Way.
        $bandCx = (int) ($width * 0.55);
        $bandCy = (int) ($height * 0.45);
        $bandRx = (int) ($width * 0.75);
        $bandRy = (int) ($height * 0.12);

        return <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$width} {$height}" preserveAspectRatio="xMidYMid slice">
  <title>Starfield</title>
  <style>
    .tw { animation: twinkle 4.5s ease-in-out infinite; }
    @keyframes twinkle { 0%, 100% { opacity: 1; } 50% { opacity: 0.25; } }
    @media (prefers-reduced-motion: reduce) { .tw { animation: none; } }
  </style>
  <defs>
    <filter id="soft" x="-20%" y="-50%" width="140%" height="200%">
      <feGaussianBlur stdDeviation="60"/>
    </filter>
  </defs>
  <ellipse cx="{$bandCx}" cy="{$bandCy}" rx="{$bandRx}" ry="{$bandRy}" fill="#8fa3d9" opacity="0.10" filter="url(#soft)" transform="rotate(-18 {$bandCx} {$bandCy})"/>
  {$starMarkup}
</svg>
SVG;
    }
}
