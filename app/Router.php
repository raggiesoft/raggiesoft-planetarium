<?php
/**
 * ============================================================================
 * app/Router.php  (Decides Which Page Answers Each Web Address)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is a router?
 *     Every visit to the Planetarium — `/`, `/star-guide`,
 *     `/dome/mile-marker-98` — arrives at the same front door
 *     (`public/index.php`). The router reads the requested path and picks
 *     the matching page, filling in its title, description, and data.
 *
 *   How does the matching work?
 *     `match (true) { ... }` checks each condition from top to bottom and
 *     runs the first one that is `true`. Simple pages compare the path
 *     directly (`$path === '/visit'`). Pages with a variable part, such as a
 *     show slug, use a "regular expression" (`preg_match`) — a tiny pattern
 *     language. `#^/shows/([a-z0-9-]+)$#` means: "starts with /shows/, then
 *     one or more lowercase letters, digits, or dashes (captured for us),
 *     then the end."
 *
 *   What happens with unknown addresses?
 *     They get a friendly "Lost in Space" page with HTTP status 404, which
 *     tells browsers and search engines "this page does not exist."
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class Router
{
    public function __construct(private Catalog $catalog)
    {
        // `private Catalog $catalog` in the constructor's parentheses is
        // "constructor promotion": it stores the catalog for later use.
    }

    /**
     * Turns a request path into a Page description.
     *
     * @param string               $path  The path part of the URL, e.g. `/tonight`.
     * @param array<string, mixed> $query The `?key=value` pairs from the URL.
     */
    public function resolve(string $path, array $query): Page
    {
        $matches = [];

        return match (true) {
            // ---------------- The Lobby (home page) -----------------------
            $path === '/' => new Page(
                template: 'lobby',
                title: 'Engine Room Records Planetarium',
                description: 'Now showing online: the Twin Moons Story Cinema™ double feature (Work in Progress) by The Stardust Engine — Sanctuary (Zero-G) and Mile Marker 98.',
                path: '/',
                navKey: 'lobby',
                vars: ['shows' => $this->catalog->all()],
                withSidebar: false,
                bodyClass: 'page-lobby',
            ),

            // ---------------- Show programs ("playbills") -------------------
            (bool) preg_match('#^/shows/([a-z0-9-]+)$#', $path, $matches)
                && ShowId::tryFrom($matches[1]) !== null
                => $this->showPage(ShowId::from($matches[1])),

            // ---------------- Dome Theater (the show player) ----------------
            (bool) preg_match('#^/dome/([a-z0-9-]+)$#', $path, $matches)
                && ShowId::tryFrom($matches[1]) !== null
                => $this->domePage(ShowId::from($matches[1]), (int) ($query['chapter'] ?? 1)),

            // ---------------- The Penumbra (Track 7 mirror) -----------------
            $path === '/penumbra' => new Page(
                template: 'penumbra',
                title: 'The Penumbra · Engine Room Records Planetarium',
                description: 'Both Twin Moons shows slip into the same silent shadow at chapter seven. See one eclipse from two orbits.',
                path: '/penumbra',
                navKey: 'penumbra',
                vars: [
                    'show1' => $this->catalog->show(ShowId::Sanctuary),
                    'show2' => $this->catalog->show(ShowId::MileMarker),
                ],
                bodyClass: 'page-penumbra',
            ),

            // ---------------- Star Guide (glossary) -------------------------
            $path === '/star-guide' => new Page(
                template: 'star-guide',
                title: 'Star Guide · Engine Room Records Planetarium',
                description: 'Tidal locks, periapsis, the Roche limit and more: the real space science woven through the Twin Moons shows, in plain words.',
                path: '/star-guide',
                navKey: 'star-guide',
                vars: ['entries' => StarGuide::entries(), 'catalog' => $this->catalog],
            ),

            // ---------------- Tonight's Sky (live moon & twilight) ----------
            $path === '/tonight' => new Page(
                template: 'tonight',
                title: 'Tonight\'s Sky over Blacksburg · ERR Planetarium',
                description: 'Tonight\'s real moon phase, sunset and darkest-sky times over Blacksburg, Virginia, plus a matching chapter from the dome.',
                path: '/tonight',
                navKey: 'tonight',
                vars: ['sky' => SkyTonight::forBlacksburg(new \DateTimeImmutable('now')), 'catalog' => $this->catalog],
            ),

            // ---------------- Inside the Story Dome -------------------------
            $path === '/visit' => new Page(
                template: 'visit',
                title: 'Inside the Story Dome · Engine Room Records Planetarium',
                description: 'Tour the fictional Blacksburg dome from The Stardust Engine story world: its seating chart, barrier-free design and online comfort settings.',
                path: '/visit',
                navKey: 'visit',
            ),

            // ---------------- Behind the Dome -------------------------------
            $path === '/behind-the-dome' => new Page(
                template: 'behind-the-dome',
                title: 'Behind the Dome · Engine Room Records Planetarium',
                description: 'In the story of The Stardust Engine: how the fictional copper dome, star projector and choral gallery came together in October 2003.',
                path: '/behind-the-dome',
                navKey: 'behind-the-dome',
            ),

            // ---------------- Anything else: Lost in Space (404) ------------
            default => new Page(
                template: 'not-found',
                title: 'Lost in Space · Engine Room Records Planetarium',
                description: 'This part of the sky is empty. Head back to the lobby to find tonight\'s shows.',
                path: $path,
                withSidebar: false,
                bodyClass: 'page-not-found',
                status: 404,
            ),
        };
    }

    /** Builds the printed-program page for one show. */
    private function showPage(ShowId $id): Page
    {
        $show = $this->catalog->show($id);
        return new Page(
            template: 'show',
            title: Page::clip($show->title . ' · ' . $show->showLabel . ' · ERR Planetarium', 60),
            description: Page::clip($show->showLabel . ' of the Twin Moons double feature. ' . $show->tagline . ' Ten chapters, ' . $show->runtimeLabel . '.', 155),
            path: $show->url,
            navKey: 'show-' . $id->value,
            vars: [
                'show' => $show,
                'next' => $id->next() ? $this->catalog->show($id->next()) : null,
                'previous' => $id->previous() ? $this->catalog->show($id->previous()) : null,
            ],
            ogImage: $show->socialPreview,
            bodyClass: 'page-show',
        );
    }

    /** Builds the Dome Theater page for one show, starting at a chosen chapter. */
    private function domePage(ShowId $id, int $chapter): Page
    {
        $show = $this->catalog->show($id);
        // `max(1, min(10, ...))` "clamps" the chapter so `?chapter=99` cannot break anything.
        $chapter = max(1, min(count($show->tracks), $chapter));
        return new Page(
            template: 'dome',
            title: Page::clip('Watch ' . $show->title . ' · Dome Theater · ERR Planetarium', 60),
            description: Page::clip('Take a seat under the dome. ' . $show->title . ' plays all ten chapters in order with lyrics on the dome. ' . $show->tagline, 155),
            path: $show->domeUrl,
            navKey: 'dome-' . $id->value,
            vars: [
                'show' => $show,
                'startChapter' => $chapter,
                'scenes' => DomeScenes::forShow($id),
                'next' => $id->next() ? $this->catalog->show($id->next()) : null,
            ],
            ogImage: $show->socialPreview,
            bodyClass: 'page-dome',
        );
    }
}
