# Change Log
All notable changes to the WordPress Starter Core plugin are documented here.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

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
