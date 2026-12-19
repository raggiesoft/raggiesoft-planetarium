<?php
/**
 * ============================================================================
 * templates/pages/penumbra.php  (Chapter Seven — One Shadow, Two Orbits)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     Both Twin Moons shows pass behind the planet into the same quiet
 *     shadow at chapter seven: "The Penumbra" in Show 1 and "The Penumbra:
 *     Transit" in Show 2. This page sets them side by side.
 *
 *   The slider at the top:
 *     A Web Awesome `<wa-comparison>` stacks two photos of the dome and lets
 *     you drag a divider between them: house lights UP on one side, and the
 *     lights DOWN with the eclipse projected overhead on the other. It works
 *     with a mouse, touch, or the keyboard's arrow keys.
 *
 *   Inputs:
 *     `$show1`, `$show2` — the two `Planetarium\Show` objects.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\View;

/** @var Planetarium\Show $show1 */
/** @var Planetarium\Show $show2 */
$e = View::e(...);
$pair = [$show1, $show2];
?>
<article class="content-page">
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item>The Penumbra</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="circle-half-stroke" aria-hidden="true"></wa-icon> Chapter Seven</p>
    <h1>The Penumbra</h1>
    <p class="content-lede">Halfway through each show, the music falls quiet and we slip behind the planet into its shadow. Cassidy drifts through it in Show 1. Ryan crosses the very same shadow in Show 2, seen from the other moon.</p>
  </header>

  <figure class="penumbra-compare">
    <wa-comparison position="35">
      <img slot="before" src="<?= $e(PL_IMAGE_BASE) ?>/dome-house-lights-up.jpg" alt="The dome with the house lights up: warm light on red seats around the star projector." width="625" height="273">
      <img slot="after" src="<?= $e(PL_IMAGE_BASE) ?>/dome-penumbra.jpg" alt="The dome with the lights down: a ringed planet in eclipse glows on the ceiling above the seats, with its edge lit by the hidden sun." width="625" height="298">
    </wa-comparison>
    <figcaption>Drag the divider (or focus it and use the arrow keys) to dim the house lights and reveal the Penumbra projection.</figcaption>
  </figure>

  <section class="penumbra-pair" aria-label="Chapter seven in each show">
    <?php foreach ($pair as $show): $track = $show->chapter(7); ?>
      <?php if ($track): ?>
        <wa-card class="penumbra-card">
          <div class="penumbra-card-body">
            <p class="penumbra-card-eyebrow">
              <wa-badge variant="brand"><?= $e($show->showLabel) ?></wa-badge>
              <wa-badge variant="neutral" appearance="outlined"><?= $e($show->moon) ?> &middot; <?= $e($show->voice) ?></wa-badge>
            </p>
            <h2 class="penumbra-card-title"><?= $e($track->title) ?></h2>
            <p class="penumbra-card-meta"><?= $e($show->title) ?> &middot; Chapter 7 &middot; <?= $e($track->duration) ?></p>
            <?php if ($track->firstLyric() !== ''): ?>
              <blockquote class="penumbra-quote">&ldquo;<?= $e($track->firstLyric()) ?>&rdquo;</blockquote>
            <?php endif; ?>
            <div class="penumbra-story"><?= $track->storyHtml ?></div>
            <wa-button variant="brand" href="<?= $e($show->domeUrl) ?>?chapter=7">
              <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
              Watch chapter 7 in the dome
            </wa-button>
          </div>
        </wa-card>
      <?php endif; ?>
    <?php endforeach; ?>
  </section>

  <section class="content-section" aria-labelledby="science-title">
    <h2 id="science-title" class="section-title"><wa-icon name="sun" aria-hidden="true"></wa-icon> What is a penumbra?</h2>
    <p>Every shadow cast by a big round object, like a planet or a moon, has two parts. The <strong>umbra</strong> is the dark center, where the sunlight is completely blocked. The <strong>penumbra</strong> is the soft outer ring, where only part of the sun is hidden and the light fades gently instead of switching off.</p>
    <p>During a partial solar eclipse here on Earth, you are standing in the Moon's penumbra. During a penumbral lunar eclipse, the Moon slides through the edge of Earth's shadow and dims so subtly that many people never notice.</p>
    <p><a href="/star-guide#penumbra">More in the Star Guide</a></p>
  </section>
</article>
