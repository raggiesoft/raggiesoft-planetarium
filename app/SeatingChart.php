<?php
/**
 * ============================================================================
 * app/SeatingChart.php  (Draws the Dome's Seating Plan as an SVG)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     Builds the top-down seating chart on the "Plan Your Visit" page: rings
 *     of seats curving around the star projector in the middle, wheelchair
 *     spaces (with companion seats beside them) in the front ring, the choral
 *     gallery along the back wall, and the step-free entrance.
 *
 *   How are seats placed in a circle?
 *     Trigonometry! A point on a circle of radius `r`, at an angle `a`
 *     (measured in radians, where a full turn is 2π), sits at:
 *         x = centerX + r × cos(a)
 *         y = centerY + r × sin(a)
 *     We step the angle a little for each seat to march them around the ring.
 *
 *   Accessibility:
 *     The drawing has a `<title>` and `<desc>` so screen readers can describe
 *     it, and the page repeats every key fact in a plain text legend, so no
 *     information lives ONLY in the picture.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class SeatingChart
{
    public static function svg(): string
    {
        $size = 520;
        $cx = $size / 2;
        $cy = $size / 2 + 10;

        // Seats fill an arc facing the "front" of the dome (the bottom of the
        // drawing), leaving a gap at the top for the choral gallery.
        // Angles are in radians. In SVG the y-axis grows DOWNWARD, so bigger
        // angles turn clockwise on screen: 0° points right, 90° points down.
        $arcStart = deg2rad(-20);  // Start just above the right-hand side…
        $arcEnd = deg2rad(200);    // …and sweep clockwise down & around to the left.

        $parts = [];

        // ---------------- Dome wall & choral gallery ---------------------
        $parts[] = sprintf('<circle cx="%.1f" cy="%.1f" r="236" class="sc-wall"/>', $cx, $cy);
        // The choral gallery: a thick arc along the top (back) of the dome.
        $parts[] = self::arcPath($cx, $cy, 222, deg2rad(215), deg2rad(325), 'sc-gallery');

        // ---------------- Seating rings ----------------------------------
        $rings = [
            ['r' => 92, 'seats' => 18, 'front' => true],
            ['r' => 124, 'seats' => 24, 'front' => false],
            ['r' => 156, 'seats' => 30, 'front' => false],
            ['r' => 188, 'seats' => 36, 'front' => false],
        ];

        foreach ($rings as $ring) {
            for ($i = 0; $i < $ring['seats']; $i++) {
                // Spread seats evenly along the arc (`$i / ($n - 1)` goes 0 → 1).
                $t = $i / ($ring['seats'] - 1);
                $angle = $arcStart + ($arcEnd - $arcStart) * $t;
                $x = $cx + $ring['r'] * cos($angle);
                $y = $cy + $ring['r'] * sin($angle);

                // In the front ring, every third seat around the bottom
                // centre becomes a wheelchair space; its neighbour is a
                // companion seat.
                $class = 'sc-seat';
                if ($ring['front'] && $i >= 4 && $i <= 13) {
                    $class = match ($i % 3) {
                        1 => 'sc-seat sc-wheelchair',
                        2 => 'sc-seat sc-companion',
                        default => 'sc-seat',
                    };
                }
                $size2 = str_contains($class, 'sc-wheelchair') ? 7.5 : 5.2;
                $parts[] = sprintf('<circle cx="%.1f" cy="%.1f" r="%.1f" class="%s"/>', $x, $y, $size2, $class);
            }
        }

        // ---------------- Star projector in the middle -------------------
        $parts[] = sprintf('<circle cx="%.1f" cy="%.1f" r="22" class="sc-projector"/>', $cx, $cy);
        $parts[] = sprintf('<text x="%.1f" y="%.1f" class="sc-label" text-anchor="middle">Projector</text>', $cx, $cy + 40);

        // ---------------- Labels -----------------------------------------
        $parts[] = sprintf('<text x="%.1f" y="%.1f" class="sc-label" text-anchor="middle">Choral Gallery</text>', $cx, $cy - 196);
        $parts[] = sprintf('<text x="%.1f" y="%.1f" class="sc-label sc-label--entry" text-anchor="middle">Step-free entrance</text>', $cx, $cy + 262);
        // Entrance marker: a gap-like notch at the bottom of the wall.
        $parts[] = sprintf('<rect x="%.1f" y="%.1f" width="56" height="10" rx="3" class="sc-entry"/>', $cx - 28, $cy + 231);

        $inner = implode("\n  ", $parts);
        $h = $size + 30;

        return <<<SVG
<svg class="seating-chart" viewBox="0 0 {$size} {$h}" role="img" aria-labelledby="sc-title sc-desc">
  <title id="sc-title">Dome theater seating chart</title>
  <desc id="sc-desc">Four curved rows of seats surround the star projector at the center of the dome. The front row, nearest the step-free entrance, holds wheelchair spaces with a companion seat beside each one. The choral gallery runs along the back wall.</desc>
  {$inner}
</svg>
SVG;
    }

    /**
     * Draws a thick curved band (an "arc") between two angles.
     * SVG's `A` (arc) command needs: radius, rotation, a "large arc" flag
     * (is the sweep more than half a circle?), a "sweep" direction flag, and
     * the end point.
     */
    private static function arcPath(float $cx, float $cy, float $r, float $a1, float $a2, string $class): string
    {
        $x1 = $cx + $r * cos($a1);
        $y1 = $cy + $r * sin($a1);
        $x2 = $cx + $r * cos($a2);
        $y2 = $cy + $r * sin($a2);
        $large = ($a2 - $a1) > M_PI ? 1 : 0;
        return sprintf('<path d="M %.1f %.1f A %.1f %.1f 0 %d 1 %.1f %.1f" class="%s"/>', $x1, $y1, $r, $r, $large, $x2, $y2, $class);
    }
}
