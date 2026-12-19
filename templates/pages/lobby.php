<?php
/**
 * ============================================================================
 * templates/pages/lobby.php  (Home Page — "The Lobby")
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The front lobby of the Engine Room Records Planetarium. Visitors arrive
 *     under a twilight photo of the copper dome, see the marquee for tonight's
 *     double feature, and pick up a "ticket" for Show 1 or Show 2.
 *
 *   Inputs:
 *     `$shows` — both `Planetarium\Show` objects, in watching order.
 *
 *   Web Awesome components used:
 *     `<wa-button>` (styled links/buttons), `<wa-badge>` (small labels),
 *     `<wa-icon>` (Font Awesome Pro icons), `<wa-callout>` (a highlighted note).
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\View;

/** @var list<Planetarium\Show> $shows */
$e = View::e(...);
?>
<!-- HERO: the building at twilight with the marquee text laid over it. -->
<section class="lobby-hero" aria-labelledby="lobby-title">
  <img class="lobby-hero-img"
       src="<?= $e(PL_IMAGE_BASE) ?>/fortress-exterior-twilight.jpg"
       alt="The Engine Room Records building at dusk: two stories of brick and gray stone, a glowing copper dome on top, and a lit entrance canopy marked Engine Room Records Planetarium, with a wooded quarry cliff behind it."
       width="1344" height="756" fetchpriority="high">
  <div class="lobby-hero-shade" aria-hidden="true"></div>
  <div class="lobby-hero-copy">
    <p class="lobby-eyebrow"><wa-icon name="stars" aria-hidden="true"></wa-icon> Now Showing Online &middot; Story Cinema™ Work in Progress</p>
    <h1 id="lobby-title">The Twin Moons Double Feature</h1>
    <p class="lobby-lede">Step inside the fictional dome theater from the story world of <em>The Stardust Engine</em>. Watch both full-dome shows in order &mdash; first drifting through Cassidy's weightless orbit, then riding with Ryan on the long road home.</p>
    <div class="lobby-actions">
      <wa-button variant="brand" size="large" href="/dome/sanctuary-zero-g">
        <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
        Begin with Show 1
      </wa-button>
      <wa-button appearance="outlined" size="large" href="/visit" class="lobby-secondary">
        <wa-icon slot="start" name="compass" aria-hidden="true"></wa-icon>
        Inside the story dome
      </wa-button>
    </div>
  </div>
</section>

<!-- MARQUEE: the two shows as ticket stubs. -->
<section id="now-showing" class="lobby-section" aria-labelledby="now-showing-title">
  <div class="lobby-wrap">
    <h2 id="now-showing-title" class="section-title"><wa-icon name="film" aria-hidden="true"></wa-icon> Tonight in the Online Dome</h2>
    <p class="section-lede">Each show runs about 55 minutes and plays all ten chapters straight through with synchronized lyrics overhead. Both features are currently screening as a <strong>Story Cinema™ Work in Progress</strong> &mdash; projecting completed widescreen scenes alongside our live Dome Theater orbital preview for chapters still being built.</p>

    <div class="ticket-grid">
      <?php foreach ($shows as $show): ?>
        <article class="ticket" aria-labelledby="ticket-<?= $e($show->id->value) ?>">
          <div class="ticket-art">
            <img src="<?= $e($show->artwork) ?>" alt="Album cover for <?= $e($show->title) ?>" width="600" height="600" loading="lazy">
          </div>
          <div class="ticket-body">
            <div class="ticket-badges">
              <wa-badge variant="brand"><?= $e($show->showLabel) ?></wa-badge>
              <wa-badge variant="warning" appearance="outlined">Story Cinema™ &middot; Work in Progress</wa-badge>
              <wa-badge variant="neutral" appearance="outlined"><?= $e($show->watchNote) ?></wa-badge>
              <wa-badge variant="neutral" appearance="outlined"><?= $e($show->moon) ?></wa-badge>
            </div>
            <h3 id="ticket-<?= $e($show->id->value) ?>" class="ticket-title"><?= $e($show->title) ?></h3>
            <p class="ticket-tagline"><?= $e($show->tagline) ?></p>
            <dl class="ticket-facts">
              <div><dt>Voice</dt><dd><?= $e($show->voice) ?></dd></div>
              <div><dt>Running time</dt><dd><?= $e($show->runtimeLabel) ?></dd></div>
              <div><dt>Chapters</dt><dd><?= count($show->tracks) ?></dd></div>
            </dl>
            <div class="ticket-actions">
              <wa-button variant="brand" href="<?= $e($show->domeUrl) ?>">
                <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
                Take your seat
              </wa-button>
              <wa-button appearance="plain" href="<?= $e($show->url) ?>">
                Read the program
                <wa-icon slot="end" name="arrow-right" aria-hidden="true"></wa-icon>
              </wa-button>
            </div>
          </div>
          <div class="ticket-stub" aria-hidden="true">
            <span>ADMIT ONE</span>
            <span><?= $e(strtoupper($show->showLabel)) ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW A DOUBLE FEATURE WORKS -->
