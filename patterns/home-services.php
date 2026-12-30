<?php
/**
 * Title: Services with a photo
 * Slug: ajr-starter-theme/home-services
 * Categories: ajr-content
 * Viewport Width: 1440
 * Description: Four services in two rows beside a tall photo.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;

$ajr_starter_theme_images = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Services"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"anchor":"services","layout":{"type":"constrained"}} -->
<section id="services" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"66.66%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"Intro"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'What we make', 'ajr-starter-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Old houses are rarely square, so we measure yours before we cut anything.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"metadata":{"name":"Services, row 1"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"0.625rem"}},"anchor":"doors"} -->
<div id="doors" class="wp-block-column"><!-- wp:heading {"level":3,"textColor":"primary","fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-primary-color has-text-color has-xx-large-font-size"><?php esc_html_e( 'Doors', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Panelled front doors, internal doors and the frames they hang in. We can copy an original from a single surviving door.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.625rem"}},"anchor":"windows"} -->
<div id="windows" class="wp-block-column"><!-- wp:heading {"level":3,"textColor":"primary","fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-primary-color has-text-color has-xx-large-font-size"><?php esc_html_e( 'Windows', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Sash and casement windows with slim double glazing. Sound old frames are repaired and draught-proofed, not replaced.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"metadata":{"name":"Services, row 2"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"0.625rem"}},"anchor":"stairs"} -->
<div id="stairs" class="wp-block-column"><!-- wp:heading {"level":3,"textColor":"primary","fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-primary-color has-text-color has-xx-large-font-size"><?php esc_html_e( 'Stairs', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Straight, winding and curved staircases, plus new handrails and spindles for the stairs you already have.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.625rem"}},"anchor":"fitted"} -->
<div id="fitted" class="wp-block-column"><!-- wp:heading {"level":3,"textColor":"primary","fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-primary-color has-text-color has-xx-large-font-size"><?php esc_html_e( 'Fitted furniture', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bookshelves, alcove cupboards and wardrobes, scribed to your walls so there are no gaps to fill.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'calipers-540.webp' ); ?>" alt="<?php esc_attr_e( 'Hands measuring a turned wooden knob with calipers', 'ajr-starter-theme' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
