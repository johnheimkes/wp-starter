<?php

/**
 * ThemeSupports class file.
 *
 * @package Starter\App\Theme
 */

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class ThemeSupports
 *
 * Responsible for adding theme supports.
 */
class ThemeSupports implements WordPressHooks
{
    /**
     * Add class hooks.
     *
     * @return void
     */
    public function addHooks(): void
    {
        add_action('after_setup_theme', [$this, 'addSupports']);
    }

    /**
     * Add theme supports.
     *
     * @return void
     */
    public function addSupports(): void
    {
        // Let WordPress manage the document title.
        add_theme_support('title-tag');

        // Add automatic feed links in header
        add_theme_support('automatic-feed-links');

        // Add Post Thumbnail Image sizes and support
        add_theme_support('post-thumbnails');

        // Switch default core markup to output valid HTML5.
        add_theme_support(
            'html5',
            [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
            ]
        );
    }
}
