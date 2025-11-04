# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

**Author**: Viry Brandon
**Current Version**: 0.6.0
**Last Updated**: 04/11/2025

---

## [Unreleased]

### To Be Added
- Gutenberg blocks for visual post view integration
- Design presets and templates library
- Import/Export configuration functionality
- Advanced tag and author filters in filter UI
- Date range filtering with calendar picker
- History API support for clean URLs
- Client-side cache for pagination performance
- Template builder with drag & drop

### Known Issues
- **BUG-006 (CRITICAL)**: Design Builder CSS not applying on frontend WordPress pages
  - Status: Under investigation
  - Workaround: None currently
  - Documentation: [BUG-REPORT-CSS-NOT-APPLYING.md](docs/BUG-REPORT-CSS-NOT-APPLYING.md)

---

## [0.6.0] - 2025-11-04

### Added
- **Design Builder - React Interface** (FEATURE-02):
  - Visual design customization interface built with React 18
  - Real-time live preview with iframe rendering
  - Complete style control panels:
    - Global styles (container width, gap, background)
    - Card styles (background, borders, shadows, hover effects)
    - Image styles (border radius, height, object-fit, hover effects: zoom/fade/grayscale)
    - Typography (title and excerpt fonts, colors, line heights, weights)
    - Button styles (colors, hover states, padding, border radius)
    - Meta information styles (date, views icons and colors)
  - Save/Reset functionality with REST API integration
  - Modern WordPress Components (@wordpress/components)
  - Responsive admin interface with panels and preview side-by-side
- **APVM_Style_Generator Service**:
  - Dynamic CSS generation from JSON configuration
  - Automatic CSS minification
  - File saving to `/wp-content/uploads/apvm-styles/`
  - Support for all hover effects and transitions
  - CSS variable system for maintainability
- **APVM_Design_Builder_API (REST API)**:
  - `GET /apvm/v1/design-builder/config` - Load saved configuration
  - `POST /apvm/v1/design-builder/config` - Save design configuration
  - `POST /apvm/v1/design-builder/reset` - Reset to default values
  - `POST /apvm/v1/design-builder/preview-css` - Generate preview CSS
  - Complete input sanitization and validation
  - Nonce verification for security
- **APVM_Design_Builder Admin Controller**:
  - New admin page: Post Views > Design Builder
  - React app integration with WordPress admin
  - Asset enqueuing with dependency management
  - Frontend CSS injection for dynamic styles
  - Build detection with helpful error messages
- **React Components** (15 components total):
  - `DesignBuilder` - Main container with state management
  - `StylePanel` - Accordion panels for all style sections
  - `GlobalStylesPanel`, `CardStylesPanel`, `ImageStylesPanel`
  - `TypographyPanel`, `ButtonStylesPanel`, `MetaStylesPanel`
  - `LivePreview` - Real-time iframe preview with mock posts
  - WordPress Component integration (ColorPicker, Panel, TextControl, SelectControl)
- **Build System**:
  - @wordpress/scripts setup for React compilation
  - npm scripts: `npm run build`, `npm run start`
  - Webpack configuration with SCSS support
  - Source maps for development
  - Minification for production

### Changed
- Plugin version bumped from 0.5.0 to 0.6.0
- Extended `APVM_Core` to load Design Builder classes and API
- Added REST API route registration in admin hooks
- Frontend styles now auto-enqueue generated CSS file
- Phase 2 (Administration) marked as 100% complete
- Updated author information to Viry Brandon
- Enhanced CSS specificity with `.apvm-view-container` prefix on all selectors
- CSS generation now supports all 3 layouts (Grid, List, Table) simultaneously

### Fixed
- Added missing layout field sanitization in Design Builder API
- Created complete pagination CSS generation method
- Added enqueue for dynamic CSS on frontend pages
- Improved CSS specificity to prevent theme overrides (~50 selectors updated)

### Technical Details
- **Dependencies Added**:
  - @wordpress/scripts v27.0.0
  - @wordpress/components v27.0.0
  - @wordpress/element v5.0.0
  - @wordpress/i18n v4.0.0
  - @wordpress/api-fetch v6.0.0
- **File Structure**:
  ```
  admin/assets/react/design-builder/
  ├── src/              # React source files (JSX, SCSS)
  ├── build/            # Compiled assets (JS, CSS)
  ├── package.json      # npm configuration
  └── .gitignore        # Ignore node_modules

  includes/services/
  └── class-apvm-style-generator.php

  includes/api/
  └── class-apvm-design-builder-api.php

  admin/
  └── class-apvm-design-builder.php
  ```
