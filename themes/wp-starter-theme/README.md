# WP Starter Theme

A full-site-editing **block theme** starter for WordPress. Everything visual (templates, header, footer, colours, typography, buttons) is editable in **Appearance → Editor**, and page layouts are built from block patterns. No page-builder plugin and no build step required.

Requires WordPress 7.0+ and PHP 8.4+, and the companion plugin Starter Core.

> Looking for the classic, ACF-powered version? It's tagged [`v1`](https://github.com/johnheimkes/wp-starter-theme/tree/v1).

## Getting started

1. Copy or clone the theme into `wp-content/themes/` and activate it. The homepage immediately shows a business layout (hero, services, about, testimonials, latest news, call to action).
2. Open **Appearance → Editor** to set the logo, menus and fonts, and pick a colour palette under **Styles**. The default is **Dark**, and it switches to light automatically for visitors whose device prefers light (a sun / moon button in the header lets them switch by hand). Picking one of the presets (Light, Midnight, Sand, Mono, Slate, Sage, Lagoon, Plum, Graphite, Pine, Dusk) fixes the site to that scheme. While editing, **Options (⋮) → Preview light colour scheme** shows the light variant.
3. Edit the homepage in **Editor → Templates → Front Page**.
4. For other pages, create a page and pick a starter layout when prompted (**About**, **Services**, **Contact** or **Landing**), then set the template to **Page Builder (full width, no title)** for edge-to-edge sections. Individual sections are in the inserter under the **Starter Theme** pattern category.

> The homepage is a theme template, so it is edited in the Site Editor rather than as a page. WordPress uses it even if you set a static front page under Settings → Reading. To build the homepage as a regular page instead, edit the Front Page template and replace its sections with a **Content** block.

## Structure

```
theme.json          Global settings & styles: palette, fonts, sizes, spacing, layout, buttons
style.css           Theme header + the few rules theme.json can't express
functions.php       PSR-4 autoloader + hook registration
templates/          front-page, index, home, single, page, page-builder, archive, search, 404
parts/              header, footer
patterns/           Sections and starter pages (see below)
styles/             Colour presets (Light, Midnight, Sand, Mono, Slate, Sage, Lagoon, Plum, Graphite, Pine, Dusk) and block styles (button "White", group "Dark section")
blocks/             Colour scheme toggle block (plain JS, no build step)
assets/js/          Carousel / slider Interactivity API module (loaded only where those styles are used)
App/                PHP classes (Starter\App namespace)
assets/images/      Default logo, favicon and placeholder illustration
```

## Patterns

**Sections** (inserter → Patterns → Starter Theme):

| Pattern | What it is |
|---|---|
| Homepage hero | Large intro with headline, text and two buttons |
| Hero | Full-width banner with page title, headline and button (image or video background) |
| Page header | Compact banner with the page title, for inner pages |
| Services grid | Six service cards in a responsive grid |
| Features with icons | Six features, each with an icon (core Icon block), title and text |
| Pricing table | Three plans with prices and feature checklists; the middle one is highlighted |
| Stats | Four large numbers with short labels |
| Logo strip | A row of client or partner logos, greyscale until hovered |
| Team | Photo, name, role and social links for each team member |
| Image and text / (image right) | About-style image beside heading, text and button |
| Content area | Headline, description and body text |
| Content columns | Headline and button above up to four columns |
| Testimonials | Three customer quotes |
| Testimonials slider | Customer quotes one at a time, with arrows and dots |
| FAQ accordion | Collapsible questions and answers (core Accordion, Bordered style) |
| Latest posts | The three newest blog posts |
| Call to action | Coloured banner with headline and two buttons |
| Image | A single wide image |
| Portfolio intro | Personal introduction with a large headline and two buttons |
| Project grid | The six newest projects (needs Projects turned on) |
| Project details | Project summary, facts (client, role, year, website) and a large image |
| Project story | Challenge, approach and results |
| Gallery | Six images that open larger when clicked |
| Experience and skills | Work history as a timeline, then skills |
| Location and hours | Address, opening hours, phone and email beside a map image and a directions button |
| Contact | Contact details beside the contact form (needs Fluent Forms) |

**Starter pages** (offered when creating a page): Home, About, Services, Landing and Contact. The Contact page adds the contact form when Fluent Forms is active. For portfolios: Portfolio home page, Case study and About me / résumé.

### Portfolio

Tick **Settings → Reading → Portfolio** (Starter Core) to add **Projects** to the admin menu, with **Project types** for grouping. Each project gets the **Single project** template (its featured image as the banner), and `/projects/` and each project type list them in a grid. When creating a project, pick the **Case study** layout. Put the **Project grid** pattern, or the **Portfolio home page**, wherever you want recent work.

The **Location and hours** and footer contact details come from **Settings → General → Contact details** (Starter Core). Until those fields are filled in, the patterns show sample text. The map is a placeholder image: replace it with a screenshot of your map, or with a map embed in a Custom HTML block, and point "Get directions" at your Google Maps or Apple Maps link.

## Block styles

