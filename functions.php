<?php
/**
 * Functions and definitions
 *
 * @package CW
 */

use CW\App\Core\Init;
use CW\App\Setup;
use CW\App\Scripts;
use CW\App\Media;
use CW\App\Shortcodes;
use CW\App\Archive\Blog;
use CW\App\Fields\ACF;
use CW\App\Fields\Options;
use CW\App\Fields\Modules;
use CW\App\Fields\FieldGroups\AboutPageFieldGroup;
use CW\App\Fields\FieldGroups\BlogPageFieldGroup;
use CW\App\Fields\FieldGroups\ContactUsFieldGroup;
use CW\App\Fields\FieldGroups\GetStartedFieldGroup;
use CW\App\Fields\FieldGroups\SiteOptionsFieldGroup;
use CW\App\Fields\FieldGroups\PageBuilderFieldGroup;
use CW\App\Fields\FieldGroups\TestimonialFieldGroup;
use CW\App\Fields\FieldGroups\LeadershipFieldGroup;
use CW\App\Fields\FieldGroups\OurWorkFieldGroup;
use CW\App\Fields\FieldGroups\RepsFieldGroup;
use CW\App\PostTypes\Rep;
use CW\App\PostTypes\Faq;
use CW\App\PostTypes\Testimonial;
use CW\App\PostTypes\Leadership;
use CW\App\GoodSamRepsUtil;
use CW\App\Theme\Integrations;

/**
 * Define Theme Version
 * Define Theme directories
 */
define('THEME_VERSION', '2.6.2');
define('CW_THEME_DIR', trailingslashit(get_template_directory()));
define('CW_THEME_PATH_URL', trailingslashit(get_template_directory_uri()));

// Require Autoloader
require_once CW_THEME_DIR . 'vendor/autoload.php';

/**
 * Theme Setup
 */
add_action('after_setup_theme', function () {

    (new Init())
        ->add(new Setup())
        ->add(new Scripts())
        ->add(new Media())
        ->add(new Shortcodes())
        ->add(new ACF())
        ->add(new Options())
        ->add(new Modules())
        ->add(new AboutPageFieldGroup())
        ->add(new BlogPageFieldGroup())
        ->add(new ContactUsFieldGroup())
        ->add(new GetStartedFieldGroup())
        ->add(new SiteOptionsFieldGroup())
        ->add(new PageBuilderFieldGroup())
        ->add(new TestimonialFieldGroup())
        ->add(new LeadershipFieldGroup())
        ->add(new OurWorkFieldGroup())
        ->add(new RepsFieldGroup())
        ->add(new Rep())
        ->add(new Faq())
        ->add(new Testimonial())
        ->add(new Leadership())
        ->add(new GoodSamRepsUtil())
        ->add(new Blog())
        ->add(new Integrations())
        ->initialize();

    // Translation setup
    load_theme_textdomain('cw-starter', CW_THEME_DIR . '/languages');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Add automatic feed links in header
    add_theme_support('automatic-feed-links');

    // Add Post Thumbnail Image sizes and support
    add_theme_support('post-thumbnails');

    // Switch default core markup to output valid HTML5.
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ]);
});
