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
        const menuHeight = Math.min(menu.scrollHeight, 240, window.innerHeight - 24);
        const spaceBelow = window.innerHeight - rect.bottom;
        const openUpward = spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12;

        menu.style.minWidth = `${Math.max(rect.width, 160)}px`;
        menu.style.maxWidth = `${Math.max(rect.width, Math.min(window.innerWidth - 24, 480))}px`;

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
        wrapper.className = `custom-select-wrapper relative max-w-full ${isFullWidth ? 'w-full min-w-0' : 'inline-block'}`;

        // Preserve margin top utilities like mt-1 / mt-1.5
        ['mt-1', 'mt-1.5', 'mt-2', 'flex-1'].forEach((cls) => {
            if (select.classList.contains(cls)) {
                wrapper.classList.add(cls);
            }
        });

        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.className = [
            'custom-select-btn flex min-w-0 max-w-full items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white text-left transition-colors hover:border-slate-300 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15',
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
            menu.className = 'fixed z-[100] max-h-60 overflow-y-auto overscroll-contain rounded-xl border border-slate-200 bg-white p-1 shadow-lg';

            let selectedItem = null;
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
                if (isSelected) selectedItem = item;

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
            selectedItem?.scrollIntoView({ block: 'nearest' });
            button.setAttribute('aria-expanded', 'true');
            chevron.classList.add('rotate-180');
            activeSelectState = { select, button, chevron, menu };
        });

        select.addEventListener('change', () => {
            syncLabel();
            const navBase = select.getAttribute('data-navigate-base');
            const navParam = select.getAttribute('data-navigate-param');
            if (navBase && navParam) {
                const selectedOpt = select.options[select.selectedIndex];
                const navValue = selectedOpt?.getAttribute('data-navigate-value') || select.value;
                window.location = `${navBase}?${encodeURIComponent(navParam)}=${encodeURIComponent(navValue)}`;
            }
        });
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
    window.addEventListener(
        'scroll',
        (e) => {
            if (!activeSelectState) return;
            if (e.target === activeSelectState.menu || activeSelectState.menu.contains(e.target)) {
                return;
            }
            const rect = activeSelectState.button.getBoundingClientRect();
            if (rect.bottom < 0 || rect.top > window.innerHeight) {
                closeAllSelectMenus();
                return;
            }
            positionMenu(activeSelectState.button, activeSelectState.menu);
        },
        true
    );

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setUserMenu(false);
            closeAllSelectMenus();
        }
    });

    // Password visibility toggle with animated icon transition
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const inputId = btn.getAttribute('data-toggle-password');
            const input = inputId ? document.getElementById(inputId) : null;
            if (!input) return;
            const showPlain = input.type === 'password';
            input.type = showPlain ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(showPlain));
            btn.classList.toggle('text-brand-600', showPlain);
            btn.classList.toggle('text-slate-400', !showPlain);

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('opacity-0', showPlain);
                eyeOpen.classList.toggle('scale-75', showPlain);
                eyeOpen.classList.toggle('-rotate-12', showPlain);
                eyeOpen.classList.toggle('opacity-100', !showPlain);
                eyeOpen.classList.toggle('scale-100', !showPlain);
                eyeOpen.classList.toggle('rotate-0', !showPlain);

                eyeClosed.classList.toggle('opacity-100', showPlain);
                eyeClosed.classList.toggle('scale-100', showPlain);
                eyeClosed.classList.toggle('rotate-0', showPlain);
                eyeClosed.classList.toggle('opacity-0', !showPlain);
                eyeClosed.classList.toggle('scale-75', !showPlain);
                eyeClosed.classList.toggle('rotate-12', !showPlain);
            }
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

    // Reusable CRUD modal create/edit population
    document.querySelectorAll('[data-modal-create]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const cfg = JSON.parse(trigger.getAttribute('data-modal-create') || '{}');
            const form = cfg.formId ? document.getElementById(cfg.formId) : null;
            if (form) {
                form.action = cfg.action || form.action;
                const methodInput = form.querySelector('input[name="_method"]');
                if (methodInput) methodInput.value = 'POST';
                form.reset();
                form.querySelectorAll('select').forEach((sel) => sel.dispatchEvent(new Event('change')));
            }
            if (cfg.modalId) openModal(cfg.modalId);
        });
    });

    document.querySelectorAll('[data-modal-edit]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const cfg = JSON.parse(trigger.getAttribute('data-modal-edit') || '{}');
            const form = cfg.formId ? document.getElementById(cfg.formId) : null;
            if (form) {
                if (cfg.action) form.action = cfg.action;
                let methodInput = form.querySelector('input[name="_method"]');
                if (!methodInput) {
                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    form.appendChild(methodInput);
                }
                methodInput.value = cfg.method || 'PUT';
                Object.entries(cfg.fields || {}).forEach(([key, val]) => {
                    const el = form.elements.namedItem(key);
                    if (el) {
                        el.value = val ?? '';
                        if (el.tagName === 'SELECT') el.dispatchEvent(new Event('change'));
                    }
                });
            }
            if (cfg.modalId) openModal(cfg.modalId);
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

    // Live client-side search, filter & simple pagination for preview tables
    const tableManagers = new Map();

    const getTableManager = (tbody) => {
        if (!tbody) return null;
        if (tableManagers.has(tbody)) return tableManagers.get(tbody);

        const card = tbody.closest('.rounded-xl, .bg-white');
        const paginationEl =
            (tbody.id && document.querySelector(`[data-pagination-target="${tbody.id}"]`)) ||
            card?.querySelector('[data-pagination]') ||
            null;
        const filterContainer =
            (tbody.id && document.querySelector(`[data-filter-container="${tbody.id}"]`)) ||
            card?.querySelector('[data-filter-container]') ||
            null;

        const searchInput = filterContainer?.querySelector('[data-filter-search]') || null;
        const selectInputs = filterContainer ? Array.from(filterContainer.querySelectorAll('[data-filter-select]')) : [];
        const emptyRow = tbody.querySelector('[data-filter-empty]');
        const perPage = Math.max(1, parseInt(paginationEl?.getAttribute('data-per-page') || '20', 10) || 20);
        const infoEl = paginationEl?.querySelector('[data-pagination-info]') || null;
        const buttonsEl = paginationEl?.querySelector('[data-pagination-buttons]') || null;

        const state = { currentPage: 1 };

        const createChevron = (dir) => {
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'h-3.5 w-3.5 shrink-0');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('stroke-width', '2');
            svg.setAttribute('stroke', 'currentColor');
            const p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            p.setAttribute('stroke-linecap', 'round');
            p.setAttribute('stroke-linejoin', 'round');
            p.setAttribute('d', dir === 'prev' ? 'M15.75 19.5L8.25 12l7.5-7.5' : 'M8.25 4.5l7.5 7.5-7.5 7.5');
            svg.appendChild(p);
            return svg;
        };

        const makeButton = (label, { disabled = false, active = false, icon = null, onClick = null } = {}) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.disabled = disabled;

            if (icon === 'prev' || icon === 'next') {
                btn.appendChild(createChevron(icon));
                btn.setAttribute('aria-label', label);
                btn.title = label;
            } else {
                btn.textContent = label;
            }

            const sizeClass = icon
                ? 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-all duration-150'
                : 'inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2.5 text-xs font-semibold tabular-nums transition-all duration-150';

            if (active) {
                btn.className = `${sizeClass} bg-gradient-to-b from-brand-500 to-brand-600 text-white shadow-sm shadow-brand-600/25`;
                btn.setAttribute('aria-current', 'page');
            } else if (disabled) {
                btn.className = `${sizeClass} border border-slate-200 bg-slate-50/70 text-slate-300 cursor-not-allowed`;
            } else {
                btn.className = `${sizeClass} border border-blue-200/80 bg-white text-slate-600 shadow-sm hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700 active:scale-[0.97]`;
            }

            if (onClick && !disabled) {
                btn.addEventListener('click', () => {
                    onClick();
                    card?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            }
            return btn;
        };

        const render = () => {
            const allRows = Array.from(tbody.querySelectorAll('tr:not([data-filter-empty])'));
            const query = (searchInput?.value || '').trim().toLowerCase();
            const activeSelects = selectInputs.map((sel) => sel.value.trim().toLowerCase()).filter(Boolean);

            const matchedRows = allRows.filter((row) => {
                const text = row.textContent.toLowerCase();
                const matchesQuery = !query || text.includes(query);
                const matchesSelects = activeSelects.every((val) => text.includes(val));
                return matchesQuery && matchesSelects;
            });

            if (!paginationEl) {
                allRows.forEach((row) => row.classList.toggle('hidden', !matchedRows.includes(row)));
                emptyRow?.classList.toggle('hidden', matchedRows.length > 0);
                return;
            }

            const total = matchedRows.length;
            const totalPages = Math.max(1, Math.ceil(total / perPage));
            if (state.currentPage > totalPages) state.currentPage = totalPages;
            if (state.currentPage < 1) state.currentPage = 1;

            const startIdx = (state.currentPage - 1) * perPage;
            const endIdx = Math.min(startIdx + perPage, total);
            const pageSet = new Set(matchedRows.slice(startIdx, endIdx));

            allRows.forEach((row) => {
                row.classList.toggle('hidden', !pageSet.has(row));
            });

            emptyRow?.classList.toggle('hidden', total > 0);

            if (infoEl) {
                if (total === 0) {
                    infoEl.innerHTML = 'Tidak ada data yang ditampilkan';
                } else {
                    infoEl.innerHTML = `Menampilkan <span class="font-medium text-slate-700">${startIdx + 1}-${endIdx}</span> dari <span class="font-medium text-slate-700">${total}</span> data`;
                }
            }

            if (buttonsEl) {
                buttonsEl.innerHTML = '';
                buttonsEl.appendChild(
                    makeButton('Sebelumnya', {
                        icon: 'prev',
                        disabled: state.currentPage <= 1 || total === 0,
                        onClick: () => {
                            state.currentPage -= 1;
                            render();
                        },
                    })
                );

                const pages = [];
                if (totalPages <= 7) {
                    for (let p = 1; p <= totalPages; p += 1) pages.push(p);
                } else {
                    const set = new Set([1, totalPages, state.currentPage - 1, state.currentPage, state.currentPage + 1]);
                    const sorted = Array.from(set).filter((p) => p >= 1 && p <= totalPages).sort((a, b) => a - b);
                    sorted.forEach((p, idx) => {
                        if (idx > 0 && p - sorted[idx - 1] > 1) pages.push('...');
                        pages.push(p);
                    });
                }

                pages.forEach((item) => {
                    if (item === '...') {
                        const dots = document.createElement('span');
                        dots.className = 'px-1.5 text-slate-400 select-none';
                        dots.textContent = '...';
                        buttonsEl.appendChild(dots);
                        return;
                    }
                    buttonsEl.appendChild(
                        makeButton(String(item), {
                            active: item === state.currentPage,
                            onClick: () => {
                                if (state.currentPage === item) return;
                                state.currentPage = item;
                                render();
                            },
                        })
                    );
                });

                buttonsEl.appendChild(
                    makeButton('Berikutnya', {
                        icon: 'next',
                        disabled: state.currentPage >= totalPages || total === 0,
                        onClick: () => {
                            state.currentPage += 1;
                            render();
                        },
                    })
                );
            }
        };

        searchInput?.addEventListener('input', () => {
            state.currentPage = 1;
            render();
        });
        selectInputs.forEach((sel) => {
            sel.addEventListener('change', () => {
                state.currentPage = 1;
                render();
            });
        });

        render();
        const manager = { render };
        tableManagers.set(tbody, manager);
        return manager;
    };

    document.querySelectorAll('[data-filter-container]').forEach((container) => {
        const tableId = container.getAttribute('data-filter-container');
        const tbody = tableId ? document.getElementById(tableId) : container.closest('.rounded-xl, .bg-white')?.querySelector('tbody');
        getTableManager(tbody);
    });

    document.querySelectorAll('[data-pagination]').forEach((paginationEl) => {
        const targetId = paginationEl.getAttribute('data-pagination-target');
        const tbody = targetId
            ? document.getElementById(targetId)
            : paginationEl.closest('.rounded-xl, .bg-white')?.querySelector('tbody');
        getTableManager(tbody);
    });

    // Horizontal scroll helper on wide report tables (Shift + Wheel)
    document.querySelectorAll('.table-scroll-x').forEach((container) => {
        container.addEventListener('wheel', (e) => {
            if (!e.shiftKey || container.scrollWidth <= container.clientWidth) return;
            const delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
            if (delta !== 0) {
                e.preventDefault();
                container.scrollLeft += delta;
            }
        }, { passive: false });
    });

    // Print trigger
    document.querySelectorAll('[data-print-page]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});
