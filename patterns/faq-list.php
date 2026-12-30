<?php
/**
 * Title: Questions and answers
 * Slug: ajr-starter-theme/faq-list
 * Categories: ajr-content
 * Viewport Width: 1440
 * Description: A heading, a photo and five questions that open and close.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;

$ajr_starter_theme_images = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Questions"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"anchor":"questions","layout":{"type":"constrained"}} -->
<section id="questions" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'Before you ask for a quote', 'ajr-starter-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Not covered here? Ring the workshop and ask whoever picks up.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'tool-cabinet-1000.webp' ); ?>" alt="<?php esc_attr_e( 'Open workshop cabinet holding a row of hand planes and chisels', 'ajr-starter-theme' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.33%","style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:details {"className":"ajr-faq","showContent":true} -->
<details class="wp-block-details ajr-faq" open><summary><?php esc_html_e( 'How does a quote work?', 'ajr-starter-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Send photos and rough sizes and we reply with a price range. If that suits you, we visit, measure up and give you a fixed price in writing.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"ajr-faq"} -->
<details class="wp-block-details ajr-faq"><summary><?php esc_html_e( 'How long will it take?', 'ajr-starter-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It depends on the piece and how busy the workshop is. We give you a fitting date with the written price, before you commit to anything.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"ajr-faq"} -->
<details class="wp-block-details ajr-faq"><summary><?php esc_html_e( 'Can you match what is already there?', 'ajr-starter-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Usually, yes. We take a profile from an existing door, window or skirting and cut new timber to the same shape.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"ajr-faq"} -->
<details class="wp-block-details ajr-faq"><summary><?php esc_html_e( 'Do you paint it as well?', 'ajr-starter-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Doors and windows leave the workshop primed and painted in a colour you choose. Stairs and shelves can be oiled, painted or left bare for you to finish.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"ajr-faq"} -->
<details class="wp-block-details ajr-faq"><summary><?php esc_html_e( 'Will I need planning permission?', 'ajr-starter-theme' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'If your home is listed or in a conservation area, you may. Check with your council first; we can supply the drawings they ask for.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
