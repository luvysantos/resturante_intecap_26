document.addEventListener('DOMContentLoaded', () => {
    const appShell = document.getElementById('appShell');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        appShell.classList.add('sidebar-collapsed');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            appShell.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'sidebarCollapsed',
                appShell.classList.contains('sidebar-collapsed')
            );
        });
    }
});