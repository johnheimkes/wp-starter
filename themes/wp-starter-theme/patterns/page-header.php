<?php
/**
 * Title: Page header
 * Slug: wp-starter/page-header
 * Categories: wp-starter, banner, header
 * Keywords: page title, header, banner, intro
 * Viewport Width: 1400
 * Description: Compact banner with the page title and a short introduction. Use at the top of inner pages.
 *
 * @package Starter
 */
?>
<!-- wp:cover {"dimRatio":100,"overlayColor":"secondary-dark","minHeight":320,"minHeightUnit":"px","isDark":true,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);min-height:320px"><span aria-hidden="true" class="wp-block-cover__background has-secondary-dark-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:shortcode -->
[starter_breadcrumbs]
<!-- /wp:shortcode -->

<!-- wp:post-title {"level":1,"textColor":"white","style":{"typography":{"textAlign":"center"}}} /-->

<!-- wp:paragraph {"textColor":"white","fontSize":"large","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center has-white-color has-text-color has-large-font-size"><?php esc_html_e('A short introduction to this page.', 'wp-starter'); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
