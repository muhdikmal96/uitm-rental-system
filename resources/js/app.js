import './bootstrap';
import './loader';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Global auto-dismiss for static flash alerts after 3 seconds + micro-animations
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

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. KPI Count-Up Animation ([data-count-up])
    document.querySelectorAll('[data-count-up]').forEach((el) => {
        const rawTarget = parseFloat(el.getAttribute('data-count-up'));
        if (Number.isNaN(rawTarget)) return;

        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';
        const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);

        const formatVal = (val) => {
            const fixed = decimals > 0 ? val.toFixed(decimals) : Math.round(val).toString();
            const parts = fixed.split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return `${prefix}${parts.join('.')}${suffix}`;
        };

        if (prefersReducedMotion || rawTarget === 0) {
            el.textContent = formatVal(rawTarget);
            return;
        }

        const duration = parseInt(el.getAttribute('data-count-duration') || '1800', 10);
        const startTime = performance.now();
        el.textContent = formatVal(0);

        const tick = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 2.2);
            el.textContent = formatVal(rawTarget * eased);
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = formatVal(rawTarget);
            }
        };

        requestAnimationFrame(tick);
    });

    // 2. Smooth Progress / Compatibility Bar Fill ([data-animate-width])
    document.querySelectorAll('[data-animate-width]').forEach((bar) => {
        const targetWidth = bar.getAttribute('data-animate-width');
        if (!targetWidth) return;

        if (prefersReducedMotion) {
            bar.style.width = targetWidth;
            return;
        }

        bar.style.width = '0%';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                bar.style.width = targetWidth;
            });
        });
    });
});
