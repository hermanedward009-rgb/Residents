(() => {
    const body = document.body;
    const sidebar = document.getElementById('portalSidebar');
    const backdrop = document.getElementById('portalSidebarBackdrop');
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const STORAGE_KEY = 'blockl_sidebar_collapsed';

    function openMobile() {
        sidebar?.classList.add('show');
        if (backdrop) {
            backdrop.hidden = false;
        }
        body.classList.add('sidebar-drawer-open');
    }

    function closeMobile() {
        sidebar?.classList.remove('show');
        if (backdrop) {
            backdrop.hidden = true;
        }
        body.classList.remove('sidebar-drawer-open');
    }

    function setCollapsed(collapsed) {
        body.classList.toggle('sidebar-collapsed', collapsed);
        if (collapseBtn) {
            collapseBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            const icon = collapseBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-chevron-double-left', !collapsed);
                icon.classList.toggle('bi-chevron-double-right', collapsed);
            }
        }
        try {
            localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
        } catch {
            /* ignore */
        }
    }

    window.portalToggleSidebar = openMobile;

    if (localStorage.getItem(STORAGE_KEY) === '1') {
        setCollapsed(true);
    }

    collapseBtn?.addEventListener('click', () => {
        setCollapsed(!body.classList.contains('sidebar-collapsed'));
    });

    closeBtn?.addEventListener('click', closeMobile);
    backdrop?.addEventListener('click', closeMobile);

    sidebar?.querySelectorAll('[data-sidebar-link]').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 991.98px)').matches) {
                closeMobile();
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMobile();
        }
    });
})();