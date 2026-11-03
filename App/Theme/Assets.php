<?php

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Assets
 *
 * Loads the theme stylesheet and web fonts on the front end and in the editor.
 *
 * Fonts: Montserrat and Lato are loaded from Google Fonts, as in the classic
 * theme. To self-host them instead, install them through
 * Appearance > Editor > Styles > Typography > Manage fonts, then filter
 * `starter/google_fonts_url` to return an empty string.
 *
 * @package Starter\App\Theme
 */
class Assets implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles']);
        add_action('after_setup_theme', [$this, 'addEditorStyles']);
        add_filter('wp_resource_hints', [$this, 'resourceHints'], 10, 2);
    }

    /**
     * Google Fonts stylesheet URL.
     *
     * @return string
     */
    public static function fontsUrl(): string
    {
        return (string) apply_filters(
            'starter/google_fonts_url',
            'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap'
        );
    }

    /**
     * Front-end styles.
     */
    public function enqueueStyles(): void
    {
        $fonts = self::fontsUrl();

        if ($fonts) {
            // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Remote font CSS.
            wp_enqueue_style('wp-starter-fonts', $fonts, [], null);
        }

        wp_enqueue_style(
            'wp-starter',
            get_stylesheet_uri(),
            [],
            wp_get_theme()->get('Version')
        );
    }

    /**
     * Editor styles so the editor matches the front end.
     */
    public function addEditorStyles(): void
    {
        $styles = ['style.css'];
        $fonts  = self::fontsUrl();

        if ($fonts) {
            $styles[] = $fonts;
        }

        add_editor_style($styles);
    }

    /**
     * Preconnect to Google Fonts.
     *
     * @param array  $urls          URLs to print for resource hints.
     * @param string $relation_type The relation type the URLs are printed for.
     *
     * @return array
     */
    public function resourceHints(array $urls, string $relation_type): array
    {
        if ('preconnect' === $relation_type && self::fontsUrl()) {
            $urls[] = [
                'href' => 'https://fonts.gstatic.com',
                'crossorigin',
            ];
        }

        return $urls;
    }
}
