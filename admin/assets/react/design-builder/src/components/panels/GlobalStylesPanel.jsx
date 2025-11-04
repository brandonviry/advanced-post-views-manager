/**
 * Global Styles Panel
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { __ } from '@wordpress/i18n';
import {
    TextControl,
    SelectControl,
    ColorPicker
} from '@wordpress/components';

const GlobalStylesPanel = ({ config, updateConfig }) => {
    return (
        <div className="apvm-panel-content">
            <SelectControl
                label={__('Layout Type', 'advanced-post-views-manager')}
                value={config.layout}
                options={[
                    { label: __('Grid', 'advanced-post-views-manager'), value: 'grid' },
                    { label: __('List', 'advanced-post-views-manager'), value: 'list' },
                    { label: __('Table', 'advanced-post-views-manager'), value: 'table' }
                ]}
                onChange={(value) => updateConfig('layout', value)}
                help={__('Choose how posts are displayed', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Container Width', 'advanced-post-views-manager')}
                value={config.containerWidth}
                onChange={(value) => updateConfig('containerWidth', value)}
                help={__('Maximum width of the posts container (e.g., 1200px, 100%)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Grid Gap', 'advanced-post-views-manager')}
                value={config.gap}
                onChange={(value) => updateConfig('gap', value)}
                help={__('Space between posts (e.g., 20px, 1.5rem)', 'advanced-post-views-manager')}
            />

            <div className="apvm-color-control">
                <label>{__('Background Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.backgroundColor}
                    onChangeComplete={(color) => updateConfig('backgroundColor', color.hex)}
                    disableAlpha={false}
                />
                <p className="description">
                    {__('Background color for the entire posts container', 'advanced-post-views-manager')}
                </p>
            </div>
        </div>
    );
};

export default GlobalStylesPanel;
