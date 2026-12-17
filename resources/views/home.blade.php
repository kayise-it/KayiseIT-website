<x-app-layout
    title="KAYISE IT — Digital systems, managed ICT and skills"
    description="KAYISE IT builds digital systems, manages business technology and develops the people needed for the digital economy."
    keywords="Digital Systems, Automation, Managed ICT, Cybersecurity, Digital Skills, Talent Programmes, South Africa, Nelspruit"
>
    <section id="hero-banner">
        <style>
        #hero-banner { position: relative; background: #05080f; margin-top: 0; overflow: hidden; }
        #hero-banner .hero-galaxy {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: 0;
            pointer-events: none;
        }
        #hero-banner .hero-scene {
            position: relative;
            z-index: 1;
            display: grid;
            align-items: center;
            min-height: calc(100vh - 4rem);
            /* horizontal gutters come from .ki-shell */
            padding-top: 48px;
            padding-bottom: 48px;
        }
        #hero-banner .hero-glow {
            position: absolute;
            right: 0;
            top: 50%;
            width: 48rem;
            height: 48rem;
            transform: translate(24%, -50%);
            background: radial-gradient(closest-side, rgba(63, 171, 95, 0.08), transparent 70%);
            pointer-events: none;
        }
        #hero-banner .hero-copy { position: relative; z-index: 1; max-width: 36rem; }
        #hero-banner .hero-copy::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: -48px -32px;
            background: radial-gradient(closest-side, rgba(5, 8, 15, 0.72), transparent 78%);
            pointer-events: none;
        }
        #hero-banner .hero-kicker {
            margin: 0 0 16px;
            color: var(--ki-green-400);
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }
        #hero-banner h1 {
            margin: 0;
            color: #f8fafc;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 600;
            line-height: 1.05;
            letter-spacing: -0.03em;
            text-wrap: balance;
        }
        #hero-banner .hero-lead {
            margin: 16px 0 0;
            max-width: 34rem;
            color: var(--ki-text-on-dark-muted);
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 1.125rem;
            line-height: 1.5;
        }
        #hero-banner .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
        }
        #hero-banner .hero-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 24px;
            background: var(--ki-green);
            color: #fff;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 2px;
        }
        #hero-banner .hero-btn:hover { background: var(--ki-green-800); color: #fff; }
        #hero-banner .hero-btn:focus-visible,
        #hero-banner .hero-text:focus-visible {
            outline: 2px solid var(--ki-focus);
            outline-offset: 2px;
        }
        #hero-banner .hero-text {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 8px;
            color: var(--ki-text-on-dark-muted);
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }
        #hero-banner .hero-text:hover { color: #fff; }
        #hero-banner .hero-proof {
            display: flex;
            align-items: center;
            margin: 32px 0 0;
            padding: 0;
            list-style: none;
        }
        #hero-banner .hero-proof li {
            color: var(--ki-text-on-dark);
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
        }
        #hero-banner .hero-proof li + li {
            margin-left: 24px;
            padding-left: 24px;
            border-left: 1px solid rgba(248, 250, 252, 0.24);
        }
        html.hero-hold-chat #kayise-chatbot {
            visibility: hidden;
            pointer-events: none;
        }
        @media (max-width: 880px) {
            #hero-banner .hero-scene {
                align-items: start;
                min-height: calc(100vh - 4rem);
                padding-top: 24px;
                padding-bottom: 24px;
            }
            #hero-banner .hero-glow {
                width: 16rem;
                height: 16rem;
                right: auto;
                left: 0;
                top: 0;
                transform: translate(-20%, -20%);
            }
            #hero-banner .hero-proof {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            #hero-banner .hero-proof li + li {
                margin-left: 0;
                padding-left: 0;
                border-left: 0;
            }
        }
        </style>
        <script>document.documentElement.classList.add('hero-hold-chat');</script>
        <canvas id="starfield" class="hero-galaxy" aria-hidden="true"></canvas>
        <div class="hero-scene ki-shell">
            <div class="hero-glow" aria-hidden="true"></div>
            <div class="hero-copy">
                <p class="hero-kicker">KAYISE IT</p>
                <h1>Digital systems. Managed technology. Skilled people.</h1>
                <p class="hero-lead">{{ \App\Support\KayiseOffers::MESSAGE }}</p>
                <div class="hero-actions">
                    <a class="hero-btn" href="{{ route('services') }}">See our offers</a>
                    <a class="hero-text" href="{{ route('contact') }}">Talk to us</a>
                </div>
                <ul class="hero-proof">
                    <li>Systems &amp; automation</li>
                    <li>Managed ICT</li>
                    <li>Skills &amp; talent</li>
                </ul>
            </div>
        </div>
        <script>
        (function () {
            var hero = document.getElementById('hero-banner');
            function syncChat() {
                if (!hero) return;
                var past = hero.getBoundingClientRect().bottom <= 8;
                document.documentElement.classList.toggle('hero-hold-chat', !past);
            }
            [window, document, document.documentElement, document.body].forEach(function (target) {
                target.addEventListener('scroll', syncChat, { passive: true });
            });
            window.addEventListener('resize', syncChat);
            document.addEventListener('DOMContentLoaded', syncChat);
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(syncChat, { threshold: [0, 1] }).observe(hero);
            }
            syncChat();
        })();
        </script>
        <script>
        (function () {
            var canvas = document.getElementById('starfield');
            var hero = document.getElementById('hero-banner');
            if (!canvas || !hero) return;
            var ctx = canvas.getContext('2d');
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var stars = [];
            var width = 0, height = 0;
            var running = true;
            // Camera look in -1..1; eases toward the mouse for a glide, not a snap.
            var lookX = 0, lookY = 0;
            var velX = 0, velY = 0;
            var wantX = 0, wantY = 0;
            var pointerInside = false;
            function resize() {
                var cssW = canvas.parentElement.clientWidth;
                var cssH = canvas.parentElement.clientHeight;
                var dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
                canvas.style.width = cssW + 'px';
                canvas.style.height = cssH + 'px';
                canvas.width = Math.floor(cssW * dpr);
                canvas.height = Math.floor(cssH * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                width = cssW; height = cssH;
                var target = Math.max(450, Math.floor(width * height * 0.00022));
                if (stars.length < target) {
                    for (var i = stars.length; i < target; i++) stars[i] = spawn();
                } else {
                    stars.length = target;
                }
            }
            function spawn(near) {
                var angle = Math.random() * Math.PI * 2;
                var radius = Math.random() * Math.max(width, height) * 0.7;
                return {
                    x: Math.cos(angle) * radius,
                    y: Math.sin(angle) * radius,
                    z: near ? (Math.random() * 200 + 700) : (Math.random() * 800 + 200),
                    s: Math.random() * 1.5 + 0.5,
                    px: null,
                    py: null
                };
            }
            function setWantFromEvent(e) {
                var rect = hero.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) return;
                var nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
                var ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
                wantX = Math.max(-1, Math.min(1, nx));
                wantY = Math.max(-1, Math.min(1, ny));
                pointerInside = true;
            }
            function glideCamera(dt) {
                if (!pointerInside) {
                    wantX *= Math.exp(-dt * 0.35);
                    wantY *= Math.exp(-dt * 0.35);
                }
                // Soft spring + heavy damping = slow, smooth glide.
                var ax = (wantX - lookX) * 1.6 - velX * 4.8;
                var ay = (wantY - lookY) * 1.6 - velY * 4.8;
                velX += ax * dt;
                velY += ay * dt;
                lookX += velX * dt;
                lookY += velY * dt;
                lookX = Math.max(-1, Math.min(1, lookX));
                lookY = Math.max(-1, Math.min(1, lookY));
            }
            function updateAndDraw(dt) {
                if (!reduceMotion) glideCamera(dt);
                var originX = width * (0.5 + lookX * 0.34);
                var originY = height * (0.5 + lookY * 0.28);
                ctx.clearRect(0, 0, width, height);
                var speed = reduceMotion ? 0 : 48;
                var driftX = reduceMotion ? 0 : lookX * 28;
                var driftY = reduceMotion ? 0 : lookY * 22;
                for (var i = 0; i < stars.length; i++) {
                    var st = stars[i];
                    st.z -= speed * dt;
                    st.x -= driftX * dt * (1.2 - st.z / 1200);
                    st.y -= driftY * dt * (1.2 - st.z / 1200);
                    if (st.z <= 1) { stars[i] = spawn(true); continue; }
                    var f = 220 / st.z;
                    var sx = originX + st.x * f;
                    var sy = originY + st.y * f;
                    var r = Math.max(0.6, st.s * (1.25 - st.z / 1000));
                    var a = Math.min(1, 1.15 - st.z / 1000);
                    if (sx < -60 || sx > width + 60 || sy < -60 || sy > height + 60) {
                        stars[i] = spawn(true);
                        continue;
                    }
                    ctx.globalAlpha = a;
                    ctx.strokeStyle = '#fff';
                    ctx.fillStyle = '#fff';
                    // Near/fast stars draw a short trail so motion reads as a glide.
                    if (st.px != null && st.z < 520) {
                        var trail = Math.min(18, Math.hypot(sx - st.px, sy - st.py));
                        if (trail > 1.2) {
                            ctx.lineWidth = Math.max(0.6, r * 0.85);
                            ctx.beginPath();
                            ctx.moveTo(st.px, st.py);
                            ctx.lineTo(sx, sy);
                            ctx.stroke();
                        }
                    }
                    ctx.beginPath();
                    ctx.arc(sx, sy, r, 0, Math.PI * 2);
                    ctx.fill();
                    st.px = sx;
                    st.py = sy;
                }
                ctx.globalAlpha = 1;
            }
            var last = performance.now();
            function frame(now) {
                if (!running) return;
                var dt = Math.min(0.05, (now - last) / 1000);
                last = now;
                updateAndDraw(dt);
                if (!reduceMotion) requestAnimationFrame(frame);
            }
            if (!reduceMotion) {
                hero.addEventListener('pointermove', setWantFromEvent, { passive: true });
                hero.addEventListener('pointerenter', setWantFromEvent, { passive: true });
                hero.addEventListener('pointerleave', function () { pointerInside = false; });
            }
            window.addEventListener('resize', function () { resize(); updateAndDraw(0); });
            resize();
            updateAndDraw(0);
            if (!reduceMotion) requestAnimationFrame(frame);
            document.addEventListener('visibilitychange', function () {
                var hidden = document.hidden;
                if (hidden) { running = false; return; }
                if (!running) {
                    running = true;
                    last = performance.now();
                    if (!reduceMotion) requestAnimationFrame(frame);
                }
            });
        })();
        </script>
    </section>

    <!-- NOTIFICATION BAR: Space-themed Announcements -->
    @php
        // Use announcements from backend (passed from DashboardController)
        // Filter out expired announcements for notification bar
        $activeAnnouncements = isset($announcements) && $announcements->count() > 0 
            ? $announcements->filter(function($announcement) {
                // Double-check expiration - must be null or in the future
                if (!isset($announcement->expires_at) || $announcement->expires_at === null) {
                    return true;
                }
                // Use timestamp comparison to avoid timezone issues
                $nowTimestamp = now()->timestamp;
                if (is_string($announcement->expires_at)) {
                    $expiresTimestamp = strtotime($announcement->expires_at);
                } elseif ($announcement->expires_at instanceof \Carbon\Carbon) {
                    $expiresTimestamp = $announcement->expires_at->timestamp;
                } else {
                    $expiresTimestamp = strtotime($announcement->expires_at);
                }
                // Must be strictly greater than now (expires timestamp > now timestamp)
                return $expiresTimestamp > $nowTimestamp;
            })
            : collect([]);
            
        $notificationAnnouncements = $activeAnnouncements->count() > 0
            ? $activeAnnouncements->take(3)->map(function($announcement) {
                return (object)[
                    'id' => $announcement->id,
                    'title' => $announcement->badge ?? 'NEW',
                    'message' => $announcement->message ?? $announcement->description ?? $announcement->title ?? '',
                    'link' => $announcement->link ?? route('announcements'),
                    'link_text' => 'Learn More',
                    'type' => 'info'
                ];
            })->toArray()
            : [];
        $hasAnnouncements = count($notificationAnnouncements) > 0;
    @endphp
    
    @if($hasAnnouncements)
    <section id="notification-bar" class="relative overflow-hidden" style="background: #183ea4; border-top: 1px solid rgba(255,255,255,.12);">
        <div class="ki-shell relative z-10">
            <div class="notification-container relative" style="min-height: 60px;">
                @foreach($notificationAnnouncements as $index => $announcement)
                    <div class="notification-item {{ $index === 0 ? 'active' : '' }}" 
                         data-announcement-id="{{ $announcement->id }}"
                         @if($index === 0) style="display: flex;" @else style="display: none;" @endif>
                        <!-- Left side: Badge + Message -->
                        <div class="flex items-center gap-4 flex-1">
                            <span class="notification-badge px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider" 
                                  style="background: #16A34A; border: 1px solid #16A34A; color: #fff;">
                                ✨ {{ $announcement->title }}
                            </span>
                            <p class="notification-message text-white text-sm md:text-base flex-1" style="text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
                                {{ $announcement->message }}
                            </p>
                        </div>
                        
                        <!-- Right side: CTA + Close -->
                        <div class="flex items-center gap-3">
                            @if(isset($announcement->link) && isset($announcement->link_text))
                                <a href="{{ $announcement->link }}" 
                                   class="notification-cta px-4 py-2 rounded-full text-sm font-semibold text-white transition-all duration-300 hover:scale-105"
                                   style="background: #fff; border: 1px solid #fff; color: #183ea4;">
                                    {{ $announcement->link_text }} →
                                </a>
                            @endif
                            <button class="notification-close p-2 rounded-full hover:bg-white/10 transition-colors duration-200" 
                                    data-dismiss-id="{{ $announcement->id }}"
                                    aria-label="Close notification">
                                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
                
                <!-- Indicators (if multiple announcements) -->
                @if(count($notificationAnnouncements) > 1)
                    <div class="notification-indicators flex justify-center gap-2 pb-3">
                        @foreach($notificationAnnouncements as $index => $announcement)
                            <button class="indicator-dot w-2 h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'active' : '' }}" 
                                    data-slide-index="{{ $index }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    
    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .notification-item {
            transition: opacity 0.5s ease-in-out;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            gap: 16px;
            animation: slideDown 0.5s ease-out;
        }
        
        .notification-item.active {
            display: flex !important;
        }
        
        .indicator-dot {
            background: rgba(124,199,255,0.3);
        }
        
        .indicator-dot.active {
            background: rgba(124,199,255,0.8);
            box-shadow: 0 0 8px rgba(124,199,255,0.6);
        }
        
        .notification-close:hover {
            background: rgba(255,255,255,0.15);
        }
        
        .indicator-dot.active {
            transform: scale(1.3);
        }
        
        .notification-cta:hover {
            background: #f0f4ff !important;
            border-color: #183ea4 !important;
            color: #183ea4 !important;
        }
        
        @media (max-width: 768px) {
            .notification-item {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px !important;
            }
            
            .notification-message {
                font-size: 0.875rem;
            }
            
            .notification-cta {
                font-size: 0.75rem;
                padding: 8px 16px;
            }
        }
    </style>
    
    <script>
        (function() {
            const notificationBar = document.getElementById('notification-bar');
            if (!notificationBar) return;
            
            const items = notificationBar.querySelectorAll('.notification-item');
            const indicators = notificationBar.querySelectorAll('.indicator-dot');
            const dismissButtons = notificationBar.querySelectorAll('.notification-close');
            const dismissedKey = 'kayiseit_dismissed_announcements';
            
            let currentIndex = 0;
            let autoRotateInterval = null;
            let dismissedIds = JSON.parse(localStorage.getItem(dismissedKey) || '[]');
            
            // Hide dismissed announcements
            items.forEach(item => {
                const id = item.getAttribute('data-announcement-id');
                if (dismissedIds.includes(id)) {
                    item.style.display = 'none';
                }
            });
            
            // Check if all announcements are dismissed
            const visibleItems = Array.from(items).filter(item => 
                item.style.display !== 'none' && !dismissedIds.includes(item.getAttribute('data-announcement-id'))
            );
            
            if (visibleItems.length === 0) {
                notificationBar.style.display = 'none';
                return;
            }
            
            // Update current index to first visible
            items.forEach((item, index) => {
                if (item.classList.contains('active') && !dismissedIds.includes(item.getAttribute('data-announcement-id'))) {
                    currentIndex = index;
                }
            });
            
            function showNotification(index) {
                const visibleItems = Array.from(items).filter(item => 
                    !dismissedIds.includes(item.getAttribute('data-announcement-id'))
                );
                
                if (visibleItems.length === 0) {
                    notificationBar.style.display = 'none';
                    return;
                }
                
                // Hide all items
                items.forEach((item, i) => {
                    if (!dismissedIds.includes(item.getAttribute('data-announcement-id'))) {
                        item.classList.remove('active');
                        item.style.display = 'none';
                    }
                });
                
                // Show current item
                if (items[index] && !dismissedIds.includes(items[index].getAttribute('data-announcement-id'))) {
                    items[index].classList.add('active');
                    items[index].style.display = 'flex';
                } else {
                    // Find next visible item
                    const nextVisible = visibleItems[0];
                    const nextIndex = Array.from(items).indexOf(nextVisible);
                    if (nextVisible) {
                        nextVisible.classList.add('active');
                        nextVisible.style.display = 'flex';
                        currentIndex = nextIndex;
                    }
                }
                
                // Update indicators
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === index);
                    indicator.style.background = i === index ? 'rgba(124,199,255,0.8)' : 'rgba(124,199,255,0.3)';
                    indicator.style.boxShadow = i === index ? '0 0 8px rgba(124,199,255,0.6)' : 'none';
                });
            }
            
            function nextNotification() {
                const visibleItems = Array.from(items).filter((item, i) => 
                    !dismissedIds.includes(item.getAttribute('data-announcement-id'))
                );
                
                if (visibleItems.length <= 1) return;
                
                currentIndex = (currentIndex + 1) % items.length;
                
                // Skip dismissed items
                while (dismissedIds.includes(items[currentIndex].getAttribute('data-announcement-id'))) {
                    currentIndex = (currentIndex + 1) % items.length;
                }
                
                showNotification(currentIndex);
            }
            
            // Auto-rotate every 6 seconds if multiple announcements
            if (visibleItems.length > 1) {
                autoRotateInterval = setInterval(nextNotification, 6000);
            }
            
            // Indicator clicks
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    if (autoRotateInterval) {
                        clearInterval(autoRotateInterval);
                    }
                    currentIndex = index;
                    showNotification(index);
                    
                    // Restart auto-rotate after manual selection
                    if (visibleItems.length > 1) {
                        autoRotateInterval = setInterval(nextNotification, 6000);
                    }
                });
            });
            
            // Dismiss functionality
            dismissButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-dismiss-id');
                    dismissedIds.push(id);
                    localStorage.setItem(dismissedKey, JSON.stringify(dismissedIds));
                    
                    const item = button.closest('.notification-item');
                    item.style.display = 'none';
                    item.classList.remove('active');
                    
                    // Check if all dismissed
                    const remainingVisible = Array.from(items).filter(item => 
                        item.style.display !== 'none' && !dismissedIds.includes(item.getAttribute('data-announcement-id'))
                    );
                    
                    if (remainingVisible.length === 0) {
                        notificationBar.style.display = 'none';
                        if (autoRotateInterval) {
                            clearInterval(autoRotateInterval);
                        }
                    } else {
                        // Show next visible notification
                        const nextVisible = remainingVisible[0];
                        const nextIndex = Array.from(items).indexOf(nextVisible);
                        showNotification(nextIndex);
                    }
                });
            });
            
            // Pause auto-rotate on hover
            notificationBar.addEventListener('mouseenter', () => {
                if (autoRotateInterval) {
                    clearInterval(autoRotateInterval);
                }
            });
            
            notificationBar.addEventListener('mouseleave', () => {
                const visibleItems = Array.from(items).filter((item, i) => 
                    !dismissedIds.includes(item.getAttribute('data-announcement-id'))
                );
                if (visibleItems.length > 1) {
                    autoRotateInterval = setInterval(nextNotification, 6000);
                }
            });
        })();
    </script>
    @endif

    <!-- Announcements Section - Only show if there are active announcements -->
    @if(isset($announcements) && $announcements->count() > 0)
    <section class="bg-gray-50 py-20">
        <div class="ki-shell">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold mb-4" style="color:#22C55E;border:1px solid #22C55E;background-color: rgba(34, 197, 94, 0.10);">Latest Updates</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Announcements</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Stay updated with our latest news, programs, and opportunities</p>
            </div>
            <x-announcements :announcements="$announcements"></x-announcements>
            <div class="text-center mt-12">
                <a href="{{ route('announcements') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 font-semibold">
                    <span>View All Announcements</span>
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    @endif
    
    <!-- TRUSTED BY: Client Logos — only when active partners have logos -->
    @if(isset($partners) && $partners->contains(fn ($p) => filled($p->logo_path)))
    <section class="bg-white py-20 border-y border-gray-200">
        <div class="ki-shell">
            <p class="text-center text-sm uppercase tracking-wider text-gray-500 mb-8">Trusted by Leading Organizations</p>
            <x-partners></x-partners>
        </div>
    </section>
    @endif
     
    <!-- CORE SERVICES GRID -->
    <section class="bg-gray-50 py-20">
        <div class="ki-shell">
            <div class="text-center mb-16">
                <span class="ki-kicker">What we do</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Three offers. One company.</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">{{ \App\Support\KayiseOffers::MESSAGE }}</p>
            </div>
            
            @php
                $homeServices = collect(\App\Support\KayiseOffers::definitions())->values()->map(function ($offer, $i) {
                    return [
                        'index' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                        'title' => $offer['name'],
                        'items' => array_slice($offer['includes'], 0, 4),
                        'slug' => $offer['slug'],
                    ];
                });
            @endphp
            <div class="ki-content-grid mb-12">
                @foreach($homeServices as $homeService)
                    <x-ki-feature-card
                        :index="$homeService['index']"
                        :title="$homeService['title']"
                        :items="$homeService['items']"
                        :href="route('service.show', $homeService['slug'])"
                        link-text="View this service" />
                @endforeach
            </div>
            
            <div class="text-center">
                <a href="{{ route('services') }}" class="ki-btn">View all services</a>
            </div>
        </div>
    </section>

    <!-- CLIENT CASE STUDIES -->
    @if(isset($homeCaseStudies) && $homeCaseStudies->count() > 0)
    <section class="bg-white py-20">
        <div class="ki-shell">
            <div class="text-center mb-16">
                <span class="ki-kicker">Our work</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Work we have finished</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Completed projects, and what changed for the people who hired us.</p>
            </div>

            <div class="ki-content-grid mb-12">
                @foreach($homeCaseStudies as $caseStudy)
                    <x-case-study-card :case-study="$caseStudy" />
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('case-studies.index') }}" class="ki-btn">View all case studies</a>
            </div>
        </div>
    </section>
    @endif

    <!-- IN-HOUSE SOFTWARE PRODUCTS -->
    @if(isset($products) && $products->isNotEmpty())
    <section class="bg-white py-20">
        <div class="ki-shell">
            <div class="text-center mb-16">
                <span class="ki-kicker">Software we build</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">In-house products</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Tools we developed for accounting, assets, documents, and project work — available to clients on request.</p>
            </div>
            
            <!-- Software Products Grid -->
            <div class="{{ $products->count() > 3 ? 'ki-content-grid' : 'grid grid-cols-1 md:grid-cols-2 gap-6' }} mb-12">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            
            <div class="text-center mt-8">
                <p class="text-base text-gray-600 mb-4">Interested in our software solutions?</p>
                <a href="{{ route('contact') }}" class="ki-btn">Ask about these products</a>
            </div>
        </div>
    </section>
    @endif


    <!-- WHY KAYISE: dual mandate (About editorial primitives) -->
    <section class="ki-about-section ki-about-section--dark" id="why-kayise" aria-labelledby="why-kayise-heading">
        <div class="ki-shell">
            <div class="ki-about-section-head ki-about-section-head--start ki-reveal">
                <span class="ki-kicker ki-kicker--on-dark ki-kicker-left">Why Kayise</span>
                <h2 id="why-kayise-heading" class="ki-about-heading ki-about-heading--light">IT delivery that funds skills.</h2>
                <p class="ki-about-lead ki-about-lead--muted">
                    Commercial systems for organisations. Pathways for the next ICT professionals. Same company.
                </p>
                <div class="ki-about-actions">
                    <a href="{{ route('about') }}" class="ki-btn ki-btn-on-dark">Meet the team</a>
                </div>
            </div>

            <div class="ki-about-values ki-reveal" style="animation-delay: 0.1s">
                <article class="ki-card">
                    <span class="ki-card-index">01</span>
                    <h3 class="ki-card-title">Profitability</h3>
                    <p class="ki-card-body">Financial discipline, measurable ROI, and growth that funds the training work.</p>
                </article>
                <article class="ki-card">
                    <span class="ki-card-index">02</span>
                    <h3 class="ki-card-title">Youth development</h3>
                    <p class="ki-card-body">Training, mentorship, and career pathways for young South Africans entering ICT.</p>
                </article>
                <article class="ki-card">
                    <span class="ki-card-index">03</span>
                    <h3 class="ki-card-title">Integrated excellence</h3>
                    <p class="ki-card-body">Commercial delivery and skills programmes run as one business.</p>
                </article>
            </div>

            <figure class="ki-about-intro-media ki-reveal" style="animation-delay: 0.15s">
                <img
                    src="{{ asset('images/KayiseIT-Team.jpg') }}"
                    alt="Kayise IT team in Nelspruit"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                >
            </figure>
            <p class="ki-about-lead ki-about-lead--muted ki-about-media-note">Interns ship on real client work.</p>
        </div>
    </section>

    <!-- Space explore: interactive canvas jump-in -->
    @php
        $canvasSandbox = auth()->check() && auth()->user()->isSuperAdmin();
    @endphp
    <section id="ki-space-explore" class="ki-space-explore" aria-label="Explore space with Kayise IT">
        <style>
        .ki-space-explore {
            position: relative;
            background: #05080f;
            padding: 0;
            overflow: hidden;
        }
        .ki-space-explore__slot {
            position: relative;
            min-height: clamp(22rem, 52vh, 32rem);
        }
        .ki-space-explore__stage {
            position: absolute;
            inset: 0;
            overflow: hidden;
            background: #05080f;
            z-index: 1;
        }
        .ki-space-explore__stage.is-flying {
            position: fixed;
            z-index: 80;
            transition: top 0.9s cubic-bezier(0.22, 1, 0.36, 1),
                        left 0.9s cubic-bezier(0.22, 1, 0.36, 1),
                        width 0.9s cubic-bezier(0.22, 1, 0.36, 1),
                        height 0.9s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: top, left, width, height;
        }
        .ki-space-explore__stage.is-flying.is-fullscreen {
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            height: 100dvh !important;
        }
        .ki-space-explore__canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: 0;
            pointer-events: none;
        }
        /* Top occlusion layer: anchors + root cubes. */
        .ki-space-explore__hill-overlay {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: 4;
            pointer-events: none;
        }
        .ki-space-explore__veil {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            /* Viewing-deck glass: soft canopy edges, clear centre sightline. */
            background:
                linear-gradient(180deg, rgba(5, 8, 15, 0.55) 0%, transparent 18%, transparent 82%, rgba(5, 8, 15, 0.62) 100%),
                linear-gradient(90deg, rgba(5, 8, 15, 0.4) 0%, transparent 14%, transparent 86%, rgba(5, 8, 15, 0.4) 100%);
            transition: opacity 0.6s ease;
        }
        .ki-space-explore.is-immersed .ki-space-explore__veil {
            opacity: 0.55;
        }
        .ki-space-explore__hud {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 24px;
            text-align: center;
            transition: opacity 0.35s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .ki-space-explore.is-immersed .ki-space-explore__hud,
        .ki-space-explore.is-exiting .ki-space-explore__hud {
            opacity: 0;
            transform: scale(1.35);
            pointer-events: none;
        }
        .ki-space-explore__prompt {
            margin: 0;
            max-width: 22rem;
            color: var(--ki-text-on-dark-muted, rgba(248, 250, 252, 0.72));
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.9375rem;
            line-height: 1.45;
        }
        .ki-space-explore__enter {
            min-height: 48px;
            padding: 0 24px;
            border: 0;
            border-radius: 2px;
            background: var(--ki-green);
            color: #fff;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            cursor: pointer;
        }
        .ki-space-explore__enter:hover { background: var(--ki-green-800); }
        .ki-space-explore__enter:focus-visible {
            outline: 2px solid var(--ki-focus, #3fab5f);
            outline-offset: 3px;
        }
        .ki-space-explore__exit {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.55);
            color: #f8fafc;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-8px);
            transition: opacity 0.35s ease, transform 0.35s ease, background 0.18s ease, border-color 0.18s ease;
        }
        .ki-space-explore.is-immersed:not(.is-warping) .ki-space-explore__exit {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }
        .ki-space-explore__exit:hover {
            background: rgba(5, 8, 15, 0.78);
            border-color: rgba(248, 250, 252, 0.48);
        }
        .ki-space-explore__exit:focus-visible {
            outline: 2px solid var(--ki-focus, #3fab5f);
            outline-offset: 2px;
        }
        .ki-space-explore__replay {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 8;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.55);
            color: #f8fafc;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-8px);
            transition: opacity 0.35s ease, transform 0.35s ease, background 0.18s ease, border-color 0.18s ease;
        }
        .ki-space-explore.is-immersed:not(.is-warping) .ki-space-explore__replay {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }
        .ki-space-explore__replay:hover {
            background: rgba(5, 8, 15, 0.78);
            border-color: rgba(248, 250, 252, 0.48);
        }
        .ki-space-explore__replay:focus-visible {
            outline: 2px solid var(--ki-focus, #3fab5f);
            outline-offset: 2px;
        }
        .ki-space-explore__nav {
            position: absolute;
            top: 16px;
            left: 50%;
            z-index: 8;
            display: flex;
            align-items: center;
            gap: 4px;
            max-width: calc(100% - 320px);
            padding: 4px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.72);
            color: #f8fafc;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, -8px);
            transition: opacity 0.35s ease, transform 0.35s ease;
        }
        .ki-space-explore.is-immersed:not(.is-warping) .ki-space-explore__nav {
            opacity: 1;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }
        .ki-space-explore__nav-option {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            padding: 8px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
        }
        .ki-space-explore__nav-option--master {
            border-right: 1px solid rgba(248, 250, 252, 0.28);
        }
        .ki-space-explore__nav-option input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: var(--ki-blue, #183ea4);
        }
        .ki-space-explore__nav-option:has(input:disabled) {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .ki-space-explore__nav-option:focus-within {
            outline: 2px solid var(--ki-focus, #3fab5f);
            outline-offset: 2px;
        }
        .ki-space-graph-cards {
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
        }
        .ki-space-graph-card {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }
        .ki-space-graph-card__plot {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: 2;
            pointer-events: none;
        }
        .ki-space-graph-card__anchor {
            position: absolute;
            left: 0;
            top: 0;
            z-index: 3;
            pointer-events: none;
            transform-origin: center center;
        }
        .ki-space-graph-card__face {
            position: relative;
            z-index: 1;
            min-width: 96px;
            min-height: 48px;
            padding: 8px 24px 8px 12px;
            border: 1px solid rgba(248, 250, 252, 0.45);
            border-radius: 2px;
            color: #fff;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            cursor: grab;
            pointer-events: auto;
            touch-action: none;
        }
        .ki-space-graph-card__close {
            position: absolute;
            top: 4px;
            right: 4px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #fff;
            font: 600 16px/16px var(--ki-font), "Montserrat", sans-serif;
            cursor: pointer;
            pointer-events: auto;
        }
        .ki-space-graph-card__close:hover {
            color: #fecaca;
        }
        .ki-space-graph-card__close:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }
        .ki-space-graph-card.is-selected .ki-space-graph-card__face {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }
        .ki-space-tune,
        .ki-space-add {
            position: absolute;
            right: 16px;
            z-index: 7;
            font-family: var(--ki-font), "Montserrat", sans-serif;
            color: #f8fafc;
        }
        .ki-space-add {
            top: 64px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.72);
            color: #f8fafc;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
        }
        .ki-space-explore:not(.is-immersed) .ki-space-add,
        .ki-space-explore.is-exiting .ki-space-add {
            opacity: 0;
            pointer-events: none;
        }
        .ki-space-tune {
            top: 112px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 280px;
            max-height: calc(100% - 128px);
            overflow: auto;
            padding: 16px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.92);
        }
        .ki-space-tune[hidden] { display: none; }
        .ki-space-tune__head,
        .ki-space-tune__actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .ki-space-tune__head h2 {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .ki-space-tune form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .ki-space-tune label {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 0.75rem;
        }
        .ki-space-tune input,
        .ki-space-tune select {
            min-height: 32px;
            padding: 4px 8px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: #05080f;
            color: #f8fafc;
            font: inherit;
        }
        .ki-space-tune__btn {
            min-height: 32px;
            padding: 0 12px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: transparent;
            color: #f8fafc;
            font: inherit;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }
        .ki-space-tune__btn--danger {
            border-color: rgba(248, 113, 113, 0.7);
            color: #fecaca;
        }
        .ki-space-explore__exit { z-index: 8; }
        .ki-space-plan {
            position: absolute;
            right: 16px;
            bottom: 16px;
            z-index: 7;
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 280px;
            max-height: calc(100% - 32px);
            overflow: auto;
            padding: 12px;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: rgba(5, 8, 15, 0.92);
            color: #f8fafc;
            font-family: var(--ki-font), "Montserrat", sans-serif;
        }
        .ki-space-explore:not(.is-immersed) .ki-space-plan,
        .ki-space-explore.is-exiting .ki-space-plan,
        .ki-space-explore.is-playground-off .ki-space-plan,
        .ki-space-explore.is-playground-off .ki-space-add,
        .ki-space-explore.is-playground-off .ki-space-tune {
            opacity: 0;
            pointer-events: none;
        }
        .ki-space-plan__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .ki-space-plan__btns {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ki-space-plan__head h2,
        .ki-space-plan__view h2 {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .ki-space-plan__view {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .ki-space-plan canvas {
            width: 100%;
            height: 160px;
            display: block;
            border: 1px solid rgba(248, 250, 252, 0.28);
            border-radius: 2px;
            background: #05080f;
            cursor: crosshair;
            touch-action: none;
        }
        .ki-space-plan canvas.ki-space-plan__front {
            height: 112px;
        }
        .ki-space-plan__hint {
            margin: 0;
            font-size: 0.75rem;
            line-height: 1.3;
            color: rgba(248, 250, 252, 0.72);
        }
        .ki-space-plan__check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-size: 0.75rem;
            cursor: pointer;
        }
        .ki-space-plan__check input {
            width: 16px;
            height: 16px;
            margin: 0;
        }
        html.ki-space-hold {
            overflow: hidden;
        }
        html.ki-space-hold #kayise-chatbot {
            visibility: hidden;
            pointer-events: none;
        }
        @media (prefers-reduced-motion: reduce) {
            .ki-space-explore__stage.is-flying {
                transition: none;
            }
            .ki-space-explore__hud,
            .ki-space-explore__exit,
            .ki-space-explore__replay,
            .ki-space-explore__nav,
            .ki-space-explore__veil {
                transition: none;
            }
        }
        </style>

        <div class="ki-space-explore__slot">
            <div class="ki-space-explore__stage" id="ki-space-stage">
                <canvas id="ki-space-canvas" class="ki-space-explore__canvas" aria-hidden="true"></canvas>
                <div class="ki-space-explore__veil" aria-hidden="true"></div>
                <div id="ki-space-cards" class="ki-space-graph-cards">
                    <x-ki-space-graph-card />
                </div>
                <canvas id="ki-space-hill-overlay" class="ki-space-explore__hill-overlay" aria-hidden="true"></canvas>
                <div class="ki-space-explore__hud">
                    <p class="ki-space-explore__prompt">Take a short flight through the Kayise sky.</p>
                    <button type="button" class="ki-space-explore__enter" id="ki-space-enter">
                        Explore space with Kayise IT
                    </button>
        </div>
                @if ($canvasSandbox)
                <button type="button" class="ki-space-explore__replay" id="ki-space-replay" aria-label="Replay card animation">Replay</button>
                @endif
                @if ($canvasSandbox)
                <nav class="ki-space-explore__nav" aria-label="Canvas options">
                    <label class="ki-space-explore__nav-option ki-space-explore__nav-option--master">
                        <input type="checkbox" class="ki-canvas-playground" checked>
                        Playground
                    </label>
                    <label class="ki-space-explore__nav-option">
                        <input type="checkbox" class="ki-canvas-grid" checked>
                        Grid
                    </label>
                    <label class="ki-space-explore__nav-option">
                        <input type="checkbox" class="ki-canvas-lines" checked>
                        Lines
                    </label>
                    <label class="ki-space-explore__nav-option">
                        <input type="checkbox" class="ki-canvas-animation" checked>
                        Animation lines
                    </label>
                </nav>
                @endif
                <button type="button" class="ki-space-explore__exit" id="ki-space-exit" aria-label="Return to the page">
                    <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Back to reality
                </button>
                @if ($canvasSandbox)
                <button type="button" class="ki-space-add" id="ki-space-add">Add card</button>
                <aside id="ki-space-tune" class="ki-space-tune" hidden>
                    <div class="ki-space-tune__head">
                        <h2 id="ki-space-tune-title">Tune card</h2>
                        <button type="button" class="ki-space-tune__btn" id="ki-space-tune-close">Close</button>
                    </div>
                    <form id="ki-space-tune-form">
                        <label>Name <input name="label" type="text" maxlength="32"></label>
                        <label>Colour <input name="color" type="color"></label>
                    </form>
                    <div class="ki-space-tune__actions">
                        <button type="button" class="ki-space-tune__btn" id="ki-space-tune-add">Add card</button>
                        <button type="button" class="ki-space-tune__btn ki-space-tune__btn--danger" id="ki-space-tune-delete">Delete card</button>
                    </div>
                </aside>
                <aside id="ki-space-plan" class="ki-space-plan">
                    <div class="ki-space-plan__head">
                        <h2>Viewers</h2>
                        <div class="ki-space-plan__btns">
                            <button type="button" class="ki-space-tune__btn" id="ki-space-plan-remove">Remove</button>
                            <button type="button" class="ki-space-tune__btn" id="ki-space-plan-add">Add point</button>
                        </div>
                    </div>
                    <label class="ki-space-plan__check">
                        <input type="checkbox" id="ki-space-from-center" checked>
                        Originate from center
                    </label>
                    <section class="ki-space-plan__view">
                        <h2>Front</h2>
                        <canvas id="ki-space-front-canvas" class="ki-space-plan__front" aria-label="Front perspective"></canvas>
                    </section>
                    <section class="ki-space-plan__view">
                        <h2>Bird's eye</h2>
                        <canvas id="ki-space-plan-canvas" aria-label="Bird's eye"></canvas>
                    </section>
                    <section class="ki-space-plan__view">
                        <h2>Side</h2>
                        <canvas id="ki-space-side-canvas" aria-label="Side view"></canvas>
                    </section>
                    <p class="ki-space-plan__hint">P1 is the centre, P2 is the start of the runway, P3 is the end. Click a point to select it, then Remove. Add point is the only way to add another. Cmd+Shift+] brings the selected point closer, Cmd+Shift+[ sends it back. On Windows use Ctrl instead of Cmd. Front aims the line. Bird's eye moves left and right. Side moves up and down.</p>
                </aside>
                @endif
            </div>
                </div>

        <script>
        (function () {
            var section = document.getElementById('ki-space-explore');
            var stage = document.getElementById('ki-space-stage');
            var canvas = document.getElementById('ki-space-canvas');
            var hillOverlay = document.getElementById('ki-space-hill-overlay');
            var enterBtn = document.getElementById('ki-space-enter');
            var exitBtn = document.getElementById('ki-space-exit');
            if (!section || !stage || !canvas || !enterBtn || !exitBtn) return;

            var ctx = canvas.getContext('2d');
            var hillCtx = hillOverlay ? hillOverlay.getContext('2d') : null;
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var stars = [];
            var width = 0, height = 0;
            var running = true;
            var lookX = 0, lookY = 0, velX = 0, velY = 0, wantX = 0, wantY = 0;
            var pointerInside = false;
            var CARD_FOCAL = 900;
            var selectedRootCubeId = null;
            // World depth range shared by curves, depth rects, and scene elements.
            var WORLD_Z_NEAR = 1.25;
            var WORLD_Z_FAR = 15;

            function lerp(a, b, u) {
                return a + (b - a) * Math.max(0, Math.min(1, u));
            }

            /**
             * One plot for every card. Each card owns its own points.
             * A new card starts as a straight line. The bird's-eye plan edits that line.
             */
            function projectWorldPoint(wx, wy, wz, ox, oy) {
                var z = Math.max(0.2, wz);
                return {
                    x: ox + (wx / z) * CARD_FOCAL,
                    y: oy + (wy / z) * CARD_FOCAL,
                    z: z
                };
            }

            function screenCenter() {
                return { x: width * 0.5, y: height * 0.5 };
            }

            function screenToWorld(sx, sy, wz, ox, oy) {
                var z = Math.max(0.2, wz);
                return {
                    x: ((sx - ox) * z) / CARD_FOCAL,
                    y: ((sy - oy) * z) / CARD_FOCAL
                };
            }

            function stagePoint(e) {
                var rect = stage.getBoundingClientRect();
                return {
                    x: (e.clientX - rect.left) * (width / Math.max(1, rect.width)),
                    y: (e.clientY - rect.top) * (height / Math.max(1, rect.height))
                };
            }

            function endPointIndex(card) {
                var near = 0;
                var n;
                for (n = 1; n < card.points.length; n++) {
                    if (card.points[n].z < card.points[near].z) near = n;
                }
                return near;
            }

            function pointIndexById(card, id) {
                var n;
                if (!card || !id) return -1;
                for (n = 0; n < card.points.length; n++) {
                    if (card.points[n].id === id) return n;
                }
                return -1;
            }

            function pointByRole(card, role) {
                var n;
                if (!card) return null;
                for (n = 0; n < card.points.length; n++) {
                    if (card.points[n].role === role) return card.points[n];
                }
                return null;
            }

            function cardFollowIndex(card) {
                if (card.id === selectedCardId) {
                    var sel = pointIndexById(card, selectedPointId);
                    if (sel >= 0) return sel;
                }
                var i = card.followIndex;
                if (typeof i !== 'number' || i < 0 || i >= card.points.length) return endPointIndex(card);
                return i;
            }

            function selectPoint(card, id) {
                if (!card) return;
                selectedCardId = card.id;
                var idx = pointIndexById(card, id);
                if (idx < 0) idx = endPointIndex(card);
                if (!card.points[idx]) return;
                selectedPointId = card.points[idx].id;
                card.followIndex = idx;
            }

            var PLAN_X = 3;
            var PLAN_Y = 3;
            var PLAN_Z = [1.4, 14];
            var graphCards = [];
            var cardSerial = 1;
            var cardsSeeded = false;
            var selectedCardId = null;
            var selectedPointId = null;
            var planDrag = null;
            var faceDrag = null;
            var CARD_PALETTE = ['#388cff', '#39ff14', '#facc15', '#fb7185', '#c4b5fd'];

            function parseHex(hex) {
                var h = String(hex || '').replace('#', '');
                if (h.length === 3) h = h.charAt(0) + h.charAt(0) + h.charAt(1) + h.charAt(1) + h.charAt(2) + h.charAt(2);
                if (!/^[0-9a-fA-F]{6}$/.test(h)) h = '388cff';
                var n = parseInt(h, 16);
                return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
            }

            function toHex(r, g, b) {
                function byte(v) {
                    var s = Math.max(0, Math.min(255, Math.round(v))).toString(16);
                    return s.length < 2 ? '0' + s : s;
                }
                return '#' + byte(r) + byte(g) + byte(b);
            }

            function lumaOf(c) {
                return (0.2126 * c.r + 0.7152 * c.g + 0.0722 * c.b) / 255;
            }

            function lineColorFor(cardHex) {
                var src = parseHex(cardHex);
                var comp = { r: 255 - src.r, g: 255 - src.g, b: 255 - src.b };
                var dist = Math.hypot(src.r - comp.r, src.g - comp.g, src.b - comp.b);
                if (dist < 90) return lumaOf(src) > 0.5 ? '#0b1220' : '#f8fafc';
                if (lumaOf(comp) < 0.28) {
                    comp = {
                        r: Math.min(255, comp.r + 90),
                        g: Math.min(255, comp.g + 90),
                        b: Math.min(255, comp.b + 90)
                    };
                }
                return toHex(comp.r, comp.g, comp.b);
            }

            function inkFor(cardHex) {
                return lumaOf(parseHex(cardHex)) > 0.62 ? '#0b1220' : '#f8fafc';
            }

            function applyCardColors(card) {
                if (!card || !card.face) return;
                var ink = inkFor(card.color);
                card.face.style.background = card.color;
                card.face.style.color = ink;
                if (card.closeBtn) card.closeBtn.style.color = ink;
            }
            var cardHost = document.getElementById('ki-space-cards');
            var tuneEl = document.getElementById('ki-space-tune');
            var tuneForm = document.getElementById('ki-space-tune-form');
            var tuneTitle = document.getElementById('ki-space-tune-title');
            var tuneSync = false;
            var frontCanvas = document.getElementById('ki-space-front-canvas');
            var frontCtx = frontCanvas ? frontCanvas.getContext('2d') : null;
            var planCanvas = document.getElementById('ki-space-plan-canvas');
            var planCtx = planCanvas ? planCanvas.getContext('2d') : null;
            var sideCanvas = document.getElementById('ki-space-side-canvas');
            var sideCtx = sideCanvas ? sideCanvas.getContext('2d') : null;

            function clamp(n, lo, hi) {
                return Math.max(lo, Math.min(hi, n));
            }

            function makePoint(card, x, y, z, role) {
                card.pointSerial = (card.pointSerial || 0) + 1;
                var n = card.pointSerial;
                return {
                    id: card.id + '-p' + n,
                    n: n,
                    role: role || 'user',
                    x: x,
                    y: y,
                    z: z
                };
            }

            // A new line is exactly three points. Anything else comes from Add point.
            // P1 start at screen centre, P2 at the runway gate, P3 the finish.
            // The finish lands 10% in from the screen edge, along this line's aim.
            var SCREEN_EDGE_GAP = 0.10;

            function creationAim(index) {
                var aim = { x: -1.1 + index * 0.7, y: 0.42 };
                if (Math.hypot(aim.x, aim.y) < 0.2) aim.x = aim.x < 0 ? -1 : 1;
                return aim;
            }

            function endAtScreenGap(index) {
                var aim = creationAim(index);
                var len = Math.hypot(aim.x, aim.y) || 1;
                var dx = aim.x / len;
                var dy = aim.y / len;
                var vp = viewportSize();
                var w = Math.max(width || 0, vp.w || 0, 1);
                var h = Math.max(height || 0, vp.h || 0, 1);
                var halfW = w * (0.5 - SCREEN_EDGE_GAP);
                var halfH = h * (0.5 - SCREEN_EDGE_GAP);
                var tx = Math.abs(dx) < 1e-6 ? Infinity : halfW / Math.abs(dx);
                var ty = Math.abs(dy) < 1e-6 ? Infinity : halfH / Math.abs(dy);
                var reach = Math.min(tx, ty);
                var z = 2.4;
                return {
                    x: dx * reach * z / CARD_FOCAL,
                    y: dy * reach * z / CARD_FOCAL,
                    z: z
                };
            }

            function defaultLinePoints(card, index) {
                var start = { x: 0, y: 0, z: PLAN_Z[1] };
                var end = endAtScreenGap(index);
                var t = 1 - RUNWAY;
                return [
                    makePoint(card, start.x, start.y, start.z, 'start'),
                    makePoint(card, start.x + (end.x - start.x) * t, start.y + (end.y - start.y) * t, start.z + (end.z - start.z) * t, 'runway'),
                    makePoint(card, end.x, end.y, end.z, 'end')
                ];
            }

            // Medium step in perspective: about 22% closer or farther. Smaller z comes toward the viewer.
            function nudgeSelectedDepth(dir) {
                var card = activeCard();
                if (!card || !card.points.length) return;
                var idx = pointIndexById(card, selectedPointId);
                var pt = idx >= 0 ? card.points[idx] : pointByRole(card, 'end');
                if (pt && pt.role === 'start' && card.fromCenter) pt = pointByRole(card, 'end') || pt;
                if (!pt) return;
                var factor = 1.22;
                var next = dir < 0 ? pt.z / factor : pt.z * factor;
                var vp = viewportSize();
                var w = Math.max(width || 0, vp.w || 0, 1);
                var h = Math.max(height || 0, vp.h || 0, 1);
                var maxX = w * 0.48;
                var maxY = h * 0.48;
                if (dir < 0 && Math.abs(pt.x) > 1e-4) next = Math.max(next, Math.abs(pt.x) * CARD_FOCAL / maxX);
                if (dir < 0 && Math.abs(pt.y) > 1e-4) next = Math.max(next, Math.abs(pt.y) * CARD_FOCAL / maxY);
                pt.z = clamp(next, depthNear(), depthFar());
                selectPoint(card, pt.id);
                updateAndDraw(0);
            }

            function cardById(id) {
                for (var i = 0; i < graphCards.length; i++) {
                    if (graphCards[i].id === id) return graphCards[i];
                }
                return null;
            }

            function activeCard() {
                var card = cardById(selectedCardId);
                if (card) return card;
                if (!graphCards.length) return null;
                selectedCardId = graphCards[0].id;
                return graphCards[0];
            }

            function mountCardElement(card) {
                if (!cardHost || card.el) return;
                var tpl = document.getElementById('ki-space-graph-card-tpl');
                if (!tpl || !tpl.content) return;
                var el = tpl.content.firstElementChild.cloneNode(true);
                el.dataset.id = card.id;
                var plot = el.querySelector('.ki-space-graph-card__plot');
                var face = el.querySelector('.ki-space-graph-card__face');
                var closeBtn = el.querySelector('.ki-space-graph-card__close');
                var anchor = el.querySelector('.ki-space-graph-card__anchor');
                face.textContent = card.label;
                card.closeBtn = closeBtn;
                applyCardColors(card);
                cardHost.appendChild(el);
                card.el = el;
                card.plot = plot;
                card.face = face;
                card.anchor = anchor;
                card.plotCtx = plot.getContext('2d');
                if (closeBtn) {
                    closeBtn.addEventListener('pointerdown', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                    closeBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        closeCard(card.id);
                    });
                }
                face.title = 'Drag to aim the end. Click to edit.';
                face.addEventListener('pointerdown', function (e) {
                    var idx = cardFollowIndex(card);
                    var pt = card.points[idx];
                    if (!pt) return;
                    e.preventDefault();
                    e.stopPropagation();
                    selectedCardId = card.id;
                    faceDrag = {
                        pointerId: e.pointerId,
                        cardId: card.id,
                        index: idx,
                        clientX: e.clientX,
                        clientY: e.clientY,
                        startLocal: stagePoint(e),
                        wx: pt.x,
                        wy: pt.y,
                        moved: false
                    };
                    face.style.cursor = 'grabbing';
                    try { face.setPointerCapture(e.pointerId); } catch (err) {}
                });
                face.addEventListener('pointermove', function (e) {
                    if (!faceDrag || faceDrag.cardId !== card.id || faceDrag.pointerId !== e.pointerId) return;
                    if (!faceDrag.moved && Math.hypot(e.clientX - faceDrag.clientX, e.clientY - faceDrag.clientY) < 4) return;
                    faceDrag.moved = true;
                    var pt = card.points[faceDrag.index];
                    if (!pt) return;
                    var centre = screenCenter();
                    var local = stagePoint(e);
                    var origin = projectWorldPoint(faceDrag.wx, faceDrag.wy, pt.z, centre.x, centre.y);
                    var w = screenToWorld(
                        origin.x + (local.x - faceDrag.startLocal.x),
                        origin.y + (local.y - faceDrag.startLocal.y),
                        pt.z,
                        centre.x,
                        centre.y
                    );
                    pt.x = w.x;
                    pt.y = w.y;
                    e.preventDefault();
                    updateAndDraw(0);
                });
                face.addEventListener('pointerup', function (e) {
                    if (!faceDrag || faceDrag.cardId !== card.id || faceDrag.pointerId !== e.pointerId) return;
                    var moved = faceDrag.moved;
                    faceDrag = null;
                    face.style.cursor = 'grab';
                    try { face.releasePointerCapture(e.pointerId); } catch (err) {}
                    e.preventDefault();
                    e.stopPropagation();
                    if (!moved) openTuner(card.id);
                });
                face.addEventListener('pointercancel', function (e) {
                    if (!faceDrag || faceDrag.pointerId !== e.pointerId) return;
                    faceDrag = null;
                    face.style.cursor = 'grab';
                });
                face.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                });
            }

            function addCardRecord(opts, open) {
                var card = {
                    id: opts.id || ('line-' + (cardSerial++)),
                    label: opts.label || ('Line ' + (graphCards.length + 1)),
                    color: opts.color || CARD_PALETTE[graphCards.length % CARD_PALETTE.length],
                    fromCenter: opts.fromCenter !== false,
                    points: [],
                    pointSerial: 0,
                    el: null,
                    plot: null,
                    face: null,
                    plotCtx: null
                };
                card.points = defaultLinePoints(card, graphCards.length);
                graphCards.push(card);
                mountCardElement(card);
                selectPoint(card, (pointByRole(card, 'end') || card.points[card.points.length - 1]).id);
                if (open) openTuner(card.id);
                return card;
            }

            function deleteCard(id) {
                var idx = -1;
                var i;
                for (i = 0; i < graphCards.length; i++) {
                    if (graphCards[i].id === id) { idx = i; break; }
                }
                if (idx < 0) return;
                var card = graphCards[idx];
                if (card.el && card.el.parentNode) card.el.parentNode.removeChild(card.el);
                graphCards.splice(idx, 1);
                if (planDrag && planDrag.cardId === id) planDrag = null;
                if (faceDrag && faceDrag.cardId === id) faceDrag = null;
                if (selectedCardId === id) {
                    selectedCardId = graphCards.length ? graphCards[graphCards.length - 1].id : null;
                    if (selectedCardId && tuneEl && !tuneEl.hidden) openTuner(selectedCardId);
                    else if (tuneEl) tuneEl.hidden = true;
                }
                updateAndDraw(0);
            }

            function openTuner(id) {
                var card = cardById(id);
                if (!card || !tuneEl || !tuneForm) return;
                selectedCardId = id;
                tuneSync = true;
                if (tuneTitle) tuneTitle.textContent = card.label;
                tuneForm.label.value = card.label;
                tuneForm.color.value = card.color;
                tuneEl.hidden = false;
                tuneSync = false;
                updateAndDraw(0);
            }

            function applyTuner() {
                if (tuneSync) return;
                var card = cardById(selectedCardId);
                if (!card || !tuneForm) return;
                card.label = tuneForm.label.value || card.label;
                card.color = tuneForm.color.value || card.color;
                if (tuneTitle) tuneTitle.textContent = card.label;
                updateAndDraw(0);
            }

            // Originate-from-center keeps P1 on the screen centre and the other points on that ray.
            function alignFromCenter(card) {
                if (!card || !card.fromCenter || !card.points || card.points.length < 2) return;
                var start = pointByRole(card, 'start');
                if (start) {
                    start.x = 0;
                    start.y = 0;
                    start.z = PLAN_Z[1];
                }
                var originZ = start ? start.z : PLAN_Z[1];
                var aimAt = card.points.length - 1;
                var dragAt = draggingIndex(card);
                if (dragAt >= 0 && card.points[dragAt] && card.points[dragAt].role !== 'start') aimAt = dragAt;
                var aim = card.points[aimAt];
                if (!aim || aim === start) return;
                var dz = aim.z - originZ;
                if (Math.abs(dz) < 1e-4) return;
                var i, u;
                for (i = 0; i < card.points.length; i++) {
                    if (i === aimAt || card.points[i] === start) continue;
                    u = (card.points[i].z - originZ) / dz;
                    card.points[i].x = aim.x * u;
                    card.points[i].y = aim.y * u;
                }
            }

            function plotPoints(card) {
                if (!card || !card.points) return [];
                return card.points;
            }

            function syncCenterCheck() {
                var box = document.getElementById('ki-space-from-center');
                var card = cardById(selectedCardId);
                if (!box || !card || document.activeElement === box) return;
                box.checked = !!card.fromCenter;
            }

            function ensureCards() {
                if (cardsSeeded) return;
                cardsSeeded = true;
                addCardRecord({ label: 'Line', color: CARD_PALETTE[0] }, false);
            }

            function sizeCardPlot(card) {
                if (!card.plot || !card.plotCtx || width < 2) return;
                var dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
                var bw = Math.floor(width * dpr);
                var bh = Math.floor(height * dpr);
                if (card.plot.width !== bw || card.plot.height !== bh) {
                    card.plot.width = bw;
                    card.plot.height = bh;
                }
                card.plotCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            function layoutView(canvasEl) {
                if (!canvasEl) return { w: 1, h: 1 };
                var g = canvasEl.getContext('2d');
                if (!g) return { w: 1, h: 1 };
                var dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
                var w = canvasEl.clientWidth || 248;
                var h = canvasEl.clientHeight || 112;
                var bw = Math.floor(w * dpr);
                var bh = Math.floor(h * dpr);
                if (canvasEl.width !== bw || canvasEl.height !== bh) {
                    canvasEl.width = bw;
                    canvasEl.height = bh;
                }
                g.setTransform(dpr, 0, 0, dpr, 0, 0);
                return { w: w, h: h };
            }

            function planFrame(box) {
                var top = 8;
                var bottom = box.h - 28;
                var left = 44;
                var right = box.w - 8;
                return {
                    apexX: (left + right) * 0.5,
                    apexY: top,
                    baseY: Math.max(top + 1, bottom),
                    left: left,
                    right: right,
                    half: Math.max(1, (right - left) * 0.5)
                };
            }

            function planDepthCount() {
                return (PERSPECTIVE_DEPTH_ZS && PERSPECTIVE_DEPTH_ZS.length) || 30;
            }

            function depthNear() {
                var zs = PERSPECTIVE_DEPTH_ZS;
                return (zs && zs.length) ? zs[0] : 1;
            }

            function depthFar() {
                var zs = PERSPECTIVE_DEPTH_ZS;
                return (zs && zs.length) ? zs[zs.length - 1] : 30;
            }

            // Same scale as the main corridor: zNear/z. 1 is the outer rectangle, 0 is the vanishing point.
            function perspectiveT(z) {
                var zz = Math.max(0.05, z);
                return depthNear() / zz;
            }

            // World half-width of the corridor. A point on this edge lands on the matching depth rectangle.
            function corridorHalfX() {
                return (Math.max(1, width) * 0.5) * depthNear() / CARD_FOCAL;
            }

            function corridorHalfY() {
                return (Math.max(1, height) * 0.5) * depthNear() / CARD_FOCAL;
            }

            // d = 0 is the far plane (DP1, next to the apex). d = n-1 is the near plane (the base).
            function depthScaleFromFar(d) {
                var n = planDepthCount();
                var zs = PERSPECTIVE_DEPTH_ZS;
                var k = n - 1 - d;
                if (!zs || !zs.length) return (d + 1) / Math.max(1, n);
                var z = zs[Math.max(0, Math.min(zs.length - 1, k))];
                return zs[0] / z;
            }

            function worldToPlan(p, box) {
                var f = planFrame(box);
                var s = perspectiveT(p.z);
                var span = s * f.half;
                return {
                    x: f.apexX + (p.x / corridorHalfX()) * span,
                    y: f.apexY + s * (f.baseY - f.apexY)
                };
            }

            function planToWorldXZ(px, py, box) {
                var f = planFrame(box);
                var s = clamp((py - f.apexY) / (f.baseY - f.apexY), depthNear() / depthFar(), 1);
                var z = depthNear() / s;
                var span = s * f.half;
                var frac = span < 0.5 ? 0 : (px - f.apexX) / span;
                return { x: frac * corridorHalfX(), z: z };
            }

            function sideFrame(box) {
                var top = 18;
                var bottom = box.h - 8;
                var left = 28;
                var right = box.w - 8;
                return {
                    apexX: right,
                    apexY: (top + bottom) * 0.5,
                    baseX: left,
                    top: top,
                    bottom: bottom,
                    half: Math.max(1, (bottom - top) * 0.5)
                };
            }

            function worldToSide(p, box) {
                var f = sideFrame(box);
                var s = perspectiveT(p.z);
                var span = s * f.half;
                return {
                    x: f.apexX + (f.baseX - f.apexX) * s,
                    y: f.apexY + (p.y / corridorHalfY()) * span
                };
            }

            function sideToWorldYZ(px, py, box) {
                var f = sideFrame(box);
                var s = clamp((px - f.apexX) / (f.baseX - f.apexX), depthNear() / depthFar(), 1);
                var z = depthNear() / s;
                var span = s * f.half;
                var frac = span < 0.5 ? 0 : (py - f.apexY) / span;
                return { y: frac * corridorHalfY(), z: z };
            }

            function frontProject(p, box) {
                var z = Math.max(0.2, p.z);
                var fx = CARD_FOCAL * (box.w / Math.max(1, width));
                var fy = CARD_FOCAL * (box.h / Math.max(1, height));
                return {
                    x: box.w * 0.5 + (p.x / z) * fx,
                    y: box.h * 0.5 + (p.y / z) * fy
                };
            }

            function frontToWorld(px, py, z, box) {
                var zz = Math.max(0.2, z);
                var fx = CARD_FOCAL * (box.w / Math.max(1, width));
                var fy = CARD_FOCAL * (box.h / Math.max(1, height));
                return {
                    x: ((px - box.w * 0.5) * zz) / Math.max(1e-4, fx),
                    y: ((py - box.h * 0.5) * zz) / Math.max(1e-4, fy)
                };
            }

            function distToSeg(px, py, ax, ay, bx, by) {
                var dx = bx - ax;
                var dy = by - ay;
                var len2 = dx * dx + dy * dy || 1e-6;
                var t = clamp(((px - ax) * dx + (py - ay) * dy) / len2, 0, 1);
                var x = ax + dx * t;
                var y = ay + dy * t;
                return { d: Math.hypot(px - x, py - y), t: t, x: x, y: y };
            }

            function hitView(px, py, box, project) {
                var i, j, card, pts, a, b, seg, best = null;
                for (i = 0; i < graphCards.length; i++) {
                    card = graphCards[i];
                    for (j = 0; j < card.points.length; j++) {
                        var s = project(card.points[j], box);
                        if (Math.hypot(s.x - px, s.y - py) <= 12) {
                            return { kind: 'point', cardId: card.id, index: j };
                        }
                    }
                }
                for (i = 0; i < graphCards.length; i++) {
                    card = graphCards[i];
                    var drawn = plotPoints(card);
                    for (j = 0; j < drawn.length - 1; j++) {
                        a = project(drawn[j], box);
                        b = project(drawn[j + 1], box);
                        seg = distToSeg(px, py, a.x, a.y, b.x, b.y);
                        if (seg.d <= 10 && seg.t > 0.05 && seg.t < 0.95 && (!best || seg.d < best.d)) {
                            best = { kind: 'segment', cardId: card.id, d: seg.d };
                        }
                    }
                }
                return best;
            }

            // The runway is the last 10% of the line. The auto midpoint sits one
            // runway-length before that strip, so it is 10% of the line away from it.
            function approachFraction() {
                return Math.max(0.02, 1 - RUNWAY - RUNWAY);
            }

            function insertAtFraction(card, t) {
                if (!card || !card.points || card.points.length < 2) return null;
                alignFromCenter(card);
                var drawn = plotPoints(card);
                var spot = samplePath(drawn, t);
                if (!spot) return null;
                var i;
                for (i = 0; i < card.points.length; i++) {
                    var p = card.points[i];
                    if (Math.hypot(p.x - spot.x, p.y - spot.y, p.z - spot.z) < 0.12) return null;
                }
                var insertAt = spot.segment + 1;
                if (insertAt < 0) insertAt = 0;
                if (insertAt > card.points.length) insertAt = card.points.length;
                var pt = makePoint(card, spot.x, spot.y, spot.z, 'user');
                card.points.splice(insertAt, 0, pt);
                return pt;
            }

            function insertMidpoint(card) {
                var pts = card.points;
                if (!pts || pts.length < 2) return;
                var placed = insertAtFraction(card, approachFraction());
                if (!placed) {
                    var best = 0;
                    var bestLen = -1;
                    var i;
                    for (i = 0; i < pts.length - 1; i++) {
                        var len = Math.hypot(
                            pts[i + 1].x - pts[i].x,
                            pts[i + 1].y - pts[i].y,
                            pts[i + 1].z - pts[i].z
                        );
                        if (len > bestLen) { bestLen = len; best = i; }
                    }
                    var a = pts[best];
                    var b = pts[best + 1];
                    placed = makePoint(card, (a.x + b.x) * 0.5, (a.y + b.y) * 0.5, (a.z + b.z) * 0.5, 'user');
                    pts.splice(best + 1, 0, placed);
                }
                selectPoint(card, placed.id);
                card.held = true;
            }

            function removeSelectedPoint(card) {
                if (!card || !card.points || card.points.length < 2) return;
                var i = pointIndexById(card, selectedPointId);
                if (i < 0) i = card.points.length - 1;
                card.points.splice(i, 1);
                var next = card.points[Math.min(i, card.points.length - 1)];
                if (next) selectPoint(card, next.id);
            }

            function viewEventPos(e, canvasEl) {
                var r = canvasEl.getBoundingClientRect();
                return {
                    x: ((e.clientX - r.left) / Math.max(1, r.width)) * (canvasEl.clientWidth || r.width),
                    y: ((e.clientY - r.top) / Math.max(1, r.height)) * (canvasEl.clientHeight || r.height)
                };
            }

            function viewCanvas(view) {
                if (view === 'front') return frontCanvas;
                if (view === 'side') return sideCanvas;
                return planCanvas;
            }

            function viewProject(view) {
                if (view === 'front') return frontProject;
                if (view === 'side') return worldToSide;
                return worldToPlan;
            }

            function onViewDown(e, view) {
                if (e.button != null && e.button !== 0) return;
                var canvasEl = viewCanvas(view);
                if (!canvasEl) return;
                ensureCards();
                var pos = viewEventPos(e, canvasEl);
                var box = layoutView(canvasEl);
                var project = viewProject(view);
                var hit = hitView(pos.x, pos.y, box, project);
                if (!hit || hit.kind !== 'point') {
                    var cardHit = hitViewCard(pos.x, pos.y, box, project);
                    if (cardHit) {
                        var stay = cardFollowIndex(cardHit);
                        if (cardHit.points[stay]) selectPoint(cardHit, cardHit.points[stay].id);
                        else selectedCardId = cardHit.id;
                        if (tuneEl && !tuneEl.hidden) openTuner(cardHit.id);
                        e.preventDefault();
                        e.stopPropagation();
                        updateAndDraw(0);
                        return;
                    }
                }
                if (!hit) return;
                var card = cardById(hit.cardId);
                if (!card) return;
                if (hit.kind === 'segment') {
                    var endPt = pointByRole(card, 'end') || card.points[card.points.length - 1];
                    if (endPt) selectPoint(card, endPt.id);
                    if (tuneEl && !tuneEl.hidden) openTuner(card.id);
                    e.preventDefault();
                    e.stopPropagation();
                    updateAndDraw(0);
                    return;
                }
                selectPoint(card, card.points[hit.index].id);
                card.held = true;
                planDrag = { view: view, canvas: canvasEl, cardId: card.id, index: hit.index, pointerId: e.pointerId };
                if (tuneEl && !tuneEl.hidden) openTuner(card.id);
                try { canvasEl.setPointerCapture(e.pointerId); } catch (err) {}
                e.preventDefault();
                e.stopPropagation();
                updateAndDraw(0);
            }

            function onViewMove(e) {
                if (!planDrag || planDrag.pointerId !== e.pointerId) return;
                var card = cardById(planDrag.cardId);
                if (!card || !card.points[planDrag.index]) return;
                var pos = viewEventPos(e, planDrag.canvas);
                var box = layoutView(planDrag.canvas);
                var pt = card.points[planDrag.index];
                if (planDrag.view === 'front') {
                    var fw = frontToWorld(pos.x, pos.y, pt.z, box);
                    pt.x = fw.x;
                    pt.y = fw.y;
                } else if (planDrag.view === 'side') {
                    var sw = sideToWorldYZ(pos.x, pos.y, box);
                    pt.y = sw.y;
                    pt.z = sw.z;
                } else {
                    var pw = planToWorldXZ(pos.x, pos.y, box);
                    pt.x = pw.x;
                    pt.z = pw.z;
                }
                e.preventDefault();
                updateAndDraw(0);
            }

            function onViewUp(e) {
                if (!planDrag) return;
                if (e && planDrag.pointerId !== e.pointerId) return;
                var canvasEl = planDrag.canvas;
                planDrag = null;
                try { if (e && canvasEl) canvasEl.releasePointerCapture(e.pointerId); } catch (err) {}
            }

            // Same world point the explore card is parked on. Drawn on every viewer.
            function viewCardBox(card, project, box) {
                if (!card || !card.markerWorld) return null;
                var s = project(card.markerWorld, box);
                var label = String(card.label || 'Line');
                var textW = label.length * 6.4;
                var w = Math.max(44, Math.min(box.w * 0.5, textW + 18));
                var h = 18;
                return {
                    x: s.x,
                    y: s.y,
                    w: w,
                    h: h,
                    left: s.x - w * 0.5,
                    top: s.y - h * 0.5,
                    label: label
                };
            }

            function paintViewCard(g, card, project, box) {
                var chip = viewCardBox(card, project, box);
                if (!chip) return;
                var pose = card.pose || {};
                var alpha = pose.opacity == null ? 1 : pose.opacity;
                if (alpha <= 0.02) return;
                var on = card.id === selectedCardId;
                g.save();
                g.globalAlpha = alpha;
                g.fillStyle = card.color || '#388cff';
                g.fillRect(chip.left, chip.top, chip.w, chip.h);
                g.lineWidth = on ? 2 : 1;
                g.strokeStyle = on ? '#ffffff' : 'rgba(248,250,252,0.55)';
                g.strokeRect(chip.left + 0.5, chip.top + 0.5, chip.w - 1, chip.h - 1);
                g.font = '600 10px Montserrat, sans-serif';
                g.fillStyle = inkFor(card.color);
                g.textAlign = 'center';
                g.textBaseline = 'middle';
                g.fillText(chip.label, chip.x, chip.y);
                g.restore();
            }

            function hitViewCard(px, py, box, project) {
                var i, card, chip;
                for (i = graphCards.length - 1; i >= 0; i--) {
                    card = graphCards[i];
                    chip = viewCardBox(card, project, box);
                    if (!chip) continue;
                    if (px >= chip.left && px <= chip.left + chip.w && py >= chip.top && py <= chip.top + chip.h) {
                        return card;
                    }
                }
                return null;
            }

            // One plot for the explore canvas and every viewer.
            // A change to the explore line is the same change on Front, Bird's eye, and Side.
            // A change on those views is the same change on the explore line.
            function paintGraph(g, box, project) {
                graphCards.forEach(function (card) {
                    var on = card.id === selectedCardId;
                    var drawn = plotPoints(card);
                    if (animationLinesVisible()) {
                        g.beginPath();
                        drawn.forEach(function (p, i) {
                            var s = project(p, box);
                            if (i === 0) g.moveTo(s.x, s.y);
                            else g.lineTo(s.x, s.y);
                        });
                        var lineColor = lineColorFor(card.color);
                        g.lineWidth = on ? 2.5 : 1.75;
                        g.strokeStyle = lineColor;
                        g.globalAlpha = 1;
                        g.stroke();
                        strokeRunway(g, drawn, function (p) { return project(p, box); }, lineColor);
                        drawn.forEach(function (p) {
                            var s = project(p, box);
                            var picked = on && p.id === selectedPointId;
                            g.beginPath();
                            g.arc(s.x, s.y, picked ? 6 : 3.5, 0, Math.PI * 2);
                            g.fillStyle = picked ? '#fff' : lineColor;
                            g.fill();
                            if (picked) {
                                g.beginPath();
                                g.arc(s.x, s.y, 2.5, 0, Math.PI * 2);
                                g.fillStyle = lineColor;
                                g.fill();
                            }
                            paintPointId(g, s.x, s.y, p, box);
                        });
                    }
                });
                graphCards.forEach(function (card) {
                    paintViewCard(g, card, project, box);
                });
            }

            function paintWedge(g, box, project, leftLabels, rightLabels) {
                var f = planFrame(box);
                var n = planDepthCount();
                var d;
                g.clearRect(0, 0, box.w, box.h);
                g.lineCap = 'round';
                g.lineJoin = 'round';
                g.font = '600 10px Montserrat, sans-serif';
                g.fillStyle = 'rgba(248, 250, 252, 0.55)';
                g.textAlign = 'left';
                g.textBaseline = 'middle';
                g.strokeStyle = 'rgba(255,255,255,0.28)';
                g.lineWidth = 1;
                var lastLabelY = -999;
                for (d = 0; d < n; d++) {
                    var s = depthScaleFromFar(d);
                    var y = f.apexY + s * (f.baseY - f.apexY);
                    var half = s * f.half;
                    g.beginPath();
                    g.moveTo(f.apexX - half, y);
                    g.lineTo(f.apexX + half, y);
                    g.stroke();
                    if ((d === 0 || (d + 1) % 5 === 0) && y - lastLabelY > 9) {
                        g.fillText('DP' + (d + 1), 4, y);
                        lastLabelY = y;
                    }
                }
                g.beginPath();
                g.moveTo(f.apexX, f.apexY);
                g.lineTo(f.apexX - f.half, f.baseY);
                g.lineTo(f.apexX + f.half, f.baseY);
                g.closePath();
                g.lineWidth = 1.5;
                g.strokeStyle = 'rgba(255,255,255,0.85)';
                g.stroke();
                g.textAlign = 'center';
                g.textBaseline = 'top';
                g.fillText(leftLabels[0], f.apexX - f.half, f.baseY + 2);
                g.fillText(leftLabels[1], f.apexX - f.half, f.baseY + 13);
                g.fillText(rightLabels[0], f.apexX + f.half, f.baseY + 2);
                g.fillText(rightLabels[1], f.apexX + f.half, f.baseY + 13);
                paintGraph(g, box, project);
                g.beginPath();
                g.arc(f.apexX, f.apexY, 3, 0, Math.PI * 2);
                g.fillStyle = '#fff';
                g.fill();
            }

            function paintFront(box) {
                if (!frontCtx) return;
                var g = frontCtx;
                var ox = box.w * 0.5;
                var oy = box.h * 0.5;
                var depthZs = PERSPECTIVE_DEPTH_ZS || [];
                var z0 = depthZs.length ? depthZs[0] : 1;
                var d;
                g.clearRect(0, 0, box.w, box.h);
                g.lineCap = 'round';
                g.lineJoin = 'round';
                g.strokeStyle = 'rgba(255,255,255,0.4)';
                g.lineWidth = 1;
                g.beginPath();
                g.moveTo(ox, oy);
                g.lineTo(0, 0);
                g.moveTo(ox, oy);
                g.lineTo(box.w, 0);
                g.moveTo(ox, oy);
                g.lineTo(0, box.h);
                g.moveTo(ox, oy);
                g.lineTo(box.w, box.h);
                g.stroke();
                for (d = depthZs.length - 1; d >= 0; d--) {
                    var scale = z0 / depthZs[d];
                    var hw = ox * scale;
                    var hh = oy * scale;
                    var fade = depthZs.length <= 1 ? 0 : d / (depthZs.length - 1);
                    g.lineWidth = 1;
                    g.strokeStyle = 'rgba(255,255,255,' + (0.42 - fade * 0.28) + ')';
                    g.strokeRect(ox - hw, oy - hh, hw * 2, hh * 2);
                }
                paintGraph(g, box, frontProject);
                g.beginPath();
                g.arc(ox, oy, 3, 0, Math.PI * 2);
                g.fillStyle = '#fff';
                g.fill();
            }

            function paintPlan(box) {
                if (!planCtx) return;
                paintWedge(planCtx, box, worldToPlan, ['R1', 'R5'], ['R2', 'R4']);
            }

            function paintSide(box) {
                if (!sideCtx) return;
                var g = sideCtx;
                var f = sideFrame(box);
                var n = planDepthCount();
                var d;
                g.clearRect(0, 0, box.w, box.h);
                g.lineCap = 'round';
                g.lineJoin = 'round';
                g.font = '600 10px Montserrat, sans-serif';
                g.fillStyle = 'rgba(248, 250, 252, 0.55)';
                g.textAlign = 'center';
                g.textBaseline = 'bottom';
                g.strokeStyle = 'rgba(255,255,255,0.28)';
                g.lineWidth = 1;
                var lastLabelX = 9999;
                for (d = 0; d < n; d++) {
                    var s = depthScaleFromFar(d);
                    var x = f.apexX + (f.baseX - f.apexX) * s;
                    var half = s * f.half;
                    g.beginPath();
                    g.moveTo(x, f.apexY - half);
                    g.lineTo(x, f.apexY + half);
                    g.stroke();
                    if ((d === 0 || (d + 1) % 5 === 0) && lastLabelX - x > 16) {
                        g.fillText('DP' + (d + 1), x, f.top - 2);
                        lastLabelX = x;
                    }
                }
                g.beginPath();
                g.moveTo(f.apexX, f.apexY);
                g.lineTo(f.baseX, f.apexY - f.half);
                g.lineTo(f.baseX, f.apexY + f.half);
                g.closePath();
                g.lineWidth = 1.5;
                g.strokeStyle = 'rgba(255,255,255,0.85)';
                g.stroke();
                g.textAlign = 'left';
                g.textBaseline = 'bottom';
                g.fillText('R1', 2, f.apexY - f.half + 10);
                g.fillText('R2', 2, f.apexY - f.half + 21);
                g.textBaseline = 'top';
                g.fillText('R5', 2, f.apexY + f.half - 21);
                g.fillText('R4', 2, f.apexY + f.half - 10);
                paintGraph(g, box, worldToSide);
                g.beginPath();
                g.arc(f.apexX, f.apexY, 3, 0, Math.PI * 2);
                g.fillStyle = '#fff';
                g.fill();
            }

            var CARD_IN_MS = 1650;
            var CARD_OUT_MS = 1600;
            var RUNWAY = 0.1;

            function draggingIndex(card) {
                if (faceDrag && faceDrag.cardId === card.id) return faceDrag.index;
                if (planDrag && planDrag.cardId === card.id) return planDrag.index;
                return -1;
            }

            function scaleOnLine(z, finishZ) {
                var s = Math.max(0.2, finishZ) / Math.max(0.2, z);
                if (s < 0.06) s = 0.06;
                if (s > 1.35) s = 1.35;
                return s;
            }

            function easeInOut(raw) {
                return raw < 0.5 ? 4 * raw * raw * raw : 1 - Math.pow(-2 * raw + 2, 3) / 2;
            }

            function samplePath(pts, t) {
                if (!pts.length) return null;
                function pack(p, segment) {
                    return { x: p.x, y: p.y, z: p.z, segment: segment };
                }
                if (pts.length === 1 || t <= 0) return pack(pts[0], 0);
                if (t >= 1) return pack(pts[pts.length - 1], Math.max(0, pts.length - 2));
                var dist = [0];
                var i;
                for (i = 1; i < pts.length; i++) {
                    dist.push(dist[i - 1] + Math.hypot(
                        pts[i].x - pts[i - 1].x,
                        pts[i].y - pts[i - 1].y,
                        pts[i].z - pts[i - 1].z
                    ));
                }
                var total = dist[dist.length - 1] || 1;
                var target = t * total;
                for (i = 1; i < dist.length; i++) {
                    if (dist[i] < target) continue;
                    var span = dist[i] - dist[i - 1] || 1;
                    var u = (target - dist[i - 1]) / span;
                    var a = pts[i - 1];
                    var b = pts[i];
                    return {
                        x: a.x + (b.x - a.x) * u,
                        y: a.y + (b.y - a.y) * u,
                        z: a.z + (b.z - a.z) * u,
                        segment: i - 1
                    };
                }
                return pack(pts[pts.length - 1], Math.max(0, pts.length - 2));
            }

            function pointAlong(pts, along) {
                if (along <= 1) return samplePath(pts, Math.max(0, along));
                var gate = samplePath(pts, 1 - RUNWAY);
                var finish = samplePath(pts, 1);
                var extra = (along - 1) / RUNWAY;
                return {
                    x: finish.x + (finish.x - gate.x) * extra,
                    y: finish.y + (finish.y - gate.y) * extra,
                    z: finish.z + (finish.z - gate.z) * extra
                };
            }

            function flightAlong(e, closing) {
                if (!closing) return 0.05 + e * (1 - RUNWAY - 0.05);
                return (1 - RUNWAY) + e * (RUNWAY * 2);
            }

            function strokeSpan(g, pts, toScreen, t0, t1, steps) {
                if (!pts || pts.length < 2) return;
                g.beginPath();
                var i;
                var n = steps || 8;
                for (i = 0; i <= n; i++) {
                    var p = samplePath(pts, t0 + (t1 - t0) * (i / n));
                    if (!p) continue;
                    var s = toScreen(p);
                    if (i === 0) g.moveTo(s.x, s.y);
                    else g.lineTo(s.x, s.y);
                }
                g.stroke();
            }

            function strokeRunway(g, pts, toScreen, lineHex) {
                // The runway is only the stretch in front of the card, from the gate to the finish.
                var gate = 1 - RUNWAY;
                g.lineWidth = 3.5;
                g.strokeStyle = lineHex;
                g.shadowColor = lineHex;
                g.shadowBlur = 14;
                strokeSpan(g, pts, toScreen, gate, 1, 6);
                g.shadowBlur = 0;
                g.lineWidth = 2;
                g.strokeStyle = lumaOf(parseHex(lineHex)) > 0.65 ? '#0b1220' : '#f8fafc';
                strokeSpan(g, pts, toScreen, gate, 1, 6);
            }

            function attachedWorld(card, drawn) {
                var idx = cardFollowIndex(card);
                if (idx < 0) idx = 0;
                if (idx >= drawn.length) idx = drawn.length - 1;
                return drawn[idx];
            }

            function paintPointId(g, x, y, point, box) {
                if (!point) return;
                var text = 'P' + (point.n || '');
                var dx = 8;
                var dy = -8;
                if (y < 18) dy = 12;
                if (box && x > box.w - 36) dx = -24;
                g.font = '700 11px Montserrat, sans-serif';
                g.textAlign = 'left';
                g.textBaseline = 'middle';
                g.lineWidth = 3;
                g.strokeStyle = 'rgba(2, 6, 23, 0.92)';
                g.strokeText(text, x + dx, y + dy);
                g.fillStyle = '#f8fafc';
                g.fillText(text, x + dx, y + dy);
            }

            function hideCardFace(card) {
                if (!card.anchor) return;
                card.anchor.style.visibility = 'hidden';
                card.anchor.style.opacity = '0';
                card.anchor.style.pointerEvents = 'none';
            }

            function showCardFace(card) {
                if (!card.anchor) return;
                card.anchor.style.visibility = '';
                card.anchor.style.pointerEvents = '';
            }

            function cardPose(card, now) {
                var drawn = plotPoints(card);
                if (!drawn.length) return null;
                var finishZ = drawn[drawn.length - 1].z;
                var closing = card.flight && card.flight.dir === 'out';
                var dragAt = draggingIndex(card);
                var faceGrab = faceDrag && faceDrag.cardId === card.id && !faceDrag.moved;
                if (!closing && dragAt >= 0 && card.points[dragAt] && !faceGrab) {
                    card.flight = null;
                    card.held = true;
                    card.hidden = false;
                    card.docked = false;
                    showCardFace(card);
                    var dragged = card.points[dragAt];
                    return { world: dragged, scale: scaleOnLine(dragged.z, finishZ), opacity: 1 };
                }
                if (card.hidden && !card.flight) return { hide: true };
                if (card.flight) {
                    var ms = closing ? CARD_OUT_MS : CARD_IN_MS;
                    var raw = (now - card.flight.start) / ms;
                    if (raw < 0) raw = 0;
                    if (raw > 1) raw = 1;
                    var e = easeInOut(raw);
                    var world = pointAlong(drawn, flightAlong(e, closing));
                    if (closing && raw >= 1) {
                        card.flight = null;
                        card.hidden = true;
                        card.docked = false;
                        return { hide: true };
                    }
                    if (!closing && raw >= 1) {
                        card.flight = null;
                        card.held = false;
                        card.hidden = false;
                        card.docked = true;
                    }
                    var opacity = 1;
                    var scale = scaleOnLine(world.z, finishZ);
                    if (closing) {
                        opacity = Math.max(0, 1 - e);
                        scale = Math.max(0.06, scale * (1 - e * 0.85));
                    }
                    return { world: world, scale: scale, opacity: opacity };
                }
                if (card.held) {
                    var attached = attachedWorld(card, drawn);
                    return { world: attached, scale: scaleOnLine(attached.z, finishZ), opacity: 1 };
                }
                // Before the flight the card sits almost at screen centre.
                // Once it has arrived, it stops at the runway gate. The runway is the
                // stretch in front of that gate, toward the viewer, not the line behind.
                var parked = pointAlong(drawn, card.docked ? (1 - RUNWAY) : 0.05);
                return { world: parked, scale: scaleOnLine(parked.z, finishZ), opacity: card.docked ? 1 : 0.85 };
            }

            function placeCardAnchor(card, pose, centre) {
                if (!card.face || !pose) return;
                card.face.textContent = card.label;
                applyCardColors(card);
                var anchor = card.anchor || card.face;
                if (pose.hide || !pose.world) {
                    hideCardFace(card);
                    card.markerWorld = null;
                    return;
                }
                var scr = projectWorldPoint(pose.world.x, pose.world.y, pose.world.z, centre.x, centre.y);
                showCardFace(card);
                anchor.style.opacity = String(pose.opacity == null ? 1 : pose.opacity);
                anchor.style.left = scr.x + 'px';
                anchor.style.top = scr.y + 'px';
                anchor.style.transform = 'translate(-50%, -50%) scale(' + pose.scale + ')';
                if (card.el) card.el.classList.toggle('is-selected', card.id === selectedCardId && !card.hidden);
            }

            function startCardCruise() {
                if (mode !== 'cruise' && mode !== 'warp') return;
                var now = reduceMotion ? 0 : performance.now();
                graphCards.forEach(function (card) {
                    card.held = false;
                    card.hidden = false;
                    card.docked = false;
                    card.flight = { dir: 'in', start: now };
                    showCardFace(card);
                });
                updateAndDraw(0);
            }

            function closeCard(id) {
                var card = cardById(id);
                if (!card || card.hidden) return;
                card.held = false;
                card.docked = false;
                card.flight = { dir: 'out', start: reduceMotion ? 0 : performance.now() };
                updateAndDraw(0);
            }

            function paintCardPlots() {
                ensureCards();
                activeCard();
                if (hillCtx) hillCtx.clearRect(0, 0, width, height);
                var centre = screenCenter();
                graphCards.forEach(function (card) {
                    if (!card.plotCtx) return;
                    alignFromCenter(card);
                    sizeCardPlot(card);
                    var g = card.plotCtx;
                    g.clearRect(0, 0, width, height);
                    var drawn = plotPoints(card);
                    var screenPts = drawn.map(function (p) {
                        return projectWorldPoint(p.x, p.y, p.z, centre.x, centre.y);
                    });
                    g.save();
                    g.lineCap = 'round';
                    g.lineJoin = 'round';
                    var lineColor = lineColorFor(card.color);
                    if (animationLinesVisible()) {
                    var toScreen = function (p) {
                        return projectWorldPoint(p.x, p.y, p.z, centre.x, centre.y);
                    };
                    // Approach, behind the card: a plain line. It is not the runway.
                    g.shadowBlur = 0;
                    g.lineWidth = 2;
                    g.strokeStyle = lineColor;
                    g.globalAlpha = 0.55;
                    strokeSpan(g, drawn, toScreen, 0, 1 - RUNWAY, 10);
                    g.globalAlpha = 1;
                    // Runway: the space in front of the card, toward the viewer.
                    strokeRunway(g, drawn, toScreen, lineColor);
                        g.fillStyle = lineColor;
                        screenPts.forEach(function (s, si) {
                            var p = drawn[si];
                            var picked = card.id === selectedCardId && p && p.id === selectedPointId;
                            g.beginPath();
                            g.arc(s.x, s.y, picked ? 7 : 4, 0, Math.PI * 2);
                            g.fillStyle = picked ? '#fff' : lineColor;
                            g.fill();
                            if (picked) {
                                g.beginPath();
                                g.arc(s.x, s.y, 3, 0, Math.PI * 2);
                                g.fillStyle = lineColor;
                                g.fill();
                            }
                            paintPointId(g, s.x, s.y, p, { w: width, h: height });
                        });
                    }
                    g.restore();
                    if (card.points.length) {
                        var pose = cardPose(card, performance.now());
                        card.pose = pose;
                        // Keep the viewer chip on the same world point as the explore card,
                        // including after the flight ends and the card is parked.
                        card.markerWorld = (pose && pose.world && !pose.hide) ? pose.world : null;
                        placeCardAnchor(card, pose, centre);
                    } else {
                        card.pose = null;
                        card.markerWorld = null;
                    }
                });
                paintFront(layoutView(frontCanvas));
                paintPlan(layoutView(planCanvas));
                paintSide(layoutView(sideCanvas));
                syncCenterCheck();
            }


            var speed = 36;
            var targetSpeed = 36;
            var mode = 'idle'; // idle | warp | cruise | exit
            var timers = [];
            var homeRect = null;
            var speedRamp = null; // { from, to, start, duration }

            var SPEED_IDLE = 36;
            var SPEED_WARP = 520;
            var SPEED_CRUISE = 35; // 40% slower than original cruise (58)
            var SPEED_EXIT = 220;
            var WARP_HOLD_MS = 700;
            var WARP_RAMP_DOWN_MS = 900;
            var EXIT_RAMP_MS = 450;
            var STORE_KEY = 'ki-space-explore-open';

            function persistOpen(open) {
                try {
                    if (open) sessionStorage.setItem(STORE_KEY, '1');
                    else sessionStorage.removeItem(STORE_KEY);
                } catch (e) {}
            }

            function wasOpen() {
                try { return sessionStorage.getItem(STORE_KEY) === '1'; }
                catch (e) { return false; }
            }

            function clearTimers() {
                while (timers.length) clearTimeout(timers.pop());
            }

            function later(fn, ms) {
                timers.push(setTimeout(fn, ms));
            }

            function viewportSize() {
                return {
                    w: Math.max(window.innerWidth || 0, document.documentElement.clientWidth || 0),
                    h: Math.max(window.innerHeight || 0, document.documentElement.clientHeight || 0)
                };
            }

            function resize() {
                var cssW, cssH;
                // While immersed, always paint the full viewport — don't wait on the CSS expand.
                if (mode !== 'idle' || stage.classList.contains('is-flying')) {
                    var vp = viewportSize();
                    cssW = vp.w;
                    cssH = vp.h;
                } else {
                    cssW = stage.clientWidth;
                    cssH = stage.clientHeight;
                }
                if (cssW < 2 || cssH < 2) return;
                if (cssW !== width || cssH !== height || !canvas.width) {
                    var dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
                    canvas.style.width = '100%';
                    canvas.style.height = '100%';
                    canvas.width = Math.floor(cssW * dpr);
                    canvas.height = Math.floor(cssH * dpr);
                    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    if (hillOverlay && hillCtx) {
                        hillOverlay.style.width = '100%';
                        hillOverlay.style.height = '100%';
                        hillOverlay.width = Math.floor(cssW * dpr);
                        hillOverlay.height = Math.floor(cssH * dpr);
                        hillCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    }
                    width = cssW;
                    height = cssH;
                }
                var density = mode === 'idle' ? 0.0002 : 0.00032;
                var target = Math.max(360, Math.floor(width * height * density));
                if (stars.length < target) {
                    for (var i = stars.length; i < target; i++) stars[i] = spawn();
                } else if (mode === 'idle' && stars.length > target) {
                    stars.length = target;
                }
            }

            function spawn(near) {
                var angle = Math.random() * Math.PI * 2;
                var radius = Math.random() * Math.max(width, height) * 0.72;
                return {
                    x: Math.cos(angle) * radius,
                    y: Math.sin(angle) * radius,
                    z: near ? (Math.random() * 220 + 680) : (Math.random() * 820 + 180),
                    s: Math.random() * 1.55 + 0.45,
                    px: null,
                    py: null
                };
            }

            function isExploreMode() {
                return mode !== 'idle';
            }

            // One-point VP stays screen-centre in exploration (mouse look off).
            function lockVanishingPoint() {
                lookX = 0;
                lookY = 0;
                wantX = 0;
                wantY = 0;
                velX = 0;
                velY = 0;
                pointerInside = false;
            }

            function setWantFromEvent(e) {
                if (isExploreMode()) return; // exploration: fixed centre VP
                var rect = stage.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) return;
                wantX = Math.max(-1, Math.min(1, ((e.clientX - rect.left) / rect.width) * 2 - 1));
                wantY = Math.max(-1, Math.min(1, ((e.clientY - rect.top) / rect.height) * 2 - 1));
                pointerInside = true;
            }

            function glideCamera(dt) {
                if (isExploreMode()) {
                    lockVanishingPoint();
                    return;
                }
                if (!pointerInside) {
                    wantX *= Math.exp(-dt * 0.35);
                    wantY *= Math.exp(-dt * 0.35);
                }
                var ax = (wantX - lookX) * 1.6 - velX * 4.8;
                var ay = (wantY - lookY) * 1.6 - velY * 4.8;
                velX += ax * dt;
                velY += ay * dt;
                lookX = Math.max(-1, Math.min(1, lookX + velX * dt));
                lookY = Math.max(-1, Math.min(1, lookY + velY * dt));
            }

            function startSpeedRamp(from, to, durationMs) {
                speedRamp = {
                    from: from,
                    to: to,
                    start: performance.now(),
                    duration: Math.max(1, durationMs)
                };
                speed = from;
                targetSpeed = to;
            }

            function tickSpeed(now) {
                if (!speedRamp) {
                    speed = targetSpeed;
                    return;
                }
                var t = (now - speedRamp.start) / speedRamp.duration;
                if (t >= 1) {
                    speed = speedRamp.to;
                    targetSpeed = speedRamp.to;
                    speedRamp = null;
                    return;
                }
                // Linear gradient from warp → cruise (or exit → idle).
                speed = speedRamp.from + (speedRamp.to - speedRamp.from) * t;
            }

            var PERSPECTIVE_SLICE_COUNT = 24;
            var PERSPECTIVE_DEPTH_LAYERS = 30;
            /** Equal world-z steps → scale 1, 1/2, …, 1/n (gaps tighten toward VP). */
            function buildEvenDepthZs(n) {
                if (window.KiPerspectiveGrid && typeof window.KiPerspectiveGrid.buildEvenDepthZs === 'function') {
                    return window.KiPerspectiveGrid.buildEvenDepthZs(n);
                }
                var zs = [];
                var count = Math.max(1, n | 0);
                for (var k = 0; k < count; k++) {
                    zs.push(1 + k);
                }
                return zs;
            }
            var PERSPECTIVE_DEPTH_ZS = buildEvenDepthZs(PERSPECTIVE_DEPTH_LAYERS);
            var perspectiveSlices = []; // [{ id, x, y, angle, nx, ny, endX, endY }, ...]
            var perspectiveGrid = null;
            var canvasSandbox = @json($canvasSandbox);
            var playgroundOn = canvasSandbox;
            var showPerspectiveGrid = canvasSandbox;
            var showPerspectiveLines = canvasSandbox;
            var showAnimationLines = canvasSandbox;

            function reflectCanvasChecks() {
                function setGroup(selector, checked, disabled) {
                    document.querySelectorAll(selector).forEach(function (el) {
                        el.checked = checked;
                        if (disabled != null) el.disabled = disabled;
                    });
                }
                setGroup('.ki-canvas-playground', playgroundOn, false);
                setGroup('.ki-canvas-grid', showPerspectiveGrid, !playgroundOn);
                setGroup('.ki-canvas-lines', showPerspectiveLines, !playgroundOn);
                setGroup('.ki-canvas-animation', showAnimationLines, !playgroundOn);
                section.classList.toggle('is-playground-off', !playgroundOn);
                section.dataset.perspectivePlayground = playgroundOn ? '1' : '0';
            }

            function attachPerspectiveGrid() {
                if (perspectiveGrid) return true;
                if (!window.KiPerspectiveGrid || typeof window.KiPerspectiveGrid.create !== 'function') return false;
                perspectiveGrid = window.KiPerspectiveGrid.create({
                    sliceCount: PERSPECTIVE_SLICE_COUNT,
                    depthLayers: PERSPECTIVE_DEPTH_LAYERS,
                    depthZs: PERSPECTIVE_DEPTH_ZS,
                    showGrid: showPerspectiveGrid,
                    showLines: showPerspectiveLines,
                    showAnimationLines: showAnimationLines,
                    showDepthRects: showPerspectiveGrid,
                    showLabels: true,
                    enabled: true,
                    host: section
                });
                window.__kiPerspectiveGrid = perspectiveGrid;
                if (typeof setPerspectiveGridVisible === 'function') {
                    setPerspectiveGridVisible(showPerspectiveGrid);
                    setPerspectiveLinesVisible(showPerspectiveLines);
                    setAnimationLinesVisible(showAnimationLines);
                }
                return true;
            }

            function gridVisible() {
                if (!playgroundOn) return false;
                if (perspectiveGrid && typeof perspectiveGrid.isShowGrid === 'function') {
                    return perspectiveGrid.isShowGrid();
                }
                return showPerspectiveGrid;
            }

            function linesVisible() {
                if (!playgroundOn) return false;
                if (perspectiveGrid && typeof perspectiveGrid.isShowLines === 'function') {
                    return perspectiveGrid.isShowLines();
                }
                return showPerspectiveLines;
            }

            function setPerspectiveGridVisible(on) {
                showPerspectiveGrid = canvasSandbox && !!on;
                if (perspectiveGrid && typeof perspectiveGrid.setShowGrid === 'function') {
                    perspectiveGrid.setShowGrid(showPerspectiveGrid);
                } else if (perspectiveGrid && typeof perspectiveGrid.setShowDepthRects === 'function') {
                    perspectiveGrid.setShowDepthRects(showPerspectiveGrid);
                }
                section.dataset.perspectiveGrid = showPerspectiveGrid ? '1' : '0';
                reflectCanvasChecks();
                return showPerspectiveGrid;
            }

            function setPerspectiveLinesVisible(on) {
                showPerspectiveLines = canvasSandbox && !!on;
                if (perspectiveGrid && typeof perspectiveGrid.setShowLines === 'function') {
                    perspectiveGrid.setShowLines(showPerspectiveLines);
                }
                section.dataset.perspectiveLines = showPerspectiveLines ? '1' : '0';
                reflectCanvasChecks();
                return showPerspectiveLines;
            }

            function animationLinesVisible() {
                if (!playgroundOn) return false;
                if (perspectiveGrid && typeof perspectiveGrid.isShowAnimationLines === 'function') {
                    return perspectiveGrid.isShowAnimationLines();
                }
                return showAnimationLines;
            }

            function setAnimationLinesVisible(on) {
                showAnimationLines = canvasSandbox && !!on;
                if (perspectiveGrid && typeof perspectiveGrid.setShowAnimationLines === 'function') {
                    perspectiveGrid.setShowAnimationLines(showAnimationLines);
                }
                section.dataset.perspectiveAnimationLines = showAnimationLines ? '1' : '0';
                reflectCanvasChecks();
                return showAnimationLines;
            }

            function setPlayground(on) {
                playgroundOn = canvasSandbox && !!on;
                reflectCanvasChecks();
                return playgroundOn;
            }

            setPerspectiveGridVisible(canvasSandbox);
            setPerspectiveLinesVisible(canvasSandbox);
            setAnimationLinesVisible(canvasSandbox);
            setPlayground(canvasSandbox);
            if (!attachPerspectiveGrid()) {
                document.addEventListener('DOMContentLoaded', attachPerspectiveGrid);
                window.addEventListener('load', attachPerspectiveGrid);
            }

            function buildPerspectiveSlices(originX, originY) {
                var reach = Math.hypot(width, height) * 0.72;
                var step = (Math.PI * 2) / PERSPECTIVE_SLICE_COUNT;
                perspectiveSlices = [];
                for (var i = 0; i < PERSPECTIVE_SLICE_COUNT; i++) {
                    var ang = i * step;
                    var nx = Math.cos(ang);
                    var ny = Math.sin(ang);
                    // x,y = unit direction from VP; endX/endY = ray tip on the guide radius.
                    perspectiveSlices.push({
                        id: 'slice-' + i,
                        index: i,
                        x: nx,
                        y: ny,
                        angle: ang,
                        angleStart: ang,
                        angleEnd: ang + step,
                        nx: nx,
                        ny: ny,
                        endX: originX + nx * reach,
                        endY: originY + ny * reach,
                        vpX: originX,
                        vpY: originY
                    });
                }
                // Handy for debugging / later card targeting.
                section.dataset.perspectiveSlices = String(PERSPECTIVE_SLICE_COUNT);
                window.__kiPerspectiveSlices = perspectiveSlices;
                return perspectiveSlices;
            }

            function getPerspectiveSlice(idOrIndex) {
                if (typeof idOrIndex === 'number') return perspectiveSlices[idOrIndex] || null;
                for (var i = 0; i < perspectiveSlices.length; i++) {
                    if (perspectiveSlices[i].id === idOrIndex) return perspectiveSlices[i];
                }
                return null;
            }

            function makeSceneElement(id, kind, x, y, z, extra) {
                var el = { id: id, kind: kind, x: x, y: y, z: z };
                if (extra) {
                    for (var k in extra) {
                        if (Object.prototype.hasOwnProperty.call(extra, k)) el[k] = extra[k];
                    }
                }
                return el;
            }

            function sortByDepthFarFirst(items) {
                return items.slice().sort(function (a, b) {
                    return (b.z || 0) - (a.z || 0);
                });
            }

            function drawPerspectiveGuides(originX, originY) {
                if (!isExploreMode()) return;
                if (!perspectiveSlices.length) buildPerspectiveSlices(originX, originY);
                window.__kiPerspectiveDepthLayers = PERSPECTIVE_DEPTH_LAYERS;
                window.__kiPerspectiveDepthZs = PERSPECTIVE_DEPTH_ZS.slice();
                section.dataset.perspectiveDepths = String(PERSPECTIVE_DEPTH_LAYERS);
                // Clear any leftover hill-curve debug state from older builds.
                window.__kiCardMotionPath = null;
                window.__kiCardMotionAnchors = null;
                window.__kiCurveEndpointMarks = null;
                /** Four vanishing lines: VP → TL / TR / BL / BR screen corners. */
                function getScreenCornerVanishingLines(ox, oy) {
                    if (window.KiPerspectiveGrid && typeof window.KiPerspectiveGrid.screenCornerVanishingLines === 'function') {
                        return window.KiPerspectiveGrid.screenCornerVanishingLines(ox, oy, width, height);
                    }
                    return [
                        { id: 'tl', x0: ox, y0: oy, x1: 0, y1: 0 },
                        { id: 'tr', x0: ox, y0: oy, x1: width, y1: 0 },
                        { id: 'bl', x0: ox, y0: oy, x1: 0, y1: height },
                        { id: 'br', x0: ox, y0: oy, x1: width, y1: height }
                    ].map(function (L) {
                        var dx = L.x1 - L.x0;
                        var dy = L.y1 - L.y0;
                        var len = Math.hypot(dx, dy) || 1;
                        L.nx = dx / len;
                        L.ny = dy / len;
                        return L;
                    });
                }

                function drawScreenCornerVanishingLines(ox, oy) {
                    var lines = getScreenCornerVanishingLines(ox, oy);
                    window.__kiVanishingLines = lines;
                    if (window.KiPerspectiveGrid && typeof window.KiPerspectiveGrid.drawCornerVanishingLinesWithTrisections === 'function') {
                        window.KiPerspectiveGrid.drawCornerVanishingLinesWithTrisections(ctx, lines, width, height);
                        window.__kiVanishingTrisections = window.KiPerspectiveGrid.collectTrisectionMarks(lines);
                        return lines;
                    }
                    // Inline: four corner lines + two equal trisection marks each + R labels.
                    ctx.save();
                    ctx.setLineDash([]);
                    ctx.lineCap = 'round';
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = 'rgba(255,255,255,0.45)';
                    var marks = [];
                    for (var i = 0; i < lines.length; i++) {
                        var L = lines[i];
                        ctx.beginPath();
                        ctx.moveTo(L.x0, L.y0);
                        ctx.lineTo(L.x1, L.y1);
                        ctx.stroke();
                        for (var u = 1; u <= 2; u++) {
                            var t = u / 3;
                            marks.push({
                                lineId: L.id,
                                u: t,
                                x: L.x0 + (L.x1 - L.x0) * t,
                                y: L.y0 + (L.y1 - L.y0) * t,
                                nx: -L.ny,
                                ny: L.nx
                            });
                        }
                    }
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = 'rgba(255,255,255,0.85)';
                    ctx.fillStyle = 'rgba(255,255,255,0.9)';
                    for (var m = 0; m < marks.length; m++) {
                        var mark = marks[m];
                        var half = 6;
                        ctx.beginPath();
                        ctx.moveTo(mark.x - mark.nx * half, mark.y - mark.ny * half);
                        ctx.lineTo(mark.x + mark.nx * half, mark.y + mark.ny * half);
                        ctx.stroke();
                        ctx.beginPath();
                        ctx.arc(mark.x, mark.y, 2.25, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.restore();
                    window.__kiVanishingTrisections = marks;
                    var labelLines = lines.slice();
                    if (window.KiPerspectiveGrid && typeof window.KiPerspectiveGrid.screenAxisVanishingLines === 'function') {
                        labelLines = labelLines.concat(window.KiPerspectiveGrid.screenAxisVanishingLines(ox, oy, width, height));
                    } else {
                        labelLines.push(
                            { id: 'ml', x0: ox, y0: oy, x1: 0, y1: oy, nx: -1, ny: 0 },
                            { id: 'mr', x0: ox, y0: oy, x1: width, y1: oy, nx: 1, ny: 0 }
                        );
                    }
                    if (window.KiPerspectiveGrid && typeof window.KiPerspectiveGrid.drawRadialVanishingLineLabels === 'function') {
                        window.KiPerspectiveGrid.drawRadialVanishingLineLabels(ctx, labelLines, width, height);
                    }
                    return lines;
                }

                /**
                 * 30 depth rects = perspective-scaled copies of the screen rectangle.
                 * Each corner is VP + scale*(screenCorner−VP) → sits on that vanishing line.
                 */
                function drawScreenCornerDepthRects(ox, oy) {
                    var depthZs = PERSPECTIVE_DEPTH_ZS;
                    // Each depth rect is a scene element with first-class z (world depth).
                    var rectElements = [];
                    for (var d = 0; d < depthZs.length; d++) {
                        var z = depthZs[d];
                        var scale = depthZs[0] / z;
                        rectElements.push(makeSceneElement('depth-rect-' + d, 'depth-rect', 0, 0, z, {
                            layer: d,
                            scale: scale
                        }));
                    }
                    // Painter: far (larger z) first — same visual as before.
                    var drawOrder = sortByDepthFarFirst(rectElements);
                    var samples = [];
                    for (var i = 0; i < drawOrder.length; i++) {
                        var el = drawOrder[i];
                        var t = depthZs.length <= 1 ? 0 : el.layer / (depthZs.length - 1);
                        var hw = width * 0.5 * el.scale;
                        var hh = height * 0.5 * el.scale;
                        ctx.lineWidth = 1.9 - t * 1.15;
                        ctx.strokeStyle = 'rgba(255,255,255,' + (0.42 - t * 0.28) + ')';
                        ctx.strokeRect(ox - hw, oy - hh, hw * 2, hh * 2);
                        samples.push({
                            layer: el.layer,
                            z: el.z,
                            scale: el.scale,
                            id: el.id,
                            tl: { x: ox - hw, y: oy - hh, line: 'tl' },
                            tr: { x: ox + hw, y: oy - hh, line: 'tr' },
                            bl: { x: ox - hw, y: oy + hh, line: 'bl' },
                            br: { x: ox + hw, y: oy + hh, line: 'br' }
                        });
                    }
                    samples.sort(function (a, b) { return a.layer - b.layer; });
                    window.__kiDepthRectElements = rectElements;
                    window.__kiDepthRectCornerSamples = samples;
                    window.__kiDepthRectCorners = {
                        outer: {
                            scale: 1,
                            z: depthZs[0],
                            tl: { x: 0, y: 0 },
                            tr: { x: width, y: 0 },
                            bl: { x: 0, y: height },
                            br: { x: width, y: height }
                        },
                        layers: depthZs.length
                    };
                }

                // Slice data from the component when it is loaded. This page strokes the
                // 30 depth rects and the vanishing lines, and honours the grid/line toggles.
                if (window.KiPerspectiveGrid && perspectiveGrid && typeof perspectiveGrid.buildSlices === 'function') {
                    perspectiveSlices = perspectiveGrid.buildSlices(originX, originY, width, height) || perspectiveSlices;
                } else {
                    buildPerspectiveSlices(originX, originY);
                }
                section.dataset.perspectiveSlices = String(PERSPECTIVE_SLICE_COUNT);
                ctx.save();
                ctx.setLineDash([]);
                if (linesVisible()) drawScreenCornerVanishingLines(originX, originY);
                if (gridVisible()) drawScreenCornerDepthRects(originX, originY);
                paintCardPlots();

                if (linesVisible()) {
                    ctx.lineWidth = 1.15;
                    ctx.strokeStyle = 'rgba(255,255,255,0.28)';
                    ctx.beginPath();
                    ctx.moveTo(0, originY);
                    ctx.lineTo(width, originY);
                    ctx.stroke();
                }

                if (gridVisible() || linesVisible()) {
                    ctx.fillStyle = 'rgba(255,255,255,0.55)';
                    ctx.beginPath();
                    ctx.arc(originX, originY, 2.5, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.arc(originX, originY, 6, 0, Math.PI * 2);
                    ctx.stroke();
                }

                ctx.restore();
            }

            function updateAndDraw(dt, now) {
                if (!reduceMotion) {
                    glideCamera(dt);
                    tickSpeed(now || performance.now());
                }
                // Exploration: vanishing point locked to screen centre (one-point perspective).
                var originX = isExploreMode() ? width * 0.5 : width * (0.5 + lookX * 0.34);
                var originY = isExploreMode() ? height * 0.5 : height * (0.5 + lookY * 0.28);
                ctx.clearRect(0, 0, width, height);
                drawPerspectiveGuides(originX, originY);
                var useSpeed = reduceMotion ? 0 : speed;
                var driftX = (reduceMotion || isExploreMode()) ? 0 : lookX * (mode === 'warp' ? 48 : 28);
                var driftY = (reduceMotion || isExploreMode()) ? 0 : lookY * (mode === 'warp' ? 38 : 22);
                var trailBoost = mode === 'warp' || mode === 'exit' ? 1.8 : 1;
                for (var i = 0; i < stars.length; i++) {
                    var st = stars[i];
                    st.z -= useSpeed * dt;
                    st.x -= driftX * dt * (1.2 - st.z / 1200);
                    st.y -= driftY * dt * (1.2 - st.z / 1200);
                    if (st.z <= 1) { stars[i] = spawn(true); continue; }
                    var f = 220 / st.z;
                    var sx = originX + st.x * f;
                    var sy = originY + st.y * f;
                    var r = Math.max(0.55, st.s * (1.25 - st.z / 1000));
                    var a = Math.min(1, 1.15 - st.z / 1000);
                    if (sx < -80 || sx > width + 80 || sy < -80 || sy > height + 80) {
                        stars[i] = spawn(true);
                        continue;
                    }
                    ctx.globalAlpha = a;
                    ctx.strokeStyle = '#fff';
                    ctx.fillStyle = '#fff';
                    if (st.px != null && st.z < 620) {
                        var trail = Math.min(42 * trailBoost, Math.hypot(sx - st.px, sy - st.py) * trailBoost);
                        if (trail > 1.1) {
                            ctx.lineWidth = Math.max(0.55, r * 0.9);
                            ctx.beginPath();
                            ctx.moveTo(st.px, st.py);
                            ctx.lineTo(sx, sy);
                            ctx.stroke();
                        }
                    }
                    ctx.beginPath();
                    ctx.arc(sx, sy, r, 0, Math.PI * 2);
                    ctx.fill();
                    st.px = sx;
                    st.py = sy;
                }
                ctx.globalAlpha = 1;
            }

            var last = performance.now();
            function frame(now) {
                if (!running) return;
                var dt = Math.min(0.05, (now - last) / 1000);
                last = now;
                updateAndDraw(dt, now);
                if (!reduceMotion) requestAnimationFrame(frame);
            }

            function pinStageToRect(rect) {
                stage.style.top = rect.top + 'px';
                stage.style.left = rect.left + 'px';
                stage.style.width = rect.width + 'px';
                stage.style.height = rect.height + 'px';
            }

            function expandToViewport() {
                var vp = viewportSize();
                stage.style.top = '0px';
                stage.style.left = '0px';
                stage.style.width = vp.w + 'px';
                stage.style.height = vp.h + 'px';
                stage.classList.add('is-fullscreen');
            }

            function enterSpace(opts) {
                if (mode !== 'idle') return;
                var instant = !!(opts && opts.instant);
                clearTimers();
                persistOpen(true);
                lockVanishingPoint(); // centre VP for the whole flight
                document.documentElement.classList.add('ki-space-hold');
                section.classList.add('is-immersed');
                stage.classList.add('is-flying');

                if (instant) {
                    section.classList.remove('is-warping');
                    stage.classList.add('is-fullscreen');
                    expandToViewport();
                    mode = 'cruise';
                    speedRamp = null;
                    speed = SPEED_CRUISE;
                    targetSpeed = SPEED_CRUISE;
                    resize();
                    startCardCruise();
                    return;
                }

                homeRect = stage.getBoundingClientRect();
                section.classList.add('is-warping');
                pinStageToRect(homeRect);
                mode = 'warp';
                // Fill the whole viewport with stars immediately (don't wait for the expand tween).
                resize();
                updateAndDraw(0);
                stage.getBoundingClientRect();
                requestAnimationFrame(function () {
                    expandToViewport();
                    resize();
                    later(function () { resize(); }, 100);
                    later(function () { resize(); }, 500);
                    later(function () { resize(); }, 950);
                });
                if (reduceMotion) {
                    speedRamp = null;
                    speed = SPEED_CRUISE;
                    targetSpeed = SPEED_CRUISE;
                    section.classList.remove('is-warping');
                    mode = 'cruise';
                    startCardCruise();
                    return;
                }
                speedRamp = null;
                speed = SPEED_WARP;
                targetSpeed = SPEED_WARP;
                later(function () {
                    startSpeedRamp(speed, SPEED_CRUISE, WARP_RAMP_DOWN_MS);
                    section.classList.remove('is-warping');
                    mode = 'cruise';
                    resize();
                    startCardCruise();
                }, WARP_HOLD_MS);
            }

            function exitSpace() {
                if (mode !== 'cruise' && mode !== 'warp') return;
                clearTimers();
                persistOpen(false);
                section.classList.add('is-exiting', 'is-warping');
                mode = 'exit';
                if (reduceMotion) {
                    speedRamp = null;
                    speed = SPEED_IDLE;
                    targetSpeed = SPEED_IDLE;
                } else {
                    startSpeedRamp(speed, SPEED_IDLE, EXIT_RAMP_MS);
                }
                stage.classList.remove('is-fullscreen');

                var slot = section.querySelector('.ki-space-explore__slot');
                var dest = slot.getBoundingClientRect();

                later(function () {
                    pinStageToRect(dest);
                    later(function () {
                        stage.classList.remove('is-flying');
                        stage.style.top = '';
                        stage.style.left = '';
                        stage.style.width = '';
                        stage.style.height = '';
                        section.classList.remove('is-immersed', 'is-warping', 'is-exiting');
                        document.documentElement.classList.remove('ki-space-hold');
                        mode = 'idle';
                        speedRamp = null;
                        targetSpeed = SPEED_IDLE;
                        speed = SPEED_IDLE;
                        resize();
                    }, reduceMotion ? 0 : 920);
                }, reduceMotion ? 0 : 420);
            }

            enterBtn.addEventListener('click', enterSpace);
            exitBtn.addEventListener('click', exitSpace);
            var replayBtn = document.getElementById('ki-space-replay');
            if (replayBtn) replayBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                startCardCruise();
            });

            function addAnotherCard() {
                addCardRecord({
                    label: 'Line ' + (graphCards.length + 1),
                    color: CARD_PALETTE[graphCards.length % CARD_PALETTE.length]
                }, true);
                updateAndDraw(0);
            }

            var addBtn = document.getElementById('ki-space-add');
            var tuneClose = document.getElementById('ki-space-tune-close');
            var tuneAdd = document.getElementById('ki-space-tune-add');
            var tuneDelete = document.getElementById('ki-space-tune-delete');
            var planAdd = document.getElementById('ki-space-plan-add');
            var planRemove = document.getElementById('ki-space-plan-remove');
            var fromCenterBox = document.getElementById('ki-space-from-center');
            if (addBtn) addBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                addAnotherCard();
            });
            if (tuneAdd) tuneAdd.addEventListener('click', function (e) {
                e.stopPropagation();
                addAnotherCard();
            });
            if (tuneClose) tuneClose.addEventListener('click', function () {
                if (tuneEl) tuneEl.hidden = true;
                updateAndDraw(0);
            });
            if (tuneDelete) tuneDelete.addEventListener('click', function () {
                if (selectedCardId) deleteCard(selectedCardId);
            });
            if (tuneForm) tuneForm.addEventListener('input', applyTuner);
            if (planAdd) planAdd.addEventListener('click', function (e) {
                e.stopPropagation();
                var card = activeCard();
                if (!card) return;
                insertMidpoint(card);
                updateAndDraw(0);
            });
            if (planRemove) planRemove.addEventListener('click', function (e) {
                e.stopPropagation();
                var card = activeCard();
                if (!card) return;
                removeSelectedPoint(card);
                updateAndDraw(0);
            });
            if (fromCenterBox) fromCenterBox.addEventListener('change', function () {
                var card = activeCard();
                if (!card) return;
                card.fromCenter = fromCenterBox.checked;
                if (card.fromCenter) alignFromCenter(card);
                updateAndDraw(0);
            });
            function bindCanvasGroup(selector, apply) {
                document.querySelectorAll(selector).forEach(function (el) {
                    el.addEventListener('change', function () {
                        apply(el.checked);
                        updateAndDraw(0);
                    });
                });
            }
            bindCanvasGroup('.ki-canvas-playground', setPlayground);
            bindCanvasGroup('.ki-canvas-grid', setPerspectiveGridVisible);
            bindCanvasGroup('.ki-canvas-lines', setPerspectiveLinesVisible);
            bindCanvasGroup('.ki-canvas-animation', setAnimationLinesVisible);
            function bindView(canvasEl, view) {
                if (!canvasEl) return;
                canvasEl.addEventListener('pointerdown', function (e) { onViewDown(e, view); });
                canvasEl.addEventListener('pointermove', onViewMove);
                canvasEl.addEventListener('pointerup', onViewUp);
                canvasEl.addEventListener('pointercancel', onViewUp);
            }
            bindView(frontCanvas, 'front');
            bindView(planCanvas, 'plan');
            bindView(sideCanvas, 'side');

            // Not used by this page. Mac: Cmd+Shift+[ / ]. Windows: Ctrl+Shift+[ / ].
            // ] brings the selected point toward you. [ sends it back. Medium depth step.
            document.addEventListener('keydown', function (e) {
                if (mode === 'idle' || mode === 'exit') return;
                if (!e.shiftKey || e.altKey || (!e.metaKey && !e.ctrlKey)) return;
                var tag = e.target && e.target.tagName;
                if (tag === 'INPUT' || tag === 'TEXTAREA' || (e.target && e.target.isContentEditable)) return;
                var dir = 0;
                if (e.code === 'BracketRight' || e.key === '}' || e.key === ']') dir = -1;
                else if (e.code === 'BracketLeft' || e.key === '{' || e.key === '[') dir = 1;
                if (!dir) return;
                e.preventDefault();
                nudgeSelectedDepth(dir);
            });

            window.addEventListener('resize', function () {
                if (stage.classList.contains('is-flying') && mode !== 'exit') {
                    expandToViewport();
                }
                resize();
                updateAndDraw(0);
            });

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) { running = false; return; }
                if (!running) {
                    running = true;
                    last = performance.now();
                    if (!reduceMotion) requestAnimationFrame(frame);
                }
            });

            resize();
            updateAndDraw(0);
            if (!reduceMotion) requestAnimationFrame(frame);
            if (wasOpen()) enterSpace({ instant: true });
        })();
        </script>
    </section>

    <!-- Featured gallery (admin: Gallery → Featured Gallery on Homepage) -->
    @if(!empty($featuredGalleryPhotos) && count($featuredGalleryPhotos) > 0)
    <section class="bg-white py-20">
        <div class="ki-shell">
            @if($featuredGallery)
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">{{ $featuredGallery->name }}</h2>
                @if($featuredGallery->description)
                <p class="text-lg text-gray-600 max-w-3xl mx-auto whitespace-pre-line">{{ $featuredGallery->description }}</p>
                @endif
            </div>
            @endif
            @php
                $galleryWithUrls = array_map(fn($p) => array_merge($p, ['url' => asset($p['path'] ?? '')]), $featuredGalleryPhotos);
            @endphp
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6" x-data="{ 
                images: @js($galleryWithUrls),
                lightbox: false,
                selectedIndex: 0,
                openLightbox(index) {
                    this.selectedIndex = index;
                    this.lightbox = true;
                },
                nextImage() {
                    this.selectedIndex = (this.selectedIndex + 1) % this.images.length;
                },
                prevImage() {
                    this.selectedIndex = (this.selectedIndex - 1 + this.images.length) % this.images.length;
                }
            }">
                @foreach($featuredGalleryPhotos as $index => $photo)
                <div 
                    class="ki-photo cursor-pointer"
                    @click="openLightbox({{ $index }})"
                    style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;"
                >
                    <img 
                        src="{{ asset($photo['path']) }}" 
                        alt="Gallery Image {{ $index + 1 }}" 
          class="w-full h-48 object-cover"
                        loading="lazy"
                        onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'w-full h-48 bg-gray-200 flex items-center justify-center rounded-xl\'><svg class=\'w-12 h-12 text-gray-400\' fill=\'currentColor\' viewBox=\'0 0 20 20\'><path fill-rule=\'evenodd\' d=\'M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z\' clip-rule=\'evenodd\'></path></svg></div>'"
                    >
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                        <svg class="w-8 h-8 text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
            </div>
                </div>
                @endforeach
                
                <!-- Lightbox -->
                <div 
                    x-show="lightbox"
                    x-transition:enter="transition-opacity duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-300"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 p-4"
                    @click.self="lightbox = false"
                    @keydown.escape.window="lightbox = false"
                >
                    <div class="relative max-w-6xl max-h-full">
                        <button 
                            @click="lightbox = false"
                            class="absolute top-4 right-4 z-10 bg-black bg-opacity-50 text-white rounded-full p-2 hover:bg-opacity-75 transition-all duration-300 transform hover:scale-110"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        
                        <button 
                            x-show="images.length > 1"
                            @click.stop="prevImage()"
                            class="absolute left-4 top-1/2 transform -translate-y-1/2 z-10 bg-black bg-opacity-50 text-white rounded-full p-3 hover:bg-opacity-75 transition-all duration-300 transform hover:scale-110"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        
                        <button 
                            x-show="images.length > 1"
                            @click.stop="nextImage()"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 z-10 bg-black bg-opacity-50 text-white rounded-full p-3 hover:bg-opacity-75 transition-all duration-300 transform hover:scale-110"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <img 
                            x-bind:src="images[selectedIndex] ? images[selectedIndex].url : ''"
                            alt="Gallery Image"
                            class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl"
                            x-transition:enter="transition-all duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                        >
                        
                        <div 
                            x-show="images.length > 1"
                            class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black bg-opacity-70 text-white px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-sm"
                        >
                            <span x-text="selectedIndex + 1"></span> / <span x-text="images.length"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('gallery') }}" class="inline-flex items-center px-6 py-3 rounded-full text-white font-semibold transition-all duration-300 hover:shadow-xl" style="background: #16A34A;">View Gallery</a>
            </div>
        </div>
    </section>
    @endif
    
    <style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>

    <x-cta.block
        template="type-punch"
        primary-href="{{ route('contact') }}"
    />
</x-app-layout>