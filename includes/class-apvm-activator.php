<?php
/**
 * Fired during plugin activation
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/includes
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 */
class APVM_Activator {

	/**
	 * Activation tasks.
	 *
	 * Initialize default options and perform activation tasks.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		// Check WordPress version
		if ( version_compare( get_bloginfo( 'version' ), '5.8', '<' ) ) {
			wp_die(
				esc_html__( 'Advanced Post Views Manager requires WordPress version 5.8 or higher.', 'advanced-post-views-manager' )
			);
		}

		// Check PHP version
		if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
			wp_die(
				esc_html__( 'Advanced Post Views Manager requires PHP version 7.4 or higher.', 'advanced-post-views-manager' )
			);
		}

		// Initialize default options if not exists
		$default_options = array(
			'views'   => array(),
			'meta'    => array(
				'version'      => APVM_VERSION,
				'last_updated' => current_time( 'mysql' ),
			),
		);

		if ( false === get_option( 'apvm_views' ) ) {
			add_option( 'apvm_views', $default_options );
		}

		// Set a transient to trigger welcome redirect
		set_transient( 'apvm_activation_redirect', true, 30 );

		// Flush rewrite rules
		flush_rewrite_rules();
	}
}
