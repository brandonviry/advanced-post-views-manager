<?php
/**
 * Style Generator Service
 *
 * Generates dynamic CSS from Design Builder configuration.
 *
 * @package    Advanced_Post_Views_Manager
 * @subpackage Services
 * @author     Viry Brandon
 * @since      0.6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * APVM_Style_Generator Class
 *
 * @since 0.6.0
 */
class APVM_Style_Generator {

    /**
     * Design configuration
     *
     * @var array
     */
    private $config;

    /**
     * Constructor
     *
     * @since 0.6.0
     * @param array $config Design configuration.
     */
    public function __construct($config = array()) {
        $this->config = wp_parse_args($config, $this->get_default_config());
    }

    /**
     * Get default design configuration
     *
     * @since 0.6.0
     * @return array Default configuration.
     */
    public function get_default_config() {
        return array(
            'global' => array(
                'containerWidth' => '1200px',
                'gap' => '20px',
                'backgroundColor' => '#ffffff',
                'layout' => 'grid'
            ),
            'card' => array(
                'backgroundColor' => '#ffffff',
                'borderRadius' => '8px',
                'padding' => '20px',
                'borderColor' => '#e0e0e0',
                'borderWidth' => '1px',
                'boxShadow' => '0 2px 4px rgba(0,0,0,0.1)'
            ),
            'image' => array(
                'borderRadius' => '4px',
                'height' => '200px',
                'objectFit' => 'cover',
                'hoverEffect' => 'zoom'
            ),
            'title' => array(
                'fontSize' => '24px',
                'fontWeight' => '700',
                'color' => '#333333',
                'lineHeight' => '1.4',
                'marginBottom' => '10px',
                'hoverColor' => '#0073aa'
            ),
            'excerpt' => array(
                'fontSize' => '16px',
                'color' => '#666666',
                'lineHeight' => '1.6',
                'marginBottom' => '15px'
            ),
            'meta' => array(
                'fontSize' => '14px',
                'color' => '#999999',
                'iconColor' => '#0073aa',
                'spacing' => '10px'
            ),
            'button' => array(
                'backgroundColor' => '#0073aa',
                'color' => '#ffffff',
                'borderRadius' => '4px',
                'padding' => '10px 20px',
                'fontSize' => '14px',
                'hoverBackgroundColor' => '#005a87'
            )
        );
    }

    /**
     * Generate complete CSS
     *
     * @since 0.6.0
     * @return string Generated CSS.
     */
    public function generate() {
        $css = '';

        // Save original layout
        $original_layout = isset($this->config['global']['layout']) ? $this->config['global']['layout'] : 'grid';

        // Generate CSS for ALL layouts (grid, list, table)
        // This ensures styles apply regardless of which View type is displayed
        foreach (array('grid', 'list', 'table') as $layout) {
            $this->config['global']['layout'] = $layout;

            $css .= $this->generate_global_styles();
            $css .= $this->generate_card_styles();
            $css .= $this->generate_image_styles();
            $css .= $this->generate_typography_styles();
            $css .= $this->generate_meta_styles();
            $css .= $this->generate_button_styles();
        }

        // Generate pagination styles once (shared across all layouts)
        $css .= $this->generate_pagination_styles();

        // Restore original layout
        $this->config['global']['layout'] = $original_layout;

        return $this->minify_css($css);
    }

