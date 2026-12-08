@php
    $sectionTitle = trim($__env->yieldContent('page-title'));
    $resolvedPageTitle = $sectionTitle !== '' ? $sectionTitle : ($pageTitle ?? 'Dashboard');
    $documentTitle = str_contains($resolvedPageTitle, 'Kayise IT')
        ? $resolvedPageTitle
        : $resolvedPageTitle . ' - Kayise IT Dashboard';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HJTS8XQSPF"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-HJTS8XQSPF');
    </script>

    <title>{{ $documentTitle }}</title>
    <meta name="description" content="{{ $resolvedPageTitle }} — Kayise IT admin dashboard.">
    <link rel="icon" type="{{ \App\Support\BrandKit::favicon()['type'] }}" href="{{ \App\Support\BrandKit::favicon()['href'] }}">
    <style>[x-cloak] { display: none !important; }</style>

    <!-- Tailwind CSS - Loaded first for admin panels -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    spacing: {
                        control: 'var(--ki-space-control)',
                        cluster: 'var(--ki-space-cluster)',
                        card: 'var(--ki-space-card)',
                        stack: 'var(--ki-space-stack)',
                        page: 'var(--ki-space-page)',
                    },
                    colors: {
                        'kb': {
                            50: 'var(--ki-blue-50)',
                            100: 'var(--ki-blue)',
                            200: 'var(--ki-blue-200)',
                            300: 'var(--ki-blue-300)',
                            400: 'var(--ki-blue-400)',
                            500: 'var(--ki-blue-500)',
                            600: 'var(--ki-blue-600)',
                            700: 'var(--ki-blue-700)',
                        },
                        'kg': {
                            50: 'var(--ki-green-50)',
                            100: 'var(--ki-green-100)',
                            200: 'var(--ki-green-200)',
                            300: 'var(--ki-green-300)',
                            400: 'var(--ki-green-400)',
                            500: 'var(--ki-green-500)',
                            600: 'var(--ki-green)',
                            700: 'var(--ki-green-bright)',
                            800: 'var(--ki-green-800)',
                            900: 'var(--ki-green-900)',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Vite assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/ki-ui.css') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
    @include('brand.fonts')
</head>

<body class="antialiased bg-gray-50">
    {{-- overflow-x:hidden on html/body computes overflow-y to auto, so a tall
         page scrolls the window. The shell is only one screen tall, and that
         scroll reveals empty space instead of the rest of the form. --}}
    <style>
        html, body { overflow: hidden; height: 100%; }
    </style>
    <div x-data="dashboardData()" class="flex h-screen overflow-hidden bg-slate-50" @click.away="closeDropdowns()">
        
        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex z-40 md:hidden" 
             @click="sidebarOpen = false">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
        </div>

        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
             class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0"
             x-show="sidebarOpen || window.innerWidth >= 768">
            
            <div class="flex flex-col h-full">
                <!-- Logo & Brand -->
                <div class="flex items-center justify-between px-6 h-16 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-kb-100 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">K</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">KayiseIT</h2>
                    </div>
                    <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto">
                    @include('admin.dashboard.partials._navigation')
                </nav>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
            @include('admin.dashboard.partials._header')

            <!-- Main Content Area -->
            <main class="min-h-0 flex-1 overflow-y-auto bg-slate-50">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Toast Notifications -->
    <x-alerting />

    <!-- Alpine.js CDN must load first -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Alpine.js data and functions -->
    <script>
        document.addEventListener('alpine:init', () => {
            console.log('Alpine.js initialized');
            Alpine.data('dashboardData', () => ({
                activeTab: 'dashboard',
                sidebarOpen: false,
                userDropdownOpen: false,
                
                init() {
                    console.log('Dashboard data initialized');
                },
                
                toggleSidebar() {
                    this.sidebarOpen = !this.sidebarOpen;
                },
                
                closeDropdowns() {
                    this.userDropdownOpen = false;
                },
                
                getCurrentTabTitle() {
                    const tabTitles = {
                        dashboard: 'Dashboard',
                        leads: 'Leads',
                        clients: 'Clients',
                        staff: 'Staff',
                        gallery: 'Gallery',
                        carousel: 'Carousel',
                        services: 'Services',
                        internships: 'Internships',
                        applications: 'Applications',
                        invoices: 'Invoices',
                        quotations: 'Quotations',
                        careermapping: 'Career Mapping',
                        blogs: 'Blogs',
                        settings: 'Settings'
                    };
                    return tabTitles[this.activeTab] || 'Dashboard';
                }
            }));
        });
    </script>
    @stack('scripts')
</body>
</html>
