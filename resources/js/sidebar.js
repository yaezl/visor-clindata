/**
 * Sidebar de ClinData
 * - Desktop (>= 992px): fijo a la izquierda.
 * - Mobile/tablet (< 992px): off-canvas. Se abre con la hamburguesa del topbar
 *   y se cierra con la X, el fondo oscuro, Escape o al navegar.
 */
document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('[data-app-shell]');
    if (!shell) return;

    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtns = document.querySelectorAll('[data-sidebar-close], [data-sidebar-backdrop]');
    const sidebar = document.getElementById('appSidebar');
    const desktop = window.matchMedia('(min-width: 992px)');

    const setOpen = (open) => {
        shell.classList.toggle('is-sidebar-open', open);
        document.body.classList.toggle('sidebar-scroll-lock', open);
        if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && sidebar) sidebar.querySelector('a, button')?.focus({ preventScroll: true });
        if (!open && openBtn && !desktop.matches) openBtn.focus({ preventScroll: true });
    };

    openBtn?.addEventListener('click', () => setOpen(true));
    closeBtns.forEach((el) => el.addEventListener('click', () => setOpen(false)));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && shell.classList.contains('is-sidebar-open')) setOpen(false);
    });

    // Al elegir una sección, cerramos el menú (la navegación recarga la página)
    sidebar?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));

    // Si se pasa a desktop con el menú abierto, limpiamos el estado
    desktop.addEventListener('change', (e) => {
        if (e.matches) setOpen(false);
    });
});
