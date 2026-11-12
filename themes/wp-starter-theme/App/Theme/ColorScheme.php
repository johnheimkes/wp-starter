<?php

declare(strict_types=1);

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;
use WP_Theme_JSON_Resolver;

/**
 * Class ColorScheme
 *
 * Automatic dark / light mode.
 *
 * The default palette (theme.json) is Dark. While no other colour preset is
 * chosen under Appearance → Editor → Styles, the site follows the visitor's
 * system setting (prefers-color-scheme): visitors who prefer light get the
 * colours from styles/light.json. The Colour scheme toggle block
 * (blocks/color-scheme-toggle) lets them switch by hand, and the choice is
 * remembered in localStorage.
 *
 * Choosing a preset (Midnight, Sand, …) or customising the palette turns the
 * automatic switch off, so the site always shows exactly what was picked.
 *
 * Filters:
 * - `starter/auto_color_scheme` (bool) turn automatic switching on or off.
 * - `starter/light_palette` (array) slug => colour used in light mode.
 *
 * @package Starter\App\Theme
 */
class ColorScheme implements WordPressHooks
{
    /**
     * localStorage key and <html> attribute holding a manual choice.
     */
    public const STORAGE_KEY = 'starter-color-scheme';
    public const ATTRIBUTE   = 'data-color-scheme';

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'registerBlock']);
        add_action('wp_head', [$this, 'printEarlyScript'], 0);
        add_action('wp_enqueue_scripts', [$this, 'addStyles'], 20);
        add_action('enqueue_block_editor_assets', [$this, 'enqueueEditorPreview']);
    }

    /**
     * Register the Colour scheme toggle block (blocks/color-scheme-toggle).
     */
    public function registerBlock(): void
    {
        register_block_type(get_theme_file_path('blocks/color-scheme-toggle'));
    }

    /**
     * Whether the site follows the visitor's light / dark preference.
     */
    public static function isAuto(): bool
    {
        $palette = [];

        if (class_exists(WP_Theme_JSON_Resolver::class)) {
            $settings = WP_Theme_JSON_Resolver::get_user_data()->get_settings();
            $palette  = $settings['color']['palette'] ?? [];
        }

        return (bool) apply_filters('starter/auto_color_scheme', empty($palette));
    }

    /**
     * Light-mode colours, slug => colour, from styles/light.json.
     *
     * @return array<string, string>
     */
    public static function lightPalette(): array
    {
        $colors = [];
        $file   = get_theme_file_path('styles/light.json');

        if (is_readable($file)) {
            $json = wp_json_file_decode($file, ['associative' => true]);

            foreach ($json['settings']['color']['palette'] ?? [] as $color) {
                if (isset($color['slug'], $color['color'])) {
                    $colors[$color['slug']] = $color['color'];
                }
            }
        }

        return (array) apply_filters('starter/light_palette', $colors);
    }

    /**
     * Apply a remembered manual choice before the page paints, so a visitor who
     * picked light never sees a dark flash. Also wires up the toggle buttons.
     */
    public function printEarlyScript(): void
    {
        if (! self::isAuto()) {
            return;
        }

        $script = sprintf(
            '(function(){var k=%1$s,a=%2$s,d=document.documentElement,m=window.matchMedia("(prefers-color-scheme: light)");'
            . 'function get(){try{return localStorage.getItem(k)}catch(e){return null}}'
            . 'function set(v){try{v?localStorage.setItem(k,v):localStorage.removeItem(k)}catch(e){}}'
            . 'function current(){return d.getAttribute(a)||(m.matches?"light":"dark")}'
            . 'function label(){var c=current();document.querySelectorAll(".wp-block-wp-starter-color-scheme-toggle button").forEach(function(b){'
            . 'b.setAttribute("aria-label",c==="dark"?b.dataset.labelLight:b.dataset.labelDark);b.setAttribute("aria-pressed",c==="dark"?"true":"false")})}'
            . 'var s=get();if(s==="light"||s==="dark"){d.setAttribute(a,s)}'
            . 'document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest(".wp-block-wp-starter-color-scheme-toggle button");if(!b){return}'
            . 'var next=current()==="dark"?"light":"dark",system=m.matches?"light":"dark";'
            . 'if(next===system){d.removeAttribute(a);set(null)}else{d.setAttribute(a,next);set(next)}label()});'
            . 'm.addEventListener&&m.addEventListener("change",label);document.addEventListener("DOMContentLoaded",label)})();',
            wp_json_encode(self::STORAGE_KEY),
            wp_json_encode(self::ATTRIBUTE)
        );

        wp_print_inline_script_tag($script, ['id' => 'starter-color-scheme']);
    }

    /**
     * Light-mode colour variables plus the matching `color-scheme`, so form
     * controls and scrollbars follow too.
     */
    public function addStyles(): void
    {
        if (! self::isAuto()) {
            wp_add_inline_style('wp-starter', ':root{color-scheme:' . (self::isDark() ? 'dark' : 'light') . '}');

            return;
        }

        $vars = self::lightVariables();
        $attr = self::ATTRIBUTE;
        $css  = ":root{color-scheme:dark}"
            . "@media (prefers-color-scheme: light){:root:not([{$attr}=\"dark\"]){color-scheme:light;{$vars}}}"
            . ":root[{$attr}=\"light\"]{color-scheme:light;{$vars}}"
            . ":root[{$attr}=\"dark\"]{color-scheme:dark}";

        wp_add_inline_style('wp-starter', $css);
    }

    /**
     * The light palette as CSS custom properties.
     */
    public static function lightVariables(): string
    {
        $vars = '';

        foreach (self::lightPalette() as $slug => $color) {
            $vars .= sprintf('--wp--preset--color--%s:%s;', sanitize_key((string) $slug), self::cssColor((string) $color));
        }

        return $vars;
    }

    /**
     * Editor: a "Preview light colour scheme" item in the Options (⋮) menu, so
     * the default Dark scheme's light variant can be checked while editing.
     * Only while the site switches automatically (no preset chosen).
     */
    public function enqueueEditorPreview(): void
    {
        if (! self::isAuto()) {
            return;
        }

        wp_enqueue_script(
            'starter-color-scheme-preview',
            get_theme_file_uri('assets/js/editor-color-scheme.js'),
            ['wp-plugins', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-data'],
            Assets::version('assets/js/editor-color-scheme.js'),
            ['in_footer' => true]
        );

        wp_set_script_translations('starter-color-scheme-preview', 'wp-starter-theme');

        wp_add_inline_script(
            'starter-color-scheme-preview',
            'window.starterColorSchemePreview = ' . wp_json_encode([
                'css' => ':root,.editor-styles-wrapper{color-scheme:light;' . self::lightVariables() . '}',
            ]) . ';',
            'before'
        );
    }

    /**
     * Whether the active palette's page background is dark.
     */
    public static function isDark(): bool
    {
        $base = '';

        foreach (wp_get_global_settings(['color', 'palette', 'theme']) as $color) {
            if (($color['slug'] ?? '') === 'base') {
                $base = (string) $color['color'];
            }
        }

        if (! preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $base, $match)) {
            return false;
        }

        $hex = strlen($match[1]) === 3 ? preg_replace('/(.)/', '$1$1', $match[1]) : $match[1];
        [$r, $g, $b] = array_map('hexdec', str_split($hex, 2));

        return (0.299 * $r + 0.587 * $g + 0.114 * $b) < 128;
    }

    /**
     * Keep only characters that can appear in a CSS colour value.
     *
     * @param string $color Colour from a palette file.
     */
    private static function cssColor(string $color): string
    {
        return preg_replace('/[^a-zA-Z0-9#%(),.\s-]/', '', $color);
    }
}
