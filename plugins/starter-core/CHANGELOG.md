# Change Log
All notable changes to the Starter Core plugin are documented here.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [1.8.0] - 2026-12-05
### Added
- **SVG uploads are cleaned** before they are saved: only drawing elements and attributes are kept, so scripts, event handlers (`onload`, …), `foreignObject`, links to other files and external CSS references are removed. Files with a DOCTYPE, or that aren't readable SVG, are refused with a message. Turn cleaning off with `add_filter('starter/sanitize_svg_uploads', '__return_false')`.
- **SEO fallback:** CreativeWork JSON-LD on single Projects (name, URL, description, featured image, dates, project types as `genre`, and the site as `creator`). Change it with the `starter/project_schema` filter.

### Fixed
- **Breadcrumbs:** with Rank Math, its trail came wrapped in its own `<nav>` inside the block's `<nav>`, giving two navigation landmarks. Only the trail is kept now, and its `rank-math-breadcrumb` class moves to the block wrapper.
- Post type labels: "View Project" (was "View Projects"), a new "View Projects" for the archive, and "Search Projects" (was lowercase). `PostTypes::registerPostType()` now has typed parameters.

## [1.7.2] - 2026-12-05
### Fixed
- **SEO fallback:** password-protected posts and pages no longer get a meta description. Without an excerpt, the description was the start of the post content, so the protected text appeared in the page source.
- **SEO fallback:** the JSON-LD site name and tagline are plain text ("Smith & Co", was "Smith &amp; Co"), and `<` and `>` in the JSON are escaped so nothing added through `starter/schema_graph` can close the script element.
- **Editor permissions:** Editors and SEO Managers get `edit_theme_options` (menu editing) only while the plugin is active. It used to be saved on the roles, where it stayed after the plugin was deactivated; the saved copy is removed once. Change the roles with the new `starter/theme_options_roles` filter. In a block theme this capability also opens the Site Editor.

## [1.7.1] - 2026-12-04
### Changed
- **Settings → Site Scripts** suggests pasting one Google Tag Manager container and managing analytics and marketing tags there, with a link to Google's install guide.
- **Site Scripts** Head code now prints near the top of `<head>` (priority 1, was 99), where Google Tag Manager asks for it.

## [1.7.0] - 2026-12-04
### Added
- **Projects** for portfolio sites: a `project` post type (archive at `/projects/`, menu icon "Portfolio") with a hierarchical `project_type` taxonomy (`/project-type/<slug>/`). Off by default. Turn it on under **Settings → Reading → Portfolio**, or with `add_filter('starter/projects_enabled', '__return_true')`. Rewrite rules refresh when the setting changes.

## [1.6.0] - 2026-12-04
### Added
- **Opening hours** field under Settings → General → Contact details. Show it in any paragraph connected to "Contact details" with `{"fields":"hours"}`, as the theme's Location and hours pattern does. Line breaks are kept.

## [1.5.0] - 2026-12-04
### Changed
- Requires **PHP 8.4**, up from 8.2. WordPress won't activate or update the plugin on older PHP.

## [1.4.0] - 2026-12-04
### Changed
- **Breaking:** renamed to **Starter Core**, with folder, main file, slug and text domain `starter-core` (was `wp-starter-core`). WordPress.org bars "wp" in plugin names and slugs, and Plugin Check flagged both. WordPress sees the new folder as a different plugin: delete `wp-starter-core` and activate Starter Core. Settings carry over, since option names didn't change. Release zips are now `starter-core-<version>.zip`.
- Plugin URI points to the `wp-starter` repo.

## [1.3.1] - 2026-12-04
### Fixed
- `languages/` folder exists in the repo, as the `Domain Path` header says.
- Removed the `load_plugin_textdomain()` call. The plugin ships only a translation template, and WordPress loads installed translations itself.

## [1.3.0] - 2026-11-12
### Changed
- Requires **PHP 8.2**, up from 8.0. All PHP files declare `strict_types=1`, and every `addHooks()` returns `void`.
- Site scripts read their saved value as a string before output.

## [1.2.0] - 2026-11-12
### Changed
- Renamed to **WP Starter Core**. WordPress.org restricts "WordPress" in plugin names.
- `[button]` opens in the same tab by default. Set `target="_blank"` for a new tab.

### Added
- Blocks connected to **Contact details** show the saved phone, email and address in the editor, not just on the front end (`assets/contact-binding.js`).
- `Domain Path: /languages`, loaded on `init`. Release zips include `languages/wp-starter-core.pot`.

## [1.1.0] - 2026-11-12
### Added
- **Settings → General → Contact details** (phone, email, address) and the `wp-starter/contact` block binding source. Phone and email render as links. A connected block keeps its own text until a field is filled in.

## [1.0.0] - 2026-11-12
### Added
- First release, with the site features moved out of the WordPress Starter theme (4.7.0):
  - Post type and taxonomy helpers.
  - `[button]` and `[tooltip]` shortcodes.
  - SVG uploads.
  - SEO fallbacks and breadcrumbs.
  - **Settings → Site scripts.**
  - Editor permissions and the front-end admin bar setting.
- Breadcrumbs now enhance the core **Breadcrumbs** block. With Yoast SEO or Rank Math active, the block shows that plugin's trail; this replaces the `[starter_breadcrumbs]` shortcode.

### Changed
- SVG uploads are limited to users who can post unfiltered HTML. An SVG can contain script.
