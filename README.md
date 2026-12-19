# Engine Room Records Planetarium

**Live site:** https://planetarium.raggiesoft.com

The in-universe planetarium dome where The Stardust Engine's 2003 *Twin Moons* double feature plays: **Show 1: *Sanctuary (Zero-G)*** (watch first), then **Show 2: *Mile Marker 98***.

The site is server-rendered **PHP 8.5** with **Web Awesome Pro** components and **Font Awesome Pro+** icons. It uses no database and no build step.

> Star and sparkle icons are welcome here. The Planetarium is the one RaggieSoft property exempt from the network-wide sparkle-glyph rule, because a planetarium is literally about stars.

## Pages

| Path | What it is |
|------|------------|
| `/` | **The Lobby**: twilight hero, ticket stubs for both shows |
| `/shows/{sanctuary-zero-g,mile-marker-98}` | **Show programs**: liner notes, ten chapters, story notes |
| `/dome/{show}?chapter=N` | **The Dome Theater**: plays the show with CSS-drawn dome scenes, synced lyrics, narrator captions and house-light fades |
| `/penumbra` | Chapter seven in both shows, side by side |
| `/star-guide` | Plain-English glossary of the space science in the songs |
| `/tonight` | **Live:** today's real moon phase and twilight times over Blacksburg, VA |
| `/visit` | Visitor info, server-drawn SVG seating chart, accessibility features |
| `/behind-the-dome` | The building, the projector and the choral gallery |
| `/starfield.svg` | Server-generated (seeded) star field |
| `/sitemap.xml` | Generated sitemap |

## Folder layout

```
public/      Web root: index.php (front controller), css/, js/, favicon, robots.txt
app/         PHP classes (namespace Planetarium\): Router, Page, View, Catalog, Show, Track,
             ShowId (enum), SkyTonight, DomeScenes, StarGuide, Starfield, SeatingChart, Nav
templates/   layout.php + pages/*.php
data/        shows.json (generated; do not hand-edit)
bin/         sync-catalog.php (CLI)
```

Only `public/` is web-accessible. Nginx points its `root` at `public/`.

## Refreshing show data

`data/shows.json` is copied from The Listening Room's master catalog and the local timed-lyrics (`.vtt`) files:

```bash
php bin/sync-catalog.php
```

## Running locally

```bash
php -S localhost:8088 -t public public/index.php
```

Then open http://localhost:8088.

## Modern PHP features on display

- Backed **enums** (`ShowId`) with `match`
- **readonly classes** (`Track`, `Page`, `SkyTonight`)
- **Asymmetric visibility** (`public private(set)`) and **property hooks** (`Show::$url`, `Show::$runtimeLabel`)
- The PHP 8.5 **pipe operator** `|>` (in `bin/sync-catalog.php`)
- First-class callables (`Track::fromArray(...)`, `View::e(...)`)
- Typed class constants, named arguments, constructor promotion
- Built-in astronomy: `date_sun_info()` for Blacksburg twilight times

## Artwork

All images are cropped from the Planetarium set references (`ai-staging/raw-images/story-cinema-baselines/sets/`) and served from `assets.raggiesoft.com/raggiesoft-planetarium/images/`.

## License

Website code: MIT (see `LICENSE`). Music, story and artwork: CC BY-SA 4.0.

*All characters, bands, venues and events depicted are fictional.*
