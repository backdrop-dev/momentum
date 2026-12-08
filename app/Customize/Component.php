<?php
/**
 * Customize component.
 *
 * Integrates the theme's settings into the customizer.
 *
 * @package   Momentum
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2025 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/momentum
 */

namespace Momentum\Customize;

use WP_Customize_Manager;

use Backdrop\App;
use Backdrop\Contracts\Bootable;
use Backdrop\Tools\Collection;

use function Backdrop\Resources\enqueue_script;
use function Backdrop\Resources\enqueue_style;
use function Backdrop\Resources\is_built;
use Backdrop\Customize\Component as Customize;

class Component extends Customize implements Bootable {

    /**
     * Adds our customizer-related actions to the appropriate hooks.
     *
     * @since  0.0.1
     * @return void
     *
     * @access public
     */
    public function boot(): void {

		parent::boot(); // Boots everything from Backdrop

		// Enqueue scripts and styles.
		add_action( 'customize_controls_enqueue_scripts', [ $this, 'controlsEnqueue'] );
		add_action( 'customize_preview_init',             [ $this, 'previewEnqueue' ] );
	}

	/**
	 * Register or enqueue scripts/styles for the controls that are output
	 * in the controls frame.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function controlsEnqueue() {

		// No build, no assets: without this guard the Customizer would enqueue
		// 404 URLs for the controls style/script (see H2 in the 2026-12-08 review).
		if ( ! is_built() ) {
			return;
		}

		// Enqueue controls style.
		enqueue_style( 'momentum-customize-controls', 'resources/scss/customize-controls.scss' );

		// Enqueue controls script.
		enqueue_script( 'momentum-customize-controls', 'resources/js/customize-controls.js', [ 'customize-controls' ] );

		// Set up a new collection to store our JSON.
		$json = new Collection();

		// Register component controls JSON.
		foreach ( $this->components as $component ) {
			App::resolve( $component )->controlsJson( $json );
		}

		// Pass JSON to the controls script.
		wp_localize_script( 'momentum-customize-controls', 'momentumCustomizeControls', $json->jsonSerialize() );
	}

	/**
	 * Register or enqueue scripts/styles for the live preview frame.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function previewEnqueue() {

		// No build, no assets: same guard as controlsEnqueue().
		if ( ! is_built() ) {
			return;
		}

		// Enqueue preview script.
		enqueue_script( 'momentum-customize-preview', 'resources/js/customize-preview.js', [ 'customize-preview' ] );

		// Set up a new collection to store our JSON.
		$json = new Collection();

		// Register component preview JSON.
		foreach ( $this->components as $component ) {
			App::resolve( $component )->previewJson( $json );
		}

		// Pass JSON to the preview script.
		wp_localize_script( 'momentum-customize-preview', 'momentumCustomizePreview', $json->jsonSerialize() );
	}
}
