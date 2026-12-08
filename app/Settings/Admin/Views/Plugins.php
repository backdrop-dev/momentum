<?php
/**
 * Plugins Settings View.
 *
 * Displays the plugins view (tab) on the settings page.
 *
 * @package   Momentum
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2025 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/momentum
 */

namespace Momentum\Settings\Admin\Views;

use Momentum\Settings\PluginManager\Plugins as PluginCollection;

/**
 * Plugins settings view class.
 *
 * @since  0.0.1
 * @access public
 */
class Plugins extends View {

	/**
	 * Collection of plugins.
	 *
	 * @since  0.0.1
	 * @access protected
	 * @var    PluginCollection
	 */
	protected $plugins;

	/**
	 * Returns the view name/ID.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return string
	 */
	public function name() {
		return 'plugins';
	}

	/**
	 * Returns the internationalized, human-readable view label.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return string
	 */
	public function label() {
		return __( 'Plugins', 'momentum' );
	}

	/**
	 * Called on the `admin_init` hook and should be used to register plugin
	 * settings via the Settings API.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function register() {

		// Register plugins.
		add_action( 'momentum/settings/admin/view/plugins/register', [ $this, 'registerDefaultPlugins' ] );
	}

	/**
	 * Called on the `load-{$page}` hook when the view is booted. Use this
	 * to add any actions or filters needed.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function boot() {
		$this->plugins = new PluginCollection();

		do_action( 'momentum/settings/admin/view/plugins/register', $this->plugins );
	}

	/**
	 * Registers default settings sections.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  PluginCollection  $plugins
	 * @return void
	 */
	public function registerDefaultPlugins( PluginCollection $plugins ) {

		$contents = file_get_contents( get_parent_theme_file_path( 'config/plugins.json' ) );
		$config   = json_decode( $contents, true );

		if ( ! is_array( $config ) ) {
			$config = [];
		}

		// Add all active plugins to the collection, populated from their headers
		// so the cards show a label, author and description instead of blanks.
		// Active plugins are paths (slug/slug.php) while config keys are bare
		// slugs, so compare slugs, not the full path.
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$active_plugins = get_option( 'active_plugins', [] );

		foreach ( $active_plugins as $plugin ) {
			$slug = dirname( $plugin );

			if ( '.' === $slug ) {
				$slug = basename( $plugin, '.php' );
			}

			$options = [];
			$file    = WP_PLUGIN_DIR . '/' . $plugin;

			if ( is_file( $file ) ) {
				$data    = get_plugin_data( $file, false, false );
				$options = [
					'label'       => $data['Name'] ?? '',
					'author'      => $data['Author'] ?? '',
					'description' => $data['Description'] ?? '',
				];
			}

			$plugins->add( $plugin, $options );

			// Remove the matching config entry so the plugin isn't listed twice.
			if ( isset( $config[ $slug ] ) ) {
				unset( $config[ $slug ] );
			}
		}

		// Add all plugins from the config.
		foreach ( $config as $slug => $options ) {
			$plugins->add( $slug, $options );
		}
	}

	/**
	 * Renders the settings page.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function template() { ?>

		<div class="plugin-browser">
			<div class="plugins wp-clearfix">
				<?php foreach ( $this->plugins as $plugin ) : ?>
					<?php $plugin->displayCard() ?>
				<?php endforeach ?>
			</div>
		</div>
	<?php }
}
