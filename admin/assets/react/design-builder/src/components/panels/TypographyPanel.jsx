/**
 * Typography Panel
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { __ } from '@wordpress/i18n';
import {
    TextControl,
    ColorPicker,
    SelectControl
} from '@wordpress/components';

const TypographyPanel = ({ titleConfig, excerptConfig, updateTitleConfig, updateExcerptConfig }) => {
    return (
        <div className="apvm-panel-content">
            <h3>{__('Title Styles', 'advanced-post-views-manager')}</h3>

            <TextControl
                label={__('Font Size', 'advanced-post-views-manager')}
                value={titleConfig.fontSize}
                onChange={(value) => updateTitleConfig('fontSize', value)}
                help={__('Title font size (e.g., 24px, 1.5rem)', 'advanced-post-views-manager')}
            />

            <SelectControl
                label={__('Font Weight', 'advanced-post-views-manager')}
                value={titleConfig.fontWeight}
                options={[
                    { label: __('300 - Light', 'advanced-post-views-manager'), value: '300' },
                    { label: __('400 - Normal', 'advanced-post-views-manager'), value: '400' },
                    { label: __('500 - Medium', 'advanced-post-views-manager'), value: '500' },
                    { label: __('600 - Semi Bold', 'advanced-post-views-manager'), value: '600' },
                    { label: __('700 - Bold', 'advanced-post-views-manager'), value: '700' },
                    { label: __('800 - Extra Bold', 'advanced-post-views-manager'), value: '800' }
                ]}
                onChange={(value) => updateTitleConfig('fontWeight', value)}
            />

            <div className="apvm-color-control">
                <label>{__('Title Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={titleConfig.color}
                    onChangeComplete={(color) => updateTitleConfig('color', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <div className="apvm-color-control">
                <label>{__('Title Hover Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={titleConfig.hoverColor}
                    onChangeComplete={(color) => updateTitleConfig('hoverColor', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <TextControl
                label={__('Line Height', 'advanced-post-views-manager')}
                value={titleConfig.lineHeight}
                onChange={(value) => updateTitleConfig('lineHeight', value)}
                help={__('Line height (e.g., 1.4, 1.6)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Margin Bottom', 'advanced-post-views-manager')}
                value={titleConfig.marginBottom}
                onChange={(value) => updateTitleConfig('marginBottom', value)}
                help={__('Space below title (e.g., 10px)', 'advanced-post-views-manager')}
            />

            <hr style={{ margin: '20px 0' }} />

            <h3>{__('Excerpt Styles', 'advanced-post-views-manager')}</h3>

            <TextControl
                label={__('Font Size', 'advanced-post-views-manager')}
                value={excerptConfig.fontSize}
                onChange={(value) => updateExcerptConfig('fontSize', value)}
                help={__('Excerpt font size (e.g., 16px, 1rem)', 'advanced-post-views-manager')}
            />

            <div className="apvm-color-control">
                <label>{__('Excerpt Color', 'advanced-post-views-manager')}</label>
                <ColorPicker
                    color={excerptConfig.color}
                    onChangeComplete={(color) => updateExcerptConfig('color', color.hex)}
                    disableAlpha={false}
                />
            </div>

            <TextControl
                label={__('Line Height', 'advanced-post-views-manager')}
                value={excerptConfig.lineHeight}
                onChange={(value) => updateExcerptConfig('lineHeight', value)}
                help={__('Line height (e.g., 1.6, 1.8)', 'advanced-post-views-manager')}
            />

            <TextControl
                label={__('Margin Bottom', 'advanced-post-views-manager')}
                value={excerptConfig.marginBottom}
                onChange={(value) => updateExcerptConfig('marginBottom', value)}
                help={__('Space below excerpt (e.g., 15px)', 'advanced-post-views-manager')}
            />
        </div>
    );
};

export default TypographyPanel;
