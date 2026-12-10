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

    // Custom simple dropdown replacement for native <select> and <input type="date">
    let activeSelectState = null;

    const closeAllSelectMenus = () => {
        if (!activeSelectState) return;
        activeSelectState.menu.remove();
        activeSelectState.button.setAttribute('aria-expanded', 'false');
        activeSelectState.chevron?.classList.remove('rotate-180');
        activeSelectState = null;
    };

    const positionMenu = (button, menu) => {
        const rect = button.getBoundingClientRect();
        const maxAllowed = menu.dataset.dateMenu === '1' ? 360 : 280;
        const measuredHeight = menu.scrollHeight || menu.offsetHeight || 240;
        const menuHeight = Math.min(measuredHeight, maxAllowed, window.innerHeight - 24);
        const spaceBelow = window.innerHeight - rect.bottom;
        const openUpward = spaceBelow < menuHeight + 12 && rect.top > menuHeight + 12;

        const baseMinWidth = menu.dataset.dateMenu === '1' ? 296 : 160;
        menu.style.minWidth = `${Math.max(rect.width, baseMinWidth)}px`;
        menu.style.maxWidth = `${Math.max(rect.width, Math.min(window.innerWidth - 24, 480))}px`;

        const menuWidth = menu.offsetWidth || Math.max(rect.width, baseMinWidth);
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
        if (!select || select.dataset.customSelect === '1' || select.dataset.noEnhance === '1' || select.multiple) return;
        select.dataset.customSelect = '1';

        const isFullWidth = select.classList.contains('w-full');
        const isCompact = select.classList.contains('text-xs');
        const isRelaxed = select.classList.contains('rounded-xl') || select.classList.contains('py-2.5');
        const isSearchable = select.dataset.searchable === 'true';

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
            'custom-select-btn flex min-w-0 max-w-full items-center justify-between gap-2 border border-slate-200 bg-white text-left transition-colors hover:border-slate-300 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15',
            isRelaxed ? 'rounded-xl' : 'rounded-lg',
            isFullWidth ? 'w-full' : '',
            isCompact
                ? 'px-3 py-1.5 text-xs font-medium text-slate-700'
                : (isRelaxed ? 'px-3.5 py-2.5 text-sm text-slate-800' : 'px-3 py-2 text-sm text-slate-700'),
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
            menu.className = 'fixed z-[100] flex flex-col overflow-hidden rounded-xl border border-blue-100/90 bg-white shadow-xl shadow-slate-900/10 ring-1 ring-slate-900/5';

            let searchInput = null;
            if (isSearchable) {
                const searchWrap = document.createElement('div');
                searchWrap.className = 'border-b border-slate-100 bg-slate-50/70 p-2';
                searchWrap.addEventListener('click', (ev) => ev.stopPropagation());

                const searchInner = document.createElement('div');
                searchInner.className = 'relative';

                const searchIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                searchIcon.setAttribute('class', 'pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400');
                searchIcon.setAttribute('fill', 'none');
                searchIcon.setAttribute('viewBox', '0 0 24 24');
                searchIcon.setAttribute('stroke-width', '2');
                searchIcon.setAttribute('stroke', 'currentColor');
                const iconPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                iconPath.setAttribute('stroke-linecap', 'round');
                iconPath.setAttribute('stroke-linejoin', 'round');
                iconPath.setAttribute('d', 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z');
                searchIcon.appendChild(iconPath);

                searchInput = document.createElement('input');
                searchInput.type = 'search';
                searchInput.placeholder = select.dataset.searchPlaceholder || 'Cari pilihan...';
                searchInput.className = 'w-full rounded-lg border border-slate-200 bg-white py-1.5 pl-8 pr-2.5 text-xs text-slate-700 placeholder-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';

                searchInner.appendChild(searchIcon);
                searchInner.appendChild(searchInput);
                searchWrap.appendChild(searchInner);
                menu.appendChild(searchWrap);
            }

            const optionsList = document.createElement('div');
            optionsList.className = 'custom-dropdown-scroll max-h-60 overflow-y-auto overscroll-contain p-1.5 space-y-0.5';
            menu.appendChild(optionsList);

            const emptyState = document.createElement('p');
            emptyState.className = 'hidden px-3 py-3 text-center text-xs text-slate-400';
            emptyState.textContent = 'Tidak ada pilihan yang cocok.';

            let selectedItem = null;
            const optionEntries = [];

            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', String(isSelected));
                item.className = [
                    'flex w-full items-center justify-between gap-2.5 rounded-lg px-3 py-2 text-left leading-snug transition-colors',
                    isCompact ? 'text-xs' : 'text-sm',
                    isSelected
                        ? 'bg-brand-50 font-semibold text-brand-700'
                        : 'text-slate-700 hover:bg-brand-50/60 hover:text-brand-700',
                ].join(' ');
                if (isSelected) selectedItem = item;

                const text = document.createElement('span');
                text.className = 'min-w-0 flex-1 break-words';
                text.textContent = opt.textContent.trim();
                item.appendChild(text);

                if (isSelected) {
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('class', 'h-4 w-4 shrink-0 text-brand-600');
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

                optionsList.appendChild(item);
                optionEntries.push({ item, label: opt.textContent.trim().toLowerCase() });
            });

            optionsList.appendChild(emptyState);

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    const q = searchInput.value.trim().toLowerCase();
                    let visibleCount = 0;
                    optionEntries.forEach(({ item, label }) => {
                        const match = !q || label.includes(q);
                        item.classList.toggle('hidden', !match);
                        if (match) visibleCount += 1;
                    });
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                });

                searchInput.addEventListener('keydown', (ev) => {
                    if (ev.key === 'Enter') {
                        ev.preventDefault();
                        const firstVisible = optionEntries.find(({ item }) => !item.classList.contains('hidden'));
                        firstVisible?.item.click();
                    }
                });
            }

            document.body.appendChild(menu);
            positionMenu(button, menu);
            selectedItem?.scrollIntoView({ block: 'nearest' });
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 10);
            }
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

    const enhanceDateInput = (input) => {
        if (!input || input.dataset.customDate === '1' || input.dataset.noEnhance === '1') return;
        input.dataset.customDate = '1';

        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        const isFullWidth = input.classList.contains('w-full');
        const isCompact = input.classList.contains('text-xs');
        const isRelaxed = input.classList.contains('rounded-xl') || input.classList.contains('py-2.5');

        const wrapper = document.createElement('div');
        wrapper.className = `custom-date-wrapper relative max-w-full ${isFullWidth ? 'w-full min-w-0' : 'inline-block'}`;
        ['mt-1', 'mt-1.5', 'mt-2', 'flex-1'].forEach((cls) => {
            if (input.classList.contains(cls)) wrapper.classList.add(cls);
        });

        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'dialog');
        button.setAttribute('aria-expanded', 'false');
        button.className = [
            'custom-date-btn flex min-w-0 max-w-full items-center justify-between gap-2 border border-slate-200 bg-white text-left transition-colors hover:border-slate-300 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15',
            isRelaxed ? 'rounded-xl' : 'rounded-lg',
            isFullWidth ? 'w-full' : '',
            isCompact
                ? 'px-3 py-1.5 text-xs font-medium text-slate-700'
                : (isRelaxed ? 'px-3.5 py-2.5 text-sm text-slate-800' : 'px-3 py-2 text-sm text-slate-700'),
        ].join(' ');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate tabular-nums';

        const calIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        calIcon.setAttribute('class', 'h-4 w-4 shrink-0 text-slate-400');
        calIcon.setAttribute('fill', 'none');
        calIcon.setAttribute('viewBox', '0 0 24 24');
        calIcon.setAttribute('stroke-width', '1.8');
        calIcon.setAttribute('stroke', 'currentColor');
        const calPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        calPath.setAttribute('stroke-linecap', 'round');
        calPath.setAttribute('stroke-linejoin', 'round');
        calPath.setAttribute('d', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5');
        calIcon.appendChild(calPath);

        button.appendChild(labelSpan);
        button.appendChild(calIcon);

        const parseIso = (val) => {
            const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(val || '').trim());
            if (!m) return null;
            const y = parseInt(m[1], 10);
            const mo = parseInt(m[2], 10) - 1;
            const d = parseInt(m[3], 10);
            const dt = new Date(y, mo, d);
            if (dt.getFullYear() !== y || dt.getMonth() !== mo || dt.getDate() !== d) return null;
            return dt;
        };

        const toIso = (dt) => {
            const y = dt.getFullYear();
            const m = String(dt.getMonth() + 1).padStart(2, '0');
            const d = String(dt.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        const syncLabel = () => {
            const dt = parseIso(input.value);
            if (dt) {
                labelSpan.textContent = `${dt.getDate()} ${monthNames[dt.getMonth()]} ${dt.getFullYear()}`;
                labelSpan.classList.remove('text-slate-400');
            } else {
                labelSpan.textContent = 'Pilih tanggal...';
                labelSpan.classList.add('text-slate-400');
            }
        };
        syncLabel();

        input.classList.add('hidden');
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(button);
        wrapper.appendChild(input);

        input.addEventListener('change', syncLabel);
        input.form?.addEventListener('reset', () => setTimeout(syncLabel, 0));

        button.addEventListener('click', (e) => {
            e.stopPropagation();
            setUserMenu(false);

            if (activeSelectState && activeSelectState.select === input) {
                closeAllSelectMenus();
                return;
            }

            closeAllSelectMenus();

            const today = new Date();
            const initialDate = parseIso(input.value) || today;
            let viewYear = initialDate.getFullYear();
            let viewMonth = initialDate.getMonth();

            const menu = document.createElement('div');
            menu.dataset.dateMenu = '1';
            menu.setAttribute('role', 'dialog');
            menu.className = 'fixed z-[100] w-[296px] overflow-hidden rounded-xl border border-blue-100/90 bg-white p-3 shadow-xl shadow-slate-900/10 ring-1 ring-slate-900/5';
            menu.addEventListener('click', (ev) => ev.stopPropagation());

            const renderCalendar = () => {
                menu.innerHTML = '';

                // Header with prev/next + month/year selects
                const header = document.createElement('div');
                header.className = 'mb-2.5 flex items-center justify-between gap-1.5';

                const makeNavBtn = (dir) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700';
                    b.setAttribute('aria-label', dir === 'prev' ? 'Bulan sebelumnya' : 'Bulan berikutnya');
                    const s = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    s.setAttribute('class', 'h-3.5 w-3.5');
                    s.setAttribute('fill', 'none');
                    s.setAttribute('viewBox', '0 0 24 24');
                    s.setAttribute('stroke-width', '2');
                    s.setAttribute('stroke', 'currentColor');
                    const p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    p.setAttribute('stroke-linecap', 'round');
                    p.setAttribute('stroke-linejoin', 'round');
                    p.setAttribute('d', dir === 'prev' ? 'M15.75 19.5L8.25 12l7.5-7.5' : 'M8.25 4.5l7.5 7.5-7.5 7.5');
                    s.appendChild(p);
                    b.appendChild(s);
                    b.addEventListener('click', () => {
                        if (dir === 'prev') {
                            viewMonth -= 1;
                            if (viewMonth < 0) { viewMonth = 11; viewYear -= 1; }
                        } else {
                            viewMonth += 1;
                            if (viewMonth > 11) { viewMonth = 0; viewYear += 1; }
                        }
                        renderCalendar();
                    });
                    return b;
                };

                const midWrap = document.createElement('div');
                midWrap.className = 'flex flex-1 items-center justify-center gap-1';

                const monthSel = document.createElement('select');
                monthSel.dataset.noEnhance = '1';
                monthSel.className = 'rounded-lg border border-slate-200 bg-slate-50/70 py-1 pl-2 pr-6 text-xs font-semibold text-slate-800 focus:border-brand-500 focus:outline-none';
                monthNames.forEach((mName, mIdx) => {
                    const opt = document.createElement('option');
                    opt.value = String(mIdx);
                    opt.textContent = mName;
                    opt.selected = mIdx === viewMonth;
                    monthSel.appendChild(opt);
                });
                monthSel.addEventListener('change', () => {
                    viewMonth = parseInt(monthSel.value, 10);
                    renderCalendar();
                });

                const yearSel = document.createElement('select');
                yearSel.dataset.noEnhance = '1';
                yearSel.className = 'rounded-lg border border-slate-200 bg-slate-50/70 py-1 pl-2 pr-6 text-xs font-semibold tabular-nums text-slate-800 focus:border-brand-500 focus:outline-none';
                const minYear = Math.min(today.getFullYear() - 5, viewYear - 2);
                const maxYear = Math.max(today.getFullYear() + 5, viewYear + 2);
                for (let y = minYear; y <= maxYear; y += 1) {
                    const opt = document.createElement('option');
                    opt.value = String(y);
                    opt.textContent = String(y);
                    opt.selected = y === viewYear;
                    yearSel.appendChild(opt);
                }
                yearSel.addEventListener('change', () => {
                    viewYear = parseInt(yearSel.value, 10);
                    renderCalendar();
                });

                midWrap.appendChild(monthSel);
                midWrap.appendChild(yearSel);
                header.appendChild(makeNavBtn('prev'));
                header.appendChild(midWrap);
                header.appendChild(makeNavBtn('next'));
                menu.appendChild(header);

                // Weekday headers
                const wkGrid = document.createElement('div');
                wkGrid.className = 'mb-1 grid grid-cols-7 gap-1 text-center';
                dayLabels.forEach((lbl) => {
                    const d = document.createElement('span');
                    d.className = 'py-1 text-[11px] font-semibold text-slate-400';
                    d.textContent = lbl;
                    wkGrid.appendChild(d);
                });
                menu.appendChild(wkGrid);

                // Days grid (Monday start)
                const daysGrid = document.createElement('div');
                daysGrid.className = 'grid grid-cols-7 gap-1';

                const firstOfMonth = new Date(viewYear, viewMonth, 1);
                const startOffset = (firstOfMonth.getDay() + 6) % 7;
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

                const selectedIso = input.value;
                const todayIso = toIso(today);

                for (let cell = 0; cell < 42; cell += 1) {
                    let cellDate;
                    let inMonth = true;
                    if (cell < startOffset) {
                        cellDate = new Date(viewYear, viewMonth - 1, prevMonthDays - startOffset + cell + 1);
                        inMonth = false;
                    } else if (cell >= startOffset + daysInMonth) {
                        cellDate = new Date(viewYear, viewMonth + 1, cell - (startOffset + daysInMonth) + 1);
                        inMonth = false;
                    } else {
                        cellDate = new Date(viewYear, viewMonth, cell - startOffset + 1);
                    }

                    const iso = toIso(cellDate);
                    const isSelected = iso === selectedIso;
                    const isToday = iso === todayIso;

                    const dayBtn = document.createElement('button');
                    dayBtn.type = 'button';
                    dayBtn.textContent = String(cellDate.getDate());
                    dayBtn.className = [
                        'flex h-8 w-full items-center justify-center rounded-lg text-xs tabular-nums transition-colors',
                        isSelected
                            ? 'bg-gradient-to-b from-brand-500 to-brand-600 font-semibold text-white shadow-sm shadow-brand-600/25'
                            : (inMonth
                                ? (isToday
                                    ? 'bg-brand-50 font-semibold text-brand-700 ring-1 ring-brand-300 hover:bg-brand-100'
                                    : 'font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700')
                                : 'text-slate-300 hover:bg-slate-50 hover:text-slate-500'),
                    ].join(' ');

                    dayBtn.addEventListener('click', () => {
                        const changed = input.value !== iso;
                        input.value = iso;
                        syncLabel();
                        closeAllSelectMenus();
                        if (changed) {
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });

                    daysGrid.appendChild(dayBtn);
                }
                menu.appendChild(daysGrid);

                // Footer
                const footer = document.createElement('div');
                footer.className = 'mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2.5';

                const todayBtn = document.createElement('button');
                todayBtn.type = 'button';
                todayBtn.textContent = 'Hari Ini';
                todayBtn.className = 'rounded-lg px-2.5 py-1 text-xs font-semibold text-brand-600 transition hover:bg-brand-50';
                todayBtn.addEventListener('click', () => {
                    const iso = toIso(new Date());
                    const changed = input.value !== iso;
                    input.value = iso;
                    syncLabel();
                    closeAllSelectMenus();
                    if (changed) {
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                const rightBtn = document.createElement('button');
                rightBtn.type = 'button';
                if (!input.required && input.value) {
                    rightBtn.textContent = 'Kosongkan';
                    rightBtn.className = 'rounded-lg px-2.5 py-1 text-xs font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-700';
                    rightBtn.addEventListener('click', () => {
                        input.value = '';
                        syncLabel();
                        closeAllSelectMenus();
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                } else {
                    rightBtn.textContent = 'Tutup';
                    rightBtn.className = 'rounded-lg px-2.5 py-1 text-xs font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-700';
                    rightBtn.addEventListener('click', closeAllSelectMenus);
                }

                footer.appendChild(todayBtn);
                footer.appendChild(rightBtn);
                menu.appendChild(footer);
            };

            renderCalendar();
            document.body.appendChild(menu);
            positionMenu(button, menu);
            button.setAttribute('aria-expanded', 'true');
            activeSelectState = { select: input, button, chevron: null, menu };
        });
    };

    window.enhanceSelects = (root = document) => {
        root.querySelectorAll('select').forEach(enhanceSelect);
        root.querySelectorAll('input[type="date"]').forEach(enhanceDateInput);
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
                form.querySelectorAll('select, input[type="date"]').forEach((el) => el.dispatchEvent(new Event('change')));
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
                        if (el.tagName === 'SELECT' || el.type === 'date') el.dispatchEvent(new Event('change'));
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
                if (totalPages <= 5) {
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
