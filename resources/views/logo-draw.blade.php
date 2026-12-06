<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>KAYISE IT — Logo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/kayise_IT_logo_No_Background.png') }}">
    <style>
        :root {
            --ink: #071018;
            --paper: #f4f7fb;
            --signal: #7ee7f5;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background-color: var(--ink);
            background-image:
                linear-gradient(rgba(126, 231, 245, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(126, 231, 245, 0.05) 1px, transparent 1px);
            background-size: 32px 32px;
            color: var(--paper);
            font-family: ui-monospace, "Cascadia Code", "Segoe UI Mono", monospace;
        }

        .stage {
            width: min(960px, 92vw);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
        }

        .logo {
            width: 100%;
            height: auto;
            overflow: visible;
            shape-rendering: geometricPrecision;
        }

        .logo.is-complete {
            filter: drop-shadow(0 0 16px rgba(126, 231, 245, 0.28));
        }

        #machine {
            transition: opacity 400ms linear;
        }

        .logo.is-complete #machine {
            opacity: 0;
        }

        .status {
            margin: 0;
            min-height: 16px;
            font-size: 12px;
            letter-spacing: 0.14em;
            color: var(--signal);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 24px;
            min-height: 32px;
        }

        .actions a,
        .actions button {
            appearance: none;
            border: 0;
            background: transparent;
            color: rgba(244, 247, 251, 0.72);
            font: inherit;
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            padding: 8px 4px;
        }

        .actions a:hover,
        .actions button:hover,
        .actions a:focus-visible,
        .actions button:focus-visible {
            color: #ffffff;
            outline: none;
        }

        .actions button:disabled {
            opacity: 0.4;
            cursor: default;
        }

        @media (prefers-reduced-motion: reduce) {
            .logo.is-complete {
                filter: none;
            }
        }
    </style>
