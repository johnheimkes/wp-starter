<?php

/**
 * I18n class file.
 *
 * @package CW\App\Theme
 */

namespace CW\App\Theme;

use CW\App\Interfaces\WordPressHooks;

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
            'cw-starter',
            CW_THEME_DIR . '/languages'
        );
    }
}
