/**
 * KiPerspectiveGrid — one-point perspective guide:
 *   • Slice rays from the centre VP, aimed through the outer depth-rect perimeter
 *     so every ray hits every nested rectangle edge (shared depth structure)
 *   • Horizon + VP marker
 *   • Nested axis-aligned rectangles (depth planes) evenly spaced in 1/z recession
 *
 * Slice ids stay `slice-0`…`slice-N` with unit x/y on each ray.
 */
(function (root, factory) {
    var api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api;
    }
    root.KiPerspectiveGrid = api;
})(typeof window !== 'undefined' ? window : globalThis, function () {
    'use strict';

    var DEFAULT_SLICE_COUNT = 24;
    var DEFAULT_DEPTH_LAYERS = 30;

    /**
     * Perspective recession with equal world-z steps (z = 1…n).
     * Screen scale = zNear/z → 1, 1/2, 1/3, …, 1/n so gaps tighten toward the VP.
     * Corners stay on VP→screen-corner rays by construction.
     */
    function buildEvenDepthZs(n) {
        var zs = [];
        var count = Math.max(1, n | 0);
        for (var k = 0; k < count; k++) {
            zs.push(1 + k);
        }
        return zs;
    }

    var DEFAULT_DEPTH_ZS = buildEvenDepthZs(DEFAULT_DEPTH_LAYERS);

    function rayToCanvasEdge(ox, oy, nx, ny, w, h) {
        var t = Infinity;
        if (nx > 1e-8) t = Math.min(t, (w - ox) / nx);
        if (nx < -1e-8) t = Math.min(t, (0 - ox) / nx);
        if (ny > 1e-8) t = Math.min(t, (h - oy) / ny);
        if (ny < -1e-8) t = Math.min(t, (0 - oy) / ny);
        if (!isFinite(t) || t <= 0) t = Math.hypot(w, h);
        return { x: ox + nx * t, y: oy + ny * t, t: t };
    }

    /** Four vanishing lines: VP → screen corners (TL, TR, BL, BR). */
    function screenCornerVanishingLines(ox, oy, w, h) {
        var corners = [
            { id: 'tl', x: 0, y: 0 },
            { id: 'tr', x: w, y: 0 },
            { id: 'bl', x: 0, y: h },
            { id: 'br', x: w, y: h }
        ];
        return corners.map(function (c) {
            var dx = c.x - ox;
            var dy = c.y - oy;
            var len = Math.hypot(dx, dy) || 1;
            return {
                id: c.id,
                x0: ox,
                y0: oy,
                x1: c.x,
                y1: c.y,
                nx: dx / len,
                ny: dy / len
            };
        });
    }

    /**
     * Sample all depth-rect corners (screen-scaled about VP).
     * Each corner is a scalar of a screen-corner vector → lies on that vanishing line.
     */
    function sampleDepthRectCorners(ox, oy, w, h, layers, scaleFn) {
        var out = [];
        var n = Math.max(1, layers | 0);
        for (var d = 0; d < n; d++) {
            var scale = typeof scaleFn === 'function' ? scaleFn(d) : ((n - d) / n);
            var hw = (w * 0.5) * scale;
            var hh = (h * 0.5) * scale;
            out.push({
                layer: d,
                scale: scale,
                tl: { x: ox - hw, y: oy - hh, line: 'tl' },
                tr: { x: ox + hw, y: oy - hh, line: 'tr' },
                bl: { x: ox - hw, y: oy + hh, line: 'bl' },
                br: { x: ox + hw, y: oy + hh, line: 'br' }
            });
        }
        return out;
    }

    /** Perpendicular distance from point to infinite line through (x0,y0) along (nx,ny). */
    function distPointToRay(px, py, x0, y0, nx, ny) {
        var dx = px - x0;
        var dy = py - y0;
        return Math.abs(dx * ny - dy * nx);
    }

    /** Two division points that trisect VP→corner (at 1/3 and 2/3). */
    function trisectionMarksForLine(line) {
        return [1 / 3, 2 / 3].map(function (u) {
            return {
                lineId: line.id,
                u: u,
                x: line.x0 + (line.x1 - line.x0) * u,
                y: line.y0 + (line.y1 - line.y0) * u
            };
        });
    }

    function collectTrisectionMarks(lines) {
        var marks = [];
        for (var i = 0; i < lines.length; i++) {
            var pair = trisectionMarksForLine(lines[i]);
            marks.push(pair[0], pair[1]);
        }
        return marks;
    }

    /** Horizon half-rays on the x-axis (VP → left / right screen edge). */
    function screenAxisVanishingLines(ox, oy, w, h) {
        return [
            { id: 'ml', x0: ox, y0: oy, x1: 0, y1: oy },
            { id: 'mr', x0: ox, y0: oy, x1: w, y1: oy }
        ].map(function (L) {
            var dx = L.x1 - L.x0;
            var dy = L.y1 - L.y0;
            var len = Math.hypot(dx, dy) || 1;
            L.nx = dx / len;
            L.ny = dy / len;
            return L;
        });
    }

    /**
     * Label radial vanishing lines R1…Rn near each line’s outer tip,
     * nudged toward the top-right of that tip (readable over the starfield).
     * Includes corner radials and x-axis (horizon) half-rays.
     */
    function drawRadialVanishingLineLabels(ctx, lines, canvasW, canvasH) {
        if (!ctx || !lines || !lines.length) return [];
        var ordered = lines.slice().sort(function (a, b) {
            return Math.atan2(a.ny, a.nx) - Math.atan2(b.ny, b.nx);
        });
        var fontFamily = (typeof getComputedStyle === 'function' && typeof document !== 'undefined' && document.body)
            ? (getComputedStyle(document.body).fontFamily || 'sans-serif')
            : 'sans-serif';
        var pad = 18;
        var labels = [];
        ctx.save();
        ctx.font = '600 12px ' + fontFamily;
        ctx.textAlign = 'left';
        ctx.textBaseline = 'bottom';
        for (var i = 0; i < ordered.length; i++) {
            var L = ordered[i];
            var text = 'R' + (i + 1);
            // Outer tip of the ray (screen edge / outer depth corner).
            var tipX = L.x1;
            var tipY = L.y1;
            // Sit just inside the tip (toward VP), then nudge top-right of that tip.
            var ux = L.x0 - L.x1;
            var uy = L.y0 - L.y1;
            var ulen = Math.hypot(ux, uy) || 1;
            ux /= ulen;
            uy /= ulen;
            var lx = tipX + ux * 28 + 10;
            var ly = tipY + uy * 28 - 8;
            if (canvasW != null && canvasH != null) {
                if (lx < pad) lx = pad;
                if (lx > canvasW - pad) lx = canvasW - pad;
                if (ly < pad) ly = pad;
                if (ly > canvasH - pad) ly = canvasH - pad;
            }
            ctx.lineWidth = 3;
            ctx.strokeStyle = 'rgba(0,0,0,0.7)';
            ctx.fillStyle = '#ffffff';
            ctx.strokeText(text, lx, ly);
            ctx.fillText(text, lx, ly);
            labels.push({ id: text, lineId: L.id, x: lx, y: ly, tipX: tipX, tipY: tipY });
        }
        ctx.restore();
        if (typeof window !== 'undefined') {
            window.__kiRadialLineLabels = labels;
        }
        return labels;
    }

    function drawCornerVanishingLinesWithTrisections(ctx, lines, canvasW, canvasH) {
        if (!ctx || !lines || !lines.length) return;
        ctx.save();
        ctx.setLineDash([]);
        ctx.lineCap = 'round';
        ctx.lineWidth = 2;
        ctx.strokeStyle = 'rgba(255,255,255,0.45)';
        for (var i = 0; i < lines.length; i++) {
            var L = lines[i];
            ctx.beginPath();
            ctx.moveTo(L.x0, L.y0);
            ctx.lineTo(L.x1, L.y1);
            ctx.stroke();
        }
        // Trisect marks: small ticks perpendicular to each vanishing line.
        var marks = collectTrisectionMarks(lines);
        ctx.lineWidth = 2;
        ctx.strokeStyle = 'rgba(255,255,255,0.85)';
        ctx.fillStyle = 'rgba(255,255,255,0.9)';
        for (var m = 0; m < marks.length; m++) {
            var mark = marks[m];
            var line = null;
            for (var j = 0; j < lines.length; j++) {
                if (lines[j].id === mark.lineId) { line = lines[j]; break; }
            }
            var nx = line ? -line.ny : 0;
            var ny = line ? line.nx : 1;
            var half = 6;
            ctx.beginPath();
            ctx.moveTo(mark.x - nx * half, mark.y - ny * half);
            ctx.lineTo(mark.x + nx * half, mark.y + ny * half);
            ctx.stroke();
            ctx.beginPath();
            ctx.arc(mark.x, mark.y, 2.25, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.restore();
        // R labels: corner radials + x-axis (horizon) half-rays.
        var labelLines = lines.slice();
        if (canvasW != null && canvasH != null && lines.length) {
            var ox = lines[0].x0;
            var oy = lines[0].y0;
            var axis = screenAxisVanishingLines(ox, oy, canvasW, canvasH);
            for (var a = 0; a < axis.length; a++) labelLines.push(axis[a]);
        }
        drawRadialVanishingLineLabels(ctx, labelLines, canvasW, canvasH);
    }

    /**
     * Point on the axis-aligned rect perimeter (centre-origin), evenly by arc length.
     * t∈[0,1) starts at right-mid (hw,0) and walks counter-clockwise — so t=0.5 is left-mid.
     */
    function pointOnRectPerimeter(hw, hh, t) {
        var peri = 2 * (2 * hw + 2 * hh);
        var d = ((t % 1) + 1) % 1 * peri;
        // right edge: (hw, 0) → (hw, -hh) → … up then around
        var rightLen = hh;           // (hw,0) → (hw,-hh)
        var topLen = 2 * hw;         // (hw,-hh) → (-hw,-hh)
        var leftLen = 2 * hh;        // (-hw,-hh) → (-hw,hh)
        var bottomLen = 2 * hw;      // (-hw,hh) → (hw,hh)
        var rightLowerLen = hh;      // (hw,hh) → (hw,0)
        if (d <= rightLen) {
            return { x: hw, y: 0 - d };
        }
        d -= rightLen;
        if (d <= topLen) {
            return { x: hw - d, y: -hh };
        }
        d -= topLen;
        if (d <= leftLen) {
            return { x: -hw, y: -hh + d };
        }
        d -= leftLen;
        if (d <= bottomLen) {
            return { x: -hw + d, y: hh };
        }
        d -= bottomLen;
        return { x: hw, y: hh - d };
    }

    function create(options) {
        options = options || {};
        var sliceCount = options.sliceCount || DEFAULT_SLICE_COUNT;
        var depthLayers = options.depthLayers || DEFAULT_DEPTH_LAYERS;
        var depthZs = (options.depthZs && options.depthZs.length === depthLayers)
            ? options.depthZs.slice()
            : buildEvenDepthZs(depthLayers);
        var enabled = options.enabled !== false;
        var showLabels = options.showLabels !== false;
        // Grid = nested depth rectangles. Lines = vanishing rays, ticks, labels, horizon.
        var showGrid = options.showGrid != null
            ? !!options.showGrid
            : options.showDepthRects !== false;
        var showLines = options.showLines !== false;
        // Coloured card paths and the runway stroke in front of each card.
        var showAnimationLines = options.showAnimationLines !== false;
        var slices = [];
        var host = options.host || null;

        function syncHost() {
            if (!host) return;
            host.hidden = !enabled;
            host.setAttribute('data-ki-perspective-enabled', enabled ? '1' : '0');
            host.setAttribute('data-ki-perspective-slices', String(sliceCount));
            host.setAttribute('data-ki-perspective-depths', String(depthLayers));
            host.setAttribute('data-ki-perspective-depth-rects', showGrid ? '1' : '0');
            host.setAttribute('data-ki-perspective-grid-visible', showGrid ? '1' : '0');
            host.setAttribute('data-ki-perspective-lines', showLines ? '1' : '0');
            host.setAttribute('data-ki-perspective-animation-lines', showAnimationLines ? '1' : '0');
        }

        function setEnabled(on) {
            enabled = !!on;
            syncHost();
            return enabled;
        }

        function isEnabled() {
            return enabled;
        }

        function setShowGrid(on) {
            showGrid = !!on;
            syncHost();
            return showGrid;
        }

        function toggleGrid() {
            return setShowGrid(!showGrid);
        }

        function setShowLines(on) {
            showLines = !!on;
            syncHost();
            return showLines;
        }

        function toggleLines() {
            return setShowLines(!showLines);
        }

        function setShowAnimationLines(on) {
            showAnimationLines = !!on;
            syncHost();
            return showAnimationLines;
        }

        function toggleAnimationLines() {
            return setShowAnimationLines(!showAnimationLines);
        }

        function buildSlices(originX, originY, width, height) {
            // Equal-angle base keeps slice-11/12/13 stable for card posing.
            // Then snap four rays to the screen-corner diagonals so every nested
            // depth rect (scaled about the VP from the screen frame) shares those edges.
            var step = (Math.PI * 2) / sliceCount;
            var hw = width * 0.5;
            var hh = height * 0.5;
            slices = [];
            for (var i = 0; i < sliceCount; i++) {
                var ang = i * step;
                var nx = Math.cos(ang);
                var ny = Math.sin(ang);
                var tip = rayToCanvasEdge(originX, originY, nx, ny, width, height);
                var edgeHit = rayHitAxisAlignedRect(0, 0, hw, hh, nx, ny);
                slices.push({
                    id: 'slice-' + i,
                    index: i,
                    x: nx,
                    y: ny,
                    angle: ang,
                    angleStart: ang,
                    angleEnd: ang + step,
                    nx: nx,
                    ny: ny,
                    endX: tip.x,
                    endY: tip.y,
                    vpX: originX,
                    vpY: originY,
                    reach: tip.t,
                    edgeX: originX + (edgeHit ? edgeHit.x : nx * hw),
                    edgeY: originY + (edgeHit ? edgeHit.y : ny * hh),
                    isCorner: false
                });
            }
            // Screen-corner rays (outer depth rect = full canvas). Skip 11/12/13 (card lane).
            var cornerDirs = [
                { x: hw, y: -hh },
                { x: -hw, y: -hh },
                { x: -hw, y: hh },
                { x: hw, y: hh }
            ];
            var reserved = { 11: 1, 12: 1, 13: 1 };
            var used = {};
            for (var c = 0; c < cornerDirs.length; c++) {
                var cx = cornerDirs[c].x;
                var cy = cornerDirs[c].y;
                var clen = Math.hypot(cx, cy) || 1;
                var cnx = cx / clen;
                var cny = cy / clen;
                var best = -1;
                var bestDot = -2;
                for (var s = 0; s < slices.length; s++) {
                    if (reserved[s] || used[s]) continue;
                    var dot = slices[s].nx * cnx + slices[s].ny * cny;
                    if (dot > bestDot) {
                        bestDot = dot;
                        best = s;
                    }
                }
                if (best < 0) continue;
                used[best] = 1;
                var ctip = rayToCanvasEdge(originX, originY, cnx, cny, width, height);
                slices[best].nx = cnx;
                slices[best].ny = cny;
                slices[best].x = cnx;
                slices[best].y = cny;
                slices[best].angle = Math.atan2(cny, cnx);
                slices[best].endX = ctip.x;
                slices[best].endY = ctip.y;
                slices[best].reach = ctip.t;
                slices[best].edgeX = originX + cx;
                slices[best].edgeY = originY + cy;
                slices[best].isCorner = true;
            }
            if (typeof window !== 'undefined') {
                window.__kiPerspectiveSlices = slices;
            }
            syncHost();
            return slices;
        }

        /** Ray from origin along (nx,ny) → hit on axis-aligned rect ±hw/±hh (centre-local). */
        function rayHitAxisAlignedRect(ox, oy, hw, hh, nx, ny) {
            var t = Infinity;
            if (nx > 1e-8) t = Math.min(t, (hw - ox) / nx);
            if (nx < -1e-8) t = Math.min(t, (-hw - ox) / nx);
            if (ny > 1e-8) t = Math.min(t, (hh - oy) / ny);
            if (ny < -1e-8) t = Math.min(t, (-hh - oy) / ny);
            if (!isFinite(t) || t <= 0) return null;
            return { x: ox + nx * t, y: oy + ny * t, t: t };
        }

        function getSlices() {
            return slices;
        }

        function getSlice(idOrIndex) {
            if (typeof idOrIndex === 'number') return slices[idOrIndex] || null;
            for (var i = 0; i < slices.length; i++) {
                if (slices[i].id === idOrIndex) return slices[i];
            }
            return null;
        }

        function depthScale(k) {
            var zNear = depthZs[0];
            var z = depthZs[Math.max(0, Math.min(depthLayers - 1, k))];
            return zNear / z;
        }

        function depthStyle(k) {
            var t = depthLayers <= 1 ? 0 : k / (depthLayers - 1);
            return {
                lineWidth: 1.9 - t * 1.15,
                alpha: 0.42 - t * 0.28
            };
        }

        /**
         * Depth rect in the screen frame: scale=1 → corners at the four canvas corners;
         * smaller scales recede toward the VP (perspective of those same corners).
         */
        function drawDepthRect(ctx, originX, originY, width, height, scale, style) {
            var hw = (width * 0.5) * scale;
            var hh = (height * 0.5) * scale;
            if (hw < 2 || hh < 2) return;
            ctx.lineWidth = style.lineWidth;
            ctx.strokeStyle = 'rgba(255,255,255,' + style.alpha + ')';
            ctx.strokeRect(originX - hw, originY - hh, hw * 2, hh * 2);
        }

        function draw(ctx, originX, originY, width, height) {
            if (!enabled || !ctx || width < 2 || height < 2) return slices;
            buildSlices(originX, originY, width, height);

            ctx.save();
            ctx.lineCap = 'round';
            ctx.lineJoin = 'miter';
            ctx.setLineDash([]);

            // Only the four screen-corner vanishing lines (no faint/equal-angle rays).
            // Slice data is still built above for card posing (11/12/13).
            var vanishLines = screenCornerVanishingLines(originX, originY, width, height);
            if (typeof window !== 'undefined') {
                window.__kiVanishingLines = vanishLines;
                window.__kiVanishingTrisections = collectTrisectionMarks(vanishLines);
                window.__kiDepthRectCornerSamples = sampleDepthRectCorners(
                    originX, originY, width, height, depthLayers, depthScale
                );
            }
            if (showLines) {
                drawCornerVanishingLinesWithTrisections(ctx, vanishLines, width, height);
            }

            // Nested depth rectangles = perspective-scaled screen frame.
            // Corners lie on the four VP→screen-corner vanishing lines by construction.
            if (showGrid) {
                for (var d = depthLayers - 1; d >= 0; d--) {
                    drawDepthRect(ctx, originX, originY, width, height, depthScale(d), depthStyle(d));
                }
            }

            // Slice endpoint labels omitted — faint equal-angle rays are not drawn.

            if (showLines) {
                ctx.lineWidth = 1.15;
                ctx.strokeStyle = 'rgba(255,255,255,0.28)';
                ctx.beginPath();
                ctx.moveTo(0, originY);
                ctx.lineTo(width, originY);
                ctx.stroke();
            }

            if (showGrid || showLines) {
                ctx.fillStyle = 'rgba(255,255,255,0.55)';
                ctx.beginPath();
                ctx.arc(originX, originY, 2.5, 0, Math.PI * 2);
                ctx.fill();
                ctx.strokeStyle = 'rgba(255,255,255,0.35)';
                ctx.beginPath();
                ctx.arc(originX, originY, 6, 0, Math.PI * 2);
                ctx.stroke();
            }

            ctx.restore();
            return slices;
        }

        /**
         * Point on a slice ray at ray-distance t (world/canvas, pre-perspective).
         */
        function sliceSpinePoint(slice, t) {
            if (!slice) return null;
            var reach = t == null ? slice.reach : t;
            return {
                x: slice.vpX + slice.nx * reach,
                y: slice.vpY + slice.ny * reach,
                t: reach,
                nx: slice.nx,
                ny: slice.ny,
                id: slice.id
            };
        }

        /**
         * Sample a polyline along a slice ray from t0 → t1 (default: VP → edge).
         * Used as the flat “hill” spine for card approach/close (slice-12).
         */
        function sampleSliceSpine(slice, t0, t1, steps) {
            if (!slice) return [];
            var a = t0 == null ? 0 : t0;
            var b = t1 == null ? slice.reach : t1;
            var n = Math.max(2, steps || 32);
            var out = [];
            for (var i = 0; i <= n; i++) {
                var u = i / n;
                out.push(sliceSpinePoint(slice, a + (b - a) * u));
            }
            return out;
        }

        function destroy() {
            slices = [];
            if (host) {
                host.removeAttribute('data-ki-perspective-enabled');
            }
            host = null;
        }

        syncHost();

        return {
            setEnabled: setEnabled,
            isEnabled: isEnabled,
            setShowGrid: setShowGrid,
            isShowGrid: function () { return showGrid; },
            toggleGrid: toggleGrid,
            setShowLines: setShowLines,
            isShowLines: function () { return showLines; },
            toggleLines: toggleLines,
            setShowAnimationLines: setShowAnimationLines,
            isShowAnimationLines: function () { return showAnimationLines; },
            toggleAnimationLines: toggleAnimationLines,
            setShowDepthRects: setShowGrid,
            sliceSpinePoint: sliceSpinePoint,
            sampleSliceSpine: sampleSliceSpine,
            buildSlices: buildSlices,
            getSlices: getSlices,
            getSlice: getSlice,
            depthZs: depthZs.slice(),
            depthLayers: depthLayers,
            sliceCount: sliceCount,
            draw: draw,
            destroy: destroy
        };
    }

    /**
     * Eight world-space corners of an axis-aligned cube centred at (cx,cy,cz).
     * Index bits: 1=x+, 2=y+, 4=z+.
     */
    function worldCubeCorners(cx, cy, cz, half) {
        var h = Math.max(1e-6, half || 0.1);
        var out = [];
        var i;
        for (i = 0; i < 8; i++) {
            out.push({
                wx: cx + ((i & 1) ? h : -h),
                wy: cy + ((i & 2) ? h : -h),
                wz: cz + ((i & 4) ? h : -h)
            });
        }
        return out;
    }

    var CUBE_EDGES = [
        [0, 1], [1, 3], [3, 2], [2, 0],
        [4, 5], [5, 7], [7, 6], [6, 4],
        [0, 4], [1, 5], [2, 6], [3, 7]
    ];

    var CUBE_FACES = [
        { idx: [0, 1, 3, 2], nx: 0, ny: 0, nz: -1 }, // z−
        { idx: [4, 5, 7, 6], nx: 0, ny: 0, nz: 1 },  // z+
        { idx: [0, 1, 5, 4], nx: 0, ny: -1, nz: 0 }, // y−
        { idx: [2, 3, 7, 6], nx: 0, ny: 1, nz: 0 },  // y+
        { idx: [0, 2, 6, 4], nx: -1, ny: 0, nz: 0 }, // x−
        { idx: [1, 3, 7, 5], nx: 1, ny: 0, nz: 0 }   // x+
    ];

    /** Default key light: upper-left, slightly toward camera (world −Z). */
    var CUBE_LIGHT = { x: -0.55, y: -0.75, z: -0.35 };

    function parseRgba(str, fallback) {
        var m = String(str || '').match(/rgba?\(\s*([\d.]+)\s*,\s*([\d.]+)\s*,\s*([\d.]+)(?:\s*,\s*([\d.]+))?\s*\)/i);
        if (!m) return fallback || { r: 168, g: 85, b: 247, a: 0.92 };
        return {
            r: +m[1],
            g: +m[2],
            b: +m[3],
            a: m[4] != null ? +m[4] : 1
        };
    }

    function shadeFaceRgba(base, nx, ny, nz, light) {
        var L = light || CUBE_LIGHT;
        var len = Math.hypot(L.x, L.y, L.z) || 1;
        var lx = L.x / len;
        var ly = L.y / len;
        var lz = L.z / len;
        var ndotl = Math.max(0, nx * lx + ny * ly + nz * lz);
        // Ambient + diffuse — lit faces lift, back faces stay darker.
        var lit = 0.28 + 0.72 * ndotl;
        var r = Math.round(Math.min(255, base.r * lit + (ndotl > 0.85 ? 28 : 0)));
        var g = Math.round(Math.min(255, base.g * lit + (ndotl > 0.85 ? 22 : 0)));
        var b = Math.round(Math.min(255, base.b * lit + (ndotl > 0.85 ? 18 : 0)));
        return 'rgba(' + r + ', ' + g + ', ' + b + ', ' + base.a + ')';
    }

    /**
     * Draw a small world-space cube via one-point projection.
     * Per-face Lambert shading so the box reads as a volume.
     * Visual marker only — no hit targets.
     */
    function drawWorldCube(ctx, projectFn, cx, cy, cz, half, style) {
        if (!ctx || typeof projectFn !== 'function') return null;
        var st = style || {};
        var corners = worldCubeCorners(cx, cy, cz, half);
        var scr = [];
        var i;
        for (i = 0; i < corners.length; i++) {
            var p = projectFn(corners[i].wx, corners[i].wy, corners[i].wz);
            scr.push({
                x: p.x,
                y: p.y,
                z: corners[i].wz
            });
        }
        var base = parseRgba(st.fill, { r: 168, g: 85, b: 247, a: 0.92 });
        var light = st.light || CUBE_LIGHT;
        // Faces far → near (painter) with directional shading.
        var faces = CUBE_FACES.map(function (face) {
            var idx = face.idx;
            var avgZ = (scr[idx[0]].z + scr[idx[1]].z + scr[idx[2]].z + scr[idx[3]].z) * 0.25;
            return {
                idx: idx,
                z: avgZ,
                fill: shadeFaceRgba(base, face.nx, face.ny, face.nz, light)
            };
        }).sort(function (a, b) { return b.z - a.z; });
        var stroke = st.stroke || 'rgba(192, 132, 252, 0.95)';
        var lineWidth = st.lineWidth == null ? 1.25 : st.lineWidth;
        var glow = typeof st.glow === 'number' ? Math.max(0, Math.min(1, st.glow)) : 0;
        ctx.save();
        if (st.shadowBlur || glow > 0) {
            ctx.shadowBlur = st.shadowBlur != null ? st.shadowBlur : (4 + glow * 16);
            ctx.shadowColor = st.shadowColor || ('rgba(192, 132, 252, ' + (0.25 + glow * 0.5) + ')');
        }
        for (i = 0; i < faces.length; i++) {
            var f = faces[i].idx;
            ctx.beginPath();
            ctx.moveTo(scr[f[0]].x, scr[f[0]].y);
            ctx.lineTo(scr[f[1]].x, scr[f[1]].y);
            ctx.lineTo(scr[f[2]].x, scr[f[2]].y);
            ctx.lineTo(scr[f[3]].x, scr[f[3]].y);
            ctx.closePath();
            ctx.fillStyle = faces[i].fill;
            ctx.fill();
        }
        ctx.strokeStyle = stroke;
        ctx.lineWidth = lineWidth;
        ctx.lineJoin = 'round';
        for (i = 0; i < CUBE_EDGES.length; i++) {
            var e = CUBE_EDGES[i];
            ctx.beginPath();
            ctx.moveTo(scr[e[0]].x, scr[e[0]].y);
            ctx.lineTo(scr[e[1]].x, scr[e[1]].y);
            ctx.stroke();
        }
        ctx.shadowBlur = 0;
        ctx.restore();
        return { corners: scr, z: cz };
    }

    /**
     * Small cone in world space. axis 'y' points up (negative world Y); axis 'z' points toward the viewer (smaller Z).
     */
    function drawWorldCone(ctx, projectFn, cx, cy, cz, axis, style) {
        if (!ctx || typeof projectFn !== 'function') return;
        var st = style || {};
        var len = typeof st.length === 'number' ? st.length : 0.16;
        var radius = typeof st.radius === 'number' ? st.radius : 0.045;
        var ax = 0;
        var ay = 0;
        var az = 0;
        if (axis === 'z') az = -1;
        else ay = -1;
        var tip = { x: cx + ax * len, y: cy + ay * len, z: Math.max(0.2, cz + az * len) };
        var ux = ay !== 0 ? 1 : 1;
        var uy = ay !== 0 ? 0 : 0;
        var uz = ay !== 0 ? 0 : 0;
        if (axis === 'z') {
            ux = 1;
            uy = 0;
            uz = 0;
        }
        var vx = ay * uz - az * uy;
        var vy = az * ux - ax * uz;
        var vz = ax * uy - ay * ux;
        if (Math.hypot(vx, vy, vz) < 1e-6) {
            vx = 0;
            vy = 1;
            vz = 0;
        }
        var n = 6;
        var ring = [];
        var i;
        for (i = 0; i < n; i++) {
            var t = (i / n) * Math.PI * 2;
            var c = Math.cos(t);
            var s = Math.sin(t);
            ring.push(projectFn(
                cx + (ux * c + vx * s) * radius,
                cy + (uy * c + vy * s) * radius,
                Math.max(0.2, cz + (uz * c + vz * s) * radius)
            ));
        }
        var tipS = projectFn(tip.x, tip.y, tip.z);
        var fill = st.fill || (axis === 'z' ? 'rgba(251, 191, 36, 0.95)' : 'rgba(34, 211, 238, 0.95)');
        ctx.save();
        ctx.beginPath();
        for (i = 0; i < n; i++) {
            var a = ring[i];
            var b = ring[(i + 1) % n];
            ctx.moveTo(tipS.x, tipS.y);
            ctx.lineTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.closePath();
        }
        ctx.fillStyle = fill;
        ctx.fill();
        ctx.restore();
    }

    return {
        create: create,
        rayToCanvasEdge: rayToCanvasEdge,
        buildEvenDepthZs: buildEvenDepthZs,
        pointOnRectPerimeter: pointOnRectPerimeter,
        screenCornerVanishingLines: screenCornerVanishingLines,
        sampleDepthRectCorners: sampleDepthRectCorners,
        distPointToRay: distPointToRay,
        trisectionMarksForLine: trisectionMarksForLine,
        collectTrisectionMarks: collectTrisectionMarks,
        screenAxisVanishingLines: screenAxisVanishingLines,
        drawRadialVanishingLineLabels: drawRadialVanishingLineLabels,
        drawCornerVanishingLinesWithTrisections: drawCornerVanishingLinesWithTrisections,
        worldCubeCorners: worldCubeCorners,
        drawWorldCube: drawWorldCube,
        drawWorldCone: drawWorldCone,
        DEFAULT_SLICE_COUNT: DEFAULT_SLICE_COUNT,
        DEFAULT_DEPTH_LAYERS: DEFAULT_DEPTH_LAYERS,
        DEFAULT_DEPTH_ZS: DEFAULT_DEPTH_ZS.slice()
    };
});
