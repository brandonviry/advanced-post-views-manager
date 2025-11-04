<?php
/**
 * Design Builder REST API Controller
 *
 * @package    Advanced_Post_Views_Manager
 * @subpackage API
 * @author     Viry Brandon
 * @since      0.6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * APVM_Design_Builder_API Class
 *
 * @since 0.6.0
 */
class APVM_Design_Builder_API extends WP_REST_Controller {

    /**
     * Namespace
     *
     * @var string
     */
    protected $namespace = 'apvm/v1';

    /**
     * Rest base
     *
     * @var string
     */
    protected $rest_base = 'design-builder';

    /**
     * Option name for storing configuration
     *
     * @var string
     */
    const OPTION_NAME = 'apvm_design_builder_config';

    /**
     * Register routes
     *
     * @since 0.6.0
     */
    public function register_routes() {
        // GET/POST configuration
        register_rest_route($this->namespace, '/' . $this->rest_base . '/config', array(
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array($this, 'get_config'),
                'permission_callback' => array($this, 'check_permission'),
            ),
            array(
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array($this, 'save_config'),
                'permission_callback' => array($this, 'check_permission'),
                'args' => array(
                    'config' => array(
                        'required' => true,
                        'type' => 'object',
                        'description' => __('Design Builder configuration', 'advanced-post-views-manager'),
                    ),
                ),
            ),
        ));

        // Reset to defaults
        register_rest_route($this->namespace, '/' . $this->rest_base . '/reset', array(
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => array($this, 'reset_config'),
            'permission_callback' => array($this, 'check_permission'),
        ));

