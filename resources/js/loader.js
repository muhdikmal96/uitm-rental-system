// Global Fullscreen Blur Loading System & Button Spinners

let loaderElement = null;
let loaderBar = null;
let loaderTitle = null;
let loaderSubtitle = null;
let loaderTimer = null;
let safetyTimer = null;
let loaderProgress = 0;

function ensureLoader() {
    loaderElement = document.getElementById('global-page-loader');

    if (!loaderElement) {
        loaderElement = document.createElement('div');
        loaderElement.id = 'global-page-loader';
        loaderElement.setAttribute('aria-hidden', 'true');
        loaderElement.innerHTML = `
            <div class="global-loader-progress-bar" id="global-loader-progress-bar"></div>
            <div class="global-loader-card">
                <div class="global-loader-spinner-wrap">
                    <div class="global-loader-ring"></div>
                    <div class="global-loader-core"></div>
                </div>
                <div class="global-loader-text">
                    <div class="global-loader-title" id="global-loader-title">Loading...</div>
                    <div class="global-loader-subtitle" id="global-loader-subtitle">Please wait a moment</div>
                </div>
            </div>
        `;
        document.body.appendChild(loaderElement);
    }

    loaderBar = document.getElementById('global-loader-progress-bar');
    loaderTitle = document.getElementById('global-loader-title');
    loaderSubtitle = document.getElementById('global-loader-subtitle');
}

export function showLoader(title = 'Loading...', subtitle = 'Please wait a moment') {
    ensureLoader();
    if (!loaderElement) return;

    if (loaderTitle) loaderTitle.textContent = title;
    if (loaderSubtitle) loaderSubtitle.textContent = subtitle;

    loaderElement.classList.add('active');

    // Progress bar simulation (stays active dynamically until next page loads or hideLoader() is called)
    if (loaderBar) {
        clearInterval(loaderTimer);
        loaderProgress = 20;
        loaderBar.style.width = '20%';

        loaderTimer = setInterval(() => {
            if (loaderProgress < 90) {
                loaderProgress += (90 - loaderProgress) * 0.08;
                loaderBar.style.width = `${Math.min(loaderProgress, 90)}%`;
            }
        }, 250);
    }

    clearTimeout(safetyTimer);
}

export function hideLoader() {
    if (!loaderElement) {
        loaderElement = document.getElementById('global-page-loader');
    }
    if (!loaderElement) return;

    clearInterval(loaderTimer);
    clearTimeout(safetyTimer);

    if (loaderBar) {
        loaderBar.style.width = '100%';
    }

    loaderElement.classList.remove('active');

    setTimeout(() => {
        if (loaderBar) {
            loaderBar.style.width = '0%';
            loaderProgress = 0;
        }
    }, 300);
}

// Window globals for programmatic triggers
if (typeof window !== 'undefined') {
    window.showGlobalLoader = showLoader;
    window.hideGlobalLoader = hideLoader;
}

// Attach event listeners
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        ensureLoader();
        hideLoader();

        // 1. Intercept internal navigation link clicks
        document.addEventListener('click', (e) => {
            if (e.defaultPrevented) return;
            const link = e.target.closest('a');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href) return;

            // Ignore anchor fragments, scripts, mailto, tel
            if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
            // Ignore target blank, downloads, or keyboard modifiers
            if (link.target === '_blank' || link.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            if (link.hasAttribute('data-no-loader')) return;

            try {
                const targetUrl = new URL(link.href, window.location.origin);
                // Check if target is same origin and a different location
                if (targetUrl.origin === window.location.origin) {
                    const currentPath = window.location.pathname + window.location.search;
                    const nextPath = targetUrl.pathname + targetUrl.search;
                    if (currentPath !== nextPath) {
                        showLoader('Loading page...', 'Please wait a moment');
                    }
                }
            } catch (_) {}
        });

        // 2. Intercept form submit buttons for inline button spinner & full blur feedback
        document.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (form.hasAttribute('data-no-loader')) return;

            // Check HTML5 validity
            if (form.checkValidity && !form.checkValidity()) {
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            const loadingText = submitBtn ? (submitBtn.getAttribute('data-loading-text') || 'Processing...') : 'Processing...';

            if (submitBtn && !submitBtn.hasAttribute('data-no-loader')) {
                setTimeout(() => {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-80', 'cursor-not-allowed');

                    submitBtn.innerHTML = `
                        <span class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>${loadingText}</span>
                        </span>
                    `;
                }, 10);
            }

            // Show central blurred loading overlay for form submission
            showLoader(loadingText, 'Saving your changes...');
        });

        // 3. Initialize automatic fade-out for all flash alert messages
        initAutoDismissFlashAlerts();
    });

    // Handle bfcache or back/forward history navigation
    window.addEventListener('pageshow', () => {
        hideLoader();
        initAutoDismissFlashAlerts();
    });

    // Allow Escape key to dismiss if stuck
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            hideLoader();
        }
    });
}

// Auto-dismiss all flash alert banners after 4 seconds with a slow, smooth fade-out
export function initAutoDismissFlashAlerts() {
    const alerts = document.querySelectorAll('.flash-alert, [data-flash-alert], .border-l-4.bg-emerald-50, .border-l-4.bg-rose-50');
    alerts.forEach((alert) => {
        if (alert.dataset.dismissInitialized) return;
        alert.dataset.dismissInitialized = 'true';

        // Set base transition styling for silky smooth slow fade-out & collapse
        alert.style.transition = 'opacity 1s cubic-bezier(0.4, 0, 0.2, 1), transform 1s cubic-bezier(0.4, 0, 0.2, 1), max-height 0.8s cubic-bezier(0.4, 0, 0.2, 1), margin 0.8s cubic-bezier(0.4, 0, 0.2, 1), padding 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
        alert.style.overflow = 'hidden';
        alert.style.maxHeight = `${alert.scrollHeight + 30}px`;

        let timer = null;

        const startDismissTimer = () => {
            timer = setTimeout(() => {
                // Fade out and gently slide up
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-6px)';

                // Smoothly collapse height and margins so layout glides up gently
                setTimeout(() => {
                    alert.style.maxHeight = '0px';
                    alert.style.marginTop = '0px';
                    alert.style.marginBottom = '0px';
                    alert.style.paddingTop = '0px';
                    alert.style.paddingBottom = '0px';
                    alert.style.borderWidth = '0px';

                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 800);
                }, 350);
            }, 4000);
        };

        // Pause timer on hover if user is actively reading
        alert.addEventListener('mouseenter', () => {
            clearTimeout(timer);
        });
        alert.addEventListener('mouseleave', () => {
            startDismissTimer();
        });

        startDismissTimer();
    });
}
