<?php
/**
 * Title: Hero
 * Slug: wp-starter/hero
 * Categories: wp-starter, banner, featured
 * Keywords: hero, banner, cover, video
 * Viewport Width: 1400
 * Description: Full-width banner with page title, headline, subheading and button. Replace the background with an image or an MP4 video from the Cover block toolbar, then lower the overlay opacity so it shows through.
 *
 * @package Starter
 */
?>
<!-- wp:cover {"dimRatio":100,"overlayColor":"secondary-dark","minHeight":720,"minHeightUnit":"px","contentPosition":"center center","isDark":true,"className":"starter-hero","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-cover alignfull is-dark starter-hero" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);min-height:720px"><span aria-hidden="true" class="wp-block-cover__background has-secondary-dark-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"level":1,"textColor":"white","fontSize":"small","style":{"typography":{"textAlign":"center"}}} /-->

<!-- wp:heading {"textColor":"white","fontSize":"xx-large","style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size"><?php esc_html_e('A bold headline for this page', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"white","fontSize":"large","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center has-white-color has-text-color has-large-font-size"><?php esc_html_e('A short subheading that explains what visitors will find here.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Get started', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
