@if(auth()->user()?->isAdmin() && request()->routeIs('admin.*'))
    <nav class="portal-admin-scroll-nav" aria-label="Administration">
        <div class="portal-admin-scroll-nav__track">
            <a href="{{ route('admin.dashboard') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Overview</span>
            </a>
            <a href="{{ route('admin.registrations') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.registrations*') || request()->routeIs('admin.residents*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Residents</span>
            </a>
            <a href="{{ route('admin.electricity') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.electricity*') ? 'active' : '' }}">
                <i class="bi bi-lightning-charge"></i><span>Electricity</span>
            </a>
            <a href="{{ route('admin.internet') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.internet*') ? 'active' : '' }}">
                <i class="bi bi-wifi"></i><span>Internet</span>
            </a>
            <a href="{{ route('admin.cleaning') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.cleaning') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i><span>Room schedules</span>
            </a>
            <a href="{{ route('admin.cleaning.toilets') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.cleaning.toilets*') ? 'active' : '' }}">
                <i class="bi bi-droplet-fill"></i><span>Toilet rota</span>
            </a>
            <a href="{{ route('admin.reports') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Reports</span>
            </a>
            <a href="{{ route('admin.announcements.create') }}" class="portal-admin-nav-link {{ request()->routeIs('admin.announcements*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i><span>Announce</span>
            </a>
        </div>
    </nav>
@endif