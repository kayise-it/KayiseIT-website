/**
 * KiSpaceGraphMover — unified graph mover. Migration approved: this module now owns
 * graph pose + path for the home space canvas (blue wall + green floor instances);
 * the legacy BlueWallGraph / GreenFloorGraph factories are gone.
 *
 * One instance = one graph. Instances share NO state.
 * Path shape comes only from that instance’s anchor points.
 * Pose offsets (x, y, z) move the whole path independently on each axis.
 * Pointer + touch both drive the same axis handlers (mobile-friendly).
 */
(function (root, factory) {
    var api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api;
    }
    root.KiSpaceGraphMover = api;
})(typeof window !== 'undefined' ? window : globalThis, function () {
    'use strict';

    var AXIS = { X: 'x', Y: 'y', Z: 'z' };
    var HANDLE_ROLES = { x: 'moveX', y: 'moveY', z: 'moveZ' };

    function isFiniteNumber(n) {
        return typeof n === 'number' && isFinite(n);
    }

    function clamp(n, lo, hi) {
        if (!isFiniteNumber(n)) return lo;
        return Math.max(lo, Math.min(hi, n));
    }

    function lerp(a, b, t) {
        return a + (b - a) * t;
    }

    function deepFreezePoints(pts) {
        return pts.map(function (p) {
            return Object.freeze({
                x: +p.x || 0,
                y: +p.y || 0,
                z: +p.z || 0,
                id: p.id != null ? String(p.id) : undefined,
                label: p.label != null ? String(p.label) : undefined
            });
        });
    }

    function normalizeBounds(bounds) {
        var b = bounds || {};
        return {
            x: [isFiniteNumber(b.x && b.x[0]) ? b.x[0] : -2.5, isFiniteNumber(b.x && b.x[1]) ? b.x[1] : 2.5],
            y: [isFiniteNumber(b.y && b.y[0]) ? b.y[0] : -1.25, isFiniteNumber(b.y && b.y[1]) ? b.y[1] : 1.25],
            z: [isFiniteNumber(b.z && b.z[0]) ? b.z[0] : 1.25, isFiniteNumber(b.z && b.z[1]) ? b.z[1] : 15]
        };
    }

    /**
     * Arc-length table over control points (polyline). Path is fully defined by points.
     */
    function buildArcTable(points) {
        var pts = points.slice();
        if (pts.length === 0) pts = [{ x: 0, y: 0, z: 15 }];
        if (pts.length === 1) pts = [pts[0], { x: pts[0].x, y: pts[0].y, z: pts[0].z }];
        var dist = [0];
        var i;
        for (i = 1; i < pts.length; i++) {
            var dx = pts[i].x - pts[i - 1].x;
            var dy = pts[i].y - pts[i - 1].y;
            var dz = pts[i].z - pts[i - 1].z;
            dist.push(dist[i - 1] + Math.hypot(dx, dy, dz));
        }
        return { pts: pts, dist: dist, total: dist[dist.length - 1] || 1 };
    }

    function sampleArcTable(table, t) {
        var target = clamp(t, 0, 1) * table.total;
        var lo = 0;
        var hi = table.dist.length - 1;
        while (lo < hi) {
            var mid = (lo + hi) >> 1;
            if (table.dist[mid] < target) lo = mid + 1;
            else hi = mid;
        }
        var i = Math.max(1, lo);
        var d0 = table.dist[i - 1];
        var d1 = table.dist[i];
        var span = Math.max(1e-9, d1 - d0);
        var f = (target - d0) / span;
        var a = table.pts[i - 1];
        var b = table.pts[i];
        return {
            x: lerp(a.x, b.x, f),
            y: lerp(a.y, b.y, f),
            z: lerp(a.z, b.z, f),
            t: clamp(t, 0, 1),
            segment: i - 1
        };
    }

    /**
     * Unified pointer/touch controller. Pointer Events preferred; touch* mirrored
     * onto the same handlers so mobile works even without PointerEvent.
     */
    function createAxisPointerBridge(options) {
        var opts = options || {};
        var onDown = typeof opts.onDown === 'function' ? opts.onDown : function () {};
        var onMove = typeof opts.onMove === 'function' ? opts.onMove : function () {};
        var onUp = typeof opts.onUp === 'function' ? opts.onUp : function () {};
        var activeId = null;
        var activeTouchId = null;

        function pointFromClient(clientX, clientY, pointerId, source) {
            return {
                clientX: clientX,
                clientY: clientY,
                pointerId: pointerId,
                source: source || 'pointer'
            };
        }

        function handleDown(pt, event) {
            if (activeId != null) return false;
            activeId = pt.pointerId;
            onDown(pt, event);
            return true;
        }

        function handleMove(pt, event) {
            if (activeId == null || pt.pointerId !== activeId) return false;
            onMove(pt, event);
            return true;
        }

        function handleUp(pt, event) {
            if (activeId == null || (pt.pointerId != null && pt.pointerId !== activeId)) return false;
            activeId = null;
            activeTouchId = null;
            onUp(pt, event);
            return true;
        }

        function onPointerDown(e) {
            if (e.button != null && e.button !== 0) return;
            if (handleDown(pointFromClient(e.clientX, e.clientY, e.pointerId, 'pointer'), e)) {
                try {
                    if (e.currentTarget && e.currentTarget.setPointerCapture) {
                        e.currentTarget.setPointerCapture(e.pointerId);
                    }
                } catch (err) { /* ignore */ }
                if (e.cancelable) e.preventDefault();
            }
        }

        function onPointerMove(e) {
            if (handleMove(pointFromClient(e.clientX, e.clientY, e.pointerId, 'pointer'), e)) {
                if (e.cancelable) e.preventDefault();
            }
        }

        function onPointerUp(e) {
            handleUp(pointFromClient(e.clientX, e.clientY, e.pointerId, 'pointer'), e);
        }

        function touchPoint(touch) {
            return pointFromClient(touch.clientX, touch.clientY, touch.identifier, 'touch');
        }

        function onTouchStart(e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            if (activeTouchId != null) return;
            var t = e.changedTouches[0];
            activeTouchId = t.identifier;
            if (handleDown(touchPoint(t), e)) {
                if (e.cancelable) e.preventDefault();
            }
        }

        function onTouchMove(e) {
            if (activeTouchId == null || !e.changedTouches) return;
            var i;
            for (i = 0; i < e.changedTouches.length; i++) {
                var t = e.changedTouches[i];
                if (t.identifier === activeTouchId) {
                    if (handleMove(touchPoint(t), e) && e.cancelable) e.preventDefault();
                    break;
                }
            }
        }

        function onTouchEnd(e) {
            if (activeTouchId == null || !e.changedTouches) return;
            var i;
            for (i = 0; i < e.changedTouches.length; i++) {
                var t = e.changedTouches[i];
                if (t.identifier === activeTouchId) {
                    handleUp(touchPoint(t), e);
                    break;
                }
            }
        }

        function attach(el) {
            if (!el || typeof el.addEventListener !== 'function') {
                return function detach() {};
            }
            el.addEventListener('pointerdown', onPointerDown);
            el.addEventListener('pointermove', onPointerMove);
            el.addEventListener('pointerup', onPointerUp);
            el.addEventListener('pointercancel', onPointerUp);
            el.addEventListener('touchstart', onTouchStart, { passive: false });
            el.addEventListener('touchmove', onTouchMove, { passive: false });
            el.addEventListener('touchend', onTouchEnd);
            el.addEventListener('touchcancel', onTouchEnd);
            return function detach() {
                el.removeEventListener('pointerdown', onPointerDown);
                el.removeEventListener('pointermove', onPointerMove);
                el.removeEventListener('pointerup', onPointerUp);
                el.removeEventListener('pointercancel', onPointerUp);
                el.removeEventListener('touchstart', onTouchStart);
                el.removeEventListener('touchmove', onTouchMove);
                el.removeEventListener('touchend', onTouchEnd);
                el.removeEventListener('touchcancel', onTouchEnd);
                activeId = null;
                activeTouchId = null;
            };
        }

        return {
            attach: attach,
            isActive: function () { return activeId != null; },
            // Exposed for unit tests without a DOM.
            _test: {
                handleDown: handleDown,
                handleMove: handleMove,
                handleUp: handleUp
            }
        };
    }

    /**
     * Shift-drag Z scaling for an element attached to this graph path.
     * Range: zFar (centre / VP) → zFront (full front). No artificial early stop.
     */
    function createShiftZScaler(options) {
        var opts = options || {};
        var zFar = isFiniteNumber(opts.zFar) ? opts.zFar : 15;
        var zFront = isFiniteNumber(opts.zFront) ? opts.zFront : 1.25;
        // Ensure front is the nearer value (smaller world-z in this scene).
        var zMin = Math.min(zFar, zFront);
        var zMax = Math.max(zFar, zFront);
        var z = clamp(isFiniteNumber(opts.z) ? opts.z : zMax, zMin, zMax);
        var drag = null;
        var pixelsPerUnit = isFiniteNumber(opts.pixelsPerUnit) ? opts.pixelsPerUnit : 48;

        function getZ() { return z; }

        function setZ(next) {
            z = clamp(next, zMin, zMax);
            return z;
        }

        function begin(clientX, clientY, shiftKey) {
            if (!shiftKey) return false;
            drag = { x0: clientX, y0: clientY, z0: z };
            return true;
        }

        function move(clientX, clientY) {
            if (!drag) return z;
            // Drag toward viewer (typically up / toward screen centre from below-left cards)
            // decreases world-z (forward). Radial: use vertical primary + slight horizontal.
            var dy = drag.y0 - clientY;
            var dx = clientX - drag.x0;
            var along = dy + dx * 0.15;
            return setZ(drag.z0 - along / pixelsPerUnit);
        }

        function end() {
            drag = null;
            return z;
        }

        function isDragging() { return drag != null; }

        return {
            getZ: getZ,
            setZ: setZ,
            begin: begin,
            move: move,
            end: end,
            isDragging: isDragging,
            range: { min: zMin, max: zMax, front: zMin, center: zMax }
        };
    }

    /**
     * Create one independent graph mover.
     * options: {
     *   id, points: [{x,y,z}], pose?: {x,y,z},
     *   bounds?: { x:[lo,hi], y:[lo,hi], z:[lo,hi] },
     *   projectWorldPoint?: (wx,wy,wz,ox,oy) => {x,y}
     * }
     */
    function createGraphMover(options) {
        var opts = options || {};
        var id = opts.id != null ? String(opts.id) : 'graph';
        var bounds = normalizeBounds(opts.bounds);
        var points = deepFreezePoints(Array.isArray(opts.points) ? opts.points : []);
        if (points.length < 2) {
            points = deepFreezePoints([
                { x: 0, y: 0, z: bounds.z[1], id: id + '-vp', label: 'vp' },
                { x: -0.5, y: 0, z: bounds.z[0], id: id + '-near', label: 'near' }
            ]);
        }
        var pose = {
            x: clamp(opts.pose && opts.pose.x, bounds.x[0], bounds.x[1]),
            y: clamp(opts.pose && opts.pose.y, bounds.y[0], bounds.y[1]),
            z: clamp(opts.pose && opts.pose.z, bounds.z[0], bounds.z[1])
        };
        // z pose here is an additive world-z offset along the path’s native z.
        // For mover “translate Z”, we offset sample z by (pose.z - identity).
        // Default pose.z = 0 means “no extra Z shift”; bounds.z for offset use a delta range.
        // Reinterpret: pose.x/y/z are pure offsets; clamp offsets to bounds as axis ranges.
        pose.x = isFiniteNumber(opts.pose && opts.pose.x) ? clamp(opts.pose.x, bounds.x[0], bounds.x[1]) : 0;
        pose.y = isFiniteNumber(opts.pose && opts.pose.y) ? clamp(opts.pose.y, bounds.y[0], bounds.y[1]) : 0;
        pose.z = isFiniteNumber(opts.pose && opts.pose.z) ? clamp(opts.pose.z, -14, 14) : 0;

        var offsetZBounds = [-14, 14];
        var arc = buildArcTable(points);
        // True when the arc already has pose baked in and the first point pinned at the VP.
        var arcPosed = false;
        var projectWorldPoint = typeof opts.projectWorldPoint === 'function' ? opts.projectWorldPoint : null;
        var axisDrag = null;
        var listeners = [];

        function isVanishingAnchor(p, index) {
            if (!p || index !== 0) return false;
            if (p.label === 'vp') return true;
            return Math.abs(p.x) < 1e-9 && Math.abs(p.y) < 1e-9;
        }

        /**
         * Graphs that start at the vanishing point keep that anchor at world (0, 0)
         * so it projects to the screen centre. Pose is applied to the other control
         * points before the arc is built, so the centre segment stays one straight line.
         */
        function rebuildArc() {
            var pinVp = isVanishingAnchor(points[0], 0);
            if (!pinVp) {
                arc = buildArcTable(points);
                arcPosed = false;
                return;
            }
            var posed = points.map(function (p, i) {
                if (i === 0) {
                    return { x: 0, y: 0, z: Math.max(0.2, p.z), id: p.id, label: p.label };
                }
                return {
                    x: p.x + pose.x,
                    y: p.y + pose.y,
                    z: Math.max(0.2, p.z + pose.z),
                    id: p.id,
                    label: p.label
                };
            });
            arc = buildArcTable(posed);
            arcPosed = true;
        }
        rebuildArc();

        function emit(type, detail) {
            var i;
            for (i = 0; i < listeners.length; i++) {
                if (listeners[i].type === type) listeners[i].fn(detail);
            }
        }

        function on(type, fn) {
            if (typeof fn !== 'function') return function () {};
            var rec = { type: type, fn: fn };
            listeners.push(rec);
            return function off() {
                listeners = listeners.filter(function (r) { return r !== rec; });
            };
        }

        function getPose() {
            return { x: pose.x, y: pose.y, z: pose.z };
        }

        function setAxis(axis, value) {
            var a = String(axis || '').toLowerCase();
            if (!isFiniteNumber(value)) return getPose();
            if (a === AXIS.X) pose.x = clamp(value, bounds.x[0], bounds.x[1]);
            else if (a === AXIS.Y) pose.y = clamp(value, bounds.y[0], bounds.y[1]);
            else if (a === AXIS.Z) pose.z = clamp(value, offsetZBounds[0], offsetZBounds[1]);
            else return getPose();
            rebuildArc();
            emit('pose', getPose());
            return getPose();
        }

        function applyAxisDelta(axis, delta) {
            var a = String(axis || '').toLowerCase();
            if (!isFiniteNumber(delta)) return getPose();
            if (a === AXIS.X) return setAxis(AXIS.X, pose.x + delta);
            if (a === AXIS.Y) return setAxis(AXIS.Y, pose.y + delta);
            if (a === AXIS.Z) return setAxis(AXIS.Z, pose.z + delta);
            return getPose();
        }

        function transformPoint(p) {
            return {
                x: p.x + pose.x,
                y: p.y + pose.y,
                z: Math.max(0.2, p.z + pose.z),
                t: p.t,
                segment: p.segment,
                graph: id
            };
        }

        /** Sample path at t∈[0,1]. VP-pinned graphs already carry pose in the arc. */
        function samplePath(t) {
            var p = sampleArcTable(arc, t);
            if (arcPosed) {
                p.graph = id;
                return p;
            }
            return transformPoint(p);
        }

        function stroke(steps) {
            var n = Math.max(8, steps || 64);
            var out = [];
            var i;
            for (i = 0; i <= n; i++) out.push(samplePath(i / n));
            return out;
        }

        function getPoints() {
            return points.slice();
        }

        function setPoints(nextPoints) {
            if (!Array.isArray(nextPoints) || nextPoints.length < 2) return getPoints();
            points = deepFreezePoints(nextPoints);
            rebuildArc();
            emit('points', getPoints());
            return getPoints();
        }

        function handleWorldPos(axis) {
            var tip = samplePath(1);
            var mid = samplePath(0.5);
            if (axis === AXIS.X) return { x: tip.x, y: tip.y, z: tip.z, role: HANDLE_ROLES.x, axis: AXIS.X };
            if (axis === AXIS.Y) return { x: tip.x, y: tip.y, z: tip.z, role: HANDLE_ROLES.y, axis: AXIS.Y };
            return { x: mid.x, y: mid.y, z: mid.z, role: HANDLE_ROLES.z, axis: AXIS.Z };
        }

        function getHandles(ox, oy) {
            var axes = [AXIS.X, AXIS.Y, AXIS.Z];
            return axes.map(function (a) {
                var w = handleWorldPos(a);
                var scr = null;
                if (projectWorldPoint && isFiniteNumber(ox) && isFiniteNumber(oy)) {
                    scr = projectWorldPoint(w.x, w.y, w.z, ox, oy);
                }
                return {
                    id: id + '-' + a,
                    graph: id,
                    axis: a,
                    role: w.role,
                    worldX: w.x,
                    worldY: w.y,
                    worldZ: w.z,
                    x: scr ? scr.x : null,
                    y: scr ? scr.y : null,
                    interactive: true
                };
            });
        }

        function beginAxisDrag(axis, clientX, clientY) {
            var a = String(axis || '').toLowerCase();
            if (a !== AXIS.X && a !== AXIS.Y && a !== AXIS.Z) return false;
            axisDrag = {
                axis: a,
                x0: clientX,
                y0: clientY,
                pose0: getPose()
            };
            return true;
        }

        function moveAxisDrag(clientX, clientY, sensitivity) {
            if (!axisDrag) return getPose();
            var sens = isFiniteNumber(sensitivity) ? sensitivity : 0.004;
            var dx = clientX - axisDrag.x0;
            var dy = clientY - axisDrag.y0;
            if (axisDrag.axis === AXIS.X) setAxis(AXIS.X, axisDrag.pose0.x + dx * sens);
            else if (axisDrag.axis === AXIS.Y) setAxis(AXIS.Y, axisDrag.pose0.y + dy * sens);
            else if (axisDrag.axis === AXIS.Z) {
                // Toward viewer (drag up) → decrease world-z offset (forward).
                setAxis(AXIS.Z, axisDrag.pose0.z - dy * sens);
            }
            return getPose();
        }

        function endAxisDrag() {
            axisDrag = null;
            return getPose();
        }

        var pointerBridge = createAxisPointerBridge({
            onDown: function () {},
            onMove: function (pt) {
                if (axisDrag) moveAxisDrag(pt.clientX, pt.clientY);
            },
            onUp: function () { endAxisDrag(); }
        });

        function attachAxisHandle(el, axis) {
            var a = String(axis || '').toLowerCase();
            return createAxisPointerBridge({
                onDown: function (pt, e) {
                    beginAxisDrag(a, pt.clientX, pt.clientY);
                    if (e && e.cancelable) e.preventDefault();
                },
                onMove: function (pt) { moveAxisDrag(pt.clientX, pt.clientY); },
                onUp: function () { endAxisDrag(); }
            }).attach(el);
        }

        var shiftZ = createShiftZScaler({
            zFar: bounds.z[1],
            zFront: bounds.z[0],
            z: bounds.z[1]
        });

        return {
            id: id,
            AXIS: AXIS,
            getPose: getPose,
            setAxis: setAxis,
            applyAxisDelta: applyAxisDelta,
            samplePath: samplePath,
            stroke: stroke,
            getPoints: getPoints,
            setPoints: setPoints,
            getHandles: getHandles,
            beginAxisDrag: beginAxisDrag,
            moveAxisDrag: moveAxisDrag,
            endAxisDrag: endAxisDrag,
            attachAxisHandle: attachAxisHandle,
            createPointerBridge: createAxisPointerBridge,
            shiftZ: shiftZ,
            on: on,
            bounds: {
                x: bounds.x.slice(),
                y: bounds.y.slice(),
                z: bounds.z.slice(),
                offsetZ: offsetZBounds.slice()
            },
            // Test hooks (safe: no secrets; numbers only).
            _test: {
                pointerBridge: pointerBridge,
                transformPoint: transformPoint,
                arcTotal: function () { return arc.total; }
            }
        };
    }

    /**
     * Deterministic self-test. Returns { ok, results[] }. No DOM required.
     */
    function selfTest() {
        var results = [];
        function check(name, cond, detail) {
            results.push({ name: name, ok: !!cond, detail: detail || '' });
        }

        // 1) Independent instances — no shared pose/points.
        var blue = createGraphMover({
            id: 'blue',
            points: [
                { x: 0, y: 0, z: 15 },
                { x: -0.4, y: -0.2, z: 6 },
                { x: -0.8, y: 0, z: 1.25 }
            ]
        });
        var green = createGraphMover({
            id: 'green',
            points: [
                { x: 0, y: 0, z: 15 },
                { x: -0.3, y: 0.3, z: 6 },
                { x: 0.2, y: 0.5, z: 1.25 }
            ]
        });
        blue.setAxis('x', 0.5);
        blue.setAxis('y', -0.2);
        blue.setAxis('z', 0.3);
        check('no-shared-pose', green.getPose().x === 0 && green.getPose().y === 0 && green.getPose().z === 0,
            'green pose after blue move: ' + JSON.stringify(green.getPose()));
        check('blue-pose-set', blue.getPose().x === 0.5 && blue.getPose().y === -0.2 && Math.abs(blue.getPose().z - 0.3) < 1e-9,
            JSON.stringify(blue.getPose()));

        // 2) Axis independence — X move does not change Y/Z, etc.
        var g2 = createGraphMover({ id: 'axis', points: [{ x: 0, y: 0, z: 15 }, { x: 1, y: 0, z: 1.25 }] });
        g2.setAxis('x', 0.4);
        var pAfterX = g2.getPose();
        check('axis-x-only', pAfterX.x === 0.4 && pAfterX.y === 0 && pAfterX.z === 0, JSON.stringify(pAfterX));
        g2.setAxis('y', 0.25);
        var pAfterY = g2.getPose();
        check('axis-y-only', pAfterY.x === 0.4 && pAfterY.y === 0.25 && pAfterY.z === 0, JSON.stringify(pAfterY));
        g2.setAxis('z', -0.5);
        var pAfterZ = g2.getPose();
        check('axis-z-only', pAfterZ.x === 0.4 && pAfterZ.y === 0.25 && pAfterZ.z === -0.5, JSON.stringify(pAfterZ));

        // 3) Path defined by points — sample endpoints match transformed anchors.
        var pathPts = [
            { x: 1, y: 2, z: 10 },
            { x: 3, y: 4, z: 5 },
            { x: 5, y: 6, z: 2 }
        ];
        var gm = createGraphMover({ id: 'path', points: pathPts, pose: { x: 0.1, y: -0.2, z: 0.5 } });
        var s0 = gm.samplePath(0);
        var s1 = gm.samplePath(1);
        check('path-start-from-points', Math.abs(s0.x - 1.1) < 1e-9 && Math.abs(s0.y - 1.8) < 1e-9 && Math.abs(s0.z - 10.5) < 1e-9,
            JSON.stringify(s0));
        check('path-end-from-points', Math.abs(s1.x - 5.1) < 1e-9 && Math.abs(s1.y - 5.8) < 1e-9 && Math.abs(s1.z - 2.5) < 1e-9,
            JSON.stringify(s1));

        // 4) Last point can reach centre (t=0 at VP / first anchor) and front (t=1).
        check('reach-center-t0', s0.z >= 10, 'z=' + s0.z);
        check('reach-front-t1', s1.z <= 3, 'z=' + s1.z);

        // 5) Touch/pointer bridge — synthetic touch sequence drives axis drag.
        var touchGraph = createGraphMover({ id: 'touch', points: [{ x: 0, y: 0, z: 15 }, { x: 0, y: 0, z: 1.25 }] });
        var moved = [];
        var bridge = createAxisPointerBridge({
            onDown: function (pt) {
                touchGraph.beginAxisDrag('x', pt.clientX, pt.clientY);
                moved.push('down');
            },
            onMove: function (pt) {
                touchGraph.moveAxisDrag(pt.clientX, pt.clientY, 0.01);
                moved.push('move');
            },
            onUp: function () {
                touchGraph.endAxisDrag();
                moved.push('up');
            }
        });
        bridge._test.handleDown({ clientX: 100, clientY: 100, pointerId: 7, source: 'touch' });
        bridge._test.handleMove({ clientX: 140, clientY: 100, pointerId: 7, source: 'touch' });
        bridge._test.handleUp({ clientX: 140, clientY: 100, pointerId: 7, source: 'touch' });
        check('touch-sequence', moved.join(',') === 'down,move,up', moved.join(','));
        check('touch-axis-x-delta', Math.abs(touchGraph.getPose().x - 0.4) < 1e-9, JSON.stringify(touchGraph.getPose()));

        // 6) Clamp / security — NaN / Infinity ignored (pose unchanged); finite out-of-range clamped.
        var secure = createGraphMover({ id: 'sec', points: [{ x: 0, y: 0, z: 15 }, { x: 0, y: 0, z: 1.25 }] });
        secure.setAxis('x', 0.2);
        secure.setAxis('x', Infinity);
        secure.setAxis('y', NaN);
        secure.applyAxisDelta('z', 'nope');
        check('reject-non-finite', secure.getPose().x === 0.2 && secure.getPose().y === 0 && secure.getPose().z === 0,
            'pose unchanged on bad input: ' + JSON.stringify(secure.getPose()));
        secure.setAxis('x', 99);
        check('clamp-overflow-x', secure.getPose().x === 2.5, 'x=' + secure.getPose().x);
        check('nan-y-unchanged', secure.getPose().y === 0, 'y=' + secure.getPose().y);

        // 7) Shift-Z scaler reaches full front (drag up / toward viewer) and centre (drag down).
        var scaler = createShiftZScaler({ zFar: 15, zFront: 1.25, z: 8, pixelsPerUnit: 10 });
        scaler.begin(0, 100, true);
        var zFrontHit = scaler.move(0, 100 - 1000); // drag up → forward (smaller world-z)
        check('shift-z-reaches-front', Math.abs(zFrontHit - 1.25) < 1e-9, 'z=' + zFrontHit);
        scaler.end();
        scaler.setZ(1.25);
        scaler.begin(0, 100, true);
        var zCenterHit = scaler.move(0, 100 + 1000); // drag down → back to centre/VP
        check('shift-z-reaches-center', Math.abs(zCenterHit - 15) < 1e-9, 'z=' + zCenterHit);

        // 8) Handles expose X, Y, and Z for both graphs.
        check('blue-has-xyz-handles', blue.getHandles().length === 3 &&
            blue.getHandles().map(function (h) { return h.axis; }).join('') === 'xyz', 'handles ok');
        check('green-has-xyz-handles', green.getHandles().length === 3, 'count=' + green.getHandles().length);

        // 9) Mutating blue points does not change green points.
        blue.setPoints([{ x: 9, y: 9, z: 9 }, { x: 8, y: 8, z: 8 }]);
        check('points-isolated', green.getPoints()[0].x === 0 && green.getPoints()[1].x === -0.3,
            JSON.stringify(green.getPoints()[0]));

        var ok = results.every(function (r) { return r.ok; });
        return { ok: ok, results: results, passed: results.filter(function (r) { return r.ok; }).length, total: results.length };
    }

    return {
        AXIS: AXIS,
        createGraphMover: createGraphMover,
        createAxisPointerBridge: createAxisPointerBridge,
        createShiftZScaler: createShiftZScaler,
        selfTest: selfTest
    };
});
