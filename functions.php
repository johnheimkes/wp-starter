<?php

/**
 * Functions and definitions
 *
 * Block theme: templates, template parts and patterns live in /templates,
 * /parts and /patterns; global styles live in theme.json. This file only
 * wires up the PHP behaviour that a block theme still needs.
 *
 * @package Starter
 */

use Starter\App\Admin\SiteScripts;
use Starter\App\Blocks\Bindings;
use Starter\App\Blocks\BlockStyles;
use Starter\App\Core\Init;
use Starter\App\Media;
use Starter\App\PostTypes\Faq;
use Starter\App\PostTypes\Testimonial;
use Starter\App\Shortcodes;
use Starter\App\Theme\Assets;
use Starter\App\Theme\Branding;
use Starter\App\Theme\GravityFormsOverrides;
use Starter\App\Theme\I18n;
use Starter\App\Theme\Setup;
use Starter\App\Theme\UserCapabilities;

/**
 * Define Theme Version
 * Define Theme directories
 */
const THEME_VERSION = '4.0.0';
define('STARTER_THEME_DIR', trailingslashit(get_template_directory()));
define('STARTER_THEME_PATH_URL', trailingslashit(get_template_directory_uri()));

/**
 * PSR-4 autoloader for the Starter\ namespace.
 *
 * Replaces the Composer autoloader so the theme runs without `composer install`.
 * Starter\App\Theme\Setup => App/Theme/Setup.php
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Starter\\';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file     = STARTER_THEME_DIR . $relative . '.php';

    if (is_readable($file)) {
        require_once $file;
    }
});

(new Init())
    ->add(new Assets())
    ->add(new Bindings())
    ->add(new BlockStyles())
    ->add(new Branding())
    ->add(new Faq())
    ->add(new GravityFormsOverrides())
    ->add(new I18n())
    ->add(new Media())
    ->add(new Setup())
    ->add(new Shortcodes())
    ->add(new SiteScripts())
    ->add(new Testimonial())
    ->add(new UserCapabilities())
    ->initialize();
