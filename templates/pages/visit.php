<?php
/**
 * ============================================================================
 * templates/pages/visit.php  (Inside the Story Dome — Fictional Venue Tour)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     An online tour of the fictional Engine Room Records Planetarium from the
 *     story world of The Stardust Engine. Because Blacksburg, Virginia and
 *     Industrial Park Road are real-world locations, this page states clearly
 *     right at the top (never buried in the footer alone!) that the building
 *     and dome exist only inside our fictional story universe and are
 *     experienced online right here and in The Listening Room.
 *
 *   What draws the seating chart?
 *     `Planetarium\SeatingChart::svg()` builds the circular floor plan on the
 *     server using basic trigonometry (`cos()` and `sin()`). Every detail in
 *     the drawing is ALSO written in the plain-text legend list beside it, so
 *     nobody has to rely on the picture alone.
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
    <wa-breadcrumb-item>Inside the Story Dome</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="compass" aria-hidden="true"></wa-icon> Fictional Story Venue &middot; Online Tour</p>
    <h1>Inside the Story Dome</h1>
    <p class="content-lede">In the fictional world of <em>The Stardust Engine</em>, the band built a copper-domed theater so everyone could experience the Twin Moons double feature together. There is no physical building in Blacksburg to travel to &mdash; the entire dome theater plays online right here and in The Listening Room.</p>
  </header>

  <wa-callout variant="brand" class="visit-online">
    <wa-icon slot="icon" name="book-open" aria-hidden="true"></wa-icon>
    <strong>A fictional setting you can watch from anywhere.</strong> While Blacksburg, Virginia and Industrial Park Road exist in real life, the Engine Room Records headquarters and its copper-domed Planetarium are purely fictional places from our story universe. Take your seat online any time: <a href="/dome/sanctuary-zero-g">watch Show 1 here</a> or <a href="https://music.raggiesoft.com/story-cinema">open Story Cinema™ in The Listening Room</a>.
  </wa-callout>

  <section class="content-section visit-where" aria-labelledby="where-title">
    <div>
      <h2 id="where-title" class="section-title"><wa-icon name="planet-ringed" aria-hidden="true"></wa-icon> Where the dome sits in the story</h2>
      <p>In the novels and album lore of <em>The Stardust Engine</em>, the Planetarium crowns the soundstage wing of the band's imagined Engine Room Records headquarters on Industrial Park Road in Blacksburg, tucked beside a fictional limestone quarry hillside. In the story timeline, its copper dome and lit canopy first welcomed guests on October 10, 2003 &mdash; the day both Twin Moons albums premiered.</p>
      <p>Because lead guitarist Ryan O'Connell uses a manual wheelchair and lead vocalist Cassidy O'Connell uses his rear push-handles as a rolling support, the band's story headquarters was imagined from the first sketch with level entryways and wide, step-free paths straight into the circular theater.</p>
    </div>
    <img src="<?= $e(PL_IMAGE_BASE) ?>/fortress-exterior-twilight.jpg" alt="Story illustration of the fictional Engine Room Records building at dusk, showing guests, including a visitor using a wheelchair, approaching the lit planetarium canopy beneath the copper dome." width="1344" height="756" loading="lazy">
  </section>

  <section class="content-section" aria-labelledby="seating-title">
    <h2 id="seating-title" class="section-title"><wa-icon name="loveseat" aria-hidden="true"></wa-icon> Floor plan of the fictional dome</h2>
    <div class="visit-seating">
      <div class="visit-chart">
        <?= SeatingChart::svg() ?>
      </div>
      <div class="visit-legend">
        <ul class="legend-list">
          <li><span class="legend-swatch legend-swatch--seat" aria-hidden="true"></span> Reclining theater seats arranged in four curved rows</li>
          <li><span class="legend-swatch legend-swatch--wheelchair" aria-hidden="true"></span> Front-row wheelchair spaces closest to the level vestibule</li>
          <li><span class="legend-swatch legend-swatch--companion" aria-hidden="true"></span> A companion seat right beside every wheelchair space</li>
          <li><span class="legend-swatch legend-swatch--projector" aria-hidden="true"></span> The brass star projector at the center of the room</li>
          <li><span class="legend-swatch legend-swatch--gallery" aria-hidden="true"></span> The tiered wooden choral gallery along the back wall</li>
        </ul>
        <p>In the story's sixty-foot dome, every seat reclines toward the same overhead sky so the band, choir, and audience share one horizon together.</p>
      </div>
    </div>
  </section>

  <section class="content-section" aria-labelledby="access-title">
    <h2 id="access-title" class="section-title"><wa-icon name="universal-access" aria-hidden="true"></wa-icon> Story design, brought to your screen</h2>
    <p>Every comfort detail the band imagined for their fictional Blacksburg dome is built directly into this online theater so you can tailor the screening at home.</p>
    <div class="feature-grid">
      <div class="feature">
        <wa-icon name="closed-captioning" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Lyrics overhead on every song</h3>
        <p>Every chapter projects synchronized words across the dome as they are sung, with an optional switch for spoken screen-reader announcements.</p>
      </div>
      <div class="feature">
        <wa-icon name="lightbulb" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Comfort house-lights switch</h3>
        <p>Turn on "Keep the house lights partly up" in the Dome Theater whenever you prefer a softly lit room instead of full darkness.</p>
      </div>
      <div class="feature">
        <wa-icon name="eye" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Calm motion, zero strobing</h3>
        <p>Story Cinema™ camera movements glide gently without flashing lights, and automatically hold still when your device asks for reduced motion.</p>
      </div>
      <div class="feature">
        <wa-icon name="headphones" family="duotone" aria-hidden="true"></wa-icon>
        <h3>Watch here or in The Listening Room</h3>
        <p>Both Work-in-Progress Story Cinema™ features play in the Dome Theater here and inside The Listening Room's widescreen stage.</p>
      </div>
    </div>
  </section>

  <section class="content-section" aria-labelledby="tips-title">
    <h2 id="tips-title" class="section-title"><wa-icon name="moon-stars" aria-hidden="true"></wa-icon> Enjoying the double feature at home</h2>
    <ul class="tips-list">
      <li><wa-icon name="circle-play" aria-hidden="true"></wa-icon> Watch Show 1 (<em>Sanctuary [Zero-G]</em>) before Show 2 (<em>Mile Marker 98</em>) &mdash; the distress call at the end of Show 1 leads directly into Show 2's opening orbit.</li>
      <li><wa-icon name="film" aria-hidden="true"></wa-icon> Both shows are currently playing as a <strong>Story Cinema™ Work in Progress</strong>: finished widescreen chapters project inside the dome today, while chapters still in production display our animated Dome Theater projector preview.</li>
      <li><wa-icon name="telescope" aria-hidden="true"></wa-icon> Curious about what is actually overhead tonight? Visit <a href="/tonight">Tonight's Sky</a> for real-time moon phase and twilight calculations.</li>
      <li><wa-icon name="microphone-lines" aria-hidden="true"></wa-icon> Stay through the final piano notes of chapter ten for the Planetarium Narrator's curtain call as the virtual house lights warm back up.</li>
    </ul>
  </section>
</article>