        // Generate CSS preview
        register_rest_route($this->namespace, '/' . $this->rest_base . '/preview-css', array(
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => array($this, 'preview_css'),
            'permission_callback' => array($this, 'check_permission'),
            'args' => array(
                'config' => array(
                    'required' => true,
                    'type' => 'object',
                    'description' => __('Design configuration for preview', 'advanced-post-views-manager'),
                ),
            ),
        ));
    }

    /**
     * Check permission
     *
     * @since 0.6.0
     * @return bool True if user can manage options.
     */
    public function check_permission() {
        return current_user_can('manage_options');
    }

    /**
     * Get configuration
     *
     * @since 0.6.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function get_config($request) {
        $config = get_option(self::OPTION_NAME);

        if (!$config) {
            // Return default configuration
            $style_generator = new APVM_Style_Generator();
            $config = $style_generator->get_default_config();
        }

        return new WP_REST_Response(array(
            'success' => true,
            'config' => $config,
        ), 200);
    }

    /**
     * Save configuration
     *
     * @since 0.6.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function save_config($request) {
        $config = $request->get_param('config');

        // Sanitize configuration
        $config = $this->sanitize_config($config);

        // Save configuration
        $updated = update_option(self::OPTION_NAME, $config);

        if (!$updated && get_option(self::OPTION_NAME) !== $config) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => __('Failed to save configuration', 'advanced-post-views-manager'),
            ), 500);
        }

        // Generate and save CSS file
        $style_generator = new APVM_Style_Generator($config);
        $file_path = $style_generator->save_to_file();

        return new WP_REST_Response(array(
            'success' => true,
            'message' => __('Configuration saved successfully', 'advanced-post-views-manager'),
            'config' => $config,
            'css_file' => $file_path ? $style_generator->get_file_url() : null,
        ), 200);
    }

    /**
     * Reset configuration to defaults
     *
     * @since 0.6.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function reset_config($request) {
        $style_generator = new APVM_Style_Generator();
        $default_config = $style_generator->get_default_config();

        $updated = update_option(self::OPTION_NAME, $default_config);

        if (!$updated) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => __('Failed to reset configuration', 'advanced-post-views-manager'),
            ), 500);
        }

        // Generate CSS with defaults
        $file_path = $style_generator->save_to_file();

        return new WP_REST_Response(array(
            'success' => true,
            'message' => __('Configuration reset to defaults', 'advanced-post-views-manager'),
            'config' => $default_config,
            'css_file' => $file_path ? $style_generator->get_file_url() : null,
        ), 200);
    }

    /**
     * Preview CSS
     *
     * @since 0.6.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response Response object.
     */
    public function preview_css($request) {
        $config = $request->get_param('config');

        $style_generator = new APVM_Style_Generator($config);
        $css = $style_generator->generate();

        return new WP_REST_Response(array(
            'success' => true,
            'css' => $css,
        ), 200);
    }

    /**
     * Sanitize configuration
     *
     * @since 0.6.0
     * @param array $config Configuration array.
     * @return array Sanitized configuration.
     */
    private function sanitize_config($config) {
        $sanitized = array();

        // Sanitize global settings
        if (isset($config['global'])) {
            $sanitized['global'] = array(
                'containerWidth' => sanitize_text_field($config['global']['containerWidth'] ?? '1200px'),
                'gap' => sanitize_text_field($config['global']['gap'] ?? '20px'),
                'backgroundColor' => sanitize_hex_color($config['global']['backgroundColor'] ?? '#ffffff'),
                'layout' => sanitize_text_field($config['global']['layout'] ?? 'grid'),
            );
        }

        // Sanitize card settings
        if (isset($config['card'])) {
            $sanitized['card'] = array(
                'backgroundColor' => sanitize_hex_color($config['card']['backgroundColor'] ?? '#ffffff'),
                'borderRadius' => sanitize_text_field($config['card']['borderRadius'] ?? '8px'),
                'padding' => sanitize_text_field($config['card']['padding'] ?? '20px'),
                'borderColor' => sanitize_hex_color($config['card']['borderColor'] ?? '#e0e0e0'),
                'borderWidth' => sanitize_text_field($config['card']['borderWidth'] ?? '1px'),
                'boxShadow' => sanitize_text_field($config['card']['boxShadow'] ?? '0 2px 4px rgba(0,0,0,0.1)'),
            );
        }

        // Sanitize image settings
        if (isset($config['image'])) {
            $sanitized['image'] = array(
                'borderRadius' => sanitize_text_field($config['image']['borderRadius'] ?? '4px'),
                'height' => sanitize_text_field($config['image']['height'] ?? '200px'),
                'objectFit' => sanitize_text_field($config['image']['objectFit'] ?? 'cover'),
                'hoverEffect' => sanitize_text_field($config['image']['hoverEffect'] ?? 'zoom'),
            );
        }

        // Sanitize title settings
        if (isset($config['title'])) {
            $sanitized['title'] = array(
                'fontSize' => sanitize_text_field($config['title']['fontSize'] ?? '24px'),
                'fontWeight' => sanitize_text_field($config['title']['fontWeight'] ?? '700'),
                'color' => sanitize_hex_color($config['title']['color'] ?? '#333333'),
                'lineHeight' => sanitize_text_field($config['title']['lineHeight'] ?? '1.4'),
                'marginBottom' => sanitize_text_field($config['title']['marginBottom'] ?? '10px'),
                'hoverColor' => sanitize_hex_color($config['title']['hoverColor'] ?? '#0073aa'),
            );
        }

        // Sanitize excerpt settings
        if (isset($config['excerpt'])) {
            $sanitized['excerpt'] = array(
                'fontSize' => sanitize_text_field($config['excerpt']['fontSize'] ?? '16px'),
                'color' => sanitize_hex_color($config['excerpt']['color'] ?? '#666666'),
                'lineHeight' => sanitize_text_field($config['excerpt']['lineHeight'] ?? '1.6'),
                'marginBottom' => sanitize_text_field($config['excerpt']['marginBottom'] ?? '15px'),
            );
        }

        // Sanitize meta settings
        if (isset($config['meta'])) {
            $sanitized['meta'] = array(
                'fontSize' => sanitize_text_field($config['meta']['fontSize'] ?? '14px'),
                'color' => sanitize_hex_color($config['meta']['color'] ?? '#999999'),
                'iconColor' => sanitize_hex_color($config['meta']['iconColor'] ?? '#0073aa'),
                'spacing' => sanitize_text_field($config['meta']['spacing'] ?? '10px'),
            );
        }

        // Sanitize button settings
        if (isset($config['button'])) {
            $sanitized['button'] = array(
                'backgroundColor' => sanitize_hex_color($config['button']['backgroundColor'] ?? '#0073aa'),
                'color' => sanitize_hex_color($config['button']['color'] ?? '#ffffff'),
                'borderRadius' => sanitize_text_field($config['button']['borderRadius'] ?? '4px'),
                'padding' => sanitize_text_field($config['button']['padding'] ?? '10px 20px'),
                'fontSize' => sanitize_text_field($config['button']['fontSize'] ?? '14px'),
                'hoverBackgroundColor' => sanitize_hex_color($config['button']['hoverBackgroundColor'] ?? '#005a87'),
            );
        }

        return $sanitized;
    }
}
