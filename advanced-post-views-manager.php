<?php
/**
 * Advanced Post Views Manager
 *
 * @package           AdvancedPostViewsManager
 * @author            Viry Brandon
 * @copyright         2025 Viry Brandon
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Advanced Post Views Manager
 * Plugin URI:        https://example.com/advanced-post-views-manager
 * Description:       Extension WordPress pour la gestion et l'affichage avancé des articles avec un générateur de design intuitif.
 * Version:           0.6.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Viry Brandon
 * Author URI:        https://example.com
 * Text Domain:       advanced-post-views-manager
 * License:           GPL v2 or later
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 */
define( 'APVM_VERSION', '0.6.0' );

/**
 * Plugin base path
 */
define( 'APVM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin base URL
 */
define( 'APVM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename
 */
define( 'APVM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function apvm_activate_plugin() {
	require_once APVM_PLUGIN_PATH . 'includes/class-apvm-activator.php';
	APVM_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function apvm_deactivate_plugin() {
	require_once APVM_PLUGIN_PATH . 'includes/class-apvm-deactivator.php';
	APVM_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'apvm_activate_plugin' );
register_deactivation_hook( __FILE__, 'apvm_deactivate_plugin' );

/**
 * The core plugin class.
 */
require APVM_PLUGIN_PATH . 'includes/class-apvm-core.php';

/**
 * Begins execution of the plugin.
 *
 * @since    1.0.0
 */
function apvm_run_plugin() {
	$plugin = new APVM_Core();
	$plugin->run();
}

apvm_run_plugin();
