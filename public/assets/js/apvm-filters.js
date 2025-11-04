/**
 * APVM Filters - AJAX filtering and search functionality
 *
 * @package AdvancedPostViewsManager
 * @since 0.2.0
 */

(function($) {
	'use strict';

	/**
	 * APVM Filters Module
	 */
	const APVMFilters = {

		/**
		 * Initialize the filters
		 */
		init: function() {
			this.bindEvents();
			this.initInfiniteScroll();
		},

		/**
		 * Bind event handlers
		 */
		bindEvents: function() {
			// Category filter change
			$(document).on('change', '.apvm-filter-category', this.handleFilterChange.bind(this));

			// Search input with debounce (300ms)
			let searchTimeout;
			$(document).on('input', '.apvm-search-input', function(e) {
				const $input = $(e.currentTarget);
				const $container = $input.closest('.apvm-view-container');

				clearTimeout(searchTimeout);
				searchTimeout = setTimeout(function() {
					APVMFilters.handleSearchChange($input, $container);
				}, 300);
			});

			// Search form submit (prevent default)
			$(document).on('submit', '.apvm-search-form', function(e) {
				e.preventDefault();
			});

			// Pagination button clicks (numbered pagination)
			$(document).on('click', '.apvm-pagination-btn:not([disabled])', this.handlePaginationClick.bind(this));

			// Load More button click
			$(document).on('click', '.apvm-load-more-btn', this.handleLoadMoreClick.bind(this));
		},

		/**
		 * Handle filter change (category dropdown)
		 */
		handleFilterChange: function(e) {
			const $select = $(e.currentTarget);
			const $container = $select.closest('.apvm-view-container');
			const viewId = $container.data('view-id');
			const category = $select.val();

			this.filterPosts(viewId, $container, { category: category });
		},

		/**
		 * Handle search input change
		 */
		handleSearchChange: function($input, $container) {
			const viewId = $container.data('view-id');
			const searchTerm = $input.val().trim();

			this.searchPosts(viewId, $container, searchTerm);
		},

		/**
		 * Filter posts via AJAX
		 */
		filterPosts: function(viewId, $container, filters) {
			// Show loading indicator
			this.showLoading($container);

			// Prepare AJAX data
			const data = {
				action: 'apvm_filter_posts',
				nonce: apvmAjax.nonce,
				view_id: viewId,
				category: filters.category || ''
			};

			// Make AJAX request
			$.ajax({
				url: apvmAjax.ajaxurl,
				type: 'POST',
				data: data,
				success: function(response) {
					if (response.success) {
						// Update the posts container
						const $postsContainer = $container.find('.apvm-posts-container');
						$postsContainer.html(response.data.html);
					} else {
						// Show error message
						APVMFilters.showError($container, response.data.message || 'An error occurred.');
					}
				},
				error: function() {
					APVMFilters.showError($container, 'Network error. Please try again.');
				},
				complete: function() {
					APVMFilters.hideLoading($container);
				}
			});
		},

		/**
		 * Search posts via AJAX
		 */
		searchPosts: function(viewId, $container, searchTerm) {
			// Show loading indicator
			this.showLoading($container);

			// Prepare AJAX data
			const data = {
				action: 'apvm_search_posts',
				nonce: apvmAjax.nonce,
				view_id: viewId,
				search_term: searchTerm
			};

			// Make AJAX request
			$.ajax({
				url: apvmAjax.ajaxurl,
				type: 'POST',
				data: data,
				success: function(response) {
					if (response.success) {
						// Update the posts container
						const $postsContainer = $container.find('.apvm-posts-container');
						$postsContainer.html(response.data.html);
					} else {
						// Show error or "no results" message
						APVMFilters.showError($container, response.data.message || 'No posts found.');
					}
				},
				error: function() {
					APVMFilters.showError($container, 'Network error. Please try again.');
				},
				complete: function() {
					APVMFilters.hideLoading($container);
				}
			});
		},

		/**
		 * Show loading indicator
		 */
		showLoading: function($container) {
			const $postsContainer = $container.find('.apvm-posts-container');

			// Add loading class
			$postsContainer.addClass('apvm-loading');

			// Add loading overlay if it doesn't exist
			if (!$container.find('.apvm-loading-overlay').length) {
				$postsContainer.append('<div class="apvm-loading-overlay"><div class="apvm-spinner"></div></div>');
			}
		},

		/**
		 * Hide loading indicator
		 */
		hideLoading: function($container) {
			const $postsContainer = $container.find('.apvm-posts-container');

			// Remove loading class
			$postsContainer.removeClass('apvm-loading');

			// Remove loading overlay
			$container.find('.apvm-loading-overlay').remove();
		},

		/**
		 * Show error message
		 */
		showError: function($container, message) {
			const $postsContainer = $container.find('.apvm-posts-container');
			$postsContainer.html('<div class="apvm-error-message">' + message + '</div>');
		},

		/**
		 * Handle pagination button click
		 */
		handlePaginationClick: function(e) {
			e.preventDefault();

			const $button = $(e.currentTarget);
			const page = $button.data('page');
			const $pagination = $button.closest('.apvm-pagination');
			const $container = $pagination.closest('.apvm-view-container');
			const viewId = $container.data('view-id');

			// Get active filters and search term if present
			const category = $container.find('.apvm-filter-category').val() || '';
			const searchTerm = $container.find('.apvm-search-input').val() || '';
			const postsPerPage = $container.data('posts-per-page') || '';

			this.paginatePosts(viewId, $container, page, { category: category, searchTerm: searchTerm, postsPerPage: postsPerPage });

			// Scroll to top of view container smoothly
			$('html, body').animate({
				scrollTop: $container.offset().top - 100
			}, 400);
		},

		/**
		 * Paginate posts via AJAX
		 */
		paginatePosts: function(viewId, $container, page, filters) {
			// Show loading indicator
			this.showLoading($container);

			// Prepare AJAX data
			const data = {
				action: 'apvm_paginate_posts',
				nonce: apvmAjax.nonce,
				view_id: viewId,
				page: page,
				category: filters.category || '',
				search_term: filters.searchTerm || '',
				posts_per_page: filters.postsPerPage || ''
			};

			// Make AJAX request
			$.ajax({
				url: apvmAjax.ajaxurl,
				type: 'POST',
				data: data,
				success: function(response) {
					console.log('=== APVM Pagination Debug ===');
					console.log('Response success:', response.success);
					console.log('Response HTML length:', response.data ? response.data.html.length : 0);
					console.log('Response HTML preview:', response.data ? response.data.html.substring(0, 500) : 'none');

					if (response.success) {
						// Replace posts container AND pagination
						const $postsContainer = $container.find('.apvm-posts-container');
						const $pagination = $container.find('.apvm-pagination');

						console.log('Posts container found:', $postsContainer.length);
						console.log('Pagination found:', $pagination.length);

						// Parse the response HTML - wrap in container to use .find() instead of .filter()
						// This handles the case where response contains a wrapper div (.apvm-view-container)
						const $responseHtml = $('<div>').html(response.data.html);
						const $newPostsContainer = $responseHtml.find('.apvm-posts-container');
						const $newPagination = $responseHtml.find('.apvm-pagination');

						console.log('New posts container found:', $newPostsContainer.length);
						console.log('New posts container HTML length:', $newPostsContainer.length ? $newPostsContainer.html().length : 0);
						console.log('New pagination found:', $newPagination.length);

						// Update posts
						if ($newPostsContainer.length && $newPostsContainer.html()) {
							const newPostsHTML = $newPostsContainer.html();
							console.log('Updating posts with HTML length:', newPostsHTML.length);
							console.log('New posts HTML preview:', newPostsHTML.substring(0, 200));
							$postsContainer.html(newPostsHTML);
							console.log('Posts updated successfully');
						} else {
							console.error('No new posts container found or empty!');
							console.log('$newPostsContainer.length:', $newPostsContainer.length);
							console.log('$newPostsContainer.html():', $newPostsContainer.html());
						}

						// Update pagination
						if ($newPagination.length) {
							console.log('Updating pagination');
							if ($pagination.length) {
								$pagination.replaceWith($newPagination);
								console.log('Pagination replaced');
							} else {
								// Try to append after posts container as fallback
								$postsContainer.after($newPagination);
								console.log('Pagination appended after posts');
							}
						} else {
							console.log('No pagination in response (likely single page), keeping existing pagination visible');
						}
						// Note: If no pagination in response (single page), keep existing pagination visible
						// so user can navigate back to other pages
					} else {
						console.error('Response error:', response.data ? response.data.message : 'unknown');
						// Show error message
						APVMFilters.showError($container, response.data.message || 'An error occurred.');
					}
				},
				error: function() {
					APVMFilters.showError($container, 'Network error. Please try again.');
				},
				complete: function() {
					APVMFilters.hideLoading($container);
				}
			});
		},

		/**
		 * Handle Load More button click
		 */
		handleLoadMoreClick: function(e) {
			e.preventDefault();

			const $button = $(e.currentTarget);
			const page = $button.data('page');
			const $wrapper = $button.closest('.apvm-load-more-wrapper');
			const $container = $wrapper.closest('.apvm-view-container');
			const viewId = $container.data('view-id');

			// Get active filters and search term if present
			const category = $container.find('.apvm-filter-category').val() || '';
			const searchTerm = $container.find('.apvm-search-input').val() || '';
			const postsPerPage = $container.data('posts-per-page') || '';

			this.loadMorePosts(viewId, $container, page, { category: category, searchTerm: searchTerm, postsPerPage: postsPerPage });
		},

		/**
		 * Load more posts via AJAX (append mode)
		 */
		loadMorePosts: function(viewId, $container, page, filters) {
			const $button = $container.find('.apvm-load-more-btn');
			const $buttonText = $button.find('.apvm-load-more-text');
			const $buttonSpinner = $button.find('.apvm-load-more-spinner');

			// Show loading state on button
			$button.prop('disabled', true);
			$buttonText.hide();
			$buttonSpinner.show();

			// Prepare AJAX data with load_more flag
			const data = {
				action: 'apvm_paginate_posts',
				nonce: apvmAjax.nonce,
				view_id: viewId,
				page: page,
				category: filters.category || '',
				search_term: filters.searchTerm || '',
				posts_per_page: filters.postsPerPage || '',
				load_more: true  // Flag for append mode
			};

			// Make AJAX request
			$.ajax({
				url: apvmAjax.ajaxurl,
				type: 'POST',
				data: data,
				success: function(response) {
					if (response.success) {
						const $postsContainer = $container.find('.apvm-posts-container');
						const $loadMoreWrapper = $container.find('.apvm-load-more-wrapper');

						// Parse the new posts HTML
						const $newPosts = $(response.data.posts_html);

						// Hide new posts initially for fade-in animation
						$newPosts.hide();

						// Append to posts container
						// Find the appropriate container based on view type
						const $gridContainer = $postsContainer.find('.apvm-grid-container');
						const $listContainer = $postsContainer.find('.apvm-list-container');
						const $tableBody = $postsContainer.find('.apvm-table tbody');

						if ($gridContainer.length) {
							// Grid view: append grid items
							const $gridItems = $newPosts.filter('.apvm-grid-item').add($newPosts.find('.apvm-grid-item'));
							$gridContainer.append($gridItems);
							$gridItems.fadeIn(400);
						} else if ($listContainer.length) {
							// List view: append list items
							const $listItems = $newPosts.filter('.apvm-list-item').add($newPosts.find('.apvm-list-item'));
							$listContainer.append($listItems);
							$listItems.fadeIn(400);
						} else if ($tableBody.length) {
							// Table view: append table rows
							const $tableRows = $newPosts.filter('.apvm-table-row').add($newPosts.find('.apvm-table-row'));
							$tableBody.append($tableRows);
							$tableRows.fadeIn(400);
						} else {
							// Fallback: just append to posts container
							$postsContainer.append($newPosts);
							$newPosts.fadeIn(400);
						}

						// Update container data attributes
						$container.attr('data-current-page', response.data.current_page);

						// Update or hide Load More button
						if (response.data.has_more) {
							// Update button for next page
							$button.data('page', response.data.current_page + 1);

							// Update counter
							$loadMoreWrapper.find('.apvm-load-more-counter').text(
								'Showing ' + response.data.loaded_posts + ' of ' + response.data.total_posts + ' posts'
							);

							// Re-enable button
							$button.prop('disabled', false);
							$buttonText.show();
							$buttonSpinner.hide();
						} else {
							// All posts loaded - show message
							$loadMoreWrapper.addClass('apvm-all-loaded');
							$loadMoreWrapper.html('<p class="apvm-load-more-message">All posts loaded</p>');
						}
					} else {
						// Show error
						alert(response.data.message || 'An error occurred while loading more posts.');

						// Re-enable button
						$button.prop('disabled', false);
						$buttonText.show();
						$buttonSpinner.hide();
					}
				},
				error: function() {
					alert('Network error. Please try again.');

					// Re-enable button
					$button.prop('disabled', false);
					$buttonText.show();
					$buttonSpinner.hide();
				}
			});
		},

		/**
		 * Initialize Infinite Scroll for all containers with pagination_type="infinite"
		 *
		 * @since 0.5.0
		 */
		initInfiniteScroll: function() {
			const self = this;

			// Find all containers with infinite scroll enabled
			$('.apvm-view-container[data-pagination-type="infinite"]').each(function() {
				const $container = $(this);
				self.setupInfiniteScrollObserver($container);
			});
		},

		/**
		 * Setup Intersection Observer for a specific container
		 *
		 * @since 0.5.0
		 * @param {jQuery} $container The view container
		 */
		setupInfiniteScrollObserver: function($container) {
			const self = this;
			const $button = $container.find('.apvm-load-more-btn');

			if (!$button.length) {
				return; // No button to observe
			}

			// Check if Intersection Observer is supported
			if (!('IntersectionObserver' in window)) {
				console.log('Intersection Observer not supported, falling back to Load More button');
				return;
			}

			// Create Intersection Observer
			const observer = new IntersectionObserver(function(entries) {
				entries.forEach(function(entry) {
					// When button becomes visible and is not disabled
					if (entry.isIntersecting && !$button.prop('disabled')) {
						// Trigger load more automatically
						const page = $button.data('page');
						const viewId = $container.data('view-id');

						// Get active filters and search term
						const category = $container.find('.apvm-filter-category').val() || '';
						const searchTerm = $container.find('.apvm-search-input').val() || '';
						const postsPerPage = $container.data('posts-per-page') || '';

						// Load more posts (infinite scroll mode)
						self.loadMorePosts(viewId, $container, page, {
							category: category,
							searchTerm: searchTerm,
							postsPerPage: postsPerPage
						});
					}
				});
			}, {
				root: null, // Use viewport as root
				rootMargin: '200px', // Trigger 200px before button is visible
				threshold: 0.1 // Trigger when 10% of button is visible
			});

			// Start observing the Load More button
			observer.observe($button[0]);

			// Store observer reference for potential cleanup
			$container.data('infinite-observer', observer);
		}
	};

	/**
	 * Initialize on document ready
	 */
	$(document).ready(function() {
		APVMFilters.init();
	});

})(jQuery);
