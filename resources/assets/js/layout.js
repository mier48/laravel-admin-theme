/**
 * Layout configuration
 */

(function() {
    'use strict';

    // Set default layout attributes
    if (document.body) {
        document.body.setAttribute('data-layout', 'vertical');
        document.body.setAttribute('data-topbar', 'light');
        document.body.setAttribute('data-sidebar', 'dark');
        document.body.setAttribute('data-sidebar-size', 'lg');
    }

    // Feather Icons (if using)
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

})();
