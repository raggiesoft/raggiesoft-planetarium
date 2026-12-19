<?php
/**
 * ============================================================================
 * templates/pages/star-guide.php  (The Star Guide — Space Words, Explained)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     A friendly glossary of the real astronomy behind the Twin Moons shows.
 *     Each entry explains the idea in plain words, tells how the music uses
 *     it, and links to the exact chapters where you can hear it.
 *
 *   Inputs:
 *     `$entries` — the glossary list from `Planetarium\StarGuide`.
 *     `$catalog` — used to look up chapter titles for the links.
 *
 *   Accessibility:
 *     Entries use a definition-style layout with real headings (`<h2>`), so
 *     screen reader users can jump from term to term with their heading keys.
 *     A small "jump to" index at the top links to each entry's `id`.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\View;

/** @var list<array> $entries */
/** @var Planetarium\Catalog $catalog */
$e = View::e(...);
?>
<article class="content-page">
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item>Star Guide</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="stars" aria-hidden="true"></wa-icon> Explore the Sky</p>
    <h1>Star Guide</h1>
    <p class="content-lede">The Twin Moons shows are built on real space science. Here's what each idea means, and where to hear it in the dome.</p>
  </header>

  <nav class="guide-index" aria-label="Jump to a term">
    <ul>
      <?php foreach ($entries as $entry): ?>
        <li><a href="#<?= $e($entry['slug']) ?>"><?= $e($entry['term']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <div class="guide-list">
    <?php foreach ($entries as $entry): ?>
      <section class="guide-entry" id="<?= $e($entry['slug']) ?>" aria-labelledby="<?= $e($entry['slug']) ?>-title">
        <div class="guide-icon" aria-hidden="true"><wa-icon name="<?= $e($entry['icon']) ?>" family="duotone"></wa-icon></div>
        <div class="guide-body">
          <h2 id="<?= $e($entry['slug']) ?>-title" class="guide-term"><?= $e($entry['term']) ?></h2>
          <p class="guide-meaning"><?= $e($entry['meaning']) ?></p>
          <p class="guide-show"><span class="guide-show-label">In the shows:</span> <?= $e($entry['inTheShow']) ?></p>
          <ul class="guide-chapters" aria-label="Hear it in">
            <?php foreach ($entry['chapters'] as [$showId, $num]):
                // Destructuring: `[$showId, $num]` unpacks each pair into two variables.
                $show = $catalog->show($showId);
                $track = $show->chapter($num);
                if (!$track) { continue; }
            ?>
              <li>
                <a class="guide-chip" href="<?= $e($show->domeUrl) ?>?chapter=<?= $num ?>">
                  <wa-icon name="circle-play" aria-hidden="true"></wa-icon>
                  <?= $e($show->showLabel) ?>, ch. <?= $num ?>: <?= $e($track->title) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</article>
