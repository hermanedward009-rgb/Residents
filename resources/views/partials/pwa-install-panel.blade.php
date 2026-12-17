<div class="pwa-install-card mb-3" data-pwa-install-root id="pwaInstallCard">
    <div class="d-flex flex-wrap align-items-start gap-3">
        <div class="pwa-install-icon flex-shrink-0">
            <img src="{{ asset('images/icon-192.png') }}" width="48" height="48" alt="">
        </div>
        <div class="flex-grow-1">
            <div class="fw-bold mb-1">Install Block L Residents</div>
            <p class="small text-muted mb-2 mb-md-0">
                Add the portal to your home screen for quick access — works like an app, no app store required.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <button type="button" class="btn btn-navy btn-sm d-none" data-pwa-install-btn data-pwa-install-android>
                    <i class="bi bi-download me-1"></i> Install app
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm d-none" data-pwa-install-btn data-pwa-install-ios>
                    <i class="bi bi-phone me-1"></i> How to install on iPhone/iPad
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm d-none" data-pwa-install-btn data-pwa-install-desktop>
                    <i class="bi bi-window-plus me-1"></i> Install on this device
                </button>
                <button type="button" class="btn btn-link btn-sm text-muted" data-pwa-install-dismiss>Not now</button>
            </div>
        </div>
    </div>
</div>

<div class="card card-portal mb-3 d-none" id="pwaAndroidPlayProtect">
    <div class="card-body">
        <h2 class="h6 fw-bold mb-2"><i class="bi bi-shield-check me-1"></i> Android: avoid “Unsafe app blocked”</h2>
        <p class="small text-muted">This is a safe website app (PWA), not a Play Store download. Google sometimes blocks outdated install wrappers — use Chrome:</p>
        <ol class="small mb-2 ps-3">
            <li class="mb-1">Open <strong>Google Chrome</strong> (not Samsung Internet or in-app browsers).</li>
            <li class="mb-1">Go to this site, tap <strong>⋮</strong> → <strong>Install app</strong> or <strong>Add to Home screen</strong>.</li>
            <li class="mb-1">If Play Protect appears, tap <strong>More details</strong> → <strong>Install anyway</strong> (the Block L site itself is secure).</li>
        </ol>
        <p class="small mb-0 text-muted">Shortcut only: menu → <strong>Add to Home screen</strong> also works and skips Play Protect checks.</p>
    </div>
</div>

<div class="card card-portal mb-3 d-none" id="pwaDesktopInstructions">
    <div class="card-body">
        <h2 class="h6 fw-bold mb-2"><i class="bi bi-pc-display me-1"></i> Install on Chrome, Edge, or Android browser</h2>
        <ol class="small mb-0 ps-3">
            <li class="mb-1">Use <strong>Google Chrome</strong> on Android (recommended). Edge works on desktop.</li>
            <li class="mb-1">Open the browser <strong>menu</strong> <i class="bi bi-three-dots-vertical"></i> (top right on desktop, or ⋮ on Android).</li>
            <li class="mb-1">Choose <strong>Install Block L Residents</strong> or <strong>Add to Home screen</strong>.</li>
            <li>Confirm install. If you do not see that option, refresh this page, stay on it for a few seconds, then check the menu again.</li>
        </ol>
    </div>
</div>

<div class="card card-portal mb-3 d-none" id="pwaIosInstructions">
    <div class="card-body">
        <h2 class="h6 fw-bold mb-2"><i class="bi bi-apple me-1"></i> Install on iPhone or iPad (Safari)</h2>
        <ol class="small mb-0 ps-3">
            <li class="mb-1">Open this site in <strong>Safari</strong> (installation does not work from other browsers on iOS).</li>
            <li class="mb-1">Tap the <strong>Share</strong> button <i class="bi bi-box-arrow-up"></i> at the bottom of the screen.</li>
            <li class="mb-1">Scroll and choose <strong>Add to Home Screen</strong>.</li>
            <li>Tap <strong>Add</strong>. Open Block L from your home screen to use standalone mode.</li>
        </ol>
    </div>
</div>