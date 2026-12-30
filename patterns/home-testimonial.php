<?php
/**
 * Title: Testimonial
 * Slug: ajr-starter-theme/home-testimonial
 * Categories: ajr-content
 * Viewport Width: 1440
 * Description: One customer quote in large lettering on the accent colour.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Testimonial"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"accent","textColor":"contrast","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-contrast-color has-accent-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"Quote"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:quote {"className":"ajr-review"} -->
<blockquote class="wp-block-quote ajr-review"><!-- wp:paragraph {"fontSize":"display"} -->
<p class="has-display-font-size"><?php esc_html_e( 'They noticed our hall floor drops by two centimetres and built the door to suit. It shuts with one finger.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Sample review, front door and frame', 'ajr-starter-theme' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
