<?php
/**
 * Admin Views List Page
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
	<h1 class="wp-heading-inline">
		<?php esc_html_e( 'Post Views', 'advanced-post-views-manager' ); ?>
	</h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=apvm-add-view' ) ); ?>" class="page-title-action">
		<?php esc_html_e( 'Add New', 'advanced-post-views-manager' ); ?>
	</a>
	<hr class="wp-header-end">

	<?php if ( isset( $_GET['message'] ) ) : ?>
		<?php
		$message = sanitize_text_field( $_GET['message'] );
		$messages = array(
			'saved'     => __( 'View saved successfully.', 'advanced-post-views-manager' ),
			'deleted'   => __( 'View deleted successfully.', 'advanced-post-views-manager' ),
			'duplicated' => __( 'View duplicated successfully.', 'advanced-post-views-manager' ),
		);
		?>
		<?php if ( isset( $messages[ $message ] ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php echo esc_html( $messages[ $message ] ); ?></p>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="apvm-views-container">
		<?php if ( empty( $views ) ) : ?>
			<div class="apvm-empty-state">
				<div class="apvm-empty-icon">
					<span class="dashicons dashicons-grid-view"></span>
				</div>
				<h2><?php esc_html_e( 'No views yet', 'advanced-post-views-manager' ); ?></h2>
				<p><?php esc_html_e( 'Create your first view to start displaying posts in custom layouts.', 'advanced-post-views-manager' ); ?></p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=apvm-add-view' ) ); ?>" class="button button-primary button-hero">
					<?php esc_html_e( 'Create Your First View', 'advanced-post-views-manager' ); ?>
				</a>
			</div>
		<?php else : ?>
			<div class="apvm-views-list">
				<div class="apvm-list-header">
					<div class="apvm-search-box">
						<input type="text" id="apvm-search-views" placeholder="<?php esc_attr_e( 'Search views...', 'advanced-post-views-manager' ); ?>" />
					</div>
					<div class="apvm-filter-box">
						<select id="apvm-filter-type">
							<option value=""><?php esc_html_e( 'All Types', 'advanced-post-views-manager' ); ?></option>
							<option value="grid"><?php esc_html_e( 'Grid', 'advanced-post-views-manager' ); ?></option>
							<option value="list"><?php esc_html_e( 'List', 'advanced-post-views-manager' ); ?></option>
							<option value="table"><?php esc_html_e( 'Table', 'advanced-post-views-manager' ); ?></option>
						</select>
					</div>
				</div>

				<div class="apvm-views-grid">
					<?php foreach ( $views as $view ) : ?>
						<?php
						$type_labels = array(
							'grid'  => __( 'Grid', 'advanced-post-views-manager' ),
							'list'  => __( 'List', 'advanced-post-views-manager' ),
							'table' => __( 'Table', 'advanced-post-views-manager' ),
						);
						$type_label = isset( $type_labels[ $view['type'] ] ) ? $type_labels[ $view['type'] ] : $view['type'];
						?>
						<div class="apvm-view-card" data-type="<?php echo esc_attr( $view['type'] ); ?>">
							<div class="apvm-view-card-header">
								<h3><?php echo esc_html( $view['name'] ); ?></h3>
								<span class="apvm-view-type apvm-type-<?php echo esc_attr( $view['type'] ); ?>">
									<?php echo esc_html( $type_label ); ?>
								</span>
							</div>
							<div class="apvm-view-card-body">
								<div class="apvm-view-meta">
									<span class="apvm-meta-item">
										<span class="dashicons dashicons-calendar"></span>
										<?php
										echo esc_html(
											sprintf(
												/* translators: %s: date */
												__( 'Created: %s', 'advanced-post-views-manager' ),
												isset( $view['created_at'] ) ? date_i18n( get_option( 'date_format' ), strtotime( $view['created_at'] ) ) : __( 'Unknown', 'advanced-post-views-manager' )
											)
										);
										?>
									</span>
								</div>
								<div class="apvm-view-shortcode">
									<code>[apvm_view id="<?php echo esc_attr( $view['id'] ); ?>"]</code>
									<button class="button button-small apvm-copy-shortcode" data-shortcode='[apvm_view id="<?php echo esc_attr( $view['id'] ); ?>"]'>
										<span class="dashicons dashicons-clipboard"></span>
										<?php esc_html_e( 'Copy', 'advanced-post-views-manager' ); ?>
									</button>
								</div>
							</div>
							<div class="apvm-view-card-actions">
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=apvm-add-view&view_id=' . $view['id'] ) ); ?>" class="button button-primary">
									<?php esc_html_e( 'Edit', 'advanced-post-views-manager' ); ?>
								</a>
								<button class="button apvm-duplicate-view" data-view-id="<?php echo esc_attr( $view['id'] ); ?>">
									<?php esc_html_e( 'Duplicate', 'advanced-post-views-manager' ); ?>
								</button>
								<button class="button apvm-delete-view" data-view-id="<?php echo esc_attr( $view['id'] ); ?>">
									<?php esc_html_e( 'Delete', 'advanced-post-views-manager' ); ?>
								</button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
