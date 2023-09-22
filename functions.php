<?php

/**
 * Functions and definitions
 *
 * @package Starter
 */

use Starter\App\Core\Init;
use Starter\App\Fields\ACF;
use Starter\App\Fields\Editor;
use Starter\App\Fields\FieldGroups\PageBuilderFieldGroup;
use Starter\App\Fields\FieldGroups\SiteOptionsFieldGroup;
use Starter\App\Fields\Modules;
use Starter\App\Fields\Options;
use Starter\App\FieldTypes\JavaScriptEditorHook;
use Starter\App\Media;
use Starter\App\PostTypes\Faq;
use Starter\App\PostTypes\Testimonial;
use Starter\App\Scripts;
use Starter\App\Setup;
use Starter\App\Shortcodes;
use Starter\App\Theme\I18n;
use Starter\App\Theme\Integrations;
use Starter\App\Theme\ThemeSupports;
use Starter\App\Theme\UserCapabilities;

/**
 * Define Theme Version
 * Define Theme directories
 */
const THEME_VERSION = '3.5.1';
define('STARTER_THEME_DIR', trailingslashit(get_template_directory()));
define('STARTER_THEME_PATH_URL', trailingslashit(get_template_directory_uri()));

// Require Autoloader
require_once STARTER_THEME_DIR . 'vendor/autoload.php';

(new Init())
    ->add(new ACF())
    ->add(new Editor())
    ->add(new Faq())
    ->add(new I18n())
    ->add(new Integrations())
    ->add(new JavaScriptEditorHook())
    ->add(new Media())
    ->add(new Modules())
    ->add(new Options())
    ->add(new PageBuilderFieldGroup())
    ->add(new Scripts())
    ->add(new Setup())
    ->add(new Shortcodes())
    ->add(new SiteOptionsFieldGroup())
    ->add(new Testimonial())
    ->add(new ThemeSupports())
    ->add(new UserCapabilities())
    ->initialize();
