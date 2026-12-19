<?php
/**
 * ============================================================================
 * app/View.php  (Turns PHP Templates Into Finished HTML Pages)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     A tiny "template engine". It takes a template file from `templates/`,
 *     hands it some variables (like the current show), and captures the HTML
 *     it prints so the page can be wrapped in the shared site layout (header,
 *     sidebar, footer).
 *
 *   How does "output buffering" work?
 *     Normally `echo` sends text straight to the visitor's browser.
 *     `ob_start()` tells PHP: "hold everything printed from now on in a
 *     bucket instead." `ob_get_clean()` then hands us the bucket's contents
 *     as a string and empties it. That lets us render the page body first,
 *     then drop it into the middle of the layout.
 *
 *   Why does escaping matter? (The `e()` helper)
 *     If any text containing `<` or `"` were printed raw, a browser could
 *     mistake it for real HTML or JavaScript — the classic "cross-site
 *     scripting" (XSS) security hole. `htmlspecialchars()` converts those
 *     characters into harmless codes (`&lt;`, `&quot;`) that display
 *     correctly but can never run. EVERY piece of data printed into a
 *     template should go through `e()`.
 * ============================================================================
 */

declare(strict_types=1);

namespace Planetarium;

final class View
{
    /**
     * Escapes text for safe printing inside HTML (both between tags and
     * inside attribute quotes).
     */
    public static function e(string|int|float|null $value): string
    {
        // ENT_QUOTES escapes both " and '; ENT_SUBSTITUTE replaces any broken
        // (invalid UTF-8) characters instead of returning an empty string.
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    /**
     * Renders one template file and returns its HTML as a string.
     *
     * @param string               $template Path inside `templates/`, without `.php`.
     * @param array<string, mixed> $vars     Variables the template may use.
     */
    public static function render(string $template, array $vars = []): string
    {
        $file = PL_ROOT . '/templates/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Template not found: {$template}");
        }

        // `extract()` turns each array key into a real local variable, so a
        // template can write `$show->title` instead of `$vars['show']->title`.
        // `EXTR_SKIP` refuses to overwrite variables that already exist.
        extract($vars, EXTR_SKIP);

        ob_start();      // Start catching printed output.
        require $file;   // Run the template (it `echo`s HTML into the bucket).
        return (string) ob_get_clean(); // Hand back the captured HTML.
    }

    /**
     * Formats a running time in seconds as "M:SS" (e.g. 329 -> "5:29").
     */
    public static function clock(int|float $seconds): string
    {
        $seconds = (int) round($seconds);
        // `sprintf('%d:%02d', ...)`: `%02d` pads single digits with a zero.
        return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
    }
}
