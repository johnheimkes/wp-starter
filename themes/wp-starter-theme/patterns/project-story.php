<?php
/**
 * Title: Project story
 * Slug: wp-starter/project-story
 * Categories: wp-starter, portfolio, text
 * Keywords: case study, challenge, approach, process, results, outcome
 * Viewport Width: 1400
 * Description: Three rows (challenge, approach and results), each a short heading beside the detail.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"35%"} -->
<div class="wp-block-column" style="flex-basis:35%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('The challenge', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e('What needed solving', 'wp-starter-theme'); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"65%"} -->
<div class="wp-block-column" style="flex-basis:65%"><!-- wp:paragraph -->
<p><?php esc_html_e('Describe the problem or opportunity. What was not working, who it affected and what the client hoped to achieve.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"35%"} -->
<div class="wp-block-column" style="flex-basis:35%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('The approach', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e('How we tackled it', 'wp-starter-theme'); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"65%"} -->
<div class="wp-block-column" style="flex-basis:65%"><!-- wp:paragraph -->
<p><?php esc_html_e('Walk through the process: research, ideas you tried, decisions you made and why. Images in between help tell the story.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"35%"} -->
<div class="wp-block-column" style="flex-basis:35%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('The results', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e('What changed', 'wp-starter-theme'); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"65%"} -->
<div class="wp-block-column" style="flex-basis:65%"><!-- wp:paragraph -->
<p><?php esc_html_e('Share the outcome in plain numbers where you can: more bookings, faster pages, happier customers. Add a quote from the client below.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
