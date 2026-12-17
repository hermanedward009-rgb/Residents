<div class="pwa-install-card mb-3 d-none" data-pwa-install-root id="pwaInstallCard">
    <div class="d-flex flex-wrap align-items-start gap-3">
        <div class="pwa-install-icon flex-shrink-0">
            <img src="{{ asset('icons/icon-192.png') }}" width="48" height="48" alt="">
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
                <button type="button" class="btn btn-link btn-sm text-muted" data-pwa-install-dismiss>Not now</button>
            </div>
        </div>
    </div>
</div>

<div class="card card-portal mb-3 d-none" id="pwaIosInstructions" data-pwa-install-ios>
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