    /**
     * Generate global container styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_global_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $css = '';

        // Container global
        $css .= sprintf(
            '.apvm-view-container {
                max-width: %s;
                margin: 0 auto;
                background-color: %s;
                padding: 20px;
            }',
            esc_attr($global['containerWidth']),
            esc_attr($global['backgroundColor'])
        );

        // Layout-specific containers
        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-container {
                        display: grid;
                        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                        gap: %s;
                    }',
                    esc_attr($global['gap'])
                );
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-container {
                        display: flex;
                        flex-direction: column;
                        gap: %s;
                    }',
                    esc_attr($global['gap'])
                );
                break;

            case 'table':
                $css .= sprintf(
                    '.apvm-view-container .apvm-table-container {
                        overflow-x: auto;
                    }
                    .apvm-view-container .apvm-table {
                        width: 100%%;
                        border-collapse: collapse;
                    }'
                );
                break;
        }

        return $css;
    }

    /**
     * Generate card styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_card_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $card = $this->config['card'];
        $css = '';

        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-item {
                        background-color: %s;
                        border-radius: %s;
                        padding: %s;
                        border: %s solid %s;
                        box-shadow: %s;
                        transition: all 0.3s ease;
                        display: flex;
                        flex-direction: column;
                    }
                    .apvm-view-container .apvm-grid-item:hover {
                        transform: translateY(-5px);
                    }',
                    esc_attr($card['backgroundColor']),
                    esc_attr($card['borderRadius']),
                    esc_attr($card['padding']),
                    esc_attr($card['borderWidth']),
                    esc_attr($card['borderColor']),
                    esc_attr($card['boxShadow'])
                );
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-item {
                        background-color: %s;
                        border-radius: %s;
                        padding: %s;
                        border: %s solid %s;
                        box-shadow: %s;
                        transition: all 0.3s ease;
                        display: flex;
                        gap: 20px;
                    }
                    .apvm-view-container .apvm-list-item:hover {
                        transform: translateX(5px);
                    }',
                    esc_attr($card['backgroundColor']),
                    esc_attr($card['borderRadius']),
                    esc_attr($card['padding']),
                    esc_attr($card['borderWidth']),
                    esc_attr($card['borderColor']),
                    esc_attr($card['boxShadow'])
                );
                break;

            case 'table':
                $css .= sprintf(
                    '.apvm-view-container .apvm-table {
                        background-color: %s;
                        border-radius: %s;
                        box-shadow: %s;
                        overflow: hidden;
                    }
                    .apvm-view-container .apvm-table thead {
                        background-color: #f9f9f9;
                    }
                    .apvm-view-container .apvm-table th {
                        padding: 15px;
                        text-align: left;
                        font-weight: 600;
                        border-bottom: 2px solid %s;
                    }
                    .apvm-view-container .apvm-table-row {
                        border-bottom: %s solid %s;
                        transition: background-color 0.2s ease;
                    }
                    .apvm-view-container .apvm-table-row:hover {
                        background-color: #f9f9f9;
                    }
                    .apvm-view-container .apvm-table-row:last-child {
                        border-bottom: none;
                    }
                    .apvm-view-container .apvm-table td {
                        padding: %s;
                    }',
                    esc_attr($card['backgroundColor']),
                    esc_attr($card['borderRadius']),
                    esc_attr($card['boxShadow']),
                    esc_attr($card['borderColor']),
                    esc_attr($card['borderWidth']),
                    esc_attr($card['borderColor']),
                    esc_attr($card['padding'])
                );
                break;
        }

        return $css;
    }

    /**
     * Generate image styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_image_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $image = $this->config['image'];
        $css = '';

        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-item-thumbnail {
                        width: 100%%;
                        margin-bottom: 15px;
                        overflow: hidden;
                        border-radius: %s;
                    }
                    .apvm-view-container .apvm-grid-item-thumbnail img {
                        width: 100%%;
                        height: %s;
                        object-fit: %s;
                        display: block;
                        transition: transform 0.3s ease;
                    }',
                    esc_attr($image['borderRadius']),
                    esc_attr($image['height']),
                    esc_attr($image['objectFit'])
                );

                // Hover effects for grid
                switch ($image['hoverEffect']) {
                    case 'zoom':
                        $css .= '.apvm-view-container .apvm-grid-item:hover .apvm-grid-item-thumbnail img { transform: scale(1.05); }';
                        break;
                    case 'fade':
                        $css .= '.apvm-view-container .apvm-grid-item:hover .apvm-grid-item-thumbnail img { opacity: 0.8; }';
                        break;
                    case 'grayscale':
                        $css .= '.apvm-view-container .apvm-grid-item:hover .apvm-grid-item-thumbnail img { filter: grayscale(100%%); }';
                        break;
                }
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-item-thumbnail {
                        flex-shrink: 0;
                        width: 200px;
                        overflow: hidden;
                        border-radius: %s;
                    }
                    .apvm-view-container .apvm-list-item-thumbnail img {
                        width: 100%%;
                        height: 150px;
                        object-fit: %s;
                        display: block;
                        transition: transform 0.3s ease;
                    }',
                    esc_attr($image['borderRadius']),
                    esc_attr($image['objectFit'])
                );

                // Hover effects for list
                switch ($image['hoverEffect']) {
                    case 'zoom':
                        $css .= '.apvm-view-container .apvm-list-item:hover .apvm-list-item-thumbnail img { transform: scale(1.05); }';
                        break;
                    case 'fade':
                        $css .= '.apvm-view-container .apvm-list-item:hover .apvm-list-item-thumbnail img { opacity: 0.8; }';
                        break;
                    case 'grayscale':
                        $css .= '.apvm-view-container .apvm-list-item:hover .apvm-list-item-thumbnail img { filter: grayscale(100%%); }';
                        break;
                }
                break;

            case 'table':
                $css .= sprintf(
                    '.apvm-view-container .apvm-table-col-thumbnail img {
                        width: 60px;
                        height: 60px;
                        object-fit: cover;
                        border-radius: 4px;
                    }'
                );
                break;
        }

        return $css;
    }

    /**
     * Generate typography styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_typography_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $title = $this->config['title'];
        $excerpt = $this->config['excerpt'];
        $css = '';

        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-item-title a {
                        font-size: %s;
                        font-weight: %s;
                        color: %s;
                        line-height: %s;
                        margin-bottom: %s;
                        text-decoration: none;
                        display: block;
                        transition: color 0.3s ease;
                    }
                    .apvm-view-container .apvm-grid-item-title a:hover {
                        color: %s;
                    }
                    .apvm-view-container .apvm-grid-item-excerpt {
                        font-size: %s;
                        color: %s;
                        line-height: %s;
                        margin-bottom: %s;
                    }',
                    esc_attr($title['fontSize']),
                    esc_attr($title['fontWeight']),
                    esc_attr($title['color']),
                    esc_attr($title['lineHeight']),
                    esc_attr($title['marginBottom']),
                    esc_attr($title['hoverColor']),
                    esc_attr($excerpt['fontSize']),
                    esc_attr($excerpt['color']),
                    esc_attr($excerpt['lineHeight']),
                    esc_attr($excerpt['marginBottom'])
                );
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-item-title a {
                        font-size: %s;
                        font-weight: %s;
                        color: %s;
                        line-height: %s;
                        margin-bottom: %s;
                        text-decoration: none;
                        display: block;
                        transition: color 0.3s ease;
                    }
                    .apvm-view-container .apvm-list-item-title a:hover {
                        color: %s;
                    }
                    .apvm-view-container .apvm-list-item-excerpt {
                        font-size: %s;
                        color: %s;
                        line-height: %s;
                        margin-bottom: %s;
                    }',
                    esc_attr($title['fontSize']),
                    esc_attr($title['fontWeight']),
                    esc_attr($title['color']),
                    esc_attr($title['lineHeight']),
                    esc_attr($title['marginBottom']),
                    esc_attr($title['hoverColor']),
                    esc_attr($excerpt['fontSize']),
                    esc_attr($excerpt['color']),
                    esc_attr($excerpt['lineHeight']),
                    esc_attr($excerpt['marginBottom'])
                );
                break;

            case 'table':
                $css .= sprintf(
                    '.apvm-view-container .apvm-table-title-link {
                        font-size: %s;
                        font-weight: %s;
                        color: %s;
                        text-decoration: none;
                        transition: color 0.3s ease;
                    }
                    .apvm-view-container .apvm-table-title-link:hover {
                        color: %s;
                    }',
                    esc_attr($title['fontSize']),
                    esc_attr($title['fontWeight']),
                    esc_attr($title['color']),
                    esc_attr($title['hoverColor'])
                );
                break;
        }

        return $css;
    }

    /**
     * Generate meta styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_meta_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $meta = $this->config['meta'];
        $css = '';

        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-item-meta {
                        display: flex;
                        flex-wrap: wrap;
                        gap: %s;
                        font-size: %s;
                        color: %s;
                        margin-bottom: 15px;
                    }',
                    esc_attr($meta['spacing']),
                    esc_attr($meta['fontSize']),
                    esc_attr($meta['color'])
                );
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-item-meta {
                        display: flex;
                        flex-wrap: wrap;
                        gap: %s;
                        font-size: %s;
                        color: %s;
                        margin-bottom: 15px;
                        align-items: center;
                    }
                    .apvm-view-container .apvm-list-item-meta svg {
                        width: 16px;
                        height: 16px;
                        margin-right: 4px;
                        vertical-align: middle;
                    }
                    .apvm-view-container .apvm-list-item-meta span {
                        display: flex;
                        align-items: center;
                    }',
                    esc_attr($meta['spacing']),
                    esc_attr($meta['fontSize']),
                    esc_attr($meta['color'])
                );
                break;

            case 'table':
                $css .= sprintf(
                    '.apvm-view-container .apvm-table-col-author,
                    .apvm-view-container .apvm-table-col-date,
                    .apvm-view-container .apvm-table-col-category {
                        font-size: %s;
                        color: %s;
                    }',
                    esc_attr($meta['fontSize']),
                    esc_attr($meta['color'])
                );
                break;
        }

        return $css;
    }

    /**
     * Generate button styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_button_styles() {
        $global = $this->config['global'];
        $layout = isset($global['layout']) ? $global['layout'] : 'grid';
        $button = $this->config['button'];
        $css = '';

        switch ($layout) {
            case 'grid':
                $css .= sprintf(
                    '.apvm-view-container .apvm-grid-item-link {
                        display: inline-block;
                        background-color: %s;
                        color: %s;
                        border-radius: %s;
                        padding: %s;
                        font-size: %s;
                        text-decoration: none;
                        transition: background-color 0.3s ease;
                        text-align: center;
                    }
                    .apvm-view-container .apvm-grid-item-link:hover {
                        background-color: %s;
                    }',
                    esc_attr($button['backgroundColor']),
                    esc_attr($button['color']),
                    esc_attr($button['borderRadius']),
                    esc_attr($button['padding']),
                    esc_attr($button['fontSize']),
                    esc_attr($button['hoverBackgroundColor'])
                );
                break;

            case 'list':
                $css .= sprintf(
                    '.apvm-view-container .apvm-list-item-link {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        background-color: %s;
                        color: %s;
                        border-radius: %s;
                        padding: %s;
                        font-size: %s;
                        text-decoration: none;
                        transition: background-color 0.3s ease;
                        align-self: flex-start;
                    }
                    .apvm-view-container .apvm-list-item-link:hover {
                        background-color: %s;
                    }
                    .apvm-view-container .apvm-list-item-link svg {
                        width: 16px;
                        height: 16px;
                    }',
                    esc_attr($button['backgroundColor']),
                    esc_attr($button['color']),
                    esc_attr($button['borderRadius']),
                    esc_attr($button['padding']),
                    esc_attr($button['fontSize']),
                    esc_attr($button['hoverBackgroundColor'])
                );
                break;

            case 'table':
                // Table layout doesn't have read more buttons
                $css = '';
                break;
        }

        return $css;
    }

    /**
     * Generate pagination styles
     *
     * @since 0.6.0
     * @return string CSS rules.
     */
    private function generate_pagination_styles() {
        $button = $this->config['button'];
        $css = '';

        // Numbered pagination styles
        $css .= sprintf(
            '.apvm-view-container .apvm-pagination {
                display: flex;
                gap: 8px;
                align-items: center;
                justify-content: center;
                margin-top: 30px;
                padding: 20px 0;
            }
            .apvm-view-container .apvm-pagination-btn {
                min-width: 40px;
                height: 40px;
                padding: 8px 12px;
                background-color: %s;
                color: %s;
                border: none;
                border-radius: %s;
                cursor: pointer;
                transition: background-color 0.3s ease;
                font-size: 14px;
            }
            .apvm-view-container .apvm-pagination-btn:hover:not(:disabled) {
                background-color: %s;
            }
            .apvm-view-container .apvm-pagination-btn.active {
                background-color: %s;
                font-weight: 600;
            }
            .apvm-view-container .apvm-pagination-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
            .apvm-view-container .apvm-pagination-ellipsis {
                padding: 0 8px;
                color: #666;
            }',
            esc_attr($button['backgroundColor']),
            esc_attr($button['color']),
            esc_attr($button['borderRadius']),
            esc_attr($button['hoverBackgroundColor']),
            esc_attr($button['hoverBackgroundColor'])
        );

