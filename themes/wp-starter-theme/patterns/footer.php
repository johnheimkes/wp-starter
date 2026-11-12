<?php
/**
 * Title: Footer
 * Slug: wp-starter/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Logo, contact details, social links, footer menu and copyright. Replaces the old ACF Footer options.
 *
 * @package Starter
 */
?>
<!-- wp:group {"tagName":"div","className":"site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"secondary-dark","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group site-footer has-white-color has-secondary-dark-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"fontSize":"large"} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"phone,email"}}},"name":"Contact details"},"fontSize":"small"} -->
<p class="has-small-font-size"><a href="tel:5555555555">(555) 555-5555</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:60%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","size":"has-normal-icon-size","className":"is-style-logos-only","layout":{"type":"flex","justifyContent":"right"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"pinterest"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:navigation {"ariaLabel":"Footer","overlayMenu":"never","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"typography":{"fontSize":"0.8125rem"}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"wide","metadata":{"bindings":{"content":{"source":"wp-starter/copyright"}}},"fontSize":"x-small"} -->
<p class="alignwide has-x-small-font-size"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
