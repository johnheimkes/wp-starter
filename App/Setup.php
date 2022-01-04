<?php

namespace CW\App;

use CW\App\Interfaces\WordPressHooks;

/**
 * Class Setup
 *
 * @package CW\App
 */
class Setup implements WordPressHooks
{

    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('init', [$this, 'registerMenus']);
        add_action('widgets_init', [$this, 'registerSidebars'], 5);
        add_action('after_setup_theme', [$this, 'adminBarCheck']);
    }

    /**
     * Registers nav menu locations.
     */
    public function registerMenus()
    {
        register_nav_menu('primary', __('Primary', 'cw-starter'));
        register_nav_menu('footer', __('Footer Bottom', 'cw-starter'));
        register_nav_menu('footer_col_1', __('Footer Column 1', 'cw-starter'));
        register_nav_menu('footer_col_2', __('Footer Column 2', 'cw-starter'));
        register_nav_menu('footer_col_3', __('Footer Column 3', 'cw-starter'));
    }

    /**
     * Registers sidebars.
     */
    public function registerSidebars()
    {
        register_sidebar(
            [
                'id'            => 'primary',
                'name'          => __('Sidebar', 'cw-starter'),
                'description'   => __('Main sidebar area displayed on right side of page via trigger.', 'cw-starter'),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget'  => '</div>',
            ]
        );
    }

    /**
     * Hide admin bar from all non-admins
     */
    public function adminBarCheck()
    {
        if (! current_user_can('administrator') && ! is_admin()) {
            show_admin_bar(false);
        }
    }
}
