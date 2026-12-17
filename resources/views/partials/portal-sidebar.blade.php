@php
    $dashboardHref = $user?->isAdmin() ? route('admin.dashboard') : route('dashboard');
    $dashboardActive = $user?->isAdmin()
        ? request()->routeIs('admin.dashboard')
        : request()->routeIs('dashboard');
    $documentsHref = $user?->isAdmin() ? route('admin.reports') : route('reports.index');
    $documentsActive = $user?->isAdmin()
        ? request()->routeIs('admin.reports*')
        : request()->routeIs('reports.*');
    $roleLabel = $user?->isAdmin() ? 'Administrator' : 'Resident';
@endphp

<div class="portal-sidebar-backdrop d-lg-none" id="portalSidebarBackdrop" hidden></div>

<aside class="portal-sidebar portal-sidebar--premium{{ $decemberSeason ? ' portal-december-glow' : '' }}" id="portalSidebar" aria-label="Main navigation">
    <div class="sidebar-premium-header">
        <div class="sidebar-premium-header__bg" aria-hidden="true"></div>
        <div class="sidebar-premium-header__top">
            <a href="{{ $dashboardHref }}" class="sidebar-premium-brand text-decoration-none">
                <img src="{{ asset('images/block-l-logo.jpg') }}" width="42" height="42" alt="" class="sidebar-premium-logo">
                <div class="sidebar-premium-brand__text">
                    <span class="sidebar-premium-brand__title">BLOCK L</span>
                    <span class="sidebar-premium-brand__sub">Residents Portal</span>
                </div>
            </a>
            <button type="button" class="sidebar-collapse-btn d-none d-lg-inline-flex" id="sidebarCollapseBtn" aria-label="Collapse sidebar" aria-expanded="true">
                <i class="bi bi-chevron-double-left"></i>
            </button>
            <button type="button" class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <a href="{{ route('profile.show') }}" class="sidebar-profile-card text-decoration-none">
        <span class="sidebar-profile-avatar-wrap">
            <img src="{{ $user?->avatarUrl() }}" alt="" class="sidebar-profile-avatar" width="48" height="48">
            <span class="sidebar-profile-status" aria-hidden="true"></span>
        </span>
        <span class="sidebar-profile-meta">
            <span class="sidebar-profile-name">{{ $user?->displayName() }}</span>
            <span class="sidebar-profile-role">{{ $roleLabel }}</span>
        </span>
        <i class="bi bi-chevron-down sidebar-profile-chevron" aria-hidden="true"></i>
    </a>

    <div class="sidebar-premium-nav-scroll">
        <a href="{{ $dashboardHref }}" class="sidebar-nav-item sidebar-nav-item--dashboard {{ $dashboardActive ? 'active' : '' }}" data-sidebar-link>
            <i class="bi bi-house-door-fill sidebar-nav-icon"></i>
            <span class="sidebar-nav-label">Dashboard</span>
        </a>

        <div class="sidebar-section-title">Main menu</div>
        <nav class="sidebar-nav-list" aria-label="Main menu">
            <a href="{{ route('profile.show') }}" class="sidebar-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-person sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Profile</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('electricity.index') }}" class="sidebar-nav-item {{ request()->routeIs('electricity.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-lightning-charge sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Electricity</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('internet.index') }}" class="sidebar-nav-item {{ request()->routeIs('internet.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-wifi sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Internet</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('cleaning.index') }}" class="sidebar-nav-item {{ request()->routeIs('cleaning.index') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-droplet sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Toilet schedule</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('chat.index') }}" class="sidebar-nav-item {{ request()->routeIs('residents.*') || request()->routeIs('chat.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-chat-dots sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Residents &amp; chat</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('advice.index') }}" class="sidebar-nav-item {{ request()->routeIs('advice.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-chat-square-text sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Advice</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('announcements.index') }}" class="sidebar-nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-megaphone sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Announcements</span>
                @if($unread > 0)
                    <span class="sidebar-nav-badge">{{ $unread > 99 ? '99+' : $unread }}</span>
                @endif
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-nav-item {{ request()->routeIs('reports.*') && ! request()->routeIs('admin.reports*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-file-earmark-bar-graph sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Reports</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>

            @if($user?->isAdmin())
                <div class="sidebar-section-title">Administration</div>
                <a href="{{ route('admin.registrations') }}" class="sidebar-nav-item {{ request()->routeIs('admin.registrations*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-people sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Residents</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.electricity') }}" class="sidebar-nav-item {{ request()->routeIs('admin.electricity*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-check2-square sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Verify electricity</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.internet') }}" class="sidebar-nav-item {{ request()->routeIs('admin.internet*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-wifi sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Verify internet</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.cleaning') }}" class="sidebar-nav-item {{ request()->routeIs('admin.cleaning') && ! request()->routeIs('admin.cleaning.toilets*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-calendar-check sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Room schedules</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.cleaning.toilets') }}" class="sidebar-nav-item {{ request()->routeIs('admin.cleaning.toilets*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-droplet-fill sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Manage toilet rota</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.reports') }}" class="sidebar-nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" data-sidebar-link>
                    <i class="bi bi-file-earmark-bar-graph sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Admin reports</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </a>
            @endif
        </nav>

        <div class="sidebar-section-title">More options</div>
        <nav class="sidebar-nav-list" aria-label="More options">
            <a href="{{ route('electricity.index') }}" class="sidebar-nav-item {{ request()->routeIs('electricity.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-receipt sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Transactions</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ $documentsHref }}" class="sidebar-nav-item {{ $documentsActive ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-folder2-open sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Documents</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <a href="{{ route('profile.show') }}" class="sidebar-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}" data-sidebar-link>
                <i class="bi bi-gear sidebar-nav-icon"></i>
                <span class="sidebar-nav-label">Settings</span>
                <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="sidebar-nav-item sidebar-nav-item--button w-100">
                    <i class="bi bi-box-arrow-right sidebar-nav-icon"></i>
                    <span class="sidebar-nav-label">Logout</span>
                    <i class="bi bi-chevron-right sidebar-nav-chevron" aria-hidden="true"></i>
                </button>
            </form>
        </nav>
    </div>

    <div class="sidebar-premium-footer">
        <i class="bi bi-heart-fill" aria-hidden="true"></i>
        <span class="sidebar-premium-footer__text">Block L – Better Together</span>
    </div>
</aside>