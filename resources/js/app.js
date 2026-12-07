import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar drawer
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');

    const toggleSidebar = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    openBtn?.addEventListener('click', () => toggleSidebar(true));
    closeBtn?.addEventListener('click', () => toggleSidebar(false));
    backdrop?.addEventListener('click', () => toggleSidebar(false));

    // Collapsible sidebar group
    document.querySelectorAll('[data-collapse-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-collapse-toggle');
            const target = targetId ? document.getElementById(targetId) : null;
            const icon = btn.querySelector('[data-collapse-icon]');
            if (!target) return;
            const isHidden = target.classList.toggle('hidden');
            icon?.classList.toggle('-rotate-90', isHidden);
        });
    });

    // User dropdown menu
    const userBtn = document.getElementById('user-menu-btn');
    const userMenu = document.getElementById('user-menu-dropdown');

    userBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        const expanded = userMenu?.classList.toggle('hidden') === false;
        userBtn.setAttribute('aria-expanded', String(expanded));
    });

    document.addEventListener('click', (e) => {
        if (userMenu && !userMenu.classList.contains('hidden') && !userBtn?.contains(e.target)) {
            userMenu.classList.add('hidden');
            userBtn?.setAttribute('aria-expanded', 'false');
        }
    });

    // Password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const inputId = btn.getAttribute('data-toggle-password');
            const input = inputId ? document.getElementById(inputId) : null;
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isPassword));
        });
    });

    // Modal open/close helpers
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openModal(trigger.getAttribute('data-modal-open'));
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            closeModal(trigger.getAttribute('data-modal-close'));
        });
    });

    document.querySelectorAll('[role="dialog"]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal.id);
            }
        });
    });

    // Toast notification for UI preview actions
    const toast = document.getElementById('ui-toast');
    const toastMsg = document.getElementById('ui-toast-message');
    const toastClose = document.getElementById('ui-toast-close');

    const showToast = (msg) => {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = msg;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    document.querySelectorAll('[data-demo-action]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (el.tagName === 'A' || el.getAttribute('type') !== 'submit') {
                e.preventDefault();
            }
            const label = el.getAttribute('data-demo-action') || 'Aksi UI berhasil disimulasikan.';
            const modalId = el.getAttribute('data-close-modal');
            if (modalId) closeModal(modalId);
            showToast(label);
        });
    });

    toastClose?.addEventListener('click', () => {
        toast?.classList.add('hidden');
        toast?.classList.remove('flex');
    });

    // Print trigger
    document.querySelectorAll('[data-print-page]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});
