<?php

use Starter\App\Theme\Header;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="icon" type="image/svg+xml" href="<?php echo Header::getFaviconUrl(); ?>">

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- skip to main content -->
<a href="#primary" class="screen-reader-text"><?php _e('Skip to Main Content', 'wp-starter'); ?></a>

<header id="masthead" class="header" role="banner">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <div class="navbar__wrapper">
                <a class="navbar__brand" href="<?php echo home_url(); ?>" title="<?php bloginfo('name'); ?>">
                    <?php echo Header::getHeaderLogo(); ?>
                </a>
                <button class="navbar__toggle" type="button" data-toggle="mobile-menu" data-target="#primary-menu"
                        aria-controls="primary-menu" aria-expanded="false"
                        aria-label="<?php _e('Toggle navigation', 'wp-starter'); ?>">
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
