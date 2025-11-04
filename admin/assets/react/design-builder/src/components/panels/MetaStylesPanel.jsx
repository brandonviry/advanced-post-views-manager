/**
 * Meta Styles Panel
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { __ } from '@wordpress/i18n';
import {
    TextControl,
    ColorPicker
} from '@wordpress/components';

const MetaStylesPanel = ({ config, updateConfig }) => {
    return (
        <div className="apvm-panel-content">
            <TextControl
                label={__('Font Size', 'advanced-post-views-manager')}
                value={config.fontSize}
                onChange={(value) => updateConfig('fontSize', value)}
                help={__('Meta information font size (e.g., 14px, 0.875rem)', 'advanced-post-views-manager')}
            />

            <div className="apvm-color-control">
                <label>{__('Text Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.color}
                    onChangeComplete={(color) => updateConfig('color', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <div className="apvm-color-control">
                <label>{__('Icon Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.iconColor}
                    onChangeComplete={(color) => updateConfig('iconColor', color.hex)}
                    disableAlpha={false}
                />
                <p className="description">
                    {__('Color for icons (date, views, etc.)', 'advanced-post-views-manager')}
                </p>
            </div>

            <TextControl
                label={__('Item Spacing', 'advanced-post-views-manager')}
                value={config.spacing}
                onChange={(value) => updateConfig('spacing', value)}
                help={__('Space between meta items (e.g., 10px, 0.5rem)', 'advanced-post-views-manager')}
            />
        </div>
    );
};

export default MetaStylesPanel;
