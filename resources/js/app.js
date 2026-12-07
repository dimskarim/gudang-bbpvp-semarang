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
    const userChevron = document.getElementById('user-menu-chevron');

    const setUserMenu = (open) => {
        if (!userMenu) return;
        userMenu.classList.toggle('hidden', !open);
        userBtn?.setAttribute('aria-expanded', String(open));
        userChevron?.classList.toggle('rotate-180', open);
    };

    userBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        closeAllSelectMenus();
        const isClosed = userMenu?.classList.contains('hidden');
        setUserMenu(Boolean(isClosed));
    });

    // Custom simple dropdown replacement for native <select>
    let activeSelectState = null;

    const closeAllSelectMenus = () => {
        if (!activeSelectState) return;
        activeSelectState.menu.remove();
        activeSelectState.button.setAttribute('aria-expanded', 'false');
        activeSelectState.chevron.classList.remove('rotate-180');
        activeSelectState = null;
    };

    const positionMenu = (button, menu) => {
        const rect = button.getBoundingClientRect();
        const menuHeight = Math.min(menu.scrollHeight, 240);
        const spaceBelow = window.innerHeight - rect.bottom;
        const openUpward = spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12;

        menu.style.minWidth = `${Math.max(rect.width, 160)}px`;
        menu.style.maxWidth = `${Math.min(window.innerWidth - 24, 380)}px`;

        const menuWidth = menu.offsetWidth || Math.max(rect.width, 160);
        let left = rect.left;
        if (left + menuWidth > window.innerWidth - 12) {
            left = Math.max(12, rect.right - menuWidth);
        }

        menu.style.left = `${left}px`;
        if (openUpward) {
            menu.style.top = `${Math.max(12, rect.top - menuHeight - 6)}px`;
        } else {
            menu.style.top = `${Math.min(window.innerHeight - menuHeight - 12, rect.bottom + 6)}px`;
        }
    };

    const enhanceSelect = (select) => {
        if (!select || select.dataset.customSelect === '1' || select.multiple) return;
        select.dataset.customSelect = '1';

        const isFullWidth = select.classList.contains('w-full');
        const isCompact = select.classList.contains('text-xs');

        const wrapper = document.createElement('div');
        wrapper.className = `custom-select-wrapper relative ${isFullWidth ? 'w-full' : 'inline-block'}`;

        // Preserve margin top utilities like mt-1 / mt-1.5
        ['mt-1', 'mt-1.5', 'mt-2'].forEach((cls) => {
            if (select.classList.contains(cls)) {
                wrapper.classList.add(cls);
            }
        });

        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.className = [
            'custom-select-btn flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white text-left transition-colors hover:border-slate-300 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15',
            isFullWidth ? 'w-full' : '',
            isCompact ? 'px-3 py-1.5 text-xs font-medium text-slate-700' : 'px-3 py-2 text-sm text-slate-700',
        ].join(' ');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('class', 'h-4 w-4 shrink-0 text-slate-400 transition-transform duration-150');
        chevron.setAttribute('fill', 'none');
        chevron.setAttribute('viewBox', '0 0 24 24');
        chevron.setAttribute('stroke-width', '1.8');
        chevron.setAttribute('stroke', 'currentColor');
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('d', 'M19.5 8.25l-7.5 7.5-7.5-7.5');
        chevron.appendChild(path);

        button.appendChild(labelSpan);
        button.appendChild(chevron);

        const syncLabel = () => {
            const selectedOption = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOption ? selectedOption.textContent.trim() : '';
        };
        syncLabel();

        select.classList.add('hidden');
        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(button);
        wrapper.appendChild(select);

        button.addEventListener('click', (e) => {
            e.stopPropagation();
            setUserMenu(false);

            if (activeSelectState && activeSelectState.select === select) {
                closeAllSelectMenus();
                return;
            }

            closeAllSelectMenus();

            const menu = document.createElement('div');
            menu.setAttribute('role', 'listbox');
            menu.className = 'fixed z-[100] max-h-60 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-lg';

            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', String(isSelected));
                item.className = [
                    'flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left transition-colors',
                    isCompact ? 'text-xs' : 'text-sm',
                    isSelected ? 'bg-brand-50 font-medium text-brand-700' : 'text-slate-700 hover:bg-slate-50',
                ].join(' ');

                const text = document.createElement('span');
                text.className = 'truncate';
                text.textContent = opt.textContent.trim();
                item.appendChild(text);

                if (isSelected) {
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('class', 'h-3.5 w-3.5 shrink-0 text-brand-600');
                    check.setAttribute('fill', 'none');
                    check.setAttribute('viewBox', '0 0 24 24');
                    check.setAttribute('stroke-width', '2.2');
                    check.setAttribute('stroke', 'currentColor');
                    const checkPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    checkPath.setAttribute('stroke-linecap', 'round');
                    checkPath.setAttribute('stroke-linejoin', 'round');
                    checkPath.setAttribute('d', 'M4.5 12.75l6 6 9-13.5');
                    check.appendChild(checkPath);
                    item.appendChild(check);
                }

                item.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    const changed = select.selectedIndex !== idx;
                    select.selectedIndex = idx;
                    syncLabel();
                    closeAllSelectMenus();
                    if (changed) {
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                menu.appendChild(item);
            });

            document.body.appendChild(menu);
            positionMenu(button, menu);
            button.setAttribute('aria-expanded', 'true');
            chevron.classList.add('rotate-180');
            activeSelectState = { select, button, chevron, menu };
        });

        select.addEventListener('change', syncLabel);
    };

    window.enhanceSelects = (root = document) => {
        root.querySelectorAll('select').forEach(enhanceSelect);
    };

    window.enhanceSelects(document);

    document.addEventListener('click', (e) => {
        if (userMenu && !userMenu.classList.contains('hidden') && !userBtn?.contains(e.target)) {
            setUserMenu(false);
        }
        if (activeSelectState && !activeSelectState.button.contains(e.target) && !activeSelectState.menu.contains(e.target)) {
            closeAllSelectMenus();
        }
    });

    window.addEventListener('resize', closeAllSelectMenus);
    window.addEventListener('scroll', closeAllSelectMenus, true);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setUserMenu(false);
            closeAllSelectMenus();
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
            const label = el.getAttribute('data-demo-action') || 'Aksi berhasil dijalankan.';
            const modalId = el.getAttribute('data-close-modal');
            if (modalId) closeModal(modalId);
            showToast(label);
        });
    });

    toastClose?.addEventListener('click', () => {
        toast?.classList.add('hidden');
        toast?.classList.remove('flex');
    });

    // Live client-side search & filter for preview tables
    document.querySelectorAll('[data-filter-container]').forEach((container) => {
        const tableId = container.getAttribute('data-filter-container');
        const tbody = tableId ? document.getElementById(tableId) : null;
        if (!tbody) return;

        const searchInput = container.querySelector('[data-filter-search]');
        const selectInputs = Array.from(container.querySelectorAll('[data-filter-select]'));
        const emptyRow = tbody.querySelector('[data-filter-empty]');

        const applyFilters = () => {
            const query = (searchInput?.value || '').trim().toLowerCase();
            const activeSelects = selectInputs.map((sel) => sel.value.trim().toLowerCase()).filter(Boolean);
            let visibleCount = 0;

            tbody.querySelectorAll('tr[data-filter-row]').forEach((row) => {
                const text = row.textContent.toLowerCase();
                const matchesQuery = !query || text.includes(query);
                const matchesSelects = activeSelects.every((val) => text.includes(val));
                const show = matchesQuery && matchesSelects;
                row.classList.toggle('hidden', !show);
                if (show) visibleCount += 1;
            });

            emptyRow?.classList.toggle('hidden', visibleCount > 0);
        };

        searchInput?.addEventListener('input', applyFilters);
        selectInputs.forEach((sel) => sel.addEventListener('change', applyFilters));
    });

    // Print trigger
    document.querySelectorAll('[data-print-page]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});
