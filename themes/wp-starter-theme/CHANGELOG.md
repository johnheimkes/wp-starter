# Change Log
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [5.10.2] - 2026-12-11
### Fixed
- The **Stats**, **Team** and **Project details** patterns no longer sit off to the left on wide screens. Their grids fit five or six columns at full width but hold four items, so an empty column was left on the right. They now show at most four columns and still wrap to fewer on smaller screens.

## [5.10.1] - 2026-12-11
### Fixed
- The **Contact** pattern (Fluent Forms) shows the phone number and email saved under **Settings → General → Contact details**, like the footer and the Location and hours pattern. It always showed the sample (555) 555-5555 and hello@example.com before.

## [5.10.0] - 2026-12-07
### Added
- Seven more colour presets under **Styles**: **Slate** (cool grey with indigo), **Sage** (soft green), **Lagoon** (teal) and **Plum** (purple), plus three dark ones: **Graphite** (charcoal with amber buttons), **Pine** (deep green with mint buttons) and **Dusk** (deep violet with lavender buttons).

### Changed
- **Light**, the automatic light variant of the default scheme, no longer uses the old theme's brand colours (red buttons, blue links, warm greys). It now has neutral cool greys, blue buttons and teal-blue links.

### Removed
- The **Ocean** and **Forest** presets, which were built on the old theme's brand colours. A site that picked one keeps its colours (they are saved with the site's styles) but they no longer appear under **Styles**.

## [5.9.0] - 2026-12-05
### Added
- **Pause button for autoplaying carousels.** A carousel or slider with `has-autoplay` (like the Testimonials slider) shows a pause / play button before its dots, as WCAG 2.2.2 (Pause, Stop, Hide) asks for moving content. Pausing on hover and focus still works. With reduced motion there is no autoplay and no button.

### Removed
- The unused `blog` image size (340×255). WordPress made an extra copy of every upload at that size. Existing copies stay on disk; regenerate thumbnails to remove them.

### Fixed
- `Media::getSvg()` returns `false` for a missing file instead of a PHP warning.

## [5.8.1] - 2026-12-05
### Fixed
- The pattern category description no longer names the theme, so a site made with the new-site script from a name with an apostrophe ("O'Brien & Sons") no longer fails with a PHP parse error. The script also refuses names with quotes, backslashes, `<`, `>` or line breaks.

## [5.8.0] - 2026-12-04
### Changed
- Default fonts are now system font stacks instead of Montserrat and Lato: the fonts already on the visitor's device (San Francisco on Apple devices, Segoe UI on Windows, Roboto on Android, Noto Sans or Liberation Sans on Linux), as used by GitHub, Bootstrap and the WordPress admin. Text shows immediately, with no font download or swap.
- The editor's font picker offers **System Sans** (body and headings, the default), **System Serif** and **System Mono**. Code and Preformatted blocks use System Mono.
- Nothing is preloaded by default any more; the `starter/preload_fonts` filter still works for a site that adds a web font.
- Performance budget: font downloads are now limited to 0 KB.

### Removed
- The bundled Montserrat and Lato WOFF2 files (`assets/fonts`) and their `fontFace` entries in `theme.json`. Content that picked Montserrat or Lato by hand in the editor falls back to the system font.

## [5.7.1] - 2026-12-04
### Fixed
- Header dropdowns showed behind the page below the header: behind the Homepage Hero and Page Header (and any Cover block), and on every page they couldn't be clicked where they hung over the content. The mobile menu also showed parts of the page through it. The header now sits above the page content; image lightboxes still open over it.

### Changed
- Browser tests add a dropdown to the test menu and check that it opens above the page (home hero, `/patterns/`, the sample project) and that the open mobile menu covers the whole page.

## [5.7.0] - 2026-12-04
### Added
- Portfolio templates for Starter Core's Projects: **Single project** (featured-image banner, project type, content, previous/next), **Projects archive** and **Project type** (a paginated grid).
- Portfolio section patterns: **Portfolio intro**, **Project grid** (latest six projects), **Project details** (summary, client/role/year/website and a large image), **Project story** (challenge, approach, results), **Gallery** (six images that open in a lightbox) and **Experience and skills** (work history and skill chips).
- Starter pages: **Portfolio home page**, **Case study** (also offered when creating a project) and **About me / résumé**.
- Project grid and Portfolio home page only appear when Projects are turned on.

