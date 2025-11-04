/**
 * Design Builder - Main Component
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import apiFetch from '@wordpress/api-fetch';
import StylePanel from './panels/StylePanel';
import LivePreview from './preview/LivePreview';

const DesignBuilder = () => {
    const [config, setConfig] = useState({
        global: {
            containerWidth: '1200px',
            gap: '20px',
            backgroundColor: '#ffffff',
            layout: 'grid'
        },
        card: {
            backgroundColor: '#ffffff',
            borderRadius: '8px',
            padding: '20px',
            borderColor: '#e0e0e0',
            borderWidth: '1px',
            boxShadow: '0 2px 4px rgba(0,0,0,0.1)'
        },
        image: {
            borderRadius: '4px',
            height: '200px',
            objectFit: 'cover',
            hoverEffect: 'zoom'
        },
        title: {
            fontSize: '24px',
            fontWeight: '700',
            color: '#333333',
            lineHeight: '1.4',
            marginBottom: '10px',
            hoverColor: '#0073aa'
        },
        excerpt: {
            fontSize: '16px',
            color: '#666666',
            lineHeight: '1.6',
            marginBottom: '15px'
        },
        meta: {
            fontSize: '14px',
            color: '#999999',
            iconColor: '#0073aa',
            spacing: '10px'
        },
        button: {
            backgroundColor: '#0073aa',
            color: '#ffffff',
            borderRadius: '4px',
            padding: '10px 20px',
            fontSize: '14px',
            hoverBackgroundColor: '#005a87'
        }
    });

    const [isSaving, setIsSaving] = useState(false);
    const [saveMessage, setSaveMessage] = useState('');

    // Load saved configuration on mount
    useEffect(() => {
        loadConfiguration();
    }, []);

    const loadConfiguration = async () => {
        try {
            const response = await apiFetch({
                path: '/apvm/v1/design-builder/config',
                method: 'GET'
            });

            if (response && response.config) {
                setConfig(response.config);
            }
        } catch (error) {
            console.error('Error loading configuration:', error);
        }
    };

    const saveConfiguration = async () => {
        setIsSaving(true);
        setSaveMessage('');

        try {
            await apiFetch({
                path: '/apvm/v1/design-builder/config',
                method: 'POST',
                data: { config }
            });

            setSaveMessage(__('Configuration saved successfully!', 'advanced-post-views-manager'));
            setTimeout(() => setSaveMessage(''), 3000);
        } catch (error) {
            setSaveMessage(__('Error saving configuration.', 'advanced-post-views-manager'));
            console.error('Error saving configuration:', error);
        } finally {
            setIsSaving(false);
        }
    };

    const resetToDefaults = () => {
        if (confirm(__('Are you sure you want to reset all styles to default values?', 'advanced-post-views-manager'))) {
            setConfig({
                global: {
                    containerWidth: '1200px',
                    gap: '20px',
                    backgroundColor: '#ffffff',
                    layout: 'grid'
                },
                card: {
                    backgroundColor: '#ffffff',
                    borderRadius: '8px',
                    padding: '20px',
                    borderColor: '#e0e0e0',
                    borderWidth: '1px',
                    boxShadow: '0 2px 4px rgba(0,0,0,0.1)'
                },
                image: {
                    borderRadius: '4px',
                    height: '200px',
                    objectFit: 'cover',
                    hoverEffect: 'zoom'
                },
                title: {
                    fontSize: '24px',
                    fontWeight: '700',
                    color: '#333333',
                    lineHeight: '1.4',
                    marginBottom: '10px',
                    hoverColor: '#0073aa'
                },
                excerpt: {
                    fontSize: '16px',
                    color: '#666666',
                    lineHeight: '1.6',
                    marginBottom: '15px'
                },
                meta: {
                    fontSize: '14px',
                    color: '#999999',
                    iconColor: '#0073aa',
                    spacing: '10px'
                },
                button: {
                    backgroundColor: '#0073aa',
                    color: '#ffffff',
                    borderRadius: '4px',
                    padding: '10px 20px',
                    fontSize: '14px',
                    hoverBackgroundColor: '#005a87'
                }
            });
        }
    };

    return (
        <div className="apvm-design-builder">
            <div className="apvm-design-builder__header">
                <h1>{__('Design Builder', 'advanced-post-views-manager')}</h1>
                <div className="apvm-design-builder__actions">
                    <button
                        className="button button-secondary"
                        onClick={resetToDefaults}
                        disabled={isSaving}
                    >
                        {__('Reset to Defaults', 'advanced-post-views-manager')}
                    </button>
                    <button
                        className="button button-primary"
                        onClick={saveConfiguration}
                        disabled={isSaving}
                    >
                        {isSaving ? __('Saving...', 'advanced-post-views-manager') : __('Save Changes', 'advanced-post-views-manager')}
                    </button>
                </div>
                {saveMessage && (
                    <div className={`apvm-design-builder__message ${saveMessage.includes('Error') ? 'error' : 'success'}`}>
                        {saveMessage}
                    </div>
                )}
            </div>

            <div className="apvm-design-builder__content">
                <div className="apvm-design-builder__panels">
                    <StylePanel
                        config={config}
                        setConfig={setConfig}
                    />
                </div>

                <div className="apvm-design-builder__preview">
                    <LivePreview config={config} />
                </div>
            </div>
        </div>
    );
};

export default DesignBuilder;
