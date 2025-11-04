<?php
/**
 * Define the internationalization functionality
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/includes
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 */
class APVM_i18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'advanced-post-views-manager',
			false,
			dirname( APVM_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