        // Load More button styles
        $css .= sprintf(
            '.apvm-view-container .apvm-load-more-wrapper {
                text-align: center;
                margin-top: 30px;
                padding: 20px 0;
            }
            .apvm-view-container .apvm-load-more-btn {
                background-color: %s;
                color: %s;
                border: none;
                border-radius: %s;
                padding: %s;
                font-size: %s;
                cursor: pointer;
                transition: background-color 0.3s ease;
                margin-bottom: 10px;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }
            .apvm-view-container .apvm-load-more-btn:hover {
                background-color: %s;
            }
            .apvm-view-container .apvm-load-more-counter {
                font-size: 14px;
                color: #666;
                margin: 0;
            }
            .apvm-view-container .apvm-load-more-spinner {
                display: inline-block;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }',
            esc_attr($button['backgroundColor']),
            esc_attr($button['color']),
            esc_attr($button['borderRadius']),
            esc_attr($button['padding']),
            esc_attr($button['fontSize']),
            esc_attr($button['hoverBackgroundColor'])
        );

        return $css;
    }

    /**
     * Minify CSS
     *
     * @since 0.6.0
     * @param string $css CSS to minify.
     * @return string Minified CSS.
     */
    private function minify_css($css) {
        // Remove comments
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);

        // Remove whitespace
        $css = str_replace(array("\r\n", "\r", "\n", "\t"), '', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        $css = preg_replace('/\s?([\{\}\;\:\,])\s?/', '$1', $css);

        return trim($css);
    }

    /**
     * Generate and save CSS to file
     *
     * @since 0.6.0
     * @param string $filename Optional filename.
     * @return bool|string File path on success, false on failure.
     */
    public function save_to_file($filename = 'apvm-dynamic-styles.css') {
        $upload_dir = wp_upload_dir();
        $apvm_dir = $upload_dir['basedir'] . '/apvm-styles';

        // Create directory if it doesn't exist
        if (!file_exists($apvm_dir)) {
            wp_mkdir_p($apvm_dir);
        }

        $file_path = $apvm_dir . '/' . $filename;
        $css = $this->generate();

        $result = file_put_contents($file_path, $css);

        return $result !== false ? $file_path : false;
    }

    /**
     * Get URL to generated CSS file
     *
     * @since 0.6.0
     * @param string $filename Optional filename.
     * @return string URL to CSS file.
     */
    public function get_file_url($filename = 'apvm-dynamic-styles.css') {
        $upload_dir = wp_upload_dir();
        return $upload_dir['baseurl'] . '/apvm-styles/' . $filename;
    }
}
