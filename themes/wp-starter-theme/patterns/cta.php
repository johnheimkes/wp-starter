<?php
/**
 * Title: Call to action
 * Slug: wp-starter/cta
 * Categories: wp-starter, call-to-action
 * Keywords: cta, call to action, banner, contact
 * Viewport Width: 1400
 * Description: Full-width coloured banner with a headline, short text and two buttons.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"secondary-dark","textColor":"white","layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull has-white-color has-secondary-dark-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textColor":"white","style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color"><?php esc_html_e('Ready to get started?', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e('Tell us about your project and we will get back to you within one business day.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact us', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-white"} -->
<div class="wp-block-button is-style-white"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/services/')); ?>"><?php esc_html_e('View services', 'wp-starter-theme'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
