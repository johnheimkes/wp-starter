<?php

declare(strict_types=1);

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;
use Starter\App\Media;

/**
 * Class Branding
 *
 * Replaces the old ACF "Branding" options:
 * - Header logo => core Site Logo block (Appearance > Editor, or Settings > General).
 *   Until a logo is set, a neutral placeholder is shown: the mark in
 *   assets/images/main-logo.svg (coloured by the palette) beside the site title.
 * - Favicon => core Site Icon (Settings > General).
 *   Until an icon is set, the theme's assets/images/favicon.svg is used.
 *
 * @package Starter\App\Theme
 */
class Branding implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_filter('render_block_core/site-logo', [$this, 'defaultLogo'], 10, 2);
        add_action('wp_head', [$this, 'defaultFavicon'], 5);
    }

    /**
     * Fall back to the theme logo when no custom logo is set.
     *
     * The Site Logo block renders nothing on the front end when there is no logo.
     *
     * @param string $block_content Rendered block markup.
     * @param array  $block         Block data.
     *
     * @return string
     */
    public function defaultLogo(string $block_content, array $block): string
    {
        if ('' !== trim($block_content) || has_custom_logo()) {
            return $block_content;
        }

        $svg = Media::getSvg('main-logo');

        if (! $svg) {
            return $block_content;
        }

        // Drop the XML prolog / doctype so the SVG can be inlined.
        $svg = preg_replace('/^.*?(<svg\b)/s', '$1', $svg);
        $svg = preg_replace('/<svg\b/', '<svg role="img" aria-hidden="true" focusable="false"', $svg, 1);

        $is_link = ! isset($block['attrs']['isLink']) || $block['attrs']['isLink'];
        $classes = 'wp-block-site-logo';

        if (! empty($block['attrs']['className'])) {
            $classes .= ' ' . $block['attrs']['className'];
        }

        $name = sprintf('<span class="starter-default-logo__name">%s</span>', esc_html(get_bloginfo('name')));

        if ($is_link) {
            $inner = sprintf(
                '<a href="%1$s" class="custom-logo-link starter-default-logo" rel="home">%2$s%3$s</a>',
                esc_url(home_url('/')),
                $svg,
                $name
            );
        } else {
            $inner = sprintf('<span class="starter-default-logo">%1$s%2$s</span>', $svg, $name);
        }

        return sprintf('<div class="%1$s">%2$s</div>', esc_attr($classes), $inner);
    }

    /**
     * Fall back to the theme favicon when no Site Icon is set.
     */
    public function defaultFavicon(): void
    {
        if (has_site_icon()) {
            return;
        }

        printf(
            '<link rel="icon" type="image/svg+xml" href="%s">' . "\n",
            esc_url(STARTER_THEME_PATH_URL . 'assets/images/favicon.svg')
        );
    }
}
