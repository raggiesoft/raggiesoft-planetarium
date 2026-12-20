/**
 * ============================================================================
 * public/js/dome-theater.js  (Brings the Dome Theater to Life)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     The browser-side "projectionist" for the Dome Theater page. PHP already
 *     built the stage, buttons and chapter list; this script:
 *       1. reads the show data PHP placed in `<script id="dome-data">`,
 *       2. dims the house lights when you press Begin,
 *       3. plays the ten chapters one after another through one `<audio>`
 *          player,
 *       4. changes the dome's scene and narrator caption for each chapter,
 *       5. shows each lyric line exactly when it is sung,
 *       6. raises the house lights and shows the farewell at the end.
 *
 *   Key browser ideas used here:
 *     • `<audio>` element events — the player tells us what is happening:
 *       `timeupdate` (several times a second while playing), `ended`,
 *       `play`, `pause`, `loadedmetadata` (length is known), `error`.
 *     • `data-*` attributes — custom labels on HTML elements. CSS reads
 *       `data-lights="down"` or `data-scene="eclipse"` on the stage to repaint
 *       the dome, so this script only flips labels and lets CSS do the art.
 *     • Live regions — an element with `aria-live="polite"` makes screen
 *       readers announce its new text when it changes ("Now playing…").
 *     • Media Session API — shows the chapter name and play/next buttons on
 *       phone lock screens and keyboard media keys, where supported.
 *     • `prefers-reduced-motion` — visitors who ask their device for less
 *       motion get instant light changes instead of slow fades.
 * ============================================================================
 */

