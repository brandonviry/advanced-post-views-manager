/**
 * Advanced Post Views Manager - Public JavaScript
 *
 * @package    AdvancedPostViewsManager
 * @since      1.0.0
 */

(function ($) {
	'use strict';

	/**
	 * Initialize when DOM is ready
	 */
	$(document).ready(function () {
		// Initialize views
		initializeViews();
	});

	/**
	 * Initialize all APVM views on the page
	 */
	function initializeViews() {
		$('.apvm-view').each(function () {
			var $view = $(this);
			var viewId = $view.data('view-id');

			// Add any view-specific initialization here
			// This is a placeholder for future features like:
			// - AJAX filtering
			// - Infinite scroll
			// - Load more functionality
		});
	}

	/**
	 * Handle image loading errors
	 */
	$(document).on('error', '.apvm-thumbnail-img', function () {
		$(this).closest('.apvm-grid-item-thumbnail, .apvm-list-item-thumbnail')
			.css({
				'background-color': '#f8f9fa',
				'display': 'flex',
				'align-items': 'center',
				'justify-content': 'center'
			})
			.html('<span style="color: #6c757d;">No image</span>');
	});

})(jQuery);
