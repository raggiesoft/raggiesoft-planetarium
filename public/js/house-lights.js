/**
 * ============================================================================
 * public/js/house-lights.js  (The House Lights Switch — Light & Dark Themes)
 * ============================================================================
 *
 * PLAIN-ENGLISH OVERVIEW (100-LEVEL INTRO):
 *   What is this file?
 *     Powers the "House Lights" button in the Planetarium header. In a real
 *     planetarium the house lights are the room lights: UP before the show,
 *     DOWN when the stars come out. On this website:
 *       • House lights UP   = the warm, cream-and-copper light theme.
 *       • House lights DOWN = the deep-space dark theme with a star field.
 *
 *   How does it remember my choice?
 *     `localStorage` is a tiny storage box inside your browser that keeps
 *     small bits of text for this one website, even after you close the tab.
 *     We store "up" or "down" under the key `rs-planetarium-house-lights`.
 *     (A tiny inline script in the page `<head>` reads it BEFORE the page is
 *     drawn, so you never see a flash of the wrong colors.)
 *
 *   What if I never press the button?
 *     Then the site follows your device's own Light/Dark Mode setting
 *     (`prefers-color-scheme`), and even updates live if you change it.
 *
 *   Why does Web Awesome care?
 *     Web Awesome components switch to their dark colors whenever the `<html>`
 *     element carries the class `wa-dark`, so we add/remove that class too.
 * ============================================================================
 */

// An "IIFE" (Immediately Invoked Function Expression): a function that runs
// right away and keeps its variables private, so they can't clash with other
// scripts on the page.
(function () {
  'use strict'; // Opt in to stricter, safer JavaScript rules.

  var STORAGE_KEY = 'rs-planetarium-house-lights';
  var root = document.documentElement; // The `<html>` element.
  var button = document.querySelector('[data-house-lights-toggle]');

  /**
   * Safely reads the saved choice. Some privacy modes block storage, so we
   * wrap it in `try { … } catch { … }` to fail quietly instead of crashing.
   */
  function readSaved() {
    try { return localStorage.getItem(STORAGE_KEY); } catch (err) { return null; }
  }

  function save(value) {
    try { localStorage.setItem(STORAGE_KEY, value); } catch (err) { /* Ignore. */ }
  }

  /**
   * Applies a lights setting: 'up' (light theme) or 'down' (dark theme).
   */
  function apply(mode) {
    var down = mode === 'down';
    root.classList.toggle('wa-dark', down);
    root.setAttribute('data-house-lights', mode);
    if (button) {
      // Screen readers read `aria-label`, so it always describes what the
      // button WILL do next.
      button.setAttribute('aria-label', down ? 'Raise the house lights' : 'Dim the house lights');
      button.setAttribute('title', down ? 'Raise the house lights (light theme)' : 'Dim the house lights (dark theme)');
    }
  }

  // Sync the button label with whatever the head script already chose.
  apply(root.getAttribute('data-house-lights') === 'down' ? 'down' : 'up');

  if (button) {
    button.addEventListener('click', function () {
      var next = root.getAttribute('data-house-lights') === 'down' ? 'up' : 'down';
      apply(next);
      save(next);
    });
  }

  // Follow the device's Light/Dark setting live — but only if the visitor
  // has never pressed the button (no saved choice).
  if (window.matchMedia) {
    var query = window.matchMedia('(prefers-color-scheme: dark)');
    var onChange = function (event) {
      if (!readSaved()) {
        apply(event.matches ? 'down' : 'up');
      }
    };
    // Older Safari versions only support the older `addListener` method.
    if (query.addEventListener) { query.addEventListener('change', onChange); }
    else if (query.addListener) { query.addListener(onChange); }
  }
})();
