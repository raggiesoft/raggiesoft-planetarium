<?php
/**
 * ============================================================================
 * app/bootstrap.php  (The Planetarium's "Wake Up" File)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The very first piece of shared setup that runs on every page request.
 *     `public/index.php` (the front door) loads this file before doing
 *     anything else.
 *
 *   What does it do?
 *     1. Turns on strict typing and sensible error handling.
 *     2. Sets the clock to Eastern Time (Blacksburg, Virginia), so every date
 *        on the site — like "Tonight's Sky" — matches the Planetarium's
 *        hometown instead of the server's default time zone.
 *     3. Registers an "autoloader" (explained below) so PHP can find our
 *        classes automatically.
 *     4. Defines a few site-wide constants (the site's web address, the
 *        Web Awesome / Font Awesome kit codes, and the asset CDN).
 *
 *   What is an autoloader?
 *     Without one, every file would need a long list of `require` lines at the
 *     top. With one, the first time code mentions a class such as
 *     `Planetarium\Catalog`, PHP calls our little function, which converts the
 *     class name into a file path (`app/Catalog.php`) and loads it on demand.
 * ============================================================================
 */

declare(strict_types=1);

// --------------------------------------------------------------------------
// 1. Time zone: all dates and times are Blacksburg, Virginia local time.
// --------------------------------------------------------------------------
date_default_timezone_set('America/New_York');

// --------------------------------------------------------------------------
// 2. Error display: show errors while developing locally, hide them live.
// --------------------------------------------------------------------------
// `PHP_SAPI === 'cli-server'` is true only when running PHP's built-in test
// server on your own computer (`php -S localhost:8088 ...`). On the real
// server we never print raw errors to visitors (they could reveal file paths).
$isLocalDevServer = (PHP_SAPI === 'cli-server');
ini_set('display_errors', $isLocalDevServer ? '1' : '0');
error_reporting(E_ALL);

// --------------------------------------------------------------------------
// 3. Site-wide constants (values that never change while a page is built).
// --------------------------------------------------------------------------
// `define()` creates a global constant. By convention constants use
// UPPER_SNAKE_CASE so they stand out from normal variables.
define('PL_ROOT', dirname(__DIR__));                       // Project root folder.
define('PL_SITE_URL', 'https://planetarium.raggiesoft.com'); // Public web address.
define('PL_SITE_NAME', 'Engine Room Records Planetarium');
define('PL_ASSET_CDN', 'https://assets.raggiesoft.com');     // Shared image/audio library.
define('PL_IMAGE_BASE', PL_ASSET_CDN . '/raggiesoft-planetarium/images');

// Web Awesome Pro & Font Awesome Pro+ kits (the same kits Backstage uses).
define('PL_WA_BASE', 'https://ka-p.webawesome.com/kit/bb765cf132c5414e/webawesome@3.16.0');
define('PL_FA_KIT', 'ec060982d4');

// A "cache-busting" version stamp added to our own CSS/JS links
// (`planetarium.css?v=20261218a`). Changing it forces browsers and Cloudflare
// to download fresh copies after an update.
define('PL_ASSET_VERSION', '20261218a');

// --------------------------------------------------------------------------
// 4. The autoloader.
// --------------------------------------------------------------------------
// `spl_autoload_register()` hands PHP a function to call whenever it meets a
// class it has not loaded yet. Our classes all live in the `Planetarium\`
// "namespace" (a family name that prevents clashes with other code).
spl_autoload_register(static function (string $className): void {
    $prefix = 'Planetarium\\';
    // Ignore classes from any other family.
    if (!str_starts_with($className, $prefix)) {
        return;
    }
    // `Planetarium\Catalog` -> `Catalog` -> `/app/Catalog.php`
    $relative = substr($className, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});
