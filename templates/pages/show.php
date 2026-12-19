<?php
/**
 * ============================================================================
 * templates/pages/show.php  (A Show's Printed Program, or "Playbill")
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The program you would be handed at the door: the show's cover art, a
 *     short introduction, the liner notes, and all ten chapters with their
 *     running times and story notes. Every chapter links straight into the
 *     Dome Theater at that exact point (`/dome/<show>?chapter=3`).
 *
 *   Inputs:
 *     `$show`     — this `Planetarium\Show`.
 *     `$next`     — the following show (or `null` after Show 2).
 *     `$previous` — the earlier show (or `null` for Show 1).
 *
 *   Accessibility details:
 *     The chapters are an ordered list (`<ol>`), so screen readers announce
 *     "list, 10 items" and each chapter's number. Each chapter's story note
 *     sits inside a native `<details>` disclosure, keyboard-friendly with no
 *     extra JavaScript.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\DomeScenes;
use Planetarium\ShowId;
use Planetarium\View;

/** @var Planetarium\Show $show */
/** @var Planetarium\Show|null $next */
/** @var Planetarium\Show|null $previous */
$e = View::e(...);
$listeningRoomFeatureUrl = 'https://music.raggiesoft.com/playlists/planetarium-' . $show->id->value;
?>
<article class="program">
  <!-- Breadcrumb trail: shows where this page sits in the site. -->
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item href="/#now-showing">Now Showing</wa-breadcrumb-item>
    <wa-breadcrumb-item><?= $e($show->showLabel) ?></wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="program-header">
    <img class="program-art" src="<?= $e($show->artwork) ?>" alt="Album cover for <?= $e($show->title) ?>" width="600" height="600">
    <div class="program-intro">
      <p class="program-eyebrow">
        <wa-badge variant="brand"><?= $e($show->showLabel) ?></wa-badge>
        <wa-badge variant="warning" appearance="outlined">Story Cinema™ &middot; Work in Progress</wa-badge>
        <wa-badge variant="neutral" appearance="outlined"><?= $e($show->watchNote) ?></wa-badge>
        <wa-badge variant="neutral" appearance="outlined"><?= $e($show->moon) ?></wa-badge>
      </p>
      <h1 class="program-title"><?= $e($show->title) ?></h1>
      <p class="program-subtitle"><?= $e($show->artist) ?> &middot; <?= $e($show->subtitle) ?></p>
      <p class="program-tagline"><?= $e($show->tagline) ?></p>
      <dl class="program-facts">
        <div><dt>Voice</dt><dd><?= $e($show->voice) ?></dd></div>
        <div><dt>Running time</dt><dd><?= $e($show->runtimeLabel) ?></dd></div>
        <div><dt>Premiered</dt><dd><?= $e((new DateTimeImmutable($show->premiereDate))->format('F j, Y')) ?></dd></div>
        <div><dt>Sound</dt><dd><?= $e($show->genre) ?></dd></div>
      </dl>
      <div class="program-actions">
        <wa-button variant="brand" size="large" href="<?= $e($show->domeUrl) ?>">
          <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
          Watch in the Dome Theater
        </wa-button>
        <wa-button appearance="outlined" href="<?= $e($listeningRoomFeatureUrl) ?>">
          <wa-icon slot="start" name="film" aria-hidden="true"></wa-icon>
          Story Cinema™ in The Listening Room
        </wa-button>
        <wa-button appearance="plain" href="<?= $e($show->listenUrl) ?>">
          <wa-icon slot="start" name="headphones" aria-hidden="true"></wa-icon>
          Album Page
        </wa-button>
      </div>
    </div>
  </header>

  <?php if ($show->id === ShowId::MileMarker): ?>
    <!-- A gentle heads-up before Show 2's heavier subject matter. -->
    <wa-callout variant="neutral" class="program-note">
      <wa-icon slot="icon" name="hand-holding-heart" aria-hidden="true"></wa-icon>
      <strong>Before the show:</strong> Mile Marker 98 retells the band's 1990 highway accident, and Ryan's long recovery afterward, through space-travel imagery. The music is loud and intense in places. Nothing graphic is shown, and every chapter ends with the crew still together.
    </wa-callout>
  <?php endif; ?>

  <section class="program-section" aria-labelledby="about-title">
    <h2 id="about-title" class="section-title"><wa-icon name="book-open" aria-hidden="true"></wa-icon> About the show</h2>
    <p class="program-description"><?= $e($show->description) ?></p>
    <?php foreach ($show->linerNotes as $note): ?>
      <p><?= $e($note) ?></p>
    <?php endforeach; ?>
  </section>

  <section class="program-section" aria-labelledby="chapters-title">
    <h2 id="chapters-title" class="section-title"><wa-icon name="list-ol" aria-hidden="true"></wa-icon> The ten chapters</h2>
    <ol class="chapter-list">
      <?php foreach ($show->tracks as $track):
          $hasCinema = DomeScenes::scenesForChapter($show->id, $track) !== [];
      ?>
        <li class="chapter<?= $track->number === 7 ? ' chapter--penumbra' : '' ?>">
          <div class="chapter-row">
            <span class="chapter-num" aria-hidden="true"><?= $track->number ?></span>
            <div class="chapter-main">
              <div class="chapter-title-row">
                <h3 class="chapter-title"><?= $e($track->title) ?></h3>
                <?php if ($hasCinema): ?>
                  <span class="chapter-stage-pill chapter-stage-pill--cinema"><wa-icon name="film" aria-hidden="true"></wa-icon> Story Cinema™</span>
                <?php else: ?>
                  <span class="chapter-stage-pill chapter-stage-pill--building"><wa-icon name="planet-ringed" aria-hidden="true"></wa-icon> Dome Preview &middot; Scene Being Built</span>
                <?php endif; ?>
              </div>
              <?php if ($track->firstLyric() !== ''): ?>
                <p class="chapter-quote">&ldquo;<?= $e($track->firstLyric()) ?>&rdquo;</p>
              <?php endif; ?>
            </div>
            <span class="chapter-time"><span class="visually-hidden">Running time </span><?= $e($track->duration) ?></span>
            <wa-button size="small" appearance="outlined" href="<?= $e($show->domeUrl) ?>?chapter=<?= $track->number ?>"
                       aria-label="Watch chapter <?= $track->number ?>, <?= $e($track->title) ?>, in the Dome Theater">
              <wa-icon slot="start" name="play" aria-hidden="true"></wa-icon>
              Watch
            </wa-button>
          </div>
          <?php if ($track->storyHtml !== ''): ?>
            <details class="chapter-story">
              <summary>Story notes</summary>
              <!-- Story notes come pre-cleaned from our own catalog (only simple
                   formatting tags survive `bin/sync-catalog.php`). -->
              <div class="chapter-story-body"><?= $track->storyHtml ?></div>
            </details>
          <?php endif; ?>
          <?php if ($track->number === 7): ?>
            <p class="chapter-flag"><wa-icon name="circle-half-stroke" aria-hidden="true"></wa-icon> <a href="/penumbra">Both shows pass through this shadow at chapter seven.</a></p>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <nav class="program-pager" aria-label="Other shows">
    <?php if ($previous): ?>
      <a class="pager-link" href="<?= $e($previous->url) ?>"><span class="pager-label"><wa-icon name="arrow-left" aria-hidden="true"></wa-icon> <?= $e($previous->showLabel) ?></span><span class="pager-title"><?= $e($previous->title) ?></span></a>
    <?php else: ?>
      <span></span>
    <?php endif; ?>
    <?php if ($next): ?>
      <a class="pager-link pager-link--next" href="<?= $e($next->url) ?>"><span class="pager-label"><?= $e($next->showLabel) ?> <wa-icon name="arrow-right" aria-hidden="true"></wa-icon></span><span class="pager-title"><?= $e($next->title) ?></span></a>
    <?php endif; ?>
  </nav>
</article>