### Changed
- Browser tests turn Projects on and add a sample project, and check `/projects/` and the sample project for errors and accessibility.
- Performance budget: `/patterns/`, the test page holding every section, may now use up to 250 KB of HTML (it measures about 170 KB). Other pages keep the 150 KB limit.

## [5.6.0] - 2026-12-04
### Added
- Small business section patterns, built from core blocks:
  - **Pricing table:** three plans with the middle one highlighted (Accent section style).
  - **Stats:** four large numbers with labels.
  - **Logo strip:** a row of client or partner logos.
  - **Team:** photo, name, role and social links for each person.
  - **Features with icons:** six features using the core Icon block (WordPress 7.0).
  - **Location and hours:** address, opening hours, phone and email from Settings → General → Contact details, beside a map image and a "Get directions" button.
- **Contact page** starter layout without Fluent Forms: page header, Location and hours, and FAQ. With Fluent Forms active, the contact form section is added above Location and hours.
- Block styles: **Checklist** (List) puts a check mark before each item, and **Logo** (Image) shows an image in greyscale until hovered.
- Placeholder images for logos, portraits and the map.

### Changed
- Requires Starter Core 1.6.0 for the opening hours in Location and hours. With an older plugin, the pattern's sample hours show instead.

## [5.5.0] - 2026-12-04
### Changed
- Requires **PHP 8.4**, up from 8.2. WordPress won't activate or update the theme on older PHP.
- Development: PHPUnit 13 (was 11), and every check runs on PHP 8.4. PHPCompatibility checks for 8.4+.

## [5.4.1] - 2026-11-12
### Added
- `readme.txt` with requirements, a description and third-party credits (Montserrat and Lato, SIL OFL 1.1). This clears Theme Check's missing-readme error.

## [5.4.0] - 2026-11-12
### Added
- **Preview light colour scheme** in the editor's Options (⋮) menu, for the post, page and site editors. It shows the default scheme's light variant while editing and remembers the choice in that browser. Content and site colours aren't changed. It only appears while the site switches automatically, with no preset chosen.

### Changed
- `screenshot.png` shows the header's dark/light toggle.

## [5.3.0] - 2026-11-12
### Changed
- Requires **PHP 8.2**, up from 8.0. All PHP files declare `strict_types=1`, and every `addHooks()` returns `void`.
- Values that could arrive as `null` are cast before string functions (the Fluent Forms button class).
- The browser tests run on PHP 8.2, the minimum.

## [5.2.1] - 2026-11-12
### Changed
- Theme name is now **WP Starter Theme**. It matches the theme's folder (`wp-starter-theme`), which clears Theme Check's warning, and it avoids the restricted "WordPress" trademark.
- The text domain is now `wp-starter-theme`, matching the theme's slug (Theme Check requires this). `Domain Path: /languages`. Release zips include a fresh `languages/wp-starter-theme.pot`.

### Removed
- Unused styling for the old Details-block FAQ. The FAQ pattern uses the Accordion block.

## [5.2.0] - 2026-11-12
### Fixed
- Carousel dots are 24px tap targets (WCAG 2.2 target size). They still look like 8px dots.

### Added
- **Muted section** and **Accent section** block styles (`styles/section-*.json`). Accent turns text, links and buttons to contrast with the primary colour.
- The footer's phone number and email are connected to **Settings → General → Contact details** (companion plugin 1.1.0) through the `wp-starter/contact` block binding. The placeholder shows until they're filled in.

## [5.1.0] - 2026-11-12
### Changed
- The Carousel and Slider group styles run on the **Interactivity API**:
  - The server renders the track, arrows and dot container (`App/Blocks/Carousel.php`), so nothing jumps when the script loads.
  - A script module (`assets/js/carousel.js`) handles the arrows, dots, arrow keys and autoplay. Slides are labelled "1 of 4" and so on.
  - Without JavaScript the track still scrolls and the controls are hidden.
