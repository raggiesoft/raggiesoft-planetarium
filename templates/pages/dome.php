<?php
/**
 * ============================================================================
 * templates/pages/dome.php  (The Dome Theater — Watch a Show)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     The heart of the Planetarium. Visitors "take a seat", the house lights
 *     fade down, and all ten chapters of the show play in order while:
 *       • the dome overhead shows a scene for each chapter (drawn with CSS),
 *       • the lyrics appear on the dome in time with the music,
 *       • the Planetarium Narrator's caption explains the real science.
 *     When the last chapter ends, the house lights come back up with the
 *     narrator's farewell and (after Show 1) an invitation to Show 2.
 *
 *   How do PHP and JavaScript share the work?
 *     PHP (this file) builds the whole page on the server: the stage, the
 *     controls, the chapter list, and a JSON data block (`#dome-data`) with
 *     every chapter's audio link, scene, caption, and timed lyric lines.
 *     Then `public/js/dome-theater.js` runs in the browser, reads that data,
 *     and brings the controls to life. If JavaScript is unavailable, the
 *     `<noscript>` section still offers a plain audio player per chapter.
 *
 *   Inputs:
 *     `$show`         — the `Planetarium\Show` being played.
 *     `$startChapter` — which chapter to begin with (from `?chapter=N`).
 *     `$scenes`       — chapter-by-chapter scenes & captions (DomeScenes).
 *     `$next`         — the next show in the double feature (or `null`).
 * ============================================================================
 */

declare(strict_types=1);

use Planetarium\DomeScenes;
use Planetarium\View;

/** @var Planetarium\Show $show */
/** @var int $startChapter */
/** @var array<int, array{kind: string, caption: string}> $scenes */
/** @var Planetarium\Show|null $next */
$e = View::e(...);

