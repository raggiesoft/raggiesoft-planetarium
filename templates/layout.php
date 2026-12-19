<?php
/**
 * ============================================================================
 * templates/layout.php  (The Shared Frame Around Every Page)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The "picture frame" every Planetarium page sits inside. It prints:
 *       • the `<head>` (page title, share-card tags, stylesheets, the House
 *         Lights theme script),
 *       • the RaggieSoft Network bar along the very top,
 *       • the Planetarium header (brand, links, House Lights switch, and the
 *         phone menu button),
 *       • the flush-left sidebar on interior pages,
 *       • the page's own content (`$body`, already rendered by `View`),
 *       • and the footer with the fiction disclaimer.
 *
 *   Inputs:
 *     `$page` — the `Planetarium\Page` describing this page.
 *     `$body` — the finished HTML for the middle of the page.
 *
 *   A note on `<?= ... ?>`:
 *     That short tag is PHP's shortcut for `<?php echo ... ?>`. Every value we
 *     print passes through `View::e()` (escaping) unless it is HTML we built
 *     ourselves on purpose (like `$body`).
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\Nav;
use Planetarium\View;

/** @var Planetarium\Page $page */
/** @var string $body */

// A short alias so templates stay readable: `$e($text)` instead of `View::e($text)`.
$e = View::e(...);
$v = PL_ASSET_VERSION;
?>
<!DOCTYPE html>
<html lang="en-US" class="wa-theme-default wa-palette-default" data-fa-kit-code="<?= $e(PL_FA_KIT) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= $e($page->title) ?></title>
  <meta name="description" content="<?= $e($page->description) ?>">
  <link rel="canonical" href="<?= $e($page->canonicalUrl()) ?>">

  <!-- color-scheme tells the browser this site supports both light and dark
       built-in controls (scrollbars, form fields). -->
  <meta name="color-scheme" content="light dark">
  <meta name="theme-color" content="#070b16">

  <!-- Social share cards (OpenGraph for most platforms, Twitter Card tags too). -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= $e(PL_SITE_NAME) ?>">
  <meta property="og:title" content="<?= $e($page->title) ?>">
  <meta property="og:description" content="<?= $e($page->description) ?>">
  <meta property="og:url" content="<?= $e($page->canonicalUrl()) ?>">
  <meta property="og:image" content="<?= $e($page->ogImage) ?>">
  <meta property="og:image:alt" content="The copper dome of the Engine Room Records Planetarium at twilight">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $e($page->title) ?>">
  <meta name="twitter:description" content="<?= $e($page->description) ?>">
  <meta name="twitter:image" content="<?= $e($page->ogImage) ?>">

  <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=<?= $e($v) ?>">

  <!-- House Lights (theme) script: runs BEFORE the page paints so there is
       never a flash of the wrong colors. It reads the visitor's saved choice
       ("up" = light, "down" = dark) or, if none, follows their device setting.
       The `nonce` lets this one inline script pass the Content Security Policy. -->
  <script nonce="<?= $e(PL_NONCE) ?>">
    (function () {
      var saved = null;
      try { saved = localStorage.getItem('rs-planetarium-house-lights'); } catch (err) { /* Private mode: ignore. */ }
      var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      var down = saved ? saved === 'down' : prefersDark;
      var root = document.documentElement;
      root.classList.toggle('wa-dark', down);           /* Web Awesome's dark-mode switch. */
      root.setAttribute('data-house-lights', down ? 'down' : 'up');
    })();
  </script>

  <link rel="preconnect" href="https://assets.raggiesoft.com" crossorigin>
  <link rel="preconnect" href="https://ka-p.webawesome.com" crossorigin>
  <link rel="preconnect" href="https://ka-p.fontawesome.com" crossorigin>

  <!-- RaggieSoft Network bar styles load first so site styles can build on them. -->
  <link rel="stylesheet" href="https://assets.raggiesoft.com/common/css/raggiesoft-network.css?v=<?= $e($v) ?>">

  <!-- Web Awesome Pro project code (official kit snippet, version 3.16.0):
       theme + color palette, utility classes, native-element styles, and the
       component autoloader. Font Awesome Pro+ icons need no extra stylesheet:
       the `data-fa-kit-code` attribute on the html element above tells every
       wa-icon which kit to draw from. -->
  <link rel="stylesheet" href="<?= $e(PL_WA_BASE) ?>/styles/themes/default.css">
  <link rel="stylesheet" href="<?= $e(PL_WA_BASE) ?>/styles/utilities.css">
  <link rel="stylesheet" href="<?= $e(PL_WA_BASE) ?>/styles/native.css">
  <script type="module" src="<?= $e(PL_WA_BASE) ?>/webawesome.loader.js"></script>

  <!-- The Planetarium's own look: copper, cream and deep-space navy. -->
  <link rel="stylesheet" href="/css/planetarium.css?v=<?= $e($v) ?>">

  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'name' => PL_SITE_NAME,
      'description' => 'Online Story Cinema™ dome theater from the fictional story world of The Stardust Engine.',
      'url' => PL_SITE_URL . '/',
      'inLanguage' => 'en-US',
      'publisher' => ['@type' => 'Person', 'name' => 'Michael P. Ragsdale'],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>

  </script>
