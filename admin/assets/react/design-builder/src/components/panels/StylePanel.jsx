/**
 * Style Panel - Main Style Configuration Panel
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { Panel, PanelBody, PanelRow } from '@wordpress/components';
import GlobalStylesPanel from './GlobalStylesPanel';
import CardStylesPanel from './CardStylesPanel';
import ImageStylesPanel from './ImageStylesPanel';
import TypographyPanel from './TypographyPanel';
import ButtonStylesPanel from './ButtonStylesPanel';
import MetaStylesPanel from './MetaStylesPanel';

const StylePanel = ({ config, setConfig }) => {
    const updateConfig = (section, key, value) => {
        setConfig(prevConfig => ({
            ...prevConfig,
            [section]: {
                ...prevConfig[section],
                [key]: value
            }
        }));
    };

    return (
        <div className="apvm-style-panel">
            <Panel>
                <PanelBody
                    title={__('Global Styles', 'advanced-post-views-manager')}
                    initialOpen={true}
                >
                    <GlobalStylesPanel
                        config={config.global}
                        updateConfig={(key, value) => updateConfig('global', key, value)}
                    />
                </PanelBody>

                <PanelBody
                    title={__('Card Styles', 'advanced-post-views-manager')}
                    initialOpen={false}
                >
                    <CardStylesPanel
                        config={config.card}
                        updateConfig={(key, value) => updateConfig('card', key, value)}
                    />
                </PanelBody>

                <PanelBody
                    title={__('Image Styles', 'advanced-post-views-manager')}
                    initialOpen={false}
                >
                    <ImageStylesPanel
                        config={config.image}
                        updateConfig={(key, value) => updateConfig('image', key, value)}
                    />
                </PanelBody>

                <PanelBody
                    title={__('Typography', 'advanced-post-views-manager')}
                    initialOpen={false}
                >
                    <TypographyPanel
                        titleConfig={config.title}
                        excerptConfig={config.excerpt}
                        updateTitleConfig={(key, value) => updateConfig('title', key, value)}
                        updateExcerptConfig={(key, value) => updateConfig('excerpt', key, value)}
                    />
                </PanelBody>

                <PanelBody
                    title={__('Button Styles', 'advanced-post-views-manager')}
                    initialOpen={false}
                >
                    <ButtonStylesPanel
                        config={config.button}
                        updateConfig={(key, value) => updateConfig('button', key, value)}
                    />
                </PanelBody>

                <PanelBody
                    title={__('Meta Information', 'advanced-post-views-manager')}
                    initialOpen={false}
                >
                    <MetaStylesPanel
                        config={config.meta}
                        updateConfig={(key, value) => updateConfig('meta', key, value)}
                    />
                </PanelBody>
            </Panel>
        </div>
    );
};

export default StylePanel;