- Removed: `assets/js/theme.js`.

## [5.0.0] - 2026-11-12
### Changed
- **Breaking:** the theme now lives in `themes/wp-starter-theme` of the `wp-starter` repo, and site features moved to the companion plugin **WordPress Starter Core** (`plugins/wp-starter-core`). Activate the plugin alongside the theme. Moved:
  - Post type and taxonomy helpers.
  - `[button]` / `[tooltip]` shortcodes.
  - SVG uploads.
  - SEO fallbacks.
  - **Settings → Site scripts.**
  - Editor permissions and the front-end admin bar setting.
- **Breaking:** requires WordPress 7.0. Breadcrumbs use the core **Breadcrumbs** block instead of the `[starter_breadcrumbs]` shortcode, in the page, single and archive templates and the Page header pattern. With Yoast SEO or Rank Math active, the plugin shows their trail in it.

## [4.7.0] - 2026-11-12
### Added
- GitHub **Checks** on every pull request:
  - PHP coding standards.
  - Valid JSON.
  - WordPress Theme Check. It fails only on new REQUIRED results; the deliberate ones are listed in `.github/theme-check-allowed.txt`.
- Dependabot for the GitHub Actions and Composer dev tools.
- A visible keyboard focus ring on links, buttons and form fields. Buttons draw it inside, in their own text colour.
- Page-to-page cross-fade (cross-document view transitions) in supporting browsers, with the header held in place. Off for reduced motion.
- The first full-width Cover image on a page (the hero) loads with `fetchpriority="high"` and is never lazy-loaded.

### Changed
- Placeholder logo and favicon:
  - The WordPress logo is replaced by a neutral mark, coloured by the palette.
  - The logo now shows the mark beside the site title.
  - Updated `screenshot.png`.
- Carousel slides per view now follow the carousel's own width (container queries) instead of the window's, so a carousel in a narrow column shows fewer slides.
- Fluid font sizes scale between 360px and 1200px wide, matching the wide layout width.
- `phpcs.xml.dist` targets PHP 8.0+ and WordPress 6.6+. Composer dev tools are pinned to current majors.

## [4.6.0] - 2026-11-12
### Added
- Automatic dark / light mode: while the default (Dark) colour scheme is active, the site follows the visitor's system setting and uses the Light preset's colours for visitors who prefer light (`App/Theme/ColorScheme.php`). Choosing another preset or customising the palette turns this off.
- **Colour scheme toggle** block (`blocks/color-scheme-toggle`, no build step) in the header next to the menu: a sun / moon button that switches by hand and remembers the choice. It renders nothing while a preset is active.
- `color-scheme` is set to match the active colours, so form controls and scrollbars follow light or dark.
- Filters `starter/auto_color_scheme` and `starter/light_palette`.
- `.vscode/extensions.json` recommending the EditorConfig extension.

### Changed
- `.editorconfig` matches the code: tabs by default, spaces for PHP (PSR-12), Markdown, YAML and `composer.json`.

## [4.5.0] - 2026-11-12
### Added
- Colour presets under **Styles**: **Light** (the previous default), **Midnight**, **Sand** and **Mono**, alongside the updated Ocean and Forest.
- A fixed `white` palette colour for text and buttons on dark bands, so patterns stay readable whichever preset is active.
- `screenshot.png` (1200 × 900) showing the home page in the default Dark scheme.

### Changed
- The default palette is now **Dark**. Every preset was checked for WCAG AA contrast on body text, links and buttons.
- Hero, page header, CTA, footer, the single-post header and the Dark section / White button styles use `white` and `secondary-dark` instead of `base`, which is now the page background in any scheme.
- The mobile navigation overlay uses `base-alt` / `contrast`, and Fluent Forms fields use the page background.
- The placeholder logo follows the text colour, with its accent taken from the palette's `secondary` colour.

