<?php

/**
 * The Primary Site navigation
 *
 * @package Starter
 */

use Starter\App\Menus\PrimaryMenuWalker;

wp_nav_menu(
    [
        'theme_location'  => 'primary',
        'menu_class'      => 'navbar-nav navbar__menu',
        'container_class' => 'navbar__menu-wrapper',
        'container_id'    => 'primary-menu',
        'fallback_cb'     => false,
        'depth'           => 2,
        'walker'          => new PrimaryMenuWalker()
    ]
);