| Block | Style | What it does |
|---|---|---|
| Paragraph / Heading / Post Title | Eyebrow | Small uppercase label |
| Paragraph | Chip | Small pill label, e.g. "New" above a heading |
| Group | Carousel | Children become a scrolling row (3 per view; 2 or 1 when the carousel is narrower) with arrows and dots |
| Group | Slider | Children shown one at a time (e.g. quotes); add the class `has-autoplay` to auto-advance |
| Group / Columns / Column | Dark section | Dark background, light text |
| Group / Columns / Column / Cover | Muted section | Slightly tinted background (the palette's "Base alt") |
| Group / Columns / Column | Accent section | Primary-colour background; text, links and buttons switch to contrast with it |
| Accordion | Bordered | Bordered rows |
| List | Checklist | A check mark before each item instead of a bullet |
| Image | Logo | Greyscale and faded until hovered, for client or partner logos |
| Button | White | White button for dark backgrounds |

The section and button styles are JSON files in `styles/` (block style variations), so their colours can be changed under **Appearance → Editor → Styles → Blocks**, and they follow the active colour scheme.

The carousel is built on the WordPress Interactivity API: the server renders its final markup (`App/Blocks/Carousel.php`) and a small script module (`assets/js/carousel.js`) adds the arrows, dots, arrow keys and autoplay. An autoplaying carousel gets a pause / play button before its dots. Without JavaScript it still scrolls, with the controls hidden. It respects reduced motion: no autoplay and no pause button.

## Where the old ACF features went

| Classic (v1, ACF)                  | Block theme (v4)                                                    |
|-----------------------------------|---------------------------------------------------------------------|
| Page Builder template + modules   | **Page Builder** template + patterns                                |
| Hero module (image/MP4/S3 video)  | **Hero** pattern (Cover block; image, uploaded video or video URL)  |
| Content Area module               | **Content area** pattern                                            |
| Content Columns module            | **Content columns** pattern (Columns block, up to 4+ columns)       |
| Image module                      | **Image** pattern                                                   |
| Options → Branding: header logo   | Site Logo block (until one is set: the mark in `assets/images/main-logo.svg` beside the site title) |
| Options → Branding: favicon       | Settings → General → Site Icon (falls back to `assets/images/favicon.svg`) |
| Options → Footer                  | Footer template part: text, Social Icons and Navigation blocks      |
| Footer copyright option           | `wp-starter/copyright` block binding (current year, auto-updating)  |
| Options → Additional Scripts      | **Settings → Site Scripts** (companion plugin)                      |
| `.btn--white`                     | Button block style **White**                                        |
| Primary / Footer menu locations   | Navigation blocks in the header and footer parts                    |

The `[button]` / `[tooltip]` shortcodes, SVG uploads, editor role capabilities and the post type / taxonomy helpers live in the companion plugin, **Starter Core** (`plugins/starter-core` in this repo), so they keep working if the theme changes. Activate it alongside the theme. The FAQ and Testimonial post types were replaced by the FAQ accordion and Testimonials patterns in 4.2.0.

## Forms (Fluent Forms)

The theme integrates with the free [Fluent Forms](https://wordpress.org/plugins/fluentform/) plugin, which replaces Gravity Forms. Nothing loads unless the plugin is active. When it is:

- Submit buttons use the theme's button styles from `theme.json` (Fluent Forms' own button colours are turned off), and fields pick up the theme font and colours.
- A **Contact** pattern (Starter Theme category) places contact details beside the contact form. It uses the oldest published form, which is the "Contact Form Demo" Fluent Forms creates on activation. To use a different form:

```php
add_filter('starter/contact_form_id', fn () => 3);
```

Add a form anywhere else with the **Fluent Forms** block. For a full-width submit button, add the class `is-full-width-submit` to the block (Advanced → Additional CSS class).

## Fonts

The theme uses system font stacks: the fonts already installed on the visitor's device (San Francisco on Apple devices, Segoe UI on Windows, Roboto on Android, and so on), the same approach GitHub, Bootstrap and WordPress's own admin use. No font files are downloaded, so text shows immediately, nothing shifts when a font loads, and no request goes to a font service.

Three stacks are available in the editor's font picker (`theme.json`, `settings.typography.fontFamilies`):

| Name | Slug | Used for |
| --- | --- | --- |
| System Sans | `system-sans` | Body text and headings (default) |
| System Serif | `system-serif` | Optional, for headings or long-form text |
| System Mono | `system-mono` | Code and Preformatted blocks |

To use a web font instead, add it to `fontFamilies` with a `fontFace` entry (WordPress outputs the `@font-face` rules) and preload its main file with the `starter/preload_fonts` filter.

## SEO

The theme is built to be used with **[Yoast SEO](https://wordpress.org/plugins/wordpress-seo/)** (the free version is enough). Yoast handles titles, meta descriptions, canonical URLs, Open Graph/Twitter cards, schema and XML sitemaps; the theme and the companion plugin stay out of its way and never output any of these while an SEO plugin is active.

What the theme and the companion plugin contribute:

- **Clean, crawlable markup:** one H1 per page, logical heading order, semantic `header`/`main`/`footer`/`nav` landmarks with distinct menu labels ("Primary", "Footer"), real links on every pattern button, and `<time>` elements for dates.
- **Performance:** system fonts, so no font files to download; no jQuery or third-party requests; WordPress only loads CSS for blocks a page uses; the placeholder image reserves its space to avoid layout shift.
- **Breadcrumbs:** the core **Breadcrumbs** block appears above the content on posts, pages and archives, and in the Page header pattern. With Yoast SEO active, the companion plugin swaps in Yoast's trail, so it matches Yoast's settings and `BreadcrumbList` schema. Rank Math's trail works too. Without an SEO plugin, the core block's own trail is shown.
- **Fallback without a plugin (companion plugin):** if no SEO plugin is active (Yoast, Rank Math, SEOPress, AIOSEO, The SEO Framework or Slim SEO), it prints a basic meta description (excerpt, tagline or term description), a canonical URL for the front page, WebSite + Organization JSON-LD on the homepage, and CreativeWork JSON-LD on single Projects. Password-protected posts get neither a description nor schema. It turns itself off as soon as a plugin is activated.

Recommended Yoast setup after activating:

1. Run the **First-time configuration**: choose Organization, set the name and logo (used in search results and schema), and add social profiles.
2. Under **Settings → Site representation**, check the organization logo. A square PNG of at least 112×112 px works best.
3. Write an SEO title and meta description for the homepage. The homepage is the theme's Front Page template, so set these under **Settings → Pages → Homepage** (when it shows latest posts) or on the page assigned under **Settings → Reading**.
4. Give every image an alt text, and add a featured image to posts (it becomes the social share image).

## Contact details

The footer's phone number and email come from **Settings → General → Contact details**, added by the companion plugin, and so do the details in the **Contact** and **Location and hours** patterns. The footer paragraph is connected to them with the `wp-starter/contact` block binding, so you edit them once and they update everywhere. Until they're filled in, or without the plugin, the placeholder text shows.

To show them elsewhere, connect a paragraph to **Contact details**:

```
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"phone,email,address"}}}}} -->
<p>(555) 555-5555</p>
<!-- /wp:paragraph -->
```

## Copyright line

The footer copyright paragraph is bound to a theme source. To change the text after the year, edit the paragraph in the Code editor:

```html
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/copyright","args":{"text":"Acme Inc. All rights reserved."}}}}} -->
<p></p>
<!-- /wp:paragraph -->
```

## Checks and coding standards

Every pull request runs **Checks** on GitHub (`.github/workflows/checks.yml` at the repo root):

- **PHP coding standards:** PSR-12, WordPress i18n, PHP 8.4+ compatibility and the WordPress security sniffs (output escaping, nonces, sanitised input, prepared SQL), for the theme and the plugin (`phpcs.xml.dist`).
- **Static analysis:** PHPStan level 5 with the WordPress extension (`phpstan.neon.dist`).
- **JSON:** `theme.json`, the style variations and `block.json` must parse.
- **Theme Check:** the official plugin.
  - The theme deliberately registers its own block (the colour scheme toggle), which WordPress.org's directory doesn't allow. That result is listed in `.github/theme-check-allowed.txt`.
  - Anything else marked REQUIRED fails the check. The full report is in each run's summary.
- **Plugin Check:** the official action, on `plugins/starter-core`.
- **PHP tests:** PHPUnit tests (`tests/php`) for the theme's and plugin's logic, run inside a fresh WordPress with both active.
- **Browser tests:** Playwright tests (`tests/e2e`) against a fresh WordPress with the theme and plugin active, on the current WordPress release and the next one (nightly, warning only). They check:
  - Pages load cleanly, and the mobile menu, colour scheme toggle and slider work.
  - An axe scan of every colour preset finds no serious WCAG 2.2 AA problems.
  - Every template, part and pattern is valid in the editor.
  - Pages stay within a performance budget.

Dependabot keeps the Actions and Composer tools up to date (`.github/dependabot.yml`). Actions are pinned to commit SHAs (the version is in a comment), and `composer.lock` is committed, so every run uses the same tool versions until Dependabot updates them.

To run the PHP checks locally:

```
composer install
composer lint      # report
composer format    # fix what can be fixed automatically
composer analyse   # PHPStan
```

## Resources

1. [Theme handbook: block themes](https://developer.wordpress.org/themes/block-themes/)
2. [theme.json reference](https://developer.wordpress.org/themes/global-settings-and-styles/)
3. [Block patterns](https://developer.wordpress.org/themes/features/block-patterns/)
4. [Block Bindings API](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-bindings/)
5. [PSR-12 PHP Coding Style Guide](https://www.php-fig.org/psr/psr-12/)

## Copyright and License

The following resources are included or used in part within the theme package.

* [Underscores](https://underscores.me/) by Automattic, Inc. - Licensed under the [GPL, version 2 or later](http://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

All other resources and theme elements are licensed under the [GNU GPL](http://www.gnu.org/licenses/old-licenses/gpl-2.0.html), version 2 or later.
