<?php
/**
 * Title: Hero with four photo panes
 * Slug: ajr-starter-theme/home-hero
 * Categories: ajr-hero
 * Viewport Width: 1440
 * Description: One headline across the page, four linked photos and an offer with a button. The links go to the services section, so use both or change the links.
 *
 * Each pane has one link, the label. sections.css stretches it over the photo, so the whole
 * pane is clickable. Keep one link per pane.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;

$ajr_starter_theme_images = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Hero"},"align":"full","className":"ajr-hero","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"backgroundColor":"primary-dark","textColor":"base","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ajr-hero has-base-color has-primary-dark-background-color has-text-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:heading {"level":1,"className":"ajr-hero__title","textColor":"accent"} -->
<h1 class="wp-block-heading ajr-hero__title has-accent-color has-text-color"><?php esc_html_e( 'Doors, windows and stairs made to fit', 'ajr-starter-theme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Photo panes"},"className":"ajr-panes","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group ajr-panes"><!-- wp:group {"metadata":{"name":"Pane: doors"},"className":"ajr-pane ajr-pane\u002d\u002ddoors","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group ajr-pane ajr-pane--doors"><!-- wp:paragraph {"className":"ajr-pane__label"} -->
<p class="ajr-pane__label"><a href="#doors"><?php esc_html_e( 'Doors', 'ajr-starter-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'door-1000.webp' ); ?>" alt="<?php esc_attr_e( 'Yellow panelled front door on a white townhouse', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Pane: windows"},"className":"ajr-pane ajr-pane\u002d\u002dwindows","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group ajr-pane ajr-pane--windows"><!-- wp:paragraph {"className":"ajr-pane__label"} -->
<p class="ajr-pane__label"><a href="#windows"><?php esc_html_e( 'Windows', 'ajr-starter-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'window-700.webp' ); ?>" alt="<?php esc_attr_e( 'Tall white casement window between dark green shutters', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Pane: stairs"},"className":"ajr-pane ajr-pane\u002d\u002dstairs","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group ajr-pane ajr-pane--stairs"><!-- wp:paragraph {"className":"ajr-pane__label"} -->
<p class="ajr-pane__label"><a href="#stairs"><?php esc_html_e( 'Stairs', 'ajr-starter-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'staircase-1280.webp' ); ?>" alt="<?php esc_attr_e( 'Curved staircase with wooden treads and a glass rail, seen from above', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Pane: fitted furniture"},"className":"ajr-pane ajr-pane\u002d\u002dshort","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group ajr-pane ajr-pane--short"><!-- wp:paragraph {"className":"ajr-pane__label"} -->
<p class="ajr-pane__label"><a href="#fitted"><?php esc_html_e( 'Fitted furniture', 'ajr-starter-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $ajr_starter_theme_images . 'shelves-1100.webp' ); ?>" alt="<?php esc_attr_e( 'Open wooden shelving divided into square compartments', 'ajr-starter-theme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Offer"},"className":"ajr-panes__offer","style":{"spacing":{"blockGap":"0"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-group ajr-panes__offer has-contrast-color has-base-background-color has-text-color has-background"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.45"}}} -->
<p style="line-height:1.45"><?php esc_html_e( 'We measure your house, make the joinery in our own workshop and fit it ourselves, up to 25 miles from Larkbridge.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ajr-buttons"} -->
<div class="wp-block-buttons ajr-buttons"><!-- wp:button {"className":"is-style-accent"} -->
<div class="wp-block-button is-style-accent"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Ask for a quote', 'ajr-starter-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
