<?php
/**
 * ============================================================================
 * templates/pages/visit.php  (Plan Your Visit — Getting There & Getting In)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The Planetarium's visitor information, told from inside the story:
 *     where the dome is, how the seating works, and the accessibility and
 *     comfort features built in from day one. (The building and its people
 *     are fictional; the footer says so on every page.)
 *
 *   What draws the seating chart?
 *     `Planetarium\SeatingChart::svg()` builds the chart on the server using
 *     a little trigonometry. Every fact in the drawing is ALSO written in the
 *     legend list beside it, so nobody has to rely on the picture alone.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\SeatingChart;
use Planetarium\View;

$e = View::e(...);
?>
<article class="content-page">
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item>Plan Your Visit</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="ticket" aria-hidden="true"></wa-icon> Your Visit</p>
    <h1>Plan Your Visit</h1>
    <p class="content-lede">Everyone is welcome under the dome. Here's how to find us, where to sit, and how we make every show comfortable.</p>
  </header>

  <wa-callout variant="brand" class="visit-online">
    <wa-icon slot="icon" name="circle-play" aria-hidden="true"></wa-icon>
    <strong>The Dome Theater is open right here, any time.</strong> Both shows play in full on this website, with lyrics on the dome and comfort settings built in. <a href="/dome/sanctuary-zero-g">Take your seat for Show 1</a>.
  </wa-callout>

  <section class="content-section visit-where" aria-labelledby="where-title">
    <div>
      <h2 id="where-title" class="section-title"><wa-icon name="location-dot" aria-hidden="true"></wa-icon> Finding the dome</h2>
      <p>The Planetarium is part of the Engine Room Records building on Industrial Park Road in Blacksburg, Virginia, tucked against the wooded quarry hillside. Look for the copper dome rising above the brick and stone, and the lit canopy marked <em>Engine Room Records Planetarium</em>.</p>
      <p>The entrance is step-free from the parking lot, through a level vestibule straight into the theater.</p>
    </div>
    <img src="<?= $e(PL_IMAGE_BASE) ?>/fortress-exterior-twilight.jpg" alt="Visitors, including a guest using a wheelchair, crossing the parking lot toward the lit planetarium canopy of the Engine Room Records building at dusk." width="1344" height="756" loading="lazy">
  </section>

  <section class="content-section" aria-labelledby="seating-title">
    <h2 id="seating-title" class="section-title"><wa-icon name="loveseat" aria-hidden="true"></wa-icon> Seating under the dome</h2>
    <div class="visit-seating">
      <div class="visit-chart">
        <?= SeatingChart::svg() ?>
      </div>
      <div class="visit-legend">
        <ul class="legend-list">
          <li><span class="legend-swatch legend-swatch--seat" aria-hidden="true"></span> Reclining theater seats in four curved rows</li>
          <li><span class="legend-swatch legend-swatch--wheelchair" aria-hidden="true"></span> Wheelchair spaces in the front row, closest to the entrance</li>
          <li><span class="legend-swatch legend-swatch--companion" aria-hidden="true"></span> A companion seat beside every wheelchair space</li>
          <li><span class="legend-swatch legend-swatch--projector" aria-hidden="true"></span> The star projector at the center of the dome</li>
          <li><span class="legend-swatch legend-swatch--gallery" aria-hidden="true"></span> The choral gallery along the back wall</li>
        </ul>
        <p>Every seat looks up at the full dome, so there's no bad seat in the house. The front row gives the easiest way in and out.</p>
      </div>
    </div>
  </section>

  <section class="content-section" aria-labelledby="access-title">
    <h2 id="access-title" class="section-title"><wa-icon name="universal-access" aria-hidden="true"></wa-icon> Built for everyone</h2>
    <p>The Stardust Engine designed this dome to work for everyone in the band and in the audience. Accessibility was planned from the first blueprint, not added later.</p>
    <div class="feature-grid">
      <div class="feature">
        <wa-icon name="wheelchair-move" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Step-free from curb to seat</h3>
        <p>Level paths, a zero-step entrance and front-row wheelchair spaces with companion seating.</p>
      </div>
      <div class="feature">
        <wa-icon name="closed-captioning" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Lyrics on the dome</h3>
        <p>Every song's words appear overhead as they're sung, for every show.</p>
      </div>
      <div class="feature">
        <wa-icon name="lightbulb" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Comfort showings</h3>
        <p>The house lights stay partly up, the sound is a little softer, and you're free to move, stim or step out at any time.</p>
      </div>
      <div class="feature">
        <wa-icon name="ear-listen" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Assistive listening</h3>
        <p>Headsets that send the show's sound straight to your ears, free at the door.</p>
      </div>
    </div>
    <p class="sky-small">On this website, the Dome Theater's "Keep the house lights partly up" switch recreates a comfort showing at home.</p>
  </section>

  <section class="content-section" aria-labelledby="tips-title">
    <h2 id="tips-title" class="section-title"><wa-icon name="clipboard-list-check" aria-hidden="true"></wa-icon> Before the lights go down</h2>
    <ul class="tips-list">
      <li><wa-icon name="clock" aria-hidden="true"></wa-icon> Arrive about ten minutes early so your eyes can settle before the dome goes dark.</li>
      <li><wa-icon name="mobile-notch" aria-hidden="true"></wa-icon> Please silence your phone. Even a dim screen glows brightly under a dark dome.</li>
      <li><wa-icon name="moon-stars" aria-hidden="true"></wa-icon> Seeing both shows? Watch Show 1 first. The end of Sanctuary (Zero-G) leads straight into Mile Marker 98.</li>
      <li><wa-icon name="bag-shopping" aria-hidden="true"></wa-icon> And when the house lights come back up, don't forget your personal belongings.</li>
    </ul>
  </section>
</article>
