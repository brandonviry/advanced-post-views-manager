<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/admin
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for enqueuing the admin-specific
 * stylesheet and JavaScript.
 *
 * @since      1.0.0
 */
class APVM_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string $plugin_name       The name of this plugin.
	 * @param    string $version           The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		// Only load on our plugin pages
		$screen = get_current_screen();
		if ( strpos( $screen->id, 'apvm' ) === false ) {
			return;
		}

		wp_enqueue_style(
			$this->plugin_name,
			APVM_PLUGIN_URL . 'admin/assets/css/apvm-admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		// Only load on our plugin pages
		$screen = get_current_screen();
		if ( strpos( $screen->id, 'apvm' ) === false ) {
			return;
		}

		wp_enqueue_script(
			$this->plugin_name,
			APVM_PLUGIN_URL . 'admin/assets/js/apvm-admin.js',
			array( 'jquery' ),
			$this->version,
			false
		);

		// Localize script with data
		wp_localize_script(
			$this->plugin_name,
			'apvmAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'apvm_admin_nonce' ),
				'strings' => array(
					'confirmDelete' => __( 'Are you sure you want to delete this view?', 'advanced-post-views-manager' ),
					'saveSuccess'   => __( 'View saved successfully.', 'advanced-post-views-manager' ),
					'saveFailed'    => __( 'Failed to save view.', 'advanced-post-views-manager' ),
				),
			)
		);
	}

	/**
	 * Register the admin menu.
	 *
	 * @since    1.0.0
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Post Views Manager', 'advanced-post-views-manager' ), // Page title
			__( 'Post Views', 'advanced-post-views-manager' ),          // Menu title
			'manage_options',                                            // Capability
			'apvm-views',                                                // Menu slug
			array( $this, 'render_views_page' ),                        // Callback
			'dashicons-grid-view',                                       // Icon
			30                                                           // Position
		);

		add_submenu_page(
			'apvm-views',
			__( 'All Views', 'advanced-post-views-manager' ),
			__( 'All Views', 'advanced-post-views-manager' ),
			'manage_options',
			'apvm-views',
			array( $this, 'render_views_page' )
		);

		add_submenu_page(
			'apvm-views',
			__( 'Add New View', 'advanced-post-views-manager' ),
			__( 'Add New', 'advanced-post-views-manager' ),
			'manage_options',
			'apvm-add-view',
			array( $this, 'render_add_view_page' )
		);

		add_submenu_page(
			'apvm-views',
			__( 'Settings', 'advanced-post-views-manager' ),
			__( 'Settings', 'advanced-post-views-manager' ),
			'manage_options',
			'apvm-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Render the views list page.
	 *
	 * @since    1.0.0
	 */
	public function render_views_page() {
		$views = APVM_View::get_all();
		include APVM_PLUGIN_PATH . 'admin/views/views-list.php';
	}

	/**
	 * Render the add/edit view page.
	 *
	 * @since    1.0.0
	 */
	public function render_add_view_page() {
		$view_id = isset( $_GET['view_id'] ) ? sanitize_text_field( $_GET['view_id'] ) : '';
		$view    = $view_id ? APVM_View::get( $view_id ) : null;

		include APVM_PLUGIN_PATH . 'admin/views/view-form.php';
	}

	/**
	 * Render the settings page.
	 *
	 * @since    1.0.0
	 */
	public function render_settings_page() {
		include APVM_PLUGIN_PATH . 'admin/views/settings.php';
	}

	/**
	 * AJAX handler to save a view.
	 *
	 * @since    1.0.0
	 */
	public function ajax_save_view() {
		// Verify nonce
		check_ajax_referer( 'apvm_save_view', 'apvm_view_nonce' );

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'advanced-post-views-manager' ) ) );
		}

		// Get and sanitize data
		$view_id      = isset( $_POST['view_id'] ) ? sanitize_text_field( $_POST['view_id'] ) : '';
		$view_name    = isset( $_POST['view_name'] ) ? sanitize_text_field( $_POST['view_name'] ) : '';
		$view_type    = isset( $_POST['view_type'] ) ? sanitize_text_field( $_POST['view_type'] ) : '';
		$description  = isset( $_POST['view_description'] ) ? sanitize_textarea_field( $_POST['view_description'] ) : '';

		// Query settings
		$posts_per_page = isset( $_POST['posts_per_page'] ) ? absint( $_POST['posts_per_page'] ) : 12;
		$orderby        = isset( $_POST['orderby'] ) ? sanitize_text_field( $_POST['orderby'] ) : 'date';
		$order          = isset( $_POST['order'] ) ? sanitize_text_field( $_POST['order'] ) : 'DESC';

		// Prepare view data
		$view_data = array(
			'name'        => $view_name,
			'type'        => $view_type,
			'description' => $description,
			'config'      => array(
				'query' => array(
					'posts_per_page' => $posts_per_page,
					'orderby'        => $orderby,
					'order'          => $order,
				),
			),
		);

		// If editing, add the ID
		if ( ! empty( $view_id ) ) {
			$view_data['id'] = $view_id;
		}

		// Save the view
		$result = APVM_View::save( $view_data );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success(
			array(
				'message' => __( 'View saved successfully.', 'advanced-post-views-manager' ),
				'view_id' => $result,
			)
		);
	}

	/**
	 * AJAX handler to delete a view.
	 *
	 * @since    1.0.0
	 */
	public function ajax_delete_view() {
		// Verify nonce
		check_ajax_referer( 'apvm_admin_nonce', 'nonce' );

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'advanced-post-views-manager' ) ) );
		}

		// Get view ID
		$view_id = isset( $_POST['view_id'] ) ? sanitize_text_field( $_POST['view_id'] ) : '';

		if ( empty( $view_id ) ) {
			wp_send_json_error( array( 'message' => __( 'View ID is required.', 'advanced-post-views-manager' ) ) );
		}

		// Delete the view
		$result = APVM_View::delete( $view_id );

		if ( ! $result ) {
			wp_send_json_error( array( 'message' => __( 'Failed to delete view.', 'advanced-post-views-manager' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'View deleted successfully.', 'advanced-post-views-manager' ) ) );
	}

	/**
	 * AJAX handler to duplicate a view.
	 *
	 * @since    1.0.0
	 */
	public function ajax_duplicate_view() {
		// Verify nonce
		check_ajax_referer( 'apvm_admin_nonce', 'nonce' );

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'advanced-post-views-manager' ) ) );
		}

		// Get view ID
		$view_id = isset( $_POST['view_id'] ) ? sanitize_text_field( $_POST['view_id'] ) : '';

		if ( empty( $view_id ) ) {
			wp_send_json_error( array( 'message' => __( 'View ID is required.', 'advanced-post-views-manager' ) ) );
		}

		// Duplicate the view
		$result = APVM_View::duplicate( $view_id );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success(
			array(
				'message' => __( 'View duplicated successfully.', 'advanced-post-views-manager' ),
				'view_id' => $result,
			)
		);
	}
}