<section class="lobby-section lobby-section--alt" aria-labelledby="how-title">
  <div class="lobby-wrap lobby-how">
    <div>
      <h2 id="how-title" class="section-title"><wa-icon name="moon-stars" aria-hidden="true"></wa-icon> Two moons, one story</h2>
      <p>In 2003, The Stardust Engine released two albums on the same day. <em>Sanctuary (Zero-G)</em> is Cassidy's calm, floating orbit. <em>Mile Marker 98</em> is Ryan's heavier journey, the night of the 1990 crash retold as a rescue among the stars.</p>
      <p>The two orbits cross twice. At chapter seven both shows pass through the same silent shadow behind the planet. At the very end of Show 1, a distress call from Ryan's orbit reaches Cassidy's console. That's why we recommend watching Show 1 first.</p>
      <wa-button appearance="outlined" href="/penumbra">
        <wa-icon slot="start" name="circle-half-stroke" aria-hidden="true"></wa-icon>
        See where the orbits cross
      </wa-button>
    </div>
    <figure class="lobby-figure">
      <img src="<?= $e(PL_IMAGE_BASE) ?>/dome-house-lights-up.jpg" alt="Inside the dome with the house lights up: rings of red theater seats around a brass star projector, with wheelchair spaces in the front row." width="625" height="273" loading="lazy">
      <figcaption>The dome with the house lights up, just before showtime.</figcaption>
    </figure>
  </div>
</section>

<!-- EXPLORE -->
<section class="lobby-section" aria-labelledby="explore-title">
  <div class="lobby-wrap">
    <h2 id="explore-title" class="section-title"><wa-icon name="telescope" aria-hidden="true"></wa-icon> While you're here</h2>
    <div class="explore-grid">
      <a class="explore-card" href="/tonight">
        <wa-icon name="moon-over-sun" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">Tonight's Sky</span>
        <span class="explore-text">The real Moon over Blacksburg tonight, plus when the stars come out.</span>
      </a>
      <a class="explore-card" href="/star-guide">
        <wa-icon name="stars" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">Star Guide</span>
        <span class="explore-text">Tidal locks, the Roche limit and more: the space science in the songs.</span>
      </a>
      <a class="explore-card" href="/visit">
        <wa-icon name="compass" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">Inside the Story Dome</span>
        <span class="explore-text">Tour the fictional dome's floor plan, front-row wheelchair bays and comfort design.</span>
      </a>
      <a class="explore-card" href="/behind-the-dome">
        <wa-icon name="planet-ringed" family="duotone" aria-hidden="true"></wa-icon>
        <span class="explore-title">Behind the Dome</span>
        <span class="explore-text">The copper dome, the star projector and the choral gallery.</span>
      </a>
    </div>
  </div>
</section>
