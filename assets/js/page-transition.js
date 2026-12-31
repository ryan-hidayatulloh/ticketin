/* ==========================================================================
   TICKETIN — Premium Cinematic Page Transition Controller
   Coordinates View Transitions API vs CSS/JS Fallback (never both),
   Staggered Content Reveal, Animated Navigation, and bfcache safety.
   ========================================================================== */
(() => {
    'use strict';

    const STORAGE_KEY = 'ticketin_nav_transition';
    const EXIT_DURATION = 250;
    const ENTER_CLEANUP_DELAY = 480;

    const root = document.documentElement;
    const prefersReducedMotion =
        typeof window.matchMedia === 'function' &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Detect cross-document View Transitions API support (pageswap + CSS support)
    const supportsCrossDocVT =
        !prefersReducedMotion &&
        'onpageswap' in window &&
        typeof CSS !== 'undefined' &&
        typeof CSS.supports === 'function' &&
        CSS.supports('view-transition-name', 'root');

    // Clear pre-enter immediately if reduced motion or native VT handles it
    if (prefersReducedMotion || supportsCrossDocVT) {
        root.classList.remove('tt-pre-enter', 'tt-entering', 'tt-leaving');
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}
        if (prefersReducedMotion) return;
    }

    // Create subtle gradient overlay element once
    let overlay = null;
    function getOverlay() {
        if (overlay && document.body.contains(overlay)) return overlay;
        overlay = document.createElement('div');
        overlay.className = 'ticketin-transition-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        document.body.appendChild(overlay);
        return overlay;
    }

    function hideOverlay() {
        if (overlay) overlay.classList.remove('is-active');
        root.classList.remove('tt-leaving');
    }

    // 1. Enter animation (fallback only when native cross-doc VT is unavailable)
    function runEnterAnimation() {
        if (supportsCrossDocVT) return;

        let fromTransition = false;
        try {
            fromTransition = sessionStorage.getItem(STORAGE_KEY) === '1';
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}

        const ov = getOverlay();
        if (fromTransition) {
            ov.classList.add('is-active');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => ov.classList.remove('is-active'));
            });
        }

        root.classList.remove('tt-pre-enter');
        root.classList.add('tt-entering');

        window.setTimeout(() => {
            root.classList.remove('tt-entering');
        }, ENTER_CLEANUP_DELAY);
    }

    // 2. Staggered Content Reveal
    function runStaggerReveal() {
        const selectors = [
            '.hero-tag',
            '.hero h1',
            '.hero-desc',
            '.hero-actions',
            '.hero-visual',
            '.stats',
            '.events-header',
            '.event-card',
            '.about-box',
            '.header',
            '.cards .card',
            '.menu-grid a',
            '.table-container',
            '.table-wrapper',
            '.container',
            '.form-box',
            '.card',
            '.box'
        ];

        const seen = new Set();
        const targets = [];

        selectors.forEach((sel) => {
            document.querySelectorAll(sel).forEach((el) => {
                if (!seen.has(el) && !el.classList.contains('reveal')) {
                    seen.add(el);
                    targets.push(el);
                }
            });
        });

        targets.forEach((el, idx) => {
            const delay = Math.min(idx * 55, 360);
            el.style.setProperty('--tt-delay', `${delay}ms`);
            el.classList.add('tt-stagger-item');
        });
    }

    // 3. Animated Navigation active state
    function markActiveNav() {
        const navLinks = document.querySelectorAll('.navbar .nav-links a:not(.nav-button)');
        if (!navLinks.length) return;

        const currentPath = window.location.pathname.replace(/\/+$/, '');
        navLinks.forEach((link) => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#')) return;
            try {
                const url = new URL(href, window.location.href);
                const linkPath = url.pathname.replace(/\/+$/, '');
                if (linkPath === currentPath) {
                    link.classList.add('tt-nav-active');
                }
            } catch (_) {}
        });
    }

    // 4. Intercept same-origin link clicks for fallback exit transition
    function shouldInterceptLink(link, event) {
        if (supportsCrossDocVT) return false;
        if (event.defaultPrevented) return false;
        if (event.button !== 0) return false;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
        if (link.hasAttribute('download')) return false;
        if (link.hasAttribute('data-no-transition')) return false;

        const target = link.getAttribute('target');
        if (target && target !== '_self') return false;

        const rawHref = link.getAttribute('href');
        if (!rawHref || rawHref.startsWith('#')) return false;
        if (/^(mailto:|tel:|javascript:)/i.test(rawHref)) return false;

        let url;
        try {
            url = new URL(rawHref, window.location.href);
        } catch (_) {
            return false;
        }

        if (url.origin !== window.location.origin) return false;

        // Same-page hash navigation should not trigger full-page transition
        if (
            url.pathname === window.location.pathname &&
            url.search === window.location.search &&
            url.hash
        ) {
            return false;
        }

        return url.href;
    }

    let isNavigating = false;
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link) return;

        const destUrl = shouldInterceptLink(link, event);
        if (!destUrl) return;

        event.preventDefault();
        if (isNavigating) return;
        isNavigating = true;

        try {
            sessionStorage.setItem(STORAGE_KEY, '1');
        } catch (_) {}

        const ov = getOverlay();
        ov.classList.add('is-active');
        root.classList.remove('tt-entering', 'tt-pre-enter');
        root.classList.add('tt-leaving');

        window.setTimeout(() => {
            window.location.href = destUrl;
        }, EXIT_DURATION);
    });

    // 5. Handle Back/Forward (bfcache) cleanly so no overlay/opacity gets stuck
    window.addEventListener('pageshow', (event) => {
        isNavigating = false;
        hideOverlay();
        root.classList.remove('tt-pre-enter');
        if (event.persisted && !supportsCrossDocVT) {
            root.classList.add('tt-entering');
            window.setTimeout(() => root.classList.remove('tt-entering'), ENTER_CLEANUP_DELAY);
        }
    });

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            runEnterAnimation();
            runStaggerReveal();
            markActiveNav();
        });
    } else {
        runEnterAnimation();
        runStaggerReveal();
        markActiveNav();
    }

    // Failsafe: never leave page hidden if anything interrupts
    window.setTimeout(() => {
        root.classList.remove('tt-pre-enter');
        hideOverlay();
    }, 800);
})();
