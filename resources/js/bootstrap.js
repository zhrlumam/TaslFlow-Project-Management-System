import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Import Bootstrap CSS first
import 'bootstrap/dist/css/bootstrap.min.css';

// Import Bootstrap JavaScript Bundle
import { Dropdown, Modal, Toast, Popover, Tooltip } from 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Make Bootstrap components available globally
window.bootstrap = {
    Dropdown,
    Modal,
    Toast,
    Popover,
    Tooltip
};

// Initialize Bootstrap when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, Bootstrap components:', window.bootstrap);
});
