<?php
/**
 * AJAX Controller for Advanced Post Views Manager
 *
 * Handles AJAX requests for filtering and searching posts.
 *
 * @package    Advanced_Post_Views_Manager
 * @subpackage Advanced_Post_Views_Manager/includes/controllers
 * @author     Viry Brandon
 * @since      0.2.0
 */

class APVM_AJAX_Controller {

	/**
	 * Initialize the AJAX controller and register hooks.
	 *
	 * @since 0.2.0
	 */
	public function __construct() {
		// Register AJAX endpoints for both logged-in and non-logged-in users
		add_action( 'wp_ajax_apvm_filter_posts', array( $this, 'filter_posts' ) );
		add_action( 'wp_ajax_nopriv_apvm_filter_posts', array( $this, 'filter_posts' ) );

		add_action( 'wp_ajax_apvm_search_posts', array( $this, 'search_posts' ) );
		add_action( 'wp_ajax_nopriv_apvm_search_posts', array( $this, 'search_posts' ) );

		add_action( 'wp_ajax_apvm_paginate_posts', array( $this, 'paginate_posts' ) );
		add_action( 'wp_ajax_nopriv_apvm_paginate_posts', array( $this, 'paginate_posts' ) );
	}

	/**
	 * Handle AJAX filter request.
	 *
	 * Expected POST parameters:
	 * - nonce: Security nonce
	 * - view_id: The view ID to filter
	 * - category: Category slug or ID (optional)
	 *
	 * @since 0.2.0
	 */
	public function filter_posts() {
		// Verify nonce for security
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'apvm_ajax_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		// Get and validate view_id
		if ( empty( $_POST['view_id'] ) ) {
			wp_send_json_error( array(
				'message' => __( 'View ID is required.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		$view_id = sanitize_text_field( $_POST['view_id'] );

		// Prepare overrides from filter parameters
		$overrides = array();

		if ( ! empty( $_POST['category'] ) ) {
			$overrides['category'] = sanitize_text_field( $_POST['category'] );
		}

		// Get the public class to render the view with filters
		$public = new APVM_Public( 'advanced-post-views-manager', APVM_VERSION );

		// Render the filtered view (without filter UI for AJAX response)
		$html = $public->render_view( $view_id, $overrides, false );

		if ( empty( $html ) ) {
			wp_send_json_error( array(
				'message' => __( 'No posts found.', 'advanced-post-views-manager' )
			) );
		} else {
			wp_send_json_success( array(
				'html' => $html
			) );
		}

		wp_die();
	}

	/**
	 * Handle AJAX search request.
	 *
	 * Expected POST parameters:
	 * - nonce: Security nonce
	 * - view_id: The view ID to search within
	 * - search_term: The search query
	 *
	 * @since 0.2.0
	 */
	public function search_posts() {
		// Verify nonce for security
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'apvm_ajax_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		// Get and validate view_id
		if ( empty( $_POST['view_id'] ) ) {
			wp_send_json_error( array(
				'message' => __( 'View ID is required.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		$view_id = sanitize_text_field( $_POST['view_id'] );

		// Get search term
		$search_term = '';
		if ( ! empty( $_POST['search_term'] ) ) {
			$search_term = sanitize_text_field( $_POST['search_term'] );
		}

		// Add search parameter via filter hook
		add_filter( 'apvm_view_query_args', function( $args, $view, $overrides ) use ( $search_term ) {
			if ( ! empty( $search_term ) ) {
				$args['s'] = $search_term;
			}
			return $args;
		}, 10, 3 );

		// Get the public class to render the view with search
		$public = new APVM_Public( 'advanced-post-views-manager', APVM_VERSION );

		// Render the searched view (without filter UI for AJAX response)
		$html = $public->render_view( $view_id, array(), false );

		if ( empty( $html ) ) {
			wp_send_json_error( array(
				'message' => __( 'No posts found.', 'advanced-post-views-manager' )
			) );
		} else {
			wp_send_json_success( array(
				'html' => $html
			) );
		}

		wp_die();
	}

	/**
	 * Handle AJAX pagination request.
	 *
	 * Expected POST parameters:
	 * - nonce: Security nonce
	 * - view_id: The view ID to paginate
	 * - page: Page number to load
	 * - category: Category filter (optional, from active filters)
	 * - search_term: Search query (optional, from active search)
	 *
	 * @since 0.3.0
	 */
	public function paginate_posts() {
		// Verify nonce for security
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'apvm_ajax_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		// Get and validate view_id
		if ( empty( $_POST['view_id'] ) ) {
			wp_send_json_error( array(
				'message' => __( 'View ID is required.', 'advanced-post-views-manager' )
			) );
			wp_die();
		}

		$view_id = sanitize_text_field( $_POST['view_id'] );

		// Get page number
		$page = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		if ( $page < 1 ) {
			$page = 1;
		}

		// Prepare overrides from pagination and filter parameters
		$overrides = array(
			'paged' => $page
		);

		// Include active filters from frontend
		if ( ! empty( $_POST['category'] ) ) {
			$overrides['category'] = sanitize_text_field( $_POST['category'] );
		}

		// Include posts_per_page from shortcode override (if present)
		if ( ! empty( $_POST['posts_per_page'] ) ) {
			$overrides['posts_per_page'] = absint( $_POST['posts_per_page'] );
		}

		// Handle search if present
		$search_term = '';
		if ( ! empty( $_POST['search_term'] ) ) {
			$search_term = sanitize_text_field( $_POST['search_term'] );
			// Add search parameter via filter hook
			add_filter( 'apvm_view_query_args', function( $args, $view, $overrides ) use ( $search_term ) {
				if ( ! empty( $search_term ) ) {
					$args['s'] = $search_term;
				}
				return $args;
			}, 10, 3 );
		}

		// Get the public class to render the view
		$public = new APVM_Public( 'advanced-post-views-manager', APVM_VERSION );

		// Check if this is a Load More request (append mode)
		$load_more = isset( $_POST['load_more'] ) && filter_var( $_POST['load_more'], FILTER_VALIDATE_BOOLEAN );

		if ( $load_more ) {
			// Load More mode: return only posts HTML + metadata
			$posts_html = $public->render_posts_only( $view_id, $overrides );

			// Get view data to calculate pagination info
			$view = APVM_View::get( $view_id );
			if ( ! $view ) {
				wp_send_json_error( array(
					'message' => __( 'View not found.', 'advanced-post-views-manager' )
				) );
				wp_die();
			}

			// Get configuration
			$config = isset( $view['config']['query'] ) ? $view['config']['query'] : array();
			$posts_per_page = isset( $overrides['posts_per_page'] ) ? absint( $overrides['posts_per_page'] ) :
							  ( isset( $config['posts_per_page'] ) ? absint( $config['posts_per_page'] ) : 12 );

			// Get total posts count using temporary query
			$temp_args = array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			);

			if ( ! empty( $overrides['category'] ) ) {
				if ( is_numeric( $overrides['category'] ) ) {
					$temp_args['cat'] = absint( $overrides['category'] );
				} else {
					$temp_args['category_name'] = sanitize_text_field( $overrides['category'] );
				}
			}

			if ( ! empty( $search_term ) ) {
				$temp_args['s'] = $search_term;
			}

			$temp_query = new WP_Query( $temp_args );
			$total_posts = $temp_query->found_posts;

			$loaded_posts = $page * $posts_per_page;
			$total_pages = ceil( $total_posts / $posts_per_page );

			wp_send_json_success( array(
				'posts_html'   => $posts_html,
				'loaded_posts' => $loaded_posts,
				'total_posts'  => $total_posts,
				'current_page' => $page,
				'total_pages'  => $total_pages,
				'has_more'     => $page < $total_pages,
			) );
		} else {
			// Numbered pagination mode: return full HTML (posts + pagination)
			// Get pagination_type from POST (for proper rendering)
			$pagination_type = isset( $_POST['pagination_type'] ) ? sanitize_text_field( $_POST['pagination_type'] ) : 'numbered';

			$html = $public->render_view( $view_id, $overrides, false, true, $pagination_type );

			if ( empty( $html ) ) {
				wp_send_json_error( array(
					'message' => __( 'No posts found.', 'advanced-post-views-manager' )
				) );
			} else {
				wp_send_json_success( array(
					'html' => $html
				) );
			}
		}

		wp_die();
	}
}
