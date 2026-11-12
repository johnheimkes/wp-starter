<?php
/**
 * Title: Image and text (image right)
 * Slug: wp-starter/image-text-reversed
 * Categories: wp-starter, media, about
 * Keywords: about, story, image, media, text
 * Viewport Width: 1400
 * Description: An image beside a heading, text and button. Good for an "About us" or "Our story" section.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","verticalAlignment":"center","imageFill":false,"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt=""/></figure><div class="wp-block-media-text__content"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('About us', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('A small team that cares about the details', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Share the story behind your business: how it started, who you serve and what makes your approach different. Keep it short and personal.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('Learn more', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