- **CSS Generation Pipeline**:
  1. User edits styles in React interface
  2. Configuration saved to `wp_options` via REST API
  3. PHP service generates CSS from configuration
  4. CSS saved to `/wp-content/uploads/apvm-styles/apvm-dynamic-styles.css`
  5. CSS auto-enqueued on frontend with cache-busting timestamp

### Examples
```php
// Access Design Builder
// Navigate to: Post Views > Design Builder

// Generated CSS is automatically loaded on frontend
// No manual intervention required

// Access configuration programmatically:
$config = get_option('apvm_design_builder_config');

// Generate CSS manually:
$generator = new APVM_Style_Generator($config);
$css = $generator->generate();
```

### Browser Support
- Modern browsers with full React 18 support
- IE11 not supported (uses modern JavaScript features)
- Mobile responsive admin interface

### Performance
- CSS file cached in uploads directory (no DB queries on frontend)
- Minified CSS output for optimal load times
- React app lazy-loaded only on Design Builder admin page
- Efficient DOM updates with React virtual DOM

### Known Issues (v0.6.0)
- **BUG-006 (CRITICAL)**: Design Builder CSS not applying on frontend pages
  - Preview in Design Builder works correctly
  - CSS file generated but styles don't apply to real WordPress pages
  - Multiple corrections attempted without success:
    1. CSS enqueue on frontend added
    2. CSS generation for all layouts implemented
    3. CSS specificity increased
    4. Layout field sanitization added
    5. Pagination CSS method created
  - Status: Under active investigation
  - Impact: Design Builder interface complete but CSS not visible on frontend
  - Workaround: None currently available
  - Details: See [BUG-REPORT-CSS-NOT-APPLYING.md](docs/BUG-REPORT-CSS-NOT-APPLYING.md)

---

## [0.5.0] - 2025-11-02

### Added
- **Infinite Scroll Pagination** (FEATURE-05 Final Extension):
  - Automatic content loading when user scrolls near bottom
  - Uses native Intersection Observer API for performance
  - Triggers 200px before Load More button becomes visible
  - Graceful fallback to Load More button on unsupported browsers
  - Same AJAX infrastructure as Load More (100% code reuse)
  - Full preservation of filters, search, and shortcode overrides
- New `initInfiniteScroll()` method in JavaScript
- New `setupInfiniteScrollObserver()` method for observer creation
- Infinite Scroll specific CSS styles
- Visual hiding of Load More button in infinite mode (kept in DOM for observer)
- Subtle loading indicator with animated dots

### Changed
- Load More button visually hidden in infinite scroll mode (opacity: 0, height: 1px)
- Counter remains visible showing "Showing X of Y posts"
- Observer triggers automatically when button approaches viewport

### Technical Details
- Uses Intersection Observer with 200px `rootMargin` for early trigger
- Threshold set to 0.1 (triggers when 10% visible)
- Observer stored in `$container.data('infinite-observer')` for potential cleanup
- Browser support check: falls back to manual Load More if IntersectionObserver unavailable
- Zero additional AJAX calls - reuses `load_more: true` flag from v0.4.0

### Examples
```php
// Numbered pagination (default)
[apvm_view id="blog"]

// Load More button (v0.4.0)
[apvm_view id="blog" pagination_type="load_more"]

// Infinite Scroll (v0.5.0) - NEW
[apvm_view id="blog" pagination_type="infinite"]

// Infinite with filters
[apvm_view id="news" pagination_type="infinite" show_filters="true"]

// Infinite with custom posts per page
[apvm_view id="portfolio" pagination_type="infinite" posts_per_page="6"]
```

### Browser Support
- Modern browsers: Full Intersection Observer support
- Legacy browsers: Automatic fallback to Load More button behavior

## [0.4.0] - 2025-11-02

### Added
- **"Load More" Button Pagination** (FEATURE-05 Extension):
  - New `pagination_type` shortcode attribute with values: `numbered`, `load_more`, `infinite`
  - Load More button with animated spinner during loading
  - Posts counter showing "Showing X of Y posts"
  - Append mode: new posts fade in below existing posts
  - All posts loaded message when reaching the end
  - Support for all three view types (Grid, List, Table)
  - Full integration with existing filters and search
  - Preservation of shortcode overrides during Load More pagination
