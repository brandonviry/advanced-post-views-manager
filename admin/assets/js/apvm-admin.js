/**
 * Admin JavaScript for Advanced Post Views Manager
 *
 * @package    AdvancedPostViewsManager
 * @since      1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /**
         * Copy shortcode to clipboard
         */
        $('.apvm-copy-shortcode').on('click', function(e) {
            e.preventDefault();

            var shortcode = $(this).data('shortcode');
            var $button = $(this);
            var originalText = $button.text().trim();

            // Create temporary textarea
            var $temp = $('<textarea>');
            $('body').append($temp);
            $temp.val(shortcode).select();
            document.execCommand('copy');
            $temp.remove();

            // Show feedback
            $button.text('Copied!');

            // Reset button text after 2 seconds
            setTimeout(function() {
                $button.html('<span class="dashicons dashicons-clipboard"></span> Copy');
            }, 2000);
        });

        /**
         * Delete view
         */
        $('.apvm-delete-view').on('click', function(e) {
            e.preventDefault();

            var viewId = $(this).data('view-id');
            var $card = $(this).closest('.apvm-view-card');

            if (!confirm(apvmAdmin.strings.confirmDelete)) {
                return;
            }

            $.ajax({
                url: apvmAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'apvm_delete_view',
                    nonce: apvmAdmin.nonce,
                    view_id: viewId
                },
                success: function(response) {
                    if (response.success) {
                        $card.fadeOut(300, function() {
                            $(this).remove();

                            // Check if no views left
                            if ($('.apvm-view-card').length === 0) {
                                location.reload();
                            }
                        });
                    } else {
                        alert(response.data.message || 'Error deleting view');
                    }
                },
                error: function() {
                    alert('Error deleting view');
                }
            });
        });

        /**
         * Duplicate view
         */
        $('.apvm-duplicate-view').on('click', function(e) {
            e.preventDefault();

            var viewId = $(this).data('view-id');
            var $button = $(this);
            var originalText = $button.text();

            $button.prop('disabled', true).text('Duplicating...');

            $.ajax({
                url: apvmAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'apvm_duplicate_view',
                    nonce: apvmAdmin.nonce,
                    view_id: viewId
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.data.message || 'Error duplicating view');
                        $button.prop('disabled', false).text(originalText);
                    }
                },
                error: function() {
                    alert('Error duplicating view');
                    $button.prop('disabled', false).text(originalText);
                }
            });
        });

        /**
         * Search views
         */
        $('#apvm-search-views').on('keyup', function() {
            var searchTerm = $(this).val().toLowerCase();

            $('.apvm-view-card').each(function() {
                var viewName = $(this).find('h3').text().toLowerCase();

                if (viewName.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        /**
         * Filter views by type
         */
        $('#apvm-filter-type').on('change', function() {
            var filterType = $(this).val();

            if (filterType === '') {
                $('.apvm-view-card').show();
            } else {
                $('.apvm-view-card').each(function() {
                    if ($(this).data('type') === filterType) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
        });

        /**
         * AJAX handler for saving views (fallback if form submission doesn't work)
         */
        window.apvmSaveView = function(formData) {
            return $.ajax({
                url: apvmAdmin.ajaxUrl,
                type: 'POST',
                data: formData,
                dataType: 'json'
            });
        };

    });

})(jQuery);
