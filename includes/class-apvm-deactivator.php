<?php
/**
 * Fired during plugin deactivation
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/includes
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 */
class APVM_Deactivator {

	/**
	 * Deactivation tasks.
	 *
	 * Clean up temporary data and perform deactivation tasks.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Clear all transients
		delete_transient( 'apvm_activation_redirect' );

		// Flush rewrite rules
		flush_rewrite_rules();

		// Note: We don't delete the options here to preserve data
		// Data will only be deleted if the plugin is uninstalled via uninstall.php
	}
}
