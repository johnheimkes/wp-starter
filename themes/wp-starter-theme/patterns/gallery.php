<?php
/**
 * Title: Gallery
 * Slug: wp-starter/gallery
 * Categories: wp-starter, gallery, portfolio, media
 * Keywords: gallery, images, photos, portfolio, lightbox
 * Viewport Width: 1400
 * Description: Section heading above a six-image gallery. Images open larger when clicked.
 *
 * @package Starter
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700","textAlign":"center"}}} -->
<p class="has-text-align-center is-style-eyebrow has-primary-color has-text-color has-small-font-size" style="font-weight:700"><?php esc_html_e('Gallery', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('A closer look', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full","align":"wide"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/placeholder-team.svg'); ?>" alt="<?php esc_attr_e('Project image', 'wp-starter-theme'); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
