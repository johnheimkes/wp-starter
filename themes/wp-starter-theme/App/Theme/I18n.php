<?php

/**
 * I18n class file.
 *
 * @package Starter\App\Theme
 */

declare(strict_types=1);

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class I18n
 *
 * Responsible for loading the theme text domain.
 */
class I18n implements WordPressHooks
{
    /**
     * Add class hooks.
     *
     * @return void
     */
    public function addHooks(): void
    {
        add_action('after_setup_theme', [$this, 'loadThemeTextdomain']);
    }

    /**
     * Theme localization.
     *
     * @return void
     */
    public function loadThemeTextdomain(): void
    {
        load_theme_textdomain(
            'wp-starter-theme',
            STARTER_THEME_DIR . '/languages'
        );
    }
}