- New `render_posts_only()` method in `APVM_Public` for append-mode AJAX
- New `render_load_more_button()` method for Load More UI
- Load More detection in AJAX controller via `load_more` flag
- Enhanced `paginate_posts()` AJAX endpoint to support both numbered and Load More modes
- JavaScript handlers `handleLoadMoreClick()` and `loadMorePosts()` in `apvm-filters.js`
- Comprehensive CSS styles for Load More button with hover effects and animations
- Fade-in animation for newly loaded posts (400ms)
- Data attributes for pagination state (`data-pagination-type`, `data-current-page`, `data-total-pages`, `data-total-posts`)

### Changed
- Extended `render_view_shortcode()` to accept `pagination_type` parameter
- Modified `render_view()` to support `pagination_type` and render appropriate pagination UI
- Updated container div to include pagination state data attributes
- Enhanced AJAX controller to return different responses for Load More vs numbered pagination
- Updated print styles to hide Load More button

### Technical Details
- Load More mode sends `load_more: true` flag in AJAX request
- Server returns `posts_html` + metadata (`loaded_posts`, `total_posts`, `has_more`)
- JavaScript appends posts to appropriate container (`.apvm-grid-container`, `.apvm-list-container`, `.apvm-table tbody`)
- Smooth fade-in animation using jQuery `.fadeIn(400)`
- Button disabled state during loading with spinner animation
- Automatic "All posts loaded" message when `has_more === false`

### Examples
```php
// Default numbered pagination
[apvm_view id="blog"]

// Load More button
[apvm_view id="blog" pagination_type="load_more"]

// Load More with custom posts per page
[apvm_view id="news" pagination_type="load_more" posts_per_page="6"]

// Load More with filters enabled
[apvm_view id="archive" pagination_type="load_more" show_filters="true"]
```

## [0.3.1] - 2025-11-02

### Fixed
- **BUG-004**: Fixed pagination disappearing after page click (3 iterations):
  - **Issue #1**: Pagination completely disappeared after clicking page numbers
    - Root cause: jQuery `.filter()` couldn't find nested HTML elements
    - Solution: Changed to `.find()` method with wrapper div
  - **Issue #2**: All content (posts + pagination) disappeared after click
    - Root cause: JavaScript was removing pagination when absent from AJAX response
    - Solution: Keep existing pagination visible instead of removing it
  - **Issue #3**: Content showed "No posts found" on page 2 with `posts_per_page="1"` shortcode
    - Root cause: Shortcode `posts_per_page` override was lost during AJAX pagination
    - Solution: Preserve shortcode overrides via `data-*` attributes

### Added
- **Shortcode override preservation system**:
  - Store `posts_per_page` in `data-posts-per-page` attribute on container
  - JavaScript reads `data-posts-per-page` and passes it in AJAX requests
  - AJAX controller accepts and uses `posts_per_page` parameter
  - Ensures shortcode attributes persist throughout pagination session
- Enhanced AJAX pagination to preserve all shortcode overrides (posts_per_page, category, search)

### Changed
- Modified `public/class-apvm-public.php` (line 233):
  - Added `data-posts-per-page` attribute to `.apvm-view-container`
- Modified `public/assets/js/apvm-filters.js` (lines 199-204, 227):
  - Read `data-posts-per-page` from container
  - Pass `posts_per_page` in AJAX data
- Modified `includes/controllers/class-apvm-ajax-controller.php` (lines 195-198):
  - Accept `posts_per_page` from POST data
  - Include in `$overrides` array for `render_view()`

### Technical Details
- Architecture now preserves shortcode overrides through AJAX calls:
  ```
  Initial: [apvm_view posts_per_page="1"] → <div data-posts-per-page="1">
  AJAX Click: JS reads data-posts-per-page="1" → sends to server
  Server: Uses $overrides['posts_per_page'] = 1 → correct pagination
  ```
- This pattern is extensible for future shortcode attributes (orderby, order, etc.)
- Maintains flexibility: different pages can use same view with different settings

### Documentation
- Updated [docs/BUG-004.md](docs/BUG-004.md) with complete investigation and resolution
- Updated [docs/features/FEATURE-05-pagination.md](docs/features/FEATURE-05-pagination.md) with v0.3.1 changes
- Updated [HOW-TO-USE.md](HOW-TO-USE.md) to version 0.3.1

## [0.3.0] - 2025-11-02

### Added
- **Numbered Pagination System** (FEATURE-05):
  - Numbered page navigation (1, 2, 3... with ellipses)
  - Previous/Next buttons
  - Active page highlighting
  - AJAX-based page loading without full page reload
  - Smooth scroll to top on page change
  - Fully responsive design (mobile-friendly)
  - Integration with existing filters and search
