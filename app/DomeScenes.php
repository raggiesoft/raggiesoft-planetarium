<?php
/**
 * ============================================================================
 * app/DomeScenes.php  (What the Dome "Projects" During Each Chapter)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     A script for the Planetarium Narrator. For each of the twenty chapters
 *     (ten per show), it names a "scene" — the picture the Dome Theater draws
 *     overhead with pure CSS shapes (a tidally locked moon, a debris ring, a
 *     spinning station…) — and a short, friendly caption explaining the real
 *     space science behind it.
 *
 *   How are scenes drawn?
 *     Each `kind` value (like `eclipse`) becomes a CSS class on the dome
 *     stage (`.dome-scene--eclipse`). The stylesheet `public/css/planetarium.css`
 *     knows how to paint each kind using gradients and gentle animations, so
 *     no extra images need to download. Visitors who ask their device for
 *     reduced motion get the same scenes holding still.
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

    /**
     * Returns the ten scenes for a show, keyed by chapter number (1–10).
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

    /** What the narrator says once the final chapter ends. */
    public static function farewell(ShowId $id): string
    {
        return match ($id) {
            ShowId::Sanctuary => 'Please gather your belongings as the house lights return. Thank you for visiting the Engine Room Records Planetarium. Our second feature, Mile Marker 98, begins whenever you\'re ready.',
            ShowId::MileMarker => 'Welcome home. Safe travels on your return to terrestrial gravity. Please don\'t forget your personal belongings, and thank you for visiting the Engine Room Records Planetarium.',
        };
    }
}
