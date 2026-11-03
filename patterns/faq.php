<?php
/**
 * Title: FAQ accordion
 * Slug: wp-starter/faq
 * Categories: wp-starter, text
 * Keywords: faq, accordion, questions, details
 * Viewport Width: 1400
 * Description: Frequently asked questions as collapsible Details blocks.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)"><?php esc_html_e('Frequently asked questions', 'wp-starter'); ?></h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e('What is the first question?', 'wp-starter'); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e('The answer to the first question.', 'wp-starter'); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e('What is the second question?', 'wp-starter'); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e('The answer to the second question.', 'wp-starter'); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e('What is the third question?', 'wp-starter'); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e('The answer to the third question.', 'wp-starter'); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
