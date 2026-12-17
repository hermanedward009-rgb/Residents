<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — BLOCK L RESIDENTS PORTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/portal.css?v=23" rel="stylesheet">
    <meta name="theme-color" content="#0f2744">
    @include('partials.pwa-head')
    @stack('styles')
</head>
@php
    $decemberSeason = now()->month === 12;
    $user = auth()->user()?->loadMissing('avatar');
    $unread = $user ? $user->unreadNotifications()->count() : 0;
@endphp
<body class="portal-app{{ $decemberSeason ? ' portal-december' : '' }}"
    data-notif-feed="{{ route('notifications.feed') }}"
>
@include('partials.december-decorations')

<aside class="portal-sidebar p-3{{ $decemberSeason ? ' portal-december-glow' : '' }}" id="portalSidebar">
    <div class="sidebar-brand text-white mb-4 position-relative">
        <div class="d-flex align-items-center gap-3">
            <div class="sidebar-brand-icon">
                @if($decemberSeason)
                    <span class="sidebar-season-emoji" aria-hidden="true">🎅</span>
                @else
                    <i class="bi bi-buildings fs-5"></i>
                @endif
            </div>
            <div>
                <span class="brand-title d-block text-white">BLOCK L</span>
                <small class="text-white-50">
                    Residents Portal
                    @if($decemberSeason)
                        <span class="portal-season-greet"> · Merry Christmas</span>
                    @endif
                </small>
            </div>
        </div>
    </div>
    <nav class="nav flex-column position-relative">
        <div class="nav-section-label">Main menu</div>
        @if($user?->isAdmin())
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin</a>
        @endif
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}"><i class="bi bi-person-circle me-2"></i>Profile</a>
        <a class="nav-link {{ request()->routeIs('electricity.*') ? 'active' : '' }}" href="{{ route('electricity.index') }}"><i class="bi bi-lightning-charge me-2"></i>Electricity</a>
        <a class="nav-link {{ request()->routeIs('internet.*') ? 'active' : '' }}" href="{{ route('internet.index') }}"><i class="bi bi-wifi me-2"></i>Internet</a>
        <a class="nav-link {{ request()->routeIs('cleaning.index') ? 'active' : '' }}" href="{{ route('cleaning.index') }}"><i class="bi bi-droplet me-2"></i>Toilet schedule</a>
        <a class="nav-link {{ request()->routeIs('residents.*') || request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.index') }}"><i class="bi bi-chat-dots me-2"></i>Residents & chat</a>
        <a class="nav-link {{ request()->routeIs('advice.*') ? 'active' : '' }}" href="{{ route('advice.index') }}"><i class="bi bi-chat-heart me-2"></i>Advice</a>
        <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}"><i class="bi bi-megaphone me-2"></i>Announcements</a>
        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</a>
        @if($user?->isAdmin())
            <div class="nav-section-label">Administration</div>
            <a class="nav-link" href="{{ route('admin.registrations') }}"><i class="bi bi-people me-2"></i>Residents</a>
            <a class="nav-link" href="{{ route('admin.electricity') }}"><i class="bi bi-check2-square me-2"></i>Verify electricity</a>
            <a class="nav-link" href="{{ route('admin.internet') }}"><i class="bi bi-wifi me-2"></i>Verify internet</a>
            <a class="nav-link {{ request()->routeIs('admin.cleaning') && !request()->routeIs('admin.cleaning.toilets*') ? 'active' : '' }}" href="{{ route('admin.cleaning') }}"><i class="bi bi-calendar-check me-2"></i>Room schedules</a>
            <a class="nav-link {{ request()->routeIs('admin.cleaning.toilets*') ? 'active' : '' }}" href="{{ route('admin.cleaning.toilets') }}"><i class="bi bi-droplet-fill me-2"></i>Manage toilet rota</a>
            <a class="nav-link" href="{{ route('admin.reports') }}"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</a>
        @endif
    </nav>
    <div class="sidebar-logout p-3 pt-2">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
        </form>
    </div>
</aside>

