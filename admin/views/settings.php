<?php
/**
 * Admin Settings Page
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/admin/views
 * @since      1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap apvm-admin-wrap">
	<h1><?php esc_html_e( 'Advanced Post Views Manager - Settings', 'advanced-post-views-manager' ); ?></h1>

	<form method="post" action="options.php">
		<?php
		settings_fields( 'apvm_settings' );
		do_settings_sections( 'apvm-settings' );
		?>

		<table class="form-table">
			<tr>
				<th scope="row">
					<label for="apvm_cache_enabled"><?php esc_html_e( 'Enable Caching', 'advanced-post-views-manager' ); ?></label>
				</th>
				<td>
					<label>
						<input type="checkbox" id="apvm_cache_enabled" name="apvm_settings[cache_enabled]" value="1" <?php checked( get_option( 'apvm_settings' )['cache_enabled'] ?? true, true ); ?>>
						<?php esc_html_e( 'Enable caching for better performance', 'advanced-post-views-manager' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'Caching can significantly improve performance, especially for views with many posts.', 'advanced-post-views-manager' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="apvm_cache_duration"><?php esc_html_e( 'Cache Duration', 'advanced-post-views-manager' ); ?></label>
				</th>
				<td>
					<input type="number" id="apvm_cache_duration" name="apvm_settings[cache_duration]" value="<?php echo esc_attr( get_option( 'apvm_settings' )['cache_duration'] ?? 3600 ); ?>" class="small-text"> <?php esc_html_e( 'seconds', 'advanced-post-views-manager' ); ?>
					<p class="description"><?php esc_html_e( 'How long to cache view data (default: 3600 seconds = 1 hour).', 'advanced-post-views-manager' ); ?></p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>

	<hr>

	<h2><?php esc_html_e( 'System Information', 'advanced-post-views-manager' ); ?></h2>
	<table class="widefat">
		<tr>
			<td><strong><?php esc_html_e( 'Plugin Version', 'advanced-post-views-manager' ); ?></strong></td>
			<td><?php echo esc_html( APVM_VERSION ); ?></td>
		</tr>
		<tr>
			<td><strong><?php esc_html_e( 'WordPress Version', 'advanced-post-views-manager' ); ?></strong></td>
			<td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
		</tr>
		<tr>
			<td><strong><?php esc_html_e( 'PHP Version', 'advanced-post-views-manager' ); ?></strong></td>
			<td><?php echo esc_html( PHP_VERSION ); ?></td>
		</tr>
		<tr>
			<td><strong><?php esc_html_e( 'Total Views', 'advanced-post-views-manager' ); ?></strong></td>
			<td><?php echo esc_html( count( APVM_View::get_all() ) ); ?></td>
		</tr>
	</table>
</div>
