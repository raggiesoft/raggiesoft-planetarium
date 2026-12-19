<?php
/**
 * ============================================================================
 * app/Page.php  (Everything the Layout Needs to Know About One Page)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     A small "value object" bundling together one page's details: which
 *     template draws it, its browser-tab title, its search-engine and
 *     social-media description, its share image, and which sidebar link
 *     should light up as "you are here".
 *
 *   Why bother with an object instead of loose variables?
 *     The router (which decides WHAT page to show) and the layout (which
 *     decides HOW to wrap it) can pass one tidy package between them. Because
 *     the class is `readonly`, nothing in between can tamper with it.
 *
 *   Social-media rules baked in here:
 *     RaggieSoft's standards keep share titles at 60 characters or fewer and
 *     descriptions at 155 or fewer, so previews never get cut off mid-word on
 *     social platforms and search results.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final readonly class Page
{
    /**
     * @param string               $template    Template path in `templates/pages/`.
     * @param string               $title       Browser-tab & share title (≤ 60 chars).
     * @param string               $description Search & share summary (≤ 155 chars).
     * @param string               $path        Canonical path, e.g. `/star-guide`.
     * @param string               $navKey      Which sidebar link is "current".
     * @param array<string, mixed> $vars        Extra data for the template.
     * @param string               $ogImage     Full URL of the 1200×630 share image.
     * @param bool                 $withSidebar Interior pages show the flush-left sidebar.
     * @param string               $bodyClass   Extra CSS class for page-specific styling.
     * @param int                  $status      HTTP status code (200 OK, 404 Not Found).
     */
    public function __construct(
        public string $template,
        public string $title,
        public string $description,
        public string $path,
        public string $navKey = '',
        public array $vars = [],
        public string $ogImage = PL_IMAGE_BASE . '/og/planetarium-og.jpg',
        public bool $withSidebar = true,
        public string $bodyClass = '',
        public int $status = 200,
    ) {
    }

    /** The full public address of this page, used for canonical & share links. */
    public function canonicalUrl(): string
    {
        return PL_SITE_URL . ($this->path === '/' ? '/' : $this->path);
    }

    /**
     * Shortens text to a maximum length without cutting a word in half,
     * adding "…" when trimmed. `mb_` functions count real characters (so
     * curly quotes and accents count as one), not raw bytes.
     */
    public static function clip(string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        $cut = mb_substr($text, 0, $max - 1);
        // Step back to the last space so we end on a whole word.
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > $max * 0.6) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }
        return rtrim($cut, " ,;:—-") . '…';
    }
}