</head>
<body class="pl-body <?= $e($page->bodyClass) ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <!-- RaggieSoft Network bar: `raggiesoft-network.js` fills in the full,
       up-to-date list of RaggieSoft sites (the links below are a fallback for
       browsers without JavaScript). The Planetarium lives under "Engine Room". -->
  <nav class="rs-network-bar" aria-label="RaggieSoft Ecosystem Network">
    <div class="rs-network-bar-inner">
      <span class="rs-network-label">RaggieSoft Network:</span>
      <ul class="rs-network-links">
        <li><a href="https://raggiesoft.com">Hub</a></li>
        <li><a href="https://music.raggiesoft.com">The Listening Room</a></li>
        <li><a href="https://engineroom.raggiesoft.com">Engine Room</a></li>
        <li><a href="https://stardust.raggiesoft.com">The Stardust Engine</a></li>
      </ul>
    </div>
  </nav>

  <!-- Planetarium header: always night-sky dark, so `data-theme="dark"` keeps
       the injected phone-menu network links high-contrast in light mode too. -->
  <header class="pl-header" data-theme="dark">
    <div class="pl-header-inner">
      <a href="/" class="pl-brand" aria-label="Engine Room Records Planetarium, home">
        <span class="pl-brand-mark" aria-hidden="true"><wa-icon name="planet-ringed" family="duotone"></wa-icon></span>
        <span class="pl-brand-text">
          <span class="pl-brand-title"><span class="pl-brand-full">Engine Room Records Planetarium</span><span class="pl-brand-short">ERR Planetarium</span></span>
          <span class="pl-brand-sub">From the story world of The Stardust Engine</span>
        </span>
      </a>

      <!-- House Lights switch: light theme ("lights up") or dark theme ("lights down"). -->
      <button type="button" class="pl-lights-toggle" data-house-lights-toggle aria-label="Dim the house lights">
        <wa-icon name="lightbulb-on" class="pl-lights-icon-up" aria-hidden="true"></wa-icon>
        <wa-icon name="lightbulb" variant="regular" class="pl-lights-icon-down" aria-hidden="true"></wa-icon>
        <span class="pl-lights-label">House Lights</span>
      </button>

      <!-- Phone menu button (shown below 768px wide). `raggiesoft-network.js`
           handles opening/closing, Escape-to-close and focus return. -->
      <button type="button" class="rs-mobile-header-toggle" data-rs-mobile-toggle
              data-open-label="Open menu" data-close-label="Close menu"
              aria-expanded="false" aria-controls="header-navigation-panel" aria-label="Open menu">
        <svg class="rs-icon-bars" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true" focusable="false">
          <line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
        <svg class="rs-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true" focusable="false">
          <line x1="6" y1="6" x2="18" y2="18"></line><line x1="18" y1="6" x2="6" y2="18"></line>
        </svg>
      </button>

      <!-- On wide screens this panel shows a few top links in the header row.
           On phones it becomes the drop-down menu holding EVERY section
           (the sidebar is hidden on phones), plus the RaggieSoft Network links. -->
      <div id="header-navigation-panel" class="pl-header-nav" data-rs-collapsible="true">
        <nav aria-label="Planetarium quick links" class="pl-header-links-nav">
          <ul class="pl-header-links">
            <?php foreach (Nav::headerLinks() as $link): ?>
              <li><a href="<?= $e($link['href']) ?>"<?= $link['key'] === $page->navKey ? ' aria-current="page"' : '' ?>><?= $e($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <nav aria-label="All Planetarium sections" class="pl-mobile-sections">
          <?php foreach (Nav::groups() as $group): ?>
            <p class="pl-mobile-heading"><?= $e($group['heading']) ?></p>
            <ul>
              <?php foreach ($group['items'] as $item): ?>
                <li><a href="<?= $e($item['href']) ?>"<?= $item['key'] === $page->navKey ? ' aria-current="page"' : '' ?>>
                  <wa-icon name="<?= $e($item['icon']) ?>" aria-hidden="true"></wa-icon> <?= $e($item['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          <?php endforeach; ?>
        </nav>
      </div>
    </div>
  </header>

<?php if ($page->withSidebar): ?>
  <!-- Interior pages: a full-width flex "shell" with the sidebar pinned flush
       against the left edge of the window and the content filling the rest. -->
  <div class="pl-shell">
    <aside class="pl-sidebar" aria-label="Planetarium sections">
      <?php foreach (Nav::groups() as $group): ?>
        <section class="pl-side-group">
          <h2 class="pl-side-heading"><?= $e($group['heading']) ?></h2>
          <ul class="pl-side-list">
            <?php foreach ($group['items'] as $item): ?>
              <li>
                <a class="pl-side-link" href="<?= $e($item['href']) ?>"<?= $item['key'] === $page->navKey ? ' aria-current="page"' : '' ?>>
                  <wa-icon name="<?= $e($item['icon']) ?>" family="duotone" aria-hidden="true"></wa-icon>
                  <span><?= $e($item['label']) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
      <p class="pl-side-note"><wa-icon name="star-shooting" aria-hidden="true"></wa-icon> Now showing: the Twin Moons double feature</p>
    </aside>
    <main id="main-content" class="pl-main" tabindex="-1">
      <?= $body ?>
    </main>
  </div>
<?php else: ?>
  <main id="main-content" class="pl-main pl-main--full" tabindex="-1">
    <?= $body ?>
  </main>
<?php endif; ?>

  <footer class="pl-footer" data-theme="dark">
    <div class="pl-footer-inner">
      <div class="pl-footer-col">
        <p class="pl-footer-brand"><wa-icon name="planet-ringed" family="duotone" aria-hidden="true"></wa-icon> Engine Room Records Planetarium</p>
        <p>A fictional dome theater from the story world of <em>The Stardust Engine</em> (set in-story on Industrial Park Road in Blacksburg, Virginia, October 10, 2003) &mdash; open exclusively online right here and in The Listening Room.</p>
      </div>
      <nav class="pl-footer-col" aria-label="More from Engine Room Records">
        <p class="pl-footer-heading">More from Engine Room Records</p>
        <ul>
          <li><a href="https://music.raggiesoft.com/story-cinema">Story Cinema™ in The Listening Room</a></li>
          <li><a href="https://music.raggiesoft.com/the-stardust-engine">The Stardust Engine Discography</a></li>
          <li><a href="https://stardust.raggiesoft.com">The Stardust Engine</a></li>
          <li><a href="https://engineroom.raggiesoft.com">Engine Room Records</a></li>
        </ul>
      </nav>
      <div class="pl-footer-col pl-footer-legal">
        <p><strong>Fictional story venue:</strong> The Engine Room Records Planetarium, its Industrial Park Road building in Blacksburg, The Stardust Engine, its members, and every person, building and event in their story are works of fiction &mdash; there is no physical planetarium building to visit in person. The night-sky calculations on Tonight's Sky use real astronomy for Blacksburg's coordinates.</p>
        <p>&copy; <?= $e(date('Y')) ?> Michael P. Ragsdale. Engine Room Records is a personal brand of Michael P. Ragsdale. Music and story under <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a>; website code under the MIT License.</p>
      </div>
    </div>
  </footer>

  <script src="https://assets.raggiesoft.com/common/js/raggiesoft-network.js?v=<?= $e($v) ?>" defer></script>
  <script src="/js/house-lights.js?v=<?= $e($v) ?>" defer></script>
<?php if ($page->template === 'dome'): ?>
  <script src="/js/dome-theater.js?v=<?= $e($v) ?>" defer></script>
<?php endif; ?>
</body>
</html>
