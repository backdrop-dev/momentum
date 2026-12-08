<?php
/**
 * Default theme scripts functions
 *
 * @package   Momentum
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2025 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/momentum
 */

namespace Momentum;

use function Backdrop\Resources\asset;
use function Backdrop\Resources\enqueue_script;
use function Backdrop\Resources\enqueue_style;
use function Backdrop\Resources\is_built;

/**
 * Enqueue Scripts and Styles
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
add_action( 'wp_enqueue_scripts', function() {

	// Assets are enqueued by their source path. `Backdrop\Resources\enqueue_style()`
	// and `enqueue_script()` look them up in Vite's manifest.json, which maps them
	// to the built files, whose names change with their contents. Both return false
	// and enqueue nothing when there is no build, so no broken URLs are printed.

	// The theme's own styles, loaded after Chassis (the `chassis` handle) so they can build on it.
	// The page structure, the menu and the design settings in `chassis.json` come from Chassis.
	// Skipped while the built file is empty, so the page doesn't download nothing.
	if ( is_built() && has_content( asset( 'resources/scss/screen.scss' ) ) ) {
		enqueue_style( 'momentum-screen', 'resources/scss/screen.scss', wp_style_is( 'chassis', 'registered' ) ? [ 'chassis' ] : [] );
	}

	// The theme's own scripts.
	// Chassis's script already runs the menu. Skipped while empty, like the stylesheet.
	if ( is_built() && has_content( asset( 'resources/js/app.js' ) ) ) {
		enqueue_script( 'momentum-app', 'resources/js/app.js' );
	}

	// Loads ClassicPress' comment-reply script where appropriate.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

/**
 * Whether a built file in the theme has anything in it. Momentum's own stylesheet and script
 * start empty, since Chassis does the work, and load once something is added to them.
 *
 * @since  0.0.1
 * @access public
 * @param  string $url The file's URL, from `Backdrop\Resources\asset()`.
 * @return bool
 */
function has_content( string $url ): bool {

	if ( '' === $url ) {
		return false;
	}

	$path = $url;

	foreach ( [ [ get_template_directory_uri(), get_template_directory() ], [ get_stylesheet_directory_uri(), get_stylesheet_directory() ] ] as $pair ) {
		if ( 0 === strpos( $url, trailingslashit( $pair[0] ) ) ) {
			$path = str_replace( trailingslashit( $pair[0] ), trailingslashit( $pair[1] ), strtok( $url, '?' ) );
			break;
		}
	}

	return is_file( $path ) && '' !== trim( (string) file_get_contents( $path ) );
}
