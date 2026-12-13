/* ==========================================================================
   NAS DIGITAL — ADMIN APPLICATION SCRIPT
   ========================================================================== */
(function () {
    'use strict';

    /* ----------------------------------------------------------------------
       Utilities
       ---------------------------------------------------------------------- */
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    function debounce(fn, wait) {
        let t;
        return function (...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    /* ----------------------------------------------------------------------
       Sidebar (mobile drawer) + overlay
       ---------------------------------------------------------------------- */
    function initSidebar() {
        const toggle = $('#sidebarToggle');
        const sidebar = $('#sidebar');
        if (!toggle || !sidebar) return;

        let overlay = $('.overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'overlay';
            document.body.appendChild(overlay);
        }

        function setOpen(open) {
            sidebar.classList.toggle('is-open', open);
            overlay.classList.toggle('is-visible', open);
            document.body.classList.toggle('menu-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        }

        toggle.addEventListener('click', () =>
            setOpen(!sidebar.classList.contains('is-open'))
        );
        overlay.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });
    }

    /* ----------------------------------------------------------------------
       Sidebar nav dropdown (Site Content group)
       ---------------------------------------------------------------------- */
    function initNavDropdown() {
        $$('[data-nav-toggle]').forEach((toggle) => {
            const group = toggle.closest('.nav-group');
            if (!group) return;

            toggle.addEventListener('click', () => {
                const open = group.classList.toggle('nav-group--open');
                toggle.setAttribute('aria-expanded', String(open));
            });
        });
    }

    /* ----------------------------------------------------------------------
       Toasts
       ---------------------------------------------------------------------- */
    function createToast(type, message) {
        const stack = $('#toastStack');
        if (!stack) return;

        const toast = document.createElement('div');
        toast.className = `toast toast--${type}`;
        toast.setAttribute('role', 'status');

        const icon = document.createElement('span');
        icon.className = 'toast__icon';
        icon.innerHTML =
            type === 'success'
                ? '<svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg>'
                : '<svg class="icon icon--sm" aria-hidden="true"><use href="#i-alert"/></svg>';

        const msg = document.createElement('div');
        msg.className = 'toast__msg';
        msg.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'toast__close';
        closeBtn.setAttribute('aria-label', 'Dismiss');
        closeBtn.innerHTML =
            '<svg class="icon icon--sm" aria-hidden="true"><use href="#i-x"/></svg>';

        closeBtn.addEventListener('click', () => dismiss(toast));

        toast.append(icon, msg, closeBtn);
        stack.appendChild(toast);

        const timeout = setTimeout(() => dismiss(toast), 4200);

        function dismiss(el) {
            clearTimeout(timeout);
            el.classList.add('toast--leaving');
            el.addEventListener('animationend', () => el.remove(), { once: true });
        }

        return dismiss;
    }

    function initToasts() {
        $$('.toast').forEach((toast) => {
            const closeBtn = toast.querySelector('.toast__close');
            const dismiss = () => {
                toast.classList.add('toast--leaving');
                toast.addEventListener('animationend', () => toast.remove(), {
                    once: true,
                });
            };
            closeBtn &&
                closeBtn.addEventListener('click', () => {
                    clearTimeout(parseInt(toast.dataset.timeout || '0', 10));
                    dismiss();
                });
            const t = setTimeout(dismiss, 4200);
            toast.dataset.timeout = String(t);
        });
    }

    /* Expose for server-rendered flash (already rendered as markup). */
    window.NDToast = createToast;

    /* ----------------------------------------------------------------------
       Icon picker (Font Awesome) — supports multiple pickers per page
       ---------------------------------------------------------------------- */
    function initIconPicker() {
        const modal = $('#iconPickerModal');
        if (!modal) return;

        const search = $('[data-icon-search]', modal);
        const options = $$('.icon-option', modal);
        let activeInput = null;
        let lastTrigger = null;

        function selectedValue() {
            return activeInput ? activeInput.value.trim() : '';
        }

        function filter(term) {
            const q = term.trim().toLowerCase();
            options.forEach((o) => {
                const hay = `${o.dataset.icon} ${o.dataset.label}`.toLowerCase();
                o.classList.toggle('is-hidden', !!(q && !hay.includes(q)));
            });
            $$('.icon-group', modal).forEach((g) => {
                const visible = g.querySelectorAll('.icon-option:not(.is-hidden)').length > 0;
                g.classList.toggle('is-hidden', !visible);
            });
        }

        function open() {
            options.forEach((o) =>
                o.classList.toggle('is-selected', o.dataset.icon === selectedValue())
            );
            if (search) {
                search.value = '';
                filter('');
            }
            modal.hidden = false;
            document.body.classList.add('modal-open');
            search && search.focus();
        }

        function close() {
            modal.hidden = true;
            document.body.classList.remove('modal-open');
            if (lastTrigger && lastTrigger.focus) lastTrigger.focus();
        }

        $$('[data-icon-close]', modal).forEach((btn) =>
            btn.addEventListener('click', close)
        );
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) close();
        });
        search && search.addEventListener('input', () => filter(search.value));

        options.forEach((o) => {
            o.addEventListener('click', () => {
                if (activeInput) {
                    activeInput.value = o.dataset.icon;
                    if (activeInput.closest('[data-icon-picker]')) {
                        refreshPreview(activeInput.closest('[data-icon-picker]'), options);
                    }
                }
                close();
            });
        });

        function refreshPreview(group, opts) {
            const hidden = group.querySelector('[data-icon-value]');
            const val = hidden ? hidden.value.trim() : '';
            const iconEl = group.querySelector('.icon-picker__preview-icon');
            const labelEl = group.querySelector('.icon-picker__preview-label');
            if (iconEl) iconEl.className = `icon-picker__preview-icon ${val}`;
            if (labelEl) {
                const opt = opts.find((o) => o.dataset.icon === val);
                labelEl.textContent = opt ? opt.dataset.label : val || 'No icon selected';
            }
        }

        function bindGroup(group) {
            const preview = group.querySelector('[data-icon-preview]');
            const hidden = group.querySelector('[data-icon-value]');
            if (!preview || !hidden) return;

            const clearBtn = group.querySelector('[data-icon-clear]');

            preview.addEventListener('click', () => {
                activeInput = hidden;
                lastTrigger = preview;
                open();
            });
            clearBtn && clearBtn.addEventListener('click', () => {
                hidden.value = '';
                refreshPreview(group, options);
            });
            refreshPreview(group, options);
        }

        window.bindIconPickerGroup = bindGroup;

        $$('[data-icon-picker]').forEach(bindGroup);
    }

    /* ----------------------------------------------------------------------
       Rich text editor (basic formatting, supports multiple editors per page)
       ---------------------------------------------------------------------- */
    function initRichText() {
        $$('[data-richtext]').forEach((area) => {
            const hidden = area.dataset.richtextTarget
                ? document.getElementById(area.dataset.richtextTarget)
                : $('#subtitle_html');
            if (!hidden) return;

            area.innerHTML = hidden.value || '';

            function sync() {
                hidden.value = area.innerHTML;
            }

            area.addEventListener('input', sync);
            area.addEventListener('paste', (e) => {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                document.execCommand('insertText', false, text);
                sync();
            });

            const field = area.closest('.field');
            const buttons = field ? $$('[data-rte]', field) : [];
            buttons.forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const cmd = btn.dataset.rte;
                    if (cmd === 'link') {
                        const url = window.prompt('Link URL (https://...)');
                        if (url) {
                            if (/^\s*javascript:/i.test(url) || /^\s*data:/i.test(url)) {
                                return;
                            }
                            document.execCommand('createLink', false, url);
                        }
                    } else if (cmd === 'unlink') {
                        document.execCommand('unlink');
                    } else if (cmd === 'removeFormat') {
                        document.execCommand('removeFormat');
                    } else {
                        document.execCommand(cmd, false, null);
                    }
                    area.focus();
                    sync();
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       Repeaters (dynamic rows for site-content links / pills)
       ---------------------------------------------------------------------- */
    function initRepeaters() {
        $$('[data-repeater]').forEach((container) => {
            const rowsWrap = container.querySelector('[data-repeater-rows]');
            const template = container.querySelector('[data-repeater-template]');
            const addBtn = container.querySelector('[data-repeater-add]');
            if (!rowsWrap || !addBtn) return;

            let nextIndex = parseInt(container.dataset.nextIndex || '0', 10);

            function bindRemove(row) {
                const btn = row.querySelector('[data-repeater-remove]');
                if (!btn) return;
                btn.addEventListener('click', () => {
                    const rows = rowsWrap.querySelectorAll('[data-repeater-row]');
                    if (rows.length <= 1) {
                        row.querySelectorAll('input').forEach((i) => {
                            i.value = '';
                        });
                    } else {
                        row.remove();
                    }
                });
            }

            function addRow() {
                if (!template) return;
                const frag = template.content.cloneNode(true);
                const row = frag.querySelector('[data-repeater-row]');
                frag.querySelectorAll('input').forEach((i) => {
                    i.name = i.name.replaceAll('__INDEX__', String(nextIndex));
                    i.value = '';
                });
                bindRemove(row);
                rowsWrap.appendChild(frag);
                nextIndex += 1;
                if (window.bindIconPickerGroup) {
                    row.querySelectorAll('[data-icon-picker]').forEach(window.bindIconPickerGroup);
                }
            }

            rowsWrap.querySelectorAll('[data-repeater-row]').forEach(bindRemove);
            addBtn.addEventListener('click', addRow);
        });
    }

    /* ----------------------------------------------------------------------
       Confirm modal (replaces native confirm())
       ---------------------------------------------------------------------- */
    function initConfirmModal() {
        const backdrop = $('#confirmModal');
        if (!backdrop) return;

        const titleEl = $('#confirmTitle');
        const textEl = $('#confirmText');
        const cancelBtn = $('[data-modal-cancel]', backdrop);
        const okBtn = $('[data-modal-confirm]', backdrop);
        const iconEl = $('.modal__icon', backdrop);

        let pendingForm = null;

        function show(form, trigger) {
            pendingForm = form;
            const source = trigger || form;
            const msg = source.dataset.confirm || form.dataset.confirm || 'Are you sure?';
            titleEl.textContent = source.dataset.confirmTitle || form.dataset.confirmTitle || 'Confirm action';
            textEl.textContent = msg;
            iconEl.innerHTML =
                '<svg class="icon icon--lg" aria-hidden="true"><use href="#i-alert-triangle"/></svg>';
            backdrop.hidden = false;
            document.body.classList.add('modal-open');
            okBtn.focus();
        }

        function hide() {
            backdrop.hidden = true;
            pendingForm = null;
            document.body.classList.remove('modal-open');
        }

        function confirm() {
            if (pendingForm) {
                setFormLoading(pendingForm);
                HTMLFormElement.prototype.submit.call(pendingForm);
            }
            hide();
        }

        cancelBtn.addEventListener('click', hide);
        okBtn.addEventListener('click', confirm);
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) hide();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') hide();
        });

        document.addEventListener('submit', (e) => {
            const form = e.target;
            const trigger = e.submitter instanceof Element ? e.submitter : null;
            if (trigger && trigger.matches('[data-confirm]')) {
                e.preventDefault();
                show(form, trigger);
                return;
            }
            if (form.matches('[data-confirm]')) {
                e.preventDefault();
                show(form);
            }
        });
    }

    /* ----------------------------------------------------------------------
       Form loading state (global submit-button spinners)
       ---------------------------------------------------------------------- */
    function setFormLoading(form) {
        if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;
        const btn =
            form.__lastSubmitter instanceof HTMLElement && form.contains(form.__lastSubmitter)
                ? form.__lastSubmitter
                : form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        btn.classList.add('is-loading');
    }

    function initFormLoading() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('button[type="submit"]');
            if (btn && btn.form) btn.form.__lastSubmitter = btn;
        });
        document.addEventListener('submit', (e) => {
            if (e.target instanceof HTMLFormElement) setFormLoading(e.target);
        });
    }

    /* ----------------------------------------------------------------------
       Contacts list: bulk selection + live search
       ---------------------------------------------------------------------- */
    function initContactsList() {
        const table = $('#contactsTable');
        const bulkForm = $('#contactsBulkForm');
        if (!table || !bulkForm) return;

        const checkAll = $('#checkAll');
        const bar = $('#bulkBar');
        const countEl = $('#bulkCount');

        const rowChecks = () => $$('.row-check', table);

        function refresh() {
            const boxes = rowChecks();
            const checked = boxes.filter((b) => b.checked);
            if (countEl) countEl.textContent = checked.length + ' selected';
            if (bar) bar.hidden = checked.length === 0;
            if (checkAll) {
                checkAll.checked = checked.length > 0 && checked.length === boxes.length;
                checkAll.indeterminate = checked.length > 0 && checked.length < boxes.length;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', () => {
                rowChecks().forEach((b) => {
                    b.checked = checkAll.checked;
                });
                refresh();
            });
        }

        table.addEventListener('change', (e) => {
            if (e.target.matches('.row-check')) refresh();
        });

        refresh();
    }

    function initContactsSearch() {
        const input = $('#contactSearch');
        if (!input) return;
        const form = input.closest('form');
        if (!form) return;

        let t;
        input.addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => {
                const q = input.value.trim();
                if (q.length === 1) return;
                form.submit();
            }, 450);
        });
    }

    /* ----------------------------------------------------------------------
        Copy to clipboard
        ---------------------------------------------------------------------- */
    function initCopyButtons() {
        $$('[data-copy]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const value = btn.dataset.copy;
                try {
                    await navigator.clipboard.writeText(value);
                } catch (err) {
                    const textarea = document.createElement('textarea');
                    textarea.value = value;
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    textarea.remove();
                }
                createToast('success', 'Copied to clipboard.');
            });
        });
    }

    /* ----------------------------------------------------------------------
       Area chart (dependency-free SVG)
       ---------------------------------------------------------------------- */
    function renderChart(container, points, config) {
        const width = container.clientWidth || 600;
        const height = 260;
        const padL = 34;
        const padR = 12;
        const padT = 14;
        const padB = 26;

        const innerW = width - padL - padR;
        const innerH = height - padT - padB;

        const series = config.series;
        const allValues = points.flatMap((p) => series.map((s) => p[s.key] || 0));
        const maxVal = Math.max(1, ...allValues);
        const niceMax = Math.ceil(maxVal / 1) * 1 || 1;

        function x(i) {
            return padL + (points.length === 1 ? innerW / 2 : (i / (points.length - 1)) * innerW);
        }
        function y(v) {
            return padT + innerH - (v / niceMax) * innerH;
        }

        const pathFor = (key) => {
            return points
                .map((p, i) => `${i === 0 ? 'M' : 'L'}${x(i).toFixed(1)},${y(p[key] || 0).toFixed(1)}`)
                .join(' ');
        };
        const areaFor = (key) => {
            const line = pathFor(key);
            const first = points[0];
            const last = points[points.length - 1];
            return `${line} L${x(points.length - 1).toFixed(1)},${(padT + innerH).toFixed(1)} L${x(0).toFixed(1)},${(padT + innerH).toFixed(1)} Z`;
        };

        let svg = container.querySelector('svg');
        if (!svg) {
            svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            container.appendChild(svg);
        }
        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        svg.setAttribute('preserveAspectRatio', 'none');
        svg.setAttribute('role', 'img');
        svg.setAttribute('aria-label', config.label);

        let inner = '';
        const gridLines = 4;
        for (let g = 0; g <= gridLines; g++) {
            const gy = padT + (innerH / gridLines) * g;
            const val = Math.round(niceMax - (niceMax / gridLines) * g);
            inner += `<line x1="${padL}" y1="${gy}" x2="${width - padR}" y2="${gy}" stroke="rgba(242,236,225,0.05)" stroke-width="1"/>`;
            inner += `<text x="${padL - 8}" y="${gy + 3}" text-anchor="end" font-size="9.5" fill="#5d574d">${val}</text>`;
        }

        const step = Math.max(1, Math.floor(points.length / 12));
        points.forEach((p, i) => {
            if (i % step === 0 || i === points.length - 1) {
                inner += `<text x="${x(i)}" y="${height - 8}" text-anchor="middle" font-size="9.5" fill="#5d574d">${p.label}</text>`;
            }
        });

        series.forEach((s) => {
            inner += `<path d="${areaFor(s.key)}" fill="${s.fill}" stroke="none"/>`;
        });
        series.forEach((s) => {
            inner += `<path d="${pathFor(s.key)}" fill="none" stroke="${s.stroke}" stroke-width="1.8" stroke-linecap="round"/>`;
        });

        svg.innerHTML = inner;

        const overlay = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        overlay.setAttribute('x', '0');
        overlay.setAttribute('y', '0');
        overlay.setAttribute('width', width);
        overlay.setAttribute('height', height);
        overlay.setAttribute('fill', 'transparent');
        overlay.style.cursor = 'crosshair';
        svg.appendChild(overlay);

        let tooltip = container.querySelector('.chart-tooltip');
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.className = 'chart-tooltip';
            container.appendChild(tooltip);
        }

        overlay.addEventListener('mousemove', (e) => {
            const rect = svg.getBoundingClientRect();
            const relX = ((e.clientX - rect.left) / rect.width) * width;
            const i = Math.min(
                points.length - 1,
                Math.max(0, Math.round((relX - padL) / (innerW / Math.max(1, points.length - 1))))
            );
            const p = points[i];
            if (!p) return;

            let rows = '';
            series.forEach((s) => {
                rows += `<div class="chart-tooltip__row"><span class="chart-legend__dot" style="background:${s.stroke}"></span>${s.label}<span class="val">${p[s.key] || 0}</span></div>`;
            });

            tooltip.innerHTML = `<div class="chart-tooltip__label">${p.label}</div>${rows}`;
            tooltip.classList.add('is-visible');

            const tw = tooltip.offsetWidth;
            const tx = x(i);
            const cx = Math.min(Math.max(8, tx - tw / 2), container.clientWidth - tw - 8);
            const cy = Math.max(8, y(Math.max(...series.map((s) => p[s.key] || 0))) - 8 - tooltip.offsetHeight);
            tooltip.style.left = `${cx}px`;
            tooltip.style.top = `${cy}px`;
        });

        overlay.addEventListener('mouseleave', () => {
            tooltip.classList.remove('is-visible');
        });
    }

    function initCharts() {
        const dataEl = $('#dashboardChartData');
        const container = $('#dashboardChart');
        if (!dataEl || !container) return;

        let data;
        try {
            data = JSON.parse(dataEl.textContent);
        } catch (err) {
            return;
        }

        const config = {
            series: [
                { key: 'visitors', label: 'Visitors', stroke: '#c9a15c', fill: 'rgba(201,161,92,0.09)' },
                { key: 'conversations', label: 'Conversations', stroke: '#8ca7c4', fill: 'rgba(140,167,196,0.07)' },
            ],
            label: 'Visitor & conversation activity',
        };

        let active = 30;

        function apply() {
            const points = data[active] || [];
            renderChart(container, points, config);

            const totals = points.reduce(
                (acc, p) => {
                    acc.visitors += p.visitors || 0;
                    acc.conversations += p.conversations || 0;
                    return acc;
                },
                { visitors: 0, conversations: 0 }
            );

            $('#chartStatVisitors').textContent = totals.visitors.toLocaleString();
            $('#chartStatConversations').textContent = totals.conversations.toLocaleString();
            $('#chartStatSpan').textContent = `${active} days`;
        }

        $$('.chart-range__btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                active = parseInt(btn.dataset.range, 10);
                $$('.chart-range__btn').forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('chart-range__btn--active', isActive);
                    b.setAttribute('aria-pressed', String(isActive));
                });
                apply();
            });
        });

        apply();

        const rerender = debounce(apply, 150);
        window.addEventListener('resize', rerender);
    }

    /* ----------------------------------------------------------------------
       Features hero preview (big portrait + floating name overlay)
       ---------------------------------------------------------------------- */
    function initHeroPreview() {
        const preview = $('[data-hero-preview]');
        if (!preview) return;

        const img = $('.hero-preview__img', preview);
        const nameEl = $('.hero-preview__name', preview);
        const row = preview.closest('.hero-preview-row');
        const nameInput = preview.dataset.heroName
            ? document.getElementById(preview.dataset.heroName)
            : null;
        const fileInput = row ? $('[data-hero-file]', row) : null;
        const restore = row ? $('[data-hero-restore]', row) : null;

        if (nameInput && nameEl) {
            const sync = () => {
                const val = nameInput.value.trim();
                nameEl.textContent = val || 'Your name';
                nameEl.classList.toggle('hero-preview__name--empty', !val);
            };
            nameInput.addEventListener('input', sync);
            sync();
        }

        if (fileInput && img) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = () => {
                    img.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        if (restore && img) {
            restore.addEventListener('change', () => {
                if (restore.checked) img.src = '/nasir.jpg';
            });
        }
    }

    /* ----------------------------------------------------------------------
       Feature card form (type panels, image previews, carousel removal)
       ---------------------------------------------------------------------- */
    function initCardForm() {
        const typeSelect = $('[data-card-type]');
        if (!typeSelect) return;

        const panels = $$('[data-card-panel]');

        function applyType() {
            const type = typeSelect.value;
            panels.forEach((p) => {
                p.hidden = p.dataset.cardPanel !== type;
            });
        }

        typeSelect.addEventListener('change', applyType);
        applyType();

        const imageFile = $('[data-card-image-file]');
        const imagePreview = $('[data-card-image-preview]');
        if (imageFile && imagePreview) {
            imageFile.addEventListener('change', () => {
                const file = imageFile.files && imageFile.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = () => {
                    imagePreview.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        const imageRemove = $('[data-card-image-remove]');
        const imagePreviewWrap = $('[data-card-image-preview-wrap]');
        if (imageRemove && imagePreviewWrap) {
            imageRemove.addEventListener('change', () => {
                imagePreviewWrap.style.opacity = imageRemove.checked ? '0.35' : '1';
            });
        }

        const carouselFiles = $('[data-carousel-files]');
        const carouselHint = carouselFiles ? carouselFiles.closest('.field').querySelector('.field__hint') : null;
        if (carouselFiles && carouselHint) {
            const existing = $$('[data-carousel-remove]').length;
            if (existing) {
                carouselHint.textContent = `${existing} existing slide${existing > 1 ? 's' : ''} — add more or tick Remove.`;
            }
            carouselFiles.addEventListener('change', () => {
                const n = carouselFiles.files.length;
                if (n) {
                    carouselHint.textContent = `${n} new slide${n > 1 ? 's' : ''} selected to add.`;
                } else if (existing) {
                    carouselHint.textContent = `${existing} existing slide${existing > 1 ? 's' : ''} — add more or tick Remove.`;
                } else {
                    carouselHint.textContent = 'Add slides (up to 12).';
                }
            });
        }

        $$('[data-carousel-remove]').forEach((item) => {
            const cb = item.querySelector('input[type=checkbox]');
            if (!cb) return;
            cb.addEventListener('change', () => {
                item.classList.toggle('carousel-existing__item--removing', cb.checked);
            });
        });
    }

    /* ----------------------------------------------------------------------
       Init
       ---------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        initSidebar();
        initNavDropdown();
        initToasts();
        initIconPicker();
        initRichText();
        initConfirmModal();
        initCopyButtons();
        initCharts();
        initRepeaters();
        initHeroPreview();
        initCardForm();
        initFormLoading();
        initContactsList();
        initContactsSearch();
    });
})();