</head>
<body>
    <main class="stage">
        <svg class="logo" id="logo" viewBox="-28 -24 492 118" role="img" aria-label="KAYISE IT">
            <title>KAYISE IT</title>
            <defs>
                <mask id="reveal" maskUnits="userSpaceOnUse" x="-8" y="-8" width="452" height="84">
                    <rect x="-8" y="-8" width="452" height="84" fill="black"/>
                    <g id="strokes" fill="none" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round">
                        <path class="draw" data-label="ARC 01" stroke-width="7.5" d="M1.8,54.8 Q6.4,61.4 11.4,65"/>
                        <path class="draw" data-label="ARC 02" stroke-width="7.5" d="M8,42.8 Q17.6,55.2 25.4,64.2"/>
                        <path class="draw" data-label="ARC 03" stroke-width="8" d="M13.2,30.4 Q26.5,49.5 39.6,64.2"/>
                        <path class="draw" data-label="VECTOR" stroke-width="8" d="M30,13 C25,18 27,24 33,31 C41,41 48,52 52.8,63"/>
                        <path class="draw" data-label="VECTOR" stroke-width="8.5" d="M31,13.5 C40,17 49,25 56,33 C64,40 72,38 70,30 C67,20 60,11 55.4,6"/>
                        <path class="draw" data-label="VECTOR" stroke-width="9" d="M43,4.8 C49,1.8 55,0.5 60.8,1"/>
                        <path class="draw" data-label="K" stroke-width="6.8" d="M111.7,18 V47.6"/>
                        <path class="draw" data-label="K" stroke-width="6.8" d="M112.2,33.2 L132.6,18.4"/>
                        <path class="draw" data-label="K" stroke-width="6.8" d="M112.2,36.4 L133.2,47.4"/>
                        <path class="draw" data-label="A" stroke-width="6.8" d="M168.6,18.2 L155,47.6"/>
                        <path class="draw" data-label="A" stroke-width="6.8" d="M169.4,18.2 L183,47.6"/>
                        <path class="draw" data-label="A" stroke-width="6.2" d="M162.2,39.2 H176.4"/>
                        <path class="draw" data-label="Y" stroke-width="6.8" d="M200.6,17.6 L212.5,32.2"/>
                        <path class="draw" data-label="Y" stroke-width="6.8" d="M224.4,17.6 L212.5,32.2"/>
                        <path class="draw" data-label="Y" stroke-width="6.8" d="M212.5,31.4 V47.6"/>
                        <path class="draw" data-label="I" stroke-width="6.8" d="M248.2,17.6 V47.6"/>
                        <path class="draw" data-label="S" stroke-width="6.4" d="M292.2,23.4 C284,18.8 273.4,20.6 273.6,27.4 C273.8,34.4 288.4,32.6 289.4,38.8 C290.4,45.2 278,49 271.8,44.2"/>
                        <path class="draw" data-label="E" stroke-width="6.6" d="M318.6,17.8 V47.6"/>
                        <path class="draw" data-label="E" stroke-width="6" d="M318.6,19.2 H337.6"/>
                        <path class="draw" data-label="E" stroke-width="6" d="M318.6,32.5 H335.8"/>
                        <path class="draw" data-label="E" stroke-width="6" d="M318.6,46 H338.2"/>
                        <path class="draw" data-label="I" stroke-width="6.8" d="M388.1,17.6 V47.6"/>
                        <path class="draw" data-label="T" stroke-width="6.2" d="M411,19.2 H433.8"/>
                        <path class="draw" data-label="T" stroke-width="6.8" d="M422.4,19.2 V47.6"/>
                    </g>
                </mask>
            </defs>

            <g id="plate" fill="none" stroke="#7ee7f5" stroke-width="0.7" opacity="0.45">
                <path d="M-10,10 V-10 H10"/>
                <path d="M426,-10 H446 V10"/>
                <path d="M-10,56 V76 H10"/>
                <path d="M426,76 H446 V56"/>
            </g>

            <g mask="url(#reveal)" fill="#ffffff">
                <path d="M3.57,52.69,0,57c1.47,1.23,5.6,5.1,7.06,8.15h6.77C12.08,59.27,4.21,53.22,3.57,52.69Z"/>
                <path d="M9.57,40.55,6.49,45.18c.11.08,13.41,9.22,15.56,19.3l6.24,0C24.58,50,10.13,40.92,9.57,40.55Z"/>
                <path d="M14.84,28.32l-2.76,4.82c.21.12,20.63,12,24.41,31.3l6.44,0C38.66,42.73,15.77,28.85,14.84,28.32Z"/>
                <path d="M73.79,32.67a73.47,73.47,0,0,0-15.4-20.73L60.82,0,57.27.15C56.88.17,45.73,0,40.33,3.48l4.12,4.29C46.66,6.32,52,5.15,53.9,6.08L52.3,14,53.51,15A68.46,68.46,0,0,1,68.8,35.13a3.25,3.25,0,0,1,.26,2.24,2.57,2.57,0,0,1-1.59,1.09l-.54.15a6.44,6.44,0,0,1-7.07-3.23c-6.59-11.61-24.25-26-25-26.64L32.93,7.17,18.62,21.23l3,1.86c.26.15,25.24,15.79,28.54,41.17l5.72.22c-3-22.86-21.24-38.95-28.43-44.15l5.78-5.68C38,18.68,50.15,29.54,55,38.12A12,12,0,0,0,68.29,44c.29-.07.58-.15.88-.25a7.6,7.6,0,0,0,5-4.28A8.79,8.79,0,0,0,73.79,32.67Z"/>
                <path d="M129.9,48.66l-10-13.79-5.15,5.7v8.09h-6.15V16.49h6.15V32.21L129.3,16.49h7.17L124.2,30.09l13.14,18.57Z"/>
                <path d="M172.22,16.49 L165.83,16.49 L151.72,48.66 L158.11,48.66 L160.96,41.85 L163.16,36.57 L168.86,23.06 L174.47,36.57 L176.67,41.85 L179.52,48.66 L186.14,48.66 Z"/>
                <path d="M215.64,38.13V48.66h-6.16V38.36l-12-21.87h6.26l8.77,15.12,8.64-15.12h6.21Z"/>
                <path d="M251.24,16.49V48.66h-6.15V16.49Z"/>
                <path d="M283.5,21.82c-2.89,0-4.78,1.06-4.78,3,0,6.53,17.28,3,17.24,14.52,0,6-5.24,9.52-12.32,9.52A20.86,20.86,0,0,1,270,43.74l2.57-5.19c3.31,2.94,7.68,4.73,11.12,4.73s5.52-1.29,5.52-3.54C289.25,33,272,36.85,272,25.4c0-5.6,4.82-9.19,12-9.19a21.93,21.93,0,0,1,11.63,3.4l-2.49,5.33A20.61,20.61,0,0,0,283.5,21.82Z"/>
                <path d="M339.15,16.49v5.37H321.73v8h15.62v5.37H321.73v8.09h18v5.38H315.57V16.49Z"/>
                <path d="M391.2,16.49V48.66h-6.15V16.49Z"/>
                <path d="M435.55,16.49V22h-10v26.7h-6.21V22h-10V16.49Z"/>
            </g>

            <g id="machine" fill="none" stroke="#7ee7f5" stroke-linecap="square">
                <line id="rail-x" x1="-16" y1="40" x2="452" y2="40" stroke-width="0.45"/>
                <line id="rail-y" x1="20" y1="-16" x2="20" y2="84" stroke-width="0.45"/>
                <g id="head" transform="translate(20 40)">
                    <rect x="-2.1" y="-2.1" width="4.2" height="4.2" stroke="#ffffff" stroke-width="0.7"/>
                    <path d="M-4.6,0 H-2.6 M2.6,0 H4.6 M0,-4.6 V-2.6 M0,2.6 V4.6" stroke="#ffffff" stroke-width="0.55"/>
                </g>
            </g>
        </svg>

        <p class="status" id="status">STANDBY</p>

        <div class="actions">
            <button type="button" id="replay">Rerun</button>
            <a href="{{ route('home') }}">Back to site</a>
        </div>
    </main>

    <script>
        (function () {
            const svg = document.getElementById('logo');
            const paths = Array.from(svg.querySelectorAll('.draw'));
            const replay = document.getElementById('replay');
            const status = document.getElementById('status');
            const railX = document.getElementById('rail-x');
            const railY = document.getElementById('rail-y');
            const head = document.getElementById('head');
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let playing = false;
            let frame = 0;
            let hx = 20;
            let hy = 40;

            function lengthOf(path) {
                const len = path.getTotalLength();
                return len > 0 ? len : 1;
            }

            function pad(n) {
                return Math.max(0, n).toFixed(1).padStart(5, '0');
            }

            function place(x, y, label) {
                hx = x;
                hy = y;
                railX.setAttribute('y1', y);
                railX.setAttribute('y2', y);
                railY.setAttribute('x1', x);
                railY.setAttribute('x2', x);
                head.setAttribute('transform', 'translate(' + x + ' ' + y + ')');
                status.textContent = 'X ' + pad(x) + '  Y ' + pad(y) + '  // ' + (label || 'TRAVEL');
            }

            function tween(duration, step) {
                const id = frame;
                const start = performance.now();
                return new Promise(function (resolve) {
                    function tick(now) {
                        if (frame !== id) {
                            return;
                        }
                        const t = Math.min(1, (now - start) / duration);
                        step(t);
                        if (t < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            resolve();
                        }
                    }
                    requestAnimationFrame(tick);
                });
            }

            function wait(ms) {
                const id = frame;
                return new Promise(function (resolve) {
                    setTimeout(function () {
                        if (frame === id) {
                            resolve();
                        }
                    }, ms);
                });
            }

            function reset(path) {
                const len = lengthOf(path);
                path.dataset.len = String(len);
                path.style.strokeDasharray = String(len);
                path.style.strokeDashoffset = String(len);
            }

            function showFinished() {
                paths.forEach(function (path) {
                    path.style.strokeDashoffset = '0';
                });
                svg.classList.add('is-complete');
                status.textContent = 'COMPLETE';
                replay.disabled = false;
            }

            async function travelTo(x, y) {
                const x0 = hx;
                const y0 = hy;
                const dist = Math.hypot(x - x0, y - y0);
                const duration = Math.max(90, Math.min(220, dist * 2.2));
                await tween(duration, function (t) {
                    place(x0 + (x - x0) * t, y0 + (y - y0) * t, 'TRAVEL');
                });
            }

            async function drawPath(path) {
                const len = Number(path.dataset.len);
                const label = path.dataset.label || 'DRAW';
                const duration = Math.max(240, Math.min(760, len * 6.5));
                await tween(duration, function (t) {
                    path.style.strokeDashoffset = String(len * (1 - t));
                    const point = path.getPointAtLength(Math.min(len, t * len));
                    place(point.x, point.y, label);
                });
            }

            async function play() {
                if (reduce) {
                    showFinished();
                    return;
                }

                frame += 1;
                playing = true;
                replay.disabled = true;
                svg.classList.remove('is-complete');
                paths.forEach(reset);
                status.textContent = 'CALIBRATING';

                for (const path of paths) {
                    const start = path.getPointAtLength(0);
                    await travelTo(start.x, start.y);
                    status.textContent = 'X ' + pad(hx) + '  Y ' + pad(hy) + '  // PEN DOWN';
                    await wait(70);
                    await drawPath(path);
                }

                svg.classList.add('is-complete');
                status.textContent = 'COMPLETE';
                playing = false;
                replay.disabled = false;
            }

            replay.addEventListener('click', function () {
                if (!playing) {
                    play();
                }
            });

            if (reduce) {
                showFinished();
            } else {
                play();
            }
        })();
    </script>
</body>
</html>