- New `show_pagination` shortcode attribute:
  - Default value: `"true"` (pagination shown by default)
  - Accepts: `"true"`, `"false"`, `"1"`, `"0"`, `"yes"`, `"no"`
  - Allows hiding pagination when not needed
- New AJAX endpoint `apvm_paginate_posts` for pagination requests
- Pagination HTML rendering method in `APVM_Public`
- JavaScript pagination handler in `apvm-filters.js`
- Comprehensive pagination CSS styles with hover effects and transitions

### Changed
- Extended `render_view()` to accept `$include_pagination` parameter
- Modified `get_posts_for_view()` to support `paged` parameter and return `WP_Query` object
- Updated `render_view_shortcode()` to handle pagination from URL query strings
- Enhanced AJAX controller to preserve filters and search during pagination

### Technical Details
- Uses `WP_Query` pagination with `paged` parameter
- Pagination range: shows 2 pages on each side of current page
- Automatic scroll to container top (offset: 100px)
- Loading state management during AJAX requests
- Screen reader accessible navigation

### Examples
```php
// With pagination (default)
[apvm_view id="blog"]

// Without pagination
[apvm_view id="widget-posts" show_pagination="false"]

// Combine with filters and pagination
[apvm_view id="news" category="tech" show_filters="true" show_pagination="true"]

// Pagination with custom posts per page
[apvm_view id="archive" posts_per_page="20"]
```

## [0.2.1] - 2025-11-02

### Added
- **`show_filters` shortcode attribute** to control filter UI display:
  - Default value: `"false"` (filters hidden by default)
  - Accepts: `"true"`, `"false"`, `"1"`, `"0"`, `"yes"`, `"no"`
  - Uses PHP `filter_var()` with `FILTER_VALIDATE_BOOLEAN` for parsing
  - Allows showing filters only when explicitly requested

### Changed
- Extended `render_view_shortcode()` to accept `show_filters` parameter
- Updated shortcode documentation with new attribute
- **Breaking change**: Filters now hidden by default (was `true` in v0.2.0)

### Examples
```php
// Hide filters (default behavior)
[apvm_view id="blog"]
[apvm_view id="blog" show_filters="false"]

// Show filters
[apvm_view id="archive-page" show_filters="true"]
[apvm_view id="main-blog" show_filters="1"]

// Combine with other attributes
[apvm_view id="news" category="tech" show_filters="true"]
```

## [0.2.0] - 2025-11-02

### Added
- **AJAX filtering and search system** (FEATURE-04):
  - Real-time category filtering via dropdown
  - Live search functionality with debounce (300ms)
  - Filter UI automatically rendered above all views
  - Loading indicators during AJAX requests
  - Error handling and empty state messages
- New `APVM_AJAX_Controller` class for handling AJAX endpoints:
  - `apvm_filter_posts` - Filter posts by category
  - `apvm_search_posts` - Search posts by keyword
- Client-side JavaScript module (`apvm-filters.js`):
  - Event handling for category change and search input
  - Debounced search to reduce server requests
  - DOM updates with AJAX responses
  - Loading state management
- Filter UI components:
  - Category dropdown with post counts
  - Search input with autocomplete="off"
  - Responsive layout (stacks on mobile)
  - Clean, modern design with Bootstrap-inspired styling
- CSS for filters (`apvm-public.css`):
  - Filter container with shadow and border radius
  - Loading overlay with spinner animation
  - Responsive design for mobile devices
  - Error message styling
- Security features:
  - WordPress nonce verification for all AJAX requests
  - Input sanitization for category and search term
  - AJAX URL localized via `wp_localize_script`

### Changed
- Updated `render_view()` method to include filter UI wrapper:
  - New `$include_filters` parameter (default: true)
  - Wraps output in `.apvm-view-container` with `data-view-id`
  - Separates posts container from filter UI for AJAX updates
- Enhanced `enqueue_scripts()` in `APVM_Public`:
  - Registers `apvm-filters.js` with jQuery dependency
  - Localizes script with `apvmAjax` object (ajaxurl, nonce)
- Plugin version bumped from 0.1.3 to 0.2.0
- Updated `class-apvm-core.php` to load AJAX controller

