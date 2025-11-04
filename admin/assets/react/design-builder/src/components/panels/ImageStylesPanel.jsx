/**
 * Image Styles Panel
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { __ } from '@wordpress/i18n';
import {
    TextControl,
    SelectControl
} from '@wordpress/components';

const ImageStylesPanel = ({ config, updateConfig }) => {
    return (
        <div className="apvm-panel-content">
            <TextControl
                label={__('Border Radius', 'advanced-post-views-manager')}
                value={config.borderRadius}
                onChange={(value) => updateConfig('borderRadius', value)}
                help={__('Rounded corners for images (e.g., 4px, 50%)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Height', 'advanced-post-views-manager')}
                value={config.height}
                onChange={(value) => updateConfig('height', value)}
                help={__('Fixed height for images (e.g., 200px, auto)', 'advanced-post-views-manager')}
            />

            <SelectControl
                label={__('Object Fit', 'advanced-post-views-manager')}
                value={config.objectFit}
                options={[
                    { label: __('Cover (crop to fill)', 'advanced-post-views-manager'), value: 'cover' },
                    { label: __('Contain (fit inside)', 'advanced-post-views-manager'), value: 'contain' },
                    { label: __('Fill (stretch)', 'advanced-post-views-manager'), value: 'fill' },
                    { label: __('None (original)', 'advanced-post-views-manager'), value: 'none' }
                ]}
                onChange={(value) => updateConfig('objectFit', value)}
                help={__('How images should fit in their container', 'advanced-post-views-manager')}
            />

            <SelectControl
                label={__('Hover Effect', 'advanced-post-views-manager')}
                value={config.hoverEffect}
                options={[
                    { label: __('None', 'advanced-post-views-manager'), value: 'none' },
                    { label: __('Zoom', 'advanced-post-views-manager'), value: 'zoom' },
                    { label: __('Fade', 'advanced-post-views-manager'), value: 'fade' },
                    { label: __('Grayscale', 'advanced-post-views-manager'), value: 'grayscale' }
                ]}
                onChange={(value) => updateConfig('hoverEffect', value)}
                help={__('Effect when hovering over images', 'advanced-post-views-manager')}
            />
        </div>
    );
};

export default ImageStylesPanel;
