(() => {
    const INSTALL_HIDE_KEY = 'blockl_pwa_install_dismissed';
    let deferredPrompt = null;

    const isIos = () => /iphone|ipad|ipod/i.test(navigator.userAgent);
    const isStandalone = () =>
        window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const isAndroid = () => /Android/i.test(navigator.userAgent);
    const isSamsungBrowser = () => /SamsungBrowser/i.test(navigator.userAgent);
    const isChromiumInstallable = () => {
        const ua = navigator.userAgent;
        const chromium = /Chrome|CriOS|Edg\//i.test(ua) && !/OPR\//i.test(ua);
        const mobileAndroid = isAndroid();

        return chromium || mobileAndroid;
    };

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
        setVisible(q('pwaIosInstructions'), false);
        setVisible(q('pwaDesktopInstructions'), false);
        setVisible(q('pwaAndroidPlayProtect'), false);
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

                if (button.matches('[data-pwa-install-ios]')) {
                    const iosPanel = q('pwaIosInstructions');
                    if (iosPanel) {
                        iosPanel.classList.remove('d-none');
                        iosPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }

                    return;
                }

                if (button.matches('[data-pwa-install-android]') && isAndroid()) {
                    const androidPanel = q('pwaAndroidPlayProtect');
                    if (androidPanel) {
                        androidPanel.classList.remove('d-none');
                        androidPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }

                if (button.matches('[data-pwa-install-desktop]')) {
                    const desktopPanel = q('pwaDesktopInstructions');
                    if (desktopPanel) {
                        desktopPanel.classList.remove('d-none');
                        desktopPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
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
        const showDesktopHelp = !iosMode && !androidReady && isChromiumInstallable();

        document.querySelectorAll('[data-pwa-install-android]').forEach((el) => setVisible(el, androidReady));
        document.querySelectorAll('[data-pwa-install-ios]').forEach((el) => setVisible(el, iosMode));
        document.querySelectorAll('[data-pwa-install-desktop]').forEach((el) => setVisible(el, showDesktopHelp));
        document.querySelectorAll('[data-pwa-install-root]').forEach((root) => root.classList.remove('d-none'));

        if (isAndroid() && !isStandalone()) {
            setVisible(q('pwaAndroidPlayProtect'), true);
            if (isSamsungBrowser()) {
                setVisible(q('pwaAndroidPlayProtect'), true);
            }
        }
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
    });
})();