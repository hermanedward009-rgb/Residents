(() => {
    const INSTALL_HIDE_KEY = 'blockl_pwa_install_dismissed';
    let deferredPrompt = null;

    const isIos = () => /iphone|ipad|ipod/i.test(navigator.userAgent);
    const isStandalone = () =>
        window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

    function q(id) {
        return document.getElementById(id);
    }

    function setVisible(el, visible) {
        if (!el) {
            return;
        }
        el.classList.toggle('d-none', !visible);
    }

    function hideInstallUi() {
        document.querySelectorAll('[data-pwa-install-root]').forEach((root) => root.classList.add('d-none'));
    }

    async function registerServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            return;
        }

        try {
            await navigator.serviceWorker.register('/sw.js', { scope: '/' });
        } catch (error) {
            console.warn('Service worker registration failed', error);
        }
    }

    function bindInstallButtons() {
        document.querySelectorAll('[data-pwa-install-btn]').forEach((button) => {
            button.addEventListener('click', async () => {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    await deferredPrompt.userChoice;
                    deferredPrompt = null;
                    hideInstallUi();
                    return;
                }

                const iosPanel = q('pwaIosInstructions');
                if (iosPanel && isIos()) {
                    iosPanel.classList.remove('d-none');
                    iosPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });

        document.querySelectorAll('[data-pwa-install-dismiss]').forEach((button) => {
            button.addEventListener('click', () => {
                localStorage.setItem(INSTALL_HIDE_KEY, '1');
                hideInstallUi();
            });
        });
    }

    function updateInstallVisibility() {
        if (isStandalone() || localStorage.getItem(INSTALL_HIDE_KEY) === '1') {
            hideInstallUi();
            return;
        }

        const androidReady = Boolean(deferredPrompt);
        const iosMode = isIos() && !isStandalone();

        document.querySelectorAll('[data-pwa-install-android]').forEach((el) => setVisible(el, androidReady));
        document.querySelectorAll('[data-pwa-install-ios]').forEach((el) => setVisible(el, iosMode && !androidReady));
        document.querySelectorAll('[data-pwa-install-root]').forEach((root) => {
            const show = androidReady || iosMode;
            root.classList.toggle('d-none', !show);
        });
    }

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
        updateInstallVisibility();
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        hideInstallUi();
    });

    document.addEventListener('DOMContentLoaded', () => {
        registerServiceWorker();
        bindInstallButtons();
        updateInstallVisibility();

        if (isIos() && !isStandalone()) {
            document.querySelectorAll('[data-pwa-install-ios]').forEach((el) => setVisible(el, true));
            document.querySelectorAll('[data-pwa-install-root]').forEach((root) => root.classList.remove('d-none'));
        }
    });
})();