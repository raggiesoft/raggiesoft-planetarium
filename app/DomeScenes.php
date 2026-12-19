<?php
/**
 * ============================================================================
 * app/DomeScenes.php  (What the Dome Projects During Each Chapter)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The projectionist's cue sheet for the Dome Theater. Every chapter has
 *     two visual layers that work together:
 *       1. **Story Cinema™ Widescreen Scenes (`scenesForChapter`)**:
 *          High-resolution 16:9 keyframe plates projected inside the dome with
 *          gentle GPU camera motion (`push-in`, `pull-out`, `float`, `pan-left`,
 *          `pan-right`, `climb`, `descend`, `drift-up-right` — automatically
 *          held still when `prefers-reduced-motion` is enabled). Dedicated
 *          Planetarium plates (`slides-planetarium-sanctuary/plan1-01..11`) take
 *          priority where already filmed, falling back to `tracks.json`
 *          `stageMedia` scenes and shared Planetarium dome interiors.
 *       2. **CSS Orbital Projector Backdrop (`forShow`)**:
 *          Pure-CSS celestial geometry (`.dome-stage[data-scene="..."]`) that
 *          underlies the dome and provides a calm star-projector view on any
 *          chapter awaiting final Story Cinema™ photography or when a guest
 *          toggles Story Cinema™ off.
 *
 *   Photosensitivity note:
 *     Scenes NEVER flash or strobe (even "Impact" only fades to a soft red),
 *     keeping the experience safe for visitors sensitive to flashing light.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class DomeScenes
{
    /** Spoken by the narrator before the lights go down. */
    public const string WELCOME = 'Good evening, and welcome to the Engine Room Records Planetarium. Please find a comfortable seat and let your eyes adjust as the house lights dim.';

    /** Base CDN directory for the dedicated Planetarium Show 1 Story Cinema™ plates. */
    private const string PLAN1_BASE = PL_ASSET_CDN . '/raggiesoft-books/images/scenes/ad-astra/slides-planetarium-sanctuary';

    /**
     * Returns the ten CSS orbital backdrop scenes & narrator captions for a show.
     * @return array<int, array{kind: string, caption: string}>
     */
    public static function forShow(ShowId $id): array
    {
        return match ($id) {
            ShowId::Sanctuary => [
                1  => ['kind' => 'tidal-lock', 'caption' => 'Above you: a moon held in tidal lock. It turns exactly once for every trip around its planet, so it always shows the same face. Our own Moon does this too.'],
                2  => ['kind' => 'periapsis', 'caption' => 'Periapsis is the lowest point of an orbit, the moment a ship swings closest to the world below before gravity carries it back out.'],
                3  => ['kind' => 'gravity-well', 'caption' => 'Every world bends space around it, like a weight resting on a trampoline. Stay close enough and that pull becomes an anchor.'],
                4  => ['kind' => 'moon-face', 'caption' => 'The Sea of Tranquility isn\'t water at all. It\'s a wide plain of ancient lava on our Moon, and the place where people first set foot on it in 1969.'],
                5  => ['kind' => 'deep-field', 'caption' => 'Deep pressure is the calm of a weighted blanket. Out here, the stillness of space wraps around the dome like one.'],
                6  => ['kind' => 'synchronous', 'caption' => 'In a synchronous orbit, a satellite circles exactly as fast as its world spins, so it seems to hover over one spot. Two bodies moving perfectly in step.'],
                7  => ['kind' => 'eclipse', 'caption' => 'We\'re passing behind the planet now. The penumbra is the soft outer edge of its shadow, where sunlight fades but never quite disappears.'],
                8  => ['kind' => 'goldilocks', 'caption' => 'The Goldilocks Zone is the band around a star that\'s not too hot and not too cold, where liquid water, and maybe life, can last.'],
                9  => ['kind' => 'telemetry', 'caption' => 'Telemetry is a spacecraft\'s heartbeat: a steady stream of readings sent home so someone always knows you\'re okay.'],
                10 => ['kind' => 'choir', 'caption' => 'In zero gravity, nothing presses down. Listen for the choir in the gallery around you as a second voice reaches us from the other moon.'],
            ],
            ShowId::MileMarker => [
                1  => ['kind' => 'roche', 'caption' => 'Every moon has a closest safe distance to its planet, called the Roche limit. Any closer and the planet pulls harder on the moon\'s near side than its far side.'],
                2  => ['kind' => 'debris', 'caption' => 'Saturn\'s rings may be what\'s left of something that crossed that line: countless pieces of ice and rock, still circling together.'],
                3  => ['kind' => 'impact', 'caption' => 'A ship is struck by the debris field. Alarms sound and the screens go quiet for a moment, but the crew is still with us.'],
                4  => ['kind' => 'telemetry', 'caption' => 'A distress call crosses the dark. It\'s the same signal Cassidy heard at the end of Show 1, and help is already turning toward it.'],
                5  => ['kind' => 'station', 'caption' => 'Star City Orbital Ward: a slowly spinning ring station high above the clouds, where the crew can rest and heal.'],
                6  => ['kind' => 'gravity-well', 'caption' => 'When one ship loses power, another can hold it steady. Two hulls, one anchor.'],
                7  => ['kind' => 'eclipse', 'caption' => 'Chapter seven again, and the same shadow. This time we see the eclipse from the second moon\'s orbit, on the way home.'],
                8  => ['kind' => 'spin', 'caption' => 'Spin a ring fast enough and everyone inside feels gently pressed toward the floor. That\'s artificial gravity, the way long voyages keep their feet on the deck.'],
                9  => ['kind' => 'reentry', 'caption' => 'Coming home is the hottest part of any trip. The air pushes against the ship so hard that it glows white-hot.'],
                10 => ['kind' => 'earth', 'caption' => 'Wheels down. Two moons, one home. Please stay seated as the house lights come back up.'],
            ],
        };
    }

    /**
     * Returns the timed Story Cinema™ widescreen scenes for one chapter,
     * preferring dedicated Planetarium Feature plates where available and
     * falling back to `tracks.json` `stageMedia` scenes synced into `Track`.
     *
     * @return list<array{start: float, src: string, alt: string, kicker: string, caption: string, motion: string}>
     */
    public static function scenesForChapter(ShowId $id, Track $track): array
    {
        $curated = self::curatedPlanetariumPlates($id)[$track->number] ?? null;
        if ($curated !== null) {
            return $curated;
        }
        return array_values($track->cinemaScenes);
    }

    /**
     * Dedicated widescreen Planetarium Feature plates already live on the CDN
     * (`plan1-01`..`plan1-11` + shared choral gallery & dome house-lights plates).
     *
     * @return array<int, list<array{start: float, src: string, alt: string, kicker: string, caption: string, motion: string}>>
     */
    private static function curatedPlanetariumPlates(ShowId $id): array
    {
        $b = self::PLAN1_BASE;

        return match ($id) {
            ShowId::Sanctuary => [
                1 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-01-industrial-park-planetarium-arrival-dusk.jpg",
                        'alt' => 'Guests arriving at dusk outside the copper-domed Engine Room Records Planetarium on Industrial Park Road in Blacksburg',
                        'kicker' => 'Show 1: Sanctuary (Zero-G) • Evening Arrival on Industrial Park Road',
                        'caption' => 'Twilight settles over the copper dome on Industrial Park Road as guests roll through the zero-step plaza into the theater.',
                        'motion' => 'push-in',
                    ],
                    [
                        'start' => 21.0,
                        'src' => "{$b}/plan1-02-dome-house-lights-dimming-moon1-rise.jpg",
                        'alt' => 'Inside the circular planetarium dome theater as warm cove house lights dim and ringed Vespera rises overhead',
                        'kicker' => 'House Lights Dimming • Moon 1 Rising Overhead',
                        'caption' => 'Warm cove lights fade down around the central Star Projector and front-row wheelchair bays as the sixty-foot dome opens onto deep space.',
                        'motion' => 'climb',
                    ],
                    [
                        'start' => 43.4,
                        'src' => "{$b}/plan1-03-tidal-lock-bridge-constant-face.jpg",
                        'alt' => 'View from the U.S.S. Ad Astra bridge held in 1:1 synchronous tidal lock facing Caelum-IV beneath ringed Vespera',
                        'kicker' => '1:1 Synchronous Orbit • One Constant Face Turned Homeward',
                        'caption' => '"Half in the shadow, half in the light / And I\'m in a tidal lock with you!" — One constant face turned forever toward home.',
                        'motion' => 'float',
                    ],
                ],
                2 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-04-narrator-slingshot-diagram-dome.jpg",
                        'alt' => 'Glowing orbital slingshot trajectory diagram projected overhead across the darkened planetarium dome',
                        'kicker' => 'Planetarium Narrator • Orbital Slingshot Briefing',
                        'caption' => 'The Star Projector traces a luminous periapsis slingshot arc across the dome ceiling as the narrator explains closest approach.',
                        'motion' => 'pull-out',
                    ],
                    [
                        'start' => 34.6,
                        'src' => "{$b}/plan1-05-periapsis-skimming-vespera-cloudtops.jpg",
                        'alt' => 'The U.S.S. Ad Astra banking across the amber, rose, and indigo cloud bands of ringed gas giant Vespera at periapsis',
                        'kicker' => 'Maximum Orbital Velocity • Skimming Vespera\'s Cloudtops',
                        'caption' => 'At the lowest point of the orbit, gravity accelerates the cruiser across Vespera\'s glowing upper cloud bands and slingshots us onward.',
                        'motion' => 'pan-right',
                    ],
                ],
                3 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-06-anchors-weight-zero-g-skylight-piano.jpg",
                        'alt' => 'Ryan and Cassidy floating hand in hand in 0.00G beside her shock-mounted piano console above his four-point deck-strapped manual chair',
                        'kicker' => '0.00G Observation Lounge • Weightless Piano Sanctuary',
                        'caption' => 'Floating hand in hand beneath the dorsal skylights above Ryan\'s four-point deck-anchored chair, terrestrial gravity finally lets go.',
                        'motion' => 'float',
                    ],
                ],
                4 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-07-mare-tranquillitatis-silver-dust-hover.jpg",
                        'alt' => 'Quiet hover above the silver basalt plain of Mare Tranquillitatis under a canopy of stars',
                        'kicker' => 'Mare Tranquillitatis • The Silent Ocean',
                        'caption' => 'Hovering motionless above an ancient plain of hardened lunar lava where no wind or sound has ever crossed.',
                        'motion' => 'drift-up-right',
                    ],
                ],
                5 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-08-deep-pressure-stateroom-sensory-sanctuary.jpg",
                        'alt' => 'Warm wood-paneled U.S.S. Ad Astra stateroom wrapped in soft amber light as a calm sensory sanctuary',
                        'kicker' => 'Deep Pressure • Sensory Safe Harbor in the Endless Black',
                        'caption' => 'Like a warm weighted blanket in deep orbit, the stateroom dims sharp edges and wraps the crew in steady, protective calm.',
                        'motion' => 'push-in',
                    ],
                ],
                6 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-09-synchronous-orbital-mathematics-console.jpg",
                        'alt' => 'Cassidy playing rapid two-handed synthesizer arpeggios beneath interlocking golden and cyan 1:1 Lissajous resonance rings beside Holly and Ryan',
                        'kicker' => '1:1 Lissajous Resonance • Orbital Mathematics in Motion',
                        'caption' => 'Twin circular scopes lock onto golden-and-cyan 1:1 resonance rings as Cassidy\'s classical piano training meets sweeping analog synthesis.',
                        'motion' => 'pan-left',
                    ],
                ],
                7 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-10-dome-entering-the-penumbra-eclipse.jpg",
                        'alt' => 'Planetarium audience watching overhead as a giant ringed planet slips across its star into the golden rim-lit Penumbra eclipse',
                        'kicker' => 'Chapter Seven Symmetry • Entering the Penumbra',
                        'caption' => 'Overhead in the dome, the parent planet moves directly across its star, leaving only a thin golden corona around the dark horizon.',
                        'motion' => 'pull-out',
                    ],
                    [
                        'start' => 55.2,
                        'src' => "{$b}/plan1-11-ship-frosting-in-penumbra-shadow.jpg",
                        'alt' => 'Delicate rime frost tracing across the U.S.S. Ad Astra hull on dim ruby reserve power inside Vespera\'s eclipse shadow',
                        'kicker' => 'Reserve Battery Power • Drifting Through the Eclipse Cone',
                        'caption' => 'Cut off from sunlight, delicate frost crystals trace the outer hull while warm ruby reserve lamps glow steadily behind the cabin glass.',
                        'motion' => 'push-in',
                    ],
                ],
            ],
            ShowId::MileMarker => [
                1 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-01-industrial-park-planetarium-arrival-dusk.jpg",
                        'alt' => 'Evening outside the copper-domed Engine Room Records Planetarium on Industrial Park Road as Show 2 begins',
                        'kicker' => 'Show 2: Mile Marker 98 • Returning Under the Dome for Moon 2',
                        'caption' => 'The second half of the Twin Moons double feature begins under the dome as Ryan\'s orbit approaches the gravitational Roche limit.',
                        'motion' => 'push-in',
                    ],
                ],
                7 => [
                    [
                        'start' => 0.0,
                        'src' => "{$b}/plan1-10-dome-entering-the-penumbra-eclipse.jpg",
                        'alt' => 'The same golden rim-lit planetary Penumbra eclipse projected across the planetarium dome from Moon 2\'s homeward orbit',
                        'kicker' => 'Chapter Seven Mirror • The Penumbra Seen From Moon 2',
                        'caption' => 'Chapter seven again, and the exact same eclipse shadow — this time crossed together on the homeward transit from Star City Orbital Ward.',
                        'motion' => 'push-in',
                    ],
                ],
            ],
        };
    }

    /** What the narrator says once the final chapter ends. */
    public static function farewell(ShowId $id): string
    {
        return match ($id) {
            ShowId::Sanctuary => 'Please gather your belongings as the house lights return. Thank you for visiting the Engine Room Records Planetarium. Our second feature, Mile Marker 98, begins whenever you\'re ready.',
            ShowId::MileMarker => 'Welcome home. Safe travels on your return to terrestrial gravity. Please don\'t forget your personal belongings, and thank you for visiting the Engine Room Records Planetarium.',
        };
    }
}
