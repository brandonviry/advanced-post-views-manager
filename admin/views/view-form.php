<?php
/**
 * Admin Add/Edit View Page
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/admin/views
 * @since      1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_edit = ! empty( $view );
$page_title = $is_edit ? __( 'Edit View', 'advanced-post-views-manager' ) : __( 'Add New View', 'advanced-post-views-manager' );
?>

<div class="wrap apvm-admin-wrap">
	<h1><?php echo esc_html( $page_title ); ?></h1>

	<form id="apvm-view-form" method="post" action="">
		<?php wp_nonce_field( 'apvm_save_view', 'apvm_view_nonce' ); ?>
		<input type="hidden" name="action" value="apvm_save_view">
		<?php if ( $is_edit ) : ?>
			<input type="hidden" name="view_id" value="<?php echo esc_attr( $view['id'] ); ?>">
		<?php endif; ?>

		<div class="apvm-form-container">
			<div class="apvm-form-main">
				<div class="apvm-form-section">
					<h2><?php esc_html_e( 'Basic Information', 'advanced-post-views-manager' ); ?></h2>

					<table class="form-table">
						<tr>
							<th scope="row">
								<label for="view_name"><?php esc_html_e( 'View Name', 'advanced-post-views-manager' ); ?> <span class="required">*</span></label>
							</th>
							<td>
								<input type="text"
									   id="view_name"
									   name="view_name"
									   class="regular-text"
									   value="<?php echo $is_edit ? esc_attr( $view['name'] ) : ''; ?>"
									   required>
								<p class="description"><?php esc_html_e( 'Give your view a descriptive name.', 'advanced-post-views-manager' ); ?></p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="view_type"><?php esc_html_e( 'View Type', 'advanced-post-views-manager' ); ?> <span class="required">*</span></label>
							</th>
							<td>
								<select id="view_type" name="view_type" required>
									<option value=""><?php esc_html_e( 'Select a type...', 'advanced-post-views-manager' ); ?></option>
									<option value="grid" <?php echo ( $is_edit && $view['type'] === 'grid' ) ? 'selected' : ''; ?>>
										<?php esc_html_e( 'Grid', 'advanced-post-views-manager' ); ?>
									</option>
									<option value="list" <?php echo ( $is_edit && $view['type'] === 'list' ) ? 'selected' : ''; ?>>
										<?php esc_html_e( 'List', 'advanced-post-views-manager' ); ?>
									</option>
									<option value="table" <?php echo ( $is_edit && $view['type'] === 'table' ) ? 'selected' : ''; ?>>
										<?php esc_html_e( 'Table', 'advanced-post-views-manager' ); ?>
									</option>
								</select>
								<p class="description"><?php esc_html_e( 'Choose how posts will be displayed.', 'advanced-post-views-manager' ); ?></p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="view_description"><?php esc_html_e( 'Description', 'advanced-post-views-manager' ); ?></label>
							</th>
							<td>
								<textarea id="view_description"
										  name="view_description"
										  class="large-text"
										  rows="3"><?php echo $is_edit && isset( $view['description'] ) ? esc_textarea( $view['description'] ) : ''; ?></textarea>
								<p class="description"><?php esc_html_e( 'Optional description for your reference.', 'advanced-post-views-manager' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="apvm-form-section">
					<h2><?php esc_html_e( 'Query Settings', 'advanced-post-views-manager' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Configure which posts to display.', 'advanced-post-views-manager' ); ?></p>

					<table class="form-table">
						<tr>
							<th scope="row">
								<label for="posts_per_page"><?php esc_html_e( 'Posts Per Page', 'advanced-post-views-manager' ); ?></label>
							</th>
							<td>
								<input type="number"
									   id="posts_per_page"
									   name="posts_per_page"
									   class="small-text"
									   min="1"
									   value="<?php echo $is_edit && isset( $view['config']['query']['posts_per_page'] ) ? esc_attr( $view['config']['query']['posts_per_page'] ) : '12'; ?>">
								<p class="description"><?php esc_html_e( 'Number of posts to display.', 'advanced-post-views-manager' ); ?></p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="orderby"><?php esc_html_e( 'Order By', 'advanced-post-views-manager' ); ?></label>
							</th>
							<td>
								<select id="orderby" name="orderby">
									<?php
									$orderby_value = $is_edit && isset( $view['config']['query']['orderby'] ) ? $view['config']['query']['orderby'] : 'date';
									$orderby_options = array(
										'date'          => __( 'Date', 'advanced-post-views-manager' ),
										'title'         => __( 'Title', 'advanced-post-views-manager' ),
										'modified'      => __( 'Last Modified', 'advanced-post-views-manager' ),
										'author'        => __( 'Author', 'advanced-post-views-manager' ),
										'comment_count' => __( 'Comment Count', 'advanced-post-views-manager' ),
										'rand'          => __( 'Random', 'advanced-post-views-manager' ),
									);
									?>
									<?php foreach ( $orderby_options as $value => $label ) : ?>
										<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $orderby_value, $value ); ?>>
											<?php echo esc_html( $label ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="order"><?php esc_html_e( 'Order', 'advanced-post-views-manager' ); ?></label>
							</th>
							<td>
								<select id="order" name="order">
									<?php
									$order_value = $is_edit && isset( $view['config']['query']['order'] ) ? $view['config']['query']['order'] : 'DESC';
									?>
									<option value="DESC" <?php selected( $order_value, 'DESC' ); ?>><?php esc_html_e( 'Descending', 'advanced-post-views-manager' ); ?></option>
									<option value="ASC" <?php selected( $order_value, 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'advanced-post-views-manager' ); ?></option>
								</select>
							</td>
						</tr>
					</table>
				</div>
			</div>

			<div class="apvm-form-sidebar">
				<div class="apvm-sidebar-section">
					<h3><?php esc_html_e( 'Actions', 'advanced-post-views-manager' ); ?></h3>
					<div class="apvm-actions">
						<button type="submit" class="button button-primary button-large">
							<?php echo $is_edit ? esc_html__( 'Update View', 'advanced-post-views-manager' ) : esc_html__( 'Create View', 'advanced-post-views-manager' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=apvm-views' ) ); ?>" class="button button-large">
							<?php esc_html_e( 'Cancel', 'advanced-post-views-manager' ); ?>
						</a>
					</div>
				</div>

				<?php if ( $is_edit ) : ?>
					<div class="apvm-sidebar-section">
						<h3><?php esc_html_e( 'Shortcode', 'advanced-post-views-manager' ); ?></h3>
						<div class="apvm-shortcode-display">
							<code>[apvm_view id="<?php echo esc_attr( $view['id'] ); ?>"]</code>
							<button type="button" class="button button-small apvm-copy-shortcode" data-shortcode='[apvm_view id="<?php echo esc_attr( $view['id'] ); ?>"]'>
								<span class="dashicons dashicons-clipboard"></span>
								<?php esc_html_e( 'Copy', 'advanced-post-views-manager' ); ?>
							</button>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</form>
</div>

<script>
jQuery(document).ready(function($) {
	$('#apvm-view-form').on('submit', function(e) {
		e.preventDefault();

		var $form = $(this);
		var $submitBtn = $form.find('button[type="submit"]');
		var originalText = $submitBtn.text();

		// Disable button during submission
		$submitBtn.prop('disabled', true).text('<?php esc_html_e( 'Saving...', 'advanced-post-views-manager' ); ?>');

		var formData = $form.serialize();

		$.ajax({
			url: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
			type: 'POST',
			data: formData,
			success: function(response) {
				if (response.success) {
					window.location.href = '<?php echo esc_url( admin_url( 'admin.php?page=apvm-views&message=saved' ) ); ?>';
				} else {
					alert(response.data.message || '<?php esc_html_e( 'Error saving view', 'advanced-post-views-manager' ); ?>');
					$submitBtn.prop('disabled', false).text(originalText);
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.error('AJAX Error:', textStatus, errorThrown);
				console.error('Response:', jqXHR.responseText);
				alert('<?php esc_html_e( 'Error saving view', 'advanced-post-views-manager' ); ?>');
				$submitBtn.prop('disabled', false).text(originalText);
			}
		});
	});
});
</script>
