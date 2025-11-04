/**
 * Live Preview Component
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { generateGridHTML, generateListHTML, generateTableHTML, generatePaginationHTML } from '../../utils/layoutTemplates';

const LivePreview = ({ config }) => {
    const iframeRef = useRef(null);

    useEffect(() => {
        if (iframeRef.current) {
            updatePreview();
        }
    }, [config]);

    const updatePreview = () => {
        const iframe = iframeRef.current;
        if (!iframe) return;

        const doc = iframe.contentDocument || iframe.contentWindow.document;

        // Generate CSS from config
        const css = generateLayoutCSS(config);

        // Generate posts HTML based on layout
        const postsHTML = generatePostsHTML(config.global.layout);

        // Generate pagination HTML
        const paginationHTML = generatePaginationHTML('numbered');

        // Create preview HTML
        const html = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    body {
                        margin: 0;
                        padding: 20px;
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                        background-color: #f0f0f1;
                    }
                    * { box-sizing: border-box; }
                    ${css}
                </style>
            </head>
            <body>
                <div class="apvm-view-container">
                    ${config.global.layout === 'grid' ? `<div class="apvm-grid-container">${postsHTML}</div>` : ''}
                    ${config.global.layout === 'list' ? `<div class="apvm-list-container">${postsHTML}</div>` : ''}
                    ${config.global.layout === 'table' ? `<div class="apvm-table-container">${postsHTML}</div>` : ''}
                    ${paginationHTML}
                </div>
            </body>
            </html>
        `;

        doc.open();
        doc.write(html);
        doc.close();
    };

    const generatePostsHTML = (layout) => {
        const mockPosts = [
            {
                title: 'Introduction to WordPress Plugin Development',
                excerpt: 'Learn the fundamentals of building powerful WordPress plugins with modern development practices.',
                image: 'https://picsum.photos/seed/1/400/300',
                date: 'November 1, 2025',
                author: 'John Doe',
                category: 'WordPress',
                views: 1234
            },
            {
                title: 'Advanced React Patterns and Techniques',
                excerpt: 'Explore advanced React patterns including hooks, context, and performance optimization.',
                image: 'https://picsum.photos/seed/2/400/300',
                date: 'November 2, 2025',
                author: 'Jane Smith',
                category: 'React',
                views: 856
            },
            {
                title: 'Building Responsive Web Designs',
                excerpt: 'Master the art of creating beautiful, responsive websites that work seamlessly across all devices.',
                image: 'https://picsum.photos/seed/3/400/300',
                date: 'November 3, 2025',
                author: 'Mike Johnson',
                category: 'CSS',
                views: 2341
            }
        ];

        switch (layout) {
            case 'grid':
                return generateGridHTML(mockPosts);
            case 'list':
                return generateListHTML(mockPosts);
            case 'table':
                return generateTableHTML(mockPosts);
            default:
                return generateGridHTML(mockPosts);
        }
    };

    const generateLayoutCSS = (config) => {
        const layout = config.global.layout;

        // Base styles
        let css = `
            .apvm-view-container {
                max-width: ${config.global.containerWidth};
                margin: 0 auto;
                background-color: ${config.global.backgroundColor};
                padding: 20px;
            }
        `;

        // Layout-specific container styles
        if (layout === 'grid') {
            css += `
                .apvm-grid-container {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                    gap: ${config.global.gap};
                }

                .apvm-grid-item {
                    background-color: ${config.card.backgroundColor};
                    border-radius: ${config.card.borderRadius};
                    padding: ${config.card.padding};
                    border: ${config.card.borderWidth} solid ${config.card.borderColor};
                    box-shadow: ${config.card.boxShadow};
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                }

                .apvm-grid-item:hover {
                    transform: translateY(-5px);
                }

                .apvm-grid-item-thumbnail {
                    width: 100%;
                    margin-bottom: 15px;
                    overflow: hidden;
                    border-radius: ${config.image.borderRadius};
                }

                .apvm-grid-item-thumbnail img {
                    width: 100%;
                    height: ${config.image.height};
                    object-fit: ${config.image.objectFit};
                    display: block;
                    transition: transform 0.3s ease;
                }

                ${config.image.hoverEffect === 'zoom' ? `
                .apvm-grid-item:hover .apvm-grid-item-thumbnail img {
                    transform: scale(1.05);
                }` : ''}

                .apvm-grid-item-title a {
                    font-size: ${config.title.fontSize};
                    font-weight: ${config.title.fontWeight};
                    color: ${config.title.color};
                    line-height: ${config.title.lineHeight};
                    margin-bottom: ${config.title.marginBottom};
                    text-decoration: none;
                    display: block;
                    transition: color 0.3s ease;
                }

                .apvm-grid-item-title a:hover {
                    color: ${config.title.hoverColor};
                }

                .apvm-grid-item-meta {
                    display: flex;
                    flex-wrap: wrap;
                    gap: ${config.meta.spacing};
                    font-size: ${config.meta.fontSize};
                    color: ${config.meta.color};
                    margin-bottom: 15px;
                }

                .apvm-grid-item-excerpt {
                    font-size: ${config.excerpt.fontSize};
                    color: ${config.excerpt.color};
                    line-height: ${config.excerpt.lineHeight};
                    margin-bottom: ${config.excerpt.marginBottom};
                    flex-grow: 1;
                }

                .apvm-grid-item-link {
                    display: inline-block;
                    background-color: ${config.button.backgroundColor};
                    color: ${config.button.color};
                    border-radius: ${config.button.borderRadius};
                    padding: ${config.button.padding};
                    font-size: ${config.button.fontSize};
                    text-decoration: none;
                    transition: background-color 0.3s ease;
                    text-align: center;
                }

                .apvm-grid-item-link:hover {
                    background-color: ${config.button.hoverBackgroundColor};
                }
            `;
        } else if (layout === 'list') {
            css += `
                .apvm-list-container {
                    display: flex;
                    flex-direction: column;
                    gap: ${config.global.gap};
                }

                .apvm-list-item {
                    background-color: ${config.card.backgroundColor};
                    border-radius: ${config.card.borderRadius};
                    padding: ${config.card.padding};
                    border: ${config.card.borderWidth} solid ${config.card.borderColor};
                    box-shadow: ${config.card.boxShadow};
                    transition: all 0.3s ease;
                    display: flex;
                    gap: 20px;
                }

                .apvm-list-item:hover {
                    transform: translateX(5px);
                }

                .apvm-list-item-thumbnail {
                    flex-shrink: 0;
                    width: 200px;
                    overflow: hidden;
                    border-radius: ${config.image.borderRadius};
                }

                .apvm-list-item-thumbnail img {
                    width: 100%;
                    height: 150px;
                    object-fit: ${config.image.objectFit};
                    display: block;
                    transition: transform 0.3s ease;
                }

                ${config.image.hoverEffect === 'zoom' ? `
                .apvm-list-item:hover .apvm-list-item-thumbnail img {
                    transform: scale(1.05);
                }` : ''}

                .apvm-list-item-content {
                    flex-grow: 1;
                    display: flex;
                    flex-direction: column;
                }

                .apvm-list-item-title a {
                    font-size: ${config.title.fontSize};
                    font-weight: ${config.title.fontWeight};
                    color: ${config.title.color};
                    line-height: ${config.title.lineHeight};
                    margin-bottom: ${config.title.marginBottom};
                    text-decoration: none;
                    display: block;
                    transition: color 0.3s ease;
                }

                .apvm-list-item-title a:hover {
                    color: ${config.title.hoverColor};
                }

                .apvm-list-item-meta {
                    display: flex;
                    flex-wrap: wrap;
                    gap: ${config.meta.spacing};
                    font-size: ${config.meta.fontSize};
                    color: ${config.meta.color};
                    margin-bottom: 15px;
                    align-items: center;
                }

                .apvm-list-item-meta svg {
                    width: 16px;
                    height: 16px;
                    margin-right: 4px;
                    vertical-align: middle;
                }

                .apvm-list-item-meta span {
                    display: flex;
                    align-items: center;
                }

                .apvm-list-item-excerpt {
                    font-size: ${config.excerpt.fontSize};
                    color: ${config.excerpt.color};
                    line-height: ${config.excerpt.lineHeight};
                    margin-bottom: ${config.excerpt.marginBottom};
                }

                .apvm-list-item-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    background-color: ${config.button.backgroundColor};
                    color: ${config.button.color};
                    border-radius: ${config.button.borderRadius};
                    padding: ${config.button.padding};
                    font-size: ${config.button.fontSize};
                    text-decoration: none;
                    transition: background-color 0.3s ease;
                    align-self: flex-start;
                }

                .apvm-list-item-link:hover {
                    background-color: ${config.button.hoverBackgroundColor};
                }

                .apvm-list-item-link svg {
                    width: 16px;
                    height: 16px;
                }
            `;
        } else if (layout === 'table') {
            css += `
                .apvm-table-container {
                    overflow-x: auto;
                }

                .apvm-table {
                    width: 100%;
                    border-collapse: collapse;
                    background-color: ${config.card.backgroundColor};
                    border-radius: ${config.card.borderRadius};
                    overflow: hidden;
                    box-shadow: ${config.card.boxShadow};
                }

                .apvm-table thead {
                    background-color: #f9f9f9;
                }

                .apvm-table th {
                    padding: 15px;
                    text-align: left;
                    font-weight: 600;
                    font-size: 14px;
                    color: #333;
                    border-bottom: 2px solid ${config.card.borderColor};
                }

                .apvm-table-row {
                    border-bottom: ${config.card.borderWidth} solid ${config.card.borderColor};
                    transition: background-color 0.2s ease;
                }

                .apvm-table-row:hover {
                    background-color: #f9f9f9;
                }

                .apvm-table-row:last-child {
                    border-bottom: none;
                }

                .apvm-table td {
                    padding: 15px;
                }

                .apvm-table-col-thumbnail img {
                    width: 60px;
                    height: 60px;
                    object-fit: cover;
                    border-radius: 4px;
                }

                .apvm-table-title-link {
                    font-size: ${config.title.fontSize};
                    font-weight: ${config.title.fontWeight};
                    color: ${config.title.color};
                    text-decoration: none;
                    transition: color 0.3s ease;
                }

                .apvm-table-title-link:hover {
                    color: ${config.title.hoverColor};
                }

                .apvm-table-col-author,
                .apvm-table-col-date,
                .apvm-table-col-category {
                    font-size: ${config.meta.fontSize};
                    color: ${config.meta.color};
                }
            `;
        }

        // Pagination styles
        css += `
            .apvm-pagination {
                display: flex;
                gap: 8px;
                align-items: center;
                justify-content: center;
                margin-top: 30px;
                padding: 20px 0;
            }

            .apvm-pagination-btn {
                min-width: 40px;
                height: 40px;
                padding: 8px 12px;
                background-color: ${config.button.backgroundColor};
                color: ${config.button.color};
                border: none;
                border-radius: ${config.button.borderRadius};
                cursor: pointer;
                transition: background-color 0.3s ease;
                font-size: 14px;
            }

            .apvm-pagination-btn:hover:not(:disabled) {
                background-color: ${config.button.hoverBackgroundColor};
            }

            .apvm-pagination-btn.active {
                background-color: ${config.button.hoverBackgroundColor};
                font-weight: 600;
            }

            .apvm-pagination-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            .apvm-pagination-ellipsis {
                padding: 0 8px;
                color: #666;
            }

            .apvm-load-more-wrapper {
                text-align: center;
                margin-top: 30px;
                padding: 20px 0;
            }

            .apvm-load-more-btn {
                background-color: ${config.button.backgroundColor};
                color: ${config.button.color};
                border: none;
                border-radius: ${config.button.borderRadius};
                padding: ${config.button.padding};
                font-size: ${config.button.fontSize};
                cursor: pointer;
                transition: background-color 0.3s ease;
                margin-bottom: 10px;
            }

            .apvm-load-more-btn:hover {
                background-color: ${config.button.hoverBackgroundColor};
            }

            .apvm-load-more-counter {
                font-size: 14px;
                color: #666;
                margin: 0;
            }
        `;

        return css;
    };

    return (
        <div className="apvm-live-preview">
            <div className="apvm-live-preview__header">
                <h2>{__('Live Preview', 'advanced-post-views-manager')}</h2>
                <p className="description">
                    {__('Preview your design changes in real-time', 'advanced-post-views-manager')}
                    {' - '}
                    <strong>{config.global.layout === 'grid' ? __('Grid Layout', 'advanced-post-views-manager') :
                            config.global.layout === 'list' ? __('List Layout', 'advanced-post-views-manager') :
                            __('Table Layout', 'advanced-post-views-manager')}</strong>
                </p>
            </div>
            <div className="apvm-live-preview__frame">
                <iframe
                    ref={iframeRef}
                    title={__('Design Preview', 'advanced-post-views-manager')}
                    style={{
                        width: '100%',
                        height: '600px',
                        border: '1px solid #ddd',
                        borderRadius: '4px'
                    }}
                />
            </div>
        </div>
    );
};

export default LivePreview;
