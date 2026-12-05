=== Starter Core ===
Contributors: johnheimkes
Tags: starter, block theme, companion
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 8.4
Stable tag: 1.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Companion plugin for the WP Starter Theme.

== Description ==

Site features that belong to the site rather than its design, so they keep
working if the theme changes:

* Projects for portfolio sites: a Projects post type (/projects/) and Project types
  taxonomy, off until Settings → Reading → Portfolio is ticked (or the
  `starter/projects_enabled` filter returns true).
* Post type and taxonomy helpers (`StarterCore\Content\PostTypes`, `StarterCore\Content\Taxonomies`).
* `[button]` and `[tooltip]` shortcodes.
* SVG uploads for users who can post unfiltered HTML, cleaned of scripts and external references.
* SEO: Yoast SEO / Rank Math breadcrumbs in the core Breadcrumbs block, and a
  meta description, canonical and JSON-LD fallback (including Projects) when no
  SEO plugin is active.
* Settings → General → Contact details: phone, email, address and opening hours, shown in
  the theme footer (and any block connected to "Contact details") through the
  `wp-starter/contact` block binding.
* Settings → Site scripts: tracking or verification code for the head, body
  and footer.
* Editors (and Yoast SEO managers) can edit menus and site appearance; the
  front-end admin bar is shown to administrators only.

== Changelog ==

= 1.8.0 =
* SVG uploads are cleaned: scripts, event handlers and external references are removed.
* SEO fallback: CreativeWork JSON-LD on single Projects.
* Breadcrumbs: Rank Math's trail no longer nests one <nav> inside another.
* Post type labels: "View Project" (was "View Projects") and "Search Projects".

= 1.7.2 =
* SEO fallback: no meta description for password-protected posts.
* SEO fallback: plain site name and tagline in JSON-LD, and JSON-LD can't close its script element.
* Editor permissions: menu editing is granted while the plugin is active instead of being saved on the role.

= 1.7.1 =
* Site Scripts: a tip on the settings page about managing tags through one Google Tag Manager container.
* Site Scripts: Head code prints near the top of <head>.

= 1.7.0 =
* Optional Projects post type and Project types taxonomy for portfolios (Settings → Reading → Portfolio).

= 1.6.0 =
* Contact details: new Opening hours field, for the theme's Location and hours pattern.

= 1.5.0 =
* Requires PHP 8.4, up from 8.2.

= 1.4.0 =
* Renamed to Starter Core (slug and text domain `starter-core`). WordPress.org bars "wp" in plugin names and slugs. Activate the plugin again after updating.

= 1.3.1 =
* languages/ folder added; removed the unneeded load_plugin_textdomain() call.

= 1.3.0 =
* Requires PHP 8.2; strict types throughout.

= 1.2.0 =
* Renamed to WP Starter Core.
* Blocks connected to Contact details show the saved values in the editor too.
* `[button]` opens in the same tab unless `target="_blank"` is set.
* Translations load from the plugin's languages folder; release zips include `languages/wp-starter-core.pot`.

= 1.1.0 =
* Contact details setting and `wp-starter/contact` block binding.

= 1.0.0 =
* First release: features moved out of the WP Starter Theme 4.7.0.