(function () {
  'use strict';

  // ------------------------------------------------------------------
  // 1. Find the page parts we need. If this isn't the Dome page, stop.
  // ------------------------------------------------------------------
  var dome = document.querySelector('[data-dome]');
  var dataEl = document.getElementById('dome-data');
  if (!dome || !dataEl) { return; }

  // `JSON.parse` turns the JSON text PHP printed back into a JavaScript object.
  var data = JSON.parse(dataEl.textContent);
  var chapters = data.chapters;

  // `querySelector` finds the first element matching a CSS selector.
  var $ = function (selector) { return dome.querySelector(selector); };
  var audio = $('[data-dome-audio]');
  var stage = $('[data-dome-stage]');
  var lyricEl = $('[data-dome-lyric]');
  var chapterLabel = $('[data-dome-chapter-label]');
  var wipPill = $('[data-dome-wip-pill]');
  var announcer = $('[data-dome-announcer]');
  var noteChapter = $('[data-dome-note-chapter]');
  var kickerEl = $('[data-dome-kicker]');
  var captionEl = $('[data-dome-caption]');
  var cinemaWrap = $('[data-dome-cinema]');
  var cinemaImgs = [$('[data-dome-cinema-a]'), $('[data-dome-cinema-b]')];
  var playBtn = $('[data-dome-play]');
  var playIcon = $('[data-dome-play-icon]');
  var seek = $('[data-dome-seek]');
  var timeNow = $('[data-dome-current]');
  var timeTotal = $('[data-dome-duration]');
  var volume = $('[data-dome-volume]');
  var jumpLinks = Array.prototype.slice.call(dome.querySelectorAll('[data-dome-jump]'));
  var panels = Array.prototype.slice.call(dome.querySelectorAll('[data-panel]'));

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ------------------------------------------------------------------
  // 2. Remembered comfort settings (saved in this browser only).
  // ------------------------------------------------------------------
  var PREFS_KEY = 'rs-planetarium-dome-prefs';
  var prefs = { 'story-cinema': true, 'soft-lights': false, studio: false, 'read-lyrics': false, volume: 85 };
  try {
    var saved = JSON.parse(localStorage.getItem(PREFS_KEY) || '{}');
    // `Object.keys` lists an object's property names; copy over saved values.
    Object.keys(prefs).forEach(function (key) {
      if (key in saved) { prefs[key] = saved[key]; }
    });
  } catch (err) { /* Storage blocked or bad data: keep defaults. */ }

  function savePrefs() {
    try { localStorage.setItem(PREFS_KEY, JSON.stringify(prefs)); } catch (err) { /* Ignore. */ }
  }

  // ------------------------------------------------------------------
  // 3. Show state.
  // ------------------------------------------------------------------
  var current = Math.max(0, Math.min(chapters.length - 1, (data.startChapter || 1) - 1)); // 0-based index.
  var started = false;   // Has the visitor pressed Begin yet?
  var cueIndex = -1;     // Which lyric line is showing (-1 = none).
  var sceneIndex = -1;   // Which Story Cinema™ scene is showing (-1 = none).
  var activeSlot = 0;    // Double-buffer index (0 or 1) for smooth crossfades.
  var seeking = false;   // Is the visitor dragging the position slider?

  // ------------------------------------------------------------------
  // 4. Small helpers.
  // ------------------------------------------------------------------

  /** Formats seconds as "M:SS". `Math.floor` rounds down to whole numbers. */
  function clock(seconds) {
    if (!isFinite(seconds) || seconds < 0) { seconds = 0; }
    var m = Math.floor(seconds / 60);
    var s = Math.floor(seconds % 60);
    return m + ':' + (s < 10 ? '0' : '') + s;
  }

  /** Shows one of the three overlay panels: welcome, playing, farewell. */
  function showPanel(name) {
    panels.forEach(function (panel) {
      panel.hidden = panel.getAttribute('data-panel') !== name;
    });
    stage.setAttribute('data-state', name);
  }

  /**
   * Sets the house lights. 'up' = warm room light; 'down' = full dark sky;
   * 'soft' = comfort mode, where the dome never goes fully dark.
   */
  function setLights(mode) {
    stage.setAttribute('data-lights', mode);
  }

  function showLightsForShow() {
    setLights(prefs['soft-lights'] ? 'soft' : 'down');
  }

  /** Politely tells screen reader users what just changed. */
  function announce(text) {
    // Clearing first guarantees the same message is re-announced if repeated.
    announcer.textContent = '';
    window.setTimeout(function () { announcer.textContent = text; }, 60);
  }

  /** Swaps the play button's icon and spoken label. */
  function updatePlayButton(isPlaying) {
    if (playIcon) { playIcon.setAttribute('name', isPlaying ? 'pause' : 'play'); }
    if (playBtn) { playBtn.setAttribute('aria-label', isPlaying ? 'Pause' : 'Play'); }
  }

  /**
   * Displays a lyric line. Bracketed stage directions such as
   * "[Instrumental Intro]" are shown smaller and in italics.
   */
  function showLyric(text) {
    var trimmed = (text || '').trim();
    var isDirection = /^[\[(]/.test(trimmed); // Starts with "[" or "("?
    lyricEl.classList.toggle('is-direction', isDirection);
    lyricEl.textContent = isDirection ? trimmed.replace(/^[\[(]|[\])]$/g, '') : trimmed;
  }

  /**
   * Projects (or hides) the active Story Cinema™ widescreen keyframe plate
   * using two alternating `<img>` buffers so scene transitions dissolve
   * smoothly while applying one of the 8 GPU Ken Burns camera movements.
   */
  function syncCinemaScene(time, forceReset) {
    var ch = chapters[current];
    var hasChapterCinema = Boolean(ch && ch.cinemaScenes && ch.cinemaScenes.length > 0);
    var list = (prefs['story-cinema'] && hasChapterCinema) ? ch.cinemaScenes : [];
    if (!cinemaWrap || !cinemaImgs[0] || !cinemaImgs[1] || list.length === 0) {
      sceneIndex = -1;
      stage.removeAttribute('data-has-cinema');
      if (cinemaImgs[0]) { cinemaImgs[0].classList.remove('is-visible'); }
      if (cinemaImgs[1]) { cinemaImgs[1].classList.remove('is-visible'); }
      if (wipPill) {
        if (!hasChapterCinema) {
          wipPill.textContent = 'Work in Progress · Story Cinema™ Scene Being Built — Dome Theater Preview';
          wipPill.classList.add('is-building');
        } else {
          wipPill.textContent = 'Dome Theater Orbital Projector · Story Cinema™ Paused';
          wipPill.classList.remove('is-building');
        }
      }
      if (kickerEl) {
        if (!hasChapterCinema) {
          kickerEl.textContent = 'Work in Progress · Story Cinema™ Scene Being Built (Dome Theater Preview)';
          kickerEl.hidden = false;
        } else {
          kickerEl.hidden = true;
          kickerEl.textContent = '';
        }
      }
      if (ch) { captionEl.textContent = ch.caption; }
      return;
    }

    if (wipPill) {
      wipPill.textContent = 'Story Cinema™ · Full Dome Projection';
      wipPill.classList.remove('is-building');
    }

    var found = 0;
    for (var i = 0; i < list.length; i++) {
      if (time >= (list[i].start || 0)) { found = i; } else { break; }
    }
    if (!forceReset && found === sceneIndex) { return; }
    sceneIndex = found;

    var item = list[found];
    var nextSlot = activeSlot === 0 ? 1 : 0;
    var nextImg = cinemaImgs[nextSlot];
    var prevImg = cinemaImgs[activeSlot];
    activeSlot = nextSlot;

    stage.setAttribute('data-has-cinema', 'true');
    nextImg.setAttribute('data-motion', item.motion || 'push-in');
    nextImg.alt = item.alt || '';
    if (nextImg.getAttribute('src') !== item.src) {
      nextImg.src = item.src;
    }
    // Restart the CSS Ken Burns transform cleanly on the incoming plate.
    nextImg.classList.remove('is-visible');
    void nextImg.offsetWidth;
    nextImg.classList.add('is-visible');
    prevImg.classList.remove('is-visible');

    // Preload the upcoming scene in the chapter so transitions never flash blank.
    if (list[found + 1] && list[found + 1].src) {
      var pre = new window.Image();
      pre.src = list[found + 1].src;
    }

    if (kickerEl) {
      kickerEl.textContent = item.kicker || '';
      kickerEl.hidden = !item.kicker;
    }
    captionEl.textContent = item.caption || ch.caption;
  }

  // ------------------------------------------------------------------
  // 5. Loading and playing chapters.
  // ------------------------------------------------------------------

  /**
   * Loads chapter `index` (0-based) into the player and updates the dome.
   * @param {number} index
   * @param {boolean} autoplay Start playing right away?
   */
  function loadChapter(index, autoplay) {
    current = index;
    var ch = chapters[index];
    cueIndex = -1;
    sceneIndex = -1;
    showLyric('');

    // Pick the audio file (studio quality is larger but richer).
    audio.src = prefs.studio && ch.audioHq ? ch.audioHq : ch.audio;
    audio.volume = prefs.volume / 100;

    // Repaint the dome for this chapter's scene (CSS does the drawing).
    stage.setAttribute('data-scene', ch.scene);
    stage.classList.toggle('is-penumbra', ch.number === 7);

    chapterLabel.textContent = 'Chapter ' + ch.number + ' · ' + ch.title;
    noteChapter.textContent = 'Chapter ' + ch.number + ': ' + ch.title;
    captionEl.textContent = ch.caption;
    syncCinemaScene(0, true);
    timeTotal.textContent = clock(ch.duration);
    seek.max = String(Math.max(1, Math.round(ch.duration)));
    seek.value = '0';
    timeNow.textContent = '0:00';

    // Highlight the playing chapter in the list (`aria-current` is also read
    // aloud by screen readers as "current").
    jumpLinks.forEach(function (link) {
      if (Number(link.getAttribute('data-dome-jump')) === ch.number) {
        link.setAttribute('aria-current', 'true');
      } else {
        link.removeAttribute('aria-current');
      }
    });

    // Keep the web address in sync (`?chapter=4`) so refreshing or sharing
    // the link returns to the same chapter. `replaceState` changes the URL
    // without reloading the page or adding a Back-button step.
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, '', '?chapter=' + ch.number);
    }

    announce('Now playing chapter ' + ch.number + ', ' + ch.title);
    updateMediaSession(ch);

    if (autoplay) {
      // `play()` returns a Promise. Browsers may refuse to autoplay sound
      // until the visitor has interacted with the page; `.catch` handles that
      // calmly by leaving the Play button ready to press.
      var attempt = audio.play();
      if (attempt && attempt.catch) {
        attempt.catch(function () { updatePlayButton(false); });
      }
    }
  }

  /** Dims the lights, then starts the chosen chapter. */
  function begin() {
    if (started) { return; }
    started = true;
    showPanel('playing');
    showLightsForShow();
    // Real planetariums take a moment to fade to dark. Reduced-motion
    // visitors skip the wait. Start loading the audio immediately either way.
    loadChapter(current, false);
    window.setTimeout(function () {
      var attempt = audio.play();
      if (attempt && attempt.catch) { attempt.catch(function () { updatePlayButton(false); }); }
    }, reducedMotion ? 0 : 2200);
  }

  /** The show is over: lights up, farewell panel. */
  function finish() {
    audio.pause();
    setLights('up');
    stage.classList.remove('is-penumbra');
    showPanel('farewell');
    announce(data.farewell);
    started = false;
    current = 0;
  }

  function nextChapter() {
    if (current < chapters.length - 1) {
      loadChapter(current + 1, true);
    } else {
      finish();
    }
  }

  function previousChapter() {
    // Like most music players: if more than 3 seconds in, restart this
    // chapter; otherwise go back one chapter.
    if (audio.currentTime > 3 || current === 0) {
      audio.currentTime = 0;
    } else {
      loadChapter(current - 1, !audio.paused);
    }
  }

  // ------------------------------------------------------------------
  // 6. Lyrics: find the line that matches the current playback time.
  // ------------------------------------------------------------------
  function syncLyric(time) {
    var cues = chapters[current].cues || [];
    var found = -1;
    // Cues are in time order, so scan for the one whose window contains `time`.
    for (var i = 0; i < cues.length; i++) {
      if (time >= cues[i].start && time < cues[i].end) { found = i; break; }
      if (cues[i].start > time) { break; } // Past the current time: stop early.
    }
    if (found !== cueIndex) {
      cueIndex = found;
      showLyric(found >= 0 ? cues[found].text : '');
    }
  }

  // ------------------------------------------------------------------
  // 7. Media Session (lock screen & media keys), where supported.
  // ------------------------------------------------------------------
  function updateMediaSession(ch) {
    if (!('mediaSession' in navigator) || typeof window.MediaMetadata !== 'function') { return; }
    navigator.mediaSession.metadata = new window.MediaMetadata({
      title: ch.title,
      artist: 'The Stardust Engine',
      album: data.title + ' · Engine Room Records Planetarium',
      artwork: [{ src: data.artwork, sizes: '600x600', type: 'image/jpeg' }]
    });
  }
  if ('mediaSession' in navigator) {
    try {
      navigator.mediaSession.setActionHandler('play', function () { if (!started) { begin(); } else { audio.play(); } });
      navigator.mediaSession.setActionHandler('pause', function () { audio.pause(); });
      navigator.mediaSession.setActionHandler('nexttrack', nextChapter);
      navigator.mediaSession.setActionHandler('previoustrack', previousChapter);
    } catch (err) { /* Some actions are unsupported in some browsers. */ }
  }

  // ------------------------------------------------------------------
  // 8. Wire up the audio player's events.
  // ------------------------------------------------------------------
  audio.addEventListener('timeupdate', function () {
    if (!seeking) {
      seek.value = String(Math.floor(audio.currentTime));
      timeNow.textContent = clock(audio.currentTime);
    }
    syncLyric(audio.currentTime);
    syncCinemaScene(audio.currentTime, false);
  });
  audio.addEventListener('loadedmetadata', function () {
    // The real file length can differ slightly from the catalog's.
    if (isFinite(audio.duration)) {
      seek.max = String(Math.round(audio.duration));
      timeTotal.textContent = clock(audio.duration);
    }
  });
  audio.addEventListener('play', function () { updatePlayButton(true); });
  audio.addEventListener('pause', function () { updatePlayButton(false); });
  audio.addEventListener('ended', nextChapter);
  audio.addEventListener('error', function () {
    if (!audio.getAttribute('src')) { return; }
    showLyric('This chapter could not load. Check your connection, then press Play to try again.');
    updatePlayButton(false);
  });

  // ------------------------------------------------------------------
  // 9. Wire up the buttons and controls.
  // ------------------------------------------------------------------
  var beginBtn = $('[data-dome-begin]');
  if (beginBtn) { beginBtn.addEventListener('click', begin); }

  playBtn.addEventListener('click', function () {
    if (!started) { begin(); return; }
    if (audio.paused) { audio.play(); } else { audio.pause(); }
  });
  $('[data-dome-next]').addEventListener('click', function () {
    if (!started) { started = true; showPanel('playing'); showLightsForShow(); }
    nextChapter();
  });
  $('[data-dome-prev]').addEventListener('click', function () {
    if (!started) { return; }
    previousChapter();
  });

  // Position slider: while dragging (`input`), preview the time; when
  // released (`change`), jump the audio there.
  seek.addEventListener('input', function () {
    seeking = true;
    timeNow.textContent = clock(Number(seek.value));
  });
  seek.addEventListener('change', function () {
    audio.currentTime = Number(seek.value);
    seeking = false;
  });

  // Volume (a Web Awesome `<wa-slider>`). Its `input` event fires while moving.
  if (volume) {
    customElements.whenDefined('wa-slider').then(function () {
      volume.value = prefs.volume;
    });
    volume.addEventListener('input', function () {
      prefs.volume = Number(volume.value);
      audio.volume = prefs.volume / 100;
      savePrefs();
    });
  }

  // Chapter list: jump straight to a chapter without reloading the page.
  jumpLinks.forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault(); // Stop the normal page reload.
      if (!started) { started = true; showPanel('playing'); showLightsForShow(); }
      loadChapter(Number(link.getAttribute('data-dome-jump')) - 1, true);
    });
  });

  // Comfort switches (Web Awesome `<wa-switch>` elements).
  var switches = Array.prototype.slice.call(dome.querySelectorAll('[data-dome-setting]'));
  customElements.whenDefined('wa-switch').then(function () {
    switches.forEach(function (sw) {
      sw.checked = !!prefs[sw.getAttribute('data-dome-setting')];
    });
    applyReadLyrics();
  });
  switches.forEach(function (sw) {
    sw.addEventListener('change', function () {
      var key = sw.getAttribute('data-dome-setting');
      prefs[key] = !!sw.checked;
      savePrefs();
      if (key === 'story-cinema') { syncCinemaScene(audio.currentTime || 0, true); }
      if (key === 'soft-lights' && started) { showLightsForShow(); }
      if (key === 'read-lyrics') { applyReadLyrics(); }
      if (key === 'studio' && started) {
        // Swap to the other quality without losing your place.
        var position = audio.currentTime;
        var wasPlaying = !audio.paused;
        audio.src = prefs.studio && chapters[current].audioHq ? chapters[current].audioHq : chapters[current].audio;
        audio.addEventListener('loadedmetadata', function restore() {
          audio.removeEventListener('loadedmetadata', restore);
          audio.currentTime = position;
          if (wasPlaying) { audio.play(); }
        });
      }
    });
  });

  /** Turns lyric announcements on/off for screen readers. */
  function applyReadLyrics() {
    lyricEl.setAttribute('aria-live', prefs['read-lyrics'] ? 'polite' : 'off');
  }

  // Start in the welcome state with the house lights up (and preview the first chapter's scene gently behind the welcome dimmer).
  syncCinemaScene(0, true);
  showPanel('welcome');
  setLights('up');
})();
