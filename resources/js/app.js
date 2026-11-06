import './bootstrap';
import './loader';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Global auto-dismiss for static flash alerts after 3 seconds
document.addEventListener('DOMContentLoaded', () => {
    const flashAlerts = document.querySelectorAll('.flash-alert');
    if (flashAlerts.length > 0) {
        setTimeout(() => {
            flashAlerts.forEach(alert => {
                alert.style.transition = 'opacity 0.4s ease-out, transform 0.4s ease-out, max-height 0.4s ease-out, margin 0.4s ease-out, padding 0.4s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-6px)';
                alert.style.maxHeight = '0';
                alert.style.margin = '0';
                alert.style.padding = '0';
                alert.style.overflow = 'hidden';
                setTimeout(() => alert.remove(), 450);
            });
        }, 3000);
    }
});
