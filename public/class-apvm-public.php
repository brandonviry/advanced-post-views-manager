<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package    AdvancedPostViewsManager
 * @subpackage AdvancedPostViewsManager/public
 * @author     Viry Brandon
 * @since      1.0.0
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for enqueuing the public-facing
 * stylesheet and JavaScript, as well as rendering views.
 *
 * @since      1.0.0
 */
class APVM_Public {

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
	 * @param    string $plugin_name       The name of the plugin.
	 * @param    string $version           The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			APVM_PLUGIN_URL . 'public/assets/css/apvm-public.css',
			array(),
			$this->version,
			'all'
		);

		// Enqueue dynamic styles from Design Builder
		$upload_dir = wp_upload_dir();
		$css_file = $upload_dir['basedir'] . '/apvm-styles/apvm-dynamic-styles.css';
		$css_url = $upload_dir['baseurl'] . '/apvm-styles/apvm-dynamic-styles.css';

		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				'apvm-dynamic-styles',
				$css_url,
				array( $this->plugin_name ),
				filemtime( $css_file ), // Cache busting based on file modification time
				'all'
			);
		}
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			APVM_PLUGIN_URL . 'public/assets/js/apvm-public.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		// Enqueue filters script for AJAX functionality
		wp_enqueue_script(
			$this->plugin_name . '-filters',
			APVM_PLUGIN_URL . 'public/assets/js/apvm-filters.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		// Localize script with AJAX URL and nonce
		wp_localize_script(
			$this->plugin_name . '-filters',
			'apvmAjax',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'apvm_ajax_nonce' ),
			)
		);
	}

	/**
	 * Register shortcodes.
	 *
	 * @since    1.0.0
	 */
	public function register_shortcodes() {
		add_shortcode( 'apvm_view', array( $this, 'render_view_shortcode' ) );
	}

	/**
	 * Shortcode callback to render a view.
	 *
	 * @since    1.0.0
	 * @param    array $atts    Shortcode attributes.
	 * @return   string         Rendered HTML output.
	 */
	public function render_view_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'id'               => '',
				'posts_per_page'   => '',
				'category'         => '',
				'tag'              => '',
				'author'           => '',
				'orderby'          => '',
				'order'            => '',
				'show_filters'     => 'false',
				'show_pagination'  => 'true',
				'pagination_type'  => 'numbered', // 'numbered', 'load_more', 'infinite'
			),
			$atts,
			'apvm_view'
		);

		if ( empty( $atts['id'] ) ) {
			return '<p class="apvm-error">' . esc_html__( 'View ID is required.', 'advanced-post-views-manager' ) . '</p>';
		}

		// Prepare overrides array (only include non-empty values)
		$overrides = array();

		if ( ! empty( $atts['posts_per_page'] ) ) {
			$overrides['posts_per_page'] = absint( $atts['posts_per_page'] );
		}

		if ( ! empty( $atts['category'] ) ) {
			$overrides['category'] = sanitize_text_field( $atts['category'] );
		}

		if ( ! empty( $atts['tag'] ) ) {
			$overrides['tag'] = sanitize_text_field( $atts['tag'] );
		}

		if ( ! empty( $atts['author'] ) ) {
			$overrides['author'] = sanitize_text_field( $atts['author'] );
		}

		if ( ! empty( $atts['orderby'] ) ) {
			$overrides['orderby'] = sanitize_text_field( $atts['orderby'] );
		}

		if ( ! empty( $atts['order'] ) ) {
			$overrides['order'] = strtoupper( sanitize_text_field( $atts['order'] ) );
			if ( ! in_array( $overrides['order'], array( 'ASC', 'DESC' ) ) ) {
				$overrides['order'] = 'DESC';
			}
		}

		// Parse show_filters attribute (accepts: "true", "false", "1", "0", "yes", "no")
		$show_filters = filter_var( $atts['show_filters'], FILTER_VALIDATE_BOOLEAN );

		// Parse show_pagination attribute
		$show_pagination = filter_var( $atts['show_pagination'], FILTER_VALIDATE_BOOLEAN );

		// Validate and sanitize pagination_type
		$pagination_type = sanitize_text_field( $atts['pagination_type'] );
		$valid_types = array( 'numbered', 'load_more', 'infinite' );
		if ( ! in_array( $pagination_type, $valid_types, true ) ) {
			$pagination_type = 'numbered'; // Default to numbered if invalid
		}

		// Get current page from URL query string (for pagination)
		$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
		if ( $paged > 1 ) {
			$overrides['paged'] = $paged;
		}

		return $this->render_view( $atts['id'], $overrides, $show_filters, $show_pagination, $pagination_type );
	}

	/**
	 * Render a view by ID.
	 *
	 * @since    1.0.0
	 * @param    string $view_id    The view ID to render.
	 * @param    array  $overrides  Optional. Overrides for query parameters.
	 * @param    bool   $include_filters  Optional. Whether to include filter UI (default: true).
	 * @param    bool   $include_pagination Optional. Whether to include pagination (default: true).
	 * @param    string $pagination_type Optional. Type of pagination: 'numbered', 'load_more', 'infinite' (default: 'numbered').
	 * @return   string             Rendered HTML output.
	 */
	public function render_view( $view_id, $overrides = array(), $include_filters = true, $include_pagination = true, $pagination_type = 'numbered' ) {
		// Get view data
		$view = APVM_View::get( $view_id );

		if ( ! $view ) {
			return '<p class="apvm-error">' . esc_html__( 'View not found.', 'advanced-post-views-manager' ) . '</p>';
		}

		// Get posts based on view configuration with pagination data
		$query = $this->get_posts_for_view( $view, $overrides, true );
		$posts = $query->posts;

		// Render based on view type
		$posts_html = '';

		switch ( $view['type'] ) {
			case 'grid':
				$posts_html = $this->render_grid( $view, $posts );
				break;
			case 'list':
				$posts_html = $this->render_list( $view, $posts );
				break;
			case 'table':
				$posts_html = $this->render_table( $view, $posts );
				break;
			default:
				$posts_html = '<p class="apvm-error">' . esc_html__( 'Invalid view type.', 'advanced-post-views-manager' ) . '</p>';
		}

		// Get pagination data
		$config = isset( $view['config']['query'] ) ? $view['config']['query'] : array();
		$posts_per_page = isset( $overrides['posts_per_page'] ) ? absint( $overrides['posts_per_page'] ) :
						  ( isset( $config['posts_per_page'] ) ? absint( $config['posts_per_page'] ) : 12 );
		$current_page = isset( $overrides['paged'] ) ? absint( $overrides['paged'] ) : 1;
		$total_posts = $query->found_posts;

		// If filters and pagination are disabled, return just the posts HTML
		if ( ! $include_filters && ! $include_pagination ) {
			return $posts_html;
		}

		// Calculate total pages
		$total_pages = ceil( $total_posts / $posts_per_page );

		// Build complete output with filter UI and pagination
		$output = '<div class="apvm-view-container" data-view-id="' . esc_attr( $view_id ) . '" data-posts-per-page="' . esc_attr( $posts_per_page ) . '" data-pagination-type="' . esc_attr( $pagination_type ) . '" data-current-page="' . esc_attr( $current_page ) . '" data-total-pages="' . esc_attr( $total_pages ) . '" data-total-posts="' . esc_attr( $total_posts ) . '">';

		// Add filter UI if enabled
		if ( $include_filters ) {
			$output .= $this->render_filter_ui( $view );
		}

		// Add posts container
		$output .= '<div class="apvm-posts-container">';
		$output .= $posts_html;
		$output .= '</div>';

		// Add pagination if enabled
		if ( $include_pagination ) {
			if ( $pagination_type === 'load_more' || $pagination_type === 'infinite' ) {
				$loaded_posts = $current_page * $posts_per_page;
				$output .= $this->render_load_more_button( $current_page, $total_pages, $loaded_posts, $total_posts, $view_id );
			} else {
				// Numbered pagination (default)
				$output .= $this->render_pagination( $total_posts, $posts_per_page, $current_page, $view_id );
			}
		}

		$output .= '</div>';

		return $output;
	}

	/**
	 * Get posts for a view based on its configuration.
	 *
	 * @since    1.0.0
	 * @param    array $view       The view configuration.
	 * @param    array $overrides  Optional. Overrides for query parameters.
	 * @param    bool  $return_query Optional. Return full WP_Query object instead of posts array (default: false).
	 * @return   array|WP_Query    Array of WP_Post objects or WP_Query object if $return_query is true.
	 */
	private function get_posts_for_view( $view, $overrides = array(), $return_query = false ) {
		$config = isset( $view['config']['query'] ) ? $view['config']['query'] : array();

		// Determine posts_per_page: use override if provided, otherwise use view config, otherwise default to 12
		$posts_per_page = 12; // Default
		if ( isset( $config['posts_per_page'] ) ) {
			$posts_per_page = absint( $config['posts_per_page'] );
		}
		if ( ! empty( $overrides['posts_per_page'] ) ) {
			$posts_per_page = absint( $overrides['posts_per_page'] );
		}

		// Debug logging - NOUVEAU CODE v2
		error_log( 'APVM DEBUG v2 - Config posts_per_page: ' . ( isset( $config['posts_per_page'] ) ? $config['posts_per_page'] : 'NOT SET' ) );
		error_log( 'APVM DEBUG v2 - Override posts_per_page: ' . ( isset( $overrides['posts_per_page'] ) ? $overrides['posts_per_page'] : 'NOT SET' ) );
		error_log( 'APVM DEBUG v2 - Final posts_per_page: ' . $posts_per_page );

		// Base query args from view configuration
		$args = array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => $posts_per_page,
			'orderby'        => isset( $config['orderby'] ) ? sanitize_text_field( $config['orderby'] ) : 'date',
			'order'          => isset( $config['order'] ) ? sanitize_text_field( $config['order'] ) : 'DESC',
		);

		if ( ! empty( $overrides['orderby'] ) ) {
			$args['orderby'] = sanitize_text_field( $overrides['orderby'] );
		}

		if ( ! empty( $overrides['order'] ) ) {
			$args['order'] = sanitize_text_field( $overrides['order'] );
		}

		// Handle category filter
		if ( ! empty( $overrides['category'] ) ) {
			// Check if it's a numeric ID or a slug
			if ( is_numeric( $overrides['category'] ) ) {
				$args['cat'] = absint( $overrides['category'] );
			} else {
				$args['category_name'] = sanitize_text_field( $overrides['category'] );
			}
		}

		// Handle tag filter
		if ( ! empty( $overrides['tag'] ) ) {
			// Check if it's a numeric ID or a slug
			if ( is_numeric( $overrides['tag'] ) ) {
				$args['tag_id'] = absint( $overrides['tag'] );
			} else {
				$args['tag'] = sanitize_text_field( $overrides['tag'] );
			}
		}

		// Handle author filter
		if ( ! empty( $overrides['author'] ) ) {
			// Check if it's a numeric ID
			if ( is_numeric( $overrides['author'] ) ) {
				$args['author'] = absint( $overrides['author'] );
			} else {
				// Try to get user by login or nicename
				$user = get_user_by( 'login', $overrides['author'] );
				if ( ! $user ) {
					$user = get_user_by( 'slug', $overrides['author'] );
				}
				if ( $user ) {
					$args['author'] = $user->ID;
				} else {
					// Author not found: use post__in with empty array to force no results
					$args['post__in'] = array( 0 );
				}
			}
		}

		// Handle pagination (paged parameter from overrides)
		if ( ! empty( $overrides['paged'] ) ) {
			$args['paged'] = absint( $overrides['paged'] );
		}

		// Allow filtering of query args
		$args = apply_filters( 'apvm_view_query_args', $args, $view, $overrides );

		// Debug logging
		error_log( '=== APVM get_posts_for_view Debug ===' );
		error_log( 'View ID: ' . $view['id'] );
		error_log( 'Query Args: ' . print_r( $args, true ) );

		$query = new WP_Query( $args );

		error_log( 'Found posts: ' . $query->found_posts );
		error_log( 'Post count: ' . $query->post_count );
		error_log( 'Max num pages: ' . $query->max_num_pages );

		// Return full query object if requested (for pagination data)
		if ( $return_query ) {
			return $query;
		}

		return $query->posts;
	}

	/**
	 * Render filter UI (category dropdown + search bar).
	 *
	 * @since    0.2.0
	 * @param    array $view     The view configuration.
	 * @return   string          Filter UI HTML.
	 */
	private function render_filter_ui( $view ) {
		ob_start();
		?>
		<div class="apvm-filters">
			<div class="apvm-filters-row">
				<!-- Category Filter -->
				<div class="apvm-filter-item">
					<label for="apvm-category-filter-<?php echo esc_attr( $view['id'] ); ?>">
						<?php esc_html_e( 'Filter by Category:', 'advanced-post-views-manager' ); ?>
					</label>
					<select id="apvm-category-filter-<?php echo esc_attr( $view['id'] ); ?>" class="apvm-filter-category">
						<option value=""><?php esc_html_e( 'All Categories', 'advanced-post-views-manager' ); ?></option>
						<?php
						$categories = get_categories( array(
							'hide_empty' => true,
							'orderby'    => 'name',
							'order'      => 'ASC',
						) );

						foreach ( $categories as $category ) :
							?>
							<option value="<?php echo esc_attr( $category->slug ); ?>">
								<?php echo esc_html( $category->name ); ?>
								(<?php echo intval( $category->count ); ?>)
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<!-- Search Bar -->
				<div class="apvm-filter-item">
					<label for="apvm-search-<?php echo esc_attr( $view['id'] ); ?>">
						<?php esc_html_e( 'Search:', 'advanced-post-views-manager' ); ?>
					</label>
					<form class="apvm-search-form" role="search">
						<input
							type="search"
							id="apvm-search-<?php echo esc_attr( $view['id'] ); ?>"
							class="apvm-search-input"
							placeholder="<?php esc_attr_e( 'Search posts...', 'advanced-post-views-manager' ); ?>"
							autocomplete="off"
						/>
					</form>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Render view in grid layout.
	 *
	 * @since    1.0.0
	 * @param    array $view     The view configuration.
	 * @param    array $posts    Array of WP_Post objects.
	 * @return   string          Rendered HTML output.
	 */
	private function render_grid( $view, $posts ) {
		if ( empty( $posts ) ) {
			return '<p class="apvm-no-posts">' . esc_html__( 'No posts found.', 'advanced-post-views-manager' ) . '</p>';
		}

		ob_start();

		?>
		<div class="apvm-view apvm-view-grid" data-view-id="<?php echo esc_attr( $view['id'] ); ?>">
			<div class="apvm-grid-container">
				<?php foreach ( $posts as $post ) : setup_postdata( $post ); ?>
					<article class="apvm-grid-item" data-post-id="<?php echo esc_attr( $post->ID ); ?>">
						<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
							<div class="apvm-grid-item-thumbnail">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
									<?php echo get_the_post_thumbnail( $post->ID, 'medium', array( 'class' => 'apvm-thumbnail-img' ) ); ?>
								</a>
							</div>
						<?php endif; ?>

						<div class="apvm-grid-item-content">
							<h3 class="apvm-grid-item-title">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $post->ID ) ); ?>
								</a>
							</h3>

							<div class="apvm-grid-item-meta">
								<span class="apvm-meta-date">
									<?php echo esc_html( get_the_date( '', $post->ID ) ); ?>
								</span>
								<span class="apvm-meta-author">
									<?php echo esc_html__( 'by', 'advanced-post-views-manager' ) . ' ' . esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?>
								</span>
							</div>

							<div class="apvm-grid-item-excerpt">
								<?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $post->ID ), 20 ) ); ?>
							</div>

							<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="apvm-grid-item-link">
								<?php echo esc_html__( 'Read More', 'advanced-post-views-manager' ); ?>
							</a>
						</div>
					</article>
				<?php endforeach; wp_reset_postdata(); ?>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Render view in list layout.
	 *
	 * @since    1.0.0
	 * @param    array $view     The view configuration.
	 * @param    array $posts    Array of WP_Post objects.
	 * @return   string          Rendered HTML output.
	 */
	private function render_list( $view, $posts ) {
		if ( empty( $posts ) ) {
			return '<p class="apvm-no-posts">' . esc_html__( 'No posts found.', 'advanced-post-views-manager' ) . '</p>';
		}

		ob_start();

		?>
		<div class="apvm-view apvm-view-list" data-view-id="<?php echo esc_attr( $view['id'] ); ?>">
			<div class="apvm-list-container">
				<?php foreach ( $posts as $post ) : setup_postdata( $post ); ?>
					<article class="apvm-list-item" data-post-id="<?php echo esc_attr( $post->ID ); ?>">
						<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
							<div class="apvm-list-item-thumbnail">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
									<?php echo get_the_post_thumbnail( $post->ID, 'thumbnail', array( 'class' => 'apvm-thumbnail-img' ) ); ?>
								</a>
							</div>
						<?php endif; ?>

						<div class="apvm-list-item-content">
							<h3 class="apvm-list-item-title">
								<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $post->ID ) ); ?>
								</a>
							</h3>

							<div class="apvm-list-item-meta">
								<span class="apvm-meta-date">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
										<path d="M11 1a1 1 0 0 1 1 1v1h1a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h1V2a1 1 0 1 1 2 0v1h4V2a1 1 0 0 1 1-1zM3 5a1 1 0 0 0-1 1v1h12V6a1 1 0 0 0-1-1H3zm-1 4v5a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V9H2z"/>
									</svg>
									<?php echo esc_html( get_the_date( '', $post->ID ) ); ?>
								</span>
								<span class="apvm-meta-author">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
										<path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM2 14s-1 0-1-1 1-4 7-4 7 3 7 4-1 1-1 1H2z"/>
									</svg>
									<?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?>
								</span>
								<?php
								$categories = get_the_category( $post->ID );
								if ( ! empty( $categories ) ) :
									?>
									<span class="apvm-meta-category">
										<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
											<path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
										</svg>
										<?php echo esc_html( $categories[0]->name ); ?>
									</span>
								<?php endif; ?>
							</div>

							<div class="apvm-list-item-excerpt">
								<?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $post->ID ), 35 ) ); ?>
							</div>

							<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="apvm-list-item-link">
								<?php echo esc_html__( 'Read More', 'advanced-post-views-manager' ); ?>
								<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
									<path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
								</svg>
							</a>
						</div>
					</article>
				<?php endforeach; wp_reset_postdata(); ?>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Render view in table layout.
	 *
	 * @since    1.0.0
	 * @param    array $view     The view configuration.
	 * @param    array $posts    Array of WP_Post objects.
	 * @return   string          Rendered HTML output.
	 */
	private function render_table( $view, $posts ) {
		if ( empty( $posts ) ) {
			return '<p class="apvm-no-posts">' . esc_html__( 'No posts found.', 'advanced-post-views-manager' ) . '</p>';
		}

		ob_start();

		?>
		<div class="apvm-view apvm-view-table" data-view-id="<?php echo esc_attr( $view['id'] ); ?>">
			<div class="apvm-table-container">
				<table class="apvm-table">
					<thead>
						<tr>
							<th class="apvm-table-col-thumbnail"><?php echo esc_html__( 'Image', 'advanced-post-views-manager' ); ?></th>
							<th class="apvm-table-col-title"><?php echo esc_html__( 'Title', 'advanced-post-views-manager' ); ?></th>
							<th class="apvm-table-col-author"><?php echo esc_html__( 'Author', 'advanced-post-views-manager' ); ?></th>
							<th class="apvm-table-col-date"><?php echo esc_html__( 'Date', 'advanced-post-views-manager' ); ?></th>
							<th class="apvm-table-col-category"><?php echo esc_html__( 'Category', 'advanced-post-views-manager' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $posts as $post ) : setup_postdata( $post ); ?>
							<tr class="apvm-table-row" data-post-id="<?php echo esc_attr( $post->ID ); ?>">
								<td class="apvm-table-col-thumbnail">
									<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
										<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
											<?php echo get_the_post_thumbnail( $post->ID, array( 60, 60 ), array( 'class' => 'apvm-table-thumbnail' ) ); ?>
										</a>
									<?php else : ?>
										<span class="apvm-no-thumbnail">—</span>
									<?php endif; ?>
								</td>
								<td class="apvm-table-col-title">
									<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="apvm-table-title-link">
										<?php echo esc_html( get_the_title( $post->ID ) ); ?>
									</a>
								</td>
								<td class="apvm-table-col-author">
									<?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?>
								</td>
								<td class="apvm-table-col-date">
									<?php echo esc_html( get_the_date( '', $post->ID ) ); ?>
								</td>
								<td class="apvm-table-col-category">
									<?php
									$categories = get_the_category( $post->ID );
									if ( ! empty( $categories ) ) {
										echo esc_html( $categories[0]->name );
									} else {
										echo '—';
									}
									?>
								</td>
							</tr>
						<?php endforeach; wp_reset_postdata(); ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Render pagination HTML.
	 *
	 * @since    0.3.0
	 * @param    int    $total_posts    Total number of posts.
	 * @param    int    $posts_per_page Posts per page.
	 * @param    int    $current_page   Current page number (1-indexed).
	 * @param    string $view_id        View ID for AJAX.
	 * @return   string                 Pagination HTML.
	 */
	private function render_pagination( $total_posts, $posts_per_page, $current_page = 1, $view_id = '' ) {
		$total_pages = ceil( $total_posts / $posts_per_page );

		// Don't show pagination if only one page
		if ( $total_pages <= 1 ) {
			return '';
		}

		ob_start();
		?>
		<nav class="apvm-pagination" data-view-id="<?php echo esc_attr( $view_id ); ?>">
			<?php
			// Previous button
			if ( $current_page > 1 ) {
				?>
				<button class="apvm-pagination-btn apvm-pagination-prev" data-page="<?php echo esc_attr( $current_page - 1 ); ?>">
					<span aria-hidden="true">«</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Previous page', 'advanced-post-views-manager' ); ?></span>
				</button>
				<?php
			} else {
				?>
				<button class="apvm-pagination-btn apvm-pagination-prev" disabled>
					<span aria-hidden="true">«</span>
				</button>
				<?php
			}

			// Page numbers
			$range = 2; // Show 2 pages on each side of current page
			$show_items = ( $range * 2 ) + 1;

			for ( $i = 1; $i <= $total_pages; $i++ ) {
				// Show first page, last page, current page, and pages within range
				if ( $i == 1 || $i == $total_pages || ( $i >= $current_page - $range && $i <= $current_page + $range ) ) {
					if ( $i == $current_page ) {
						?>
						<button class="apvm-pagination-btn apvm-pagination-number active" disabled>
							<?php echo esc_html( $i ); ?>
						</button>
						<?php
					} else {
						?>
						<button class="apvm-pagination-btn apvm-pagination-number" data-page="<?php echo esc_attr( $i ); ?>">
							<?php echo esc_html( $i ); ?>
						</button>
						<?php
					}
				} elseif ( $i == $current_page - $range - 1 || $i == $current_page + $range + 1 ) {
					// Show ellipsis
					?>
					<span class="apvm-pagination-ellipsis">…</span>
					<?php
				}
			}

			// Next button
			if ( $current_page < $total_pages ) {
				?>
				<button class="apvm-pagination-btn apvm-pagination-next" data-page="<?php echo esc_attr( $current_page + 1 ); ?>">
					<span aria-hidden="true">»</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Next page', 'advanced-post-views-manager' ); ?></span>
				</button>
				<?php
			} else {
				?>
				<button class="apvm-pagination-btn apvm-pagination-next" disabled>
					<span aria-hidden="true">»</span>
				</button>
				<?php
			}
			?>
		</nav>
		<?php

		return ob_get_clean();
	}

	/**
	 * Render Load More button HTML.
	 *
	 * @since    0.4.0
	 * @param    int    $current_page   Current page number (1-indexed).
	 * @param    int    $total_pages    Total number of pages.
	 * @param    int    $loaded_posts   Number of posts already loaded.
	 * @param    int    $total_posts    Total number of posts.
	 * @param    string $view_id        View ID for AJAX.
	 * @return   string                 Load More button HTML.
	 */
	private function render_load_more_button( $current_page, $total_pages, $loaded_posts, $total_posts, $view_id = '' ) {
		// Don't show button if all posts are loaded
		if ( $current_page >= $total_pages ) {
			ob_start();
			?>
			<div class="apvm-load-more-wrapper apvm-all-loaded">
				<p class="apvm-load-more-message">
					<?php esc_html_e( 'All posts loaded', 'advanced-post-views-manager' ); ?>
				</p>
			</div>
			<?php
			return ob_get_clean();
		}

		ob_start();
		?>
		<div class="apvm-load-more-wrapper" data-view-id="<?php echo esc_attr( $view_id ); ?>">
			<button class="apvm-load-more-btn" data-page="<?php echo esc_attr( $current_page + 1 ); ?>">
				<span class="apvm-load-more-text">
					<?php esc_html_e( 'Load More', 'advanced-post-views-manager' ); ?>
				</span>
				<span class="apvm-load-more-spinner" style="display: none;">
					<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
						<circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="50.265" stroke-dashoffset="50.265">
							<animateTransform attributeName="transform" type="rotate" from="0 10 10" to="360 10 10" dur="1s" repeatCount="indefinite"/>
						</circle>
					</svg>
				</span>
			</button>
			<p class="apvm-load-more-counter">
				<?php
				printf(
					/* translators: 1: Number of loaded posts, 2: Total number of posts */
					esc_html__( 'Showing %1$d of %2$d posts', 'advanced-post-views-manager' ),
					absint( $loaded_posts ),
					absint( $total_posts )
				);
				?>
			</p>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Render only the posts HTML (without wrapper, filters, or pagination).
	 * Used for AJAX Load More append mode.
	 *
	 * @since    0.4.0
	 * @param    string $view_id    The view ID to render.
	 * @param    array  $overrides  Optional. Overrides for query parameters.
	 * @return   string             Posts HTML only.
	 */
	public function render_posts_only( $view_id, $overrides = array() ) {
		// Get view data
		$view = APVM_View::get( $view_id );

		if ( ! $view ) {
			return '<p class="apvm-error">' . esc_html__( 'View not found.', 'advanced-post-views-manager' ) . '</p>';
		}

		// Get posts based on view configuration
		$query = $this->get_posts_for_view( $view, $overrides, true );
		$posts = $query->posts;

		// Render based on view type
		switch ( $view['type'] ) {
			case 'grid':
				return $this->render_grid( $view, $posts );
			case 'list':
				return $this->render_list( $view, $posts );
			case 'table':
				return $this->render_table( $view, $posts );
			default:
				return '<p class="apvm-error">' . esc_html__( 'Invalid view type.', 'advanced-post-views-manager' ) . '</p>';
		}
	}
}
