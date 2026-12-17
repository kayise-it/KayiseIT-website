/**
 * Soft navigation for the public site: fetch + swap <main> (and navbar)
 * so Small/Medium/Enterprise, Services → Contact, etc. skip full reloads.
 */
(function () {
    if (window.__kayiseSoftNav) {
        return;
    }
    window.__kayiseSoftNav = true;

    const ROOT_ID = 'ki-ajax-root';
    const NAV_ID = 'main-navbar';
    const PROGRESS_ID = 'ki-ajax-progress';
    const SKIP_SELECTOR = '[data-full-reload], [download], [target="_blank"]';

    let busy = false;
    let progressTimer = null;

    function ensureProgress() {
        let bar = document.getElementById(PROGRESS_ID);
        if (bar) {
            return bar;
        }
        bar = document.createElement('div');
        bar.id = PROGRESS_ID;
        bar.setAttribute('aria-hidden', 'true');
        bar.innerHTML = '<div class="ki-ajax-progress-bar"></div>';
        document.body.appendChild(bar);
        return bar;
    }

    function startProgress() {
        const wrap = ensureProgress();
        const bar = wrap.querySelector('.ki-ajax-progress-bar');
        wrap.classList.add('is-active');
        if (bar) {
            bar.style.width = '12%';
            clearInterval(progressTimer);
            progressTimer = setInterval(() => {
                const current = parseFloat(bar.style.width) || 12;
                if (current < 86) {
                    bar.style.width = current + 7 + '%';
                }
            }, 220);
        }
    }

    function endProgress(ok) {
        const wrap = document.getElementById(PROGRESS_ID);
        const bar = wrap?.querySelector('.ki-ajax-progress-bar');
        clearInterval(progressTimer);
        if (bar) {
            bar.style.width = ok ? '100%' : '0%';
        }
        setTimeout(() => {
            wrap?.classList.remove('is-active');
            if (bar) {
                bar.style.width = '0%';
            }
        }, ok ? 180 : 0);
    }

    function sameOrigin(url) {
        try {
            const parsed = new URL(url, window.location.href);
            return parsed.origin === window.location.origin;
        } catch {
            return false;
        }
    }

    function shouldHandle(anchor) {
        if (!(anchor instanceof HTMLAnchorElement)) {
            return false;
        }
        if (anchor.closest(SKIP_SELECTOR)) {
            return false;
        }
        if (anchor.hasAttribute('download') || anchor.target === '_blank') {
            return false;
        }
        const href = anchor.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
            return false;
        }
        if (!sameOrigin(href)) {
            return false;
        }
        const url = new URL(href, window.location.href);
        const path = url.pathname;
        if (
            path.startsWith('/dashboard')
            || path.startsWith('/admin')
            || path === '/logout'
            || path.startsWith('/sanctum')
            || path.startsWith('/api/')
            || path.endsWith('.pdf')
            || path.endsWith('.zip')
            || path.endsWith('.xlsx')
            || path.endsWith('.docx')
        ) {
            return false;
        }
        // Same path + only hash → let the browser scroll
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return false;
        }
        return true;
    }

    function runScripts(container) {
        container.querySelectorAll('script').forEach((oldScript) => {
            const script = document.createElement('script');
            [...oldScript.attributes].forEach((attr) => {
                script.setAttribute(attr.name, attr.value);
            });
            if (oldScript.src) {
                script.src = oldScript.src;
            } else {
                script.textContent = oldScript.textContent;
            }
            oldScript.replaceWith(script);
        });
    }

    function syncHead(doc) {
        const title = doc.querySelector('title');
        if (title) {
            document.title = title.textContent || document.title;
        }
        ['description', 'keywords', 'robots'].forEach((name) => {
            const incoming = doc.querySelector(`meta[name="${name}"]`);
            let current = document.querySelector(`meta[name="${name}"]`);
            if (!incoming) {
                return;
            }
            if (!current) {
                current = document.createElement('meta');
                current.setAttribute('name', name);
                document.head.appendChild(current);
            }
            current.setAttribute('content', incoming.getAttribute('content') || '');
        });
    }

    function alpineInit(el) {
        if (!el || !window.Alpine || typeof window.Alpine.initTree !== 'function') {
            return;
        }
        try {
            if (typeof window.Alpine.destroyTree === 'function' && el.isConnected) {
                // only destroy if previously inited; safe no-op otherwise
            }
            window.Alpine.initTree(el);
        } catch (e) {
            // ignore alpine remount issues; page still usable
        }
    }

    function alpineDestroy(el) {
        if (!el || !window.Alpine || typeof window.Alpine.destroyTree !== 'function') {
            return;
        }
        try {
            window.Alpine.destroyTree(el);
        } catch (e) {
            // ignore
        }
    }

    function refreshMotion() {
        if (window.AOS && typeof window.AOS.refreshHard === 'function') {
            window.AOS.refreshHard();
        } else if (window.AOS && typeof window.AOS.refresh === 'function') {
            window.AOS.refresh();
        }
        document.dispatchEvent(new CustomEvent('ki:soft-nav'));
    }

    async function navigate(url, { push = true, scroll = true } = {}) {
        if (busy) {
            return;
        }
        const target = new URL(url, window.location.href);
        busy = true;
        startProgress();
        document.body.classList.add('ki-ajax-loading');

        try {
            const res = await fetch(target.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'text/html',
                },
                credentials: 'same-origin',
            });
            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextMain = doc.getElementById(ROOT_ID) || doc.querySelector('main');
            const currentMain = document.getElementById(ROOT_ID) || document.querySelector('main');
            if (!nextMain || !currentMain) {
                throw new Error('Missing main root');
            }

            alpineDestroy(currentMain);
            currentMain.innerHTML = nextMain.innerHTML;
            currentMain.className = nextMain.className;
            runScripts(currentMain);
            alpineInit(currentMain);

            const nextNav = doc.getElementById(NAV_ID);
            const currentNav = document.getElementById(NAV_ID);
            if (nextNav && currentNav) {
                alpineDestroy(currentNav);
                currentNav.replaceWith(nextNav.cloneNode(true));
                const mountedNav = document.getElementById(NAV_ID);
                alpineInit(mountedNav);
            }

            syncHead(doc);

            if (push) {
                window.history.pushState({ kiSoftNav: true }, '', target.href);
            }

            if (scroll) {
                if (target.hash) {
                    const el = document.querySelector(target.hash);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                } else {
                    window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });
                }
            }

            refreshMotion();
            endProgress(true);
        } catch (err) {
            endProgress(false);
            window.location.href = target.href;
        } finally {
            busy = false;
            document.body.classList.remove('ki-ajax-loading');
        }
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!shouldHandle(anchor)) {
            return;
        }
        // Skip if inside dashboard chrome somehow
        if (document.body.classList.contains('dashboard') || window.location.pathname.startsWith('/dashboard')) {
            return;
        }
        event.preventDefault();
        navigate(anchor.href);
    });

    window.addEventListener('popstate', () => {
        if (window.location.pathname.startsWith('/dashboard')) {
            window.location.reload();
            return;
        }
        navigate(window.location.href, { push: false });
    });

    window.kiSoftNavigate = navigate;
})();
