const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const mainContent = document.getElementById('mainContent');
const mobile = window.matchMedia('(max-width: 991px)');

function collapseSidebar() {
    sidebar.classList.add('sidebar-collapsed');
    mainContent.classList.add('content-expanded');
    sidebarToggle.innerHTML = '<i class="fas fa-bars" aria-hidden="true"></i>';
}

if (mobile.matches) collapseSidebar();
mobile.addEventListener('change', (event) => {
    if (event.matches) collapseSidebar();
});

sidebarToggle.setAttribute('aria-controls', sidebar.id);
sidebarToggle.setAttribute('aria-label', 'Menu admin');
function syncExpanded() {
    sidebarToggle.setAttribute('aria-expanded', String(!sidebar.classList.contains('sidebar-collapsed')));
}
syncExpanded();
new MutationObserver(syncExpanded).observe(sidebar, {attributes: true, attributeFilter: ['class']});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobile.matches && !sidebar.classList.contains('sidebar-collapsed')) {
        collapseSidebar();
        sidebarToggle.focus();
    }
});
