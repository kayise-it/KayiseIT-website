/**
 * Shared d3-org-chart canvas for admin staff + public About page.
 * Mount with KayiseOrganogram.mount(config); call .init() when the panel becomes visible.
 */
(function (window) {
    'use strict';

    const ROOT_ID = 'root';
    const instances = Object.create(null);

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function cloneEmployees(list) {
        return JSON.parse(JSON.stringify(list || []));
    }

    function createInstance(config) {
        const id = String(config.id || 'organogram');
        const root = document.querySelector('[data-organogram-root="' + id + '"]');
        const chartEl = document.getElementById(id + '-chart');
        const emptyEl = document.getElementById(id + '-empty');
        const statusEl = document.getElementById(id + '-status');
        const hintEl = document.getElementById(id + '-hint');
        const promoteBtn = document.getElementById(id + '-promote');
        const fitBtn = document.getElementById(id + '-fit');
        const expandBtn = document.getElementById(id + '-expand');

        let employees = cloneEmployees(config.employees || []);
        let snapshot = cloneEmployees(employees);
        let chart = null;
        let selectedId = null;
        let saveTimer = null;
        let initialized = false;
        const editable = !!config.editable;
        const zoomable = config.zoomable !== false;
        const saveUrl = config.saveUrl || '';
        const csrf = config.csrf
            || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            || '';
        const rootName = config.rootName || 'KAYISE IT';
        const rootTitle = config.rootTitle || 'Organisation';
        const defaultHint = config.hint
            || (editable
                ? 'Click a person, then click their new manager. Use “Make top-level” to clear a manager. Zoom and pan the chart as needed.'
                : (zoomable
                    ? 'Reporting structure for the team. Zoom and pan to explore.'
                    : 'Reporting structure for the team.'));

        function setStatus(message, state) {
            if (!statusEl) return;
            statusEl.textContent = message || '';
            statusEl.classList.toggle('is-error', state === 'error');
            statusEl.classList.toggle('is-ok', state === 'ok');
        }

        function isRoot(employee) {
            return employee.manager_id === null || employee.manager_id === '' || employee.manager_id === undefined;
        }

        function titleLooksLikeLeader(employee) {
            const title = String(employee.job_title || '').toLowerCase();
            return title.includes('ceo')
                || title.includes('founder')
                || title.includes('managing director')
                || title.includes('executive director');
        }

        /** Only real leadership sits under the org root — not interns / unassigned staff. */
        function isOrgTopLevel(employee) {
            return isRoot(employee) && titleLooksLikeLeader(employee);
        }

        function primaryLeader() {
            const leaders = employees.filter(isOrgTopLevel)
                .sort((a, b) => (a.sort_order - b.sort_order) || String(a.first_name).localeCompare(String(b.first_name)));
            if (leaders.length) return leaders[0];

            // Fallback: null-manager person who already has the most reports
            const roots = employees.filter(isRoot);
            if (!roots.length) return null;
            return roots.slice().sort((a, b) => {
                const ca = employees.filter((e) => Number(e.manager_id) === Number(a.id)).length;
                const cb = employees.filter((e) => Number(e.manager_id) === Number(b.id)).length;
                if (cb !== ca) return cb - ca;
                return (a.sort_order - b.sort_order) || String(a.first_name).localeCompare(String(b.first_name));
            })[0];
        }

        function childrenOf(managerId) {
            return employees
                .filter((e) => {
                    if (managerId === null || managerId === '' || managerId === ROOT_ID) return isRoot(e);
                    return Number(e.manager_id) === Number(managerId);
                })
                .sort((a, b) => (a.sort_order - b.sort_order) || String(a.first_name).localeCompare(String(b.first_name)));
        }

        function employeeDisplayName(employee) {
            return `${employee.first_name || ''} ${employee.last_name || ''}`.trim() || 'Staff';
        }

        /** Chart parent only — does not rewrite saved manager_id. */
        function chartParentId(employee) {
            if (employee.manager_id !== null && employee.manager_id !== '' && employee.manager_id !== undefined) {
                return String(employee.manager_id);
            }
            if (isOrgTopLevel(employee)) {
                return ROOT_ID;
            }
            const leader = primaryLeader();
            if (leader && Number(leader.id) !== Number(employee.id)) {
                return String(leader.id);
            }
            return ROOT_ID;
        }

        function getDescendantIds(employeeId, list) {
            const ids = [];
            const queue = list.filter((e) => Number(e.manager_id) === Number(employeeId)).map((e) => e.id);
            while (queue.length) {
                const current = queue.shift();
                if (ids.includes(current)) continue;
                ids.push(current);
                list.filter((e) => Number(e.manager_id) === Number(current)).forEach((e) => queue.push(e.id));
            }
            return ids;
        }

        function wouldCreateCycle(employeeId, managerId, list) {
            if (managerId === null || managerId === '' || managerId === ROOT_ID) return false;
            if (Number(employeeId) === Number(managerId)) return true;
            return getDescendantIds(employeeId, list).includes(Number(managerId));
        }

        function toChartData() {
            const ordered = [];
            const walk = (managerId) => {
                childrenOf(managerId).forEach((e) => {
                    ordered.push(e);
                    walk(e.id);
                });
            };
            walk(null);

            const people = (ordered.length ? ordered : employees).map((e) => ({
                id: String(e.id),
                parentId: chartParentId(e),
                name: employeeDisplayName(e),
                title: e.job_title || 'No title',
                image: e.profile_picture_url || '',
                initials: e.initials || '?',
                view_url: e.view_url || '',
                isRoot: false,
            }));

            return [
                {
                    id: ROOT_ID,
                    parentId: '',
                    name: rootName,
                    title: rootTitle,
                    image: '',
                    initials: 'KI',
                    view_url: '',
                    isRoot: true,
                },
                ...people,
            ];
        }

        function assignmentsFromEmployees() {
            const assignments = [];
            const visit = (managerId) => {
                childrenOf(managerId).forEach((e, index) => {
                    assignments.push({
                        id: e.id,
                        manager_id: managerId === null || managerId === ROOT_ID ? null : Number(managerId),
                        sort_order: index,
                    });
                    visit(e.id);
                });
            };
            visit(null);
            const seen = new Set(assignments.map((a) => a.id));
            employees.forEach((e) => {
                if (!seen.has(e.id)) {
                    assignments.push({ id: e.id, manager_id: null, sort_order: 0 });
                }
            });
            return assignments;
        }

        function persist(assignments) {
            if (!editable || !saveUrl) return Promise.resolve();
            setStatus('Saving…');
            return fetch(saveUrl, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ assignments }),
            })
                .then(async (response) => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const message = data.message
                            || (data.errors && Object.values(data.errors).flat().join(' '))
                            || 'Could not save organogram.';
                        throw new Error(message);
                    }
                    snapshot = cloneEmployees(employees);
                    setStatus('Saved', 'ok');
                    setTimeout(() => setStatus(''), 2000);
                })
                .catch((err) => {
                    employees = cloneEmployees(snapshot);
                    selectedId = null;
                    updatePromoteButton();
                    render(false);
                    setStatus(err.message || 'Save failed', 'error');
                    if (window.Swal) {
                        Swal.fire({ icon: 'error', title: 'Organogram', text: err.message || 'Save failed' });
                    } else {
                        alert(err.message || 'Save failed');
                    }
                });
        }

        function scheduleSave() {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(() => persist(assignmentsFromEmployees()), 200);
        }

        function updatePromoteButton() {
            if (!promoteBtn) return;
            const selected = employees.find((e) => String(e.id) === String(selectedId));
            promoteBtn.disabled = !selected || isRoot(selected);
        }

        function updateHint() {
            if (!hintEl) return;
            if (!editable) {
                hintEl.textContent = defaultHint;
                return;
            }
            if (!selectedId) {
                hintEl.textContent = defaultHint;
                return;
            }
            const selected = employees.find((e) => String(e.id) === String(selectedId));
            const name = selected ? employeeDisplayName(selected) : 'Selected person';
            hintEl.textContent = `${name} selected — click a manager to reassign, or use “Make top-level”. Click them again to clear selection.`;
        }

        function setManager(employeeId, managerId) {
            if (!editable) return;

            if (wouldCreateCycle(employeeId, managerId, employees)) {
                setStatus('That move would create a reporting cycle.', 'error');
                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid move',
                        text: 'A person cannot report to themselves or to someone in their team.',
                    });
                }
                return;
            }

            const employee = employees.find((e) => Number(e.id) === Number(employeeId));
            if (!employee) return;

            const previousManager = employee.manager_id;
            const nextManager = managerId === null || managerId === ROOT_ID ? null : Number(managerId);
            if (Number(previousManager) === Number(nextManager) || (previousManager == null && nextManager == null)) {
                selectedId = null;
                updatePromoteButton();
                updateHint();
                render(false);
                return;
            }

            const siblings = childrenOf(nextManager);
            employee.manager_id = nextManager;
            employee.sort_order = siblings.length;
            selectedId = null;
            updatePromoteButton();
            updateHint();
            render(false);
            scheduleSave();
        }

        function handleNodeClick(nodeId) {
            const nodeKey = String(nodeId);
            if (nodeKey === ROOT_ID) {
                if (editable && selectedId) {
                    setManager(selectedId, null);
                }
                return;
            }

            if (!editable) return;

            if (!selectedId) {
                selectedId = nodeKey;
                updatePromoteButton();
                updateHint();
                render(false);
                return;
            }

            if (String(selectedId) === nodeKey) {
                selectedId = null;
                updatePromoteButton();
                updateHint();
                render(false);
                return;
            }

            setManager(selectedId, nodeKey);
        }

        function nodeContent(d) {
            const data = d.data;
            const selected = String(data.id) === String(selectedId);
            const width = d.width || 240;
            const height = d.height || 88;
            const border = selected ? '2px solid #183ea4' : (data.isRoot ? '1px solid #183ea4' : '1px solid #e5e7eb');
            const bg = data.isRoot ? '#183ea4' : '#ffffff';
            const nameColor = data.isRoot ? '#ffffff' : '#0f172a';
            const titleColor = data.isRoot ? 'rgba(255,255,255,0.85)' : '#64748b';
            const shadow = selected
                ? '0 0 0 3px rgba(24,62,164,0.2)'
                : '0 1px 2px rgba(15,23,42,0.04)';

            const avatar = data.isRoot
                ? `<div style="flex-shrink:0;width:40px;height:40px;border-radius:9999px;background:rgba(255,255,255,0.18);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:12px;">${escapeHtml(data.initials)}</div>`
                : (data.image
                    ? `<img src="${escapeHtml(data.image)}" alt="" style="flex-shrink:0;width:40px;height:40px;border-radius:9999px;object-fit:cover;display:block;">`
                    : `<div style="flex-shrink:0;width:40px;height:40px;border-radius:9999px;background:#f0f4ff;color:#183ea4;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:12px;">${escapeHtml(data.initials)}</div>`);

            const editLink = !data.isRoot && editable && data.view_url
                ? `<a href="${escapeHtml(data.view_url)}" onclick="event.stopPropagation()" style="flex-shrink:0;color:#183ea4;font-size:12px;font-weight:600;text-decoration:none;">Edit</a>`
                : '';

            return `
                <div style="box-sizing:border-box;width:${width}px;height:${height}px;padding:12px;display:flex;align-items:center;gap:12px;background:${bg};border:${border};border-radius:12px;box-shadow:${shadow};overflow:hidden;">
                    ${avatar}
                    <div style="min-width:0;flex:1;">
                        <div style="font-size:14px;font-weight:600;color:${nameColor};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.25;">${escapeHtml(data.name)}</div>
                        <div style="font-size:12px;color:${titleColor};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.25;margin-top:2px;">${escapeHtml(data.title)}</div>
                    </div>
                    ${editLink}
                </div>
            `;
        }

        function ensureChart() {
            if (chart) return chart;
            const OrgChartCtor = (typeof d3 !== 'undefined' && d3.OrgChart) || window.OrgChart;
            if (!OrgChartCtor || !chartEl) {
                setStatus('Chart library failed to load.', 'error');
                return null;
            }

            chart = new OrgChartCtor()
                .container(chartEl)
                .svgHeight(Math.max(chartEl.clientHeight || 520, 480))
                .nodeId((d) => d.id)
                .parentNodeId((d) => d.parentId || null)
                .compact(false)
                .layout('top')
                .nodeWidth(() => 240)
                .nodeHeight(() => 88)
                .childrenMargin(() => 56)
                .siblingsMargin(() => 24)
                .neighbourMargin(() => 32)
                .compactMarginBetween(() => 24)
                .compactMarginPair(() => 40)
                .initialExpandLevel(99)
                .nodeContent(nodeContent)
                .onNodeClick((node) => {
                    const nodeId = node && typeof node === 'object'
                        ? (node.data?.id ?? node.id)
                        : node;
                    handleNodeClick(nodeId);
                });

            // Frontend-only: lock scale so wheel / pinch cannot zoom.
            if (!zoomable && typeof chart.scaleExtent === 'function') {
                chart.scaleExtent([1, 1]);
            }

            return chart;
        }

        function lockZoomInteractions() {
            if (zoomable || !chartEl) return;
            chartEl.classList.add('organogram-chart--no-zoom');
            const svg = chartEl.querySelector('svg');
            if (!svg || typeof d3 === 'undefined') return;
            // Keep fit/pan transform API, but block user zoom gestures.
            d3.select(svg)
                .on('wheel.zoom', null)
                .on('mousewheel.zoom', null)
                .on('DOMMouseScroll.zoom', null)
                .on('dblclick.zoom', null);
            try {
                const behavior = chart?.getChartState?.()?.zoomBehavior;
                if (behavior && typeof behavior.filter === 'function') {
                    behavior.filter((event) => {
                        if (event.type === 'wheel') return false;
                        if (event.type === 'dblclick') return false;
                        if (event.type === 'touchstart' && event.touches && event.touches.length > 1) return false;
                        return true;
                    });
                }
            } catch (e) {}
        }

        function fit() {
            try {
                chart?.fit();
            } catch (e) {}
        }

        function render(shouldFit) {
            if (!employees.length) {
                emptyEl?.classList.remove('hidden');
                chartEl?.classList.add('hidden');
                return;
            }
            emptyEl?.classList.add('hidden');
            chartEl?.classList.remove('hidden');

            const instance = ensureChart();
            if (!instance || !chartEl) return;

            const data = toChartData();
            data.forEach((d) => { d._expanded = true; });

            instance
                .svgHeight(Math.max(chartEl.clientHeight || 520, 480))
                .data(data)
                .render()
                .expandAll();

            lockZoomInteractions();

            if (shouldFit !== false) {
                requestAnimationFrame(() => {
                    fit();
                    lockZoomInteractions();
                });
            }
        }

        function bindControls() {
            fitBtn?.addEventListener('click', () => fit());
            expandBtn?.addEventListener('click', () => {
                try {
                    const data = chart?.data() || [];
                    data.forEach((d) => { d._expanded = true; });
                    chart?.data(data).render().expandAll();
                    requestAnimationFrame(() => fit());
                } catch (e) {}
            });
            promoteBtn?.addEventListener('click', () => {
                if (!selectedId) return;
                setManager(selectedId, null);
            });

            if (typeof ResizeObserver !== 'undefined' && chartEl) {
                let resizeTimer = null;
                const observer = new ResizeObserver(() => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(() => {
                        if (!chart || chartEl.classList.contains('hidden')) return;
                        try {
                            chart.svgHeight(Math.max(chartEl.clientHeight || 520, 480));
                            fit();
                        } catch (e) {}
                    }, 120);
                });
                observer.observe(chartEl);
            }
        }

        function init() {
            if (!root) return;
            if (!initialized) {
                snapshot = cloneEmployees(employees);
                bindControls();
                initialized = true;
            }
            updatePromoteButton();
            updateHint();
            requestAnimationFrame(() => render(true));
        }

        return {
            id,
            init,
            fit,
            render,
            setEmployees(next) {
                employees = cloneEmployees(next || []);
                snapshot = cloneEmployees(employees);
                selectedId = null;
                render(true);
            },
        };
    }

    window.KayiseOrganogram = {
        mount(config) {
            const id = String(config.id || 'organogram');
            const instance = createInstance(config);
            instances[id] = instance;
            if (config.autoInit !== false) {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', () => instance.init(), { once: true });
                } else {
                    instance.init();
                }
            }
            return instance;
        },
        get(id) {
            return instances[String(id)] || null;
        },
        init(id) {
            instances[String(id)]?.init();
        },
        fit(id) {
            instances[String(id)]?.fit();
        },
    };
})(window);
