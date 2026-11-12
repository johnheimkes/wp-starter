<?php

declare(strict_types=1);

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Setup
 *
 * Theme supports and general front-end behaviour.
 *
 * @package Starter\App\Theme
 */
class Setup implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('after_setup_theme', [$this, 'addSupports']);
        add_action('init', [$this, 'registerPatternCategories']);
    }

    /**
     * Add theme supports.
     *
     * Block themes get title-tag, html5, post-thumbnails, feed links,
     * responsive embeds, etc. automatically. Only extras go here.
     */
    public function addSupports(): void
    {
        add_theme_support('editor-styles');
        add_theme_support('custom-logo', [
            'height'      => 70,
            'width'       => 300,
            'flex-height' => true,
            'flex-width'  => true,
        ]);
    }


    /**
     * Register a pattern category so the theme's patterns are grouped
     * together in the inserter.
     */
    public function registerPatternCategories(): void
    {
        register_block_pattern_category('wp-starter', [
            'label'       => __('Starter Theme', 'wp-starter-theme'),
            'description' => __('Sections from the WP Starter Theme.', 'wp-starter-theme'),
        ]);
    }
}
