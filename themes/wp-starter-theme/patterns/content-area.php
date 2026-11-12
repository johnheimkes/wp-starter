<?php
/**
 * Title: Content area
 * Slug: wp-starter/content-area
 * Categories: wp-starter, text
 * Keywords: content, text, section
 * Viewport Width: 1400
 * Description: Section with a large headline, short description and body content. Change the background from the block's Styles panel, or pick the "Dark section" style.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e('Section headline', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e('A one- or two-line description that introduces this section.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Body content goes here. Add paragraphs, lists, images, embeds or any other block, just as you would in the old WYSIWYG content field.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
