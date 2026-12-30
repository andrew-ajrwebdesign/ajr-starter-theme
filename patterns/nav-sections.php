<?php
/**
 * Title: Navigation, home page sections
 * Slug: ajr-starter-theme/nav-sections
 * Categories: ajr-page
 * Inserter: no
 *
 * A menu for a one-page site: links to the home page sections, plus a phone number. The
 * Playground demo uses it. To use it on a build, point parts/header.html at this slug instead
 * of `ajr-starter-theme/nav`.
 *
 * The links carry the full home address, so they also work from a blog post.
 *
 * @package AJR\StarterTheme
 */

defined( 'ABSPATH' ) || exit;

$ajr_starter_theme_links = [
	[
		'label' => __( 'What we make', 'ajr-starter-theme' ),
		'url'   => home_url( '/#services' ),
	],
	[
		'label' => __( 'Our work', 'ajr-starter-theme' ),
		'url'   => home_url( '/#work' ),
	],
	[
		'label' => __( 'Questions', 'ajr-starter-theme' ),
		'url'   => home_url( '/#questions' ),
	],
	[
		'label' => __( 'Contact', 'ajr-starter-theme' ),
		'url'   => home_url( '/#contact' ),
	],
	[
		'label'     => '01632 960142',
		'url'       => 'tel:+441632960142',
		'className' => 'ajr-nav-phone',
	],
];
?>
<!-- wp:navigation {"ariaLabel":"Main","metadata":{"name":"Primary navigation"},"overlayMenu":"mobile","overlayBackgroundColor":"primary","overlayTextColor":"base","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} -->
<?php
foreach ( $ajr_starter_theme_links as $ajr_starter_theme_link ) {
	$ajr_starter_theme_link['kind'] = 'custom';
	?>
	<!-- wp:navigation-link <?php echo serialize_block_attributes( $ajr_starter_theme_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- serialize_block_attributes() escapes. ?> /-->
	<?php
}
?>
<!-- /wp:navigation -->
