/**
 * Design Builder - Entry Point
 *
 * @package APVM
 * @subpackage Design_Builder
 * @since 0.6.0
 */

import { render } from '@wordpress/element';
import DesignBuilder from './components/DesignBuilder';
import './style.scss';

// Initialize Design Builder when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('apvm-design-builder-root');

    if (container) {
        render(<DesignBuilder />, container);
    }
});
