<?php

/**
 * Plugin Name:       Starter Core
 * Plugin URI:        https://github.com/johnheimkes/wp-starter
 * Description:       Companion plugin for the WP Starter Theme: site features that must survive a theme change (post type helpers, shortcodes, SVG uploads, SEO fallbacks, contact details, site scripts, editor permissions).
 * Version:           1.8.0
 * Requires at least: 7.0
 * Requires PHP:      8.4
 * Author:            John Heimkes
 * Author URI:        https://johnheimkes.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       starter-core
 * Domain Path:       /languages
 *
 * @package StarterCore
 */

declare(strict_types=1);

use StarterCore\Admin\SiteScripts;
use StarterCore\Admin\UserCapabilities;
use StarterCore\Content\ContactDetails;
// portfolio:start
use StarterCore\Content\Projects;
// portfolio:end
use StarterCore\Content\Shortcodes;
use StarterCore\Content\Uploads;
use StarterCore\Core\Plugin;
use StarterCore\Integrations\Seo;

if (! defined('ABSPATH')) {
    exit;
}

const STARTER_CORE_VERSION = '1.8.0';
define('STARTER_CORE_DIR', plugin_dir_path(__FILE__));
define('STARTER_CORE_URL', plugin_dir_url(__FILE__));

/**
 * PSR-4 autoloader for the StarterCore\ namespace (no Composer needed).
 * StarterCore\Content\Uploads => src/Content/Uploads.php
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'StarterCore\\';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $file = STARTER_CORE_DIR . 'src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

    if (is_readable($file)) {
        require_once $file;
    }
});

(new Plugin())
    ->add(new ContactDetails())
    // portfolio:start
    ->add(new Projects())
    // portfolio:end
    ->add(new Seo())
    ->add(new Shortcodes())
    ->add(new SiteScripts())
    ->add(new Uploads())
    ->add(new UserCapabilities())
    ->initialize();
