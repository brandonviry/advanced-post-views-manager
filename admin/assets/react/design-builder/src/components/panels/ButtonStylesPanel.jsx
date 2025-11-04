/**
 * Button Styles Panel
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

const ButtonStylesPanel = ({ config, updateConfig }) => {
    return (
        <div className="apvm-panel-content">
            <div className="apvm-color-control">
                <label>{__('Background Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.backgroundColor}
                    onChangeComplete={(color) => updateConfig('backgroundColor', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <div className="apvm-color-control">
                <label>{__('Hover Background Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.hoverBackgroundColor}
                    onChangeComplete={(color) => updateConfig('hoverBackgroundColor', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <div className="apvm-color-control">
                <label>{__('Text Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.color}
                    onChangeComplete={(color) => updateConfig('color', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <TextControl
                label={__('Border Radius', 'advanced-post-views-manager')}
                value={config.borderRadius}
                onChange={(value) => updateConfig('borderRadius', value)}
                help={__('Button rounded corners (e.g., 4px, 20px)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Padding', 'advanced-post-views-manager')}
                value={config.padding}
                onChange={(value) => updateConfig('padding', value)}
                help={__('Button inner spacing (e.g., 10px 20px)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Font Size', 'advanced-post-views-manager')}
                value={config.fontSize}
                onChange={(value) => updateConfig('fontSize', value)}
                help={__('Button text size (e.g., 14px, 1rem)', 'advanced-post-views-manager')}
            />
        </div>
    );
};

export default ButtonStylesPanel;
