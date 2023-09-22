<?php

/**
 * The template for displaying the footer.
 *
 * @package Starter
 */

use Starter\App\Fields\ACF;
use Starter\App\Fields\Options;
use Starter\App\Fields\Util;
use Starter\App\Media;
use Starter\App\Theme\Footer;

// Get site options
$options = Options::getSiteOptions();

$top_logo = ACF::getField('footer_logo', $options);
$phone    = ACF::getField('phone', $options);
$email    = ACF::getField('email', $options);
?>

<footer class="footer" role="contentinfo">
    <div class="container">
        <?php
        if (! empty($top_logo)) {
            printf(
                '<div class="footer__logo">%1$s</div>',
                Util::getImageHTML(
                    Media::getAttachmentByID($top_logo),
                    'medium_large'
                )
            );
        }
        ?>

        <div class="footer__contact">
            <ul>
                <?php
                if (! empty($phone)) {
                    printf(
                        '<li><span class="icon-phone icon-footer"></span><a href="tel:%2$s" class=footer__contact-phone">%1$s</a></li>',
                        esc_html($phone),
                        preg_replace('/[^0-9]/', '', $phone)
                    );
                }

                if (! empty($email)) {
                    printf(
                        '<li><span class="icon-email icon-footer"></span><a href="mailto:%1$s" class="footer__contact-email">%1$s</a></li>',
                        sanitize_email($email)
                    );
                }
                ?>
            </ul>
        </div>

        <div class="footer__right">
            <?php
            wp_nav_menu([
                'theme_location'  => 'footer',
                'menu_class'      => 'footer__menu',
                'container_class' => 'footer__menu-wrapper',
                'depth'           => 1
            ]);
            ?>
        </div>

        <div class="footer__copyright">
            <?php echo Footer::getCopyright(); ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
