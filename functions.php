<?php

/**
 * Functions and definitions
 *
 * @package CW
 */

use CW\App\Core\Init;
use CW\App\Fields\ACF;
use CW\App\Fields\Editor;
use CW\App\Fields\FieldGroups\PageBuilderFieldGroup;
use CW\App\Fields\FieldGroups\SiteOptionsFieldGroup;
use CW\App\Fields\Modules;
use CW\App\Fields\Options;
use CW\App\FieldTypes\JavaScriptEditorHook;
use CW\App\Media;
use CW\App\PostTypes\Faq;
use CW\App\PostTypes\Testimonial;
use CW\App\Scripts;
use CW\App\Setup;
use CW\App\Shortcodes;
use CW\App\Theme\I18n;
use CW\App\Theme\Integrations;
use CW\App\Theme\ThemeSupports;
use CW\App\Theme\UserCapabilities;

/**
 * Define Theme Version
 * Define Theme directories
 */
define('THEME_VERSION', '3.5.0');
define('CW_THEME_DIR', trailingslashit(get_template_directory()));
define('CW_THEME_PATH_URL', trailingslashit(get_template_directory_uri()));

// Require Autoloader
require_once CW_THEME_DIR . 'vendor/autoload.php';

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
