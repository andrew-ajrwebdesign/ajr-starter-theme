<?php
/**
 * AJR Starter Theme — theme setup.
 *
 * Deliberately small. On an FSE build the theme's job is templates, parts, patterns and
 * theme.json; anything that must survive a theme change — post types, schema, redirects,
 * image sizes, analytics — belongs in the core plugin, not here.
 *
 * @package AJR\StarterTheme
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

/*
 * Version is DERIVED from style.css, never typed.
 *
 * A typed constant matches on the day it is written and drifts silently afterwards. One live
 * build shipped three releases of stale cached assets that way: the header said one version, the
 * constant said an older one, and every browser kept the old CSS because the query string
 * never changed. get_file_data() reads the header once per request.
 */
$ajr_starter_theme_meta = get_file_data(
	get_template_directory() . '/style.css',
	[ 'Version' => 'Version' ]
);
define( 'AJR_STARTER_THEME_VERSION', '' !== $ajr_starter_theme_meta['Version'] ? $ajr_starter_theme_meta['Version'] : '0.0.0' );
unset( $ajr_starter_theme_meta );

/**
 * Theme supports.
 *
 * Most FSE features are declared in theme.json; these are the ones that still require PHP.
 */
add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );

		/*
		 * ⛔ NO theme-supports contract with the core plugin is declared here, deliberately.
		 *
		 * The theme/plugin decoupling contract is real and belongs here the moment the
		 * plugin has a feature that should behave differently on a theme that supports it.
		 * It does not yet. A declared contract nobody consumes is an artefact whose
		 * presence gets mistaken for its working — the most repeated failure across builds
		 * — and the deploy gate flags it for that reason.
		 *
		 * When a gated feature exists: declare the support here, and check for it in the
		 * plugin. Both halves in the same commit, never just the declaration.
		 */

		load_theme_textdomain( 'ajr-starter-theme', get_template_directory() . '/languages' );
	}
);

/**
 * The theme's stylesheets, as handle => path inside the theme.
 *
 * One list for the front end and the editor, so the two cannot drift apart.
 */
const AJR_STARTER_THEME_STYLES = [
	'ajr-starter-theme'          => 'assets/css/app.css',
	'ajr-starter-theme-sections' => 'assets/css/sections.css',
];

/**
 * Front-end styles, versioned from the theme header so a deploy busts the cache.
 *
 * The `path` data lets WordPress print small files inside the page, which saves render-blocking
 * requests. WordPress has a size budget for this, shared with core's block styles, and links
 * whatever does not fit.
 */
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		foreach ( AJR_STARTER_THEME_STYLES as $handle => $file ) {
			wp_enqueue_style( $handle, get_theme_file_uri( $file ), [], AJR_STARTER_THEME_VERSION );
			wp_style_add_data( $handle, 'path', get_theme_file_path( $file ) );
		}
	}
);

/**
 * Editor styles, so the editor renders what the front end renders.
 *
 * Rule 4 — editor parity. A client editing a page in a canvas that does not match the site
 * is being asked to design blind, and every mismatch becomes a support question.
 */
add_action(
	'after_setup_theme',
	static function (): void {
		add_editor_style( array_values( AJR_STARTER_THEME_STYLES ) );
	}
);

/**
 * Preload the one font file, because the first line on every page is set in it.
 *
 * The address must match the one theme.json prints, with no version on the end, or browsers
 * download the font twice.
 */
add_filter(
	'wp_preload_resources',
	static function ( array $resources ): array {
		$resources[] = [
			'href'        => get_theme_file_uri( 'assets/fonts/Archivo.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		];

		return $resources;
	}
);

/**
 * Register the theme's pattern categories.
 *
 * Categories are what make a 40-pattern library usable in the inserter. Without them every
 * pattern lands in "Uncategorized" and the client scrolls.
 */
add_action(
	'init',
	static function (): void {
		$categories = [
			'ajr-page'    => __( 'Page sections', 'ajr-starter-theme' ),
			'ajr-hero'    => __( 'Heroes', 'ajr-starter-theme' ),
			'ajr-cta'     => __( 'Calls to action', 'ajr-starter-theme' ),
			'ajr-content' => __( 'Content layouts', 'ajr-starter-theme' ),
		];

		foreach ( $categories as $slug => $label ) {
			register_block_pattern_category( $slug, [ 'label' => $label ] );
		}
	}
);

/**
 * Open pages in the editor inside their template, so the header and footer are visible and the
 * page looks like the page.
 */
add_action(
	'init',
	static function (): void {
		// A second call replaces the settings core registered (block notes, for one), so keep them.
		$current  = get_all_post_type_supports( 'page' )['editor'] ?? true;
		$settings = is_array( $current ) && is_array( $current[0] ?? null ) ? $current[0] : [];

		add_post_type_support( 'page', 'editor', array_merge( $settings, [ 'default-mode' => 'template-locked' ] ) );
	}
);

/**
 * A fallback browser-tab icon, until someone sets one under Settings, General.
 */
add_action(
	'wp_head',
	static function (): void {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) );
		}
	}
);

/**
 * Keep the page list valid inside a navigation block.
 *
 * Core prints the navigation as a <ul> and the page list as another <ul> directly inside it.
 * A list may only contain list items, and accessibility checkers report it. Dropping the inner
 * wrapper leaves the page links as items of the menu's own list.
 */
add_filter(
	'render_block_core/page-list',
	static function ( string $html, array $block, WP_Block $instance ): string {
		// Only the navigation block hands this value down, so its presence means "inside a menu".
		if ( ! isset( $instance->context['showSubmenuIcon'] ) ) {
			return $html;
		}

		return preg_replace( '#^\s*<ul\b[^>]*>(.*)</ul>\s*$#s', '$1', $html ) ?? $html;
	},
	10,
	3
);

/**
 * A second look for the core button, for dark bands. The CSS is in app.css.
 */
add_action(
	'init',
	static function (): void {
		register_block_style(
			'core/button',
			[
				'name'  => 'accent',
				'label' => __( 'Accent', 'ajr-starter-theme' ),
			]
		);
	}
);

// Sizes for the sample photos. Delete this line and the file together with the photos.
require_once __DIR__ . '/inc/sample-images.php';

/*
 * ⛔ NO BLOCK REGISTRATION HERE, AND NO CUSTOM BLOCKS IN THIS THEME.
 *
 * Custom blocks live in the core plugin so they survive a theme change — a block registered
 * by a theme takes every page that used it down with the theme, and the client is left with
 * "this block is not supported" where their content used to be.
 *
 * Rule 3 also applies: core blocks first, and a new custom block needs an explicit decision.
 * A validation error in the editor means OUR markup is wrong, not that core is inadequate.
 */
