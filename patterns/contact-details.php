<?php
/**
 * Title: Contact details
 * Slug: ajr-starter-theme/contact-details
 * Categories: ajr-cta
 * Viewport Width: 1440
 * Description: A closing call to action with an email button, a phone panel and an email panel.
 *
 * There is no form here on purpose. A form stores or sends what people type, so it belongs in
 * a plugin, not a theme.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Contact"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"primary-dark","textColor":"base","anchor":"contact","layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull has-base-color has-primary-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"Call to action"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"textColor":"accent","fontSize":"display"} -->
<h2 class="wp-block-heading has-accent-color has-text-color has-display-font-size"><?php esc_html_e( 'Tell us what needs making', 'ajr-starter-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Email a photo, rough sizes and your postcode. That is enough for us to give you a price range. We work within 25 miles of Larkbridge.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ajr-buttons"} -->
<div class="wp-block-buttons ajr-buttons"><!-- wp:button {"className":"is-style-accent"} -->
<div class="wp-block-button is-style-accent"><a class="wp-block-button__link wp-element-button" href="mailto:hello@larkbridge.example?subject=Quote%20request"><?php esc_html_e( 'Email for a quote', 'ajr-starter-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|10","left":"var:preset|spacing|10"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"padding":{"top":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","bottom":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)"},"blockGap":"var:preset|spacing|10"}},"backgroundColor":"primary"} -->
<div class="wp-block-column has-primary-background-color has-background" style="padding-top:var(--wp--custom--panel);padding-right:var(--wp--custom--panel);padding-bottom:var(--wp--custom--panel);padding-left:var(--wp--custom--panel)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Ring the workshop', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ajr-panel__link","fontSize":"x-large"} -->
<p class="ajr-panel__link has-x-large-font-size"><a href="tel:+441632960142">01632 960142</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 8am to 5pm', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","bottom":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dpanel)"},"blockGap":"var:preset|spacing|10"}},"backgroundColor":"primary"} -->
<div class="wp-block-column has-primary-background-color has-background" style="padding-top:var(--wp--custom--panel);padding-right:var(--wp--custom--panel);padding-bottom:var(--wp--custom--panel);padding-left:var(--wp--custom--panel)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Write to us', 'ajr-starter-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ajr-panel__link","fontSize":"x-large"} -->
<p class="ajr-panel__link has-x-large-font-size"><a href="mailto:hello@larkbridge.example">hello@larkbridge.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We read email at the start and end of each working day', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"Sample content note"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Larkbridge Joinery is a made-up business. This is sample content for the AJR Starter Theme, and the photos are free stock images.', 'ajr-starter-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
