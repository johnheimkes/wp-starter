# WP Starter

A starting point for WordPress sites, in two parts that are used together:

| Folder | What it is |
| --- | --- |
| [`themes/wp-starter-theme`](themes/wp-starter-theme) | A full-site-editing **block theme**: templates, patterns, colour schemes, fonts and styles. See its [README](themes/wp-starter-theme/README.md). |
| [`plugins/starter-core`](plugins/starter-core) | The **companion plugin**: site features that must survive a theme change, such as post types, shortcodes and SEO fallbacks. See its [readme](plugins/starter-core/readme.txt). |

The layout mirrors `wp-content`.

## Starting a new site

```
composer new-site -- "Acme Dental"
composer new-site -- "Acme Dental" --type=business --slug=acme --out="/path/to/site/wp-content"
composer new-site -- "Jane Doe" --type=portfolio
```

Choose the site type with `--type`, or answer the prompt (without `--type` and
no prompt, as in CI, it's `business`):

| Type | What you get |
| --- | --- |
| `business` | The shared theme and plugin, without the portfolio features. |
| `portfolio` | Everything, plus the Projects post type (turned on), the project templates and the portfolio patterns (portfolio intro, project grid, details and story, case study, résumé). |

The portfolio files are listed in `scripts/new-site.php`. Portfolio-only code
in shared files sits between `// portfolio:start` and `// portfolio:end`
comments, which business sites drop. Keep both up to date when adding portfolio
features.

This copies the theme and plugin to `<out>/themes/<slug>` and
`<out>/plugins/<slug>-core` (default `build/<slug>`) and renames them for the
client:

| From | To |
| --- | --- |
| Names | "Acme Dental" theme and "Acme Dental Core" plugin |
| Text domains | `acme-dental` and `acme-dental-core` |
| Block, pattern and binding names | `acme-dental/…` |
| PHP namespaces | `AcmeDental\` and `AcmeDentalCore\` |
| Versions | 1.0.0, with fresh changelogs |

Hook names (`starter/…`), CSS classes and option names stay the same, so this
documentation still applies. Activate the plugin, then the theme.

## Development

Clone the repo anywhere, then link the two folders into a local WordPress
site's `wp-content` (for example in Local):

```
ln -s /path/to/wp-starter/themes/wp-starter-theme  wp-content/themes/wp-starter-theme
ln -s /path/to/wp-starter/plugins/starter-core  wp-content/plugins/starter-core
```

Shared tooling lives at the root: `composer.json` and `composer.lock`,
`phpcs.xml.dist` (coding standards for both), `phpstan.neon.dist` (static analysis), `.editorconfig`, and `.github` (checks and Dependabot).

```
composer install
composer lint      # report
composer format    # fix what can be fixed automatically
composer analyse   # PHPStan
```

Every pull request runs **Checks** on GitHub. See
[Checks and coding standards](themes/wp-starter-theme/README.md#checks-and-coding-standards).

### PHP tests

`tests/php` holds PHPUnit tests for the logic the browser can't easily reach:
- **Plugin:** contact-details formatting and sanitising, the shortcodes, SVG upload permissions and the SEO breadcrumbs.
- **Theme:** colour-scheme helpers, carousel markup, the placeholder logo and the copyright binding.

They run inside WordPress, so point them at a test or development site with the theme and plugin active:

```
composer install
wp eval-file tests/php/run.php --path=/path/to/wordpress
```

### Browser tests

`tests/e2e` holds Playwright tests:

- `site.spec.js`: pages load cleanly, and the mobile menu, colour scheme
  toggle and slider work. Also an axe accessibility scan of the home page, a
  page with every pattern, and a regular page, in the default scheme and every
  colour preset. Serious or critical WCAG 2.2 AA problems fail the check.
- `editor.spec.js`: every template, template part and pattern parses as valid
  blocks, and the patterns page opens in the editor without being changed.
- `performance.spec.js`: page weight, request count and layout shift stay
  within a budget.

They run on GitHub against a fresh WordPress install, on the current release
and on the next one (nightly). A nightly failure is a warning, not a failed
check. To run them locally against a site with the theme and plugin active:

```
npm ci
npx playwright install chromium
wp eval-file tests/e2e/setup.php                         # creates /patterns/ and a menu
# Copy tests/e2e/preset-switcher.php into wp-content/mu-plugins for the preset scans.
WP_BASE_URL=https://your-site.local WP_USER=admin WP_PASSWORD=… npm run test:e2e
```

## Versions and releases

The theme and the plugin are versioned separately. Each has its own `CHANGELOG.md`.

To release one, bump its version (and add its changelog entry), merge, then push a tag:

```
git tag theme-v5.5.0 && git push origin theme-v5.5.0   # WP Starter Theme
git tag core-v1.5.0  && git push origin core-v1.5.0    # Starter Core
```

The **Release** workflow checks that the tag matches the version in `style.css` or
the plugin header. It builds an installable zip with a fresh translation template
(`languages/*.pot`) and publishes a GitHub release with that version's changelog as
its notes. Install the zip in any site under **Appearance → Themes → Add New** or
**Plugins → Add New → Upload**.

The same tags deploy to the public demo at <https://dev.heimk.es/wordpress/> (the
**Deploy demo** workflow): a `theme-v*` tag updates the demo's theme, a `core-v*` tag
its plugin. Only code is copied; the demo's content and settings stay as they are.
To deploy without a release, run **Actions → Deploy demo → Run workflow**.

## License

GNU General Public License v2 or later.