<div class="portal-main">
    <header class="portal-header px-3 px-lg-4 py-3 sticky-top position-relative">
        @if($decemberSeason)
            <div class="portal-header-garland" aria-hidden="true"></div>
            <div class="portal-header-lights" aria-hidden="true">
                @for($bulb = 0; $bulb < 16; $bulb++)
                    <span class="portal-light-bulb portal-light-bulb--{{ $bulb % 4 }}"></span>
                @endfor
            </div>
        @endif
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link d-lg-none p-0" type="button" onclick="document.getElementById('portalSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-3" style="color: var(--navy)"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 page-title page-title-gradient">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="small text-muted mb-0">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button type="button" class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex" id="btnEnablePush">
                    <i class="bi bi-bell-fill"></i> Alerts
                </button>
                <a href="{{ route('profile.show') }}" class="d-flex d-lg-none align-items-center text-decoration-none" title="Your profile">
                    <img src="{{ $user?->avatarUrl() }}" alt="" class="avatar avatar-header-mobile" width="40" height="40">
                </a>
                <a href="{{ route('notifications.index') }}" class="btn-icon-round position-relative text-decoration-none">
                    <i class="bi bi-bell"></i>
                    <span id="notifCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge {{ $unread ? '' : 'd-none' }}">{{ $unread }}</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-none d-md-block">
                    @csrf
                    <button type="submit" class="btn btn-logout"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </form>
                <div class="d-none d-lg-flex align-items-center gap-2 ms-1">
                    <img src="{{ $user?->avatarUrl() }}" alt="" class="avatar">
                    <div class="small">
                        <div class="resident-name">{{ $user?->displayName() }}</div>
                        <div class="resident-meta">{{ $user?->roomLabel() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @include('partials.admin-scroll-nav')

    <main class="p-3 p-lg-4 portal-content">
        @include('partials.pwa-install-panel')
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger shadow-sm">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<nav class="mobile-bottom-nav">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid"></i>Home</a>
    <a href="{{ route('electricity.index') }}" class="{{ request()->routeIs('electricity.*') ? 'active' : '' }}"><i class="bi bi-lightning-charge"></i>Power</a>
    <a href="{{ route('chat.index') }}" class="{{ request()->routeIs('chat.*') ? 'active' : '' }}"><i class="bi bi-chat-dots"></i>Chat</a>
    <a href="{{ route('advice.index') }}" class="{{ request()->routeIs('advice.*') ? 'active' : '' }}"><i class="bi bi-chat-heart"></i>Advice</a>
    <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="bi bi-person"></i>Me</a>
    <form action="{{ route('logout') }}" method="POST" class="flex-fill d-flex">
        @csrf
        <button type="submit" class="mobile-nav-logout w-100"><i class="bi bi-box-arrow-right"></i>Logout</button>
    </form>
</nav>

<div class="modal fade" id="pushPromptModal" tabindex="-1" aria-labelledby="pushPromptLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content portal-push-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="pushPromptLabel"><i class="bi bi-megaphone me-2 text-success"></i>Stay in the loop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="text-muted mb-0">Turn on alerts to get <strong>phone notifications</strong> (lock screen &amp; notification shade) when you’re away, plus in-app pop-ups while signed in.</p>
            </div>
            <div class="modal-footer border-0 flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="pushPromptLater">Not now</button>
                <button type="button" class="btn btn-navy" id="pushPromptEnable"><i class="bi bi-bell-fill me-1"></i>Enable alerts</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/pwa-install.js?v=3" defer></script>
<script src="/js/push.js?v=3"></script>
<script src="/js/live-alerts.js?v=3"></script>
<script>
    const BLOCKL_PUSH_DONE_KEY = 'blockl_push_prompt_done';

    function markPushPromptDone() {
        localStorage.setItem(BLOCKL_PUSH_DONE_KEY, '1');
    }

    document.getElementById('btnEnablePush')?.addEventListener('click', async () => {
        const result = await window.enableBlockLPush?.();
        if (result?.ok) {
            markPushPromptDone();
        } else if (result?.reason === 'denied') {
            markPushPromptDone();
            alert('Notifications are blocked in your browser settings. Allow them for this site to receive alerts.');
        }
    });

    (function () {
        const modalEl = document.getElementById('pushPromptModal');
        if (!modalEl || !('Notification' in window)) {
            return;
        }

        if (Notification.permission === 'granted') {
            localStorage.setItem('blockl_push_enabled', '1');
            markPushPromptDone();
            window.trySilentPushSync?.();
            return;
        }

        if (localStorage.getItem('blockl_push_prompt_skip') === '1') {
            markPushPromptDone();
        }

        if (Notification.permission === 'denied' || localStorage.getItem(BLOCKL_PUSH_DONE_KEY) === '1') {
            return;
        }

        const modal = new bootstrap.Modal(modalEl);
        modal.show();
        document.getElementById('pushPromptEnable')?.addEventListener('click', async () => {
            const result = await window.enableBlockLPush?.();
            modal.hide();
            if (result?.ok) {
                markPushPromptDone();
            } else if (result?.reason === 'denied') {
                markPushPromptDone();
            }
        });
        document.getElementById('pushPromptLater')?.addEventListener('click', () => {
            markPushPromptDone();
        });
    })();
</script>
@stack('scripts')
</body>
</html>