@if($decemberSeason ?? false)
    <div class="christmas-countdown card card-portal mb-4 border-0" id="christmasCountdown">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="christmas-countdown__tree" aria-hidden="true">🎄</div>
                <div>
                    <div class="fw-bold mb-0">Christmas countdown</div>
                    <p class="small text-muted mb-0">Block L wishes you a merry Christmas</p>
                </div>
            </div>
            <div class="christmas-countdown__digits d-flex flex-wrap gap-2" role="timer" aria-live="polite">
                <div class="christmas-countdown__unit"><span data-christmas-days>--</span><small>days</small></div>
                <div class="christmas-countdown__unit"><span data-christmas-hours>--</span><small>hrs</small></div>
                <div class="christmas-countdown__unit"><span data-christmas-mins>--</span><small>min</small></div>
                <div class="christmas-countdown__unit"><span data-christmas-secs>--</span><small>sec</small></div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    (() => {
        const root = document.getElementById('christmasCountdown');
        if (!root) {
            return;
        }
        const pad = (n) => String(n).padStart(2, '0');
        const year = new Date().getFullYear();
        const target = new Date(year, 11, 25, 0, 0, 0);
        const tick = () => {
            const now = new Date();
            let diff = target - now;
            if (diff < 0) {
                diff = new Date(year + 1, 11, 25, 0, 0, 0) - now;
            }
            const totalSec = Math.floor(diff / 1000);
            const days = Math.floor(totalSec / 86400);
            const hours = Math.floor((totalSec % 86400) / 3600);
            const mins = Math.floor((totalSec % 3600) / 60);
            const secs = totalSec % 60;
            const daysEl = root.querySelector('[data-christmas-days]');
            const hoursEl = root.querySelector('[data-christmas-hours]');
            const minsEl = root.querySelector('[data-christmas-mins]');
            const secsEl = root.querySelector('[data-christmas-secs]');
            if (daysEl) {
                daysEl.textContent = days;
            }
            if (hoursEl) {
                hoursEl.textContent = pad(hours);
            }
            if (minsEl) {
                minsEl.textContent = pad(mins);
            }
            if (secsEl) {
                secsEl.textContent = pad(secs);
            }
        };
        tick();
        setInterval(tick, 1000);
    })();
    </script>
    @endpush
@endif