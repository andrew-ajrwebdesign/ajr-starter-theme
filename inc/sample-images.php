<?php
/**
 * Dimensions and smaller versions for the sample photos in assets/images/.
 *
 * WordPress adds width, height and srcset to photos in the media library. The section
 * patterns use photos that ship with the theme, so it knows nothing about them. This file
 * fills that gap: the page does not jump while photos load, and each screen gets a file of a suitable size.
 *
 * ⛔ Sample content only. On a real build the photos come from the media library: delete
 * assets/images/, this file and its require line in functions.php together.
 *
 * @package AJR\StarterTheme
 */

declare( strict_types=1 );

namespace AJR\StarterTheme\SampleImages;

defined( 'ABSPATH' ) || exit;

/**
 * The sample photos, keyed by file name without its width.
 *
 * `files` is width => height. `sizes` allows for photos cropped to fill a taller box, which
 * need a wider file than the space they take up. `eager` marks the photos on the first screen.
 */
const IMAGES = [
	'door'             => [
		'files' => [
			480  => 640,
			1000 => 1333,
		],
		'sizes' => '(max-width: 704px) 50vw, 30vw',
		'eager' => true,
	],
	'window'           => [
		'files' => [
			480 => 729,
			700 => 1063,
		],
		'sizes' => '(max-width: 704px) 50vw, 30vw',
		'eager' => true,
	],
	'staircase'        => [
		'files' => [
			640  => 408,
			1280 => 816,
		],
		'sizes' => '(max-width: 704px) 75vw, 66vw',
		'eager' => true,
	],
	'shelves'          => [
		'files' => [
			480  => 311,
			1100 => 713,
		],
		'sizes' => '(max-width: 704px) 75vw, 36vw',
		'eager' => true,
	],
	'calipers'         => [
		'files' => [ 540 => 640 ],
	],
	'tool-cabinet'     => [
		'files' => [ 1000 => 750 ],
	],
	'job-stone-house'  => [
		'files' => [
			800  => 374,
			1600 => 749,
			2400 => 1123,
		],
		'sizes' => '(max-width: 704px) 160vw, 100vw',
	],
	'job-townhouse'    => [
		'files' => [
			800  => 359,
			1600 => 719,
			2400 => 1078,
		],
		'sizes' => '(max-width: 704px) 160vw, 100vw',
	],
	'job-curved-stair' => [
		'files' => [
			800  => 411,
			1600 => 822,
		],
		'sizes' => '(max-width: 704px) 160vw, 100vw',
	],
];

/**
 * Add width, height, srcset and loading hints to a sample photo.
 *
 * @param string $html The rendered image block.
 * @return string The same markup, with the attributes added when it shows a sample photo.
 */
function add_attributes( string $html ): string {
	$folder = get_theme_file_uri( 'assets/images/' );

	// Most images are not samples, so leave before parsing anything.
	if ( ! str_contains( $html, $folder ) ) {
		return $html;
	}

	$tags = new \WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( [ 'tag_name' => 'img' ] ) ) {
		return $html;
	}

	$src = $tags->get_attribute( 'src' );

	if ( ! is_string( $src ) || ! str_starts_with( $src, $folder ) || ! preg_match( '/([a-z-]+)-(\d+)\.webp$/', $src, $match ) ) {
		return $html;
	}

	$name  = $match[1];
	$width = (int) $match[2];

	if ( ! isset( IMAGES[ $name ]['files'][ $width ] ) ) {
		return $html;
	}

	$image = IMAGES[ $name ];

	$tags->set_attribute( 'width', (string) $width );
	$tags->set_attribute( 'height', (string) $image['files'][ $width ] );

	if ( isset( $image['sizes'] ) ) {
		$sources = [];

		foreach ( array_keys( $image['files'] ) as $file_width ) {
			$sources[] = "{$folder}{$name}-{$file_width}.webp {$file_width}w";
		}

		$tags->set_attribute( 'srcset', implode( ', ', $sources ) );
		$tags->set_attribute( 'sizes', $image['sizes'] );
	}

	$is_eager = ! empty( $image['eager'] );
	$tags->set_attribute( 'loading', $is_eager ? 'eager' : 'lazy' );

	if ( $is_eager ) {
		// The staircase is the largest photo on the first screen; the others wait their turn.
		$tags->set_attribute( 'fetchpriority', 'staircase' === $name ? 'high' : 'auto' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\add_attributes' );

/**
 * Keep the written `sizes` on the job photos.
 *
 * WordPress puts "auto" in front of `sizes` on lazy photos, which tells the browser to go by
 * the box width alone. On phones these photos are cropped to a taller box, so they need a
 * wider file than that, and "auto" would show a blurry one.
 *
 * @param string $html One image tag from the page content.
 * @return string The tag, without "auto" when it shows a job photo.
 */
function keep_sizes( string $html ): string {
	if ( ! str_contains( $html, get_theme_file_uri( 'assets/images/job-' ) ) ) {
		return $html;
	}

	return str_replace( 'sizes="auto, ', 'sizes="', $html );
}
add_filter( 'wp_content_img_tag', __NAMESPACE__ . '\keep_sizes' );
