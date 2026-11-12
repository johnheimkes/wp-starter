<?php
/**
 * Title: Testimonials
 * Slug: wp-starter/testimonials
 * Categories: wp-starter, testimonials
 * Keywords: testimonials, reviews, quotes, customers
 * Viewport Width: 1400
 * Description: Three customer quotes in columns. Replace the sample text with real testimonials.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('What our clients say', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('Working with this team was the best decision we made this year. Clear communication, on time and on budget.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --><cite><strong><?php esc_html_e('Jordan Lee', 'wp-starter-theme'); ?></strong><br><?php esc_html_e('Owner, Lee Bakery', 'wp-starter-theme'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('They took the time to understand our customers. Enquiries doubled in the first three months.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --><cite><strong><?php esc_html_e('Priya Shah', 'wp-starter-theme'); ?></strong><br><?php esc_html_e('Director, Shah Dental', 'wp-starter-theme'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('Responsive, thoughtful and genuinely invested in our success. We would not go anywhere else.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --><cite><strong><?php esc_html_e('Marcus Brown', 'wp-starter-theme'); ?></strong><br><?php esc_html_e('Founder, Brown & Co.', 'wp-starter-theme'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
