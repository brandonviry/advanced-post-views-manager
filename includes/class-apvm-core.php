<?php
/**
 * The core plugin class
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/includes
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 */
class APVM_Core {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      APVM_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		$this->version     = APVM_VERSION;
		$this->plugin_name = 'advanced-post-views-manager';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		// The class responsible for orchestrating the actions and filters of the core plugin.
		require_once APVM_PLUGIN_PATH . 'includes/class-apvm-loader.php';

		// The class responsible for defining internationalization functionality of the plugin.
		require_once APVM_PLUGIN_PATH . 'includes/class-apvm-i18n.php';

		// Models
		require_once APVM_PLUGIN_PATH . 'includes/models/class-apvm-view.php';

		// Services
		// require_once APVM_PLUGIN_PATH . 'includes/services/class-apvm-cache-manager.php';
		require_once APVM_PLUGIN_PATH . 'includes/services/class-apvm-style-generator.php';
		// require_once APVM_PLUGIN_PATH . 'includes/services/class-apvm-template-engine.php';

		// API
		require_once APVM_PLUGIN_PATH . 'includes/api/class-apvm-design-builder-api.php';

		// Admin
		require_once APVM_PLUGIN_PATH . 'admin/class-apvm-admin.php';
		require_once APVM_PLUGIN_PATH . 'admin/class-apvm-design-builder.php';

		// Public
		require_once APVM_PLUGIN_PATH . 'public/class-apvm-public.php';

		// Controllers
		require_once APVM_PLUGIN_PATH . 'includes/controllers/class-apvm-ajax-controller.php';

		$this->loader = new APVM_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new APVM_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new APVM_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'register_menu' );

		// AJAX handlers
		$this->loader->add_action( 'wp_ajax_apvm_save_view', $plugin_admin, 'ajax_save_view' );
		$this->loader->add_action( 'wp_ajax_apvm_delete_view', $plugin_admin, 'ajax_delete_view' );
		$this->loader->add_action( 'wp_ajax_apvm_duplicate_view', $plugin_admin, 'ajax_duplicate_view' );

		// Design Builder
		$design_builder = new APVM_Design_Builder( $this->get_plugin_name(), $this->get_version() );
		$this->loader->add_action( 'admin_menu', $design_builder, 'register_menu' );
		$this->loader->add_action( 'admin_enqueue_scripts', $design_builder, 'enqueue_scripts' );
		$this->loader->add_action( 'wp_enqueue_scripts', $design_builder, 'enqueue_frontend_styles' );

		// REST API
		$this->loader->add_action( 'rest_api_init', $this, 'register_rest_routes' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
		$plugin_public = new APVM_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
		$this->loader->add_action( 'init', $plugin_public, 'register_shortcodes' );

		// Initialize AJAX controller
		$ajax_controller = new APVM_AJAX_Controller();
	}

	/**
	 * Register REST API routes
	 *
	 * @since 0.6.0
	 */
	public function register_rest_routes() {
		$design_builder_api = new APVM_Design_Builder_API();
		$design_builder_api->register_routes();
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    APVM_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}
