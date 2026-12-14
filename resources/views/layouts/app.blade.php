<!DOCTYPE html>
<html lang="en" class="scroll-smooth" data-theme="{{ $siteSettings['template_theme'] ?? 'emerald-editorial' }}" style="font-size: {{ request()->routeIs('admin') ? ($siteSettings['admin_font_size'] ?? '17') : ($siteSettings['front_font_size'] ?? '16') }}px;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? (($siteSettings['site_name'] ?? 'Traveler') . ' — ' . ($siteSettings['site_tagline'] ?? 'Curated Journeys')) }}</title>
    <link rel="icon" href="{{ !empty($siteSettings['site_favicon_url']) ? $siteSettings['site_favicon_url'] : asset('images/default-favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ !empty($siteSettings['site_favicon_url']) ? $siteSettings['site_favicon_url'] : asset('images/default-favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
    <style>
        :root {
            --brand-primary: #059669;
            --brand-primary-dark: #047857;
            --brand-soft: #ecfdf5;
            --brand-border: #a7f3d0;
            --brand-accent: #0f172a;
            --page-bg: #fafaf9;
            --card-bg: #ffffff;
        }
        [data-theme="royal-sapphire"] {
            --brand-primary: #2563eb;
            --brand-primary-dark: #1d4ed8;
            --brand-soft: #eff6ff;
            --brand-border: #bfdbfe;
            --brand-accent: #0f172a;
            --page-bg: #f8fafc;
        }
        [data-theme="sunset-terracotta"] {
            --brand-primary: #c2410c;
            --brand-primary-dark: #9a3412;
            --brand-soft: #fff7ed;
            --brand-border: #fed7aa;
            --brand-accent: #292524;
            --page-bg: #fdfaf6;
        }
        [data-theme="midnight-luxury"] {
            --brand-primary: #b45309;
            --brand-primary-dark: #92400e;
            --brand-soft: #fffbeb;
            --brand-border: #fde68a;
            --brand-accent: #18181b;
            --page-bg: #f4f4f5;
        }
        body {
            font-family: '{{ $siteSettings['front_font_family'] ?? 'Plus Jakarta Sans' }}', 'Hind Siliguri', ui-sans-serif, system-ui, sans-serif;
            background-color: {{ $siteSettings['front_bg_color'] ?? '#fafaf9' }};
            color: {{ $siteSettings['front_text_color'] ?? '#1e293b' }};
        }
        @if (!empty($siteSettings['front_primary_color']))
        :root {
            --brand-primary: {{ $siteSettings['front_primary_color'] }};
            --brand-primary-dark: {{ $siteSettings['front_primary_color'] }};
        }
        @endif
        .front-header-bar {
            background-color: {{ $siteSettings['front_header_color'] ?? '#ffffff' }};
        }
        .font-editorial {
            font-family: 'Cormorant Garamond', 'Hind Siliguri', Georgia, serif;
        }
        .btn-brand {
            background-color: var(--brand-primary);
            color: #ffffff;
        }
        .btn-brand:hover {
            background-color: var(--brand-primary-dark);
        }
        .text-brand {
            color: var(--brand-primary);
        }
        .bg-brand-soft {
            background-color: var(--brand-soft);
        }
        .border-brand {
            border-color: var(--brand-border);
        }
        @keyframes bell-shake {
            0%, 100% { transform: rotate(0deg); }
            15% { transform: rotate(14deg); }
            30% { transform: rotate(-12deg); }
            45% { transform: rotate(10deg); }
            60% { transform: rotate(-8deg); }
            75% { transform: rotate(4deg); }
        }
        .bell-shake-anim {
            display: inline-block;
            transform-origin: top center;
            animation: bell-shake 2.4s ease-in-out infinite;
        }
        @keyframes notice-highlight {
            0%, 100% { box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.15); border-color: var(--brand-border); }
            50% { box-shadow: 0 0 0 6px rgba(5, 150, 105, 0.18); border-color: var(--brand-primary); }
        }
        .notice-highlight-anim {
            animation: notice-highlight 2.8s ease-in-out infinite;
        }
        /* Ultra-slim scrollbars for sidebars and main content */
        *, *::before, *::after {
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.45) transparent;
        }
        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background-color: rgba(148, 163, 184, 0.45);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(100, 116, 139, 0.7);
        }
        /* Sleek jQuery UI Datepicker theme */
        .ui-datepicker {
            background: #ffffff !important;
            border: 1px solid #d6d3d1 !important;
            border-radius: 1rem !important;
            padding: 0.75rem !important;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.08) !important;
            font-family: inherit !important;
            z-index: 9999 !important;
            width: 19rem !important;
        }
        .ui-datepicker-header {
            background: #ecfdf5 !important;
            border: 1px solid #a7f3d0 !important;
            border-radius: 0.75rem !important;
            color: #065f46 !important;
            padding: 0.45rem !important;
            margin-bottom: 0.5rem !important;
        }
        .ui-datepicker-title select {
            border-radius: 0.4rem;
            border: 1px solid #a7f3d0;
            background: #fff;
            font-size: 0.75rem;
            padding: 2px 4px;
            margin: 0 2px;
        }
        .ui-datepicker td a, .ui-datepicker td span {
            text-align: center !important;
            border-radius: 0.5rem !important;
            padding: 0.4rem 0.25rem !important;
            border: none !important;
            background: transparent !important;
            font-size: 0.78rem !important;
            font-weight: 600 !important;
        }
        .ui-datepicker td a:hover {
            background: #d1fae5 !important;
            color: #065f46 !important;
        }
        .ui-datepicker td a.ui-state-active {
            background: var(--brand-primary, #059669) !important;
            color: #ffffff !important;
        }
        .ui-datepicker td.ui-datepicker-today a {
            border: 1px solid var(--brand-primary, #059669) !important;
            color: var(--brand-primary, #059669) !important;
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden text-slate-800 antialiased selection:bg-emerald-200 selection:text-emerald-950">
    {{-- Centered Page Transition Preloader --}}
    <div id="page-preloader" class="fixed inset-0 z-[10000] flex items-center justify-center bg-white/85 backdrop-blur-sm transition-opacity duration-300">
        <div class="flex flex-col items-center gap-3">
            <div class="relative flex h-14 w-14 items-center justify-center">
                <span class="absolute inset-0 animate-spin rounded-full border-2 border-stone-200 border-t-[color:var(--brand-primary)]"></span>
                <svg class="h-6 w-6 text-brand" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
            </div>
            <span class="font-editorial text-lg font-bold tracking-wide text-slate-800">{{ $siteSettings['site_name'] ?? 'Traveler' }}</span>
        </div>
    </div>

    {{-- Global Top-Right Toast Notification Container --}}
    <div id="toast-container" class="pointer-events-none fixed top-4 right-4 z-[9999] flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0" aria-live="polite"></div>

    {{-- Global Delete / Action Confirmation Modal --}}
    <div id="confirm-modal" class="fixed inset-0 z-[9998] hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-xs" role="dialog" aria-modal="true">
        <div class="w-full max-w-sm rounded-3xl border border-stone-200 bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-base font-bold text-rose-600">!</span>
                <div>
                    <h3 id="confirm-modal-title" class="text-base font-bold text-slate-900">Confirm Deletion</h3>
                    <p id="confirm-modal-message" class="mt-1 text-xs leading-relaxed text-slate-600">Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2.5">
                <button id="confirm-modal-cancel" type="button" class="rounded-xl border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-stone-100">Cancel</button>
                <button id="confirm-modal-ok" type="button" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-rose-700">Yes, Delete</button>
            </div>
        </div>
    </div>

    {{-- Continuous Flying Airplane / Vehicle Animation Layer --}}
    @if ((($siteSettings['airplane_enabled'] ?? '1') === '1' || ($siteSettings['mobile_airplane_enabled'] ?? '1') === '1') && !request()->routeIs('admin'))
        <div id="flying-airplane-layer" class="pointer-events-none fixed inset-0 z-[9999] overflow-hidden" aria-hidden="true">
            <canvas id="airplane-trail-canvas" class="absolute inset-0 h-full w-full"></canvas>
            <div id="flying-airplane-nodes">
                <div class="flying-vehicle-node pointer-events-auto absolute top-0 left-0 cursor-grab select-none touch-none will-change-transform drop-shadow-md active:cursor-grabbing" title="Drag me anywhere!">
                    <svg id="flying-airplane-svg" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M44 24L29 27.5L19 42L14.5 42L19.5 28L8.5 29.5L5 34L2 34L4.5 24L2 14L5 14L8.5 18.5L19.5 20L14.5 6L19 6L29 20.5L44 24Z" fill="{{ $siteSettings['airplane_color'] ?? '#059669' }}"/>
                        <path d="M29 20.5L44 24L29 27.5L26 24L29 20.5Z" fill="{{ $siteSettings['airplane_accent_color'] ?? '#0f172a' }}"/>
                        <path d="M8.5 18.5L5 14L2 14L4.5 24L2 34L5 34L8.5 29.5Z" fill="{{ $siteSettings['airplane_accent_color'] ?? '#0f172a' }}"/>
                        @if (($siteSettings['airplane_wing_dot_enabled'] ?? '1') === '1')
                            <path d="M19 6L14.5 6L16.3 11L22.4 11Z" fill="{{ $siteSettings['airplane_wing_dot_color'] ?? '#f59e0b' }}"/>
                            <path d="M19 42L14.5 42L16.3 37L22.4 37Z" fill="{{ $siteSettings['airplane_wing_dot_color'] ?? '#f59e0b' }}"/>
                        @endif
                    </svg>
                </div>
            </div>
        </div>
    @endif

    @unless (request()->routeIs('admin'))
        {{-- Top Navigation Bar --}}
        <header class="front-header-bar sticky top-0 z-40 border-b border-stone-200/80 backdrop-blur-md">
            <div class="flex w-full items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-10">
                <div class="flex items-center gap-3">
                    <button
                        id="quick-sidebar-toggle"
                        type="button"
                        aria-label="Toggle Quick Access Sidebar"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-stone-200 bg-white text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h12M4 18h16"/>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
                        @if (!empty($siteSettings['site_logo_url']))
                            <img src="{{ $siteSettings['site_logo_url'] }}" alt="{{ $siteSettings['site_name'] ?? 'Traveler' }}" class="h-9 w-9 shrink-0 rounded-xl object-cover shadow-sm">
                        @else
                            <span class="btn-brand inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-sm font-bold shadow-sm">
                                {{ strtoupper(substr($siteSettings['site_name'] ?? 'T', 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <span class="font-editorial block truncate text-xl font-bold tracking-tight text-slate-900">{{ $siteSettings['site_name'] ?? 'Traveler' }}</span>
                            <span class="hidden truncate text-[11px] font-medium text-slate-500 sm:block">{{ $siteSettings['site_tagline'] ?? 'Curated Luxury & Eco Journeys' }}</span>
                        </div>
                    </a>
                </div>

                <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 lg:flex">
                    <a href="{{ route('home') }}#events" data-i18n="nav_events" class="transition hover:text-emerald-700">Events</a>
                    <a href="{{ route('home') }}#destinations" data-i18n="nav_destinations" class="transition hover:text-emerald-700">Destinations</a>
                    <a href="{{ route('home') }}#offers" data-i18n="nav_offers" class="transition hover:text-emerald-700">Limited Offers</a>
                    <a href="{{ route('home') }}#packages" data-i18n="nav_packages" class="transition hover:text-emerald-700">Packages</a>
                    <a href="{{ route('home') }}#reviews" data-i18n="nav_reviews" class="transition hover:text-emerald-700">Reviews</a>
                    <a href="{{ route('gallery') }}" data-i18n="nav_gallery" class="transition hover:text-emerald-700">Gallery</a>
                    <a href="{{ route('home') }}#faq" data-i18n="nav_faq" class="transition hover:text-emerald-700">FAQ</a>
                    <a href="{{ route('home') }}#contact" data-i18n="nav_contact" class="transition hover:text-emerald-700">Contact</a>
                </nav>

                {{-- Top-right Language Switcher + Auth State --}}
                <div class="relative flex shrink-0 items-center gap-2.5">
                    <div class="inline-flex items-center rounded-full border border-stone-200 bg-stone-100 p-0.5 text-[11px] font-semibold" role="group" aria-label="Language switcher">
                        <button type="button" data-lang-btn="en" onclick="window.TravelerI18n.setLang('en')" class="rounded-full px-2.5 py-1 transition">EN</button>
                        <button type="button" data-lang-btn="bn" onclick="window.TravelerI18n.setLang('bn')" class="rounded-full px-2.5 py-1 transition">বাংলা</button>
                    </div>

                    <a
                        id="header-login-btn"
                        href="{{ route('login') }}"
                        data-i18n="btn_login"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-slate-900 px-5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                    >
                        Login
                    </a>

                    <div id="header-user-menu" class="relative hidden">
                        <button
                            id="header-avatar-btn"
                            type="button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex items-center gap-2 rounded-full border border-stone-200 bg-white p-1 pr-3 text-left transition hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                        >
                            <img id="header-avatar-img" src="/images/default-avatar.svg" onerror="this.onerror=null;this.src='/images/default-avatar.svg';" alt="User avatar" class="h-7 w-7 rounded-full border border-emerald-200 bg-emerald-50 object-cover">
                            <span id="header-avatar-initials" class="btn-brand hidden h-7 w-7 items-center justify-center rounded-full text-xs font-bold">U</span>
                            <span id="header-user-name" class="hidden max-w-[120px] truncate text-xs font-semibold text-slate-800 sm:inline">Traveler</span>
                            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div
                            id="header-user-dropdown"
                            class="absolute right-0 mt-2 hidden w-60 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-stone-200 bg-white p-1.5 shadow-xl ring-1 ring-black/5"
                            role="menu"
                        >
                            <div class="flex items-center gap-2.5 border-b border-stone-100 px-3 py-2.5">
                                <img id="dropdown-avatar-img" src="/images/default-avatar.svg" onerror="this.onerror=null;this.src='/images/default-avatar.svg';" alt="Profile avatar" class="h-9 w-9 shrink-0 rounded-full border border-emerald-200 bg-emerald-50 object-cover">
                                <div class="min-w-0">
                                    <p id="dropdown-user-name" class="truncate text-xs font-bold text-slate-900">Traveler</p>
                                    <p id="dropdown-user-email" class="truncate text-[11px] text-slate-500"></p>
                                </div>
                            </div>
                            <a href="/dashboard" data-i18n="my_dashboard" class="mt-1 flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                                My Dashboard
                            </a>
                            <a href="/dashboard#history" data-i18n="dash_tour_history" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                                Tour History
                            </a>
                            <a href="/dashboard#wishlist" data-i18n="dash_saved_wishlist" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                                Saved Wishlist
                            </a>
                            <a href="/dashboard#rate-tour" data-i18n="dash_rate_short" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                                Rate Completed Tour
                            </a>
                            <a href="/dashboard#profile" data-i18n="dash_edit_profile" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                                Edit Profile
                            </a>
                            <a id="dropdown-admin-link" href="/admin" data-i18n="adm_console" class="hidden items-center rounded-xl px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50" role="menuitem">
                                Open Admin Console
                            </a>
                            <div class="my-1 border-t border-stone-100"></div>
                            <button
                                id="header-logout-btn"
                                type="button"
                                data-i18n="adm_sign_out"
                                class="flex w-full items-center rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                                role="menuitem"
                            >
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <script>
            (function () {
                try {
                    var hasAuth = Boolean(localStorage.getItem('traveler_token') && localStorage.getItem('traveler_user'));
                    var lb = document.getElementById('header-login-btn');
                    var um = document.getElementById('header-user-menu');
                    if (lb && um) {
                        if (hasAuth) {
                            lb.classList.add('hidden');
                            lb.style.display = 'none';
                            um.classList.remove('hidden');
                            um.style.display = 'block';
                        } else {
                            lb.classList.remove('hidden');
                            lb.style.display = '';
                            um.classList.add('hidden');
                            um.style.display = 'none';
                        }
                    }
                } catch (e) {}
            })();
        </script>

        {{-- Quick Access & Travel Info Sidebar Drawer (Slim) --}}
        <aside id="quick-access-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 max-w-[82vw] -translate-x-full transform border-r border-stone-200 bg-white/95 p-4 shadow-2xl backdrop-blur-md transition-transform duration-300">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-brand">Quick Access</p>
                    <h2 class="font-editorial text-lg font-bold text-slate-900">Traveler Hub</h2>
                </div>
                <button id="quick-sidebar-close" type="button" class="rounded-lg p-1 text-slate-400 hover:bg-stone-100 hover:text-slate-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mt-4 space-y-4 overflow-y-auto pb-10" style="max-height: calc(100vh - 80px);">
                {{-- Notifications inside Sidebar (Rotating One-by-One + Bell Shake + Highlight) --}}
                <div class="notice-highlight-anim rounded-2xl border border-brand bg-brand-soft p-3">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-brand"><span class="bell-shake-anim">🔔</span> Notifications</p>
                        <a href="/dashboard#notices" class="text-[10px] font-semibold text-brand hover:underline">View all &rarr;</a>
                    </div>
                    <div class="notice-rotator mt-2 text-[11px]" data-interval="4000">
                        @forelse ($activeNotices ?? [] as $idx => $notice)
                            <div class="notice-rotator-item rounded-xl bg-white/90 p-2.5 shadow-2xs transition-opacity duration-300 {{ $idx === 0 ? '' : 'hidden' }}">
                                <p class="font-bold text-slate-900">{{ $notice->title }}</p>
                                <p class="mt-0.5 text-slate-600">{{ $notice->message }}</p>
                            </div>
                        @empty
                            <p class="text-slate-500">No new notifications.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <p data-i18n="sb_navigation" class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Navigation</p>
                    <div class="mt-1.5 grid gap-1 text-xs font-medium">
                        <a href="{{ route('home') }}#events" data-i18n="nav_events" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Tour Events</a>
                        <a href="{{ route('home') }}#destinations" data-i18n="nav_destinations" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Featured Destinations</a>
                        <a href="{{ route('home') }}#offers" data-i18n="nav_offers" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Limited-Time Offers</a>
                        <a href="{{ route('home') }}#packages" data-i18n="nav_packages" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">All Tour Packages</a>
                        <a href="{{ route('home') }}#reviews" data-i18n="nav_reviews" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Tourist Stories &amp; Ratings</a>
                        <a href="{{ route('gallery') }}" data-i18n="nav_gallery" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Gallery</a>
                        <a href="{{ route('home') }}#faq" data-i18n="nav_faq" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">FAQ</a>
                        <a href="{{ route('home') }}#contact" data-i18n="nav_contact" class="sidebar-nav-link rounded-xl px-2.5 py-1.5 text-slate-700 hover:bg-stone-100">Contact &amp; Custom Tours</a>
                        <a href="/dashboard" data-i18n="my_dashboard" class="rounded-xl bg-brand-soft px-2.5 py-1.5 font-semibold text-brand">My Dashboard</a>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Promo Codes</p>
                    <div class="mt-2 space-y-1.5 text-[11px]">
                        <div class="flex items-center justify-between rounded-lg bg-white px-2.5 py-1.5 border border-stone-200">
                            <span class="font-mono font-bold text-slate-900">WELCOME10</span>
                            <span class="font-semibold text-brand">10% OFF</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-white px-2.5 py-1.5 border border-stone-200">
                            <span class="font-mono font-bold text-slate-900">TRAVEL500</span>
                            <span class="font-semibold text-brand">৳500 OFF</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-white p-3 text-[11px]">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">24/7 Support</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }}</p>
                    <p class="text-slate-500">{{ $siteSettings['contact_email'] ?? 'concierge@traveler.test' }}</p>
                </div>
            </div>
        </aside>
        <div id="quick-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/30 backdrop-blur-xs"></div>
    @endunless

    <main class="w-full">
        @yield('content')
    </main>

    @unless (request()->routeIs('admin'))
        <footer class="mt-20 border-t border-stone-200 bg-white">
            <div class="grid w-full gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-10">
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-2.5">
                        <span class="btn-brand inline-flex h-9 w-9 items-center justify-center rounded-xl text-sm font-bold">
                            {{ strtoupper(substr($siteSettings['site_name'] ?? 'T', 0, 1)) }}
                        </span>
                        <span class="font-editorial text-2xl font-bold text-slate-900">{{ $siteSettings['site_name'] ?? 'Traveler' }}</span>
                    </div>
                    <p class="mt-3 max-w-md text-xs leading-relaxed text-slate-500">
                        {{ $siteSettings['footer_about'] ?? 'Traveler crafts serene, transparent, and unforgettable journeys across Bangladesh.' }}
                    </p>
                    <p class="mt-3 text-xs text-slate-600">
                        <strong>Hotline:</strong> {{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }} ·
                        <strong>Email:</strong> {{ $siteSettings['contact_email'] ?? 'concierge@traveler.test' }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6 text-xs lg:col-span-3">
                    <div>
                        <p data-i18n="ft_explore" class="font-semibold uppercase tracking-wider text-slate-400">Explore</p>
                        <ul class="mt-3 space-y-2 text-slate-600">
                            <li><a href="{{ route('home') }}#events" data-i18n="nav_events" class="hover:text-emerald-700">Tour Events</a></li>
                            <li><a href="{{ route('home') }}#destinations" data-i18n="nav_destinations" class="hover:text-emerald-700">Destinations</a></li>
                            <li><a href="{{ route('home') }}#offers" data-i18n="nav_offers" class="hover:text-emerald-700">Limited Offers</a></li>
                            <li><a href="{{ route('home') }}#packages" data-i18n="nav_packages" class="hover:text-emerald-700">Tour Packages</a></li>
                            <li><a href="{{ route('home') }}#reviews" data-i18n="nav_reviews" class="hover:text-emerald-700">Tourist Reviews</a></li>
                            <li><a href="{{ route('gallery') }}" data-i18n="nav_gallery" class="hover:text-emerald-700">Gallery</a></li>
                        </ul>
                    </div>
                    <div>
                        <p data-i18n="ft_support" class="font-semibold uppercase tracking-wider text-slate-400">Support</p>
                        <ul class="mt-3 space-y-2 text-slate-600">
                            <li><a href="{{ route('home') }}#faq" data-i18n="nav_faq" class="hover:text-emerald-700">FAQ</a></li>
                            <li><a href="{{ route('home') }}#contact" data-i18n="nav_contact" class="hover:text-emerald-700">Contact Form</a></li>
                            <li><a href="{{ route('privacy.policy') }}" data-i18n="legal_privacy_title" class="hover:text-emerald-700">Privacy Policy</a></li>
                            <li><a href="{{ route('terms.conditions') }}" data-i18n="legal_terms_title" class="hover:text-emerald-700">Terms &amp; Conditions</a></li>
                            <li><a href="/dashboard" data-i18n="my_dashboard" class="hover:text-emerald-700">My Dashboard</a></li>
                            <li><a href="/admin" data-i18n="adm_console" class="hover:text-emerald-700">Admin Console</a></li>
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <p data-i18n="ft_newsletter" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Newsletter Dispatch</p>
                    <p data-i18n="ft_newsletter_sub" class="mt-2 text-xs text-slate-500">Get seasonal routes, flash deals, and hidden gem alerts.</p>
                    <form id="footer-newsletter-form" class="mt-3 flex gap-2">
                        <input id="footer-newsletter-email" type="email" required placeholder="you@example.com" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                        <button type="submit" data-i18n="btn_subscribe" class="btn-brand shrink-0 rounded-xl px-4 py-2 text-xs font-semibold transition">Subscribe</button>
                    </form>
                    <p id="footer-newsletter-msg" class="mt-2 hidden text-[11px]"></p>
                </div>
            </div>
            <div class="border-t border-stone-100 px-4 py-4 text-center text-[11px] text-slate-400 sm:px-6 lg:px-10">
                &copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Traveler' }}. All rights reserved.
            </div>
        </footer>
    @endunless

    {{-- Project-wide Scroll To Top Button --}}
    <button
        id="scroll-to-top-btn"
        type="button"
        aria-label="Scroll to top"
        class="btn-brand fixed right-5 bottom-5 z-40 hidden h-11 w-11 items-center justify-center rounded-full shadow-lg transition hover:scale-110"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    @include('partials.booking-confirm-modal')

    <script>
        window.TravelerI18n = {
            STORAGE_KEY: 'traveler_lang',
            DEFAULT_LANG: @js($siteSettings['default_locale'] ?? 'en'),
            dict: {
                en: {
                    nav_destinations: 'Destinations',
                    nav_offers: 'Limited Offers',
                    nav_packages: 'Packages',
                    nav_reviews: 'Reviews',
                    nav_gallery: 'Gallery',
                    nav_faq: 'FAQ',
                    nav_contact: 'Contact',
                    btn_login: 'Login',
                    sec_flash_deals: 'Flash Deals',
                    sec_limited_offers: 'Limited-Time Offers',
                    sec_explore_bd: 'Explore Bangladesh',
                    sec_featured_destinations: 'Featured Destinations',
                    sec_all_inclusive: 'All-Inclusive Journeys',
                    sec_curated_packages: 'Curated Tour Packages',
                    sec_verified_stories: 'Verified Stories',
                    sec_tourist_reviews: 'Tourist Highlights & Reviews',
                    sec_help_center: 'Help Center',
                    sec_faq: 'Frequently Asked Questions',
                    sec_get_in_touch: 'Get In Touch',
                    sec_plan_journey: 'Plan Your Custom Journey',
                    sec_newsletter_title: 'Subscribe to curated escapes & secret flash deals.',
                    view_details: 'View Details',
                    explore_packages: 'Explore Packages →',
                    back_destinations: '← Back to all destinations',
                    about_destination: 'About This Destination',
                    available_packages_in: 'Available Packages in',
                    click_package_hint: 'Click any package to inspect full itinerary, inclusions, ratings & instant booking.',
                    my_dashboard: 'My Dashboard',
                    notifications_title: 'Notifications',
                    view_all: 'View all →',
                    adm_overview: '📊 Overview & Reports',
                    adm_destinations: '🗺️ Destinations',
                    adm_packages: '🧭 Packages & Places',
                    adm_bookings: '🧳 Bookings & Completed',
                    adm_tourists: '👥 Tourist List',
                    adm_wishlists: '♥ Tourist Wishlists',
                    adm_subscribers: '📬 Subscribed Users',
                    adm_reviews: '★ Reviews & Ratings',
                    adm_offers: '🔥 Limited-Time Offers',
                    adm_promos: '🎟️ Coupon Management',
                    adm_expenses: '💰 Expense Calculation',
                    adm_notices: '📢 Notice Generation',
                    adm_inquiries: '✉️ Contact Inquiries',
                    adm_activity: '🕒 Activity & History',
                    adm_appearance: '✈️ Banner & Airplane',
                    adm_gallery: '🖼️ Media Gallery',
                    adm_settings: '⚙️ Site Settings & Theme',
                    adm_user_manual: 'User Manual',
                    manual_guide_badge: 'GUIDE',
                    manual_modal_title: 'User Manual',
                    manual_modal_subtitle: 'Interactive 3D Flipbook & Operations Guide',
                    manual_loading: 'Loading...',
                    manual_preparing: 'Preparing Bangla manual...',
                    manual_download_pdf: 'Download PDF',
                    manual_to_flip: 'to flip',
                    manual_to_close: 'to close',
                    manual_progress: 'Progress',
                    manual_cover_btn: 'Cover',
                    manual_end_btn: 'End',
                    manual_prev_page: 'Previous Page',
                    manual_next_page: 'Next Page',
                    manual_close: 'Close User Manual',
                    manual_cover_label: 'Cover',
                    manual_back_cover_label: 'Back Cover',
                    manual_page_label: 'Page',
                    manual_load_error_title: 'Could not load the manual',
                    manual_load_error_desc: 'The manual PDF is currently unavailable. Please try downloading or reloading.',
                    manual_direct_download: 'Download Directly',
                    manual_reload: 'Reload',
                    adm_view_site: 'View Site ↗',
                    adm_sign_out: 'Sign Out',
                    adm_console: 'Admin Console',
                    sb_navigation: 'Navigation',
                    sb_quick_access: 'Quick Access',
                    sb_travel_info: 'Travel Info',
                    sb_member_hub: 'Member Hub',
                    sb_member_desc: 'Manage bookings, wishlists & ratings.',
                    ft_explore: 'Explore',
                    ft_support: 'Support',
                    ft_newsletter: 'Newsletter Dispatch',
                    ft_newsletter_sub: 'Get seasonal routes, flash deals, and hidden gem alerts.',
                    btn_subscribe: 'Subscribe',
                    btn_join_newsletter: 'Join Newsletter',
                    btn_send_inquiry: 'Send Inquiry to Concierge',
                    btn_book_trip: '+ Book New Trip',
                    btn_save_profile: 'Save Profile',
                    btn_confirm_book: 'Confirm & Book',
                    btn_apply: 'Apply',
                    btn_sign_in: 'Sign In',
                    btn_create_account: 'Create Account',
                    btn_google_signin: 'Continue with Google',
                    google_tourist_only: 'Google sign-in is available for tourist accounts only.',
                    pay_method_label: 'Payment Method',
                    pay_sslcommerz: 'SSLCommerz (Card / bKash / Nagad)',
                    pay_cash: 'Pay Cash',
                    pkg_back: '← Back to all packages',
                    pkg_itinerary: 'Day-by-Day Itinerary',
                    pkg_included: '✓ What\'s Included',
                    pkg_excluded: '✕ What\'s Excluded',
                    pkg_reviews_title: 'Tourist Reviews & Ratings',
                    pkg_checkout: 'Package Checkout',
                    pkg_per_person: 'per person',
                    pkg_subtotal: 'Subtotal',
                    pkg_discount: 'Discount',
                    pkg_final_total: 'Final Total',
                    dash_account: 'Traveler Account',
                    dash_subtitle: 'Everything about your trips, wishlist, notices, promos, reviews, and profile.',
                    dash_total_trips: 'Total Trips',
                    dash_active_bookings: 'Active Bookings',
                    dash_completed_tours: 'Completed Tours',
                    dash_saved_wishlist: 'Saved Wishlist',
                    dash_available_promos: 'Available Promos',
                    dash_notice_board: 'Official Notice Board',
                    dash_announcements: 'Announcements & Travel Alerts',
                    dash_edit_profile: 'Edit Profile',
                    dash_tour_history: 'Tour History & Bookings',
                    dash_wishlist_title: 'Saved Wishlist',
                    dash_rate_title: 'Rate Completed Tour & Experience',
                    dash_inquiries_title: 'My Inquiries',
                    auth_welcome: 'Welcome back',
                    auth_subtitle: 'Sign in to continue your booking or manage trips.',
                    search_placeholder: 'Search Sajek, Cox\'s Bazar, Sylhet, Bandarban...',
                    ct_name_label: 'Full Name *',
                    ct_email_label: 'Email Address *',
                    ct_phone_label: 'Phone',
                    ct_dest_label: 'Destination Interest',
                    ct_date_label: 'Travel Date',
                    ct_group_label: 'Group Size',
                    ct_budget_label: 'Budget Range',
                    ct_subject_label: 'Subject',
                    ct_message_label: 'Message & Special Requests *',
                    adm_kpi_revenue: 'Total Revenue',
                    adm_kpi_expenses: 'Total Expenses',
                    adm_kpi_profit: 'Net Profit',
                    adm_kpi_completed: 'Completed Tours',
                    adm_kpi_tourists: 'Registered Tourists',
                    adm_kpi_subs: 'Newsletter Subscribers',
                    adm_kpi_wishlists: 'Wishlist Saves',
                    adm_kpi_offers: 'Active Flash Offers',
                    adm_kpi_inquiries: 'New Inquiries',
                    adm_recent_bookings: 'Recent Bookings',
                    adm_live_activity: 'Live Activity Feed',
                    tbl_booking_code: 'Booking Code',
                    tbl_package: 'Package',
                    tbl_travel_date: 'Travel Date',
                    tbl_travelers: 'Travelers',
                    tbl_promo: 'Promo',
                    tbl_final_total: 'Final Total',
                    tbl_status: 'Status',
                    lbl_full_name: 'Full Name',
                    lbl_phone: 'Phone',
                    lbl_whatsapp: 'WhatsApp Number',
                    lbl_avatar_url: 'Avatar URL (Optional)',
                    lbl_upload_photo: 'Upload Profile Photo',
                    lbl_email: 'Email',
                    lbl_password: 'Password',
                    lbl_identifier: 'Email (or Admin Username)',
                    lbl_travelers: 'Travelers',
                    lbl_preferred_date: 'Preferred Travel Date',
                    lbl_promo_code: 'Promo Code',
                    lbl_save_wishlist: 'Save to Wishlist',
                    lbl_site_name: 'Site Name',
                    lbl_site_logo: 'Site Logo URL',
                    lbl_site_tagline: 'Site Tagline',
                    lbl_default_lang: 'Default Language (Bangla / English)',
                    lbl_contact_email: 'Contact Email',
                    lbl_contact_phone: 'Contact Phone',
                    lbl_office_address: 'Office Address',
                    lbl_currency: 'Currency Symbol',
                    lbl_footer_about: 'Footer About Text',
                    lbl_primary_color: 'Primary Color',
                    lbl_page_bg: 'Page Background',
                    lbl_header_color: 'Header Color',
                    lbl_text_color: 'Text Color',
                    lbl_font_family: 'Font Family',
                    lbl_font_size: 'Font Size (px)',
                    lbl_sidebar_bg: 'Sidebar BG',
                    lbl_sidebar_text: 'Sidebar Text',
                    lbl_workspace_bg: 'Workspace BG',
                    lbl_top_header_bg: 'Top Header BG',
                    btn_save_settings: 'Save Site Settings',
                    btn_save_appearance: 'Save Banner & Animation Settings',
                    lbl_dest_name: 'Destination Name',
                    lbl_division: 'Division',
                    lbl_country: 'Country',
                    lbl_pkg_title: 'Package Title',
                    lbl_days: 'Days',
                    lbl_price: 'Price (৳)',
                    lbl_max_guests: 'Max Guests',
                    lbl_short_summary: 'Short Summary',
                    lbl_full_desc: 'Full Detailed Description',
                    btn_save_dest: 'Save Destination',
                    btn_save_pkg: 'Save Package',
                    btn_reset: 'Reset',
                    adm_h_dest_form: 'Add / Edit Featured Destination',
                    adm_h_all_dest: 'All Destinations',
                    adm_h_pkg_form: 'Add / Edit Package',
                    adm_h_all_pkg: 'All Packages',
                    adm_h_bookings: 'All Bookings & Status Management',
                    adm_h_completed: '✓ Tour Completed Tourist List',
                    adm_h_completed_sub: 'Tourists who have successfully completed their trips.',
                    adm_h_tourists: 'Registered Tourists',
                    adm_h_wishlists: 'Tourist Wishlists',
                    adm_h_subscribers: 'Newsletter Subscribed Users',
                    adm_h_rev_form: 'Add / Edit Manual Review',
                    adm_h_all_rev: 'All Reviews & Ratings',
                    adm_h_offer_form: 'Create Limited-Time Offer',
                    adm_h_all_offers: 'Active & Scheduled Offers',
                    adm_h_promo_form: 'Create Coupon / Promo',
                    adm_h_all_promos: 'All Coupons & Promos',
                    adm_h_exp_form: 'Record Tour Expense',
                    adm_h_exp_ledger: 'Expense Ledger',
                    adm_h_notice_form: 'Generate Dashboard Notice',
                    adm_h_pub_notices: 'Published Notices',
                    adm_h_inquiries: 'Contact & Custom Tour Inquiries',
                    adm_h_activity: 'User Activity Tracking',
                    adm_h_banner: 'Front Panel Banner',
                    adm_h_airplane: '✈️ Flying Airplane Animation',
                    lbl_destination: 'Destination',
                    lbl_location: 'Location',
                    lbl_cover_img: 'Cover Image URL',
                    lbl_slider_gallery: 'Slider Gallery Image URLs (one per line)',
                    lbl_featured_home: 'Featured on Home Page',
                    lbl_active_front: 'Active on Frontend',
                    lbl_tourist_name: 'Tourist Name',
                    lbl_rating: 'Rating (1-5)',
                    lbl_highlight_tag: 'Highlight Tag',
                    lbl_tourist_avatar: 'Tourist Avatar URL',
                    lbl_trip_photo: 'Trip Photo URL',
                    lbl_comment: 'Comment',
                    lbl_show_slider: 'Show in Frontend Slider',
                    btn_save_review: 'Save Review',
                    lbl_select_pkg: 'Select Package',
                    lbl_offer_title: 'Offer Title',
                    lbl_discount_pct: 'Discount (%)',
                    lbl_badge_text: 'Badge Text',
                    lbl_ends_at: 'Ends At',
                    btn_launch_offer: 'Launch Limited Offer',
                    lbl_type: 'Type',
                    lbl_value: 'Value',
                    lbl_expiry: 'Expiry Date',
                    lbl_pkg_opt: 'Package (Optional)',
                    lbl_user_opt: 'Target User (Optional)',
                    lbl_active_now: 'Active immediately',
                    btn_create_promo: 'Create Promo',
                    lbl_title: 'Title',
                    lbl_category: 'Category',
                    lbl_amount: 'Amount (৳)',
                    lbl_date: 'Date',
                    btn_add_expense: 'Add Expense',
                    lbl_notice_title: 'Notice Title',
                    lbl_message: 'Message',
                    btn_publish_notice: 'Publish Notice',
                    lbl_show_banner: 'Show Hero Banner on Frontend',
                    lbl_banner_badge: 'Banner Badge',
                    lbl_banner_title: 'Banner Headline',
                    lbl_banner_subtitle: 'Banner Subtitle',
                    lbl_banner_img: 'Banner Image (URL or Direct Upload)',
                    lbl_cta_text: 'CTA Button Text',
                    lbl_cta_link: 'CTA Link',
                    lbl_enable_plane: 'Enable Flying Airplane Around Page',
                    lbl_flight_speed: 'Flight Speed',
                    lbl_plane_size: 'Airplane Size',
                    lbl_flight_path: 'Flight Path',
                    lbl_plane_color: 'Plane Color',
                    lbl_show_smoke: 'Show Smoke Contrail',
                    lbl_site_template: 'Website Template / Theme',
                    lbl_upload_logo: 'Or Upload Logo Image',
                    gal_kicker: 'Visual Stories',
                    gal_subtitle: 'Curated travel photos and expedition videos from across Bangladesh.',
                    gal_all: 'All',
                    gal_photos: 'Photos',
                    gal_videos: 'Videos',
                    gal_upload_title: 'Upload Photos & Videos to Gallery',
                    gal_show_front: 'Show on Frontend Gallery',
                    gal_drag_drop: 'Drag & Drop Photos or Videos here',
                    gal_all_uploaded: 'All Uploaded Images & Videos',
                    gal_or_click: 'or click below to select files',
                    tray_title: 'Media Gallery Tray',
                    tray_tab_select: 'Select Photo',
                    tray_tab_upload: 'Upload Photo (Drag & Drop)',
                    tray_drag_title: 'Drag & Drop Photo or Video Here',
                    tray_drag_sub: 'Supports JPG, PNG, WEBP, SVG, MP4, WEBM',
                    tray_empty_hint: 'Select any photo or video to view details, copy URL, or delete.',
                    tray_details: 'Attachment Details',
                    tray_file_url: 'File URL',
                    tray_copy_url: 'Copy URL',
                    tray_delete: 'Delete',
                    tray_cancel: 'Cancel',
                    tray_choose_btn: 'Choose Selected',
                    msg_url_copied: 'URL copied successfully!',
                    tray_selected_suffix: 'selected',
                    grp_core: 'Core & Analytics',
                    grp_catalog: 'Tour Catalog & Media',
                    grp_marketing: 'Marketing & Offers',
                    grp_tourists: 'Tourists & Support',
                    grp_system: 'System & Appearance',
                    dash_rate_short: 'Rate Completed Tour',
                    legal_privacy_title: 'Privacy Policy',
                    legal_terms_title: 'Terms & Conditions',
                    legal_eyebrow: 'Legal & Trust',
                    legal_updated_note: 'Managed by',
                    back_home: 'Back to Home',
                    search_place_label: 'Destination or Package',
                    search_place_ph: 'Search Cox’s Bazar, Sajek, Sundarbans...',
                    search_date_label: 'Travel Date',
                    search_guests_label: 'Guests',
                    search_btn: 'Find Tours',
                    search_clear: 'Reset',
                    search_showing_prefix: 'Showing matching packages:',
                    search_no_results: 'No packages matched your search. Try clearing filters.',
                    adm_nav_upcoming: 'Upcoming Tours',
                    up_title: 'Upcoming Tour Plans & Group Bookings',
                    up_sub: 'Track upcoming departures, going travelers, paid and pending payment statuses.',
                    up_total_tours: 'Upcoming Tours',
                    up_total_bookings: 'Active Bookings',
                    up_total_going: 'Total Going',
                    up_total_paid: 'Paid Bookings',
                    up_total_pending: 'Pending Payment',
                    up_col_tour: 'Package & Tour',
                    up_col_date: 'Travel Date',
                    up_col_going: 'Going',
                    up_col_paid: 'Paid',
                    up_col_pending: 'Pending',
                    up_col_travelers: 'Traveler Details & Status',
                    up_empty: 'No upcoming tours scheduled.',
                    st_paid: 'Paid',
                    st_unpaid: 'Pending Pay',
                    st_refunded: 'Refunded',
                    st_going: 'Going',
                    adm_nav_cancelled: 'Cancelled & Refunds',
                    can_title: 'Cancelled Tours & Refund Calculator',
                    can_sub: 'Calculate percentage-based refunds for cancelled paid bookings and track retained revenue.',
                    can_total_count: 'Cancelled Bookings',
                    can_total_paid: 'Total Paid',
                    can_total_refunded: 'Total Refunded',
                    can_net_retained: 'Net Retained',
                    can_col_booking: 'Booking & Package',
                    can_col_traveler: 'Traveler',
                    can_col_paid: 'Paid Amount',
                    can_col_percent: 'Refund %',
                    can_col_refund: 'Refund Amount',
                    can_col_net: 'Retained',
                    can_col_action: 'Action',
                    can_btn_process: 'Save Refund',
                    can_empty: 'No cancelled bookings found.',
                    sec_vis_title: 'Frontend Section Visibility',
                    sec_vis_sub: 'Toggle switches to show or hide sections on the public homepage.',
                    sec_vis_offers: 'Limited Time Offers',
                    sec_vis_destinations: 'Featured Destinations',
                    sec_vis_packages: 'Tour Packages',
                    sec_vis_reviews: 'Tourist Reviews',
                    sec_vis_newsletter: 'Newsletter Section',
                    sec_vis_faq: 'FAQ Section',
                    sec_vis_contact: 'Contact Form Section',
                    lbl_privacy_policy: 'Privacy Policy Content',
                    lbl_terms_conditions: 'Terms & Conditions Content',
                    nav_events: 'Tour Events',
                    sec_events_eyebrow: 'Scheduled Group Departures',
                    sec_events_title: 'Upcoming Tour Events',
                    ev_view_book: 'View & Book',
                    ev_view_base_pkg: 'View Base Package:',
                    ev_lbl_starts: 'Starts At',
                    ev_lbl_ends: 'Ends At',
                    ev_lbl_booked: 'Booked / Seats',
                    ev_lbl_cancelled: 'Cancelled',
                    ev_travelers_unit: 'travelers',
                    ev_meeting_point: 'Reporting & Meeting Point',
                    ev_about_title: 'Event Overview & Schedule',
                    ev_price_per_person: 'Event Fee / Person',
                    ev_lbl_travelers: 'Number of Travelers',
                    ev_lbl_promo: 'Promo Code (Optional)',
                    ev_lbl_notes: 'Special Notes',
                    ev_subtotal: 'Subtotal',
                    ev_discount: 'Discount',
                    ev_total: 'Total',
                    ev_btn_book: 'Confirm & Book Event',
                    sr_eyebrow: 'Live Event & Package Search',
                    sr_title: 'Search Results',
                    sr_matching_events: 'Matching Tour Events',
                    sr_matching_packages: 'Matching Tour Packages',
                    sr_no_events: 'No scheduled tour events matched your filter. Check matching packages below or try another date.',
                    sec_vis_events: 'Upcoming Tour Events',
                    adm_nav_events: 'Tour Events',
                    ev_adm_title: 'Tour Events Manager',
                    ev_adm_sub: 'Create, edit, or delete scheduled tour events from existing packages and monitor bookings & cancellations.',
                    ev_adm_form_title: 'Create / Edit Tour Event',
                    ev_adm_col_event: 'Event & Package',
                    ev_adm_col_datetime: 'Date & Time',
                    ev_adm_col_booked: 'Booked',
                    ev_adm_col_cancelled: 'Cancelled',
                    ev_adm_col_seats: 'Seats Left',
                    ev_adm_col_actions: 'Actions',
                    ev_adm_empty: 'No tour events created yet.',
                    pkg_running_events: 'Active Tour Events',
                    pkg_no_event_title: 'Feature Details Only',
                    pkg_no_event_desc: 'There is no active tour event scheduled for this package right now. Booking opens automatically when an upcoming tour event is launched.',
                    pkg_browse_events: 'Browse Active Events',
                    pkg_event_open: 'Event Open:',
                    pkg_features_only_badge: 'Feature Details Only',
                    pkg_view_features: 'View Features',
                    ev_policy_title: 'Cancellation & Refund Policy',
                    ev_agree_prefix: 'I agree to the',
                    ev_must_agree: 'Please agree to the Terms & Conditions before booking.',
                    lbl_logo_opt_upload: 'Option 1: Direct Upload Logo',
                    lbl_logo_opt_url: 'Option 2: Logo Image URL',
                    pol_title: 'Paid Booking Cancellation & Refund Policy Rules',
                    pol_sub: 'Define how many days before departure a user is eligible for which refund percentage.',
                    pol_btn_sync: 'Sync Policy to Terms & Conditions',
                    adm_nav_prebookings: 'Pre-Bookings',
                    pb_adm_title: 'Priority Pre-Bookings List',
                    pb_adm_sub: 'Tourists who reserved priority interest for packages without an active event yet.',
                    pb_adm_empty: 'No pre-bookings recorded yet.',
                    pkg_prebook_title: '✨ New Batch Opening Soon — Priority Pre-Book',
                    pkg_prebook_desc: 'Our next curated departure for this destination is being scheduled! Pre-book now to lock your priority seat & get notified first.',
                    pkg_prebook_btn: 'Reserve Priority Pre-Booking →',
                },
                bn: {
                    nav_destinations: 'ডেস্টিনেশন',
                    nav_offers: 'লিমিটেড অফার',
                    nav_packages: 'প্যাকেজসমূহ',
                    nav_reviews: 'রিভিউ',
                    nav_gallery: 'গ্যালারি',
                    nav_faq: 'জিজ্ঞাসা (FAQ)',
                    nav_contact: 'যোগাযোগ',
                    btn_login: 'লগইন',
                    sec_flash_deals: 'ফ্ল্যাশ ডিল',
                    sec_limited_offers: 'লিমিটেড টাইম অফার',
                    sec_explore_bd: 'বাংলাদেশ এক্সপ্লোর করুন',
                    sec_featured_destinations: 'ফিচার্ড ডেস্টিনেশন',
                    sec_all_inclusive: 'অল-ইনক্লুসিভ ট্যুর',
                    sec_curated_packages: 'সেরা ট্যুর প্যাকেজসমূহ',
                    sec_verified_stories: 'ভেরিফায়েড স্টোরি',
                    sec_tourist_reviews: 'টুরিস্ট হাইলাইটস ও রিভিউ',
                    sec_help_center: 'হেল্প সেন্টার',
                    sec_faq: 'সাধারণ জিজ্ঞাসা (FAQ)',
                    sec_get_in_touch: 'যোগাযোগ করুন',
                    sec_plan_journey: 'কাস্টম ট্যুর প্ল্যান করুন',
                    sec_newsletter_title: 'সেরা ট্যুর ও স্পেশাল অফার পেতে সাবস্ক্রাইব করুন।',
                    view_details: 'বিস্তারিত দেখুন',
                    explore_packages: 'বিস্তারিত ও প্যাকেজ দেখুন →',
                    back_destinations: '← সব ডেস্টিনেশনে ফিরে যান',
                    about_destination: 'ডেস্টিনেশন সম্পর্কে বিস্তারিত',
                    available_packages_in: 'উপলব্ধ প্যাকেজসমূহ:',
                    click_package_hint: 'যেকোনো প্যাকেজে ক্লিক করে সম্পূর্ণ ট্যুর প্ল্যান, রেটিং ও বুকিং করুন।',
                    my_dashboard: 'মাই ড্যাশবোর্ড',
                    notifications_title: 'নোটিফিকেশন',
                    view_all: 'সব দেখুন →',
                    adm_overview: '📊 ওভারভিউ ও রিপোর্ট',
                    adm_destinations: '🗺️ ডেস্টিনেশনসমূহ',
                    adm_packages: '🧭 প্যাকেজ ও প্লেস',
                    adm_bookings: '🧳 বুকিং ও কমপ্লিটেড',
                    adm_tourists: '👥 টুরিস্ট লিস্ট',
                    adm_wishlists: '♥ উইশলিস্টসমূহ',
                    adm_subscribers: '📬 সাবস্ক্রাইবড ইউজার',
                    adm_reviews: '★ রিভিউ ও রেটিং',
                    adm_offers: '🔥 লিমিটেড অফার',
                    adm_promos: '🎟️ কুপন ম্যানেজমেন্ট',
                    adm_expenses: '💰 খরচ ও লাভ-ক্ষতি',
                    adm_notices: '📢 নোটিশ জেনারেশন',
                    adm_inquiries: '✉️ কন্টাক্ট ইনকোয়ারি',
                    adm_activity: '🕒 অ্যাক্টিভিটি ও হিস্ট্রি',
                    adm_appearance: '✈️ ব্যানার ও প্লেন',
                    adm_gallery: '🖼️ মিডিয়া গ্যালারি',
                    adm_settings: '⚙️ সাইট সেটিংস ও থিম',
                    adm_user_manual: 'ইউজার ম্যানুয়াল',
                    manual_guide_badge: 'গাইড',
                    manual_modal_title: 'ইউজার ম্যানুয়াল',
                    manual_modal_subtitle: 'ইন্টারেক্টিভ ৩ডি ফ্লিপবুক ও অপারেশন গাইড',
                    manual_loading: 'লোড হচ্ছে...',
                    manual_preparing: 'বাংলা নির্দেশিকা প্রস্তুত হচ্ছে...',
                    manual_download_pdf: 'PDF ডাউনলোড',
                    manual_to_flip: 'পৃষ্ঠা উল্টাতে',
                    manual_to_close: 'বন্ধ করতে',
                    manual_progress: 'অগ্রগতি',
                    manual_cover_btn: 'প্রচ্ছদ',
                    manual_end_btn: 'শেষ',
                    manual_prev_page: 'পূর্ববর্তী পৃষ্ঠা',
                    manual_next_page: 'পরবর্তী পৃষ্ঠা',
                    manual_close: 'ইউজার ম্যানুয়াল বন্ধ করুন',
                    manual_cover_label: 'প্রচ্ছদ',
                    manual_back_cover_label: 'শেষ প্রচ্ছদ',
                    manual_page_label: 'পৃষ্ঠা',
                    manual_load_error_title: 'নির্দেশিকা লোড করা যায়নি',
                    manual_load_error_desc: 'ইউজার ম্যানুয়াল পিডিএফটি বর্তমানে লোড করা যাচ্ছে না। অনুগ্রহ করে ডাউনলোড করুন অথবা পেজ রিলোড করুন।',
                    manual_direct_download: 'সরাসরি ডাউনলোড করুন',
                    manual_reload: 'রিলোড করুন',
                    adm_view_site: 'সাইট দেখুন ↗',
                    adm_sign_out: 'সাইন আউট',
                    adm_console: 'অ্যাডমিন কনসোল',
                    sb_navigation: 'নেভিগেশন',
                    sb_quick_access: 'কুইক অ্যাক্সেস',
                    sb_travel_info: 'ভ্রমণ তথ্য',
                    sb_member_hub: 'মেম্বার হাব',
                    sb_member_desc: 'বুকিং, উইশলিস্ট ও রেটিং ম্যানেজ করুন।',
                    ft_explore: 'এক্সপ্লোর',
                    ft_support: 'সাপোর্ট',
                    ft_newsletter: 'নিউজলেটার সাবস্ক্রিপশন',
                    ft_newsletter_sub: 'নতুন রুট, ফ্ল্যাশ ডিল ও অফারের আপডেট পান।',
                    btn_subscribe: 'সাবস্ক্রাইব',
                    btn_join_newsletter: 'নিউজলেটারে যুক্ত হোন',
                    btn_send_inquiry: 'কনসিয়ার্জে মেসেজ পাঠান',
                    btn_book_trip: '+ নতুন ট্রিপ বুক করুন',
                    btn_save_profile: 'প্রোফাইল সেভ করুন',
                    btn_confirm_book: 'কনফার্ম ও বুক করুন',
                    btn_apply: 'এপ্লাই',
                    btn_sign_in: 'সাইন ইন',
                    btn_create_account: 'অ্যাকাউন্ট তৈরি করুন',
                    btn_google_signin: 'গুগল দিয়ে চালিয়ে যান',
                    google_tourist_only: 'গুগল সাইন-ইন শুধুমাত্র ট্যুরিস্ট অ্যাকাউন্টের জন্য প্রযোজ্য।',
                    pay_method_label: 'পেমেন্ট মাধ্যম',
                    pay_sslcommerz: 'SSLCommerz (কার্ড / বিকাশ / নগদ)',
                    pay_cash: 'নগদ পরিশোধ (Pay Cash)',
                    pkg_back: '← সব প্যাকেজে ফিরে যান',
                    pkg_itinerary: 'দিনভিত্তিক ট্যুর প্ল্যান (Itinerary)',
                    pkg_included: '✓ যা যা থাকছে (Included)',
                    pkg_excluded: '✕ যা থাকছে না (Excluded)',
                    pkg_reviews_title: 'টুরিস্ট রিভিউ ও রেটিং',
                    pkg_checkout: 'প্যাকেজ চেকআউট',
                    pkg_per_person: 'প্রতি জন',
                    pkg_subtotal: 'সাবটোটাল',
                    pkg_discount: 'ডিসকাউন্ট',
                    pkg_final_total: 'সর্বমোট মূল্য',
                    dash_account: 'ট্রাভেলার অ্যাকাউন্ট',
                    dash_subtitle: 'আপনার বুকিং, উইশলিস্ট, নোটিশ, প্রোমো, রিভিউ ও প্রোফাইল ম্যানেজ করুন।',
                    dash_total_trips: 'মোট ট্রিপ',
                    dash_active_bookings: 'অ্যাক্টিভ বুকিং',
                    dash_completed_tours: 'কমপ্লিটেড ট্যুর',
                    dash_saved_wishlist: 'সেভড উইশলিস্ট',
                    dash_available_promos: 'উপলব্ধ প্রোমো',
                    dash_notice_board: 'অফিশিয়াল নোটিশ বোর্ড',
                    dash_announcements: 'ঘোষণা ও ট্রাভেল অ্যালার্ট',
                    dash_edit_profile: 'প্রোফাইল এডিট',
                    dash_tour_history: 'ট্যুর হিস্ট্রি ও বুকিং',
                    dash_wishlist_title: 'সেভড উইশলিস্ট',
                    dash_rate_title: 'সম্পন্ন ট্যুরের রেটিং ও অভিজ্ঞতা শেয়ার করুন',
                    dash_inquiries_title: 'আমার ইনকোয়ারিসমূহ',
                    auth_welcome: 'স্বাগতম',
                    auth_subtitle: 'বুকিং বা ট্রিপ ম্যানেজ করতে সাইন ইন করুন।',
                    search_placeholder: 'সাজেক, কক্সবাজার, সিলেট, বান্দরবান খুঁজুন...',
                    ct_name_label: 'আপনার নাম *',
                    ct_email_label: 'ইমেইল অ্যাড্রেস *',
                    ct_phone_label: 'ফোন নম্বর',
                    ct_dest_label: 'পছন্দের ডেস্টিনেশন',
                    ct_date_label: 'ভ্রমণের তারিখ',
                    ct_group_label: 'ভ্রমণকারীর সংখ্যা',
                    ct_budget_label: 'বাজেট রেঞ্জ',
                    ct_subject_label: 'বিষয় (Subject)',
                    ct_message_label: 'মেসেজ ও বিশেষ অনুরোধ *',
                    adm_kpi_revenue: 'মোট আয় (Revenue)',
                    adm_kpi_expenses: 'মোট খরচ (Expenses)',
                    adm_kpi_profit: 'নিট লাভ (Net Profit)',
                    adm_kpi_completed: 'কমপ্লিটেড ট্যুর',
                    adm_kpi_tourists: 'রেজিস্টার্ড টুরিস্ট',
                    adm_kpi_subs: 'নিউজলেটার সাবস্ক্রাইবার',
                    adm_kpi_wishlists: 'উইশলিস্ট সেভ',
                    adm_kpi_offers: 'অ্যাক্টিভ ফ্ল্যাশ অফার',
                    adm_kpi_inquiries: 'নতুন ইনকোয়ারি',
                    adm_recent_bookings: 'সাম্প্রতিক বুকিংসমূহ',
                    adm_live_activity: 'লাইভ অ্যাক্টিভিটি ফিড',
                    tbl_booking_code: 'বুকিং কোড',
                    tbl_package: 'প্যাকেজ',
                    tbl_travel_date: 'ভ্রমণের তারিখ',
                    tbl_travelers: 'ভ্রমণকারী',
                    tbl_promo: 'প্রোমো',
                    tbl_final_total: 'মোট মূল্য',
                    tbl_status: 'স্ট্যাটাস',
                    lbl_full_name: 'পূর্ণ নাম',
                    lbl_phone: 'ফোন নম্বর',
                    lbl_whatsapp: 'হোয়াটসঅ্যাপ নম্বর',
                    lbl_avatar_url: 'অ্যাভাটার URL (ঐচ্ছিক)',
                    lbl_upload_photo: 'প্রোফাইল ছবি আপলোড করুন',
                    lbl_email: 'ইমেইল',
                    lbl_password: 'পাসওয়ার্ড',
                    lbl_identifier: 'ইমেইল (অথবা এডমিন ইউজারনেম)',
                    lbl_travelers: 'ভ্রমণকারী সংখ্যা',
                    lbl_preferred_date: 'পছন্দের ভ্রমণের তারিখ',
                    lbl_promo_code: 'প্রোমো কোড',
                    lbl_save_wishlist: 'উইশলিস্টে সেভ করুন',
                    lbl_site_name: 'সাইটের নাম',
                    lbl_site_logo: 'সাইট লোগো URL',
                    lbl_site_tagline: 'সাইট ট্যাগলাইন',
                    lbl_default_lang: 'ডিফল্ট ভাষা (বাংলা / ইংলিশ)',
                    lbl_contact_email: 'কন্টাক্ট ইমেইল',
                    lbl_contact_phone: 'কন্টাক্ট ফোন',
                    lbl_office_address: 'অফিসের ঠিকানা',
                    lbl_currency: 'কারেন্সি সিম্বল',
                    lbl_footer_about: 'ফুটার বিবরণ',
                    lbl_primary_color: 'প্রাইমারি কালার',
                    lbl_page_bg: 'পেজ ব্যাকগ্রাউন্ড',
                    lbl_header_color: 'হেডার কালার',
                    lbl_text_color: 'টেক্সট কালার',
                    lbl_font_family: 'ফন্ট ফ্যামিলি',
                    lbl_font_size: 'ফন্ট সাইজ (px)',
                    lbl_sidebar_bg: 'সাইডবার ব্যাকগ্রাউন্ড',
                    lbl_sidebar_text: 'সাইডবার টেক্সট',
                    lbl_workspace_bg: 'ওয়ার্কস্পেস ব্যাকগ্রাউন্ড',
                    lbl_top_header_bg: 'টপ হেডার ব্যাকগ্রাউন্ড',
                    btn_save_settings: 'সাইট সেটিংস সেভ করুন',
                    btn_save_appearance: 'ব্যানার ও অ্যানিমেশন সেভ করুন',
                    lbl_dest_name: 'ডেস্টিনেশনের নাম',
                    lbl_division: 'বিভাগ (Division)',
                    lbl_country: 'দেশ (Country)',
                    lbl_pkg_title: 'প্যাকেজের নাম',
                    lbl_days: 'দিন (Days)',
                    lbl_price: 'মূল্য (৳)',
                    lbl_max_guests: 'সর্বোচ্চ অতিথি',
                    lbl_short_summary: 'সংক্ষিপ্ত বিবরণ',
                    lbl_full_desc: 'বিস্তারিত বিবরণ',
                    btn_save_dest: 'ডেস্টিনেশন সেভ করুন',
                    btn_save_pkg: 'প্যাকেজ সেভ করুন',
                    btn_reset: 'রিসেট',
                    adm_h_dest_form: 'ফিচার্ড ডেস্টিনেশন যোগ / এডিট',
                    adm_h_all_dest: 'সকল ডেস্টিনেশন',
                    adm_h_pkg_form: 'প্যাকেজ যোগ / এডিট',
                    adm_h_all_pkg: 'সকল প্যাকেজ',
                    adm_h_bookings: 'সকল বুকিং ও স্ট্যাটাস ম্যানেজমেন্ট',
                    adm_h_completed: '✓ ট্যুর কমপ্লিটেড টুরিস্ট লিস্ট',
                    adm_h_completed_sub: 'যে টুরিস্টরা সফলভাবে তাদের ট্যুর সম্পন্ন করেছেন।',
                    adm_h_tourists: 'রেজিস্টার্ড টুরিস্ট লিস্ট',
                    adm_h_wishlists: 'টুরিস্ট উইশলিস্ট',
                    adm_h_subscribers: 'নিউজলেটার সাবস্ক্রাইবড ইউজার',
                    adm_h_rev_form: 'ম্যানুয়াল রিভিউ যোগ / এডিট',
                    adm_h_all_rev: 'সকল রিভিউ ও রেটিং',
                    adm_h_offer_form: 'লিমিটেড-টাইম অফার তৈরি করুন',
                    adm_h_all_offers: 'চলমান ও শিডিউলড অফারসমূহ',
                    adm_h_promo_form: 'কুপন / প্রোমো তৈরি করুন',
                    adm_h_all_promos: 'সকল কুপন ও প্রোমো',
                    adm_h_exp_form: 'ট্যুর খরচ যুক্ত করুন',
                    adm_h_exp_ledger: 'খরচের হিসাব (Ledger)',
                    adm_h_notice_form: 'ড্যাশবোর্ড নোটিশ তৈরি করুন',
                    adm_h_pub_notices: 'প্রকাশিত নোটিশসমূহ',
                    adm_h_inquiries: 'কন্টাক্ট ও কাস্টম ট্যুর ইনকোয়ারি',
                    adm_h_activity: 'ইউজার অ্যাক্টিভিটি ট্র্যাকিং',
                    adm_h_banner: 'ফ্রন্ট প্যানেল ব্যানার',
                    adm_h_airplane: '✈️ উড়ন্ত বিমান অ্যানিমেশন',
                    lbl_destination: 'ডেস্টিনেশন',
                    lbl_location: 'লোকেশন',
                    lbl_cover_img: 'কভার ইমেজ URL',
                    lbl_slider_gallery: 'স্লাইডার গ্যালারি ইমেজ URL (প্রতি লাইনে একটি)',
                    lbl_featured_home: 'হোম পেজে ফিচার করুন',
                    lbl_active_front: 'ফ্রন্টেন্ডে চালু রাখুন',
                    lbl_tourist_name: 'টুরিস্টের নাম',
                    lbl_rating: 'রেটিং (১-৫)',
                    lbl_highlight_tag: 'হাইলাইট ট্যাগ',
                    lbl_tourist_avatar: 'টুরিস্ট অ্যাভাটার URL',
                    lbl_trip_photo: 'ট্রিপ ফটো URL',
                    lbl_comment: 'মন্তব্য / রিভিউ',
                    lbl_show_slider: 'ফ্রন্টেন্ড স্লাইডারে দেখান',
                    btn_save_review: 'রিভিউ সেভ করুন',
                    lbl_select_pkg: 'প্যাকেজ সিলেক্ট করুন',
                    lbl_offer_title: 'অফার টাইটেল',
                    lbl_discount_pct: 'ডিসকাউন্ট (%)',
                    lbl_badge_text: 'ব্যাজ টেক্সট',
                    lbl_ends_at: 'শেষ হওয়ার সময়',
                    btn_launch_offer: 'লিমিটেড অফার চালু করুন',
                    lbl_type: 'ধরণ (Type)',
                    lbl_value: 'পরিমাণ (Value)',
                    lbl_expiry: 'মেয়াদ শেষের তারিখ',
                    lbl_pkg_opt: 'প্যাকেজ (ঐচ্ছিক)',
                    lbl_user_opt: 'টার্গেট ইউজার (ঐচ্ছিক)',
                    lbl_active_now: 'এখনই চালু করুন',
                    btn_create_promo: 'প্রোমো তৈরি করুন',
                    lbl_title: 'শিরোনাম (Title)',
                    lbl_category: 'ক্যাটাগরি',
                    lbl_amount: 'টাকার পরিমাণ (৳)',
                    lbl_date: 'তারিখ',
                    btn_add_expense: 'খরচ যুক্ত করুন',
                    lbl_notice_title: 'নোটিশ টাইটেল',
                    lbl_message: 'মেসেজ',
                    btn_publish_notice: 'নোটিশ প্রকাশ করুন',
                    lbl_show_banner: 'ফ্রন্টেন্ডে হিরো ব্যানার দেখান',
                    lbl_banner_badge: 'ব্যানার ব্যাজ',
                    lbl_banner_title: 'ব্যানার হেডলাইন',
                    lbl_banner_subtitle: 'ব্যানার সাবটাইটেল',
                    lbl_banner_img: 'ব্যানার ইমেজ (URL অথবা সরাসরি আপলোড)',
                    lbl_cta_text: 'বাটন টেক্সট',
                    lbl_cta_link: 'বাটন লিংক',
                    lbl_enable_plane: 'পেজে উড়ন্ত বিমান চালু রাখুন',
                    lbl_flight_speed: 'বিমানের গতি',
                    lbl_plane_size: 'বিমানের সাইজ',
                    lbl_flight_path: 'ফ্লাইট পাথ',
                    lbl_plane_color: 'বিমানের কালার',
                    lbl_show_smoke: 'পেছনে ধোঁয়ার ট্রেইল দেখান',
                    lbl_site_template: 'ওয়েবসাইট টেমপ্লেট / থিম',
                    lbl_upload_logo: 'অথবা লোগো ছবি আপলোড করুন',
                    gal_kicker: 'ভ্রমণের ছবি ও ভিডিও',
                    gal_subtitle: 'বাংলাদেশের বিভিন্ন গন্তব্যের সুন্দর ছবি ও ট্যুর ভিডিও গ্যালারি।',
                    gal_all: 'সবগুলো',
                    gal_photos: 'ছবি (Photos)',
                    gal_videos: 'ভিডিও (Videos)',
                    gal_upload_title: 'গ্যালারিতে ছবি ও ভিডিও আপলোড করুন',
                    gal_show_front: 'ফ্রন্টেন্ড গ্যালারিতে দেখান',
                    gal_drag_drop: 'ছবি বা ভিডিও এখানে ড্র্যাগ ও ড্রপ করুন',
                    gal_all_uploaded: 'সকল আপলোড করা ছবি ও ভিডিও',
                    gal_or_click: 'অথবা নিচে ক্লিক করে ফাইল সিলেক্ট করুন',
                    tray_title: 'মিডিয়া গ্যালারি ট্রে',
                    tray_tab_select: 'ফটো সিলেক্ট করুন',
                    tray_tab_upload: 'ফটো আপলোড (ড্র্যাগ ও ড্রপ)',
                    tray_drag_title: 'ছবি বা ভিডিও এখানে ড্র্যাগ ও ড্রপ করুন',
                    tray_drag_sub: 'JPG, PNG, WEBP, SVG, MP4, WEBM সাপোর্ট করে',
                    tray_empty_hint: 'বিস্তারিত দেখতে, URL কপি করতে বা ডিলিট করতে যেকোনো ফটো বা ভিডিও সিলেক্ট করুন।',
                    tray_details: 'ফাইলের বিস্তারিত',
                    tray_file_url: 'ফাইল URL',
                    tray_copy_url: 'URL কপি করুন',
                    tray_delete: 'ডিলিট',
                    tray_cancel: 'বাতিল',
                    tray_choose_btn: 'সিলেক্ট করা ফাইল নিন',
                    msg_url_copied: 'কপি হয়েছে!',
                    tray_selected_suffix: 'টি সিলেক্টেড',
                    grp_core: 'মূল ড্যাশবোর্ড ও হিসাব',
                    grp_catalog: 'ট্যুর ও মিডিয়া',
                    grp_marketing: 'মার্কেটিং ও অফার',
                    grp_tourists: 'টুরিস্ট ও যোগাযোগ',
                    grp_system: 'সিস্টেম ও সেটিংস',
                    dash_rate_short: 'ট্যুর রেটিং দিন',
                    legal_privacy_title: 'প্রাইভেসি পলিসি',
                    legal_terms_title: 'টার্মস এন্ড কন্ডিশন',
                    legal_eyebrow: 'আইনি ও বিশ্বস্ততা',
                    legal_updated_note: 'পরিচালনায়',
                    back_home: 'হোমে ফিরে যান',
                    search_place_label: 'গন্তব্য বা প্যাকেজের নাম',
                    search_place_ph: 'কক্সবাজার, সাজেক, সুন্দরবন খুঁজুন...',
                    search_date_label: 'ভ্রমণের তারিখ (Date)',
                    search_guests_label: 'গেস্ট সংখ্যা',
                    search_btn: 'প্যাকেজ খুঁজুন',
                    search_clear: 'রিসেট',
                    search_showing_prefix: 'ম্যাচিং প্যাকেজ পাওয়া গেছে:',
                    search_no_results: 'আপনার সার্চের সাথে কোনো প্যাকেজ মেলেনি। রিসেট করে আবার দেখুন।',
                    adm_nav_upcoming: 'আপকামিং ট্যুর প্ল্যান',
                    up_title: 'আপকামিং ট্যুর প্ল্যান ও বুকিং তালিকা',
                    up_sub: 'আসন্ন ট্যুরে কতোজন যাচ্ছে, পেইড ও পেন্ডিং পেমেন্টের বিস্তারিত হিসাব দেখুন।',
                    up_total_tours: 'আসন্ন ট্যুর সংখ্যা',
                    up_total_bookings: 'মোট বুকিং',
                    up_total_going: 'মোট যাচ্ছে (Going)',
                    up_total_paid: 'পেইড বুকিং',
                    up_total_pending: 'পেন্ডিং পেমেন্ট',
                    up_col_tour: 'প্যাকেজ ও ট্যুর',
                    up_col_date: 'ট্যুরের তারিখ',
                    up_col_going: 'যাচ্ছে',
                    up_col_paid: 'পেইড',
                    up_col_pending: 'পেন্ডিং',
                    up_col_travelers: 'টুরিস্টদের তালিকা ও স্ট্যাটাস',
                    up_empty: 'কোনো আসন্ন ট্যুর বুকিং পাওয়া যায়নি।',
                    st_paid: 'পেইড',
                    st_unpaid: 'পেন্ডিং',
                    st_refunded: 'রিফান্ডেড',
                    st_going: 'যাচ্ছে',
                    adm_nav_cancelled: 'ক্যান্সেল ও রিফান্ড',
                    can_title: 'ক্যান্সেল করা ট্যুর ও রিফান্ড হিসাব',
                    can_sub: 'পেমেন্ট করা ক্যান্সেল বুকিংয়ের জন্যে নির্দিষ্ট পার্সেন্টেজ (%) লিখে রিফান্ড ও নিট হিসাব করুন।',
                    can_total_count: 'ক্যান্সেল বুকিং',
                    can_total_paid: 'মোট পেইড টাকা',
                    can_total_refunded: 'মোট ফেরত (Refund)',
                    can_net_retained: 'অবশিষ্ট নিট আয়',
                    can_col_booking: 'বুকিং ও প্যাকেজ',
                    can_col_traveler: 'টুরিস্ট',
                    can_col_paid: 'পেইড টাকা',
                    can_col_percent: 'রিফান্ড %',
                    can_col_refund: 'ফেরতযোগ্য টাকা',
                    can_col_net: 'অবশিষ্ট',
                    can_col_action: 'অ্যাকশন',
                    can_btn_process: 'রিফান্ড সেভ',
                    can_empty: 'কোনো ক্যান্সেল করা বুকিং নেই।',
                    sec_vis_title: 'ফ্রন্টেন্ড সেকশন শো/হাইড সুইচ',
                    sec_vis_sub: 'যেকোনো সেকশন অফ করলে ফ্রন্টেন্ড হোমপেজ থেকে সেটি হাইড হয়ে যাবে।',
                    sec_vis_offers: 'লিমিটেড টাইম অফার',
                    sec_vis_destinations: 'ফিচার্ড ডেস্টিনেশন',
                    sec_vis_packages: 'ট্যুর প্যাকেজসমূহ',
                    sec_vis_reviews: 'টুরিস্ট রিভিউ',
                    sec_vis_newsletter: 'নিউজলেটার সেকশন',
                    sec_vis_faq: 'জিজ্ঞাসা (FAQ) সেকশন',
                    sec_vis_contact: 'যোগাযোগ ফর্ম সেকশন',
                    lbl_privacy_policy: 'প্রাইভেসি পলিসি কন্টেন্ট',
                    lbl_terms_conditions: 'টার্মস এন্ড কন্ডিশন কন্টেন্ট',
                    nav_events: 'ট্যুর ইভেন্টসমূহ',
                    sec_events_eyebrow: 'নির্ধারিত গ্রুপ ডিপার্চার',
                    sec_events_title: 'আপকামিং ট্যুর ইভেন্টসমূহ',
                    ev_view_book: 'বিস্তারিত ও বুকিং',
                    ev_view_base_pkg: 'মূল প্যাকেজ দেখুন:',
                    ev_lbl_starts: 'শুরুর সময়',
                    ev_lbl_ends: 'শেষের সময়',
                    ev_lbl_booked: 'বুকিং / মোট সিট',
                    ev_lbl_cancelled: 'ক্যান্সেল হয়েছে',
                    ev_travelers_unit: 'জন টুরিস্ট',
                    ev_meeting_point: 'রিপোর্টিং ও মিটিং পয়েন্ট',
                    ev_about_title: 'ইভেন্টের বিস্তারিত ও সময়সূচী',
                    ev_price_per_person: 'ইভেন্ট ফি (জনপ্রতি)',
                    ev_lbl_travelers: 'টুরিস্ট সংখ্যা',
                    ev_lbl_promo: 'প্রোমো কোড (ঐচ্ছিক)',
                    ev_lbl_notes: 'বিশেষ নোট',
                    ev_subtotal: 'সাবটোটাল',
                    ev_discount: 'ডিসকাউন্ট',
                    ev_total: 'মোট টাকা',
                    ev_btn_book: 'ইভেন্ট বুকিং কনফার্ম করুন',
                    sr_eyebrow: 'লাইভ ইভেন্ট ও প্যাকেজ সার্চ',
                    sr_title: 'সার্চ রেজাল্ট',
                    sr_matching_events: 'ম্যাচিং ট্যুর ইভেন্টসমূহ',
                    sr_matching_packages: 'ম্যাচিং ট্যুর প্যাকেজসমূহ',
                    sr_no_events: 'আপনার সার্চের সাথে কোনো ট্যুর ইভেন্ট মেলেনি। নিচের প্যাকেজগুলো দেখুন অথবা অন্য তারিখ সিলেক্ট করুন।',
                    sec_vis_events: 'আপকামিং ট্যুর ইভেন্ট',
                    adm_nav_events: 'ট্যুর ইভেন্টস',
                    ev_adm_title: 'ট্যুর ইভেন্ট ম্যানেজার',
                    ev_adm_sub: 'প্যাকেজ থেকে নতুন ট্যুর ইভেন্ট তৈরি, এডিট বা ডিলিট করুন এবং বুকিং ও ক্যান্সেলের হিসাব দেখুন।',
                    ev_adm_form_title: 'নতুন / এডিট ট্যুর ইভেন্ট',
                    ev_adm_col_event: 'ইভেন্ট ও প্যাকেজ',
                    ev_adm_col_datetime: 'তারিখ ও সময়',
                    ev_adm_col_booked: 'বুকিং',
                    ev_adm_col_cancelled: 'ক্যান্সেল',
                    ev_adm_col_seats: 'খালি সিট',
                    ev_adm_col_actions: 'অ্যাকশন',
                    ev_adm_empty: 'এখনো কোনো ট্যুর ইভেন্ট তৈরি করা হয়নি।',
                    pkg_running_events: 'চলমান ট্যুর ইভেন্টসমূহ',
                    pkg_no_event_title: 'শুধুমাত্র ফিচার ডিটেইলস',
                    pkg_no_event_desc: 'এই প্যাকেজের জন্যে বর্তমানে কোনো ট্যুর ইভেন্ট চলমান নেই। নতুন ট্যুর ইভেন্ট চালু হলেই বুকিং করা যাবে।',
                    pkg_browse_events: 'চলমান ইভেন্টগুলো দেখুন',
                    pkg_event_open: 'ইভেন্ট চলমান:',
                    pkg_features_only_badge: 'শুধু ফিচার ডিটেইলস',
                    pkg_view_features: 'ফিচার দেখুন',
                    ev_policy_title: 'ক্যান্সেলেশন ও রিফান্ড পলিসি',
                    ev_agree_prefix: 'আমি সম্মত আছি',
                    ev_must_agree: 'বুকিং কনফার্ম করার আগে অনুগ্রহ করে টার্মস এন্ড কন্ডিশন সম্মত হোন।',
                    lbl_logo_opt_upload: 'অপশন ১: সরাসরি লোগো আপলোড করুন',
                    lbl_logo_opt_url: 'অপশন ২: লোগো ইমেজ URL দিন',
                    pol_title: 'পেইড বুকিং ক্যান্সেলেশন ও রিফান্ড পলিসি সেটআপ',
                    pol_sub: 'যাত্রার কতো দিন আগে ক্যান্সেল করলে কতো % রিফান্ড পাবে তা নির্ধারণ করুন।',
                    pol_btn_sync: 'টার্মস এন্ড কন্ডিশনে পলিসি যুক্ত করুন',
                    adm_nav_prebookings: 'প্রি-বুকিং লিস্ট',
                    pb_adm_title: 'অগ্রাধিকার প্রি-বুকিং তালিকা',
                    pb_adm_sub: 'যেসব প্যাকেজে এখনো ইভেন্ট চালু হয়নি, সেগুলোতে প্রি-বুক করা টুরিস্টদের তালিকা।',
                    pb_adm_empty: 'এখনো কোনো প্রি-বুকিং পাওয়া যায়নি।',
                    pkg_prebook_title: '✨ শীঘ্রই নতুন ব্যাচ আসছে — অগ্রাধিকার প্রি-বুক করুন',
                    pkg_prebook_desc: 'এই গন্তব্যের পরবর্তী ট্যুর ব্যাচ শীঘ্রই ঘোষণা করা হবে! সবার আগে আপডেট ও সিট নিশ্চিত করতে এখনই প্রি-বুক করে রাখুন।',
                    pkg_prebook_btn: 'প্রায়োরিটি প্রি-বুকিং কনফার্ম করুন →',
                }
            },
            t(key, fallback = '') {
                const lang = this.getLang();
                return (this.dict[lang] && this.dict[lang][key]) || (this.dict.en && this.dict.en[key]) || fallback;
            },
            getLang() {
                const saved = localStorage.getItem(this.STORAGE_KEY);
                return (saved === 'en' || saved === 'bn') ? saved : (this.DEFAULT_LANG === 'bn' ? 'bn' : 'en');
            },
            setLang(lang) {
                const valid = (lang === 'bn') ? 'bn' : 'en';
                localStorage.setItem(this.STORAGE_KEY, valid);
                this.apply();
            },
            apply() {
                const lang = this.getLang();
                const map = this.dict[lang] || this.dict.en;
                document.documentElement.lang = lang;
                document.querySelectorAll('[data-i18n]').forEach((el) => {
                    const key = el.getAttribute('data-i18n');
                    if (map[key]) el.textContent = map[key];
                });
                document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
                    const key = el.getAttribute('data-i18n-placeholder');
                    if (map[key]) el.setAttribute('placeholder', map[key]);
                });
                document.querySelectorAll('[data-lang-btn]').forEach((btn) => {
                    const active = btn.getAttribute('data-lang-btn') === lang;
                    btn.classList.toggle('bg-white', active);
                    btn.classList.toggle('text-slate-900', active);
                    btn.classList.toggle('shadow-xs', active);
                    btn.classList.toggle('text-slate-500', !active);
                });
                window.dispatchEvent(new CustomEvent('traveler:langchange', { detail: { lang } }));
            }
        };

        window.TravelerToast = function (message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const isError = type === 'error';
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto flex items-start gap-3 rounded-2xl border px-4 py-3 text-xs shadow-xl backdrop-blur-md transition-all duration-300 ${
                isError
                    ? 'border-rose-200 bg-rose-50/95 text-rose-900'
                    : 'border-emerald-200 bg-white/95 text-slate-900'
            }`;
            toast.innerHTML = `
                <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold ${
                    isError ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white'
                }">${isError ? '!' : '✓'}</span>
                <div class="min-w-0 flex-1">
                    <p class="font-bold">${isError ? 'Action Failed' : 'Success'}</p>
                    <p class="mt-0.5 leading-snug text-slate-600">${String(message ?? '').replace(/</g, '&lt;')}</p>
                </div>
                <button type="button" class="ml-1 shrink-0 text-slate-400 hover:text-slate-700" onclick="this.parentElement.remove()">✕</button>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(12px)';
                setTimeout(() => toast.remove(), 250);
            }, 4200);
        };

        window.TravelerConfirm = function (title = 'Confirm Deletion', message = 'Are you sure you want to delete this item? This action cannot be undone.') {
            return new Promise((resolve) => {
                const modal = document.getElementById('confirm-modal');
                const titleEl = document.getElementById('confirm-modal-title');
                const msgEl = document.getElementById('confirm-modal-message');
                const okBtn = document.getElementById('confirm-modal-ok');
                const cancelBtn = document.getElementById('confirm-modal-cancel');
                if (!modal || !okBtn || !cancelBtn) {
                    resolve(window.confirm(message));
                    return;
                }

                titleEl.textContent = title;
                msgEl.textContent = message;
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                const cleanup = (result) => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    okBtn.removeEventListener('click', onOk);
                    cancelBtn.removeEventListener('click', onCancel);
                    modal.removeEventListener('click', onBackdrop);
                    resolve(result);
                };
                const onOk = () => cleanup(true);
                const onCancel = () => cleanup(false);
                const onBackdrop = (e) => { if (e.target === modal) cleanup(false); };

                okBtn.addEventListener('click', onOk);
                cancelBtn.addEventListener('click', onCancel);
                modal.addEventListener('click', onBackdrop);
            });
        };

        window.TravelerAuth = {
            TOKEN_KEY: 'traveler_token',
            USER_KEY: 'traveler_user',
            INTENDED_CHECKOUT_KEY: 'traveler_intended_checkout',

            getToken() {
                return localStorage.getItem(this.TOKEN_KEY);
            },

            getUser() {
                try {
                    const raw = localStorage.getItem(this.USER_KEY);
                    return raw ? JSON.parse(raw) : null;
                } catch {
                    return null;
                }
            },

            setSession(token, user) {
                localStorage.setItem(this.TOKEN_KEY, token);
                localStorage.setItem(this.USER_KEY, JSON.stringify(user));
                document.cookie = 'traveler_auth_token=' + encodeURIComponent(token) + '; path=/; max-age=2592000; SameSite=Lax';
                this.renderHeader();
            },

            clearSession() {
                localStorage.removeItem(this.TOKEN_KEY);
                localStorage.removeItem(this.USER_KEY);
                document.cookie = 'traveler_auth_token=; path=/; max-age=0; SameSite=Lax';
                this.renderHeader();
            },

            isLoggedIn() {
                return Boolean(this.getToken() && this.getUser());
            },

            saveIntendedCheckout(state) {
                localStorage.setItem(this.INTENDED_CHECKOUT_KEY, JSON.stringify(state));
            },

            consumeIntendedCheckout(slug) {
                try {
                    const raw = localStorage.getItem(this.INTENDED_CHECKOUT_KEY);
                    if (!raw) return null;
                    const parsed = JSON.parse(raw);
                    if (parsed && parsed.slug === slug) {
                        localStorage.removeItem(this.INTENDED_CHECKOUT_KEY);
                        return parsed;
                    }
                    return null;
                } catch {
                    return null;
                }
            },

            getInitials(name) {
                if (!name) return 'U';
                const parts = name.trim().split(/\s+/);
                return (parts[0]?.[0] || '') + (parts[1]?.[0] || '');
            },

            renderHeader() {
                const loginBtn = document.getElementById('header-login-btn');
                const userMenu = document.getElementById('header-user-menu');
                const avatarImg = document.getElementById('header-avatar-img');
                const avatarInitials = document.getElementById('header-avatar-initials');
                const userNameEl = document.getElementById('header-user-name');
                const dropNameEl = document.getElementById('dropdown-user-name');
                const dropEmailEl = document.getElementById('dropdown-user-email');
                const adminLinkEl = document.getElementById('dropdown-admin-link');

                if (!loginBtn || !userMenu) return;

                const user = this.getUser();
                const token = this.getToken();

                if (token && user) {
                    loginBtn.classList.add('hidden');
                    loginBtn.style.display = 'none';
                    userMenu.classList.remove('hidden');
                    userMenu.style.display = 'block';

                    if (adminLinkEl) {
                        adminLinkEl.classList.toggle('hidden', user.role !== 'admin');
                        adminLinkEl.classList.toggle('flex', user.role === 'admin');
                    }

                    userNameEl.textContent = user.name || user.username || 'Traveler';
                    dropNameEl.textContent = user.name || user.username || 'Traveler';
                    dropEmailEl.textContent = user.email || '';

                    const rawAvatar = (user.effective_avatar_url || user.avatar_url || '').trim();
                    const resolvedAvatar = !rawAvatar
                        ? '/images/default-avatar.svg'
                        : (/^(https?:\/\/|\/|data:)/i.test(rawAvatar) ? rawAvatar : '/' + rawAvatar);
                    avatarImg.src = resolvedAvatar;
                    avatarImg.classList.remove('hidden');
                    avatarInitials.classList.add('hidden');
                    const dropAvatarImg = document.getElementById('dropdown-avatar-img');
                    if (dropAvatarImg) dropAvatarImg.src = resolvedAvatar;
                } else {
                    loginBtn.classList.remove('hidden');
                    loginBtn.style.display = '';
                    userMenu.classList.add('hidden');
                    userMenu.style.display = 'none';
                }
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            // Hide centered preloader smoothly once DOM is ready
            const preloader = document.getElementById('page-preloader');
            const hidePreloader = () => {
                if (!preloader) return;
                preloader.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => preloader.classList.add('hidden'), 260);
            };
            const showPreloader = () => {
                if (!preloader) return;
                preloader.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            };
            setTimeout(hidePreloader, 180);
            window.addEventListener('pageshow', hidePreloader);

            // Show preloader on internal page navigation clicks
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link) return;
                const href = link.getAttribute('href') || '';
                if (
                    link.target === '_blank' ||
                    e.ctrlKey || e.metaKey || e.shiftKey ||
                    href.startsWith('#') ||
                    href.startsWith('mailto:') ||
                    href.startsWith('tel:') ||
                    href.startsWith('javascript:')
                ) {
                    return;
                }
                try {
                    const dest = new URL(link.href, window.location.origin);
                    if (dest.origin === window.location.origin && dest.pathname !== window.location.pathname) {
                        showPreloader();
                    }
                } catch {}
            });

            window.TravelerI18n.apply();
            window.TravelerAuth.renderHeader();
            window.addEventListener('storage', () => window.TravelerAuth.renderHeader());

            // Scroll-to-Top visibility toggle (supports both window and #admin-workspace independent scroll)
            const scrollBtn = document.getElementById('scroll-to-top-btn');
            const adminWs = document.getElementById('admin-workspace');
            const updateScrollBtn = () => {
                if (!scrollBtn) return;
                const y = Math.max(window.scrollY || 0, adminWs ? adminWs.scrollTop : 0);
                const show = y > 240;
                scrollBtn.classList.toggle('hidden', !show);
                scrollBtn.classList.toggle('flex', show);
            };
            window.addEventListener('scroll', updateScrollBtn, { passive: true });
            adminWs?.addEventListener('scroll', updateScrollBtn, { passive: true });
            scrollBtn?.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                adminWs?.scrollTo({ top: 0, behavior: 'smooth' });
            });
            updateScrollBtn();

            // Sequential Notification Rotator (replaces one by one when multiple exist)
            document.querySelectorAll('.notice-rotator').forEach((rotator) => {
                const items = rotator.querySelectorAll('.notice-rotator-item');
                if (items.length <= 1) return;
                let idx = 0;
                const intervalMs = Number(rotator.dataset.interval) || 4000;
                setInterval(() => {
                    items[idx].classList.add('hidden');
                    idx = (idx + 1) % items.length;
                    items[idx].classList.remove('hidden');
                }, intervalMs);
            });

            // Header dropdown logic
            const avatarBtn = document.getElementById('header-avatar-btn');
            const dropdown = document.getElementById('header-user-dropdown');
            const logoutBtn = document.getElementById('header-logout-btn');

            avatarBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = dropdown.classList.toggle('hidden');
                avatarBtn.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', (e) => {
                if (dropdown && !dropdown.classList.contains('hidden') && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');
                    avatarBtn?.setAttribute('aria-expanded', 'false');
                }
            });

            logoutBtn?.addEventListener('click', async () => {
                const tk = window.TravelerAuth.getToken();
                if (tk) {
                    try {
                        await fetch('/api/auth/logout', {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + tk },
                        });
                    } catch {}
                }
                window.TravelerAuth.clearSession();
                dropdown?.classList.add('hidden');
                window.location.href = '/login';
            });

            // Track user time spent on site (excluding admin)
            if (!window.location.pathname.startsWith('/admin')) {
                const visitStart = Date.now();
                let sentDuration = false;
                const sendDuration = () => {
                    if (sentDuration) return;
                    const secs = Math.round((Date.now() - visitStart) / 1000);
                    if (secs < 3) return;
                    sentDuration = true;
                    const tk = window.TravelerAuth.getToken();
                    const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                    if (tk) headers['Authorization'] = 'Bearer ' + tk;
                    fetch('/api/activity/track', {
                        method: 'POST',
                        headers,
                        keepalive: true,
                        body: JSON.stringify({
                            event: 'session_duration',
                            duration_seconds: secs,
                            page: window.location.pathname,
                        }),
                    }).catch(() => {});
                };
                window.addEventListener('pagehide', sendDuration);
                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'hidden') sendDuration();
                });
            }

            // Quick Access Sidebar drawer logic
            const sidebar = document.getElementById('quick-access-sidebar');
            const sidebarBackdrop = document.getElementById('quick-sidebar-backdrop');
            const toggleSidebar = (open) => {
                if (!sidebar) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                sidebarBackdrop?.classList.toggle('hidden', !open);
            };
            document.getElementById('quick-sidebar-toggle')?.addEventListener('click', () => toggleSidebar(true));
            document.getElementById('quick-sidebar-close')?.addEventListener('click', () => toggleSidebar(false));
            sidebarBackdrop?.addEventListener('click', () => toggleSidebar(false));
            document.querySelectorAll('.sidebar-nav-link').forEach((el) => {
                el.addEventListener('click', () => toggleSidebar(false));
            });

            // Footer newsletter subscription
            const footerForm = document.getElementById('footer-newsletter-form');
            footerForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = document.getElementById('footer-newsletter-email').value.trim();
                const msg = document.getElementById('footer-newsletter-msg');
                try {
                    const res = await fetch('/api/newsletter/subscribe', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ email }),
                    });
                    const data = await res.json();
                    if (res.ok && data.success !== false) {
                        window.TravelerToast(data.message || 'Subscribed to newsletter!', 'success');
                        footerForm.reset();
                    } else {
                        window.TravelerToast(data.message || 'Could not subscribe.', 'error');
                    }
                    msg.textContent = data.message || 'Subscribed!';
                    msg.className = 'mt-2 text-[11px] font-medium ' + (res.ok ? 'text-emerald-700' : 'text-rose-600');
                    msg.classList.remove('hidden');
                } catch {
                    window.TravelerToast('Unable to subscribe right now.', 'error');
                    msg.textContent = 'Unable to subscribe right now.';
                    msg.className = 'mt-2 text-[11px] font-medium text-rose-600';
                    msg.classList.remove('hidden');
                }
            });

            // Shared 2D Vehicle SVG Renderer (Airplanes & Titanic Ship)
            window.renderTravelerVehicleSvg = function (vehicle, bodyColor, accentColor, dotColor, showDots, sizePx) {
                const body = bodyColor || '#059669';
                const accent = accentColor || '#0f172a';
                const dot = dotColor || '#f59e0b';
                const w = Number(sizePx) || 34;

                if (vehicle === 'ship') {
                    const shipW = Math.round(w * 1.65);
                    const shipH = Math.round(w * 1.15);
                    const inner = `
                        <!-- Cute Flag & Mast -->
                        <line x1="41" y1="10" x2="41" y2="18" stroke="${accent}" stroke-width="1.4" stroke-linecap="round"/>
                        <path d="M41 10.5L47 12.5L41 14.5Z" fill="${dot}"/>
                        <!-- 2 Cute Rounded Smokestacks -->
                        <rect x="20" y="9" width="5.5" height="9" rx="2" fill="${body}"/>
                        <rect x="20" y="9" width="5.5" height="3" rx="1.5" fill="${accent}"/>
                        <rect x="29" y="8" width="5.5" height="10" rx="2" fill="${body}"/>
                        <rect x="29" y="8" width="5.5" height="3" rx="1.5" fill="${accent}"/>
                        <!-- Cozy Rounded Cabin -->
                        <rect x="14" y="17.5" width="29" height="8" rx="4" fill="#ffffff" stroke="${accent}" stroke-width="1"/>
                        <circle cx="20.5" cy="21.5" r="1.7" fill="${dot}"/>
                        <circle cx="26.5" cy="21.5" r="1.7" fill="${dot}"/>
                        <circle cx="32.5" cy="21.5" r="1.7" fill="${dot}"/>
                        <circle cx="38.5" cy="21.5" r="1.7" fill="${dot}"/>
                        <!-- Smooth Cute Hull -->
                        <path d="M5 24.5H56C54.5 31.5 49.5 34.5 43 34.5H13C8 34.5 5.5 30.5 5 24.5Z" fill="${body}"/>
                        <!-- Bow & Stern Accent -->
                        <path d="M47 24.5H56C54.5 31.5 49.5 34.5 43 34.5H45.5Z" fill="${accent}"/>
                        <path d="M5 24.5H11L12.5 34.5C8 34.5 5.5 30.5 5 24.5Z" fill="${accent}"/>
                        <!-- Cute Waterline Stripe & Wave -->
                        <path d="M8 31.5H52.5" stroke="${dot}" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M4 36.5Q11 34 18 36.5T32 36.5T46 36.5T58 36.5" stroke="#38bdf8" stroke-width="1.6" stroke-linecap="round" fill="none"/>
                    `;

                    return `<svg viewBox="0 0 62 42" width="${shipW}" height="${shipH}" fill="none" xmlns="http://www.w3.org/2000/svg">${inner}</svg>`;
                }

                let inner = '';
                if (vehicle === 'airliner') {
                    inner = `
                        <path d="M45 24C45 25.8 39 27.2 31 27.2L19 43L15.5 43L21 27.2L10 28.2L6.5 34L3.5 34L5.8 24L3.5 14L6.5 14L10 19.8L21 20.8L15.5 5L19 5L31 20.8C39 20.8 45 22.2 45 24Z" fill="${body}"/>
                        <path d="M35 21.2C41 21.7 45 22.8 45 24C45 25.2 41 26.3 35 26.8L32.5 24Z" fill="${accent}"/>
                        <path d="M10 19.8L6.5 14L3.5 14L5.8 24L3.5 34L6.5 34L10 28.2Z" fill="${accent}"/>
                        <path d="M34 22.5L39 24L34 25.5Z" fill="#ffffff" fill-opacity="0.45"/>
                        ${showDots ? `<path d="M19 5L15.5 5L17.2 10L22.8 10Z" fill="${dot}"/><path d="M19 43L15.5 43L17.2 38L22.8 38Z" fill="${dot}"/>` : ''}
                    `;
                } else {
                    inner = `
                        <path d="M44 24L29 27.5L19 42L14.5 42L19.5 28L8.5 29.5L5 34L2 34L4.5 24L2 14L5 14L8.5 18.5L19.5 20L14.5 6L19 6L29 20.5L44 24Z" fill="${body}"/>
                        <path d="M29 20.5L44 24L29 27.5L26 24L29 20.5Z" fill="${accent}"/>
                        <path d="M8.5 18.5L5 14L2 14L4.5 24L2 34L5 34L8.5 29.5Z" fill="${accent}"/>
                        <path d="M29 21.5L38 24L29 26.5L27 24L29 21.5Z" fill="#ffffff" fill-opacity="0.25"/>
                        ${showDots ? `<path d="M19 6L14.5 6L16.3 11L22.4 11Z" fill="${dot}"/><path d="M19 42L14.5 42L16.3 37L22.4 37Z" fill="${dot}"/>` : ''}
                    `;
                }

                return `<svg viewBox="0 0 48 48" width="${w}" height="${w}" fill="none" xmlns="http://www.w3.org/2000/svg">${inner}</svg>`;
            };

            // Continuous Multi-Vehicle Animation with Smoke/Wake Contrail + Mouse Dragging
            const airplaneLayer = document.getElementById('flying-airplane-layer');
            const nodesContainer = document.getElementById('flying-airplane-nodes');
            const trailCanvas = document.getElementById('airplane-trail-canvas');
            const isMobileDevice = window.matchMedia('(max-width: 767px)').matches
                || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            const activePlaneCfg = isMobileDevice ? {
                enabled: @js(($siteSettings['mobile_airplane_enabled'] ?? '1') === '1'),
                speed: @js($siteSettings['mobile_airplane_speed'] ?? '45'),
                size: @js($siteSettings['mobile_airplane_size'] ?? 'md'),
                path: @js($siteSettings['mobile_airplane_path'] ?? 'random'),
                trail: @js(($siteSettings['mobile_airplane_trail'] ?? '1') === '1'),
                vehicle: @js($siteSettings['mobile_airplane_vehicle'] ?? 'jet'),
                count: @js($siteSettings['mobile_airplane_count'] ?? '1'),
                color: @js($siteSettings['mobile_airplane_color'] ?? '#059669'),
                accentColor: @js($siteSettings['mobile_airplane_accent_color'] ?? '#0f172a'),
                dotColor: @js($siteSettings['mobile_airplane_wing_dot_color'] ?? '#f59e0b'),
                showDots: @js(($siteSettings['mobile_airplane_wing_dot_enabled'] ?? '1') === '1'),
            } : {
                enabled: @js(($siteSettings['airplane_enabled'] ?? '1') === '1'),
                speed: @js($siteSettings['airplane_speed'] ?? '45'),
                size: @js($siteSettings['airplane_size'] ?? 'md'),
                path: @js($siteSettings['airplane_path'] ?? 'random'),
                trail: @js(($siteSettings['airplane_trail'] ?? '1') === '1'),
                vehicle: @js($siteSettings['airplane_vehicle'] ?? 'jet'),
                count: @js($siteSettings['airplane_count'] ?? '1'),
                color: @js($siteSettings['airplane_color'] ?? '#059669'),
                accentColor: @js($siteSettings['airplane_accent_color'] ?? '#0f172a'),
                dotColor: @js($siteSettings['airplane_wing_dot_color'] ?? '#f59e0b'),
                showDots: @js(($siteSettings['airplane_wing_dot_enabled'] ?? '1') === '1'),
            };
            if (airplaneLayer && !activePlaneCfg.enabled) {
                airplaneLayer.style.display = 'none';
            }
            if (activePlaneCfg.enabled && nodesContainer && trailCanvas) {
                const legacySpeedPx = { slow: 45, medium: 95, fast: 165 };
                const rawSpeed = activePlaneCfg.speed;
                const parsedNumeric = Number(rawSpeed);
                const planeSpeedPx = Number.isFinite(parsedNumeric) && parsedNumeric > 0
                    ? Math.max(15, Math.min(300, parsedNumeric))
                    : (legacySpeedPx[rawSpeed] || 45);
                const planePathSpeed = planeSpeedPx * 0.00000095;
                const sizeMap = { sm: 24, md: 34, lg: 46 };
                const planeSize = sizeMap[activePlaneCfg.size] || 34;
                const planePath = activePlaneCfg.path;
                const showTrail = activePlaneCfg.trail;
                const vehicleType = activePlaneCfg.vehicle;
                const vehicleCount = Math.max(1, Math.min(6, Number(activePlaneCfg.count) || 1));
                const bodyColor = activePlaneCfg.color;
                const accentColor = activePlaneCfg.accentColor;
                const dotColor = activePlaneCfg.dotColor;
                const showDots = activePlaneCfg.showDots;

                const ctx = trailCanvas.getContext('2d');
                const smokePuffs = [];

                const resizeCanvas = () => {
                    trailCanvas.width = window.innerWidth;
                    trailCanvas.height = window.innerHeight;
                };
                resizeCanvas();
                window.addEventListener('resize', resizeCanvas);

                const pickTarget = () => {
                    const pad = 60;
                    const w = Math.max(200, window.innerWidth - pad * 2);
                    const h = Math.max(200, window.innerHeight - pad * 2);
                    return { x: pad + Math.random() * w, y: pad + Math.random() * h };
                };

                const getParametricPoint = (progress) => {
                    const w = window.innerWidth;
                    const h = window.innerHeight;
                    const pad = 42;
                    if (planePath === 'figure8') {
                        const a = progress * Math.PI * 2;
                        return { x: w / 2 + Math.sin(a) * (w * 0.42), y: h / 2 + Math.sin(a * 2) * (h * 0.34) };
                    }
                    if (planePath === 'diagonal') {
                        const a = progress * Math.PI * 2;
                        return { x: w / 2 + Math.cos(a) * (w * 0.44), y: h / 2 + Math.sin(a * 1.5) * (h * 0.38) };
                    }
                    const p = progress % 1;
                    if (p < 0.25) {
                        const k = p / 0.25;
                        return { x: pad + k * (w - pad * 2), y: pad + Math.sin(k * Math.PI) * 18 };
                    } else if (p < 0.5) {
                        const k = (p - 0.25) / 0.25;
                        return { x: w - pad - Math.sin(k * Math.PI) * 18, y: pad + k * (h - pad * 2) };
                    } else if (p < 0.75) {
                        const k = (p - 0.5) / 0.25;
                        return { x: w - pad - k * (w - pad * 2), y: h - pad - Math.sin(k * Math.PI) * 18 };
                    }
                    const k = (p - 0.75) / 0.25;
                    return { x: pad + Math.sin(k * Math.PI) * 18, y: h - pad - k * (h - pad * 2) };
                };

                nodesContainer.innerHTML = '';
                const vehicles = [];
                for (let idx = 0; idx < vehicleCount; idx++) {
                    const el = document.createElement('div');
                    el.className = 'flying-vehicle-node pointer-events-auto absolute top-0 left-0 cursor-grab select-none touch-none will-change-transform drop-shadow-md active:cursor-grabbing';
                    el.title = 'Drag me anywhere!';
                    el.innerHTML = window.renderTravelerVehicleSvg(vehicleType, bodyColor, accentColor, dotColor, showDots, planeSize);
                    nodesContainer.appendChild(el);

                    const initialT = idx / vehicleCount;
                    const startPos = planePath === 'random'
                        ? { x: window.innerWidth * (0.15 + ((idx * 0.23) % 0.7)), y: window.innerHeight * (0.2 + ((idx * 0.29) % 0.6)) }
                        : getParametricPoint(initialT);

                    const state = {
                        el,
                        pos: startPos,
                        angle: (idx * Math.PI * 2) / vehicleCount,
                        target: pickTarget(),
                        t: initialT,
                        prevParam: getParametricPoint(initialT),
                        smokeAccum: idx * 15,
                        isDragging: false,
                    };

                    el.addEventListener('pointerdown', (e) => {
                        state.isDragging = true;
                        el.setPointerCapture(e.pointerId);
                        e.preventDefault();
                    });
                    el.addEventListener('pointermove', (e) => {
                        if (!state.isDragging) return;
                        const dx = e.clientX - state.pos.x;
                        const dy = e.clientY - state.pos.y;
                        if (Math.hypot(dx, dy) > 1.5) {
                            state.angle = Math.atan2(dy, dx);
                        }
                        state.pos.x = Math.max(16, Math.min(window.innerWidth - 16, e.clientX));
                        state.pos.y = Math.max(16, Math.min(window.innerHeight - 16, e.clientY));
                    });
                    const endDrag = (e) => {
                        if (!state.isDragging) return;
                        state.isDragging = false;
                        state.target = pickTarget();
                        try { el.releasePointerCapture(e.pointerId); } catch {}
                    };
                    el.addEventListener('pointerup', endDrag);
                    el.addEventListener('pointercancel', endDrag);

                    vehicles.push(state);
                }

                let lastTime = performance.now();
                const maxPuffs = 55 * vehicleCount;

                const animateVehicles = (now) => {
                    const dtMs = Math.min(50, now - lastTime);
                    const dtSec = dtMs / 1000;
                    lastTime = now;

                    for (const v of vehicles) {
                        if (!v.isDragging) {
                            if (planePath === 'random') {
                                const dx = v.target.x - v.pos.x;
                                const dy = v.target.y - v.pos.y;
                                if (Math.hypot(dx, dy) < 70) {
                                    v.target = pickTarget();
                                }
                                const desiredAngle = Math.atan2(dy, dx);
                                let diff = desiredAngle - v.angle;
                                while (diff > Math.PI) diff -= Math.PI * 2;
                                while (diff < -Math.PI) diff += Math.PI * 2;
                                v.angle += diff * Math.min(1, dtSec * 1.4);

                                v.pos.x += Math.cos(v.angle) * planeSpeedPx * dtSec;
                                v.pos.y += Math.sin(v.angle) * planeSpeedPx * dtSec;
                            } else {
                                v.t = (v.t + dtMs * planePathSpeed) % 1;
                                const pt = getParametricPoint(v.t);
                                v.angle = Math.atan2(pt.y - v.prevParam.y, pt.x - v.prevParam.x);
                                v.pos = pt;
                                v.prevParam = pt;
                            }
                        }

                        if (vehicleType === 'ship') {
                            const facingLeft = Math.cos(v.angle) < 0;
                            const tiltDeg = Math.max(-10, Math.min(10, Math.sin(v.angle) * 8));
                            v.el.style.transform = `translate3d(${v.pos.x - (planeSize * 1.55) / 2}px, ${v.pos.y - (planeSize * 1.05) / 2}px, 0) scaleX(${facingLeft ? -1 : 1}) rotate(${tiltDeg}deg)`;
                        } else {
                            const deg = v.angle * (180 / Math.PI);
                            v.el.style.transform = `translate3d(${v.pos.x - planeSize / 2}px, ${v.pos.y - planeSize / 2}px, 0) rotate(${deg}deg)`;
                        }

                        if (showTrail) {
                            v.smokeAccum += dtMs;
                            if (v.smokeAccum >= 45) {
                                v.smokeAccum = 0;
                                if (vehicleType === 'ship') {
                                    // Spawn smoke from the top smokestacks of the ship
                                    smokePuffs.push({
                                        x: v.pos.x + (Math.random() - 0.5) * (planeSize * 0.45),
                                        y: v.pos.y - planeSize * 0.42,
                                        vx: -Math.cos(v.angle) * 5 + (Math.random() - 0.5) * 6,
                                        vy: -14 - Math.random() * 8,
                                        r: 4,
                                        maxR: 20 + Math.random() * 10,
                                        alpha: 0.36,
                                    });
                                } else {
                                    const tailOffset = planeSize * 0.48;
                                    smokePuffs.push({
                                        x: v.pos.x - Math.cos(v.angle) * tailOffset + (Math.random() - 0.5) * 3,
                                        y: v.pos.y - Math.sin(v.angle) * tailOffset + (Math.random() - 0.5) * 3,
                                        vx: -Math.cos(v.angle) * 6 + (Math.random() - 0.5) * 5,
                                        vy: -Math.sin(v.angle) * 6 - 3 + (Math.random() - 0.5) * 4,
                                        r: 4,
                                        maxR: 22 + Math.random() * 10,
                                        alpha: 0.34,
                                    });
                                }
                                if (smokePuffs.length > maxPuffs) smokePuffs.shift();
                            }
                        }
                    }

                    if (showTrail) {
                        ctx.clearRect(0, 0, trailCanvas.width, trailCanvas.height);
                        for (let i = smokePuffs.length - 1; i >= 0; i--) {
                            const s = smokePuffs[i];
                            s.x += s.vx * dtSec;
                            s.y += s.vy * dtSec;
                            s.r += (s.maxR - s.r) * dtSec * 1.8;
                            s.alpha -= dtSec * 0.16;

                            if (s.alpha <= 0.005) {
                                smokePuffs.splice(i, 1);
                                continue;
                            }

                            const grad = ctx.createRadialGradient(s.x, s.y, s.r * 0.1, s.x, s.y, s.r);
                            grad.addColorStop(0, `rgba(226, 232, 240, ${s.alpha})`);
                            grad.addColorStop(0.5, `rgba(241, 245, 249, ${s.alpha * 0.55})`);
                            grad.addColorStop(1, 'rgba(255, 255, 255, 0)');

                            ctx.beginPath();
                            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                            ctx.fillStyle = grad;
                            ctx.fill();
                        }
                    }

                    requestAnimationFrame(animateVehicles);
                };
                requestAnimationFrame(animateVehicles);
            }
        });
    </script>
</body>
</html>