## [4.4.0] - 2026-11-12
### Added
- **Carousel** and **Slider** block styles for the Group block (`assets/js/theme.js`, loaded only on pages that use them): a scrolling, snap-aligned row with previous/next arrows, dots and arrow-key support; it still scrolls without JavaScript. Add the class `has-autoplay` to auto-advance (paused on hover/focus and for reduced motion).
- **Testimonials slider** pattern (quotes one at a time).
- **Chip** paragraph style: a small pill label above a heading.
- **Bordered** Accordion block style.
- Fluent Forms: consistent field height and padding, left-aligned labels, and an optional full-width submit button (add the class `is-full-width-submit` to the form block).

### Changed
- Patterns and templates use the WordPress 7 block supports: heading, paragraph and post-title alignment is saved as `style.typography.textAlign` (the old `textAlign` / paragraph `align` attributes are ignored or now mean block alignment), and button width as `style.dimensions.width`.
- The FAQ pattern uses the core Accordion block (Bordered style) instead of Details blocks.
- Column padding no longer adds to a column's width (`box-sizing: border-box`).
- A grid holding a single item no longer grows far taller than its content (WP 7 grids' `container-type: inline-size`).

## [4.3.0] - 2026-11-03
### Added
- SEO integration (`App/Integrations/Seo.php`), designed around Yoast SEO: declares `yoast-seo-breadcrumbs` support and shows breadcrumbs on posts, pages, archives and in the Page header pattern via `[starter_breadcrumbs]`; prints a fallback meta description, front-page canonical and WebSite/Organization JSON-LD only when no SEO plugin is active.
- Self-hosted Montserrat (variable, normal + italic) and Lato (400/700) in `assets/fonts`, declared in `theme.json` with Latin / Latin Extended subsets; the main font file is preloaded.
- "Primary" and "Footer" accessible labels on the header and footer menus.

### Changed
- Pattern buttons now link to `/contact/`, `/services/` or `/about/` instead of rendering without an `href`.
- Header template part no longer nests a `<header>` inside the template part's `<header>`.
- The placeholder image reserves its aspect ratio to avoid layout shift.

### Removed
- Google Fonts request and the `starter/google_fonts_url` filter.

## [4.2.0] - 2026-11-03
### Added
- Business-ready section patterns: Homepage hero, Page header, Services grid, Image and text (both sides), Testimonials, Latest posts and Call to action.
- Starter page patterns offered when creating a page: Home, About, Services, and Contact (when Fluent Forms is active).
- `front-page.html` template so a fresh install shows a business homepage.
- Colour palette style variations: Ocean and Forest.
- Quote block styling in `theme.json`; placeholder illustration for image sections.

### Removed
- FAQ and Testimonial custom post types (they had no front-end output). Use the FAQ accordion and Testimonials patterns instead.

## [4.1.0] - 2026-11-03
### Added
- Fluent Forms integration (`App/Integrations/FluentForms.php`), active only when the free Fluent Forms plugin is installed: submit buttons use the theme's button styles, form fields use theme fonts/colours, and a new **Contact** pattern embeds the contact form.

### Removed
- Gravity Forms submit button override (`App/Theme/GravityFormsOverrides.php`).

## [4.0.0] - 2026-11-03
### Changed
- Rebuilt as a full-site-editing block theme. Templates (`/templates`), template parts (`/parts`) and patterns (`/patterns`) are editable in Appearance > Editor; colours, fonts, spacing and button styles live in `theme.json`.
- Requires WordPress 6.6+ and PHP 8.0+.
- Theme no longer needs `composer install` or a build step to run; a small PSR-4 autoloader in `functions.php` replaces Composer's.
- `[button]` and `[tooltip]` shortcodes now output core button markup / native tooltips and escape their attributes.
- Gravity Forms submit button uses core button styling and the form's own button text.
- Testimonial post type now supports the editor and featured image; all theme post types are available in the block editor (`show_in_rest`).

### Added
- Patterns replacing the ACF page-builder modules: Hero, Content area, Content columns, Image, plus FAQ accordion and a Landing page starter.
- "Page Builder (full width, no title)" page template, replacing `templates/page-builder.php`.
- Settings > Site Scripts page, replacing the ACF "Additional Scripts" options.
- `wp-starter/copyright` block binding for an always-current footer copyright year.
- Block styles: "White" button, "Dark section" group, "Eyebrow" text.
- Theme logo and favicon are used as fallbacks until a Site Logo / Site Icon is set.

### Removed
- Advanced Custom Fields / `vinkla/extended-acf` dependency, all field groups and the options page.
- Classic PHP templates, nav walker, sidebar, Bootstrap, Slick, Bootstrap Icons, SCSS sources and the Gulp/Yarn build.

## [3.5.1] - 2023-09-22
### Changed
- Removed all Camping World references
  - `CW` namespace and package are now `Starter`
  - `cw-starter` text domain is now `wp-starter`
  - all `CW_*` constants now are `STARTER_*`

## [3.5.0] - 2022-08-30
### Changed
- Switched from `wordplate/extended-acf` to `vinkla/extended-acf` for ACF support since Composer was saying the former was abandoned and suggested the new one.

## [3.4.0] - 2022-08-30
### Added
- Added Header::class with two helper functions to get the logo and favicon.
- Added default header logo
- WordPress blue colors added as variables

### Changed
- Moved all Bootstrap @import statements to the vendors/bootstrap.scss file.
- Moved Google Fonts to _base.scss since an enqueue is not working when there are two fonts (believed to be a google issue).
- Yarn/npm package cleanup and updates
- Removed some older styles from header.scss

## [3.3.0] - 2022-05-26
### Added
- Added UserCapabilities::class for user capability adjustments
- Allowed the editor and wpseo_manager roles to gain access to a limited version of the Appearance menu so they can at a minimum adjust nav menus

## [3.2.0] - 2022-05-16
### Changed
- Replaced outdated and unsupported sass-lint with stylelint
- Yarn/npm package cleanup and updates

## [3.1.0] - 2022-03-02
### Added
- Add ACF::isAcfFieldKeyRow() helper method to determine if a meta_key and meta_value pair constitute an ACF Field Key Row 
- Add ACF::transform() helper method to transform arrays returned by get_post_meta() into the same shape as ACF::getPostMeta arrays

### Changed
- Changed ACF::getPostMeta() to use get_post_meta() internally rather than a custom SQL statement

## [3.0.0] - 2022-02-22
### Added
- PHPCS annotated ruleset

### Changed
- Updated wordplate/acf to v 11.2.0
- Yarn/NPM package tooling updates
- Yarn 3 support
- Minor i18n fixes

## [2.4.0] - 2019-03-29
### Changed
- Updated Gulp to v4

### Added
- Added PHP CodeSniffer to gulp tasks and builds.

## [2.3.2] - 2018-10-26
### Changed
- Updated Bootstrap to 4.1.3.

## [2.3.2] - 2018-10-25
### Added
- Post Types and Taxonomies classes for consistent object registration.

### Removed
- Environment file. Will be handled in root directory in the future.

## [2.3.1] - 2018-10-16
- Fix SQL query in getPostMeta() where the '_' was treated as a wildcard pattern.

## [2.3.0] - 2018-05-07
- Wrap ACF PHP field exports in text domain.

## [2.2.0] - 2018-01-15
### Added
- ACF Pro dependency
- Page Builder template

## [2.1.1] - 2017-11-07
### Added
- ACF Helper function `getPostMeta()` to more efficiently get post meta fields from the DB.

### Changed
- Updated vendor autoload require to not interfere with vendor directories in the root.

## [2.1.0] - 2017-10-09
### Added
- Sass Lint task in Gulp

## [2.0.3] - 2017-10-09
### Added
- Transients class to APP/Core to help standardized data caching.

## [2.0.2] - 2017-10-03
### Added
- Added Yarn package manager to replace Bower

### Changed
- Default JS module in `assets/themes/` since we no longer have fluidVids as a package option.

### Removed
- Removed Bower dependencies

## [2.0.1] - 2017-09-26
### Changed
- Fixed sidebar widget markup elements

### Removed
- Removed leftover hybrid core elements

## [2.0.0] - 2017-08-23
### Removed
- Hybrid Core Framework
- Build assets that were in .gitignore

## [1.0.1] - 2017-01-31
### Added
- Media Class to be used when registering additional image sizes
