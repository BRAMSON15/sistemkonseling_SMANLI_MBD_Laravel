document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('portalSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    const closeSidebar = () => {
        if (!sidebar) {
            return;
        }
        sidebar.classList.remove('is-open');
        if (backdrop) {
            backdrop.classList.remove('is-visible');
        }
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    };

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('is-open');
            if (backdrop) {
                backdrop.classList.toggle('is-visible', isOpen);
            }
            toggleBtn.setAttribute('aria-expanded', String(isOpen));
        });

        sidebar.querySelectorAll('nav a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 960) {
                    closeSidebar();
                }
            });
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // Quick-fill demo credentials on login page
    const demoButtons = document.querySelectorAll('[data-demo-user]');
    const usernameInput = document.querySelector('input[name="username"]');
    const passwordInput = document.querySelector('input[name="password"]');

    demoButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!usernameInput || !passwordInput) {
                return;
            }
            usernameInput.value = btn.getAttribute('data-demo-user') || '';
            passwordInput.value = btn.getAttribute('data-demo-pass') || '';
            demoButtons.forEach((other) => other.classList.remove('is-selected'));
            btn.classList.add('is-selected');
            usernameInput.focus();
        });
    });
});
