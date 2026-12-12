<?php
/**
 * Title: Project details
 * Slug: wp-starter/project-details
 * Categories: wp-starter, portfolio
 * Keywords: case study, project, portfolio, client, overview
 * Viewport Width: 1400
 * Description: Project title and summary, a row of facts (client, role, year, website) and a large image.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('Case study', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('A fresh identity for a neighbourhood café', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e('Summarise the project in two or three sentences: who it was for, what you made and what changed because of it.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:separator {"align":"wide"} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"contrast-alt","fontSize":"small"} -->
<p class="has-contrast-alt-color has-text-color has-small-font-size"><?php esc_html_e('Client', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Maple Street Coffee', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"contrast-alt","fontSize":"small"} -->
<p class="has-contrast-alt-color has-text-color has-small-font-size"><?php esc_html_e('Role', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Brand identity and website', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"contrast-alt","fontSize":"small"} -->
<p class="has-contrast-alt-color has-text-color has-small-font-size"><?php esc_html_e('Year', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>2026</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"contrast-alt","fontSize":"small"} -->
<p class="has-contrast-alt-color has-text-color has-small-font-size"><?php esc_html_e('Website', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#">maplestreet.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"align":"wide","sizeSlug":"full","linkDestination":"none","aspectRatio":"16/9","scale":"cover","style":{"border":{"radius":"8px"}}} -->
<figure class="wp-block-image alignwide size-full has-custom-border"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Main project image', 'wp-starter-theme'); ?>" style="border-radius:8px;aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
