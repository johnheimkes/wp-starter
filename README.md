# WordPress Starter Theme

A full-site-editing **block theme** starter for WordPress. Everything visual (templates, header, footer, colours, typography, buttons) is editable in **Appearance → Editor**, and page layouts are built from block patterns. No page-builder plugin and no build step required.

Requires WordPress 6.6+ and PHP 8.0+.

> Looking for the classic, ACF-powered version? It's tagged [`v1`](https://github.com/johnheimkes/wp-starter-theme/tree/v1).

## Getting started

1. Copy or clone the theme into `wp-content/themes/` and activate it.
2. Open **Appearance → Editor** to set the logo, menus, colours and fonts.
3. Create a page, choose the **Landing page** pattern (or insert patterns from the **Starter Theme** category), and set the template to **Page Builder (full width, no title)** for edge-to-edge sections.

## Structure

```
theme.json          Global settings & styles: palette, fonts, sizes, spacing, layout, buttons
style.css           Theme header + the few rules theme.json can't express
functions.php       PSR-4 autoloader + hook registration
templates/          index, home, single, page, page-builder, archive, search, 404
parts/              header, footer
patterns/           hero, content-area, content-columns, image, faq, footer, page-landing, posts-grid
styles/             Block style variations (button "White", group "Dark section")
App/                PHP classes (Starter\App namespace)
assets/images/      Default logo and favicon
```

## Where the old ACF features went

| Classic (v1, ACF)                  | Block theme (v4)                                                    |
|-----------------------------------|---------------------------------------------------------------------|
| Page Builder template + modules   | **Page Builder** template + patterns                                |
| Hero module (image/MP4/S3 video)  | **Hero** pattern (Cover block; image, uploaded video or video URL)  |
| Content Area module               | **Content area** pattern                                            |
| Content Columns module            | **Content columns** pattern (Columns block, up to 4+ columns)       |
| Image module                      | **Image** pattern                                                   |
| Options → Branding: header logo   | Site Logo block (falls back to `assets/images/main-logo.svg`)       |
| Options → Branding: favicon       | Settings → General → Site Icon (falls back to `assets/images/favicon.svg`) |
| Options → Footer                  | Footer template part: text, Social Icons and Navigation blocks      |
| Footer copyright option           | `wp-starter/copyright` block binding (current year, auto-updating)  |
| Options → Additional Scripts      | **Settings → Site Scripts**                                         |
| `.btn--white`                     | Button block style **White**                                        |
| Primary / Footer menu locations   | Navigation blocks in the header and footer parts                    |

FAQ and Testimonial post types, the `[button]` / `[tooltip]` shortcodes, SVG uploads and the editor role capabilities are all still included.

## Forms (Fluent Forms)

The theme integrates with the free [Fluent Forms](https://wordpress.org/plugins/fluentform/) plugin, which replaces Gravity Forms. Nothing loads unless the plugin is active. When it is:

- Submit buttons use the theme's button styles from `theme.json` (Fluent Forms' own button colours are turned off), and fields pick up the theme font and colours.
- A **Contact** pattern (Starter Theme category) places contact details beside the contact form. It uses the oldest published form, which is the "Contact Form Demo" Fluent Forms creates on activation. To use a different form:

```php
add_filter('starter/contact_form_id', fn () => 3);
```

Add a form anywhere else with the **Fluent Forms** block.

## Fonts

Montserrat and Lato load from Google Fonts, as in v1. To self-host them, install the fonts through **Editor → Styles → Typography → Manage fonts**, then disable the Google request:

```php
add_filter('starter/google_fonts_url', '__return_empty_string');
```

## Copyright line

The footer copyright paragraph is bound to a theme source. To change the text after the year, edit the paragraph in the Code editor:

```html
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/copyright","args":{"text":"Acme Inc. All rights reserved."}}}}} -->
<p></p>
<!-- /wp:paragraph -->
```

## Coding standards (optional)

PHP CodeSniffer is still configured for development:

```
composer install
composer lint
composer format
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
