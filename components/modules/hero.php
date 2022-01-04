<?php
/**
 * ACF Module: Hero
 *
 * @global $data
 */

use CW\App\Fields\ACF;
use CW\App\Fields\Util;

$headline       = ACF::getField('headline', $data);
$subheading     = ACF::getField('subheading', $data);
$image          = wp_get_attachment_url(ACF::getField('background_image', $data));
$video          = wp_get_attachment_url(ACF::getField('background_video-file', $data));
$video_s3       = ACF::getField('background_video-url', $data);
$btn_title      = ACF::getField('button_title', $data);
$btn_link       = get_permalink(ACF::getField('button_button-link', $data));
$page_anchor_id = ACF::getField('button_page-anchor', $data);

$video_url = ! empty($video) ? $video : $video_s3;
$styles    = '';
if (empty($video_url)) {
    $styles = 'style="background: url(' . esc_url($image) . ') no-repeat top center; background-size: cover;"';
}
if (!empty($page_anchor_id)) {
    $btn_link = $page_anchor_id;
}
?>


<div class="module hero" <?php echo $styles; ?>>
    <?php if (! empty($video_url)) : ?>
        <div class="hero__video">
            <div class="hero__video--fluid">
                <video playsinline autoplay muted loop poster="<?php echo esc_url($image); ?>">
                    <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                </video>
            </div>
            <span class="hero__video--overlay"></span>
        </div>
    <?php endif; ?>
    <div class="container">
        <div class="hero__content">
            <div class="hero__heading">
                <h1 class="hero__page-title hdg hdg--5"><?php the_title(); ?></h1>
                <?php
                if (! empty($headline)) {
                    echo nl2br(Util::getHTML(
                        $headline,
                        'h2',
                        ['class' => 'hero__headline hdg hdg--1']
                    ));
                }

                if (! empty($subheading)) {
                    echo nl2br(Util::getHTML(
                        $subheading,
                        'h3',
                        ['class' => 'hero__subheading hdg hdg--3']
                    ));
                }
                ?>
            </div>
            <?php if (! empty($btn_title) && ! empty($btn_link)) : ?>
                <div class="hero__cta">
                    <?php
                    echo sprintf(
                        '<a href="%3$s" class="%2$s">%1$s</a>',
                        esc_html($btn_title),
                        'btn btn--default hero__btn',
                        esc_url($btn_link)
                    );
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
