<?php
/**
 * Title: Project results
 * Slug: ajr-starter-theme/home-work
 * Categories: ajr-content
 * Viewport Width: 1440
 * Description: Three finished jobs, each with a full-width photo, the problem, the work and the result.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;

$ajr_starter_theme_images = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Project results"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base-2","anchor":"work","layout":{"type":"constrained"}} -->
<section id="work" class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"align":"wide","fontSize":"title"} -->
<h2 class="wp-block-heading alignwide has-title-font-size"><?php esc_html_e( 'Recent jobs and how they turned out', 'ajr-starter-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"tagName":"article","metadata":{"name":"Job 1"},"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<article class="wp-block-group alignfull"><!-- wp:image {"align":"full","className":"ajr-job__photo ajr-job__photo\u002d\u002dleft","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image alignfull size-full ajr-job__photo ajr-job__photo--left"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'job-stone-house-2400.webp' ); ?>" alt="<?php esc_attr_e( 'Stone house with a yellow glazed front door, yellow windows and matching shutters', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"align":"wide","fontSize":"xx-large"} -->
<h3 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'A door, windows and shutters for a stone house', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The problem', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The frames had rotted, and no two openings in the wall were the same size.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'What we made', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A glazed front door, casement windows and shutters, each cut for its own opening.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The result', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Everything shuts properly, and one paint colour pulls the house together.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","metadata":{"name":"Job 2"},"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<article class="wp-block-group alignfull"><!-- wp:image {"align":"full","className":"ajr-job__photo","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image alignfull size-full ajr-job__photo"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'job-townhouse-2400.webp' ); ?>" alt="<?php esc_attr_e( 'Tall white casement windows with green shutters on the ground floor of a townhouse', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"align":"wide","fontSize":"xx-large"} -->
<h3 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'New casement windows for a townhouse', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The problem', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The old frames had swollen shut and let the draught in all winter.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'What we made', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Timber casements with slim double glazing, copied bar for bar from the originals.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The result', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Every window opens again, and from the street you cannot tell they are new.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","metadata":{"name":"Job 3"},"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<article class="wp-block-group alignfull"><!-- wp:image {"align":"full","className":"ajr-job__photo","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image alignfull size-full ajr-job__photo"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'job-curved-stair-1600.webp' ); ?>" alt="<?php esc_attr_e( 'Curved staircase with wooden steps, glass sides and bent wooden handrails', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"align":"wide","fontSize":"xx-large"} -->
<h3 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'A curved stair that lets the light through', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The problem', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The stair had to stand in front of a glass wall without blocking it.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'What we made', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Solid wooden steps on a curved steel beam, with bent handrails and glass sides.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'The result', 'ajr-starter-theme' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Daylight still reaches the back of the room.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></article>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Button"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:buttons {"className":"ajr-buttons"} -->
<div class="wp-block-buttons ajr-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Ask for a quote', 'ajr-starter-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
