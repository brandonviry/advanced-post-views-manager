<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package    AdvancedPostViewsManager
 * @since      1.0.0
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete plugin options
 */
delete_option( 'apvm_views' );
delete_option( 'apvm_settings' );

/**
 * Clear all transients
 */
global $wpdb;

$wpdb->query(
	"DELETE FROM {$wpdb->options}
	WHERE option_name LIKE '_transient_apvm_%'
	OR option_name LIKE '_transient_timeout_apvm_%'"
);

/**
 * Note: We intentionally DO NOT delete user-created content or configurations
 * unless the user explicitly requests it. This is a safety measure.
 *
 * If you want to completely wipe all data, you would need to add additional
 * deletion logic here.
 */
