document.addEventListener('DOMContentLoaded', () => {
    // Theme toggle persistence
    const themeToggleBtns = document.querySelectorAll('[data-theme-toggle]');
    const updateThemeIcons = (theme) => {
        themeToggleBtns.forEach((btn) => {
            const icon = btn.querySelector('i');
            const label = btn.querySelector('[data-theme-label]');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars';
            }
            if (label) {
                label.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
            }
            btn.setAttribute('title', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
    updateThemeIcons(currentTheme);

    themeToggleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', nextTheme);
            document.documentElement.setAttribute('data-bs-theme', nextTheme);
            localStorage.setItem('notesflow_theme', nextTheme);
            updateThemeIcons(nextTheme);
        });
    });

    // SweetAlert2 confirmation for destructive or critical actions
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }
            e.preventDefault();

            const title = form.dataset.confirmTitle || 'Are you sure?';
            const text = form.dataset.confirm || 'Please confirm this action.';
            const confirmText = form.dataset.confirmButton || 'Yes, proceed';
            const isDanger = form.dataset.confirmDanger !== 'false';

            Swal.fire({
                title: title,
                text: text,
                icon: isDanger ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonColor: isDanger ? '#dc2626' : '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: confirmText,
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    });

    // Loading state on standard form submissions
    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                const label = btn.dataset.loadingText || 'Saving...';
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${label}`;
            }
        });
    });
});

window.showToast = function (message, icon = 'success') {
    if (!message) return;
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: icon,
        title: message,
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
    });
};
