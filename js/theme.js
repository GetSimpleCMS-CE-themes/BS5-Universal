/* BS5 Universal - theme for GetSimple CMS CE
   Light/dark switch, header shadow, back-to-top button. */
(function () {
    'use strict';

    var root = document.documentElement;
    var STORAGE_KEY = 'bs5-color-mode';
    var media = window.matchMedia('(prefers-color-scheme: dark)');

    var ICONS = {
        moon: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        sun: '<path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>'
    };

    function iconSvg(kind) {
        return '<svg class="bs5-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
            + ' stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
            + ICONS[kind] + '</svg>';
    }

    function mode() {
        return root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
    }

    function syncButtons() {
        var dark = mode() === 'dark';
        document.querySelectorAll('[data-bs5-mode-toggle]').forEach(function (button) {
            var icon = button.querySelector('[data-mode-icon]');
            if (icon) {
                icon.innerHTML = iconSvg(dark ? 'sun' : 'moon');
            }
            var label = dark ? button.getAttribute('data-label-light') : button.getAttribute('data-label-dark');
            if (label) {
                button.setAttribute('aria-label', label);
                button.setAttribute('title', label);
                button.setAttribute('aria-pressed', dark ? 'true' : 'false');
            }
        });
    }

    function applyMode(next) {
        root.setAttribute('data-bs-theme', next);
        var meta = document.querySelector('meta[name="theme-color"]');
        if (meta) {
            meta.setAttribute('content', next === 'dark' ? '#0f1116' : '#ffffff');
        }
        syncButtons();
    }

    document.addEventListener('click', function (event) {
        var toggle = event.target.closest('[data-bs5-mode-toggle]');
        if (!toggle) {
            return;
        }
        var next = mode() === 'dark' ? 'light' : 'dark';
        try {
            localStorage.setItem(STORAGE_KEY, next);
        } catch (e) {}
        applyMode(next);
    });

    media.addEventListener('change', function (event) {
        var saved = null;
        try {
            saved = localStorage.getItem(STORAGE_KEY);
        } catch (e) {}
        if (saved !== 'dark' && saved !== 'light') {
            applyMode(event.matches ? 'dark' : 'light');
        }
    });

    syncButtons();

    /* Header shadow after scrolling */
    var header = document.querySelector('[data-bs5-header]');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Back to top button */
    var topButton = document.querySelector('[data-bs5-top]');
    if (topButton) {
        var toggleTop = function () {
            topButton.classList.toggle('is-visible', window.scrollY > 480);
        };
        toggleTop();
        window.addEventListener('scroll', toggleTop, { passive: true });
        topButton.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* Close the drawer after a link is clicked */
    document.querySelectorAll('.offcanvas .navbar-nav a[href]:not([href="#"])').forEach(function (link) {
        link.addEventListener('click', function () {
            var drawer = link.closest('.offcanvas');
            if (drawer && window.bootstrap && window.bootstrap.Offcanvas) {
                var instance = window.bootstrap.Offcanvas.getInstance(drawer);
                if (instance) {
                    instance.hide();
                }
            }
        });
    });

})();
