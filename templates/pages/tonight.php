<?php
/**
 * ============================================================================
 * templates/pages/tonight.php  (Tonight's Sky over Blacksburg — Live Data)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The one page on the site that is about the REAL sky. Every time it is
 *     opened, the server calculates tonight's actual Moon phase and twilight
 *     times for Blacksburg, Virginia (see `app/SkyTonight.php`), draws the
 *     Moon as a picture, lists bright constellations for this month, and
 *     suggests a dome chapter that matches tonight's Moon.
 *
 *   Inputs:
 *     `$sky`     — a `Planetarium\SkyTonight` report for right now.
 *     `$catalog` — used to look up the suggested chapter.
 *
 *   Why `<time datetime="...">`?
 *     The `<time>` element wraps human-friendly times ("5:04 PM") while its
 *     `datetime` attribute holds a precise machine-readable version
 *     (ISO 8601), which helps search engines, translators and assistive tech.
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\View;

/** @var Planetarium\SkyTonight $sky */
/** @var Planetarium\Catalog $catalog */
$e = View::e(...);

/**
 * Prints a `<time>` tag for an event, or "Not tonight" if it doesn't happen.
 * A "closure" (an unnamed function stored in a variable) keeps this helper
 * private to this template.
 */
$timeTag = static function (?DateTimeImmutable $when) use ($e): string {
    if ($when === null) {
        return '<span>Not tonight</span>';
    }
    return '<time datetime="' . $e($when->format(DATE_ATOM)) . '">' . $e($when->format('g:i A')) . '</time>';
};

$suggestShow = $catalog->show($sky->suggestion['show']);
$suggestTrack = $suggestShow->chapter($sky->suggestion['chapter']);
$percent = (int) round($sky->illumination * 100);
?>
<article class="content-page">
  <wa-breadcrumb class="page-breadcrumb" aria-label="Breadcrumb">
    <wa-breadcrumb-item href="/">Lobby</wa-breadcrumb-item>
    <wa-breadcrumb-item>Tonight's Sky</wa-breadcrumb-item>
  </wa-breadcrumb>

  <header class="content-header">
    <p class="content-eyebrow"><wa-icon name="telescope" aria-hidden="true"></wa-icon> Live from Blacksburg, Virginia</p>
    <h1>Tonight's Sky</h1>
    <p class="content-lede">The real sky calculated for <time datetime="<?= $e($sky->now->format('Y-m-d')) ?>"><?= $e($sky->now->format('l, F j, Y')) ?></time> over Blacksburg, Virginia (the band's hometown in our story). Wherever you're watching from tonight, step outside after the show and look up.</p>
  </header>

  <section class="sky-moon" aria-labelledby="moon-title">
    <div class="sky-moon-art">
      <?= $sky->moonSvg(220) ?>
    </div>
    <div class="sky-moon-info">
      <h2 id="moon-title" class="sky-phase"><?= $e($sky->phaseName) ?></h2>
      <p class="sky-illum"><strong><?= $percent ?>%</strong> of the Moon's face is lit &middot; <?= $e(number_format($sky->ageDays, 1)) ?> days since the new moon &middot; <?= $sky->waxing ? 'growing each night' : 'shrinking each night' ?></p>
      <p><?= $e($sky->whenToLook) ?></p>
      <dl class="sky-dates">
        <div><dt><wa-icon name="circle" aria-hidden="true"></wa-icon> Next full moon</dt><dd><time datetime="<?= $e($sky->nextFull->format('Y-m-d')) ?>"><?= $e($sky->nextFull->format('l, F j')) ?></time></dd></div>
        <div><dt><wa-icon name="circle" variant="regular" aria-hidden="true"></wa-icon> Next new moon</dt><dd><time datetime="<?= $e($sky->nextNew->format('Y-m-d')) ?>"><?= $e($sky->nextNew->format('l, F j')) ?></time></dd></div>
      </dl>
    </div>
  </section>

  <section class="content-section" aria-labelledby="twilight-title">
    <h2 id="twilight-title" class="section-title"><wa-icon name="sunset" aria-hidden="true"></wa-icon> When the stars come out</h2>
    <p>After sunset the sky darkens in three stages called twilights. Each one is named for what you can see when it ends.</p>
    <ol class="twilight-steps">
      <li>
        <span class="tw-time"><?= $timeTag($sky->sun['sunset']) ?></span>
        <span class="tw-name">Sunset</span>
        <span class="tw-desc">The top of the Sun slips below the horizon.</span>
      </li>
      <li>
        <span class="tw-time"><?= $timeTag($sky->sun['civilDusk']) ?></span>
        <span class="tw-name">End of civil twilight</span>
        <span class="tw-desc">Streetlights are on and the brightest planets and stars appear.</span>
      </li>
      <li>
        <span class="tw-time"><?= $timeTag($sky->sun['nauticalDusk']) ?></span>
        <span class="tw-name">End of nautical twilight</span>
        <span class="tw-desc">The horizon fades away and most familiar constellations are visible.</span>
      </li>
      <li>
        <span class="tw-time"><?= $timeTag($sky->sun['astronomicalDusk']) ?></span>
        <span class="tw-name">Full darkness</span>
        <span class="tw-desc">The sky is as dark as it gets. Away from town lights, look for the Milky Way.</span>
      </li>
    </ol>
    <p class="sky-small">Sunrise tomorrow: <?= $timeTag($sky->sun['sunrise']) ?>. All times are Eastern Time.</p>
  </section>

  <section class="content-section" aria-labelledby="look-title">
    <h2 id="look-title" class="section-title"><wa-icon name="stars" aria-hidden="true"></wa-icon> Look for these this month</h2>
    <ul class="sky-list">
      <?php foreach ($sky->constellations as $item): ?>
        <li><wa-icon name="star" aria-hidden="true"></wa-icon> <?= $e($item) ?></li>
      <?php endforeach; ?>
    </ul>
    <p class="sky-small">Best seen around 9 PM. Give your eyes 15 to 20 minutes away from screens and bright lights to fully adjust to the dark.</p>
  </section>

  <?php if ($suggestTrack): ?>
    <section class="sky-suggest" aria-labelledby="suggest-title">
      <img src="<?= $e($suggestShow->artwork) ?>" alt="" width="120" height="120" loading="lazy">
      <div>
        <h2 id="suggest-title" class="sky-suggest-title">Tonight's chapter: <?= $e($suggestTrack->title) ?></h2>
        <p class="sky-suggest-meta"><?= $e($suggestShow->showLabel) ?>, <?= $e($suggestShow->title) ?> &middot; Chapter <?= $suggestTrack->number ?></p>
        <p><?= $e($sky->suggestion['why']) ?></p>
        <wa-button variant="brand" href="<?= $e($suggestShow->domeUrl) ?>?chapter=<?= $suggestTrack->number ?>">
          <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
          Play it in the dome
        </wa-button>
      </div>
    </section>
  <?php endif; ?>

  <p class="sky-small sky-method">Moon phases are calculated from the average length of the lunar cycle and may be off by a few hours. Sun and twilight times use Blacksburg's coordinates (37.23° N, 80.41° W).</p>
</article>
