<?php
/**
 * View Model Class
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/includes/models
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * View Model Class.
 *
 * Handles all view-related data operations (CRUD).
 *
 * @since      1.0.0
 */
class APVM_View {

	/**
	 * Get all views.
	 *
	 * @since    1.0.0
	 * @return   array    Array of all views.
	 */
	public static function get_all() {
		$views_data = get_option( 'apvm_views', array() );
		return isset( $views_data['views'] ) ? $views_data['views'] : array();
	}

	/**
	 * Get a specific view by ID.
	 *
	 * @since    1.0.0
	 * @param    string $view_id    The view ID.
	 * @return   array|false        View data or false if not found.
	 */
	public static function get( $view_id ) {
		$views = self::get_all();
		return isset( $views[ $view_id ] ) ? $views[ $view_id ] : false;
	}

	/**
	 * Save a view (create or update).
	 *
	 * @since    1.0.0
	 * @param    array $view_data    The view data to save.
	 * @return   string|WP_Error     The view ID on success, WP_Error on failure.
	 */
	public static function save( $view_data ) {
		// Validate required fields
		if ( empty( $view_data['name'] ) ) {
			return new WP_Error( 'missing_name', __( 'View name is required.', 'advanced-post-views-manager' ) );
		}

		if ( empty( $view_data['type'] ) || ! in_array( $view_data['type'], array( 'grid', 'list', 'table' ) ) ) {
			return new WP_Error( 'invalid_type', __( 'Invalid view type.', 'advanced-post-views-manager' ) );
		}

		// Generate ID if not provided (new view)
		if ( empty( $view_data['id'] ) ) {
			$view_data['id'] = self::generate_unique_id();
			$view_data['created_at'] = current_time( 'mysql' );
		}

		$view_data['updated_at'] = current_time( 'mysql' );

		// Get all views
		$views_data = get_option( 'apvm_views', array() );
		if ( ! isset( $views_data['views'] ) ) {
			$views_data['views'] = array();
		}

		// Fire before save action
		do_action( 'apvm_before_save_view', $view_data['id'], $view_data );

		// Filter view data before save
		$view_data = apply_filters( 'apvm_view_data_before_save', $view_data, $view_data['id'] );

		// Save view
		$views_data['views'][ $view_data['id'] ] = $view_data;
		$views_data['meta']['last_updated'] = current_time( 'mysql' );

		$result = update_option( 'apvm_views', $views_data );

		if ( ! $result ) {
			return new WP_Error( 'save_failed', __( 'Failed to save view.', 'advanced-post-views-manager' ) );
		}

		// Fire after save action
		do_action( 'apvm_after_save_view', $view_data['id'], $view_data );

		return $view_data['id'];
	}

	/**
	 * Delete a view.
	 *
	 * @since    1.0.0
	 * @param    string $view_id    The view ID to delete.
	 * @return   bool               True on success, false on failure.
	 */
	public static function delete( $view_id ) {
		// Fire before delete action
		do_action( 'apvm_before_delete_view', $view_id );

		$views_data = get_option( 'apvm_views', array() );

		if ( ! isset( $views_data['views'][ $view_id ] ) ) {
			return false;
		}

		unset( $views_data['views'][ $view_id ] );
		$views_data['meta']['last_updated'] = current_time( 'mysql' );

		$result = update_option( 'apvm_views', $views_data );

		if ( $result ) {
			// Fire after delete action
			do_action( 'apvm_after_delete_view', $view_id );
		}

		return $result;
	}

	/**
	 * Duplicate a view.
	 *
	 * @since    1.0.0
	 * @param    string $view_id    The view ID to duplicate.
	 * @return   string|WP_Error    The new view ID on success, WP_Error on failure.
	 */
	public static function duplicate( $view_id ) {
		$view = self::get( $view_id );

		if ( ! $view ) {
			return new WP_Error( 'view_not_found', __( 'View not found.', 'advanced-post-views-manager' ) );
		}

		// Create a copy with a new ID and name
		$new_view = $view;
		unset( $new_view['id'] );
		unset( $new_view['created_at'] );
		unset( $new_view['updated_at'] );

		/* translators: %s: original view name */
		$new_view['name'] = sprintf( __( 'Copy of %s', 'advanced-post-views-manager' ), $view['name'] );

		return self::save( $new_view );
	}

	/**
	 * Generate a unique view ID.
	 *
	 * @since    1.0.0
	 * @return   string    A unique view ID.
	 */
	private static function generate_unique_id() {
		if ( function_exists( 'wp_generate_uuid4' ) ) {
			return 'view_' . str_replace( '-', '', wp_generate_uuid4() );
		}

		// Fallback for older WordPress versions
		return 'view_' . uniqid( '', true );
	}

	/**
	 * Get views by type.
	 *
	 * @since    1.0.0
	 * @param    string $type    The view type (grid, list, table).
	 * @return   array           Array of views matching the type.
	 */
	public static function get_by_type( $type ) {
		$all_views = self::get_all();
		return array_filter(
			$all_views,
			function( $view ) use ( $type ) {
				return isset( $view['type'] ) && $view['type'] === $type;
			}
		);
	}

	/**
	 * Check if a view exists.
	 *
	 * @since    1.0.0
	 * @param    string $view_id    The view ID.
	 * @return   bool               True if view exists, false otherwise.
	 */
	public static function exists( $view_id ) {
		return self::get( $view_id ) !== false;
	}
}
