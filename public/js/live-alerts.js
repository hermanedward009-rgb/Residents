(function () {
    const feedUrl = document.body.dataset.notifFeed;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!feedUrl) {
        return;
    }

    const STORAGE_KEY = 'blockl_alert_seen';
    const POLL_MS = 15000;

    function readSeen() {
        try {
            return JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');
        } catch {
            return [];
        }
    }

    function writeSeen(ids) {
        const merged = [...new Set([...readSeen(), ...ids])].slice(-80);
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(merged));
    }

    function iconFor(type) {
        if (type === 'megaphone') {
            return 'bi-megaphone-fill';
        }
        if (type === 'shield') {
            return 'bi-shield-check';
        }
        return 'bi-bell-fill';
    }

    function ensureStack() {
        let stack = document.getElementById('portalAlertStack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'portalAlertStack';
            stack.className = 'portal-alert-stack';
            stack.setAttribute('aria-live', 'polite');
            document.body.appendChild(stack);
        }
        return stack;
    }

    function showToast(item) {
        const stack = ensureStack();
        const el = document.createElement('div');
        el.className = 'portal-alert-toast portal-alert-pop';
        el.innerHTML =
            '<div class="portal-alert-icon"><i class="bi ' +
            iconFor(item.icon) +
            '"></i></div>' +
            '<div class="portal-alert-body">' +
            '<strong class="portal-alert-title"></strong>' +
            '<p class="portal-alert-msg mb-0"></p>' +
            '</div>' +
            '<button type="button" class="btn-close btn-close-white ms-1" aria-label="Dismiss"></button>';

        el.querySelector('.portal-alert-title').textContent = item.title;
        el.querySelector('.portal-alert-msg').textContent = item.message;

        const open = () => {
            if (item.url) {
                window.location.href = item.url;
            }
        };

        el.addEventListener('click', (e) => {
            if (e.target.closest('.btn-close')) {
                return;
            }
            open();
        });

        el.querySelector('.btn-close').addEventListener('click', (e) => {
            e.stopPropagation();
            el.remove();
        });

        stack.prepend(el);

        if (typeof Notification !== 'undefined' && Notification.permission === 'granted') {
            try {
                new Notification(item.title, {
                    body: item.message,
                    tag: 'blockl-' + item.id,
                    icon: '/images/icon-192.png',
                    badge: '/images/icon-192.png',
                    renotify: true,
                    vibrate: [180, 90, 180],
                });
            } catch (e) {}
        }

        setTimeout(() => {
            el.classList.add('portal-alert-hide');
            setTimeout(() => el.remove(), 400);
        }, 12000);
    }

    async function refreshCount(count) {
        const el = document.getElementById('notifCount');
        if (!el) {
            return;
        }
        if (count > 0) {
            el.textContent = count;
            el.classList.remove('d-none');
        } else {
            el.classList.add('d-none');
        }
    }

    async function poll() {
        const since = document.body.dataset.notifSince || '';
        const url = since ? feedUrl + '?since=' + encodeURIComponent(since) : feedUrl;

        try {
            const res = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!res.ok) {
                return;
            }
            const data = await res.json();
            await refreshCount(data.count);

            const seen = readSeen();
            const fresh = (data.items || []).filter((item) => !seen.includes(item.id));
            if (fresh.length) {
                fresh.reverse().forEach(showToast);
                writeSeen(fresh.map((i) => i.id));
            }

            document.body.dataset.notifSince = new Date().toISOString();
        } catch (e) {}
    }

    document.body.dataset.notifSince = new Date().toISOString();
    poll();
    setInterval(poll, POLL_MS);

    window.portalLiveAlerts = { poll };
})();