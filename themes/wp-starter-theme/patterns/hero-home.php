<?php
/**
 * Title: Homepage hero
 * Slug: wp-starter/hero-home
 * Categories: wp-starter, banner, featured
 * Keywords: hero, home, banner, intro
 * Viewport Width: 1400
 * Description: Large homepage introduction with a headline, supporting text and two buttons. Add a background image or video from the Cover block toolbar, then lower the overlay opacity so it shows through.
 *
 * @package Starter
 */
?>
<!-- wp:cover {"dimRatio":100,"overlayColor":"secondary-dark","minHeight":640,"minHeightUnit":"px","isDark":true,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-secondary-dark-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"white","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-white-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('Welcome', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"white","fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size"><?php esc_html_e('Helping local businesses grow with confidence', 'wp-starter-theme'); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"white","fontSize":"large"} -->
<p class="has-white-color has-text-color has-large-font-size"><?php esc_html_e('One or two sentences about what you do, who you do it for and why customers choose you.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Get a free quote', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-white"} -->
<div class="wp-block-button is-style-white"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/services/')); ?>"><?php esc_html_e('Our services', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
