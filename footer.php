<?php
/**
 * The template for displaying the footer.
 *
 * @package CW
 */

use CW\App\Fields\ACF;
use CW\App\Fields\Options;
use CW\App\Fields\Util;
use CW\App\Media;
use CW\App\Theme\Footer;

// Get site options
$options = Options::getSiteOptions();

// Footer Top
$top_logo = ACF::getField('footer-top_logo', $options);
$phone    = ACF::getField('footer-top_phone', $options);
$email    = ACF::getField('footer-top_email', $options);
$form_id  = ACF::getField('footer-top_newsletter-form-id', $options);

// Footer Bottom
$bottom_logo  = ACF::getField('footer-bottom_bottom-logo', $options);
$partner_logo = ACF::getField('footer-bottom_partnership-logo', $options);
$facebook     = ACF::getField('footer-bottom_facebook-url', $options);
$twitter      = ACF::getField('footer-bottom_twitter-url', $options);
$pinterest    = ACF::getField('footer-bottom_pinterest-url', $options);
$instagram    = ACF::getField('footer-bottom_instagram-url', $options);

$socials = [
    'facebook'  => $facebook,
    'twitter'   => $twitter,
    'pinterest' => $pinterest,
    'instagram' => $instagram
];
?>

<footer class="footer" role="contentinfo">
    <div class="footer__top">
        <div class="container">
            <div class="footer__top__columns">
                <div class="footer__top__column column__brand">
                    <?php
                    if (! empty($top_logo)) {
                        printf(
                            '<div class="footer__top-brand-logo">%1$s</div>',
                            Util::getImageHTML(
                                Media::getAttachmentByID($top_logo),
                                'medium_large'
                            )
                        );
                    }
                    ?>
                    <div class="footer__top__contact">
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
                </div>
                <div class="footer__top__column column__menus">
                    <?php
                    wp_nav_menu([
                        'theme_location'  => 'footer_col_1',
                        'menu_class'      => 'footer__top__menu',
                        'container_class' => 'footer__top__menu-wrapper',
                        'depth'           => 1
                    ]);

                    wp_nav_menu([
                        'theme_location'  => 'footer_col_2',
                        'menu_class'      => 'footer__top__menu',
                        'container_class' => 'footer__top__menu-wrapper',
                        'depth'           => 1
                    ]);

                    wp_nav_menu([
                        'theme_location'  => 'footer_col_3',
                        'menu_class'      => 'footer__top__menu',
                        'container_class' => 'footer__top__menu-wrapper',
                        'depth'           => 1
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container">
            <div class="footer__wrapper">
                <div class="footer__left">
                    <div class="footer__brand">
                        <?php
                        if (! empty($bottom_logo)) {
                            printf(
                                '<div class="footer__brand-logo">%1$s</div>',
                                Util::getImageHTML(
                                    Media::getAttachmentByID($bottom_logo),
                                    'medium_large'
                                )
                            );
                        }

                        if (! empty($partner_logo)) {
                            printf(
                                '<div class="footer__brand-partner">%1$s</div>',
                                Util::getImageHTML(
                                    Media::getAttachmentByID($partner_logo),
                                    'medium_large'
                                )
                            );
                        }
                        ?>
                    </div>
                    <?php if (! empty($socials)) : ?>
                        <div class="footer__socials">
                            <?php foreach ($socials as $key => $link) : ?>
                                <a href="<?php echo esc_url($link); ?>" title="<?php echo $key; ?> url" target="_blank">
                                    <?php
                                    $url = CW_THEME_PATH_URL . '/assets/images/' . $key . '.svg';

                                    $context_options = [
                                        "ssl" => [
                                            "verify_peer"      => false,
                                            "verify_peer_name" => false,
                                        ],
                                    ];
                                    echo file_get_contents($url, false, stream_context_create($context_options));
                                    ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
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
            </div>
            <div class="footer__copyright">
                <?php echo Footer::getCopyright(); ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