### Technical Details
- AJAX endpoints support both logged-in and non-logged-in users (`wp_ajax_nopriv_*`)
- Category filter supports both slugs and IDs automatically
- Search uses WordPress native `WP_Query` with `s` parameter
- Filter UI uses `get_categories()` with `hide_empty: true`
- JavaScript uses event delegation for dynamic content
- Debounce implementation prevents excessive AJAX calls
- Loading overlay uses CSS animations for smooth UX
- AJAX responses return only posts HTML (no filter UI duplication)

### Examples
```html
<!-- Filter UI automatically appears above views -->
<div class="apvm-view-container" data-view-id="blog">
  <div class="apvm-filters">
    <!-- Category dropdown + Search input -->
  </div>
  <div class="apvm-posts-container">
    <!-- Posts rendered here -->
  </div>
</div>
```

## [0.1.3] - 2025-11-02

### Added
- **Advanced shortcode attributes** for dynamic content filtering:
  - `posts_per_page` - Override number of posts to display
  - `category` - Filter by category (supports both slug and ID)
  - `tag` - Filter by tag (supports both slug and ID)
  - `author` - Filter by author (supports login, slug, and ID)
  - `orderby` - Override sorting criteria (date, title, modified, etc.)
  - `order` - Override sort order (ASC or DESC)
- Full input validation and sanitization for all shortcode attributes
- Smart detection of numeric IDs vs. text slugs for taxonomies and authors
- Extended `apvm_view_query_args` filter to include `$overrides` parameter

### Changed
- Updated `render_view_shortcode()` to accept and process 6 new optional attributes
- Modified `render_view()` to accept optional `$overrides` parameter
- Enhanced `get_posts_for_view()` to merge view configuration with shortcode overrides
- Updated HOW-TO-USE.md with comprehensive examples of all shortcode attributes
- Updated FEATURE-06-integration.md documentation (75% completed)

### Technical Details
- Shortcode attribute processing with complete sanitization:
  - `absint()` for numeric values
  - `sanitize_text_field()` for text inputs
  - `strtoupper()` with whitelist validation for order (ASC/DESC)
- Taxonomy query building supports both `cat`/`category_name` and `tag_id`/`tag`
- Author resolution: tries `get_user_by('login')` then `get_user_by('slug')`
- Filter hook signature updated: `apvm_view_query_args( $args, $view, $overrides )`

### Examples
```
[apvm_view id="blog" category="news" posts_per_page="6"]
[apvm_view id="portfolio" tag="featured" orderby="title" order="ASC"]
[apvm_view id="latest" author="john" posts_per_page="10"]
```

## [0.1.2] - 2025-11-01

### Added
- **Front-end rendering system** with three view types:
  - Grid layout with card-based design
  - List layout with horizontal cards
  - Table layout with responsive design
- `APVM_Public` class for public-facing functionality
- Shortcode `[apvm_view id="xxx"]` for displaying views
- Responsive CSS for all view types (mobile, tablet, desktop)
- Public JavaScript for view initialization
- Three complete rendering methods:
  - `render_grid()` - Grid/card layout
  - `render_list()` - List layout with thumbnails
  - `render_table()` - Table layout (converts to cards on mobile)
- SVG icons for meta information in list view
- Image lazy loading support
- Print-friendly styles
- Hooks integration in `APVM_Core` for public assets

### Changed
- Updated `class-apvm-core.php` to load and initialize `APVM_Public`
- Registered shortcodes on WordPress `init` hook

### Technical Details
- Posts queried based on view configuration (posts_per_page, orderby, order)
- Apply filters hook `apvm_view_query_args` for custom query modification
- Responsive breakpoints: 480px (mobile), 768px (tablet), 1024px (desktop)
- Mobile-first CSS approach
- Accessibility features included (semantic HTML, ARIA attributes ready)

## [0.1.1] - 2025-11-01

### Added
- AJAX handler `ajax_save_view()` for creating and updating views
- AJAX handler `ajax_delete_view()` for deleting views
- AJAX handler `ajax_duplicate_view()` for duplicating views
- WordPress AJAX hooks registration in `APVM_Core`
  - `wp_ajax_apvm_save_view`
  - `wp_ajax_apvm_delete_view`
  - `wp_ajax_apvm_duplicate_view`
- Enhanced form JavaScript with loading states and error logging

### Fixed
- **BUG-001**: Fixed "Error saving view" issue when creating or editing views
  - Root cause 1: AJAX handlers were not implemented
  - Root cause 2: Nonce verification used wrong action name (returned -1 error)
  - Root cause 3: JavaScript used incorrect AJAX URL (`ajaxurl` instead of `admin_url()`)
  - Solution: Added complete AJAX handlers + Fixed nonce check + Fixed AJAX URL

