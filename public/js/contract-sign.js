(function () {
    function clamp(n) {
        return Math.min(1, Math.max(0, n));
    }

    function round4(n) {
        return Math.round(n * 10000) / 10000;
    }

    function paintStrokes(canvas, strokes) {
        var ctx = canvas.getContext('2d');
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.lineWidth = Math.max(2, canvas.width / 180);
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#111827';
        (strokes || []).forEach(function (stroke) {
            if (!stroke || stroke.length < 2) return;
            ctx.beginPath();
            stroke.forEach(function (p, i) {
                var x = p.x * canvas.width;
                var y = p.y * canvas.height;
                if (i === 0) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            });
            ctx.stroke();
        });
    }

    // Width / height. Wide enough to sign, short enough to stay landscape on a phone.
    var PAD_RATIO = 3 / 2;

    function layoutCanvas(canvas) {
        var parent = canvas.parentElement;
        var maxW = parent ? parent.clientWidth : window.innerWidth;
        if (maxW < 40) maxW = window.innerWidth;
        var w = maxW;
        var h = w / PAD_RATIO;
        var limit = window.innerHeight * 0.62;
        if (h > limit) {
            h = limit;
            w = h * PAD_RATIO;
        }
        canvas.style.width = Math.floor(w) + 'px';
        canvas.style.height = Math.floor(h) + 'px';
        var rect = canvas.getBoundingClientRect();
        var dpr = window.devicePixelRatio || 1;
        var width = Math.max(1, Math.round(rect.width * dpr));
        var height = Math.max(1, Math.round(rect.height * dpr));
        if (canvas.width !== width || canvas.height !== height) {
            canvas.width = width;
            canvas.height = height;
        }
    }

    function createPad(canvas, onChange) {
        var strokes = [];
        var current = null;

        function snapshot() {
            return current ? strokes.concat([current]) : strokes;
        }

        function paint() {
            layoutCanvas(canvas);
            paintStrokes(canvas, snapshot());
        }

        function pos(e) {
            var r = canvas.getBoundingClientRect();
            return {
                x: clamp((e.clientX - r.left) / Math.max(1, r.width)),
                y: clamp((e.clientY - r.top) / Math.max(1, r.height)),
            };
        }

        function finish() {
            if (!current) return;
            if (current.length === 1) {
                current.push({ x: clamp(current[0].x + 0.002), y: current[0].y });
            }
            if (current.length >= 2) strokes.push(current);
            current = null;
            paint();
            onChange();
        }

        canvas.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            e.preventDefault();
            try { canvas.setPointerCapture(e.pointerId); } catch (err) {}
            current = [pos(e)];
            paint();
        });
        canvas.addEventListener('pointermove', function (e) {
            if (!current) return;
            e.preventDefault();
            current.push(pos(e));
            paint();
        });
        canvas.addEventListener('pointerup', finish);
        canvas.addEventListener('pointercancel', finish);

        return {
            layout: paint,
            clear: function () {
                strokes = [];
                current = null;
                paint();
                onChange();
            },
            isEmpty: function () {
                return strokes.length === 0 && !current;
            },
            strokes: function () {
                var all = current && current.length >= 2 ? strokes.concat([current]) : strokes;
                return all.map(function (stroke) {
                    return stroke.map(function (p) {
                        return { x: round4(p.x), y: round4(p.y) };
                    });
                });
            },
            png: function () {
                paint();
                var max = 1400;
                var w = canvas.width;
                var h = canvas.height;
                if (w <= max && h <= max) return canvas.toDataURL('image/png');
                var scale = max / Math.max(w, h);
                var copy = document.createElement('canvas');
                copy.width = Math.max(20, Math.round(w * scale));
                copy.height = Math.max(20, Math.round(h * scale));
                copy.getContext('2d').drawImage(canvas, 0, 0, copy.width, copy.height);
                return copy.toDataURL('image/png');
            },
        };
    }

    function csrf(root) {
        return root.getAttribute('data-csrf') || '';
    }

    function postJson(url, token, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify(body),
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                data._status = res.status;
                return data;
            });
        });
    }

    function bootPad(root) {
        var canvas = document.getElementById('pad-canvas');
        var saveBtn = document.getElementById('pad-save');
        var note = document.getElementById('pad-note');
        if (!canvas || !saveBtn) return;

        var pad = createPad(canvas, function () {
            saveBtn.disabled = pad.isEmpty();
        });
        saveBtn.disabled = true;
        requestAnimationFrame(function () { pad.layout(); });
        window.addEventListener('resize', function () { pad.layout(); });

        var timer = null;
        function pushStrokes() {
            var url = root.getAttribute('data-strokes-url');
            if (!url) return;
            postJson(url, csrf(root), { strokes: pad.strokes() }).then(function (data) {
                if (data._status === 410 || data._status === 409) {
                    if (note) note.textContent = data.message || 'This code has expired.';
                }
            });
        }

        canvas.addEventListener('pointerup', function () {
            clearTimeout(timer);
            pushStrokes();
        });
        canvas.addEventListener('pointermove', function () {
            if (pad.isEmpty()) return;
            clearTimeout(timer);
            timer = setTimeout(pushStrokes, 250);
        });

        document.getElementById('pad-clear').addEventListener('click', function () {
            pad.clear();
            pushStrokes();
        });
        document.getElementById('pad-cancel').addEventListener('click', function () {
            pad.clear();
            pushStrokes();
            if (note) note.textContent = 'Cleared. The computer preview is blank again.';
        });
        saveBtn.addEventListener('click', function () {
            if (pad.isEmpty()) return;
            saveBtn.disabled = true;
            postJson(root.getAttribute('data-save-url'), csrf(root), {
                png: pad.png(),
                strokes: pad.strokes(),
            }).then(function (data) {
                if (data._status >= 400) {
                    saveBtn.disabled = pad.isEmpty();
                    if (note) note.textContent = data.message || 'The signature could not be saved.';
                    return;
                }
                window.location.reload();
            });
        });
    }

    function bootReview(root) {
        var direct = window.matchMedia('(max-width: 767px), (pointer: coarse)').matches;
        var remote = document.getElementById('sign-remote');
        var local = document.getElementById('sign-direct');
        var tokenInput = document.getElementById('sign_token');
        var overlay = document.getElementById('sign-overlay');
        var canvas = document.getElementById('pad-canvas');
        var saveBtn = document.getElementById('pad-save');
        var note = document.getElementById('sign-note');
        var preview = document.getElementById('sign-preview');
        var previewImg = document.getElementById('sign-preview-img');
        var thumb = document.getElementById('sign-thumb');
        var qrBox = document.getElementById('sign-qr');
        var poll = null;
        var pad = null;
        var restarting = false;

        if (direct) local.hidden = false;
        else remote.hidden = false;

        function setToken(token) {
            tokenInput.value = token || '';
        }

        function showImage(url) {
            if (preview) preview.hidden = true;
            if (previewImg) {
                previewImg.hidden = false;
                previewImg.src = url;
            }
            if (thumb) {
                thumb.hidden = false;
                thumb.src = url;
            }
        }

        function showStrokes(strokes) {
            if (!preview || direct) return;
            preview.hidden = false;
            if (previewImg) previewImg.hidden = true;
            layoutCanvas(preview);
            paintStrokes(preview, strokes || []);
        }

        function watch(token) {
            clearInterval(poll);
            var base = root.getAttribute('data-sign-base');
            function tick() {
                fetch(base + '/' + encodeURIComponent(token) + '/preview', {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                }).then(function (res) {
                    if (res.status === 404) {
                        clearInterval(poll);
                        setToken('');
                        if (!direct && !restarting) {
                            restarting = true;
                            startSession();
                        }
                        return null;
                    }
                    return res.json();
                }).then(function (data) {
                    if (!data) return;
                    if (data.status === 'expired') {
                        clearInterval(poll);
                        if (note) note.textContent = 'That code expired. Generate a new one.';
                        return;
                    }
                    if (data.status === 'saved' && data.image_url) {
                        clearInterval(poll);
                        setToken(token);
                        showImage(data.image_url);
                        if (note) note.textContent = 'Signature saved.';
                        return;
                    }
                    showStrokes(data.strokes);
                    if (note && data.status === 'open') note.textContent = 'Waiting for a signature on the phone.';
                }).catch(function () {});
            }
            tick();
            poll = setInterval(tick, 500);
        }

        function drawQr(url) {
            if (!qrBox) return;
            qrBox.innerHTML = '';
            if (typeof QRCode === 'function') {
                new QRCode(qrBox, { text: url, width: 196, height: 196, correctLevel: QRCode.CorrectLevel.M });
            } else if (note) {
                note.textContent = 'Open this on your phone: ' + url;
            }
            var link = document.getElementById('sign-link');
            var row = document.getElementById('sign-link-row');
            if (link) link.value = url;
            if (row) row.hidden = false;
        }

        function startSession() {
            setToken('');
            if (thumb) thumb.hidden = true;
            if (previewImg) previewImg.hidden = true;
            if (preview) preview.hidden = false;
            postJson(root.getAttribute('data-session-url'), csrf(root), {}).then(function (data) {
                if (data._status >= 400) {
                    if (note) note.textContent = data.message || 'Could not start a signing code.';
                    return;
                }
                drawQr(data.url);
                var when = data.expires_at ? new Date(data.expires_at).toLocaleString() : '';
                if (note) note.textContent = 'Scan with your phone. This code works once and expires ' + when + '.';
                watch(data.token);
            });
        }

        if (canvas && saveBtn) {
            pad = createPad(canvas, function () {
                saveBtn.disabled = pad.isEmpty();
            });
            saveBtn.disabled = true;
        }

        function openOverlay() {
            if (!overlay || !pad) return;
            pad.clear();
            overlay.hidden = false;
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () {
                requestAnimationFrame(function () { pad.layout(); });
            });
        }

        function closeOverlay() {
            if (!overlay) return;
            overlay.hidden = true;
            document.body.style.overflow = '';
        }

        var openBtn = document.getElementById('open-pad');
        if (openBtn) openBtn.addEventListener('click', openOverlay);
        var again = document.getElementById('sign-again');
        if (again) again.addEventListener('click', openOverlay);

        var clearBtn = document.getElementById('pad-clear');
        if (clearBtn) clearBtn.addEventListener('click', function () { if (pad) pad.clear(); });
        var cancelBtn = document.getElementById('pad-cancel');
        if (cancelBtn) cancelBtn.addEventListener('click', function () {
            if (pad) pad.clear();
            closeOverlay();
        });
        if (saveBtn) saveBtn.addEventListener('click', function () {
            if (!pad || pad.isEmpty()) return;
            saveBtn.disabled = true;
            postJson(root.getAttribute('data-save-url'), csrf(root), {
                png: pad.png(),
                strokes: pad.strokes(),
            }).then(function (data) {
                saveBtn.disabled = pad.isEmpty();
                if (data._status >= 400) {
                    var err = document.getElementById('pad-error');
                    if (err) err.textContent = data.message || 'The signature could not be saved.';
                    return;
                }
                setToken(data.token);
                if (thumb) {
                    thumb.src = pad.png();
                    thumb.hidden = false;
                }
                if (again) again.hidden = false;
                closeOverlay();
                if (note) note.textContent = 'Signature saved. You can accept the contract.';
            });
        });

        var copy = document.getElementById('sign-copy');
        if (copy) copy.addEventListener('click', function () {
            var link = document.getElementById('sign-link');
            if (!link || !link.value) return;
            var done = function () { copy.textContent = 'Copied'; };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(link.value).then(done).catch(function () {
                    link.focus();
                    link.select();
                });
                return;
            }
            link.focus();
            link.select();
        });

        var refresh = document.getElementById('sign-refresh');
        if (refresh) refresh.addEventListener('click', function () {
            if (tokenInput.value && !window.confirm('This replaces the signature already saved. Continue?')) return;
            startSession();
        });

        var existing = tokenInput.value;
        if (existing) watch(existing);
        else if (!direct) startSession();
    }

    document.addEventListener('DOMContentLoaded', function () {
        var root = document.getElementById('kit-sign');
        if (!root) return;
        if (root.getAttribute('data-mode') === 'pad') bootPad(root);
        if (root.getAttribute('data-mode') === 'review') bootReview(root);
    });
})();