// Package everything the browser script needs into one array. It is printed
// below as JSON inside `<script type="application/json">`, which browsers
// never execute — it is pure data, so the security policy allows it.
$domeData = [
    'show' => $show->id->value,
    'title' => $show->title,
    'startChapter' => $startChapter,
    'welcome' => DomeScenes::WELCOME,
    'farewell' => DomeScenes::farewell($show->id),
    'nextShow' => $next ? ['title' => $next->title, 'url' => $next->domeUrl, 'label' => $next->showLabel] : null,
    'artwork' => $show->artwork,
    'chapters' => array_map(static fn ($t) => [
        'number' => $t->number,
        'title' => $t->title,
        'duration' => $t->seconds,
        'audio' => $t->audioUrl,
        'audioHq' => $t->hqAudioUrl,
        'scene' => $scenes[$t->number]['kind'] ?? 'deep-field',
        'caption' => $scenes[$t->number]['caption'] ?? '',
        'cues' => $t->cues,
        'cinemaScenes' => DomeScenes::scenesForChapter($show->id, $t),
    ], $show->tracks),
];
$firstScene = $scenes[$startChapter]['kind'] ?? 'deep-field';
$listeningRoomFeatureUrl = 'https://music.raggiesoft.com/playlists/planetarium-' . $show->id->value;
?>
<section class="dome" data-dome aria-labelledby="dome-title">
  <header class="dome-heading">
    <div>
      <p class="dome-eyebrow">
        <span><wa-icon name="circle-play" aria-hidden="true"></wa-icon> The Dome Theater &middot; <?= $e($show->showLabel) ?></span>
        <wa-badge variant="warning" appearance="outlined">Story Cinema™ &middot; Work in Progress</wa-badge>
      </p>
      <h1 id="dome-title" class="dome-title"><?= $e($show->title) ?></h1>
    </div>
    <div class="dome-heading-actions">
      <wa-button appearance="outlined" size="small" href="<?= $e($listeningRoomFeatureUrl) ?>">
        <wa-icon slot="start" name="headphones" aria-hidden="true"></wa-icon>
        Open in The Listening Room
      </wa-button>
      <wa-button appearance="plain" size="small" href="<?= $e($show->url) ?>">
        <wa-icon slot="start" name="book-open" aria-hidden="true"></wa-icon>
        Read the program
      </wa-button>
    </div>
  </header>

  <!-- THE STAGE: the round "dome" where scenes, lyrics and house lights live. -->
  <div class="dome-stage" data-dome-stage data-lights="up" data-scene="<?= $e($firstScene) ?>" data-state="welcome">
    <div class="dome-sky" aria-hidden="true"></div>
    <div class="dome-scene" aria-hidden="true">
      <div class="scene-glow"></div>
      <div class="scene-planet"><div class="scene-planet-shadow"></div></div>
      <div class="scene-ring"></div>
      <div class="scene-orbit"><div class="scene-moon"></div></div>
      <div class="scene-extra"></div>
    </div>
    <!-- Layer 2b: Story Cinema™ widescreen projection (double-buffered for
         smooth dissolves + gentle GPU Ken Burns motion, still under reduced motion). -->
    <div class="dome-cinema" data-dome-cinema aria-hidden="true">
      <img class="dome-cinema-img" data-dome-cinema-a alt="">
      <img class="dome-cinema-img" data-dome-cinema-b alt="">
      <div class="dome-cinema-shade"></div>
    </div>
    <div class="dome-house-lights" aria-hidden="true"></div>

    <div class="dome-overlay">
      <!-- 1. Before the show: the narrator's welcome and the Begin button. -->
      <div class="dome-panel dome-panel--welcome" data-panel="welcome">
        <p class="dome-narrator"><wa-icon name="microphone-lines" aria-hidden="true"></wa-icon> The Planetarium Narrator</p>
        <p class="dome-welcome-text"><?= $e(DomeScenes::WELCOME) ?></p>
        <wa-button variant="brand" size="large" data-dome-begin>
          <wa-icon slot="start" name="lightbulb" variant="regular" aria-hidden="true"></wa-icon>
          Dim the lights &amp; begin<?= $startChapter > 1 ? ' at chapter ' . $startChapter : '' ?>
        </wa-button>
        <p class="dome-small">About <?= $e($show->runtimeLabel) ?> &middot; 10 chapters &middot; Sound on</p>
      </div>

      <!-- 2. During the show: chapter label, WIP/Dome status pill, and current lyric line. -->
      <div class="dome-panel dome-panel--playing" data-panel="playing" hidden>
        <div class="dome-playing-top">
          <p class="dome-chapter-label" data-dome-chapter-label>Chapter <?= $startChapter ?></p>
          <p class="dome-wip-pill" data-dome-wip-pill>Story Cinema™ &middot; Work in Progress</p>
        </div>
        <p class="dome-lyric" data-dome-lyric aria-live="off"></p>
      </div>

      <!-- 3. After the last chapter: house lights up, farewell, next show. -->
      <div class="dome-panel dome-panel--farewell" data-panel="farewell" hidden>
        <p class="dome-narrator"><wa-icon name="microphone-lines" aria-hidden="true"></wa-icon> The Planetarium Narrator</p>
        <p class="dome-welcome-text"><?= $e(DomeScenes::farewell($show->id)) ?></p>
        <div class="dome-farewell-actions">
          <?php if ($next): ?>
            <wa-button variant="brand" size="large" href="<?= $e($next->domeUrl) ?>">
              <wa-icon slot="start" name="moon-stars" aria-hidden="true"></wa-icon>
              Continue to <?= $e($next->showLabel) ?>: <?= $e($next->title) ?>
            </wa-button>
          <?php else: ?>
            <wa-button variant="brand" size="large" href="/tonight">
              <wa-icon slot="start" name="telescope" aria-hidden="true"></wa-icon>
              Step outside: Tonight's Sky
            </wa-button>
          <?php endif; ?>
          <wa-button appearance="outlined" href="/">Back to the Lobby</wa-button>
        </div>
      </div>
    </div>
  </div>

  <!-- A hidden "live region": screen readers announce changes here politely,
       such as "Now playing chapter 3, The Anchor's Weight". -->
  <p class="visually-hidden" aria-live="polite" data-dome-announcer></p>

  <!-- CONTROLS -->
  <div class="dome-controls" role="group" aria-label="Show controls" data-dome-controls>
    <div class="dome-transport">
      <wa-button appearance="plain" data-dome-prev aria-label="Previous chapter">
        <wa-icon name="backward-step" aria-hidden="true"></wa-icon>
      </wa-button>
      <wa-button variant="brand" data-dome-play aria-label="Play">
        <wa-icon name="play" data-dome-play-icon aria-hidden="true"></wa-icon>
      </wa-button>
      <wa-button appearance="plain" data-dome-next aria-label="Next chapter">
        <wa-icon name="forward-step" aria-hidden="true"></wa-icon>
      </wa-button>
    </div>

    <div class="dome-progress">
      <span class="dome-time" data-dome-current>0:00</span>
      <label class="visually-hidden" for="dome-seek">Position in this chapter</label>
      <input id="dome-seek" class="dome-seek" type="range" min="0" max="100" step="1" value="0" data-dome-seek>
      <span class="dome-time" data-dome-duration><?= $e($show->chapter($startChapter)?->duration ?? '0:00') ?></span>
    </div>

    <div class="dome-volume">
      <wa-icon name="volume" aria-hidden="true"></wa-icon>
      <wa-slider class="dome-volume-slider" label="Volume" min="0" max="100" value="85" data-dome-volume></wa-slider>
    </div>
  </div>

  <!-- COMFORT & SOUND SETTINGS -->
  <div class="dome-settings" role="group" aria-label="Viewing comfort">
    <wa-switch data-dome-setting="story-cinema" checked hint="Project widescreen Story Cinema™ scenes where filmed.">Story Cinema™ projection</wa-switch>
    <wa-switch data-dome-setting="soft-lights" hint="The dome never goes fully dark.">Keep the house lights partly up</wa-switch>
    <wa-switch data-dome-setting="studio" hint="Higher quality, larger download.">Studio-quality sound</wa-switch>
    <wa-switch data-dome-setting="read-lyrics" hint="For screen reader users.">Announce each lyric line</wa-switch>
  </div>

  <div class="dome-lower">
    <!-- The narrator's note for whatever chapter is on the dome. -->
    <section class="dome-note" aria-labelledby="dome-note-title">
      <h2 id="dome-note-title" class="dome-note-title"><wa-icon name="star-christmas" aria-hidden="true"></wa-icon> On the dome now</h2>
      <p class="dome-note-chapter" data-dome-note-chapter><?= $e($show->chapter($startChapter)?->title ?? '') ?></p>
      <p class="dome-note-kicker" data-dome-kicker hidden></p>
      <p class="dome-note-text" data-dome-caption><?= $e($scenes[$startChapter]['caption'] ?? '') ?></p>
    </section>

    <!-- Chapter list. Each link also works without JavaScript (it reloads the
         page starting at that chapter). -->
    <nav class="dome-chapters" aria-labelledby="dome-chapters-title">
      <h2 id="dome-chapters-title" class="dome-note-title"><wa-icon name="list-ol" aria-hidden="true"></wa-icon> Chapters</h2>
      <ol>
        <?php foreach ($show->tracks as $track):
            $hasCinema = DomeScenes::scenesForChapter($show->id, $track) !== [];
        ?>
          <li>
            <a href="<?= $e($show->domeUrl) ?>?chapter=<?= $track->number ?>" data-dome-jump="<?= $track->number ?>"<?= $track->number === $startChapter ? ' aria-current="true"' : '' ?>>
              <span class="dc-num"><?= $track->number ?></span>
              <span class="dc-title"><?= $e($track->title) ?></span>
              <?php if ($hasCinema): ?>
                <span class="dc-cinema" title="Includes Story Cinema™ widescreen scenes (Work in Progress)"><wa-icon name="film" aria-hidden="true"></wa-icon> <span class="dc-badge-text">Story Cinema™</span></span>
              <?php else: ?>
                <span class="dc-building" title="Story Cinema™ scene being built — showing Dome Theater orbital preview"><wa-icon name="planet-ringed" aria-hidden="true"></wa-icon> <span class="dc-badge-text">Dome Preview &middot; Being Built</span></span>
              <?php endif; ?>
              <span class="dc-time"><?= $e($track->duration) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>
  </div>

  <noscript>
    <section class="dome-noscript">
      <h2>Listen without the dome</h2>
      <p>The full dome experience needs JavaScript. You can still play each chapter here.</p>
      <ol>
        <?php foreach ($show->tracks as $track): ?>
          <li><?= $e($track->title) ?><br><audio controls preload="none" src="<?= $e($track->audioUrl) ?>"></audio></li>
        <?php endforeach; ?>
      </ol>
    </section>
  </noscript>

  <!-- The single audio player the dome script drives. -->
  <audio preload="none" data-dome-audio></audio>

  <script type="application/json" id="dome-data"><?= json_encode($domeData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?></script>
</section>
