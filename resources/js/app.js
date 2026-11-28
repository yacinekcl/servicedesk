const sidebar = document.querySelector('[data-sidebar]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

if (sidebar && sidebarToggle) {
    const openIcon = sidebarToggle.querySelector('[data-sidebar-icon-open]');
    const closeIcon = sidebarToggle.querySelector('[data-sidebar-icon-close]');
    const sidebarItems = sidebar.querySelectorAll('[data-sidebar-item]');
    const sidebarLabels = sidebar.querySelectorAll('[data-sidebar-label]');
    const sidebarBrand = sidebar.querySelector('[data-sidebar-brand]');

    sidebarToggle.addEventListener('click', () => {
        const isCollapsed = sidebarToggle.getAttribute('aria-expanded') === 'true';

        sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
        sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Ouvrir la barre latérale' : 'Fermer la barre latérale');
        sidebarToggle.setAttribute('title', isCollapsed ? 'Ouvrir la barre latérale' : 'Fermer la barre latérale');
        sidebar.classList.toggle('w-20', isCollapsed);
        sidebar.classList.toggle('w-64', !isCollapsed);
        openIcon.classList.toggle('hidden', !isCollapsed);
        closeIcon.classList.toggle('hidden', isCollapsed);
        sidebarBrand.classList.toggle('px-5', isCollapsed);
        sidebarBrand.classList.toggle('px-6', !isCollapsed);

        sidebarLabels.forEach((label) => label.classList.toggle('hidden', isCollapsed));
        sidebarItems.forEach((item) => {
            item.classList.toggle('justify-center', isCollapsed);
            item.classList.toggle('gap-0', isCollapsed);
            item.classList.toggle('px-0', isCollapsed);
            item.classList.toggle('gap-3', !isCollapsed);
            item.classList.toggle('px-3', !isCollapsed);

            if (isCollapsed) {
                item.setAttribute('title', item.textContent.trim());
            } else {
                item.removeAttribute('title');
            }
        });
    });
}

// Charge Chart.js uniquement sur le tableau de bord
if (document.getElementById('status-chart')) {
    import('./dashboard.js');
}