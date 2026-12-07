// BookManager · comportamiento del sidebar
(function () {
    const body = document.body;
    const toggle = document.getElementById('sidebarToggle');
    const mobile = () => window.matchMedia('(max-width: 767.98px)').matches;

    // Recordar el estado contraído en escritorio
    if (localStorage.getItem('bm-sidebar') === 'collapsed') {
        body.classList.add('sidebar-collapsed');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            if (mobile()) {
                body.classList.toggle('sidebar-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('bm-sidebar', body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded');
            }
        });
    }

    // En móvil, cerrar el menú al tocar fuera de él
    document.addEventListener('click', function (ev) {
        if (!mobile() || !body.classList.contains('sidebar-open')) return;
        if (!ev.target.closest('#sidebar') && !ev.target.closest('#sidebarToggle')) {
            body.classList.remove('sidebar-open');
        }
    });
})();
