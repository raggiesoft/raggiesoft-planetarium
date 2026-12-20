<?php
/**
 * ============================================================================
 * app/StarGuide.php  (The Planetarium's Plain-English Space Glossary)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The words behind the "Star Guide" page. The Twin Moons shows borrow real
 *     space science — tidal locks, the Roche limit, reentry — and turn it into
 *     feelings and story. This list explains each idea simply and points to
 *     the chapters where you can hear it.
 *
 *   How is each entry shaped?
 *     - `term`     : the word or phrase.
 *     - `slug`     : a URL-friendly ID so links like `/star-guide#roche-limit`
 *                    jump straight to that entry.
 *     - `icon`     : a Font Awesome Pro icon name.
 *     - `meaning`  : the plain-English explanation.
 *     - `inTheShow`: how the shows use the idea.
 *     - `chapters` : where to hear it, as [ShowId, chapter number] pairs.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class StarGuide
{
    /**
     * @return list<array{term: string, slug: string, icon: string, meaning: string, inTheShow: string, chapters: list<array{0: ShowId, 1: int}>}>
     */
    public static function entries(): array
    {
        return [
            [
                'term' => 'Tidal Lock',
                'slug' => 'tidal-lock',
                'icon' => 'moon',
                'meaning' => 'When a moon spins exactly once for every orbit around its planet, it always shows the planet the same face. Our Moon is tidally locked to Earth, which is why we never see its far side from the ground.',
                'inTheShow' => 'Cassidy\'s signature sound is named for it: two bodies held together so steadily that neither ever turns away.',
                'chapters' => [[ShowId::Sanctuary, 1], [ShowId::Sanctuary, 6]],
            ],
            [
                'term' => 'Periapsis',
                'slug' => 'periapsis',
                'icon' => 'arrows-to-circle',
                'meaning' => 'The point in an orbit where a ship or moon comes closest to the body it circles. The farthest point is called apoapsis.',
                'inTheShow' => 'The moment of closest approach, right before gravity carries you back out again.',
                'chapters' => [[ShowId::Sanctuary, 2]],
            ],
            [
                'term' => 'Sea of Tranquility',
                'slug' => 'sea-of-tranquility',
                'icon' => 'water',
                'meaning' => 'Mare Tranquillitatis, a dark plain of ancient hardened lava on the Moon. Early astronomers thought the dark patches were seas. Apollo 11 landed here in July 1969.',
                'inTheShow' => 'A "silent ocean": a place so still that no sound could ever travel across it.',
                'chapters' => [[ShowId::Sanctuary, 4]],
            ],
            [
                'term' => 'Microgravity (Zero G)',
                'slug' => 'zero-g',
                'icon' => 'user-astronaut',
                'meaning' => 'Astronauts in orbit float not because gravity disappears, but because they and their ship are falling around Earth together, so nothing presses them to the floor.',
                'inTheShow' => 'Sanctuary (Zero-G) imagines a place where the body doesn\'t hurt anymore, because nothing is pressing down.',
                'chapters' => [[ShowId::Sanctuary, 10]],
            ],
            [
                'term' => 'Penumbra',
                'slug' => 'penumbra',
                'icon' => 'circle-half-stroke',
                'meaning' => 'The softer outer part of a shadow, where a light source is only partly blocked. The dark center is the umbra. During a partial eclipse, you are standing in the penumbra.',
                'inTheShow' => 'Both shows pass through it at chapter seven, the same shadow seen from two different orbits.',
                'chapters' => [[ShowId::Sanctuary, 7], [ShowId::MileMarker, 7]],
            ],
            [
                'term' => 'Goldilocks Zone',
                'slug' => 'goldilocks-zone',
                'icon' => 'sun',
                'meaning' => 'The habitable zone: the range of distances from a star where a planet is neither too hot nor too cold for liquid water to stay on its surface.',
                'inTheShow' => 'The place where things are just right: warm, safe and able to grow.',
                'chapters' => [[ShowId::Sanctuary, 8]],
            ],
            [
                'term' => 'Telemetry',
                'slug' => 'telemetry',
                'icon' => 'satellite-dish',
                'meaning' => 'Measurements a spacecraft radios home automatically, such as speed, temperature, power and position, so mission control can watch over it from far away.',
                'inTheShow' => 'A steady heartbeat across the dark: proof that someone is still out there, and still okay.',
                'chapters' => [[ShowId::Sanctuary, 9], [ShowId::MileMarker, 4]],
            ],
            [
                'term' => 'Roche Limit',
                'slug' => 'roche-limit',
                'icon' => 'planet-ringed',
                'meaning' => 'The closest a moon held together by its own gravity can get to a planet before the planet\'s tides pull it apart. It was first calculated by French astronomer Édouard Roche in 1848.',
                'inTheShow' => 'The line you cross when everything starts pulling in different directions at once.',
                'chapters' => [[ShowId::MileMarker, 1]],
            ],
            [
                'term' => 'Debris Field',
                'slug' => 'debris-field',
                'icon' => 'meteor',
                'meaning' => 'A cloud of fragments, such as ice, rock or old satellite parts, sharing an orbit. Even tiny pieces move fast enough in orbit to be dangerous.',
                'inTheShow' => 'Black ice on a winter highway, reimagined as a ring of shattered ice circling a planet.',
                'chapters' => [[ShowId::MileMarker, 2], [ShowId::MileMarker, 3]],
            ],
            [
                'term' => 'Space Station Ring',
                'slug' => 'ring-station',
                'icon' => 'ring',
                'meaning' => 'A wheel-shaped station design, first sketched by space pioneers in the early 1900s, where the whole ring slowly spins so the people inside feel weight.',
                'inTheShow' => 'Star City: Orbital Ward: a calm, spinning place to rest and heal, high above the clouds.',
                'chapters' => [[ShowId::MileMarker, 5]],
            ],
            [
                'term' => 'Artificial Gravity',
                'slug' => 'artificial-gravity',
                'icon' => 'arrows-spin',
                'meaning' => 'Spinning a ring or cylinder pushes everything inside outward against the floor, which feels just like weight. The faster or wider the spin, the stronger the push.',
                'inTheShow' => 'Learning to stand on a new kind of floor, and building a ship where every deck works for everyone.',
                'chapters' => [[ShowId::MileMarker, 8]],
            ],
            [
                'term' => 'Atmospheric Reentry',
                'slug' => 'reentry',
                'icon' => 'shuttle-space',
                'meaning' => 'A returning spacecraft hits the air at thousands of miles per hour. The air squeezed in front of it heats up so much that it glows, so heat shields protect the crew inside.',
                'inTheShow' => 'The hardest, hottest stretch of the road home, and the moment to burn away what no longer belongs.',
                'chapters' => [[ShowId::MileMarker, 9]],
            ],
            [
                'term' => 'Twin Moons',
                'slug' => 'twin-moons',
                'icon' => 'moon-stars',
                'meaning' => 'Some planets have more than one moon. Mars has two little ones, Phobos and Deimos, and Jupiter and Saturn each have dozens.',
                'inTheShow' => 'Two albums released on the same day, Moon 1 and Moon 2, circling the same story from opposite sides.',
                'chapters' => [[ShowId::Sanctuary, 1], [ShowId::MileMarker, 10]],
            ],
        ];
    }
}
