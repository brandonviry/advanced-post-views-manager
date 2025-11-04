/**
 * Card Styles Panel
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

const CardStylesPanel = ({ config, updateConfig }) => {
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

            <TextControl
                label={__('Border Radius', 'advanced-post-views-manager')}
                value={config.borderRadius}
                onChange={(value) => updateConfig('borderRadius', value)}
                help={__('Rounded corners (e.g., 8px, 1rem)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Padding', 'advanced-post-views-manager')}
                value={config.padding}
                onChange={(value) => updateConfig('padding', value)}
                help={__('Inner spacing (e.g., 20px, 1.5rem)', 'advanced-post-views-manager')}
            />

            <div className="apvm-color-control">
                <label>{__('Border Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={config.borderColor}
                    onChangeComplete={(color) => updateConfig('borderColor', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <TextControl
                label={__('Border Width', 'advanced-post-views-manager')}
                value={config.borderWidth}
                onChange={(value) => updateConfig('borderWidth', value)}
                help={__('Border thickness (e.g., 1px, 2px)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Box Shadow', 'advanced-post-views-manager')}
                value={config.boxShadow}
                onChange={(value) => updateConfig('boxShadow', value)}
                help={__('Shadow effect (e.g., 0 2px 4px rgba(0,0,0,0.1))', 'advanced-post-views-manager')}
            />
        </div>
    );
};

export default CardStylesPanel;
