/**
 * KiSpaceGraphs — occlusion and draw order only.
 * Pose, path, and axis drag live in KiSpaceGraphMover. Canvas markers only
 * choose X, Y, or Z and forward the pointer to that mover.
 */
(function (root, factory) {
    var api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api;
    }
    root.KiSpaceGraphs = api;
})(typeof window !== 'undefined' ? window : globalThis, function () {
    'use strict';

    /**
     * Split a polyline into behind/front runs vs card occluders.
     * World-z: smaller = closer to viewer. Segment is "front" when its mid Z is
     * closer than a card that covers the mid screen point.
     * pts: [{x,y,wz|z}], cards: [{z, left, right, top, bottom}]
     */
    function partitionPolylineVsCards(pts, cards) {
        var behind = [];
        var front = [];
        if (!pts || pts.length < 2) return { behind: behind, front: front };
        var occluders = Array.isArray(cards) ? cards : [];

        function wzOf(p) {
            if (!p) return 15;
            if (typeof p.wz === 'number') return p.wz;
            if (typeof p.z === 'number') return p.z;
            return 15;
        }

        function hitsCard(x, y, c) {
            return x >= c.left && x <= c.right && y >= c.top && y <= c.bottom;
        }

        function segmentInFront(a, b) {
            var mx = (a.x + b.x) * 0.5;
            var my = (a.y + b.y) * 0.5;
            var mz = (wzOf(a) + wzOf(b)) * 0.5;
            var i;
            for (i = 0; i < occluders.length; i++) {
                var c = occluders[i];
                if (!c) continue;
                if (!hitsCard(mx, my, c) && !hitsCard(a.x, a.y, c) && !hitsCard(b.x, b.y, c)) continue;
                // Smaller world-z = closer to viewer. Coplanar-or-nearer paints IN FRONT
                // so the stroke reads as coming out of the centre past the card.
                if (mz <= (c.z || 15) + 0.05) return true;
            }
            return false;
        }

        var run = null;
        var runFront = null;
        var i;
        for (i = 0; i < pts.length - 1; i++) {
            var a = pts[i];
            var b = pts[i + 1];
            var isFront = segmentInFront(a, b);
            if (run == null || runFront !== isFront) {
                if (run && run.length >= 2) {
                    (runFront ? front : behind).push(run);
                }
                run = [a, b];
                runFront = isFront;
            } else {
                run.push(b);
            }
        }
        if (run && run.length >= 2) (runFront ? front : behind).push(run);
        return { behind: behind, front: front };
    }

    /**
     * Occlusion / render-order plan for the space canvas.
     * Order: graph lines → elements (far→near by world z) → anchors/root cubes (always top).
     * Cards may cover lines and each other; anchors must never be covered.
     *
     * items: [{ id, kind: 'line'|'element'|'anchor', z, draw }]
     */
    function composeOcclusionLayers(items) {
        var list = Array.isArray(items) ? items.slice() : [];
        var lines = [];
        var elements = [];
        var anchors = [];
        var i;
        for (i = 0; i < list.length; i++) {
            var it = list[i];
            if (!it || typeof it.draw !== 'function') continue;
            var kind = it.kind || 'element';
            if (kind === 'line') lines.push(it);
            else if (kind === 'anchor' || kind === 'root-cube' || kind === 'handle') anchors.push(it);
            else elements.push(it);
        }
        function byZFarFirst(a, b) {
            return (b.z || 0) - (a.z || 0);
        }
        lines.sort(byZFarFirst);
        elements.sort(byZFarFirst);
        // Anchors still depth-sort among themselves, but the whole group paints after elements.
        anchors.sort(byZFarFirst);
        var ordered = lines.concat(elements, anchors);
        return {
            lines: lines,
            elements: elements,
            anchors: anchors,
            ordered: ordered,
            drawAll: function () {
                var j;
                for (j = 0; j < ordered.length; j++) ordered[j].draw();
            }
        };
    }

    /**
     * Stack DOM curve-elements by world-z. Smaller world-z = closer = higher CSS z-index.
     * entries: [{ el, z }]
     */
    function stackDomElementsByWorldZ(entries, baseZ) {
        var base = typeof baseZ === 'number' ? baseZ : 1;
        var list = (entries || []).filter(function (e) { return e && e.el; });
        list.sort(function (a, b) { return (a.z || 0) - (b.z || 0); }); // near first
        var i;
        for (i = 0; i < list.length; i++) {
            // First (nearest) gets highest z-index.
            list[i].el.style.zIndex = String(base + (list.length - i));
        }
        return list.map(function (e) {
            return { id: e.id, z: e.z, cssZ: e.el.style.zIndex };
        });
    }

    /**
     * Root-cube pointer router. Does not move X, Y, or Z itself.
     * Modifier locks Z immediately. A plain drag locks X when sideways, Y when vertical,
     * then forwards every sample to onAxisDown / onAxisMove / onAxisUp (the mover).
     */
    function createCanvasMarkerZDrag(options) {
        var opts = options || {};
        var host = opts.host;
        if (!host || typeof host.addEventListener !== 'function') {
            return { destroy: function () {}, select: function () {}, deselect: function () {}, isSelected: function () { return false; } };
        }
        var onChange = typeof opts.onChange === 'function' ? opts.onChange : function () {};
        var hitTest = typeof opts.hitTest === 'function' ? opts.hitTest : function () { return false; };
        var isArmed = typeof opts.isArmed === 'function' ? opts.isArmed : function () { return true; };
        var isModifier = typeof opts.isModifier === 'function'
            ? opts.isModifier
            : function (e) { return !!(e.shiftKey || e.altKey || e.metaKey || e.ctrlKey); };

        var selected = false;
        var drag = null;
        var pointerId = null;

        function select() {
            selected = true;
            if (typeof opts.onSelect === 'function') opts.onSelect();
        }

        function deselect() {
            selected = false;
            endDrag();
            if (typeof opts.onDeselect === 'function') opts.onDeselect();
        }

        function endDrag() {
            if (drag && typeof opts.onAxisUp === 'function') opts.onAxisUp();
            drag = null;
            pointerId = null;
        }

        function forwardMove(clientX, clientY) {
            if (!drag || !drag.axis || typeof opts.onAxisMove !== 'function') return;
            opts.onAxisMove(drag.axis, clientX, clientY);
            onChange();
        }

        function clientToLocal(clientX, clientY) {
            if (typeof opts.clientToLocal === 'function') return opts.clientToLocal(clientX, clientY);
            var rect = host.getBoundingClientRect();
            return {
                x: ((clientX - rect.left) / Math.max(1e-6, rect.width)) * (opts.width || rect.width),
                y: ((clientY - rect.top) / Math.max(1e-6, rect.height)) * (opts.height || rect.height)
            };
        }

        function onPointerDown(e) {
            if (e.button != null && e.button !== 0) return;
            if (!isArmed()) return;
            var local = clientToLocal(e.clientX, e.clientY);
            if (!hitTest(local.x, local.y)) return;
            if (typeof opts.yieldTo === 'function' && opts.yieldTo(e.clientX, e.clientY)) return;
            select();
            var mod = isModifier(e);
            drag = {
                axis: mod ? 'z' : null,
                x0: e.clientX,
                y0: e.clientY
            };
            if (drag.axis && typeof opts.onAxisDown === 'function') {
                opts.onAxisDown(drag.axis, e.clientX, e.clientY);
            }
            pointerId = e.pointerId;
            try { host.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
            e.preventDefault();
            e.stopPropagation();
        }

        function onPointerMove(e) {
            if (!drag || (pointerId != null && e.pointerId !== pointerId)) return;
            if (!drag.axis) {
                var dx = e.clientX - drag.x0;
                var dy = e.clientY - drag.y0;
                if (Math.hypot(dx, dy) < 4) return;
                drag.axis = Math.abs(dx) >= Math.abs(dy) ? 'x' : 'y';
                if (typeof opts.onAxisDown === 'function') opts.onAxisDown(drag.axis, drag.x0, drag.y0);
            }
            forwardMove(e.clientX, e.clientY);
            e.preventDefault();
        }

        function onPointerUp(e) {
            if (drag && (pointerId == null || e.pointerId === pointerId)) endDrag();
        }

        host.addEventListener('pointerdown', onPointerDown, true);
        host.addEventListener('pointermove', onPointerMove, true);
        host.addEventListener('pointerup', onPointerUp, true);
        host.addEventListener('pointercancel', onPointerUp, true);

        return {
            select: select,
            deselect: deselect,
            isSelected: function () { return selected; },
            getDragAxis: function () { return drag ? drag.axis : null; },
            destroy: function () {
                host.removeEventListener('pointerdown', onPointerDown, true);
                host.removeEventListener('pointermove', onPointerMove, true);
                host.removeEventListener('pointerup', onPointerUp, true);
                host.removeEventListener('pointercancel', onPointerUp, true);
                deselect();
            }
        };
    }

    return {
        createCanvasMarkerZDrag: createCanvasMarkerZDrag,
        composeOcclusionLayers: composeOcclusionLayers,
        partitionPolylineVsCards: partitionPolylineVsCards,
        stackDomElementsByWorldZ: stackDomElementsByWorldZ
    };
});
