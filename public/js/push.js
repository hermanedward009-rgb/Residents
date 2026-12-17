function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);
    const output = new Uint8Array(raw.length);
    for (let i = 0; i < raw.length; ++i) {
        output[i] = raw.charCodeAt(i);
    }
    return output;
}

async function registerPortalPush({ askPermission = true } = {}) {
    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
        return { ok: false, reason: 'unsupported' };
    }

    if (Notification.permission !== 'granted') {
        if (!askPermission) {
            return { ok: false, reason: 'not-granted' };
        }
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            return { ok: false, reason: 'denied' };
        }
    }

    let reg = await navigator.serviceWorker.getRegistration('/');
    if (!reg) {
        reg = await navigator.serviceWorker.register('/sw.js');
    }
    await navigator.serviceWorker.ready;
    reg = (await navigator.serviceWorker.getRegistration('/')) || reg;
    const keyRes = await fetch('/push/vapid-public-key', {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
    });
    const { publicKey } = await keyRes.json();
    if (!publicKey) {
        return { ok: false, reason: 'no-vapid' };
    }

    let subscription = await reg.pushManager.getSubscription();
    if (!subscription) {
        subscription = await reg.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: urlBase64ToUint8Array(publicKey),
        });
    }

    const subJson = subscription.toJSON();
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const saveRes = await fetch('/push/subscribe', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            endpoint: subJson.endpoint,
            keys: subJson.keys,
            contentEncoding: 'aesgcm',
        }),
    });

    if (!saveRes.ok) {
        return { ok: false, reason: 'save-failed' };
    }

    localStorage.setItem('blockl_push_enabled', '1');
    localStorage.setItem('blockl_push_prompt_done', '1');
    return { ok: true };
}

async function syncPushSubscription() {
    if (!('Notification' in window) || Notification.permission !== 'granted') {
        return;
    }
    await registerPortalPush({ askPermission: false });
}

window.enableBlockLPush = () => registerPortalPush({ askPermission: true });
window.trySilentPushSync = syncPushSubscription;

document.addEventListener('DOMContentLoaded', () => {
    syncPushSubscription();
});

document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        syncPushSubscription();
    }
});