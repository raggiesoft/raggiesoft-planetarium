<?php
/**
 * ============================================================================
 * app/Nav.php  (The Planetarium's Site Map, Used by Header & Sidebar)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     One list of every section of the Planetarium website. Both the
 *     flush-left desktop sidebar and the phone menu (the "hamburger" drawer)
 *     read from this same list, so a new page only needs to be added here
 *     once to appear everywhere.
 *
 *   What do the `icon` values mean?
 *     They are Font Awesome Pro icon names, drawn with Web Awesome's
 *     `<wa-icon name="...">` tag. Here at the Planetarium (and only here),
 *     star and sparkle icons are welcome — a planetarium is about stars!
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class Nav
{
    /**
     * Groups of links for the sidebar. Each group has a heading and a list of
     * items with a unique `key` (matched against `Page::$navKey` to highlight
     * the current page), a web address, a label, and an icon.
     *
     * @return list<array{heading: string, items: list<array{key: string, href: string, label: string, icon: string}>}>
     */
    public static function groups(): array
    {
        return [
            [
                'heading' => 'Now Showing',
                'items' => [
                    ['key' => 'lobby', 'href' => '/', 'label' => 'The Lobby', 'icon' => 'door-open'],
                    ['key' => 'show-sanctuary-zero-g', 'href' => '/shows/sanctuary-zero-g', 'label' => 'Show 1: Sanctuary (Zero-G)', 'icon' => 'moon-stars'],
                    ['key' => 'show-mile-marker-98', 'href' => '/shows/mile-marker-98', 'label' => 'Show 2: Mile Marker 98', 'icon' => 'shuttle-space'],
                ],
            ],
            [
                'heading' => 'The Dome Theater',
                'items' => [
                    ['key' => 'dome-sanctuary-zero-g', 'href' => '/dome/sanctuary-zero-g', 'label' => 'Watch Show 1', 'icon' => 'circle-play'],
                    ['key' => 'dome-mile-marker-98', 'href' => '/dome/mile-marker-98', 'label' => 'Watch Show 2', 'icon' => 'circle-play'],
                    ['key' => 'penumbra', 'href' => '/penumbra', 'label' => 'The Penumbra', 'icon' => 'circle-half-stroke'],
                ],
            ],
            [
                'heading' => 'Explore the Sky',
                'items' => [
                    ['key' => 'tonight', 'href' => '/tonight', 'label' => 'Tonight\'s Sky', 'icon' => 'telescope'],
                    ['key' => 'star-guide', 'href' => '/star-guide', 'label' => 'Star Guide', 'icon' => 'stars'],
                ],
            ],
            [
                'heading' => 'Inside the Story',
                'items' => [
                    ['key' => 'visit', 'href' => '/visit', 'label' => 'Inside the Story Dome', 'icon' => 'compass'],
                    ['key' => 'behind-the-dome', 'href' => '/behind-the-dome', 'label' => 'Behind the Dome', 'icon' => 'planet-ringed'],
                ],
            ],
        ];
    }

    /**
     * The short list of links shown across the top header on wide screens.
     * @return list<array{key: string, href: string, label: string}>
     */
    public static function headerLinks(): array
    {
        return [
            ['key' => 'shows', 'href' => '/#now-showing', 'label' => 'Now Showing'],
            ['key' => 'tonight', 'href' => '/tonight', 'label' => 'Tonight\'s Sky'],
            ['key' => 'star-guide', 'href' => '/star-guide', 'label' => 'Star Guide'],
            ['key' => 'visit', 'href' => '/visit', 'label' => 'Story Dome'],
        ];
    }
}
