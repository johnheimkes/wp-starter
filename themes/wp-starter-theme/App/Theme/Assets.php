<?php

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Assets
 *
 * Loads the theme stylesheet on the front end and in the editor.
 *
 * Fonts: Montserrat and Lato are self-hosted in assets/fonts and declared as
 * fontFace entries in theme.json, so WordPress outputs the @font-face rules
 * (front end and editor) and no request goes to a third-party font service.
 * The main body font file is preloaded to speed up first render.
 *
 * @package Starter\App\Theme
 */
class Assets implements WordPressHooks
{
    /**
     * Font files to preload, relative to the theme directory.
     *
     * Only the Latin subset of the primary font is preloaded; other files load
     * on demand via unicode-range.
     */
    public const PRELOAD_FONTS = [
        'assets/fonts/montserrat-latin.woff2',
    ];

    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles']);
        add_action('after_setup_theme', [$this, 'addEditorStyles']);
        add_action('wp_head', [$this, 'preloadFonts'], 1);
        add_filter('render_block_core/group', [$this, 'enqueueCarouselScript'], 10, 2);
        add_filter('render_block_core/cover', [$this, 'prioritiseHeroImage'], 10, 2);
    }

    /**
     * Load the carousel script only on pages that use the Carousel or Slider
     * group style (see App/Blocks/BlockStyles.php and assets/js/theme.js).
     *
     * @param string $content Rendered block.
     * @param array  $block   Parsed block.
     */
    public function enqueueCarouselScript(string $content, array $block): string
    {
        $class = (string) ($block['attrs']['className'] ?? '');

        if (preg_match('/\bis-style-(carousel|slider)\b/', $class)) {
            wp_enqueue_script(
                'wp-starter-theme',
                get_theme_file_uri('assets/js/theme.js'),
                [],
                self::version('assets/js/theme.js'),
                ['in_footer' => true, 'strategy' => 'defer']
            );
        }

        return $content;
    }

    /**
     * Load the hero image first.
     *
     * The first full-width Cover block with a background image on a page is
     * almost always the hero, and its image is usually what the browser paints
     * last (the Largest Contentful Paint). WordPress can't tell a template's
     * cover is above the fold, so it may leave it unprioritised or even lazy.
     * Mark that one image `fetchpriority="high"` and never lazy.
     *
     * @param string $content Rendered block.
     * @param array  $block   Parsed block.
     */
    public function prioritiseHeroImage(string $content, array $block): string
    {
        static $done = false;

        if ($done || is_admin() || ($block['attrs']['align'] ?? '') !== 'full') {
            return $content;
        }

        $tags = new \WP_HTML_Tag_Processor($content);

        if ($tags->next_tag(['tag_name' => 'IMG', 'class_name' => 'wp-block-cover__image-background'])) {
            $tags->set_attribute('fetchpriority', 'high');
            $tags->remove_attribute('loading');
            $tags->set_attribute('decoding', 'async');
            $done = true;

            return $tags->get_updated_html();
        }

        return $content;
    }

    /**
     * Front-end styles.
     */
    public function enqueueStyles(): void
    {
        wp_enqueue_style(
            'wp-starter',
            get_stylesheet_uri(),
            [],
            self::version('style.css')
        );
    }

    /**
     * Cache-busting version for a theme file: its modification time, so
     * browsers fetch it again whenever it changes (falls back to the theme version).
     *
     * @param string $file Path relative to the theme directory.
     */
    public static function version(string $file): string
    {
        $path = get_theme_file_path($file);

        return file_exists($path) ? (string) filemtime($path) : (string) wp_get_theme()->get('Version');
    }

    /**
     * Editor styles so the editor matches the front end.
     */
    public function addEditorStyles(): void
    {
        add_editor_style('style.css');
    }

    /**
     * Preload the primary font so text renders in Montserrat sooner.
     */
    public function preloadFonts(): void
    {
        $fonts = (array) apply_filters('starter/preload_fonts', self::PRELOAD_FONTS);

        foreach ($fonts as $font) {
            printf(
                '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
                esc_url(get_theme_file_uri($font))
            );
        }
    }
}
