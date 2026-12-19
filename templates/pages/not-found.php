<?php
/**
 * ============================================================================
 * templates/pages/not-found.php  ("Lost in Space" — the 404 Page)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this page?
 *     What visitors see when they follow a broken or mistyped link. The
 *     router also sends HTTP status code 404 ("Not Found"), so search engines
 *     know not to list this address.
 * ============================================================================
 */

declare(strict_types=1);
?>
<section class="lost" aria-labelledby="lost-title">
  <div class="lost-inner">
    <wa-icon name="user-astronaut" family="duotone" class="lost-icon" aria-hidden="true"></wa-icon>
    <p class="content-eyebrow">Error 404</p>
    <h1 id="lost-title">Lost in Space</h1>
    <p class="content-lede">This part of the sky is empty. The page you're looking for may have drifted out of orbit.</p>
    <div class="lobby-actions">
      <wa-button variant="brand" href="/">
        <wa-icon slot="start" name="door-open" aria-hidden="true"></wa-icon>
        Back to the Lobby
      </wa-button>
      <wa-button appearance="outlined" href="/dome/sanctuary-zero-g">
        <wa-icon slot="start" name="circle-play" aria-hidden="true"></wa-icon>
        Watch Show 1
      </wa-button>
    </div>
  </div>
</section>