### Security
- Added nonce verification for all AJAX requests (`check_ajax_referer`)
- Added capability checks for all AJAX handlers (`manage_options`)
- Added complete input sanitization for all POST data
- Added proper error handling with `WP_Error`

### Changed
- Enhanced `admin/class-apvm-admin.php` with AJAX functionality (+125 lines)
- Updated `includes/class-apvm-core.php` to register AJAX hooks (+4 lines)

## [0.1.0] - 2025-11-01

### Added - Initial Development
- Plugin core structure
- Main plugin file with proper WordPress headers
- Activation and deactivation hooks
- Internationalization support (i18n)
- Core classes:
  - `APVM_Core` - Main orchestration class
  - `APVM_Loader` - Hooks management
  - `APVM_Activator` - Activation logic
  - `APVM_Deactivator` - Deactivation logic
  - `APVM_i18n` - Internationalization

### Added - Data Layer
- `APVM_View` model with complete CRUD operations:
  - `get_all()` - Retrieve all views
  - `get($view_id)` - Get specific view
  - `save($view_data)` - Create/update view
  - `delete($view_id)` - Delete view
  - `duplicate($view_id)` - Duplicate view
  - `get_by_type($type)` - Filter views by type
  - `exists($view_id)` - Check view existence
- Data storage in `wp_options` with JSON structure
- Unique ID generation using `wp_generate_uuid4()`
- Data validation (required fields, valid types)
- Custom hooks:
  - `apvm_before_save_view` action
  - `apvm_after_save_view` action
  - `apvm_before_delete_view` action
  - `apvm_after_delete_view` action
  - `apvm_view_data_before_save` filter
  - `apvm_views_list` filter

### Added - Admin Interface
- Admin menu "Post Views" with icon
- Submenu pages:
  - All Views
  - Add New
  - Settings
- Views list page (`admin/views/views-list.php`):
  - Grid layout for views
  - Type badges (Grid, List, Table)
  - Search functionality
  - Filter by type dropdown
  - Shortcode display with copy button
  - Action buttons (Edit, Duplicate, Delete)
  - Empty state for new installations
  - Responsive design
- Add/Edit view page (`admin/views/view-form.php`):
  - Form fields: name, type, description
  - Query settings: posts_per_page, orderby, order
  - Client-side validation
  - Responsive layout with sidebar
  - Shortcode display for existing views
  - Cancel button
- Settings page (`admin/views/settings.php`):
  - Cache settings
  - System information display
  - Plugin version, WP version, PHP version
  - Total views count

### Added - Assets
- Admin CSS (`admin/assets/css/apvm-admin.css`):
  - Complete styling for all admin pages
  - Grid layout for views list
  - Card design with hover effects
  - Form styling
  - Responsive breakpoints (mobile, tablet, desktop)
  - Empty state design
  - Type badges styling
  - Button styles
- Admin JavaScript (`admin/assets/js/apvm-admin.js`):
  - Copy shortcode to clipboard
  - Search views functionality
  - Filter views by type
  - Delete view with confirmation
  - Duplicate view handler
  - AJAX helper function

### Added - Documentation
- README.md with project overview
- Complete documentation structure in `/docs`:
  - `dev-context.md` - Development roadmap
  - `archi.md` - Technical architecture
  - Feature specifications (FEATURE-01 to FEATURE-07)
  - Template for new features
- CHANGELOG.md (this file)

### Security
- Capability checks (`manage_options`)
- Nonce verification for forms
- Input sanitization (`sanitize_text_field`, etc.)
- Output escaping (`esc_html`, `esc_attr`, `esc_url`)
- Safe database operations
- CSRF protection preparation

### Technical
- PHP 7.4+ compatibility
- WordPress 5.8+ compatibility
- PSR-2 coding standards
- WordPress Coding Standards (WPCS)
- Proper file organization
- Autoloading structure
- Clean uninstall process

## [0.0.1] - 2025-11-01
### Project Initialization
- Project structure created
- Documentation framework established
- Development environment configured

---

## Notes

### Versioning Strategy
- **0.x.x** - Development versions
- **1.0.0** - First stable release
- **1.x.x** - Feature additions (backwards compatible)
- **2.x.x** - Major changes (may break backwards compatibility)

### Links
- [Repository](https://github.com/your-repo/advanced-post-views-manager)
- [Documentation](docs/dev-context.md)
- [Issue Tracker](https://github.com/your-repo/advanced-post-views-manager/issues)
