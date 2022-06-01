<?php

use CW\App\Fields\Options;
use CW\App\Fields\Util;
use CW\App\Media;

$logo = Options::getSiteOption('header-logo');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="icon" type="image/svg+xml" href="<?php echo CW_THEME_PATH_URL; ?>assets/images/GS-Favicon.svg">

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- skip to main content -->
<a href="#primary" class="screen-reader-text"><?php _e('Skip to Main Content', 'cw-starter'); ?></a>

<header id="masthead" class="header" role="banner">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <div class="navbar__wrapper">
                <a class="navbar__brand" href="<?php echo home_url(); ?>" title="<?php bloginfo('name'); ?>">
                    <?php
                    if (! empty($logo)) {
                        echo Util::getImageHTML(
                            Media::getAttachmentByID($logo),
                            'full',
                            ['class' => 'header__logo']
                        );
                    }
                    ?>
                </a>
                <button class="navbar__toggle" type="button" data-toggle="mobile-menu" data-target="#primary-menu"
                        aria-controls="primary-menu" aria-expanded="false"
                        aria-label="<?php _e('Toggle navigation', 'cw-starter'); ?>">
                    <span class="hamburger-box">
                        <i class="navbar__toggle--icon bi bi-list"></i>
                    </span>
                </button>
            </div>
            <?php
            // Loads the menu/primary.php template.
            get_template_part('menu/primary');
            ?>
        </nav>
    </div>
</header><!-- .header -->
