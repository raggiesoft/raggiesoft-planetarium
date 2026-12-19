<?php
/**
 * ============================================================================
 * public/index.php  (The Planetarium's Front Door — "Front Controller")
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     EVERY page request to planetarium.raggiesoft.com that is not a plain
 *     file (like a CSS stylesheet or an image) is sent here by the web server
 *     (Nginx). This single file then:
 *       1. loads the shared setup (`app/bootstrap.php`),
 *       2. tidies up the requested address (removing trailing slashes),
 *       3. answers a few special machine-readable addresses directly
 *          (`/starfield.svg`, `/sitemap.xml`),
 *       4. asks the Router which page to build,
 *       5. sends security headers,
 *       6. renders the page body, wraps it in the site layout, and prints it.
 *
 *   Why only ONE entry point?
 *     This is called the "front controller" pattern. Having one door means
 *     security checks, headers, and error handling live in one place instead
 *     of being copied into dozens of separate `.php` files. It also means the
 *     rest of the code (in `app/` and `templates/`) sits OUTSIDE the public
 *     web folder, where no browser can ever request it directly.
 *
 *   Why must `<?php` be the very first thing in this file?
 *     PHP can only send HTTP headers (`header(...)`) BEFORE any page text is
 *     output. Even one blank line before `<?php` would count as output and
 *     break the headers, so this comment block lives safely after the tag.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\Catalog;
use Planetarium\Page;
use Planetarium\Router;
use Planetarium\Starfield;
use Planetarium\View;
// ^ `use` statements are shortcuts: after them we can write `Catalog`
//   instead of the full family name `Planetarium\Catalog`.

require dirname(__DIR__) . '/app/bootstrap.php';

// --------------------------------------------------------------------------
// STEP 1: Read & tidy the requested path.
// --------------------------------------------------------------------------
// `$_SERVER['REQUEST_URI']` holds what the visitor asked for, such as
// `/dome/sanctuary-zero-g?chapter=3`. `parse_url(..., PHP_URL_PATH)` keeps
// only the path part (`/dome/sanctuary-zero-g`).
$path = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// When testing on your own computer with PHP's built-in server, let it serve
// real files (CSS, JS, images) itself. Returning `false` from a router script
// means "not my job — serve the file as-is."
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
    return false;
}

// Trailing-slash clean-up: `/visit/` permanently redirects (301) to `/visit`,
// so each page has exactly one address (search engines prefer that).
if ($path !== '/' && str_ends_with($path, '/')) {
    $clean = rtrim($path, '/');
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $clean . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

// A couple of friendly shortcuts that redirect to their real pages.
$shortcuts = [
    '/shows' => '/#now-showing',
    '/dome'  => '/dome/sanctuary-zero-g',
    '/index.php' => '/',
];
if (isset($shortcuts[$path])) {
    header('Location: ' . $shortcuts[$path], true, 301);
    exit;
}

// --------------------------------------------------------------------------
// STEP 2: Machine-readable extras (no HTML layout needed).
// --------------------------------------------------------------------------
if ($path === '/starfield.svg') {
    header('Content-Type: image/svg+xml; charset=utf-8');
    // Cache for one year; the sky never changes (fixed random seed).
    header('Cache-Control: public, max-age=31536000, immutable');
    echo Starfield::svg();
    exit;
}

if ($path === '/sitemap.xml') {
    // A sitemap lists every public page so search engines can find them all.
    $pages = ['/', '/shows/sanctuary-zero-g', '/shows/mile-marker-98', '/dome/sanctuary-zero-g',
        '/dome/mile-marker-98', '/penumbra', '/star-guide', '/tonight', '/visit', '/behind-the-dome'];
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $p) {
        // `/tonight` changes every day, so we tell crawlers to revisit often.
        $freq = $p === '/tonight' ? 'daily' : 'monthly';
        echo '  <url><loc>' . View::e(PL_SITE_URL . $p) . '</loc><changefreq>' . $freq . '</changefreq></url>' . "\n";
    }
    echo '</urlset>' . "\n";
    exit;
}

// --------------------------------------------------------------------------
// STEP 3: Decide which page to build.
// --------------------------------------------------------------------------
$catalog = new Catalog(PL_ROOT . '/data/shows.json');
$router = new Router($catalog);
$page = $router->resolve($path, $_GET);

// --------------------------------------------------------------------------
// STEP 4: Security headers.
// --------------------------------------------------------------------------
// A "nonce" (number used once) is a random code generated fresh for every
// page. Our one small inline script carries `nonce="..."`, and the Content
// Security Policy below says "only run inline scripts that carry this exact
// code." Injected scripts from an attacker would not know it, so they are
// blocked.
$nonce = base64_encode(random_bytes(16));
define('PL_NONCE', $nonce);

// Content-Security-Policy (CSP): an origin allowlist telling the browser
// which hosts it may load scripts, styles, fonts, images, audio, and icon
// SVG fetches from. Using `'unsafe-inline'` (without a `'nonce-...'` token,
// which would force browsers to block any un-nonced Cloudflare edge script or
// Web Component dynamic loader helper) keeps third-party script origins locked
// out while playing nicely with Cloudflare, Web Awesome Pro 3.16.0, Font
// Awesome Pro+ (`data-fa-kit-code`), and the RaggieSoft Network Bar.
$csp = implode('; ', [
    "default-src 'self'",
    "script-src 'self' 'unsafe-inline' https://*.webawesome.com https://*.fontawesome.com https://assets.raggiesoft.com https://*.raggiesoft.com https://static.cloudflareinsights.com",
    "style-src 'self' 'unsafe-inline' https://*.webawesome.com https://*.fontawesome.com https://assets.raggiesoft.com https://*.raggiesoft.com",
    "font-src 'self' data: https://*.webawesome.com https://*.fontawesome.com https://assets.raggiesoft.com",
    "img-src 'self' data: https://assets.raggiesoft.com https://*.raggiesoft.com https://*.webawesome.com https://*.fontawesome.com",
    "media-src 'self' https://assets.raggiesoft.com",
    "connect-src 'self' https://*.webawesome.com https://*.fontawesome.com https://assets.raggiesoft.com https://*.raggiesoft.com https://cloudflareinsights.com https://*.cloudflareinsights.com",
    "frame-src 'self' https://*.raggiesoft.com",
    "frame-ancestors 'self' https://raggiesoft.com https://*.raggiesoft.com",
    "base-uri 'self'",
    "form-action 'self'",
]);
header('Content-Security-Policy: ' . $csp);
header('X-Content-Type-Options: nosniff');            // Don't guess file types.
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('Content-Type: text/html; charset=utf-8');

// Tonight's Sky changes daily, so let caches keep it only briefly; other
// pages may be cached for an hour at the browser and Cloudflare edge.
header('Cache-Control: public, max-age=' . ($page->template === 'tonight' ? '600' : '3600'));

// Send the right status code (for example 404 for "Lost in Space").
http_response_code($page->status);

// --------------------------------------------------------------------------
// STEP 5: Render the page body, then wrap it in the shared layout.
// --------------------------------------------------------------------------
$body = View::render('pages/' . $page->template, $page->vars + ['page' => $page]);
echo View::render('layout', ['page' => $page, 'body' => $body]);
