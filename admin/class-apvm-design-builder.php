<?php
/**
 * Design Builder Admin Controller
 *
 * @package    Advanced_Post_Views_Manager
 * @subpackage Admin
 * @author     Viry Brandon
 * @since      0.6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * APVM_Design_Builder Class
 *
 * @since 0.6.0
 */
class APVM_Design_Builder {

    /**
     * Plugin name
     *
     * @var string
     */
    private $plugin_name;

    /**
     * Version
     *
     * @var string
     */
    private $version;

    /**
     * Constructor
     *
     * @since 0.6.0
     * @param string $plugin_name Plugin name.
     * @param string $version Version.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register admin menu
     *
     * @since 0.6.0
     */
    public function register_menu() {
        add_submenu_page(
            'apvm-views',
            __('Design Builder', 'advanced-post-views-manager'),
            __('Design Builder', 'advanced-post-views-manager'),
            'manage_options',
            'apvm-design-builder',
            array($this, 'render_page')
        );
    }

    /**
     * Render Design Builder page
     *
     * @since 0.6.0
     */
    public function render_page() {
        ?>
        <div class="wrap">
            <div id="apvm-design-builder-root"></div>
        </div>
        <?php
    }

    /**
     * Enqueue scripts and styles
     *
     * @since 0.6.0
     * @param string $hook Current admin page hook.
     */
    public function enqueue_scripts($hook) {
        // Only load on Design Builder page
        if ($hook !== 'post-views_page_apvm-design-builder') {
            return;
        }

        $asset_file = plugin_dir_path(dirname(__FILE__)) . 'admin/assets/react/design-builder/build/index.asset.php';

        if (!file_exists($asset_file)) {
            add_action('admin_notices', function() {
                ?>
                <div class="notice notice-error">
                    <p>
                        <?php
                        echo esc_html__('Design Builder assets not found. Please run:', 'advanced-post-views-manager');
                        ?>
                        <code>npm run build</code>
                    </p>
                </div>
                <?php
            });
            return;
        }

        $asset = include $asset_file;

        // Enqueue React app
        wp_enqueue_script(
            'apvm-design-builder',
            plugin_dir_url(dirname(__FILE__)) . 'admin/assets/react/design-builder/build/index.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );

        // Enqueue styles
        $style_path = plugin_dir_path(dirname(__FILE__)) . 'admin/assets/react/design-builder/build/index.css';
        if (file_exists($style_path)) {
            wp_enqueue_style(
                'apvm-design-builder',
                plugin_dir_url(dirname(__FILE__)) . 'admin/assets/react/design-builder/build/index.css',
                array('wp-components'),
                $this->version
            );
        }

        // Localize script with configuration
        wp_localize_script(
            'apvm-design-builder',
            'apvmDesignBuilder',
            array(
                'apiUrl' => rest_url('apvm/v1/design-builder'),
                'nonce' => wp_create_nonce('wp_rest'),
                'pluginUrl' => plugin_dir_url(dirname(__FILE__)),
            )
        );
    }

    /**
     * Enqueue dynamic styles on frontend
     *
     * @since 0.6.0
     */
    public function enqueue_frontend_styles() {
        $upload_dir = wp_upload_dir();
        $css_file = $upload_dir['basedir'] . '/apvm-styles/apvm-dynamic-styles.css';
        $css_url = $upload_dir['baseurl'] . '/apvm-styles/apvm-dynamic-styles.css';

        // If CSS file exists, enqueue it
        if (file_exists($css_file)) {
            wp_enqueue_style(
                'apvm-dynamic-styles',
                $css_url,
                array(),
                filemtime($css_file)
            );
        } else {
            // Generate default CSS if file doesn't exist
            $this->generate_default_styles();
        }
    }

    /**
     * Generate default styles
     *
     * @since 0.6.0
     */
    private function generate_default_styles() {
        $style_generator = new APVM_Style_Generator();
        $style_generator->save_to_file();
    }

    /**
     * Regenerate CSS on configuration save
     *
     * @since 0.6.0
     */
    public function regenerate_css_on_save() {
        // This will be called via REST API when configuration is saved
        // CSS generation is handled in APVM_Design_Builder_API::save_config()
    }
}
