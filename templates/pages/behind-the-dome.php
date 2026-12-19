<?php
/**
 * ============================================================================
 * templates/pages/behind-the-dome.php  (How the Planetarium Came to Be)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The in-universe story of the Engine Room Records Planetarium: the
 *     building it lives in, the copper dome, the star projector at the
 *     center of the room, and the choral gallery around the back wall. It
 *     ends with links to the band's other homes across the RaggieSoft network.
 *
 *   Images used:
 *     All artwork comes from the Planetarium's set references, cropped into
 *     web-sized images and served from `assets.raggiesoft.com`.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\View;

$e = View::e(...);
?>
<article class="content-page">
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item>Behind the Dome</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="planet-ringed" aria-hidden="true"></wa-icon> Inside the Story &middot; Fictional Architecture</p>
    <h1>Behind the Dome</h1>
    <p class="content-lede">In the fictional story world of <em>The Stardust Engine</em>, the band imagined a copper-domed planetarium for a pair of albums that were always meant to be seen as well as heard.</p>
  </header>

  <section class="story-block" aria-labelledby="building-title">
    <img src="<?= $e(PL_IMAGE_BASE) ?>/fortress-exterior-twilight.jpg" alt="Story illustration of the fictional Engine Room Records building at dusk, its copper dome glowing above two stories of brick and gray stone, backed by a wooded quarry cliff." width="1344" height="756" loading="lazy">
    <div>
      <h2 id="building-title" class="section-title"><wa-icon name="building" aria-hidden="true"></wa-icon> A dome on the roof (in the story)</h2>
      <p>In our story universe, the Planetarium crowns the soundstage wing of the band's fictional Engine Room Records headquarters on Industrial Park Road in Blacksburg, imagined beside an old limestone quarry hillside. Its copper dome rises above brick and stone, with a zero-step vestibule leading straight into the circular theater.</p>
      <p>Within the story timeline, the dome opened on October 10, 2003 &mdash; the same day The Stardust Engine released both Twin Moons albums &mdash; while the rest of their fictional studio complex was still taking shape around it. Today, the entire dome lives online right here and in The Listening Room.</p>
    </div>
  </section>

  <section class="story-block story-block--flip" aria-labelledby="projector-title">
    <img src="<?= $e(PL_IMAGE_BASE) ?>/dome-penumbra.jpg" alt="The dome theater with the lights down: a ringed planet in eclipse projected overhead, and a tall brass star projector in the middle of the circular seating." width="625" height="298" loading="lazy">
    <div>
      <h2 id="projector-title" class="section-title"><wa-icon name="projector" aria-hidden="true"></wa-icon> The star projector</h2>
      <p>At the center of the room stands the star projector, a tall brass instrument with two glowing globes that paint thousands of points of light across the dome. Every seat is arranged in curved rows around it, so the whole audience shares the same sky.</p>
      <p>For the Twin Moons shows it does more than stars: tidal-locked moons, a ring of drifting ice, a spinning station, and, at chapter seven, the long quiet shadow of the Penumbra.</p>
    </div>
  </section>

  <section class="story-block" aria-labelledby="gallery-title">
    <img src="<?= $e(PL_IMAGE_BASE) ?>/choral-gallery.jpg" alt="The choral gallery: tiered wooden risers with brass handrails and rows of music stands, lit by a soft blue glow beneath the dome's edge." width="419" height="298" loading="lazy">
    <div>
      <h2 id="gallery-title" class="section-title"><wa-icon name="music" aria-hidden="true"></wa-icon> The choral gallery</h2>
      <p>Wrapped around the back wall is a tiered wooden gallery with room for a full choir. In the last chapter of Sanctuary (Zero-G), a theater company of voices fills the gallery and sings beneath the stars, just before the music settles down to solo piano and the house lights return.</p>
    </div>
  </section>

  <section class="story-block story-block--flip" aria-labelledby="access-title">
    <img src="<?= $e(PL_IMAGE_BASE) ?>/dome-house-lights-up.jpg" alt="The dome with the house lights up, showing wheelchair spaces marked in the front row nearest the star projector." width="625" height="273" loading="lazy">
    <div>
      <h2 id="access-title" class="section-title"><wa-icon name="universal-access" aria-hidden="true"></wa-icon> Every seat, every guest</h2>
      <p>The band builds everything to work for everyone, including themselves. The front row holds wheelchair spaces beside companion seats, the aisles are wide and level, and lyrics appear on the dome for every song.</p>
      <p><a href="/visit">Explore the fictional dome floor plan</a></p>
    </div>
  </section>

  <section class="content-section" aria-labelledby="more-title">
    <h2 id="more-title" class="section-title"><wa-icon name="satellite" aria-hidden="true"></wa-icon> More from the band</h2>
    <div class="explore-grid">
      <a class="explore-card" href="https://stardust.raggiesoft.com">
        <wa-icon name="rocket-launch" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">The Stardust Engine</span>
        <span class="explore-text">The band's story, members and full discography.</span>
      </a>
      <a class="explore-card" href="https://music.raggiesoft.com/the-stardust-engine">
        <wa-icon name="headphones" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">The Listening Room</span>
        <span class="explore-text">Every album, with lyrics and liner notes.</span>
      </a>
      <a class="explore-card" href="https://engineroom.raggiesoft.com">
        <wa-icon name="record-vinyl" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">Engine Room Records</span>
        <span class="explore-text">The record label behind all of the music.</span>
      </a>
    </div>
  </section>
</article>
