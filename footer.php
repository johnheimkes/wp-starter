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
$top_logo = ACF::getField('footer_logo', $options);
$phone    = ACF::getField('phone', $options);
$email    = ACF::getField('email', $options);

// Footer Bottom
$facebook     = ACF::getField('socials_facebook-url', $options);
$twitter      = ACF::getField('socials_twitter-url', $options);
$pinterest    = ACF::getField('socials_pinterest-url', $options);
$instagram    = ACF::getField('socials_instagram-url', $options);

$socials = [
    'facebook'  => $facebook,
    'twitter'   => $twitter,
    'pinterest' => $pinterest,
    'instagram' => $instagram
];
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
