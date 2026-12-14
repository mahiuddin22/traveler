@extends('layouts.app', ['title' => 'Admin Console — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    {{-- Unauthorized / Non-admin Guard --}}
    <div id="admin-forbidden" class="mx-auto my-16 hidden max-w-lg rounded-3xl border border-rose-200 bg-rose-50 p-8 text-center">
        <h1 class="font-editorial text-3xl font-bold text-rose-900">Admin Access Required</h1>
        <p class="mt-2 text-xs text-rose-700">Please sign in with an administrator account (e.g. username: <code class="font-mono font-bold">admin</code>, password: <code class="font-mono font-bold">password</code>) to access the Admin Console.</p>
        <div class="mt-5 flex justify-center gap-3">
            <a href="{{ route('login') }}?redirect=/admin" class="rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">Admin Login</a>
            <a href="{{ route('home') }}" class="rounded-xl border border-rose-200 bg-white px-5 py-2.5 text-xs font-semibold text-rose-700">Back to Home</a>
        </div>
    </div>

    {{-- Completely Separate Executive Admin Shell (Independent Theme, Font Size & Independent Scroll) --}}
    <div id="admin-shell" class="hidden min-h-screen w-full lg:flex lg:h-screen lg:overflow-hidden" style="font-family: '{{ $siteSettings['admin_font_family'] ?? 'Plus Jakarta Sans' }}', 'Hind Siliguri', ui-sans-serif, sans-serif; font-size: {{ $siteSettings['admin_font_size'] ?? '17' }}px; color: {{ $siteSettings['admin_text_color'] ?? '#0f172a' }};">
        {{-- Mobile Backdrop for Admin Sidebar --}}
        <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-xs lg:hidden"></div>

        {{-- Executive Admin Sidebar (Clean Daylight Default + Independent Scroll) --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-60 -translate-x-full flex-col overflow-y-auto border-r border-stone-200 transition-transform duration-300 lg:static lg:h-screen lg:w-56 lg:shrink-0 lg:translate-x-0" style="background-color: {{ $siteSettings['admin_sidebar_color'] ?? '#ffffff' }}; color: {{ $siteSettings['admin_sidebar_text_color'] ?? '#1e293b' }};">
            <div class="relative flex flex-col items-center border-b border-white/10 px-4 py-4 text-center">
                <button id="admin-mobile-close" type="button" class="absolute top-3 right-3 rounded-lg p-1 opacity-80 hover:bg-white/10 lg:hidden" aria-label="Close menu">✕</button>

                <a href="{{ route('home') }}" class="flex items-center justify-center">
                    @if (!empty($siteSettings['site_logo_url']))
                        <img src="{{ $siteSettings['site_logo_url'] }}" alt="{{ $siteSettings['site_name'] ?? 'Traveler' }} Logo" class="h-14 w-auto max-w-[160px] shrink-0 rounded-xl object-contain">
                    @else
                        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-lg font-bold text-white shadow-sm">
                            {{ strtoupper(substr($siteSettings['site_name'] ?? 'T', 0, 1)) }}
                        </span>
                    @endif
                </a>

                <div class="mt-2.5">
                    <span data-i18n="adm_console" class="block text-[10px] font-bold uppercase tracking-widest text-emerald-400">Admin Console</span>
                    <h2 class="font-editorial text-lg font-bold leading-tight">{{ $siteSettings['site_name'] ?? 'Traveler' }} HQ</h2>
                </div>

                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" data-i18n="adm_view_site" class="mt-3 inline-flex items-center justify-center rounded-lg border border-current/20 px-3 py-1.5 text-[11px] font-semibold opacity-90 transition hover:bg-emerald-500/10">
                    View Site ↗
                </a>
            </div>

            <nav class="flex flex-col gap-1 p-3 text-xs font-medium">
                <p data-i18n="grp_core" class="px-3 pt-1 pb-0.5 text-[10px] font-bold uppercase tracking-wider opacity-50">Core &amp; Analytics</p>
                <button type="button" data-tab="overview" data-i18n="adm_overview" class="admin-nav-btn flex items-center justify-between rounded-xl bg-emerald-600 px-3.5 py-2 text-left text-white"><span>📊 Overview &amp; Reports</span></button>
                <button type="button" data-tab="bookings" data-i18n="adm_bookings" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🧳 Bookings &amp; Completed</span></button>
                <button type="button" data-tab="events" class="admin-nav-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>📅</span><span data-i18n="adm_nav_events">Tour Events</span></button>
                <button type="button" data-tab="prebookings" class="admin-nav-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>📝</span><span data-i18n="adm_nav_prebookings">Pre-Bookings</span></button>
                <button type="button" data-tab="cancelled" class="admin-nav-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>❌</span><span data-i18n="adm_nav_cancelled">Cancelled &amp; Refunds</span></button>
                <button type="button" data-tab="expenses" data-i18n="adm_expenses" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>💰 Expense Calculation</span></button>

                <p data-i18n="grp_catalog" class="px-3 pt-3 pb-0.5 text-[10px] font-bold uppercase tracking-wider opacity-50">Tour Catalog &amp; Media</p>
                <button type="button" data-tab="destinations" data-i18n="adm_destinations" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🗺️ Destinations</span></button>
                <button type="button" data-tab="packages" data-i18n="adm_packages" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🧭 Packages &amp; Places</span></button>
                <button type="button" data-tab="gallery" data-i18n="adm_gallery" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🖼️ Media Gallery</span></button>

                <p data-i18n="grp_marketing" class="px-3 pt-3 pb-0.5 text-[10px] font-bold uppercase tracking-wider opacity-50">Marketing &amp; Offers</p>
                <button type="button" data-tab="offers" data-i18n="adm_offers" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🔥 Limited-Time Offers</span></button>
                <button type="button" data-tab="promos" data-i18n="adm_promos" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🎟️ Coupon Management</span></button>
                <button type="button" data-tab="notices" data-i18n="adm_notices" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>📢 Notice Generation</span></button>
                <button type="button" data-tab="reviews" data-i18n="adm_reviews" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>★ Reviews &amp; Ratings</span></button>

                <p data-i18n="grp_tourists" class="px-3 pt-3 pb-0.5 text-[10px] font-bold uppercase tracking-wider opacity-50">Tourists &amp; Support</p>
                <button type="button" data-tab="tourists" data-i18n="adm_tourists" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>👥 Tourist List</span></button>
                <button type="button" data-tab="wishlists" data-i18n="adm_wishlists" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>♥ Tourist Wishlists</span></button>
                <button type="button" data-tab="subscribers" data-i18n="adm_subscribers" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>📬 Subscribed Users</span></button>
                <button type="button" data-tab="inquiries" data-i18n="adm_inquiries" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>✉️ Contact Inquiries</span></button>

                <p data-i18n="grp_system" class="px-3 pt-3 pb-0.5 text-[10px] font-bold uppercase tracking-wider opacity-50">System &amp; Appearance</p>
                <button type="button" data-tab="activity" data-i18n="adm_activity" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>🕒 Activity &amp; History</span></button>
                <button type="button" data-tab="appearance" data-i18n="adm_appearance" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>✈️ Banner &amp; Airplane</span></button>
                <button type="button" data-tab="settings" data-i18n="adm_settings" class="admin-nav-btn flex items-center justify-between rounded-xl px-3.5 py-2 text-left hover:bg-emerald-500/15"><span>⚙️ Site Settings &amp; Theme</span></button>

                <div class="mt-2 border-t border-current/10 pt-2">
                    <button type="button" id="open-manual-btn" class="flex w-full items-center justify-between rounded-xl px-3.5 py-2 text-left transition hover:bg-emerald-500/10">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span data-i18n="adm_user_manual">User Manual</span>
                        </span>
                        <span data-i18n="manual_guide_badge" class="rounded border border-emerald-500/30 bg-emerald-500/15 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-emerald-600">GUIDE</span>
                    </button>
                </div>

                <hr class="my-3 border-white/25">
                <div>
                    <button type="button" onclick="adminLogout()" class="flex w-full items-center justify-end gap-2 rounded-xl border border-white/15 bg-slate-800/90 px-3.5 py-2.5 text-right text-xs font-semibold text-slate-100 transition hover:border-rose-500 hover:bg-rose-600 hover:text-white">
                        <span data-i18n="adm_sign_out">Sign Out</span>
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                        </svg>
                    </button>
                </div>
            </nav>
        </aside>

        {{-- Admin Main Workspace (Independent Scroll) --}}
        <div id="admin-workspace" class="min-w-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:h-screen lg:p-8" style="background-color: {{ $siteSettings['admin_bg_color'] ?? '#f5f5f4' }};">
            <div id="admin-topbar" class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 px-4 py-3.5 shadow-2xs sm:px-5" style="background-color: {{ $siteSettings['admin_header_color'] ?? '#ffffff' }};">
                <div class="flex items-center gap-3">
                    <button id="admin-mobile-toggle" type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-stone-200 bg-white text-slate-700 hover:bg-stone-100 lg:hidden" aria-label="Open admin menu">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 id="admin-page-title" class="font-editorial text-2xl font-bold sm:text-3xl">Dashboard Summary &amp; Reports</h1>
                        <p id="admin-page-subtitle" class="text-xs opacity-70">Real-time business metrics, bookings, expenses, and site controls.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="inline-flex items-center rounded-full border border-stone-200 bg-stone-100 p-0.5 text-[11px] font-semibold" role="group" aria-label="Admin language switcher">
                        <button type="button" data-lang-btn="en" onclick="window.TravelerI18n.setLang('en')" class="rounded-full px-2.5 py-1 transition">EN</button>
                        <button type="button" data-lang-btn="bn" onclick="window.TravelerI18n.setLang('bn')" class="rounded-full px-2.5 py-1 transition">বাংলা</button>
                    </div>
                    <div id="admin-user-menu" class="relative">
                        <button
                            id="admin-avatar-btn"
                            type="button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex items-center gap-2 rounded-full border border-stone-200 bg-white p-1 pr-3 text-left transition hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                        >
                            <img id="admin-avatar-img" src="/images/default-avatar.svg" onerror="this.onerror=null;this.src='/images/default-avatar.svg';" alt="Admin avatar" class="h-7 w-7 rounded-full border border-emerald-200 bg-emerald-50 object-cover">
                            <span id="admin-user-badge" class="max-w-[140px] truncate text-xs font-semibold text-slate-800">Admin</span>
                            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div
                            id="admin-user-dropdown"
                            class="absolute right-0 z-50 mt-2 hidden w-60 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-stone-200 bg-white p-1.5 shadow-xl ring-1 ring-black/5"
                            role="menu"
                        >
                            <div class="flex items-center gap-2.5 border-b border-stone-100 px-3 py-2.5">
                                <img id="admin-dropdown-avatar-img" src="/images/default-avatar.svg" onerror="this.onerror=null;this.src='/images/default-avatar.svg';" alt="Profile avatar" class="h-9 w-9 shrink-0 rounded-full border border-emerald-200 bg-emerald-50 object-cover">
                                <div class="min-w-0">
                                    <p id="admin-dropdown-user-name" class="truncate text-xs font-bold text-slate-900">Admin</p>
                                    <p id="admin-dropdown-user-email" class="truncate text-[11px] text-slate-500"></p>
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
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" data-i18n="adm_view_site" class="flex items-center rounded-xl px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50" role="menuitem">
                                View Site ↗
                            </a>
                            <div class="my-1 border-t border-stone-100"></div>
                            <button
                                type="button"
                                onclick="adminLogout()"
                                data-i18n="adm_sign_out"
                                class="flex w-full items-center rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                                role="menuitem"
                            >
                                Sign Out
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 1: OVERVIEW & REPORTS --}}
            <div id="tab-overview" class="admin-tab space-y-6">
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_revenue" class="text-[11px] font-medium text-slate-500">Total Revenue</p><p id="kpi-revenue" class="mt-1 text-2xl font-bold text-emerald-700">৳0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_expenses" class="text-[11px] font-medium text-slate-500">Total Expenses</p><p id="kpi-expenses" class="mt-1 text-2xl font-bold text-rose-600">৳0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_profit" class="text-[11px] font-medium text-slate-500">Net Profit</p><p id="kpi-profit" class="mt-1 text-2xl font-bold text-slate-900">৳0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_completed" class="text-[11px] font-medium text-slate-500">Completed Tours</p><p id="kpi-completed" class="mt-1 text-2xl font-bold text-slate-900">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_tourists" class="text-[11px] font-medium text-slate-500">Registered Tourists</p><p id="kpi-tourists" class="mt-1 text-2xl font-bold text-slate-900">0</p></div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_subs" class="text-[11px] text-slate-500">Newsletter Subscribers</p><p id="kpi-subs" class="mt-1 text-xl font-bold text-slate-900">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_wishlists" class="text-[11px] text-slate-500">Wishlist Saves</p><p id="kpi-wishlists" class="mt-1 text-xl font-bold text-slate-900">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_offers" class="text-[11px] text-slate-500">Active Flash Offers</p><p id="kpi-offers" class="mt-1 text-xl font-bold text-rose-600">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_inquiries" class="text-[11px] text-slate-500">New Inquiries</p><p id="kpi-inquiries" class="mt-1 text-xl font-bold text-amber-600">0</p></div>
                </div>
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-2xl bg-white p-5 shadow-xs">
                        <h3 data-i18n="adm_recent_bookings" class="text-sm font-bold text-slate-900">Recent Bookings</h3>
                        <div id="overview-recent-bookings" class="mt-3 space-y-2 text-xs"></div>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-xs">
                        <h3 data-i18n="adm_live_activity" class="text-sm font-bold text-slate-900">Live Activity Feed</h3>
                        <div id="overview-recent-activity" class="mt-3 space-y-2 text-xs"></div>
                    </div>
                </div>
            </div>

            {{-- TAB 2A: DESTINATIONS MANAGER --}}
            <div id="tab-destinations" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-5">
                    <div class="flex items-center justify-between">
                        <h3 data-i18n="adm_h_dest_form" class="text-sm font-bold text-slate-900">Add / Edit Featured Destination</h3>
                        <button type="button" data-i18n="btn_reset" onclick="resetDestForm()" class="text-xs text-slate-500 hover:text-slate-900">Reset</button>
                    </div>
                    <form id="admin-dest-form" class="mt-4 space-y-3 text-xs">
                        <input type="hidden" id="adest-id">
                        <div><label data-i18n="lbl_dest_name" class="font-medium text-slate-700">Destination Name</label><input id="adest-name" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label data-i18n="lbl_division" class="font-medium text-slate-700">Division</label><input id="adest-division" type="text" placeholder="Rangamati" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_country" class="font-medium text-slate-700">Country</label><input id="adest-country" type="text" value="Bangladesh" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_cover_img" class="font-medium text-slate-700">Cover Image URL</label>
                                <span class="text-[10px] font-medium text-emerald-700">900×600 px · 3:2</span>
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                <input id="adest-img" type="hidden">
                                <input id="adest-img-display" type="text" readonly placeholder="No image selected" class="min-w-0 flex-1 cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700">
                                <button id="adest-img-gallery-btn" type="button" onclick="openMediaTray({ targetId: 'adest-img', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                                <label class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-2.5 py-2 text-[11px] font-semibold text-emerald-900">
                                    <input id="adest-same-as-pkg-cb" type="checkbox" onchange="toggleSameAsPackageForDest(this.checked)" class="h-3.5 w-3.5 accent-emerald-600">
                                    <span>Same as Package Image</span>
                                </label>
                            </div>
                            <div id="adest-img-preview" class="mt-2 hidden"></div>
                            <p class="mt-1 text-[10px] text-slate-400">Recommended: 900×600 px (3:2 landscape), JPG/PNG/WEBP.</p>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_slider_gallery" class="font-medium text-slate-700">Slider Gallery Images</label>
                                <span class="text-[10px] font-medium text-emerald-700">1200×800 px</span>
                            </div>
                            <textarea id="adest-gallery" class="hidden"></textarea>
                            <textarea id="adest-gallery-display" rows="2" readonly placeholder="No slider images selected" class="mt-1 w-full cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700"></textarea>
                            <div id="adest-gallery-preview" class="mt-2 hidden flex flex-wrap gap-2"></div>
                            <button id="adest-gallery-btn" type="button" onclick="openMediaTray({ targetId: 'adest-gallery', multiple: true, type: 'image' })" class="mt-1.5 rounded-xl bg-slate-800 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700">+ Pick Slider Photos from Gallery</button>
                        </div>
                        <div><label data-i18n="lbl_short_summary" class="font-medium text-slate-700">Short Summary</label><textarea id="adest-summary" rows="2" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <div><label data-i18n="lbl_full_desc" class="font-medium text-slate-700">Full Detailed Description</label><textarea id="adest-full" rows="4" class="rich-editor mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <label class="flex items-center gap-2"><input id="adest-featured" type="checkbox" checked> <span data-i18n="lbl_featured_home">Featured on Home Page</span></label>
                        <button type="submit" data-i18n="btn_save_dest" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">Save Destination</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-7">
                    <h3 data-i18n="adm_h_all_dest" class="text-sm font-bold text-slate-900">All Destinations</h3>
                    <div id="admin-destinations-list" class="mt-4 space-y-3 text-xs"></div>
                </div>
            </div>

            {{-- TAB 2: PACKAGES --}}
            <div id="tab-packages" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-5">
                    <div class="flex items-center justify-between">
                        <h3 id="pkg-form-heading" data-i18n="adm_h_pkg_form" class="text-sm font-bold text-slate-900">Add / Edit Package</h3>
                        <button type="button" data-i18n="btn_reset" onclick="resetPkgForm()" class="text-xs text-slate-500 hover:text-slate-900">Reset</button>
                    </div>
                    <form id="admin-pkg-form" class="mt-4 space-y-3 text-xs">
                        <input type="hidden" id="apkg-id">
                        <div>
                            <label data-i18n="lbl_destination" class="font-medium text-slate-700">Destination</label>
                            <select id="apkg-dest" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></select>
                        </div>
                        <div>
                            <label data-i18n="lbl_pkg_title" class="font-medium text-slate-700">Package Title</label>
                            <input id="apkg-title" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div><label data-i18n="lbl_days" class="font-medium text-slate-700">Days</label><input id="apkg-days" type="number" min="1" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_price" class="font-medium text-slate-700">Price (৳)</label><input id="apkg-price" type="number" min="0" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_max_guests" class="font-medium text-slate-700">Max Guests</label><input id="apkg-max" type="number" min="1" value="14" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div><label data-i18n="lbl_location" class="font-medium text-slate-700">Location</label><input id="apkg-location" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_cover_img" class="font-medium text-slate-700">Featured / Cover Image URL</label>
                                <span class="text-[10px] font-medium text-emerald-700">900×600 px · 3:2</span>
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                <input id="apkg-img" type="hidden">
                                <input id="apkg-img-display" type="text" readonly placeholder="No image selected" class="min-w-0 flex-1 cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700">
                                <button id="apkg-img-gallery-btn" type="button" onclick="openMediaTray({ targetId: 'apkg-img', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                            </div>
                            <div id="apkg-img-preview" class="mt-2 hidden"></div>
                            <p class="mt-1 text-[10px] text-slate-400">Recommended: 900×600 px (3:2 landscape), JPG/PNG/WEBP.</p>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_pkg_gallery" class="font-medium text-slate-700">Package Details Gallery Images</label>
                                <span class="text-[10px] font-medium text-emerald-700">1200×800 px</span>
                            </div>
                            <textarea id="apkg-gallery" class="hidden"></textarea>
                            <textarea id="apkg-gallery-display" rows="2" readonly placeholder="No gallery images selected" class="mt-1 w-full cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700"></textarea>
                            <div id="apkg-gallery-preview" class="mt-2 hidden flex flex-wrap gap-2"></div>
                            <button id="apkg-gallery-btn" type="button" onclick="openMediaTray({ targetId: 'apkg-gallery', multiple: true, type: 'image' })" class="mt-1.5 rounded-xl bg-slate-800 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700">+ Pick Package Gallery Photos</button>
                        </div>
                        <div><label data-i18n="lbl_short_summary" class="font-medium text-slate-700">Short Summary</label><textarea id="apkg-short" rows="2" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <div><label data-i18n="lbl_full_desc" class="font-medium text-slate-700">Full Description</label><textarea id="apkg-full" rows="3" class="rich-editor mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <label class="flex items-center gap-2"><input id="apkg-active" type="checkbox" checked> <span data-i18n="lbl_active_front">Active on Frontend</span></label>
                        <button type="submit" data-i18n="btn_save_pkg" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">Save Package</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-7">
                    <h3 data-i18n="adm_h_all_pkg" class="text-sm font-bold text-slate-900">All Packages</h3>
                    <div id="admin-packages-list" class="mt-4 space-y-3 text-xs"></div>
                </div>
            </div>

            {{-- TAB 3: BOOKINGS & TOUR COMPLETED TOURIST LIST --}}
            <div id="tab-bookings" class="admin-tab hidden space-y-6">
                <div class="rounded-2xl bg-white p-5 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 data-i18n="adm_h_bookings" class="text-sm font-bold text-slate-900">All Bookings &amp; Status Management</h3>
                        <select id="booking-status-filter" onchange="loadAdminBookings()" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Tour Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div id="admin-bookings-list" class="mt-4 space-y-2 text-xs"></div>
                </div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-xs">
                    <h3 data-i18n="adm_h_completed" class="text-sm font-bold text-emerald-900">✓ Tour Completed Tourist List</h3>
                    <p data-i18n="adm_h_completed_sub" class="text-xs text-emerald-700">Tourists who have successfully completed their trips.</p>
                    <div id="admin-completed-list" class="mt-3 space-y-2 text-xs"></div>
                </div>
            </div>

            {{-- TAB 3B: TOUR EVENTS MANAGER (CREATE, EDIT, DELETE + BOOKED/CANCELLED STATS) --}}
            <div id="tab-events" class="admin-tab hidden space-y-6">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_nav_events" class="text-[11px] font-semibold uppercase text-slate-400">Tour Events</p><p id="ev-kpi-total" class="mt-1 text-2xl font-bold text-slate-900">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="ev_adm_col_booked" class="text-[11px] font-semibold uppercase text-slate-400">Booked</p><p id="ev-kpi-booked" class="mt-1 text-2xl font-bold text-emerald-700">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="ev_adm_col_cancelled" class="text-[11px] font-semibold uppercase text-slate-400">Cancelled</p><p id="ev-kpi-cancelled" class="mt-1 text-2xl font-bold text-rose-600">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="up_total_paid" class="text-[11px] font-semibold uppercase text-slate-400">Paid Bookings</p><p id="ev-kpi-paid" class="mt-1 text-2xl font-bold text-sky-700">0</p></div>
                </div>

                <div class="grid gap-6 lg:grid-cols-12">
                    <form id="admin-event-form" class="space-y-3 rounded-2xl bg-white p-5 text-xs shadow-xs lg:col-span-5">
                        <input id="ev-edit-id" type="hidden">
                        <div class="flex items-center justify-between">
                            <h3 data-i18n="ev_adm_form_title" class="text-sm font-bold text-slate-900">Create / Edit Tour Event</h3>
                            <button type="button" onclick="resetAdminEventForm()" class="text-[11px] font-semibold text-slate-500 hover:text-slate-900">Clear</button>
                        </div>
                        <div>
                            <label class="font-medium">Package *</label>
                            <select id="ev-package-id" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></select>
                        </div>
                        <div>
                            <label class="font-medium">Event Title *</label>
                            <input id="ev-title" type="text" required placeholder="e.g. Sajek Winter Cloud Batch 02" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="font-medium">Starts At *</label>
                                <input id="ev-starts-at" type="datetime-local" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="font-medium">Ends At</label>
                                <input id="ev-ends-at" type="datetime-local" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="font-medium">Total Seats *</label>
                                <input id="ev-seats" type="number" min="1" value="20" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="font-medium">Price (৳)</label>
                                <input id="ev-price" type="number" min="0" step="1" placeholder="Auto from pkg" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="font-medium">Status</label>
                                <select id="ev-status" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                    <option value="upcoming">Upcoming</option>
                                    <option value="ongoing">Ongoing</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="font-medium">Meeting Point</label>
                            <input id="ev-meeting" type="text" placeholder="e.g. Arambagh AC Counter, Dhaka" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label class="font-medium">Cover Image URL</label>
                                <span class="text-[10px] font-medium text-emerald-700">1200×675 px · 16:9</span>
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                <input id="ev-cover" type="hidden">
                                <input id="ev-cover-display" type="text" readonly placeholder="No image selected (defaults to package image)" class="min-w-0 flex-1 cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700">
                                <button id="ev-cover-gallery-btn" type="button" onclick="openMediaTray({ targetId: 'ev-cover', type: 'image' })" class="shrink-0 rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Gallery</button>
                                <label class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-2.5 py-2 text-[11px] font-semibold text-emerald-900">
                                    <input id="ev-same-as-pkg-cb" type="checkbox" onchange="toggleSameAsPkgForEvent(this.checked)" class="h-3.5 w-3.5 accent-emerald-600">
                                    <span>Same as Package Image</span>
                                </label>
                            </div>
                            <div id="ev-cover-preview" class="mt-2 hidden"></div>
                        </div>
                        <div>
                            <label class="font-medium">Event Description</label>
                            <textarea id="ev-desc" rows="3" class="rich-editor mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea>
                        </div>
                        <label class="flex items-center gap-2 font-medium"><input id="ev-active" type="checkbox" checked class="accent-emerald-600"> Active on Frontend</label>
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">Save Tour Event</button>
                    </form>

                    <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-7">
                        <h3 data-i18n="ev_adm_title" class="text-sm font-bold text-slate-900">Tour Events Manager</h3>
                        <p data-i18n="ev_adm_sub" class="text-xs text-slate-500">Create, edit, or delete scheduled tour events from existing packages and monitor bookings &amp; cancellations.</p>
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full min-w-[640px] text-left text-xs">
                                <thead class="border-b border-stone-200 bg-stone-50 text-[11px] font-semibold uppercase text-slate-500">
                                    <tr>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_event">Event &amp; Package</th>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_datetime">Date &amp; Time</th>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_booked">Booked</th>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_cancelled">Cancelled</th>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_seats">Seats Left</th>
                                        <th class="px-3 py-2.5" data-i18n="ev_adm_col_actions">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-events-tbody" class="divide-y divide-stone-100"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3B2: PRIORITY PRE-BOOKINGS --}}
            <div id="tab-prebookings" class="admin-tab hidden space-y-6">
                <div class="rounded-2xl bg-white p-5 shadow-xs">
                    <div>
                        <h3 data-i18n="pb_adm_title" class="text-sm font-bold text-slate-900">Priority Pre-Bookings List</h3>
                        <p data-i18n="pb_adm_sub" class="text-xs text-slate-500">Tourists who reserved priority interest for packages without an active event yet.</p>
                    </div>
                    <div id="admin-prebookings-list" class="mt-4 space-y-2.5 text-xs"></div>
                </div>
            </div>

            {{-- TAB 3C: CANCELLED TOURS & REFUND CALCULATOR --}}
            <div id="tab-cancelled" class="admin-tab hidden space-y-6">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="can_total_count" class="text-[11px] font-semibold uppercase text-slate-400">Cancelled Bookings</p><p id="can-kpi-count" class="mt-1 text-2xl font-bold text-slate-900">0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="can_total_paid" class="text-[11px] font-semibold uppercase text-slate-400">Total Paid</p><p id="can-kpi-paid" class="mt-1 text-2xl font-bold text-emerald-700">৳0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="can_total_refunded" class="text-[11px] font-semibold uppercase text-slate-400">Total Refunded</p><p id="can-kpi-refunded" class="mt-1 text-2xl font-bold text-rose-600">৳0</p></div>
                    <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="can_net_retained" class="text-[11px] font-semibold uppercase text-slate-400">Net Retained</p><p id="can-kpi-net" class="mt-1 text-2xl font-bold text-sky-700">৳0</p></div>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-xs">
                    <div>
                        <h3 data-i18n="can_title" class="text-sm font-bold text-slate-900">Cancelled Tours &amp; Refund Calculator</h3>
                        <p data-i18n="can_sub" class="text-xs text-slate-500">Calculate percentage-based refunds for cancelled paid bookings and track retained revenue.</p>
                    </div>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[820px] text-left text-xs">
                            <thead class="border-b border-stone-200 bg-stone-50 text-[11px] font-semibold uppercase text-slate-500">
                                <tr>
                                    <th class="px-3 py-2.5" data-i18n="can_col_booking">Booking &amp; Package</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_traveler">Traveler</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_paid">Paid Amount</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_percent">Refund %</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_refund">Refund Amount</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_net">Retained</th>
                                    <th class="px-3 py-2.5" data-i18n="can_col_action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="admin-cancelled-tbody" class="divide-y divide-stone-100"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 4: TOURIST LIST --}}
            <div id="tab-tourists" class="admin-tab hidden rounded-2xl bg-white p-5 shadow-xs">
                <h3 data-i18n="adm_h_tourists" class="text-sm font-bold text-slate-900">Registered Tourists</h3>
                <div id="admin-tourists-list" class="mt-4 space-y-2 text-xs"></div>
            </div>

            {{-- TAB 5: TOURIST WISHLISTS --}}
            <div id="tab-wishlists" class="admin-tab hidden rounded-2xl bg-white p-5 shadow-xs">
                <h3 data-i18n="adm_h_wishlists" class="text-sm font-bold text-slate-900">Tourist Wishlists</h3>
                <div id="admin-wishlists-list" class="mt-4 space-y-2 text-xs"></div>
            </div>

            {{-- TAB 6: SUBSCRIBED USERS --}}
            <div id="tab-subscribers" class="admin-tab hidden rounded-2xl bg-white p-5 shadow-xs">
                <h3 data-i18n="adm_h_subscribers" class="text-sm font-bold text-slate-900">Newsletter Subscribed Users</h3>
                <div id="admin-subscribers-list" class="mt-4 space-y-2 text-xs"></div>
            </div>

            {{-- TAB 7: REVIEWS & RATINGS (MANUAL ADD & EDIT) --}}
            <div id="tab-reviews" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-4">
                    <div class="flex items-center justify-between">
                        <h3 data-i18n="adm_h_rev_form" class="text-sm font-bold text-slate-900">Add / Edit Manual Review</h3>
                        <button type="button" data-i18n="btn_reset" onclick="resetReviewForm()" class="text-xs text-slate-500">Reset</button>
                    </div>
                    <form id="admin-review-form" class="mt-4 space-y-3 text-xs">
                        <input type="hidden" id="arev-id">
                        <div><label data-i18n="tbl_package" class="font-medium">Package</label><select id="arev-pkg" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></select></div>
                        <div><label data-i18n="lbl_tourist_name" class="font-medium">Tourist Name</label><input id="arev-name" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label data-i18n="lbl_rating" class="font-medium">Rating (1-5)</label><input id="arev-rating" type="number" min="1" max="5" value="5" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_highlight_tag" class="font-medium">Highlight Tag</label><input id="arev-tag" type="text" placeholder="Sunrise View" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_tourist_avatar" class="font-medium">Tourist Avatar URL</label>
                                <span class="text-[10px] font-medium text-emerald-700">200×200 px · 1:1</span>
                            </div>
                            <div class="mt-1 flex gap-2">
                                <input id="arev-avatar" type="hidden">
                                <input id="arev-avatar-display" type="text" readonly placeholder="No image selected" class="w-full cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700">
                                <button type="button" onclick="openMediaTray({ targetId: 'arev-avatar', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                            </div>
                            <div id="arev-avatar-preview" class="mt-2 hidden"></div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label data-i18n="lbl_trip_photo" class="font-medium">Trip Photo</label>
                                <span class="text-[10px] font-medium text-emerald-700">900×600 px · 3:2</span>
                            </div>
                            <div class="mt-1 flex gap-2">
                                <input id="arev-photo" type="hidden">
                                <input id="arev-photo-display" type="text" readonly placeholder="No image selected" class="w-full cursor-default rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-slate-700">
                                <button type="button" onclick="openMediaTray({ targetId: 'arev-photo', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                            </div>
                            <div id="arev-photo-preview" class="mt-2 hidden"></div>
                        </div>
                        <div><label data-i18n="lbl_comment" class="font-medium">Comment</label><textarea id="arev-comment" rows="3" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <label class="flex items-center gap-2"><input id="arev-featured" type="checkbox" checked> <span data-i18n="lbl_show_slider">Show in Frontend Slider</span></label>
                        <button type="submit" data-i18n="btn_save_review" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white hover:bg-emerald-700">Save Review</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-8">
                    <h3 data-i18n="adm_h_all_rev" class="text-sm font-bold text-slate-900">All Reviews &amp; Ratings</h3>
                    <div id="admin-reviews-list" class="mt-4 space-y-3 text-xs"></div>
                </div>
            </div>

            {{-- TAB 8: LIMITED-TIME OFFERS --}}
            <div id="tab-offers" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-4">
                    <h3 data-i18n="adm_h_offer_form" class="text-sm font-bold text-slate-900">Create Limited-Time Offer</h3>
                    <form id="admin-offer-form" class="mt-4 space-y-3 text-xs">
                        <div><label data-i18n="lbl_select_pkg" class="font-medium">Select Package</label><select id="aoff-pkg" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></select></div>
                        <div><label data-i18n="lbl_offer_title" class="font-medium">Offer Title</label><input id="aoff-title" type="text" required placeholder="Winter Flash Deal" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label data-i18n="lbl_discount_pct" class="font-medium">Discount (%)</label><input id="aoff-discount" type="number" min="1" max="90" value="20" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_badge_text" class="font-medium">Badge Text</label><input id="aoff-badge" type="text" placeholder="20% OFF · Flash" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div><label data-i18n="lbl_ends_at" class="font-medium">Ends At</label><input id="aoff-ends" type="datetime-local" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <button type="submit" data-i18n="btn_launch_offer" class="w-full rounded-xl bg-rose-600 py-2.5 font-semibold text-white hover:bg-rose-700">Launch Limited Offer</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-8">
                    <h3 data-i18n="adm_h_all_offers" class="text-sm font-bold text-slate-900">Active &amp; Scheduled Offers</h3>
                    <div id="admin-offers-list" class="mt-4 space-y-3 text-xs"></div>
                </div>
            </div>

            {{-- TAB 9: COUPON MANAGEMENT (EXISTING PROMOS) --}}
            <div id="tab-promos" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-4">
                    <div class="flex items-center justify-between">
                        <h3 id="promo-form-title" data-i18n="adm_h_promo_form" class="text-sm font-bold text-slate-900">Create Coupon / Promo</h3>
                        <button id="promo-cancel-edit" type="button" onclick="resetPromoForm()" class="hidden text-xs text-slate-500">Cancel</button>
                    </div>
                    <form id="promo-form" class="mt-4 space-y-3 text-xs">
                        <input type="hidden" id="promo-edit-id">
                        <div><label data-i18n="lbl_promo_code" class="font-medium">Promo Code</label><input id="promo-code" type="text" required placeholder="EID500" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 uppercase"></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label data-i18n="lbl_type" class="font-medium">Type</label><select id="promo-type" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"><option value="percent">Percent (%)</option><option value="fixed_bdt">Fixed (৳)</option></select></div>
                            <div><label data-i18n="lbl_value" class="font-medium">Value</label><input id="promo-value" type="number" step="0.01" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div><label data-i18n="lbl_expiry" class="font-medium">Expiry Date</label><input id="promo-expires" type="date" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_pkg_opt" class="font-medium">Package (Optional)</label><select id="promo-package" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"><option value="">All Packages</option></select></div>
                        <div><label data-i18n="lbl_user_opt" class="font-medium">Target User (Optional)</label><select id="promo-user" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"><option value="">All Users</option></select></div>
                        <label class="flex items-center gap-2"><input id="promo-active" type="checkbox" checked> <span data-i18n="lbl_active_now">Active immediately</span></label>
                        <p id="promo-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>
                        <button id="promo-submit-btn" type="submit" data-i18n="btn_create_promo" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white">Create Promo</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-8">
                    <h3 class="text-sm font-bold text-slate-900"><span data-i18n="adm_h_all_promos">All Coupons &amp; Promos</span> (<span id="promo-count-badge">0</span>)</h3>
                    <div id="admin-promos-list" class="mt-4 space-y-2 text-xs"></div>
                </div>
            </div>

            {{-- TAB 10: EXPENSE CALCULATION --}}
            <div id="tab-expenses" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-4">
                    <h3 data-i18n="adm_h_exp_form" class="text-sm font-bold text-slate-900">Record Tour Expense</h3>
                    <form id="admin-expense-form" class="mt-4 space-y-3 text-xs">
                        <div><label data-i18n="lbl_title" class="font-medium">Title</label><input id="aexp-title" type="text" required placeholder="Chander Gari Charter" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label data-i18n="lbl_category" class="font-medium">Category</label>
                                <select id="aexp-cat" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                    <option value="transport">Transport</option>
                                    <option value="hotel">Hotel</option>
                                    <option value="guide">Guide</option>
                                    <option value="food">Food</option>
                                    <option value="marketing">Marketing</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div><label data-i18n="lbl_amount" class="font-medium">Amount (৳)</label><input id="aexp-amount" type="number" min="0" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                        <div><label data-i18n="lbl_date" class="font-medium">Date</label><input id="aexp-date" type="date" value="{{ date('Y-m-d') }}" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_pkg_opt" class="font-medium">Package (Optional)</label><select id="aexp-pkg" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"><option value="">General</option></select></div>
                        <button type="submit" data-i18n="btn_add_expense" class="w-full rounded-xl bg-slate-900 py-2.5 font-semibold text-white hover:bg-emerald-700">Add Expense</button>
                    </form>
                </div>
                <div class="space-y-4 lg:col-span-8">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_revenue" class="text-[11px] text-slate-500">Revenue</p><p id="exp-rev" class="text-xl font-bold text-emerald-700">৳0</p></div>
                        <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_expenses" class="text-[11px] text-slate-500">Expenses</p><p id="exp-total" class="text-xl font-bold text-rose-600">৳0</p></div>
                        <div class="rounded-2xl bg-white p-4 shadow-xs"><p data-i18n="adm_kpi_profit" class="text-[11px] text-slate-500">Net Profit</p><p id="exp-profit" class="text-xl font-bold text-slate-900">৳0</p></div>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-xs">
                        <h3 data-i18n="adm_h_exp_ledger" class="text-sm font-bold text-slate-900">Expense Ledger</h3>
                        <div id="admin-expenses-list" class="mt-3 space-y-2 text-xs"></div>
                    </div>
                </div>
            </div>

            {{-- TAB 11: NOTICE GENERATION --}}
            <div id="tab-notices" class="admin-tab hidden grid gap-6 lg:grid-cols-12">
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-4">
                    <h3 data-i18n="adm_h_notice_form" class="text-sm font-bold text-slate-900">Generate Dashboard Notice</h3>
                    <form id="admin-notice-form" class="mt-4 space-y-3 text-xs">
                        <div><label data-i18n="lbl_notice_title" class="font-medium">Notice Title</label><input id="anot-title" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_type" class="font-medium">Type</label><select id="anot-type" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"><option value="info">Info</option><option value="promo">Promo</option><option value="alert">Alert</option></select></div>
                        <div><label data-i18n="lbl_message" class="font-medium">Message</label><textarea id="anot-msg" rows="3" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <button type="submit" data-i18n="btn_publish_notice" class="w-full rounded-xl bg-emerald-600 py-2.5 font-semibold text-white">Publish Notice</button>
                    </form>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-xs lg:col-span-8">
                    <h3 data-i18n="adm_h_pub_notices" class="text-sm font-bold text-slate-900">Published Notices</h3>
                    <div id="admin-notices-list" class="mt-4 space-y-2 text-xs"></div>
                </div>
            </div>

            {{-- TAB 12: CONTACT INQUIRIES --}}
            <div id="tab-inquiries" class="admin-tab hidden rounded-2xl bg-white p-5 shadow-xs">
                <h3 data-i18n="adm_h_inquiries" class="text-sm font-bold text-slate-900">Contact &amp; Custom Tour Inquiries</h3>
                <div id="admin-inquiries-list" class="mt-4 space-y-3 text-xs"></div>
            </div>

            {{-- TAB 13: ACTIVITY & HISTORY --}}
            <div id="tab-activity" class="admin-tab hidden rounded-2xl bg-white p-5 shadow-xs">
                <h3 data-i18n="adm_h_activity" class="text-sm font-bold text-slate-900">User Activity Tracking</h3>
                <div id="admin-activity-list" class="mt-4 space-y-2 text-xs"></div>
            </div>

            {{-- TAB 14: FRONT BANNER & AIRPLANE ANIMATION --}}
            <div id="tab-appearance" class="admin-tab hidden rounded-2xl bg-white p-6 shadow-xs">
                <form id="admin-appearance-form" class="grid gap-8 lg:grid-cols-2">
                    <div class="space-y-3 text-xs">
                        <h3 data-i18n="adm_h_banner" class="text-base font-bold text-slate-900">Front Panel Banner</h3>
                        <label class="flex items-center gap-2"><input id="set-banner-enabled" type="checkbox"> <span data-i18n="lbl_show_banner">Show Hero Banner on Frontend</span></label>
                        <div><label data-i18n="lbl_banner_badge" class="font-medium">Banner Badge</label><input id="set-banner-badge" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_banner_title" class="font-medium">Banner Headline</label><input id="set-banner-title" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_banner_subtitle" class="font-medium">Banner Subtitle</label><textarea id="set-banner-subtitle" rows="2" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label data-i18n="lbl_banner_img" class="font-semibold text-slate-800">Banner Image (Select from Gallery or URL)</label>
                                <span class="text-[10px] font-medium text-emerald-700">1400×600 px · JPG/PNG/WEBP · Max 4MB</span>
                            </div>
                            <div class="flex gap-2">
                                <input id="set-banner-img" type="hidden">
                                <input id="set-banner-img-display" type="text" readonly placeholder="No banner image selected" class="w-full cursor-default rounded-xl border border-stone-200 bg-white px-3 py-2 text-slate-700">
                                <button type="button" onclick="openMediaTray({ targetId: 'set-banner-img', previewId: 'set-banner-preview', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Select from Gallery</button>
                            </div>
                            <img id="set-banner-preview" src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80" alt="Banner preview" class="h-24 w-full rounded-xl border border-stone-200 object-cover">
                            <p class="text-[11px] text-slate-500">Recommended: <strong>1400×600 px</strong> (16:7 landscape), Format: <strong>JPG / PNG / WEBP</strong>. Upload new images via Media Gallery.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label data-i18n="lbl_cta_text" class="font-medium">CTA Button Text</label><input id="set-banner-cta-text" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                            <div><label data-i18n="lbl_cta_link" class="font-medium">CTA Link</label><input id="set-banner-cta-url" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <h3 data-i18n="adm_h_airplane" class="text-base font-bold text-slate-900">✈️ Flying Vehicle Animation (PC / Desktop)</h3>
                        <label class="flex items-center gap-2"><input id="set-plane-enabled" type="checkbox"> <span data-i18n="lbl_enable_plane">Enable Flying Vehicle Around Page</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="font-medium">Vehicle Type (2D)</label>
                                <select id="set-plane-vehicle" onchange="updatePlanePreview()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                    <option value="jet">Classic Jet Airplane</option>
                                    <option value="airliner">Commercial Airliner</option>
                                    <option value="ship">Big Ship (Titanic)</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-medium">Number of Vehicles (1–6)</label>
                                <input id="set-plane-count" type="number" min="1" max="6" value="1" oninput="updatePlanePreview()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <div class="flex items-center justify-between">
                                    <label data-i18n="lbl_flight_speed" class="font-medium">Flight Speed</label>
                                    <span id="set-plane-speed-val" class="font-mono text-[11px] font-bold text-emerald-700">45 px/s</span>
                                </div>
                                <input id="set-plane-speed" type="range" min="20" max="220" step="5" value="45" oninput="document.getElementById('set-plane-speed-val').textContent = this.value + ' px/s'" class="mt-2 w-full accent-emerald-600">
                            </div>
                            <div>
                                <label data-i18n="lbl_plane_size" class="font-medium">Vehicle Size</label>
                                <select id="set-plane-size" onchange="updatePlanePreview()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                    <option value="sm">Small (24px)</option>
                                    <option value="md">Medium (34px)</option>
                                    <option value="lg">Large (46px)</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label data-i18n="lbl_flight_path" class="font-medium">Flight Path</label>
                                <select id="set-plane-path" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                    <option value="random">Random Roaming (All Over Page)</option>
                                    <option value="perimeter">Around Page Edges</option>
                                    <option value="figure8">Figure-8 Scenic</option>
                                    <option value="diagonal">Diagonal Cruise</option>
                                </select>
                            </div>
                            <div>
                                <label data-i18n="lbl_plane_color" class="font-medium">Body Color</label>
                                <input id="set-plane-color" type="color" value="#059669" oninput="updatePlanePreview()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1">
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="font-medium">Head &amp; Tail Color</label>
                                <input id="set-plane-accent-color" type="color" value="#0f172a" oninput="updatePlanePreview()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1">
                            </div>
                            <div>
                                <label class="font-medium">Second Color</label>
                                <input id="set-plane-wing-color" type="color" value="#f59e0b" oninput="updatePlanePreview()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1">
                            </div>
                            <div class="flex flex-col justify-end gap-1.5 pb-1">
                                <label class="flex items-center gap-2"><input id="set-plane-wing-dot" type="checkbox" onchange="updatePlanePreview()"> <span>Second Color</span></label>
                                <label class="flex items-center gap-2"><input id="set-plane-trail" type="checkbox"> <span data-i18n="lbl_show_smoke">Smoke</span></label>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-sky-200 bg-gradient-to-r from-sky-50 via-white to-emerald-50 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">2D Live Vehicle Preview</span>
                                <span id="plane-preview-meta" class="font-mono text-[11px] font-semibold text-emerald-700">Jet · 1x · 34px</span>
                            </div>
                            <div id="plane-2d-preview-stage" class="mt-3 flex min-h-[124px] flex-wrap items-center justify-center gap-5 rounded-xl border border-dashed border-sky-200 bg-white/85 p-5"></div>
                        </div>
                    </div>

                    <div class="lg:col-span-2 space-y-3 rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-base font-bold text-slate-900">📱 Mobile App Device — Flying Vehicle Configuration</h3>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800">Mobile App Only (Separate from PC)</span>
                        </div>
                        <p class="text-[11px] text-slate-500">Mobile app devices use only this configuration and ignore the PC flying vehicle configuration above.</p>
                        <label class="flex items-center gap-2"><input id="set-mobile-plane-enabled" type="checkbox"> <span>Enable Flying Vehicle on Mobile App Device</span></label>
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label class="font-medium">Vehicle Type (2D)</label>
                                <select id="set-mobile-plane-vehicle" onchange="updatePlanePreview('mobile-')" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2">
                                    <option value="jet">Classic Jet Airplane</option>
                                    <option value="airliner">Commercial Airliner</option>
                                    <option value="ship">Big Ship (Titanic)</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-medium">Number of Vehicles (1–6)</label>
                                <input id="set-mobile-plane-count" type="number" min="1" max="6" value="1" oninput="updatePlanePreview('mobile-')" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2">
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="font-medium">Flight Speed</label>
                                    <span id="set-mobile-plane-speed-val" class="font-mono text-[11px] font-bold text-emerald-700">45 px/s</span>
                                </div>
                                <input id="set-mobile-plane-speed" type="range" min="20" max="220" step="5" value="45" oninput="document.getElementById('set-mobile-plane-speed-val').textContent = this.value + ' px/s'" class="mt-2 w-full accent-emerald-600">
                            </div>
                            <div>
                                <label class="font-medium">Vehicle Size</label>
                                <select id="set-mobile-plane-size" onchange="updatePlanePreview('mobile-')" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2">
                                    <option value="sm">Small (24px)</option>
                                    <option value="md">Medium (34px)</option>
                                    <option value="lg">Large (46px)</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                            <div>
                                <label class="font-medium">Flight Path</label>
                                <select id="set-mobile-plane-path" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2">
                                    <option value="random">Random Roaming (All Over Page)</option>
                                    <option value="perimeter">Around Page Edges</option>
                                    <option value="figure8">Figure-8 Scenic</option>
                                    <option value="diagonal">Diagonal Cruise</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-medium">Body Color</label>
                                <input id="set-mobile-plane-color" type="color" value="#059669" oninput="updatePlanePreview('mobile-')" class="mt-1 h-9 w-full rounded-xl border border-stone-200 bg-white px-1 py-1">
                            </div>
                            <div>
                                <label class="font-medium">Head &amp; Tail Color</label>
                                <input id="set-mobile-plane-accent-color" type="color" value="#0f172a" oninput="updatePlanePreview('mobile-')" class="mt-1 h-9 w-full rounded-xl border border-stone-200 bg-white px-1 py-1">
                            </div>
                            <div>
                                <label class="font-medium">Second Color</label>
                                <input id="set-mobile-plane-wing-color" type="color" value="#f59e0b" oninput="updatePlanePreview('mobile-')" class="mt-1 h-9 w-full rounded-xl border border-stone-200 bg-white px-1 py-1">
                            </div>
                            <div class="flex flex-col justify-end gap-1.5 pb-1">
                                <label class="flex items-center gap-2"><input id="set-mobile-plane-wing-dot" type="checkbox" onchange="updatePlanePreview('mobile-')"> <span>Second Color</span></label>
                                <label class="flex items-center gap-2"><input id="set-mobile-plane-trail" type="checkbox"> <span>Smoke</span></label>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-sky-200 bg-gradient-to-r from-sky-50 via-white to-emerald-50 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Mobile 2D Live Vehicle Preview</span>
                                <span id="mobile-plane-preview-meta" class="font-mono text-[11px] font-semibold text-emerald-700">Jet · 1x · 34px</span>
                            </div>
                            <div id="mobile-plane-2d-preview-stage" class="mt-3 flex min-h-[110px] flex-wrap items-center justify-center gap-5 rounded-xl border border-dashed border-sky-200 bg-white/85 p-4"></div>
                        </div>
                    </div>

                    <div class="lg:col-span-2 rounded-2xl border border-stone-200 bg-stone-50 p-4 text-xs">
                        <h4 data-i18n="sec_vis_title" class="text-sm font-bold text-slate-900">Frontend Section Visibility</h4>
                        <p data-i18n="sec_vis_sub" class="mt-0.5 text-[11px] text-slate-500">Toggle switches to show or hide sections on the public homepage.</p>
                        <div class="mt-3 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_events" class="font-medium text-slate-700">Upcoming Tour Events</span><input id="sec-show-events" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_offers" class="font-medium text-slate-700">Limited Time Offers</span><input id="sec-show-offers" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_destinations" class="font-medium text-slate-700">Featured Destinations</span><input id="sec-show-destinations" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_packages" class="font-medium text-slate-700">Tour Packages</span><input id="sec-show-packages" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_reviews" class="font-medium text-slate-700">Tourist Reviews</span><input id="sec-show-reviews" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_newsletter" class="font-medium text-slate-700">Newsletter Section</span><input id="sec-show-newsletter" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_faq" class="font-medium text-slate-700">FAQ Section</span><input id="sec-show-faq" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                            <label class="flex items-center justify-between rounded-xl border border-stone-200 bg-white px-3 py-2"><span data-i18n="sec_vis_contact" class="font-medium text-slate-700">Contact Form Section</span><input id="sec-show-contact" type="checkbox" class="h-4 w-4 accent-emerald-600"></label>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <p id="appearance-feedback" class="mb-2 hidden text-xs font-semibold text-emerald-700"></p>
                        <button type="submit" data-i18n="btn_save_appearance" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">Save Banner &amp; Animation Settings</button>
                    </div>
                </form>
            </div>

            {{-- TAB 14B: MEDIA GALLERY (PHOTOS & VIDEOS) --}}
            <div id="tab-gallery" class="admin-tab hidden space-y-6">
                <div class="rounded-2xl bg-white p-5 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 data-i18n="gal_upload_title" class="text-sm font-bold text-slate-900">Upload Photos &amp; Videos to Gallery</h3>
                            <p class="text-xs text-slate-500">Supports JPG, PNG, WEBP, SVG, MP4, WEBM, MOV (Max 25 MB). Toggle visibility for Frontend Gallery.</p>
                        </div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                            <input id="gal-show-front" type="checkbox" checked> <span data-i18n="gal_show_front">Show on Frontend Gallery</span>
                        </label>
                    </div>
                    <div class="mt-4">
                        <input id="gal-upload-desc" type="text" placeholder="Optional caption / description for uploaded photos or videos..." class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-xs outline-none focus:border-emerald-500 focus:bg-white">
                    </div>
                    <div id="gal-dropzone" class="mt-3 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 p-6 text-center transition hover:border-emerald-500">
                        <p data-i18n="gal_drag_drop" class="text-xs font-semibold text-slate-700">Drag &amp; Drop Photos or Videos here</p>
                        <p data-i18n="gal_or_click" class="mt-1 text-[11px] text-slate-400">or click below to select files</p>
                        <input id="gal-file-input" type="file" multiple accept="image/*,video/mp4,video/webm,video/quicktime" class="mt-3 text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-emerald-600 file:px-4 py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-emerald-700">
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h3 data-i18n="gal_all_uploaded" class="text-sm font-bold text-slate-900">All Uploaded Images &amp; Videos</h3>
                        <span id="gal-count-badge" class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-slate-700">0</span>
                    </div>
                    <div id="admin-gallery-grid" class="mt-4 grid gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4"></div>
                </div>
            </div>

            {{-- TAB 15: SITE SETTINGS (ORGANIZED INTO SUB-TABS) --}}
            <div id="tab-settings" class="admin-tab hidden rounded-2xl bg-white p-6 shadow-xs">
                <div class="mb-5 flex flex-wrap items-center gap-2 border-b border-stone-200 pb-3 text-xs font-semibold">
                    <button type="button" data-settings-tab="general" onclick="switchSettingsSubtab('general')" class="settings-subtab-btn rounded-xl bg-slate-900 px-3.5 py-2 text-white hover:bg-slate-800 transition">🏢 General &amp; Branding</button>
                    <button type="button" data-settings-tab="frontend" onclick="switchSettingsSubtab('frontend')" class="settings-subtab-btn rounded-xl bg-stone-100 px-3.5 py-2 text-slate-700 hover:bg-stone-200 hover:text-slate-900 transition">🌐 Frontend Theme</button>
                    <button type="button" data-settings-tab="admin" onclick="switchSettingsSubtab('admin')" class="settings-subtab-btn rounded-xl bg-stone-100 px-3.5 py-2 text-slate-700 hover:bg-stone-200 hover:text-slate-900 transition">🛡️ Admin Theme</button>
                    <button type="button" data-settings-tab="policy" onclick="switchSettingsSubtab('policy')" class="settings-subtab-btn rounded-xl bg-stone-100 px-3.5 py-2 text-slate-700 hover:bg-stone-200 hover:text-slate-900 transition">📜 Policy &amp; Legal</button>
                    <button type="button" data-settings-tab="integrations" onclick="switchSettingsSubtab('integrations')" class="settings-subtab-btn rounded-xl bg-stone-100 px-3.5 py-2 text-slate-700 hover:bg-stone-200 hover:text-slate-900 transition">💳 Payment &amp; Google (.env)</button>
                </div>

                <form id="admin-site-form" class="space-y-5 text-xs">
                    {{-- SUB-TAB 1: GENERAL & BRANDING --}}
                    <div id="settings-panel-general" class="settings-subtab-panel grid gap-4 sm:grid-cols-2">
                        <div>
                            <label data-i18n="lbl_site_template" class="font-medium">Website Template / Theme</label>
                            <select id="set-template" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                <option value="emerald-editorial">Emerald Editorial (Luxury Nature)</option>
                                <option value="royal-sapphire">Royal Sapphire (Oceanic Classic)</option>
                                <option value="sunset-terracotta">Sunset Terracotta (Warm Resort)</option>
                                <option value="midnight-luxury">Midnight Luxury (Gold &amp; Slate)</option>
                            </select>
                        </div>
                        <div>
                            <label data-i18n="lbl_default_lang" class="font-medium">Default Language (Bangla / English)</label>
                            <select id="set-default-locale" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2">
                                <option value="en">English (EN)</option>
                                <option value="bn">বাংলা (BN)</option>
                            </select>
                        </div>
                        <div><label data-i18n="lbl_site_name" class="font-medium">Site Name</label><input id="set-site-name" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_currency" class="font-medium">Currency Symbol</label><input id="set-currency" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="sm:col-span-2 grid gap-4 lg:grid-cols-2">
                            <div class="grid gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-3 flex justify-center">
                                    <div class="relative inline-block">
                                        <img id="set-site-logo-preview" src="/images/default-avatar.svg" alt="Logo preview" class="h-14 w-14 rounded-xl border border-stone-200 bg-white object-contain">
                                        <button type="button" onclick="document.getElementById('set-site-logo').value='';document.getElementById('set-site-logo-display').value='';document.getElementById('set-site-logo-preview').src='/images/default-avatar.svg';" title="Remove logo" class="absolute -top-1.5 -right-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow hover:bg-rose-700">✕</button>
                                    </div>
                                </div>
                                <div class="sm:col-span-9">
                                    <div class="flex items-center justify-between gap-2">
                                        <label data-i18n="lbl_logo_opt_url" class="font-semibold text-slate-800">Site Logo</label>
                                        <span class="text-[10px] font-medium text-emerald-700">120×120 px or 200×60 px</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <input id="set-site-logo" type="hidden">
                                        <input id="set-site-logo-display" type="text" readonly placeholder="No logo selected" class="min-w-0 flex-1 cursor-default rounded-xl border border-stone-200 bg-white px-3 py-2 text-slate-700">
                                        <button type="button" onclick="openMediaTray({ targetId: 'set-site-logo', previewId: 'set-site-logo-preview', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                                    </div>
                                    <p class="mt-1.5 text-[10px] text-slate-500">Recommended: <strong>120×120 px</strong> (1:1) or <strong>200×60 px</strong>, PNG / SVG / WEBP.</p>
                                </div>
                            </div>

                            <div class="grid gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-3 flex justify-center">
                                    <div class="relative inline-block">
                                        <img id="set-site-favicon-preview" src="/images/default-favicon.svg" alt="Favicon preview" class="h-14 w-14 rounded-xl border border-stone-200 bg-white object-contain p-1.5">
                                        <button type="button" onclick="document.getElementById('set-site-favicon').value='';document.getElementById('set-site-favicon-display').value='';document.getElementById('set-site-favicon-preview').src='/images/default-favicon.svg';" title="Remove favicon" class="absolute -top-1.5 -right-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow hover:bg-rose-700">✕</button>
                                    </div>
                                </div>
                                <div class="sm:col-span-9">
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="font-semibold text-slate-800">Favicon Logo</label>
                                        <span class="text-[10px] font-medium text-emerald-700">32×32 px or 64×64 px</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        <input id="set-site-favicon" type="hidden">
                                        <input id="set-site-favicon-display" type="text" readonly placeholder="No favicon selected" class="min-w-0 flex-1 cursor-default rounded-xl border border-stone-200 bg-white px-3 py-2 text-slate-700">
                                        <button type="button" onclick="openMediaTray({ targetId: 'set-site-favicon', previewId: 'set-site-favicon-preview', type: 'image' })" class="shrink-0 rounded-xl bg-emerald-600 px-3 py-2 text-[11px] font-semibold text-white hover:bg-emerald-700">Gallery</button>
                                    </div>
                                    <p class="mt-1.5 text-[10px] text-slate-500">Recommended: <strong>32×32 px</strong> or <strong>64×64 px</strong> (1:1 square), PNG / ICO / SVG.</p>
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-2"><label data-i18n="lbl_site_tagline" class="font-medium">Site Tagline</label><input id="set-site-tagline" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_contact_email" class="font-medium">Contact Email</label><input id="set-contact-email" type="email" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_contact_phone" class="font-medium">Contact Phone</label><input id="set-contact-phone" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_whatsapp" class="font-medium">WhatsApp Number</label><input id="set-whatsapp" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div><label data-i18n="lbl_office_address" class="font-medium">Office Address</label><input id="set-address" type="text" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></div>
                        <div class="sm:col-span-2"><label data-i18n="lbl_footer_about" class="font-medium">Footer About Text</label><textarea id="set-footer-about" rows="2" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea></div>
                        <div class="sm:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-stone-200 bg-stone-50 p-4">
                            <div>
                                <p class="font-semibold text-slate-800">One-Click Demo Login Buttons</p>
                                <p class="text-[11px] text-slate-500">Show Demo User &amp; Demo Admin quick-login buttons on the login page. Turn off in production.</p>
                            </div>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2 font-semibold text-slate-800">
                                <input id="set-show-demo-login" type="checkbox" class="h-4 w-4 accent-emerald-600">
                                <span>Show on Login</span>
                            </label>
                        </div>

                        <div class="sm:col-span-2 rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-slate-800">📱 Mobile App (.apk) Upload</p>
                                    <p class="text-[11px] text-slate-500">Upload the Android APK file directly. Visitors on PC/Desktop can download it from the homepage sidebar.</p>
                                </div>
                                <span id="set-mobile-apk-badge" class="rounded-full bg-stone-200 px-2.5 py-0.5 text-[10px] font-semibold text-slate-700">No APK uploaded</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input id="set-mobile-apk-file" type="file" accept=".apk,application/vnd.android.package-archive" class="min-w-0 flex-1 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                <button type="button" id="btn-upload-mobile-apk" onclick="uploadMobileApkFile()" class="shrink-0 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Upload APK</button>
                                <a id="btn-download-mobile-apk" href="#" download class="hidden shrink-0 rounded-xl border border-emerald-300 bg-white px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">Download</a>
                                <button type="button" id="btn-remove-mobile-apk" onclick="removeMobileApkFile()" class="hidden shrink-0 rounded-xl border border-rose-200 bg-white px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Remove</button>
                            </div>
                        </div>
                    </div>

                    {{-- SUB-TAB 2: FRONTEND THEME --}}
                    <div id="settings-panel-frontend" class="settings-subtab-panel hidden">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-800">🌐 Frontend Theme &amp; Quick Presets (Real-Time Preview)</h4>
                                <div class="flex flex-wrap gap-1.5 text-[11px]">
                                    <button type="button" onclick="applyFrontPreset('#059669','#fafaf9','#ffffff','#1e293b')" class="rounded-lg border border-emerald-300 bg-white px-2.5 py-1 font-semibold text-emerald-800 hover:bg-emerald-50">Emerald Ivory</button>
                                    <button type="button" onclick="applyFrontPreset('#0284c7','#f8fafc','#ffffff','#0f172a')" class="rounded-lg border border-sky-300 bg-white px-2.5 py-1 font-semibold text-sky-800 hover:bg-sky-50">Oceanic Mist</button>
                                    <button type="button" onclick="applyFrontPreset('#c2410c','#fdf8f3','#fffcf9','#292524')" class="rounded-lg border border-orange-300 bg-white px-2.5 py-1 font-semibold text-orange-800 hover:bg-orange-50">Warm Sand</button>
                                    <button type="button" onclick="applyFrontPreset('#4f46e5','#f8fafc','#ffffff','#1e1b4b')" class="rounded-lg border border-indigo-300 bg-white px-2.5 py-1 font-semibold text-indigo-800 hover:bg-indigo-50">Royal Indigo</button>
                                </div>
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
                                <div><label data-i18n="lbl_primary_color" class="font-medium">Primary Color</label><input id="set-front-primary" type="color" value="#059669" oninput="previewFrontTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_page_bg" class="font-medium">Page Background</label><input id="set-front-bg" type="color" value="#fafaf9" oninput="previewFrontTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_header_color" class="font-medium">Header Color</label><input id="set-front-header" type="color" value="#ffffff" oninput="previewFrontTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_text_color" class="font-medium">Text Color</label><input id="set-front-text" type="color" value="#1e293b" oninput="previewFrontTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div>
                                    <label data-i18n="lbl_font_family" class="font-medium">Font Family</label>
                                    <select id="set-front-font" onchange="previewFrontTheme()" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2.5 py-2">
                                        <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
                                        <option value="Cormorant Garamond">Cormorant Garamond</option>
                                        <option value="Hind Siliguri">Hind Siliguri</option>
                                        <option value="Inter">Inter</option>
                                        <option value="Georgia">Georgia</option>
                                    </select>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between">
                                        <label data-i18n="lbl_font_size" class="font-medium">Font Size (px)</label>
                                        <span id="set-front-font-size-val" class="font-mono text-[11px] font-bold text-emerald-700">16 px</span>
                                    </div>
                                    <input id="set-front-font-size" type="range" min="12" max="22" step="1" value="16" oninput="previewFrontTheme()" class="mt-2.5 w-full accent-emerald-600">
                                </div>
                            </div>
                            <div id="front-live-preview" class="mt-3 overflow-hidden rounded-xl border border-stone-200 shadow-2xs transition-all">
                                <div id="flp-header" class="flex items-center justify-between border-b border-stone-200/70 px-4 py-2">
                                    <span class="font-bold">Frontend Live Preview</span>
                                    <span id="flp-btn" class="rounded-lg px-3 py-1 text-[11px] font-semibold text-white">Explore Tours</span>
                                </div>
                                <div id="flp-body" class="p-3">
                                    <p id="flp-text" style="font-size: 16px;">Previewing your frontend colors, font family, and text size in real time. Click <strong>Save Site Settings</strong> to apply permanently.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SUB-TAB 3: ADMIN THEME --}}
                    <div id="settings-panel-admin" class="settings-subtab-panel hidden">
                        <div class="rounded-2xl border border-slate-300 bg-slate-100 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">🛡️ Admin Panel Theme &amp; Quick Presets (Real-Time Preview)</h4>
                                <div class="flex flex-wrap gap-1.5 text-[11px]">
                                    <button type="button" onclick="applyAdminPreset('#020617','#cbd5e1','#f5f5f4','#ffffff','#0f172a')" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 font-semibold text-slate-900 hover:bg-slate-50">Obsidian</button>
                                    <button type="button" onclick="applyAdminPreset('#062c22','#d1fae5','#f6faf8','#ffffff','#0f172a')" class="rounded-lg border border-emerald-300 bg-white px-2.5 py-1 font-semibold text-emerald-900 hover:bg-emerald-50">Forest Slate</button>
                                    <button type="button" onclick="applyAdminPreset('#1e293b','#e2e8f0','#f1f5f9','#ffffff','#0f172a')" class="rounded-lg border border-sky-300 bg-white px-2.5 py-1 font-semibold text-sky-900 hover:bg-sky-50">Nordic Slate</button>
                                    <button type="button" onclick="applyAdminPreset('#ffffff','#1e293b','#f8fafc','#ffffff','#0f172a')" class="rounded-lg border border-stone-300 bg-white px-2.5 py-1 font-semibold text-stone-800 hover:bg-stone-50">Clean Daylight</button>
                                </div>
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-3 lg:grid-cols-7">
                                <div><label data-i18n="lbl_sidebar_bg" class="font-medium">Sidebar BG</label><input id="set-admin-sidebar" type="color" value="#ffffff" oninput="previewAdminTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_sidebar_text" class="font-medium">Sidebar Text</label><input id="set-admin-sidebar-text" type="color" value="#1e293b" oninput="previewAdminTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_workspace_bg" class="font-medium">Workspace BG</label><input id="set-admin-bg" type="color" value="#f8fafc" oninput="previewAdminTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_top_header_bg" class="font-medium">Top Header BG</label><input id="set-admin-header" type="color" value="#ffffff" oninput="previewAdminTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div><label data-i18n="lbl_text_color" class="font-medium">Text Color</label><input id="set-admin-text" type="color" value="#0f172a" oninput="previewAdminTheme()" class="mt-1 h-9 w-full rounded-xl border border-stone-200 px-1 py-1"></div>
                                <div>
                                    <label data-i18n="lbl_font_family" class="font-medium">Font Family</label>
                                    <select id="set-admin-font" onchange="previewAdminTheme()" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2.5 py-2">
                                        <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
                                        <option value="Inter">Inter</option>
                                        <option value="Hind Siliguri">Hind Siliguri</option>
                                        <option value="Cormorant Garamond">Cormorant Garamond</option>
                                        <option value="Georgia">Georgia</option>
                                    </select>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between">
                                        <label data-i18n="lbl_font_size" class="font-medium">Font Size (px)</label>
                                        <span id="set-admin-font-size-val" class="font-mono text-[11px] font-bold text-slate-800">17 px</span>
                                    </div>
                                    <input id="set-admin-font-size" type="range" min="12" max="20" step="1" value="17" oninput="previewAdminTheme()" class="mt-2.5 w-full accent-slate-800">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SUB-TAB 4: POLICY & LEGAL --}}
                    <div id="settings-panel-policy" class="settings-subtab-panel hidden space-y-4">
                        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h4 data-i18n="pol_title" class="text-xs font-bold uppercase tracking-wider text-amber-900">Paid Booking Cancellation &amp; Refund Policy Rules</h4>
                                    <p data-i18n="pol_sub" class="text-[11px] text-amber-800">Define how many days before departure a user is eligible for which refund percentage.</p>
                                </div>
                                <button type="button" onclick="syncPolicyToTerms()" data-i18n="pol_btn_sync" class="rounded-xl bg-amber-700 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-amber-800">Sync Policy to Terms &amp; Conditions</button>
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-5">
                                <div><label class="font-medium">Tier 1 Days (&ge;)</label><input id="set-cancel-t1-days" type="number" min="1" value="7" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2"></div>
                                <div><label class="font-medium">Tier 1 Refund %</label><input id="set-cancel-t1-pct" type="number" min="0" max="100" value="90" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2"></div>
                                <div><label class="font-medium">Tier 2 Days (&ge;)</label><input id="set-cancel-t2-days" type="number" min="1" value="3" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2"></div>
                                <div><label class="font-medium">Tier 2 Refund %</label><input id="set-cancel-t2-pct" type="number" min="0" max="100" value="50" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2"></div>
                                <div><label class="font-medium">Under Tier 2 %</label><input id="set-cancel-t3-pct" type="number" min="0" max="100" value="0" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2"></div>
                            </div>
                        </div>
                        <div>
                            <label data-i18n="lbl_privacy_policy" class="font-medium">Privacy Policy Content</label>
                            <textarea id="set-privacy-policy" rows="4" class="rich-editor mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea>
                        </div>
                        <div>
                            <label data-i18n="lbl_terms_conditions" class="font-medium">Terms &amp; Conditions Content</label>
                            <textarea id="set-terms-conditions" rows="4" class="rich-editor mt-1 w-full rounded-xl border border-stone-200 px-3 py-2"></textarea>
                        </div>
                    </div>

                    {{-- SUB-TAB 5: PAYMENT & GOOGLE INTEGRATIONS (.ENV) --}}
                    <div id="settings-panel-integrations" class="settings-subtab-panel hidden grid gap-5 lg:grid-cols-3">
                        <div class="rounded-2xl border border-sky-200 bg-sky-50/40 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-900">💳 SSLCommerz Gateway (.env)</h4>
                                    <p class="text-[11px] text-sky-700">Changes here update your <code class="font-mono">.env</code> file directly.</p>
                                </div>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-sky-200 bg-white px-3 py-1.5 font-semibold text-sky-900">
                                    <input id="set-ssl-sandbox" type="checkbox" class="h-4 w-4 accent-sky-600">
                                    <span>Sandbox (Test Mode)</span>
                                </label>
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">SSLCOMMERZ_STORE_ID</label>
                                <input id="set-ssl-store-id" type="text" placeholder="Your SSLCommerz Store ID" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">SSLCOMMERZ_STORE_PASSWORD</label>
                                <input id="set-ssl-store-password" type="password" autocomplete="new-password" placeholder="Your SSLCommerz Store Password" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                        </div>

                        <div class="rounded-2xl border border-pink-200 bg-pink-50/40 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-pink-900">📱 bKash Tokenized Gateway (.env)</h4>
                                    <p class="text-[11px] text-pink-700">Changes here update your <code class="font-mono">.env</code> file directly.</p>
                                </div>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-pink-200 bg-white px-3 py-1.5 font-semibold text-pink-900">
                                    <input id="set-bkash-sandbox" type="checkbox" class="h-4 w-4 accent-pink-600">
                                    <span>Sandbox (Test Mode)</span>
                                </label>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="font-medium text-slate-700">BKASH_USERNAME</label>
                                    <input id="set-bkash-username" type="text" placeholder="sandboxTokenizedUser02" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="font-medium text-slate-700">BKASH_PASSWORD</label>
                                    <input id="set-bkash-password" type="password" autocomplete="new-password" placeholder="bKash Merchant Password" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">BKASH_APP_KEY</label>
                                <input id="set-bkash-app-key" type="text" placeholder="bKash App Key" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">BKASH_APP_SECRET</label>
                                <input id="set-bkash-app-secret" type="password" autocomplete="new-password" placeholder="bKash App Secret" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                        </div>

                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 space-y-3">
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-900">🔐 Google Login — Tourists Only (.env)</h4>
                                <p class="text-[11px] text-emerald-700">Update Google OAuth Client ID, Secret &amp; Redirect URI in <code class="font-mono">.env</code>.</p>
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">GOOGLE_CLIENT_ID</label>
                                <input id="set-google-client-id" type="text" placeholder="...apps.googleusercontent.com" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">GOOGLE_CLIENT_SECRET</label>
                                <input id="set-google-client-secret" type="password" autocomplete="new-password" placeholder="GOCSPX-..." class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="font-medium text-slate-700">GOOGLE_REDIRECT_URI</label>
                                <input id="set-google-redirect-uri" type="text" placeholder="http://traveler.test/auth/google/callback" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 font-mono">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-stone-200 pt-4">
                        <p id="site-settings-feedback" class="mb-2 hidden text-xs font-semibold text-emerald-700"></p>
                        <button type="submit" data-i18n="btn_save_settings" class="rounded-xl bg-slate-900 px-6 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">Save Site Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Media Gallery Picker Tray Modal (2 Tabs + Right Sidebar with Copy URL & Delete) --}}
    <div id="media-tray-modal" class="fixed inset-0 z-[9995] hidden items-center justify-center bg-slate-950/60 p-3 backdrop-blur-xs sm:p-6" role="dialog" aria-modal="true">
        <div class="flex h-[86vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-2xl">
            {{-- Tray Header & 2 Tabs --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 px-5 py-3.5">
                <div class="flex items-center gap-4">
                    <h3 data-i18n="tray_title" class="text-base font-bold text-slate-900">Media Gallery Tray</h3>
                    <div class="inline-flex rounded-xl bg-stone-100 p-1 text-xs font-semibold">
                        <button id="tray-tab-select" type="button" data-i18n="tray_tab_select" onclick="switchTrayTab('select')" class="rounded-lg bg-white px-3 py-1.5 text-slate-900 shadow-2xs">Select Photo</button>
                        <button id="tray-tab-upload" type="button" data-i18n="tray_tab_upload" onclick="switchTrayTab('upload')" class="rounded-lg px-3 py-1.5 text-slate-500 hover:text-slate-900">Upload Photo (Drag &amp; Drop)</button>
                    </div>
                </div>
                <button type="button" onclick="closeMediaTray()" class="rounded-lg p-1.5 text-slate-400 hover:bg-stone-100 hover:text-slate-700">✕</button>
            </div>

            {{-- Tray Body: Left Content + Right Details Sidebar --}}
            <div class="flex min-h-0 flex-1 flex-col md:flex-row">
                <div class="min-h-0 flex-1 overflow-y-auto p-5">
                    {{-- Tab 1: Select Photo Grid --}}
                    <div id="tray-panel-select" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4"></div>

                    {{-- Tab 2: Upload Photo Drag & Drop --}}
                    <div id="tray-panel-upload" class="hidden h-full">
                        <div id="tray-dropzone" class="flex h-full min-h-[260px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 p-8 text-center transition hover:border-emerald-500">
                            <p data-i18n="tray_drag_title" class="text-sm font-bold text-slate-800">Drag &amp; Drop Photo or Video Here</p>
                            <p data-i18n="tray_drag_sub" class="mt-1 text-xs text-slate-500">Supports JPG, PNG, WEBP, SVG, MP4, WEBM</p>
                            <input id="tray-upload-input" type="file" multiple accept="image/*,video/mp4,video/webm,video/quicktime" class="mt-4 text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-emerald-600 file:px-4 py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-emerald-700">
                        </div>
                    </div>
                </div>

                {{-- Tray Right Sidebar (Details, Copy URL, Delete) --}}
                <aside id="tray-sidebar" class="w-full shrink-0 border-t border-stone-200 bg-stone-50 p-4 md:w-72 md:border-t-0 md:border-l">
                    <div id="tray-sidebar-empty" data-i18n="tray_empty_hint" class="flex h-full items-center justify-center text-center text-xs text-slate-400">
                        Select any photo or video to view details, copy URL, or delete.
                    </div>
                    <div id="tray-sidebar-details" class="hidden space-y-3 text-xs">
                        <p data-i18n="tray_details" class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Attachment Details</p>
                        <div id="tray-preview-box" class="overflow-hidden rounded-xl border border-stone-200 bg-white"></div>
                        <div>
                            <p id="tray-file-name" class="truncate font-bold text-slate-900"></p>
                            <p id="tray-file-meta" class="text-[11px] text-slate-500"></p>
                        </div>
                        <div>
                            <label data-i18n="tray_file_url" class="text-[10px] font-semibold uppercase text-slate-400">File URL</label>
                            <input id="tray-file-url" type="text" readonly class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-2.5 py-1.5 font-mono text-[11px] text-slate-700">
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button type="button" data-i18n="tray_copy_url" onclick="copyTraySelectedUrl()" class="rounded-xl bg-slate-900 py-2 font-semibold text-white hover:bg-emerald-700">Copy URL</button>
                            <button type="button" data-i18n="tray_delete" onclick="deleteTraySelected()" class="rounded-xl bg-rose-50 py-2 font-semibold text-rose-600 hover:bg-rose-100">Delete</button>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Tray Footer --}}
            <div class="flex items-center justify-between border-t border-stone-200 bg-stone-50 px-5 py-3">
                <span id="tray-selection-count" class="text-xs text-slate-500">0 selected</span>
                <div class="flex gap-2">
                    <button type="button" data-i18n="tray_cancel" onclick="closeMediaTray()" class="rounded-xl border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Cancel</button>
                    <button type="button" data-i18n="tray_choose_btn" onclick="confirmMediaTraySelection()" class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Choose Selected</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeAdminTab = 'overview';
        const TAB_TITLES = {
            overview: { en: ['Dashboard Summary & Reports', 'Revenue, expenses, net profit, completed tours, and live activity.'], bn: ['ড্যাশবোর্ড সামারি ও রিপোর্ট', 'আয়, খরচ, নিট লাভ, কমপ্লিটেড ট্যুর এবং লাইভ অ্যাক্টিভিটি।'] },
            destinations: { en: ['Featured Destinations', 'Edit destination details, full descriptions, and auto-slider gallery images.'], bn: ['ফিচার্ড ডেস্টিনেশন', 'ডেস্টিনেশনের বিস্তারিত ও অটো-স্লাইডার গ্যালারি ছবি ম্যানেজ করুন।'] },
            packages: { en: ['Packages & Places', 'Create, edit, or deactivate curated tour packages.'], bn: ['প্যাকেজ ও প্লেস', 'ট্যুর প্যাকেজ তৈরি, এডিট বা হাইড করুন।'] },
            bookings: { en: ['Bookings & Completed Tours', 'Manage booking statuses and view the Tour Completed Tourist List.'], bn: ['বুকিং ও কমপ্লিটেড ট্যুর', 'বুকিং স্ট্যাটাস আপডেট ও কমপ্লিটেড টুরিস্ট লিস্ট দেখুন।'] },
            events: { en: ['Tour Events Manager', 'Create, edit, or delete tour events from packages and track booked & cancelled counts.'], bn: ['ট্যুর ইভেন্টস ম্যানেজার', 'প্যাকেজ থেকে নতুন ট্যুর ইভেন্ট তৈরি, এডিট ও ডিলিট করুন এবং বুকিং ও ক্যান্সেলের হিসাব দেখুন।'] },
            prebookings: { en: ['Priority Pre-Bookings', 'Manage tourists who pre-booked upcoming batches.'], bn: ['প্রায়োরিটি প্রি-বুকিং তালিকা', 'আসন্ন ব্যাচের জন্যে প্রি-বুক করা টুরিস্টদের তালিকা।'] },
            cancelled: { en: ['Cancelled Tours & Refunds', 'Calculate percentage-based refunds for cancelled paid bookings.'], bn: ['ক্যান্সেল ও রিফান্ড হিসাব', 'ক্যান্সেল হওয়া ট্যুরের পার্সেন্টেজ অনুযায়ী রিফান্ড ও নিট হিসাব করুন।'] },
            tourists: { en: ['Registered Tourist List', 'All registered travelers with trip counts and spending.'], bn: ['টুরিস্ট লিস্ট', 'রেজিস্টার্ড ট্রাভেলারদের তালিকা, ইমেইল ও হোয়াটসঅ্যাপ।'] },
            wishlists: { en: ['Tourist Wishlists', 'Packages saved by travelers across the platform.'], bn: ['টুরিস্ট উইশলিস্ট', 'ইউজারদের সেভ করা উইশলিস্ট ও মেসেজিং।'] },
            subscribers: { en: ['Subscribed Users', 'Newsletter subscribers ready for seasonal campaigns.'], bn: ['সাবস্ক্রাইবড ইউজার', 'নিউজলেটার সাবস্ক্রাইবারদের তালিকা।'] },
            reviews: { en: ['Reviews & Ratings Manager', 'Manually add, edit, feature, or remove tourist reviews.'], bn: ['রিভিউ ও রেটিং ম্যানেজার', 'ম্যানুয়ালি রিভিউ যোগ, এডিট বা ফিচার করুন।'] },
            offers: { en: ['Limited-Time Offers', 'Launch countdown flash deals on selected packages.'], bn: ['লিমিটেড টাইম অফার', 'নির্দিষ্ট সময়ের জন্য ফ্ল্যাশ ডিল অফার চালু করুন।'] },
            promos: { en: ['Coupon & Promo Management', 'Create general or user-specific promo codes.'], bn: ['কুপন ও প্রোমো ম্যানেজমেন্ট', 'জেনারেল বা ইউজার-স্পেসিফিক প্রোমো কোড তৈরি করুন।'] },
            expenses: { en: ['Expense Calculation & Profit', 'Track operational expenses against booking revenue.'], bn: ['খরচ ও লাভ-ক্ষতির হিসাব', 'ট্যুর খরচ ও নিট লাভের হিসাব রাখুন।'] },
            notices: { en: ['Notice Generation', 'Publish announcements that appear on User Dashboard & Frontend.'], bn: ['নোটিশ জেনারেশন', 'ড্যাশবোর্ড ও সাইডবারে শো করার জন্য নোটিশ তৈরি করুন।'] },
            inquiries: { en: ['Contact & Custom Inquiries', 'Manage custom tour requests from the contact form.'], bn: ['কন্টাক্ট ও কাস্টম ইনকোয়ারি', 'কন্টাক্ট ফর্ম থেকে আসা মেসেজ ম্যানেজ করুন।'] },
            activity: { en: ['User Activity & History', 'Audit trail of logins, bookings, reviews, and admin changes.'], bn: ['অ্যাক্টিভিটি ও হিস্ট্রি', 'লগইন, বুকিং ও অ্যাডমিন কার্যক্রমের হিস্ট্রি।'] },
            appearance: { en: ['Front Banner & Flying Airplane', 'Customize the hero banner and flying airplane animation.'], bn: ['ফ্রন্ট ব্যানার ও প্লেন অ্যানিমেশন', 'হিরো ব্যানার আপলোড ও উড়ন্ত বিমানের গতি/পাথ সেট করুন।'] },
            gallery: { en: ['Media Gallery (Photos & Videos)', 'Upload, copy URLs, and manage photos & videos for the frontend gallery and forms.'], bn: ['মিডিয়া গ্যালারি (ছবি ও ভিডিও)', 'ছবি ও ভিডিও আপলোড, URL কপি এবং ফ্রন্টেন্ড গ্যালারি ম্যানেজ করুন।'] },
            settings: { en: ['Site Settings & Theme', 'Switch site template theme, colors, fonts, and site info.'], bn: ['সাইট সেটিংস ও থিম', 'লোগো, ভাষা, ফন্ট সাইজ এবং ফ্রন্ট/অ্যাডমিন থিম পরিবর্তন করুন।'] },
        };

        let cachedDestinations = [];
        let cachedPackages = [];
        let cachedPromos = [];

        const adminPagerState = {};
        function renderPagedList(key, items, perPage, containerId, emptyHtml, renderItemFn) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const list = Array.isArray(items) ? items : [];
            const pagerId = containerId + '-pager';
            let pager = document.getElementById(pagerId);
            if (!pager) {
                pager = document.createElement('div');
                pager.id = pagerId;
                pager.className = 'mt-4 flex flex-wrap items-center justify-between gap-2 text-xs';
                container.insertAdjacentElement('afterend', pager);
            }
            if (list.length === 0) {
                container.innerHTML = emptyHtml;
                pager.innerHTML = '';
                return;
            }
            const totalPages = Math.max(1, Math.ceil(list.length / perPage));
            const cur = Math.min(Math.max(1, adminPagerState[key] || 1), totalPages);
            adminPagerState[key] = cur;
            const slice = list.slice((cur - 1) * perPage, cur * perPage);
            container.innerHTML = slice.map(renderItemFn).join('');

            window._adminPagerGo = window._adminPagerGo || {};
            window._adminPagerGo[key] = (nextPage) => {
                adminPagerState[key] = nextPage;
                renderPagedList(key, list, perPage, containerId, emptyHtml, renderItemFn);
            };

            pager.innerHTML = totalPages <= 1 ? '' : `
                <span class="text-slate-500">Page ${cur} of ${totalPages} (${list.length} items)</span>
                <div class="flex gap-1.5">
                    <button type="button" onclick="window._adminPagerGo['${key}'](${cur - 1})" ${cur <= 1 ? 'disabled' : ''} class="rounded-lg border border-stone-200 bg-white px-2.5 py-1 font-semibold disabled:opacity-40">Prev</button>
                    <button type="button" onclick="window._adminPagerGo['${key}'](${cur + 1})" ${cur >= totalPages ? 'disabled' : ''} class="rounded-lg border border-stone-200 bg-white px-2.5 py-1 font-semibold disabled:opacity-40">Next</button>
                </div>
            `;
        }

        function esc(str) {
            return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function adminIcon(name) {
            const icons = {
                edit: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
                trash: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>',
                save: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
                mail: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
                whatsapp: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>',
                copy: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
                eye: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>',
                eyeOff: '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>',
            };
            return icons[name] || '';
        }

        function apiHeaders() {
            return {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + window.TravelerAuth.getToken(),
            };
        }

        function adminLogout() {
            window.TravelerAuth.clearSession();
            window.location.href = '/login';
        }

        function toggleAdminMobileDrawer(open) {
            const sb = document.getElementById('admin-sidebar');
            const bd = document.getElementById('admin-sidebar-backdrop');
            if (!sb) return;
            sb.classList.toggle('-translate-x-full', !open);
            bd?.classList.toggle('hidden', !open);
        }

        document.getElementById('admin-mobile-toggle')?.addEventListener('click', () => toggleAdminMobileDrawer(true));
        document.getElementById('admin-mobile-close')?.addEventListener('click', () => toggleAdminMobileDrawer(false));
        document.getElementById('admin-sidebar-backdrop')?.addEventListener('click', () => toggleAdminMobileDrawer(false));

        function updateAdminHeaderTitle(tab) {
            const lang = window.TravelerI18n?.getLang() === 'bn' ? 'bn' : 'en';
            const entry = TAB_TITLES[tab];
            const [title, sub] = (entry && entry[lang]) ? entry[lang] : ['Admin Console', ''];
            document.getElementById('admin-page-title').textContent = title;
            document.getElementById('admin-page-subtitle').textContent = sub;
        }

        function switchAdminTab(tab, pushHistory = true) {
            if (!document.getElementById('tab-' + tab)) tab = 'overview';
            if (activeAdminTab && activeAdminTab !== tab) {
                resetUnsavedAdminForms();
            }
            activeAdminTab = tab;
            localStorage.setItem('traveler_admin_active_tab', tab);
            try {
                const nextPath = tab === 'overview' ? '/admin' : '/admin/' + encodeURIComponent(tab);
                if (window.location.pathname !== nextPath || window.location.hash) {
                    window.history[pushHistory ? 'pushState' : 'replaceState']({ tab }, '', nextPath);
                }
            } catch {}

            document.querySelectorAll('.admin-tab').forEach((el) => el.classList.add('hidden'));
            document.getElementById('tab-' + tab)?.classList.remove('hidden');

            document.querySelectorAll('.admin-nav-btn').forEach((btn) => {
                const active = btn.dataset.tab === tab;
                btn.classList.toggle('bg-emerald-600', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('hover:bg-emerald-500/15', !active);
            });

            updateAdminHeaderTitle(tab);
            toggleAdminMobileDrawer(false);
        }

        function resetUnsavedAdminForms() {
            if (typeof resetDestForm === 'function') resetDestForm();
            if (typeof resetPkgForm === 'function') resetPkgForm();
            if (typeof resetAdminEventForm === 'function') resetAdminEventForm();
            if (typeof resetReviewForm === 'function') resetReviewForm();
            if (typeof resetPromoForm === 'function') resetPromoForm();
            document.getElementById('admin-offer-form')?.reset();
            document.getElementById('admin-notice-form')?.reset();
            document.getElementById('admin-expense-form')?.reset();
        }

        window.addEventListener('traveler:langchange', () => updateAdminHeaderTitle(activeAdminTab));

        window.addEventListener('popstate', () => {
            const pathMatch = window.location.pathname.match(/^\/admin\/([a-z0-9_-]+)$/i);
            switchAdminTab(pathMatch?.[1] || 'overview', false);
        });

        document.querySelectorAll('.admin-nav-btn').forEach((btn) => {
            btn.addEventListener('click', () => switchAdminTab(btn.dataset.tab));
        });

        async function loadOverview() {
            const res = await fetch('/api/admin/overview', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const d = json.data;
            document.getElementById('kpi-revenue').textContent = '৳' + Number(d.kpis.total_revenue).toLocaleString();
            document.getElementById('kpi-expenses').textContent = '৳' + Number(d.kpis.total_expenses).toLocaleString();
            document.getElementById('kpi-profit').textContent = '৳' + Number(d.kpis.net_profit).toLocaleString();
            document.getElementById('kpi-completed').textContent = d.kpis.completed_tours;
            document.getElementById('kpi-tourists').textContent = d.kpis.tourists_count;
            document.getElementById('kpi-subs').textContent = d.kpis.subscribers_count;
            document.getElementById('kpi-wishlists').textContent = d.kpis.wishlist_count;
            document.getElementById('kpi-offers').textContent = d.kpis.active_offers_count;
            document.getElementById('kpi-inquiries').textContent = d.kpis.open_inquiries_count;

            document.getElementById('overview-recent-bookings').innerHTML = (d.recent_bookings || []).map((b) => `
                <div class="flex items-center justify-between rounded-xl border border-stone-100 px-3 py-2">
                    <div><strong class="text-slate-900">${esc(b.traveler_name)}</strong> · ${esc(b.package?.title)}</div>
                    <span class="font-bold text-emerald-700">৳${Number(b.final_total).toLocaleString()} (${esc(b.status)})</span>
                </div>
            `).join('') || '<p class="text-slate-400">No bookings yet.</p>';

            document.getElementById('overview-recent-activity').innerHTML = (d.recent_activities || []).map((a) => `
                <div class="rounded-xl border border-stone-100 px-3 py-2">
                    <div class="flex justify-between"><strong class="text-slate-800">${esc(a.actor_name)}</strong><span class="text-slate-400">${esc(String(a.created_at).slice(0, 16).replace('T', ' '))}</span></div>
                    <p class="text-slate-600">${esc(a.details || a.action)}</p>
                </div>
            `).join('') || '<p class="text-slate-400">No activity recorded yet.</p>';
        }

        async function loadAdminDestinations() {
            const res = await fetch('/api/admin/destinations', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            cachedDestinations = json.data || [];
            renderPagedList('destinations', cachedDestinations, 8, 'admin-destinations-list', '<p class="text-slate-400">No destinations yet.</p>', (d) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div>
                        <p class="font-bold text-slate-900">${esc(d.name)} <span class="font-normal text-slate-500">(${esc(d.division || '')})</span></p>
                        <p class="text-slate-500">${d.is_featured ? '★ Featured' : 'Standard'} · ${d.packages_count || 0} packages · ${(d.gallery || []).length} slider images</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="editAdminDest(${d.id})" title="Edit Destination" aria-label="Edit Destination" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-stone-100 text-slate-700 transition hover:bg-stone-200">${adminIcon('edit')}</button>
                        <button type="button" onclick="deleteAdminDest(${d.id})" title="Delete Destination" aria-label="Delete Destination" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        function editAdminDest(id) {
            const d = cachedDestinations.find((x) => x.id === id);
            if (!d) return;
            document.getElementById('adest-id').value = d.id;
            document.getElementById('adest-name').value = d.name || '';
            document.getElementById('adest-division').value = d.division || '';
            document.getElementById('adest-country').value = d.country || 'Bangladesh';
            const destCb = document.getElementById('adest-same-as-pkg-cb');
            if (destCb) destCb.checked = false;
            setFieldsDisabledState(['adest-img', 'adest-img-gallery-btn', 'adest-gallery', 'adest-gallery-btn'], false);
            document.getElementById('adest-img').value = d.image_url || '';
            document.getElementById('adest-gallery').value = Array.isArray(d.gallery) ? d.gallery.join('\n') : '';
            updateSingleThumb('adest-img', 'adest-img-preview');
            updateGalleryThumbs('adest-gallery', 'adest-gallery-preview');
            document.getElementById('adest-summary').value = d.summary || '';
            document.getElementById('adest-full').value = d.full_description || '';
            document.getElementById('adest-featured').checked = Boolean(d.is_featured);
            window.syncRichEditors?.();
        }

        function resetDestForm() {
            document.getElementById('admin-dest-form').reset();
            document.getElementById('adest-id').value = '';
            document.getElementById('adest-img').value = '';
            document.getElementById('adest-gallery').value = '';
            const destCb = document.getElementById('adest-same-as-pkg-cb');
            if (destCb) destCb.checked = false;
            setFieldsDisabledState(['adest-img', 'adest-img-gallery-btn', 'adest-gallery', 'adest-gallery-btn'], false);
            updateSingleThumb('adest-img', 'adest-img-preview');
            updateGalleryThumbs('adest-gallery', 'adest-gallery-preview');
            window.syncRichEditors?.();
        }

        async function deleteAdminDest(id) {
            if (!(await window.TravelerConfirm('Delete Destination', 'Are you sure you want to delete this destination?'))) return;
            await adminSubmit('/api/admin/destinations/' + id, 'DELETE', {}, 'Destination deleted.');
            loadAdminDestinations();
            loadAdminPackages();
        }

        async function loadAdminPackages() {
            const res = await fetch('/api/admin/packages', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            cachedPackages = json.data.packages || [];
            const dests = json.data.destinations || [];

            document.getElementById('apkg-dest').innerHTML = dests.map((d) => `<option value="${d.id}">${esc(d.name)}</option>`).join('');
            const pkgOpts = cachedPackages.map((p) => `<option value="${p.id}">${esc(p.title)} (৳${Number(p.price_per_person).toLocaleString()})</option>`).join('');
            document.getElementById('arev-pkg').innerHTML = pkgOpts;
            document.getElementById('aoff-pkg').innerHTML = pkgOpts;
            document.getElementById('aexp-pkg').innerHTML = '<option value="">General</option>' + pkgOpts;
            const evPkgSelect = document.getElementById('ev-package-id');
            if (evPkgSelect) evPkgSelect.innerHTML = pkgOpts;

            renderPagedList('packages', cachedPackages, 8, 'admin-packages-list', '<p class="text-slate-400">No packages yet.</p>', (p) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div>
                        <p class="font-bold text-slate-900">${esc(p.title)} <span class="font-normal text-slate-500">(${p.duration_days}D · ★ ${Number(p.reviews_avg_rating || 5).toFixed(1)})</span></p>
                        <p class="text-slate-500">${esc(p.destination?.name)} · ৳${Number(p.price_per_person).toLocaleString()} · ${p.is_active ? 'Active' : 'Hidden'}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="editAdminPkg(${p.id})" title="Edit Package" aria-label="Edit Package" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-stone-100 text-slate-700 transition hover:bg-stone-200">${adminIcon('edit')}</button>
                        <button type="button" onclick="deleteAdminPkg(${p.id})" title="Delete Package" aria-label="Delete Package" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        function editAdminPkg(id) {
            const p = cachedPackages.find((x) => x.id === id);
            if (!p) return;
            document.getElementById('apkg-id').value = p.id;
            document.getElementById('apkg-dest').value = p.destination_id;
            document.getElementById('apkg-title').value = p.title;
            document.getElementById('apkg-days').value = p.duration_days;
            document.getElementById('apkg-price').value = p.price_per_person;
            document.getElementById('apkg-max').value = p.max_travelers;
            document.getElementById('apkg-location').value = p.location || '';
            document.getElementById('apkg-img').value = p.image_url || '';
            document.getElementById('apkg-gallery').value = Array.isArray(p.gallery) ? p.gallery.join('\n') : '';
            updateSingleThumb('apkg-img', 'apkg-img-preview');
            updateGalleryThumbs('apkg-gallery', 'apkg-gallery-preview');
            document.getElementById('apkg-short').value = p.short_description || '';
            document.getElementById('apkg-full').value = p.full_description || '';
            document.getElementById('apkg-active').checked = Boolean(p.is_active);
            window.syncRichEditors?.();
        }

        function resetPkgForm() {
            document.getElementById('admin-pkg-form').reset();
            document.getElementById('apkg-id').value = '';
            document.getElementById('apkg-img').value = '';
            document.getElementById('apkg-gallery').value = '';
            updateSingleThumb('apkg-img', 'apkg-img-preview');
            updateGalleryThumbs('apkg-gallery', 'apkg-gallery-preview');
            window.syncRichEditors?.();
        }

        async function deleteAdminPkg(id) {
            if (!(await window.TravelerConfirm('Delete Package', 'Are you sure you want to delete this tour package?'))) return;
            await adminSubmit('/api/admin/packages/' + id, 'DELETE', {}, 'Package deleted.');
            loadAdminPackages();
        }

        async function loadAdminBookings() {
            const status = document.getElementById('booking-status-filter').value;
            const res = await fetch('/api/admin/bookings' + (status ? '?status=' + status : ''), { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const rows = json.data || [];

            renderPagedList('bookings', rows, 8, 'admin-bookings-list', '<p class="text-slate-400">No bookings found.</p>', (b) => `
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-stone-200 p-3">
                    <div>
                        <span class="font-mono font-bold text-slate-900">${esc(b.booking_code || ('TRV-' + b.id))}</span> ·
                        <strong>${esc(b.traveler_name)}</strong> (${esc(b.traveler_phone || b.user?.email || '')})
                        <p class="text-slate-500">${esc(b.package?.title)} · ${esc(String(b.travel_date).slice(0,10))} · ৳${Number(b.final_total).toLocaleString()}</p>
                    </div>
                    <select onchange="updateBookingStatus(${b.id}, this.value)" class="rounded-lg border border-stone-200 px-2.5 py-1 text-xs font-semibold">
                        <option value="pending" ${b.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="confirmed" ${b.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                        <option value="completed" ${b.status === 'completed' ? 'selected' : ''}>Completed</option>
                        <option value="cancelled" ${b.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                    </select>
                </div>
            `);

            const completed = rows.filter((b) => b.status === 'completed');
            renderPagedList('completed', completed, 8, 'admin-completed-list', '<p class="text-emerald-700">No completed tours yet. Mark any booking as "Completed" above.</p>', (b) => `
                <div class="flex justify-between rounded-xl bg-white px-3 py-2 border border-emerald-200">
                    <span><strong>${esc(b.traveler_name)}</strong> — ${esc(b.package?.title)}</span>
                    <span class="font-semibold text-emerald-700">${esc(String(b.travel_date).slice(0,10))} · ৳${Number(b.final_total).toLocaleString()}</span>
                </div>
            `);
        }

        async function updateBookingStatus(id, status) {
            await fetch('/api/admin/bookings/' + id, { method: 'PATCH', headers: apiHeaders(), body: JSON.stringify({ status }) });
            loadAdminBookings();
            loadOverview();
        }

        function buildUserContactActions(user, contextText = '') {
            if (!user) return '';
            const emailLink = user.email
                ? `<a href="mailto:${encodeURIComponent(user.email)}?subject=${encodeURIComponent('Traveler Update')}&body=${encodeURIComponent(contextText)}" title="Send Email" aria-label="Send Email" class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-stone-200 bg-stone-50 text-slate-700 transition hover:bg-stone-100">${adminIcon('mail')}</a>`
                : '';
            const waDigits = String(user.whatsapp_number || '').replace(/[^0-9]/g, '');
            const waLink = waDigits
                ? `<a href="https://wa.me/${waDigits}?text=${encodeURIComponent(contextText || ('Hello ' + (user.name || '') + ','))}" target="_blank" rel="noopener" title="Message on WhatsApp" aria-label="Message on WhatsApp" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-600 text-white transition hover:bg-emerald-700">${adminIcon('whatsapp')}</a>`
                : '';
            return `<div class="flex items-center gap-1.5">${emailLink}${waLink}</div>`;
        }

        async function loadAdminTourists() {
            const res = await fetch('/api/admin/tourists', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('tourists', json.data || [], 10, 'admin-tourists-list', '<p class="text-slate-400">No tourists registered.</p>', (t) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div>
                        <p class="font-bold text-slate-900">${esc(t.name)} <span class="font-normal text-slate-500">(${esc(t.email)})</span></p>
                        <p class="text-slate-500">Phone: ${esc(t.phone || '—')} · WhatsApp: ${esc(t.whatsapp_number || 'Not set')} · Bookings: ${t.bookings_count} · Completed: ${t.completed_bookings_count} · Wishlists: ${t.wishlists_count}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-bold text-emerald-700">Spent: ৳${Number(t.total_spent || 0).toLocaleString()}</span>
                        ${buildUserContactActions(t, `Hello ${t.name}, greeting from Traveler!`)}
                    </div>
                </div>
            `);
        }

        async function loadAdminWishlists() {
            const res = await fetch('/api/admin/wishlists', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('wishlists', json.data || [], 10, 'admin-wishlists-list', '<p class="text-slate-400">No wishlist items yet.</p>', (w) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div>
                        <strong>${esc(w.user?.name)}</strong> (${esc(w.user?.email)}) saved <strong>${esc(w.package?.title)}</strong>
                        <p class="text-slate-500">৳${Number(w.package?.price_per_person || 0).toLocaleString()} · WhatsApp: ${esc(w.user?.whatsapp_number || 'Not set')}</p>
                    </div>
                    ${buildUserContactActions(w.user, `Hello ${w.user?.name || ''}, we noticed you saved "${w.package?.title || ''}" in your Traveler wishlist! Let us know if you'd like a special offer.`)}
                </div>
            `);
        }

        async function loadAdminSubscribers() {
            const res = await fetch('/api/admin/subscribers', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('subscribers', json.data || [], 12, 'admin-subscribers-list', '<p class="text-slate-400">No subscribers yet.</p>', (s) => `
                <div class="flex items-center justify-between rounded-xl border border-stone-200 p-3">
                    <div><strong>${esc(s.email)}</strong> ${s.name ? '· ' + esc(s.name) : ''}</div>
                    <button type="button" onclick="deleteSubscriber(${s.id})" title="Remove Subscriber" aria-label="Remove Subscriber" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                </div>
            `);
        }

        async function deleteSubscriber(id) {
            if (!(await window.TravelerConfirm('Remove Subscriber', 'Remove this user from the newsletter list?'))) return;
            await adminSubmit('/api/admin/subscribers/' + id, 'DELETE', {}, 'Subscriber removed.');
            loadAdminSubscribers();
        }

        let cachedReviews = [];
        async function loadAdminReviews() {
            const res = await fetch('/api/admin/reviews', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            cachedReviews = json.data || [];
            renderPagedList('reviews', cachedReviews, 8, 'admin-reviews-list', '<p class="text-slate-400">No reviews yet.</p>', (r) => `
                <div class="flex flex-wrap items-start justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div class="max-w-xl">
                        <p class="font-bold text-slate-900">${esc(r.reviewer_name)} · ★ ${r.rating}.0 <span class="text-emerald-700">${esc(r.highlight_tag || '')}</span></p>
                        <p class="text-slate-500">${esc(r.package?.title)} · ${r.is_featured ? 'Featured in Slider' : 'Hidden from Slider'}</p>
                        <p class="mt-1 text-slate-700">${esc(r.comment)}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="editAdminReview(${r.id})" title="Edit Review" aria-label="Edit Review" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-stone-100 text-slate-700 transition hover:bg-stone-200">${adminIcon('edit')}</button>
                        <button type="button" onclick="deleteAdminReview(${r.id})" title="Delete Review" aria-label="Delete Review" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        function editAdminReview(id) {
            const r = cachedReviews.find((x) => x.id === id);
            if (!r) return;
            document.getElementById('arev-id').value = r.id;
            document.getElementById('arev-pkg').value = r.package_id;
            document.getElementById('arev-name').value = r.reviewer_name || '';
            document.getElementById('arev-rating').value = r.rating;
            document.getElementById('arev-tag').value = r.highlight_tag || '';
            document.getElementById('arev-avatar').value = r.reviewer_avatar || '';
            document.getElementById('arev-photo').value = r.photo_url || '';
            updateSingleThumb('arev-avatar', 'arev-avatar-preview');
            updateSingleThumb('arev-photo', 'arev-photo-preview');
            document.getElementById('arev-comment').value = r.comment || '';
            document.getElementById('arev-featured').checked = Boolean(r.is_featured);
        }

        function resetReviewForm() {
            document.getElementById('admin-review-form').reset();
            document.getElementById('arev-id').value = '';
            document.getElementById('arev-avatar').value = '';
            document.getElementById('arev-photo').value = '';
            updateSingleThumb('arev-avatar', 'arev-avatar-preview');
            updateSingleThumb('arev-photo', 'arev-photo-preview');
        }

        async function deleteAdminReview(id) {
            if (!(await window.TravelerConfirm('Delete Review', 'Are you sure you want to delete this tourist review?'))) return;
            await adminSubmit('/api/admin/reviews/' + id, 'DELETE', {}, 'Review deleted.');
            loadAdminReviews();
        }

        async function loadAdminOffers() {
            const res = await fetch('/api/admin/offers', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('offers', json.data || [], 8, 'admin-offers-list', '<p class="text-slate-400">No limited offers created yet.</p>', (o) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                    <div>
                        <p class="font-bold text-slate-900">${esc(o.title)} <span class="rounded bg-rose-50 px-2 py-0.5 text-rose-700">${Number(o.discount_percent)}% OFF</span></p>
                        <p class="text-slate-500">${esc(o.package?.title)} · Ends: ${esc(String(o.ends_at).slice(0,16).replace('T', ' '))} · ${o.is_active ? 'Active' : 'Paused'}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="toggleOffer(${o.id}, ${o.is_active ? 'false' : 'true'})" class="rounded-lg bg-stone-100 px-2.5 py-1 font-semibold">${o.is_active ? 'Pause' : 'Activate'}</button>
                        <button type="button" onclick="deleteOffer(${o.id})" title="Delete Offer" aria-label="Delete Offer" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        async function toggleOffer(id, active) {
            await fetch('/api/admin/offers/' + id, { method: 'PATCH', headers: apiHeaders(), body: JSON.stringify({ is_active: active }) });
            loadAdminOffers();
        }

        async function deleteOffer(id) {
            if (!(await window.TravelerConfirm('Delete Limited Offer', 'Are you sure you want to delete this limited-time offer?'))) return;
            await adminSubmit('/api/admin/offers/' + id, 'DELETE', {}, 'Limited offer deleted.');
            loadAdminOffers();
            loadOverview();
        }

        async function loadPromoOptionsAndList() {
            const [optRes, listRes] = await Promise.all([
                fetch('/api/admin/promos/options', { headers: apiHeaders() }),
                fetch('/api/admin/promos', { headers: apiHeaders() }),
            ]);
            const optJson = await optRes.json();
            const listJson = await listRes.json();
            if (optJson.success) {
                document.getElementById('promo-package').innerHTML = '<option value="">All Packages</option>' + (optJson.data.packages || []).map((p) => `<option value="${p.id}">${esc(p.title)}</option>`).join('');
                document.getElementById('promo-user').innerHTML = '<option value="">All Users</option>' + (optJson.data.users || []).map((u) => `<option value="${u.id}">${esc(u.name)} (${esc(u.email)})</option>`).join('');
            }
            if (listJson.success) {
                cachedPromos = listJson.data || [];
                document.getElementById('promo-count-badge').textContent = cachedPromos.length;
                renderPagedList('promos', cachedPromos, 10, 'admin-promos-list', '<p class="text-slate-400">No promo codes yet.</p>', (p) => {
                    const val = p.discount_type === 'percent' ? `${Number(p.discount_value)}%` : `৳${Number(p.discount_value)}`;
                    return `
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-200 p-3">
                            <div>
                                <span class="font-mono font-bold text-slate-900">${esc(p.code)}</span> · <span class="font-semibold text-emerald-700">${val}</span>
                                <p class="text-slate-500">${p.target_user ? 'User: ' + esc(p.target_user.name) : 'Public'} · ${p.is_active ? 'Active' : 'Inactive'}</p>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" onclick="deletePromo(${p.id})" title="Delete Coupon" aria-label="Delete Coupon" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                            </div>
                        </div>
                    `;
                });
            }
        }

        async function deletePromo(id) {
            if (!(await window.TravelerConfirm('Delete Promo Code', 'Are you sure you want to delete this coupon/promo code?'))) return;
            await adminSubmit('/api/admin/promos/' + id, 'DELETE', {}, 'Promo code deleted.');
            loadPromoOptionsAndList();
        }

        async function loadAdminExpenses() {
            const res = await fetch('/api/admin/expenses', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const s = json.data.summary;
            document.getElementById('exp-rev').textContent = '৳' + Number(s.total_revenue).toLocaleString();
            document.getElementById('exp-total').textContent = '৳' + Number(s.total_expenses).toLocaleString();
            document.getElementById('exp-profit').textContent = '৳' + Number(s.net_profit).toLocaleString();
            renderPagedList('expenses', json.data.expenses || [], 10, 'admin-expenses-list', '<p class="text-slate-400">No expenses recorded yet.</p>', (e) => `
                <div class="flex items-center justify-between rounded-xl border border-stone-200 p-3">
                    <div>
                        <strong class="text-slate-900">${esc(e.title)}</strong> <span class="rounded bg-stone-100 px-2 py-0.5 uppercase text-[10px]">${esc(e.category)}</span>
                        <p class="text-slate-500">${esc(String(e.expense_date).slice(0,10))} ${e.package ? '· ' + esc(e.package.title) : ''}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-rose-600">৳${Number(e.amount).toLocaleString()}</span>
                        <button type="button" onclick="deleteExpense(${e.id})" title="Delete Expense" aria-label="Delete Expense" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        async function deleteExpense(id) {
            if (!(await window.TravelerConfirm('Delete Expense', 'Are you sure you want to remove this expense record?'))) return;
            await adminSubmit('/api/admin/expenses/' + id, 'DELETE', {}, 'Expense deleted.');
            loadAdminExpenses();
            loadOverview();
        }

        async function loadAdminNotices() {
            const res = await fetch('/api/admin/notices', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('notices', json.data || [], 8, 'admin-notices-list', '<p class="text-slate-400">No notices published yet.</p>', (n) => `
                <div class="flex items-start justify-between gap-3 rounded-xl border border-stone-200 p-3">
                    <div>
                        <p class="font-bold text-slate-900">${esc(n.title)} <span class="rounded bg-emerald-50 px-2 py-0.5 text-[10px] uppercase text-emerald-700">${esc(n.type)}</span></p>
                        <p class="mt-1 text-slate-600">${esc(n.message)}</p>
                    </div>
                    <button type="button" onclick="deleteNotice(${n.id})" title="Delete Notice" aria-label="Delete Notice" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                </div>
            `);
        }

        async function deleteNotice(id) {
            if (!(await window.TravelerConfirm('Delete Notice', 'Are you sure you want to delete this notice?'))) return;
            await adminSubmit('/api/admin/notices/' + id, 'DELETE', {}, 'Notice deleted.');
            loadAdminNotices();
        }

        async function loadAdminInquiries() {
            const res = await fetch('/api/admin/inquiries', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('inquiries', json.data || [], 8, 'admin-inquiries-list', '<p class="text-slate-400">No inquiries yet.</p>', (q) => `
                <div class="rounded-xl border border-stone-200 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div><strong>${esc(q.name)}</strong> (${esc(q.email)} · ${esc(q.phone || 'N/A')})</div>
                        <select onchange="updateInquiryStatus(${q.id}, this.value)" class="rounded-lg border border-stone-200 px-2 py-1 text-xs">
                            <option value="new" ${q.status === 'new' ? 'selected' : ''}>New</option>
                            <option value="replied" ${q.status === 'replied' ? 'selected' : ''}>Replied</option>
                            <option value="closed" ${q.status === 'closed' ? 'selected' : ''}>Closed</option>
                        </select>
                    </div>
                    <p class="mt-1 text-slate-500">Interest: ${esc(q.destination_interest || 'Any')} · Group: ${q.group_size} · Budget: ${esc(q.budget_range || '—')}</p>
                    <p class="mt-2 text-slate-800">${esc(q.message)}</p>
                </div>
            `);
        }

        async function updateInquiryStatus(id, status) {
            await fetch('/api/admin/inquiries/' + id, { method: 'PATCH', headers: apiHeaders(), body: JSON.stringify({ status }) });
        }

        async function loadAdminActivity() {
            const res = await fetch('/api/admin/activity-logs', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            renderPagedList('activity', json.data || [], 12, 'admin-activity-list', '<p class="text-slate-400">No user activities recorded yet.</p>', (a) => `
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-stone-100 px-3 py-2.5">
                    <div>
                        <strong class="text-slate-900">${esc(a.actor_name)}</strong>
                        ${a.user?.email ? `<span class="text-slate-400">(${esc(a.user.email)})</span>` : ''}
                        · <span class="rounded bg-emerald-50 px-2 py-0.5 font-mono text-[10px] font-semibold text-emerald-700">${esc(a.action)}</span>
                        <p class="mt-0.5 text-slate-600">${esc(a.details)}</p>
                    </div>
                    <span class="shrink-0 font-mono text-[11px] text-slate-400">${esc(String(a.created_at).slice(0,19).replace('T', ' '))}</span>
                </div>
            `);
        }

        function syncPolicyToTerms() {
            const t1d = document.getElementById('set-cancel-t1-days')?.value || '7';
            const t1p = document.getElementById('set-cancel-t1-pct')?.value || '90';
            const t2d = document.getElementById('set-cancel-t2-days')?.value || '3';
            const t2p = document.getElementById('set-cancel-t2-pct')?.value || '50';
            const t3p = document.getElementById('set-cancel-t3-pct')?.value || '0';
            const policyBlock = `<h3>Cancellations &amp; Refunds</h3><ul><li>Cancellations ${t1d}+ days before departure are eligible for up to ${t1p}% refund.</li><li>Cancellations ${t2d}–${Math.max(Number(t2d), Number(t1d) - 1)} days before departure are eligible for up to ${t2p}% refund.</li><li>Cancellations less than ${t2d} days before departure are eligible for ${t3p}% refund.</li></ul>`;

            const ta = document.getElementById('set-terms-conditions');
            let html = ta?.value || '';
            const regex = /<h3>Cancellations[\s\S]*?<\/ul>/i;
            if (regex.test(html)) {
                html = html.replace(regex, policyBlock);
            } else {
                html = html + policyBlock;
            }
            if (ta) ta.value = html;
            window.syncRichEditors?.();
            window.TravelerToast?.('Cancellation policy synced to Terms & Conditions! Click Save Site Settings to persist.', 'success');
        }

        let adminSettingsLoaded = false;

        async function loadAdminSettings() {
            const res = await fetch('/api/admin/settings', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            adminSettingsLoaded = true;
            const s = json.data;
            document.getElementById('set-banner-enabled').checked = s.banner_enabled === '1';
            document.getElementById('set-banner-badge').value = s.banner_badge || '';
            document.getElementById('set-banner-title').value = s.banner_title || '';
            document.getElementById('set-banner-subtitle').value = s.banner_subtitle || '';
            document.getElementById('set-banner-img').value = s.banner_image_url || '';
            syncImageNameDisplay('set-banner-img');
            if (s.banner_image_url) document.getElementById('set-banner-preview').src = s.banner_image_url;
            document.getElementById('set-banner-cta-text').value = s.banner_cta_text || '';
            document.getElementById('set-banner-cta-url').value = s.banner_cta_url || '';

            document.getElementById('set-plane-enabled').checked = s.airplane_enabled === '1';
            document.getElementById('set-plane-vehicle').value = s.airplane_vehicle || 'jet';
            document.getElementById('set-plane-count').value = Math.max(1, Math.min(6, Number(s.airplane_count) || 1));
            const speedNum = Number(s.airplane_speed) || (s.airplane_speed === 'fast' ? 165 : (s.airplane_speed === 'medium' ? 95 : 45));
            document.getElementById('set-plane-speed').value = speedNum;
            document.getElementById('set-plane-speed-val').textContent = speedNum + ' px/s';
            document.getElementById('set-plane-size').value = s.airplane_size || 'md';
            document.getElementById('set-plane-path').value = s.airplane_path || 'random';
            document.getElementById('set-plane-color').value = s.airplane_color || '#059669';
            document.getElementById('set-plane-accent-color').value = s.airplane_accent_color || '#0f172a';
            document.getElementById('set-plane-wing-dot').checked = (s.airplane_wing_dot_enabled ?? '1') === '1';
            document.getElementById('set-plane-wing-color').value = s.airplane_wing_dot_color || '#f59e0b';
            document.getElementById('set-plane-trail').checked = s.airplane_trail === '1';
            updatePlanePreview();

            document.getElementById('set-mobile-plane-enabled').checked = (s.mobile_airplane_enabled ?? '1') === '1';
            document.getElementById('set-mobile-plane-vehicle').value = s.mobile_airplane_vehicle || 'jet';
            document.getElementById('set-mobile-plane-count').value = Math.max(1, Math.min(6, Number(s.mobile_airplane_count) || 1));
            const mobileSpeedNum = Number(s.mobile_airplane_speed) || 45;
            document.getElementById('set-mobile-plane-speed').value = mobileSpeedNum;
            document.getElementById('set-mobile-plane-speed-val').textContent = mobileSpeedNum + ' px/s';
            document.getElementById('set-mobile-plane-size').value = s.mobile_airplane_size || 'md';
            document.getElementById('set-mobile-plane-path').value = s.mobile_airplane_path || 'random';
            document.getElementById('set-mobile-plane-color').value = s.mobile_airplane_color || '#059669';
            document.getElementById('set-mobile-plane-accent-color').value = s.mobile_airplane_accent_color || '#0f172a';
            document.getElementById('set-mobile-plane-wing-dot').checked = (s.mobile_airplane_wing_dot_enabled ?? '1') === '1';
            document.getElementById('set-mobile-plane-wing-color').value = s.mobile_airplane_wing_dot_color || '#f59e0b';
            document.getElementById('set-mobile-plane-trail').checked = (s.mobile_airplane_trail ?? '1') === '1';
            updatePlanePreview('mobile-');

            document.getElementById('set-template').value = s.template_theme || 'emerald-editorial';
            document.getElementById('set-default-locale').value = s.default_locale || 'en';
            document.getElementById('set-show-demo-login').checked = (s.show_demo_login ?? '1') === '1';
            document.getElementById('set-site-name').value = s.site_name || '';
            document.getElementById('set-site-logo').value = s.site_logo_url || '';
            syncImageNameDisplay('set-site-logo');
            document.getElementById('set-site-logo-preview').src = s.site_logo_url || '/images/default-avatar.svg';
            document.getElementById('set-site-favicon').value = s.site_favicon_url || '';
            syncImageNameDisplay('set-site-favicon');
            document.getElementById('set-site-favicon-preview').src = s.site_favicon_url || '/images/default-favicon.svg';
            syncMobileApkStatus(s.mobile_app_apk_url || '', s.mobile_app_apk_name || '', s.mobile_app_apk_size || '');
            document.getElementById('set-front-primary').value = s.front_primary_color || '#059669';
            document.getElementById('set-front-bg').value = s.front_bg_color || '#fafaf9';
            document.getElementById('set-front-header').value = s.front_header_color || '#ffffff';
            document.getElementById('set-front-text').value = s.front_text_color || '#1e293b';
            document.getElementById('set-front-font').value = s.front_font_family || 'Plus Jakarta Sans';
            document.getElementById('set-front-font-size').value = s.front_font_size || '16';
            document.getElementById('set-front-font-size-val').textContent = (s.front_font_size || '16') + ' px';
            document.getElementById('set-admin-sidebar').value = s.admin_sidebar_color || '#ffffff';
            document.getElementById('set-admin-sidebar-text').value = s.admin_sidebar_text_color || '#1e293b';
            document.getElementById('set-admin-bg').value = s.admin_bg_color || '#f8fafc';
            document.getElementById('set-admin-header').value = s.admin_header_color || '#ffffff';
            document.getElementById('set-admin-text').value = s.admin_text_color || '#0f172a';
            document.getElementById('set-admin-font').value = s.admin_font_family || 'Plus Jakarta Sans';
            document.getElementById('set-admin-font-size').value = s.admin_font_size || '17';
            document.getElementById('set-admin-font-size-val').textContent = (s.admin_font_size || '17') + ' px';
            document.getElementById('set-site-tagline').value = s.site_tagline || '';
            document.getElementById('set-contact-email').value = s.contact_email || '';
            document.getElementById('set-contact-phone').value = s.contact_phone || '';
            document.getElementById('set-whatsapp').value = s.whatsapp_number || '';
            document.getElementById('set-currency').value = s.currency_symbol || '৳';
            document.getElementById('set-address').value = s.contact_address || '';
            document.getElementById('set-footer-about').value = s.footer_about || '';
            document.getElementById('set-privacy-policy').value = s.privacy_policy_html || '';
            document.getElementById('set-cancel-t1-days').value = s.cancel_tier1_days || '7';
            document.getElementById('set-cancel-t1-pct').value = s.cancel_tier1_percent || '90';
            document.getElementById('set-cancel-t2-days').value = s.cancel_tier2_days || '3';
            document.getElementById('set-cancel-t2-pct').value = s.cancel_tier2_percent || '50';
            document.getElementById('set-cancel-t3-pct').value = s.cancel_tier3_percent || '0';
            document.getElementById('set-terms-conditions').value = s.terms_conditions_html || '';
            document.getElementById('sec-show-events').checked = (s.sec_show_events ?? '1') === '1';
            document.getElementById('sec-show-offers').checked = (s.sec_show_offers ?? '1') === '1';
            document.getElementById('sec-show-destinations').checked = (s.sec_show_destinations ?? '1') === '1';
            document.getElementById('sec-show-packages').checked = (s.sec_show_packages ?? '1') === '1';
            document.getElementById('sec-show-reviews').checked = (s.sec_show_reviews ?? '1') === '1';
            document.getElementById('sec-show-newsletter').checked = (s.sec_show_newsletter ?? '1') === '1';
            document.getElementById('sec-show-faq').checked = (s.sec_show_faq ?? '1') === '1';
            document.getElementById('sec-show-contact').checked = (s.sec_show_contact ?? '1') === '1';
            document.getElementById('set-ssl-sandbox').checked = (s.sslcommerz_sandbox ?? '1') === '1';
            document.getElementById('set-ssl-store-id').value = s.sslcommerz_store_id || '';
            document.getElementById('set-ssl-store-password').value = s.sslcommerz_store_password || '';
            document.getElementById('set-bkash-sandbox').checked = (s.bkash_sandbox ?? '1') === '1';
            document.getElementById('set-bkash-username').value = s.bkash_username || '';
            document.getElementById('set-bkash-password').value = s.bkash_password || '';
            document.getElementById('set-bkash-app-key').value = s.bkash_app_key || '';
            document.getElementById('set-bkash-app-secret').value = s.bkash_app_secret || '';
            document.getElementById('set-google-client-id').value = s.google_client_id || '';
            document.getElementById('set-google-client-secret').value = s.google_client_secret || '';
            document.getElementById('set-google-redirect-uri').value = s.google_redirect_uri || '';
            window.syncRichEditors?.();
            previewFrontTheme();
        }

        let cachedEvents = [];

        async function loadAdminEvents() {
            const res = await fetch('/api/admin/events', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const d = json.data || {};
            const sum = d.summary || {};
            cachedEvents = d.events || [];
            document.getElementById('ev-kpi-total').textContent = sum.total_events ?? 0;
            document.getElementById('ev-kpi-booked').textContent = sum.total_booked_travelers ?? 0;
            document.getElementById('ev-kpi-cancelled').textContent = sum.total_cancelled_travelers ?? 0;
            document.getElementById('ev-kpi-paid').textContent = sum.total_paid ?? 0;

            const emptyMsg = window.TravelerI18n?.t('ev_adm_empty', 'No tour events created yet.') || 'No tour events created yet.';
            renderPagedList('tour_events', cachedEvents, 10, 'admin-events-tbody', `<tr><td colspan="6" class="px-3 py-6 text-center text-slate-400">${esc(emptyMsg)}</td></tr>`, (ev) => `
                <tr class="hover:bg-stone-50/70">
                    <td class="px-3 py-3">
                        <strong class="text-slate-900">${esc(ev.title)}</strong>
                        <div class="text-[11px] text-slate-500">${esc(ev.package?.title || '')} · ৳${Number(ev.price_per_person || 0).toLocaleString()}</div>
                    </td>
                    <td class="px-3 py-3 font-mono text-[11px] text-slate-700">${esc(ev.starts_at_label || '')}</td>
                    <td class="px-3 py-3"><span class="rounded-full bg-emerald-100 px-2 py-0.5 font-bold text-emerald-800">${ev.booked_travelers_count} (${ev.booked_bookings_count})</span></td>
                    <td class="px-3 py-3"><span class="rounded-full bg-rose-100 px-2 py-0.5 font-bold text-rose-700">${ev.cancelled_travelers_count} (${ev.cancelled_bookings_count})</span></td>
                    <td class="px-3 py-3 font-semibold text-slate-800">${ev.remaining_seats} / ${ev.total_seats}</td>
                    <td class="px-3 py-3">
                        <div class="flex gap-1.5">
                            <button type="button" onclick="editAdminEvent(${ev.id})" title="Edit Tour Event" aria-label="Edit Tour Event" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-stone-100 text-slate-700 transition hover:bg-stone-200">${adminIcon('edit')}</button>
                            <button type="button" onclick="deleteAdminEvent(${ev.id})" title="Delete Tour Event" aria-label="Delete Tour Event" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                        </div>
                    </td>
                </tr>
            `);
        }

        function editAdminEvent(id) {
            const ev = cachedEvents.find((item) => item.id === id);
            if (!ev) return;
            document.getElementById('ev-edit-id').value = ev.id;
            document.getElementById('ev-package-id').value = ev.package_id;
            document.getElementById('ev-title').value = ev.title || '';
            document.getElementById('ev-starts-at').value = ev.starts_at || '';
            document.getElementById('ev-ends-at').value = ev.ends_at || '';
            document.getElementById('ev-seats').value = ev.total_seats || 20;
            document.getElementById('ev-price').value = ev.price_per_person || '';
            document.getElementById('ev-status').value = ev.status || 'upcoming';
            document.getElementById('ev-meeting').value = ev.meeting_point || '';
            const evCb = document.getElementById('ev-same-as-pkg-cb');
            if (evCb) evCb.checked = false;
            setFieldsDisabledState(['ev-cover', 'ev-cover-gallery-btn'], false);
            document.getElementById('ev-cover').value = ev.cover_image_url || '';
            updateSingleThumb('ev-cover', 'ev-cover-preview');
            document.getElementById('ev-desc').value = ev.description || '';
            document.getElementById('ev-active').checked = !!ev.is_active;
            window.syncRichEditors?.();
        }

        function resetAdminEventForm() {
            document.getElementById('admin-event-form')?.reset();
            document.getElementById('ev-edit-id').value = '';
            document.getElementById('ev-cover').value = '';
            document.getElementById('ev-desc').value = '';
            const evCb = document.getElementById('ev-same-as-pkg-cb');
            if (evCb) evCb.checked = false;
            setFieldsDisabledState(['ev-cover', 'ev-cover-gallery-btn'], false);
            updateSingleThumb('ev-cover', 'ev-cover-preview');
            window.syncRichEditors?.();
        }

        async function deleteAdminEvent(id) {
            if (!(await window.TravelerConfirm('Delete this tour event?'))) return;
            const r = await adminSubmit('/api/admin/events/' + id, 'DELETE', null, 'Tour event deleted.');
            if (r.ok) loadAdminEvents();
        }

        document.getElementById('admin-event-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('ev-edit-id').value;
            const priceVal = document.getElementById('ev-price').value.trim();
            const r = await adminSubmit(id ? '/api/admin/events/' + id : '/api/admin/events', id ? 'PATCH' : 'POST', {
                package_id: Number(document.getElementById('ev-package-id').value),
                title: document.getElementById('ev-title').value.trim(),
                starts_at: document.getElementById('ev-starts-at').value,
                ends_at: document.getElementById('ev-ends-at').value || null,
                total_seats: Number(document.getElementById('ev-seats').value || 20),
                price_per_person: priceVal !== '' ? Number(priceVal) : null,
                status: document.getElementById('ev-status').value,
                meeting_point: document.getElementById('ev-meeting').value.trim() || null,
                cover_image_url: document.getElementById('ev-cover').value.trim() || null,
                description: document.getElementById('ev-desc').value.trim() || null,
                is_active: document.getElementById('ev-active').checked,
            }, id ? 'Tour event updated!' : 'Tour event created!');
            if (r.ok) {
                resetAdminEventForm();
                loadAdminEvents();
            }
        });

        async function loadAdminPreBookings() {
            const res = await fetch('/api/admin/prebookings', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const emptyMsg = window.TravelerI18n?.t('pb_adm_empty', 'No pre-bookings recorded yet.') || 'No pre-bookings recorded yet.';
            renderPagedList('prebookings', json.data || [], 10, 'admin-prebookings-list', `<p class="text-slate-400">${esc(emptyMsg)}</p>`, (pb) => `
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-stone-200 p-3.5">
                    <div>
                        <p class="font-bold text-slate-900">${esc(pb.traveler_name)} · <span class="text-emerald-700">${esc(pb.package?.title || '')}</span></p>
                        <p class="text-[11px] text-slate-500">${esc(pb.traveler_phone || '')} · ${esc(pb.traveler_email || '')} · ${pb.travelers_count} guest(s) ${pb.preferred_date ? '· Preferred: ' + esc(String(pb.preferred_date).slice(0, 10)) : ''}</p>
                        ${pb.notes ? `<p class="mt-1 text-[11px] text-slate-600">“${esc(pb.notes)}”</p>` : ''}
                    </div>
                    <div class="flex items-center gap-2">
                        <select onchange="updatePreBookingStatus(${pb.id}, this.value)" class="rounded-lg border border-stone-200 px-2.5 py-1 text-xs font-semibold">
                            ${['pending', 'contacted', 'converted', 'cancelled'].map((st) => `<option value="${st}" ${pb.status === st ? 'selected' : ''}>${st}</option>`).join('')}
                        </select>
                        <button type="button" onclick="deletePreBooking(${pb.id})" title="Delete Pre-Booking" aria-label="Delete Pre-Booking" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                    </div>
                </div>
            `);
        }

        async function updatePreBookingStatus(id, status) {
            const r = await adminSubmit('/api/admin/prebookings/' + id, 'PATCH', { status }, 'Pre-booking status updated!');
            if (r.ok) loadAdminPreBookings();
        }

        async function deletePreBooking(id) {
            if (!(await window.TravelerConfirm('Delete this pre-booking?'))) return;
            const r = await adminSubmit('/api/admin/prebookings/' + id, 'DELETE', null, 'Pre-booking deleted.');
            if (r.ok) loadAdminPreBookings();
        }

        async function loadCancelledRefunds() {
            const res = await fetch('/api/admin/cancelled-bookings', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            const d = json.data || {};
            const sum = d.summary || {};
            document.getElementById('can-kpi-count').textContent = sum.total_cancelled ?? 0;
            document.getElementById('can-kpi-paid').textContent = '৳' + Number(sum.total_paid || 0).toLocaleString();
            document.getElementById('can-kpi-refunded').textContent = '৳' + Number(sum.total_refunded || 0).toLocaleString();
            document.getElementById('can-kpi-net').textContent = '৳' + Number(sum.net_retained || 0).toLocaleString();

            const emptyMsg = window.TravelerI18n?.t('can_empty', 'No cancelled bookings found.') || 'No cancelled bookings found.';
            renderPagedList('cancelled_bookings', d.bookings || [], 10, 'admin-cancelled-tbody', `<tr><td colspan="7" class="px-3 py-6 text-center text-slate-400">${esc(emptyMsg)}</td></tr>`, (b) => {
                const paid = Number(b.paid_amount || 0);
                const pct = Number(b.refund_percent || 0);
                const refAmt = Number(b.refund_amount || 0);
                const net = Math.max(0, paid - refAmt);
                const elig = Number(b.eligible_refund_percent ?? 0);
                const daysLeft = Number(b.days_before_departure ?? 0);
                return `
                <tr class="hover:bg-stone-50/70">
                    <td class="px-3 py-3"><strong class="text-slate-900">${esc(b.booking_code)}</strong><div class="text-[11px] text-slate-500">${esc(b.package?.title || '')}</div></td>
                    <td class="px-3 py-3"><strong>${esc(b.traveler_name)}</strong><div class="text-[11px] text-slate-400">${esc(b.traveler_phone || b.traveler_email || '')}</div></td>
                    <td class="px-3 py-3 font-semibold text-emerald-700">৳${paid.toLocaleString()} <span class="ml-1 rounded bg-stone-100 px-1.5 py-0.5 text-[10px] text-slate-600">${esc(b.payment_status || 'unpaid')}</span></td>
                    <td class="px-3 py-3">
                        <input id="refund-pct-${b.id}" type="number" min="0" max="100" step="1" value="${pct}" oninput="updateRefundPreview(${b.id}, ${paid})" class="w-20 rounded-lg border border-stone-200 px-2 py-1 text-xs font-semibold">
                        <div class="mt-0.5 text-[10px] font-semibold text-amber-700">Policy: ${elig}% (${daysLeft}d left)</div>
                    </td>
                    <td id="refund-amt-${b.id}" class="px-3 py-3 font-bold text-rose-600">৳${refAmt.toLocaleString()}</td>
                    <td id="refund-net-${b.id}" class="px-3 py-3 font-bold text-sky-700">৳${net.toLocaleString()}</td>
                    <td class="px-3 py-3"><button type="button" onclick="submitBookingRefund(${b.id})" title="Save Refund" aria-label="Save Refund" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white transition hover:bg-emerald-700">${adminIcon('save')}</button></td>
                </tr>`;
            });
        }

        function updateRefundPreview(bookingId, paidAmount) {
            const pct = Math.min(100, Math.max(0, Number(document.getElementById(`refund-pct-${bookingId}`)?.value || 0)));
            const refund = Math.round(paidAmount * (pct / 100) * 100) / 100;
            const net = Math.max(0, Math.round((paidAmount - refund) * 100) / 100);
            const amtEl = document.getElementById(`refund-amt-${bookingId}`);
            const netEl = document.getElementById(`refund-net-${bookingId}`);
            if (amtEl) amtEl.textContent = '৳' + refund.toLocaleString();
            if (netEl) netEl.textContent = '৳' + net.toLocaleString();
        }

        async function submitBookingRefund(bookingId) {
            const pct = Math.min(100, Math.max(0, Number(document.getElementById(`refund-pct-${bookingId}`)?.value || 0)));
            const r = await adminSubmit(`/api/admin/bookings/${bookingId}/refund`, 'PATCH', {
                refund_percent: pct,
            }, 'Refund calculated & saved!');
            if (r.ok) {
                loadCancelledRefunds();
                loadAdminBookings();
                loadOverview();
            }
        }

        let cachedMedia = [];
        let trayConfig = null;
        let traySelectedIds = [];
        let trayActiveItem = null;

        async function copyUrlToClipboard(url) {
            const fullUrl = url.startsWith('http') ? url : (window.location.origin + url);
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(fullUrl);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = fullUrl;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }
            } catch {}
            const msg = window.TravelerI18n?.t('msg_url_copied', 'URL copied!') || 'URL copied!';
            window.TravelerToast(msg, 'success');
        }

        async function loadAdminMedia() {
            const res = await fetch('/api/admin/media', { headers: apiHeaders() });
            const json = await res.json();
            if (!json.success) return;
            cachedMedia = json.data || [];
            document.getElementById('gal-count-badge').textContent = cachedMedia.length;

            renderPagedList('media', cachedMedia, 20, 'admin-gallery-grid', '<p class="col-span-full text-xs text-slate-400">No media files uploaded yet.</p>', (m) => `
                <div class="overflow-hidden rounded-2xl border border-stone-200 bg-stone-50">
                    <div class="relative aspect-[16/10] bg-slate-900">
                        ${m.type === 'video'
                            ? `<video src="${esc(m.url)}" controls preload="metadata" class="h-full w-full object-cover"></video>`
                            : `<img src="${esc(m.url)}" alt="${esc(m.title || m.file_name)}" class="h-full w-full object-cover">`
                        }
                        <span class="absolute top-2 left-2 rounded-full bg-slate-950/75 px-2 py-0.5 text-[10px] font-bold uppercase text-white">${esc(m.type)}</span>
                    </div>
                    <div class="p-3 text-xs space-y-2">
                        <p class="truncate font-bold text-slate-900">${esc(m.title || m.file_name)}</p>
                        <div class="flex items-center gap-1.5">
                            <input id="media-desc-${m.id}" type="text" value="${esc(m.description || '')}" placeholder="Optional description..." class="w-full rounded-lg border border-stone-200 bg-white px-2.5 py-1 text-[11px] text-slate-700 outline-none focus:border-emerald-500">
                            <button type="button" onclick="saveMediaDescription(${m.id})" title="Save Description" aria-label="Save Description" class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white transition hover:bg-emerald-700">${adminIcon('save')}</button>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1">
                            <button type="button" onclick="copyUrlToClipboard('${esc(m.url)}')" title="Copy Media URL" aria-label="Copy Media URL" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-white transition hover:bg-emerald-700">${adminIcon('copy')}</button>
                            <button type="button" onclick="toggleMediaVisibility(${m.id}, ${m.show_on_frontend ? 'false' : 'true'})" title="${m.show_on_frontend ? 'Hide from Frontend' : 'Show on Frontend'}" aria-label="Toggle Frontend Visibility" class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-stone-200 bg-white ${m.show_on_frontend ? 'text-emerald-700' : 'text-slate-400'}">
                                ${m.show_on_frontend ? adminIcon('eye') : adminIcon('eyeOff')}
                            </button>
                            <button type="button" onclick="deleteAdminMedia(${m.id})" title="Delete Media" aria-label="Delete Media" class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 transition hover:bg-rose-100">${adminIcon('trash')}</button>
                        </div>
                    </div>
                </div>
            `);

            renderTrayGrid();
        }

        function syncMobileApkStatus(url, name, size) {
            const badge = document.getElementById('set-mobile-apk-badge');
            const dlBtn = document.getElementById('btn-download-mobile-apk');
            const rmBtn = document.getElementById('btn-remove-mobile-apk');
            if (!badge) return;
            if (url) {
                badge.textContent = `${name || 'app.apk'}${size ? ' · ' + size : ''}`;
                badge.className = 'rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-800';
                if (dlBtn) {
                    dlBtn.href = url;
                    dlBtn.setAttribute('download', name || 'traveler-app.apk');
                    dlBtn.classList.remove('hidden');
                }
                if (rmBtn) rmBtn.classList.remove('hidden');
            } else {
                badge.textContent = 'No APK uploaded';
                badge.className = 'rounded-full bg-stone-200 px-2.5 py-0.5 text-[10px] font-semibold text-slate-700';
                if (dlBtn) dlBtn.classList.add('hidden');
                if (rmBtn) rmBtn.classList.add('hidden');
            }
        }

        async function uploadMobileApkFile() {
            const input = document.getElementById('set-mobile-apk-file');
            const btn = document.getElementById('btn-upload-mobile-apk');
            const file = input?.files?.[0];
            if (!file) {
                window.TravelerToast('Please select an .apk file first.', 'error');
                return;
            }
            if (!file.name.toLowerCase().endsWith('.apk')) {
                window.TravelerToast('Only .apk files are allowed.', 'error');
                return;
            }
            const fd = new FormData();
            fd.append('apk', file);
            if (btn) { btn.disabled = true; btn.textContent = 'Uploading...'; }
            try {
                const res = await fetch('/api/admin/settings/mobile-apk', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.TravelerAuth.getToken() },
                    body: fd,
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    window.TravelerToast(json.message || 'APK upload failed.', 'error');
                    return;
                }
                const d = json.data || {};
                syncMobileApkStatus(d.mobile_app_apk_url || '', d.mobile_app_apk_name || '', d.mobile_app_apk_size || '');
                input.value = '';
                window.TravelerToast(json.message || 'Mobile app APK uploaded!', 'success');
            } catch {
                window.TravelerToast('APK upload failed.', 'error');
            } finally {
                if (btn) { btn.disabled = false; btn.textContent = 'Upload APK'; }
            }
        }

        async function removeMobileApkFile() {
            const r = await adminSubmit('/api/admin/settings', 'POST', {
                mobile_app_apk_url: '',
                mobile_app_apk_name: '',
                mobile_app_apk_size: '',
            }, 'Mobile app APK removed.');
            if (r?.success) {
                syncMobileApkStatus('', '', '');
            }
        }

        async function uploadMediaFiles(files, showOnFrontend = true) {
            const uploaded = [];
            const desc = (document.getElementById('gal-upload-desc')?.value || '').trim();
            for (const f of files) {
                const fd = new FormData();
                fd.append('file', f);
                fd.append('show_on_frontend', showOnFrontend ? '1' : '0');
                if (desc) fd.append('description', desc);
                const res = await fetch('/api/admin/media', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.TravelerAuth.getToken() },
                    body: fd,
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    window.TravelerToast(json.message || 'Upload failed.', 'error');
                } else {
                    uploaded.push(json.data);
                }
            }
            if (uploaded.length > 0) {
                const descInput = document.getElementById('gal-upload-desc');
                if (descInput) descInput.value = '';
                window.TravelerToast(`${uploaded.length} file(s) uploaded to gallery!`, 'success');
                await loadAdminMedia();
            }
            return uploaded;
        }

        async function saveMediaDescription(id) {
            const desc = document.getElementById(`media-desc-${id}`)?.value.trim() || '';
            await adminSubmit('/api/admin/media/' + id, 'PATCH', { description: desc }, 'Description saved!');
            loadAdminMedia();
        }

        async function toggleMediaVisibility(id, show) {
            await adminSubmit('/api/admin/media/' + id, 'PATCH', { show_on_frontend: show }, 'Visibility updated.');
            loadAdminMedia();
        }

        async function deleteAdminMedia(id) {
            if (!(await window.TravelerConfirm('Delete Media File', 'Are you sure you want to permanently delete this photo/video?'))) return;
            const r = await adminSubmit('/api/admin/media/' + id, 'DELETE', {}, 'Media file deleted.');
            if (r.ok) {
                traySelectedIds = traySelectedIds.filter((x) => x !== id);
                if (trayActiveItem?.id === id) {
                    trayActiveItem = null;
                    renderTraySidebar();
                }
                loadAdminMedia();
            }
        }

        function openMediaTray(config) {
            trayConfig = config;
            traySelectedIds = [];
            trayActiveItem = null;
            renderTraySidebar();
            switchTrayTab('select');
            renderTrayGrid();
            const modal = document.getElementById('media-tray-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMediaTray() {
            const modal = document.getElementById('media-tray-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function switchTrayTab(tab) {
            const isUpload = tab === 'upload';
            document.getElementById('tray-panel-select').classList.toggle('hidden', isUpload);
            document.getElementById('tray-panel-upload').classList.toggle('hidden', !isUpload);

            const tSel = document.getElementById('tray-tab-select');
            const tUpl = document.getElementById('tray-tab-upload');
            tSel.classList.toggle('bg-white', !isUpload);
            tSel.classList.toggle('text-slate-900', !isUpload);
            tSel.classList.toggle('shadow-2xs', !isUpload);
            tSel.classList.toggle('text-slate-500', isUpload);

            tUpl.classList.toggle('bg-white', isUpload);
            tUpl.classList.toggle('text-slate-900', isUpload);
            tUpl.classList.toggle('shadow-2xs', isUpload);
            tUpl.classList.toggle('text-slate-500', !isUpload);
        }

        function renderTrayGrid() {
            const grid = document.getElementById('tray-panel-select');
            if (!grid) return;
            const filterType = trayConfig?.type || null;
            const items = filterType ? cachedMedia.filter((m) => m.type === filterType) : cachedMedia;

            grid.innerHTML = items.map((m) => {
                const selected = traySelectedIds.includes(m.id);
                return `
                    <button type="button" onclick="selectTrayItem(${m.id})" class="group relative overflow-hidden rounded-xl border-2 text-left transition ${selected ? 'border-emerald-600 ring-2 ring-emerald-500/30' : 'border-stone-200 hover:border-slate-400'}">
                        <div class="aspect-[4/3] bg-slate-900">
                            ${m.type === 'video'
                                ? `<video src="${esc(m.url)}" muted class="h-full w-full object-cover"></video>`
                                : `<img src="${esc(m.url)}" alt="${esc(m.file_name)}" class="h-full w-full object-cover">`
                            }
                        </div>
                        ${selected ? '<span class="absolute top-1.5 right-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white">✓</span>' : ''}
                        <p class="truncate bg-white px-2 py-1 text-[10px] font-medium text-slate-700">${esc(m.title || m.file_name)}</p>
                    </button>
                `;
            }).join('') || '<p class="col-span-full text-xs text-slate-400">No files in gallery yet. Switch to Upload Photo tab!</p>';

            const suffix = window.TravelerI18n?.t('tray_selected_suffix', 'selected') || 'selected';
            document.getElementById('tray-selection-count').textContent = `${traySelectedIds.length} ${suffix}`;
        }

        function selectTrayItem(id) {
            const item = cachedMedia.find((m) => m.id === id);
            if (!item) return;
            if (trayConfig?.multiple) {
                if (traySelectedIds.includes(id)) {
                    traySelectedIds = traySelectedIds.filter((x) => x !== id);
                } else {
                    traySelectedIds.push(id);
                }
            } else {
                traySelectedIds = [id];
            }
            trayActiveItem = item;
            renderTrayGrid();
            renderTraySidebar();
        }

        function renderTraySidebar() {
            const empty = document.getElementById('tray-sidebar-empty');
            const details = document.getElementById('tray-sidebar-details');
            if (!trayActiveItem) {
                empty.classList.remove('hidden');
                details.classList.add('hidden');
                return;
            }
            empty.classList.add('hidden');
            details.classList.remove('hidden');

            document.getElementById('tray-preview-box').innerHTML = trayActiveItem.type === 'video'
                ? `<video src="${esc(trayActiveItem.url)}" controls class="max-h-40 w-full bg-slate-950 object-contain"></video>`
                : `<img src="${esc(trayActiveItem.url)}" alt="" class="max-h-40 w-full object-contain">`;
            document.getElementById('tray-file-name').textContent = trayActiveItem.file_name || trayActiveItem.title;
            const kb = trayActiveItem.file_size ? Math.round(trayActiveItem.file_size / 1024) + ' KB' : '';
            document.getElementById('tray-file-meta').textContent = `${trayActiveItem.type.toUpperCase()} ${kb ? '· ' + kb : ''}`;
            document.getElementById('tray-file-url').value = trayActiveItem.url.startsWith('http') ? trayActiveItem.url : (window.location.origin + trayActiveItem.url);
        }

        function copyTraySelectedUrl() {
            if (!trayActiveItem) return;
            copyUrlToClipboard(trayActiveItem.url);
        }

        function deleteTraySelected() {
            if (!trayActiveItem) return;
            deleteAdminMedia(trayActiveItem.id);
        }

        function confirmMediaTraySelection() {
            if (!trayConfig || traySelectedIds.length === 0) {
                window.TravelerToast('Please select a file first.', 'error');
                return;
            }
            const selectedItems = cachedMedia.filter((m) => traySelectedIds.includes(m.id));
            const target = document.getElementById(trayConfig.targetId);
            if (target) {
                if (trayConfig.multiple) {
                    const existing = target.value.trim();
                    const urls = selectedItems.map((m) => m.url);
                    target.value = existing ? (existing + '\n' + urls.join('\n')) : urls.join('\n');
                    updateGalleryThumbs(target.id, target.id + '-preview');
                } else {
                    target.value = selectedItems[0].url;
                    syncImageNameDisplay(target.id);
                    if (document.getElementById(target.id + '-preview')) {
                        updateSingleThumb(target.id, target.id + '-preview');
                    }
                }
                target.dispatchEvent(new Event('input', { bubbles: true }));
            }
            if (trayConfig.previewId) {
                const prev = document.getElementById(trayConfig.previewId);
                if (prev) prev.src = selectedItems[0].url;
            }
            closeMediaTray();
        }

        function setFieldsDisabledState(ids, disabled) {
            ids.forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.disabled = disabled;
                el.classList.toggle('opacity-50', disabled);
                el.classList.toggle('pointer-events-none', disabled);
            });
        }

        function getImageDisplayName(url) {
            const clean = String(url || '').trim();
            if (!clean) return '';
            const found = (typeof cachedMedia !== 'undefined' ? cachedMedia : []).find((m) => m.url === clean);
            if (found) return found.title || found.file_name || clean.split('/').pop().split('?')[0];
            return clean.split('/').pop().split('?')[0];
        }

        function syncImageNameDisplay(inputId) {
            const input = document.getElementById(inputId);
            const disp = document.getElementById(inputId + '-display');
            if (!input || !disp) return;
            const raw = (input.value || '').trim();
            if (input.tagName === 'TEXTAREA') {
                const names = raw.split(/\r?\n/).map((s) => s.trim()).filter(Boolean).map(getImageDisplayName);
                disp.value = names.join('\n');
            } else {
                disp.value = getImageDisplayName(raw);
            }
        }

        function updateSingleThumb(inputId, previewWrapId) {
            syncImageNameDisplay(inputId);
            const val = (document.getElementById(inputId)?.value || '').trim();
            const wrap = document.getElementById(previewWrapId);
            if (!wrap) return;
            if (!val) {
                wrap.innerHTML = '';
                wrap.classList.add('hidden');
                return;
            }
            wrap.classList.remove('hidden');
            wrap.innerHTML = `
                <div class="relative inline-block">
                    <img src="${esc(val)}" alt="Preview" onerror="this.style.display='none'" class="h-16 w-24 rounded-xl border border-stone-200 bg-white object-cover shadow-2xs">
                    <button type="button" onclick="removeSingleImage('${inputId}','${previewWrapId}')" title="Remove image" aria-label="Remove image" class="absolute -top-1.5 -right-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow hover:bg-rose-700">✕</button>
                </div>`;
        }

        function removeSingleImage(inputId, previewWrapId) {
            const input = document.getElementById(inputId);
            if (input) input.value = '';
            updateSingleThumb(inputId, previewWrapId);
        }

        function updateGalleryThumbs(textareaId, previewWrapId) {
            syncImageNameDisplay(textareaId);
            const raw = document.getElementById(textareaId)?.value || '';
            const urls = raw.split(/\r?\n/).map((s) => s.trim()).filter(Boolean);
            const wrap = document.getElementById(previewWrapId);
            if (!wrap) return;
            if (urls.length === 0) {
                wrap.innerHTML = '';
                wrap.classList.add('hidden');
                return;
            }
            wrap.classList.remove('hidden');
            wrap.innerHTML = urls.map((u, idx) => `
                <div class="relative inline-block shrink-0">
                    <img src="${esc(u)}" alt="Gallery preview" onerror="this.style.display='none'" class="h-14 w-20 rounded-lg border border-stone-200 bg-white object-cover shadow-2xs">
                    <button type="button" onclick="removeGalleryImageAt('${textareaId}','${previewWrapId}',${idx})" title="Remove image" aria-label="Remove image" class="absolute -top-1.5 -right-1.5 inline-flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[9px] font-bold text-white shadow hover:bg-rose-700">✕</button>
                </div>`).join('');
        }

        function removeGalleryImageAt(textareaId, previewWrapId, index) {
            const ta = document.getElementById(textareaId);
            if (!ta) return;
            const urls = ta.value.split(/\r?\n/).map((s) => s.trim()).filter(Boolean);
            urls.splice(index, 1);
            ta.value = urls.join('\n');
            updateGalleryThumbs(textareaId, previewWrapId);
        }

        function toggleSameAsPackageForDest(checked) {
            const fields = ['adest-img', 'adest-img-gallery-btn', 'adest-gallery', 'adest-gallery-btn'];
            setFieldsDisabledState(fields, checked);
            if (!checked) return;

            const destId = document.getElementById('adest-id')?.value;
            const destName = (document.getElementById('adest-name')?.value || '').trim().toLowerCase();
            const pkg = cachedPackages.find((p) => (destId && String(p.destination_id) === String(destId)) || (destName && String(p.destination?.name || '').toLowerCase() === destName))
                || cachedPackages[0];

            if (!pkg) {
                document.getElementById('adest-same-as-pkg-cb').checked = false;
                setFieldsDisabledState(fields, false);
                return;
            }
            const imgs = Array.isArray(pkg.gallery) && pkg.gallery.length ? pkg.gallery : (pkg.image_url ? [pkg.image_url] : []);
            document.getElementById('adest-img').value = pkg.image_url || imgs[0] || '';
            document.getElementById('adest-gallery').value = imgs.join('\n');
            updateSingleThumb('adest-img', 'adest-img-preview');
            updateGalleryThumbs('adest-gallery', 'adest-gallery-preview');
        }

        function toggleSameAsPkgForEvent(checked) {
            const fields = ['ev-cover', 'ev-cover-gallery-btn'];
            setFieldsDisabledState(fields, checked);
            if (!checked) return;

            const pkgId = document.getElementById('ev-package-id')?.value;
            const p = cachedPackages.find((x) => String(x.id) === String(pkgId));
            if (!p || !p.image_url) {
                document.getElementById('ev-same-as-pkg-cb').checked = false;
                setFieldsDisabledState(fields, false);
                return;
            }
            document.getElementById('ev-cover').value = p.image_url;
            updateSingleThumb('ev-cover', 'ev-cover-preview');
        }

        async function uploadImageFile(file, folder) {
            const fd = new FormData();
            fd.append('image', file);
            fd.append('folder', folder);
            const res = await fetch('/api/uploads/image', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + window.TravelerAuth.getToken() },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                throw new Error(json.message || 'Upload failed');
            }
            return json.data.url;
        }

        async function uploadImageToField(fileInput, targetId, folder) {
            const file = fileInput.files?.[0];
            if (!file) return;
            try {
                const url = await uploadImageFile(file, folder);
                document.getElementById(targetId).value = url;
                window.TravelerToast('Image uploaded!', 'success');
            } catch (err) {
                window.TravelerToast(err.message || 'Could not upload image.', 'error');
            }
        }

        async function uploadMultiImagesToField(fileInput, targetId, folder) {
            const files = Array.from(fileInput.files || []);
            if (files.length === 0) return;
            const ta = document.getElementById(targetId);
            const existing = ta.value.trim();
            const urls = existing ? [existing] : [];
            try {
                for (const f of files) {
                    urls.push(await uploadImageFile(f, folder));
                }
                ta.value = urls.join('\n');
                window.TravelerToast(`${files.length} gallery image(s) uploaded!`, 'success');
            } catch (err) {
                window.TravelerToast(err.message || 'Could not upload gallery images.', 'error');
            }
        }

        async function adminSubmit(url, method, payload, successFallback) {
            try {
                const res = await fetch(url, {
                    method,
                    headers: apiHeaders(),
                    body: JSON.stringify(payload),
                });
                const raw = await res.text();
                let json = {};
                try { json = raw ? JSON.parse(raw) : {}; } catch {}

                if (!res.ok || json.success === false) {
                    const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
                    const errMsg = firstErr || json.message || `Request failed (${res.status})`;
                    window.TravelerToast(errMsg, 'error');
                    return { ok: false, message: errMsg, data: null };
                }

                const okMsg = json.message || successFallback || 'Saved successfully.';
                window.TravelerToast(okMsg, 'success');
                return { ok: true, message: okMsg, data: json.data };
            } catch (err) {
                window.TravelerToast('Network or server error. Please check Laragon/MySQL.', 'error');
                return { ok: false, message: 'Network error', data: null };
            }
        }

        // Form Handlers
        document.getElementById('admin-dest-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('adest-id').value;
            const galleryRaw = document.getElementById('adest-gallery').value
                .split(/[\n,]+/)
                .map((s) => s.trim())
                .filter(Boolean);
            const payload = {
                name: document.getElementById('adest-name').value.trim(),
                division: document.getElementById('adest-division').value.trim() || null,
                country: document.getElementById('adest-country').value.trim() || 'Bangladesh',
                image_url: document.getElementById('adest-img').value.trim() || null,
                gallery: galleryRaw,
                summary: document.getElementById('adest-summary').value.trim(),
                full_description: document.getElementById('adest-full').value.trim() || null,
                is_featured: document.getElementById('adest-featured').checked,
            };
            const r = await adminSubmit(id ? '/api/admin/destinations/' + id : '/api/admin/destinations', id ? 'PATCH' : 'POST', payload, 'Destination saved!');
            if (r.ok) {
                resetDestForm();
                loadAdminDestinations();
                loadAdminPackages();
            }
        });

        document.getElementById('admin-pkg-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('apkg-id').value;
            const pkgGalleryRaw = document.getElementById('apkg-gallery').value
                .split(/\r?\n/)
                .map((s) => s.trim())
                .filter(Boolean);
            const payload = {
                destination_id: Number(document.getElementById('apkg-dest').value),
                title: document.getElementById('apkg-title').value.trim(),
                duration_days: Number(document.getElementById('apkg-days').value),
                price_per_person: Number(document.getElementById('apkg-price').value),
                max_travelers: Number(document.getElementById('apkg-max').value),
                location: document.getElementById('apkg-location').value.trim() || null,
                image_url: document.getElementById('apkg-img').value.trim() || null,
                gallery: pkgGalleryRaw,
                short_description: document.getElementById('apkg-short').value.trim(),
                full_description: document.getElementById('apkg-full').value.trim() || null,
                is_active: document.getElementById('apkg-active').checked,
            };
            const r = await adminSubmit(id ? '/api/admin/packages/' + id : '/api/admin/packages', id ? 'PATCH' : 'POST', payload, 'Package saved!');
            if (r.ok) {
                resetPkgForm();
                loadAdminPackages();
            }
        });

        document.getElementById('admin-review-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('arev-id').value;
            const payload = {
                package_id: Number(document.getElementById('arev-pkg').value),
                reviewer_name: document.getElementById('arev-name').value.trim(),
                rating: Number(document.getElementById('arev-rating').value),
                highlight_tag: document.getElementById('arev-tag').value.trim() || null,
                reviewer_avatar: document.getElementById('arev-avatar').value.trim() || null,
                photo_url: document.getElementById('arev-photo').value.trim() || null,
                comment: document.getElementById('arev-comment').value.trim(),
                is_featured: document.getElementById('arev-featured').checked,
            };
            const r = await adminSubmit(id ? '/api/admin/reviews/' + id : '/api/admin/reviews', id ? 'PATCH' : 'POST', payload, 'Review saved!');
            if (r.ok) {
                resetReviewForm();
                loadAdminReviews();
            }
        });

        document.getElementById('admin-offer-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const rawEnds = document.getElementById('aoff-ends').value;
            const endsIso = rawEnds ? new Date(rawEnds).toISOString() : '';
            const r = await adminSubmit('/api/admin/offers', 'POST', {
                package_id: Number(document.getElementById('aoff-pkg').value),
                title: document.getElementById('aoff-title').value.trim(),
                discount_percent: Number(document.getElementById('aoff-discount').value),
                badge_text: document.getElementById('aoff-badge').value.trim() || null,
                ends_at: endsIso,
            }, 'Limited-Time Offer launched!');
            if (r.ok) {
                e.target.reset();
                loadAdminOffers();
                loadOverview();
            }
        });

        document.getElementById('promo-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const r = await adminSubmit('/api/admin/promos', 'POST', {
                code: document.getElementById('promo-code').value.trim().toUpperCase(),
                discount_type: document.getElementById('promo-type').value,
                discount_value: Number(document.getElementById('promo-value').value),
                expires_at: document.getElementById('promo-expires').value || null,
                package_id: document.getElementById('promo-package').value ? Number(document.getElementById('promo-package').value) : null,
                target_user_id: document.getElementById('promo-user').value ? Number(document.getElementById('promo-user').value) : null,
                is_active: document.getElementById('promo-active').checked,
            }, 'Promo coupon created!');
            if (r.ok) {
                e.target.reset();
                loadPromoOptionsAndList();
            }
        });

        document.getElementById('admin-expense-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const r = await adminSubmit('/api/admin/expenses', 'POST', {
                title: document.getElementById('aexp-title').value.trim(),
                category: document.getElementById('aexp-cat').value,
                amount: Number(document.getElementById('aexp-amount').value),
                expense_date: document.getElementById('aexp-date').value,
                package_id: document.getElementById('aexp-pkg').value ? Number(document.getElementById('aexp-pkg').value) : null,
            }, 'Expense recorded!');
            if (r.ok) {
                e.target.reset();
                loadAdminExpenses();
                loadOverview();
            }
        });

        document.getElementById('admin-notice-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const r = await adminSubmit('/api/admin/notices', 'POST', {
                title: document.getElementById('anot-title').value.trim(),
                type: document.getElementById('anot-type').value,
                message: document.getElementById('anot-msg').value.trim(),
            }, 'Notice published!');
            if (r.ok) {
                e.target.reset();
                loadAdminNotices();
            }
        });

        function updatePlanePreview(prefix = '') {
            const stage = document.getElementById(`${prefix}plane-2d-preview-stage`);
            const meta = document.getElementById(`${prefix}plane-preview-meta`);
            if (!stage || typeof window.renderTravelerVehicleSvg !== 'function') return;

            const vehicle = document.getElementById(`set-${prefix}plane-vehicle`)?.value || 'jet';
            const count = Math.max(1, Math.min(6, parseInt(document.getElementById(`set-${prefix}plane-count`)?.value || '1', 10) || 1));
            const sizeKey = document.getElementById(`set-${prefix}plane-size`)?.value || 'md';
            const sizePx = ({ sm: 24, md: 34, lg: 46 })[sizeKey] || 34;
            const bodyColor = document.getElementById(`set-${prefix}plane-color`)?.value || '#059669';
            const accentColor = document.getElementById(`set-${prefix}plane-accent-color`)?.value || '#0f172a';
            const dotColor = document.getElementById(`set-${prefix}plane-wing-color`)?.value || '#f59e0b';
            const showDots = Boolean(document.getElementById(`set-${prefix}plane-wing-dot`)?.checked);

            const labels = {
                jet: 'Classic Jet',
                airliner: 'Airliner',
                ship: 'Cute Ship',
            };
            if (meta) meta.textContent = `${labels[vehicle] || 'Jet'} · ${count}x · ${sizePx}px`;

            const previewPx = Math.max(68, Math.round(sizePx * 1.9));
            let html = '';
            for (let i = 0; i < count; i++) {
                html += `<div class="inline-flex items-center justify-center rounded-2xl bg-sky-50/80 p-3.5 shadow-xs ring-1 ring-sky-100">${window.renderTravelerVehicleSvg(vehicle, bodyColor, accentColor, dotColor, showDots, previewPx)}</div>`;
            }
            stage.innerHTML = html;
        }

        document.getElementById('admin-appearance-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fb = document.getElementById('appearance-feedback');
            const r = await adminSubmit('/api/admin/settings', 'POST', {
                banner_enabled: document.getElementById('set-banner-enabled').checked ? '1' : '0',
                banner_badge: document.getElementById('set-banner-badge').value.trim(),
                banner_title: document.getElementById('set-banner-title').value.trim(),
                banner_subtitle: document.getElementById('set-banner-subtitle').value.trim(),
                banner_image_url: document.getElementById('set-banner-img').value.trim(),
                banner_cta_text: document.getElementById('set-banner-cta-text').value.trim(),
                banner_cta_url: document.getElementById('set-banner-cta-url').value.trim(),
                airplane_enabled: document.getElementById('set-plane-enabled').checked ? '1' : '0',
                airplane_vehicle: document.getElementById('set-plane-vehicle').value,
                airplane_count: String(Math.max(1, Math.min(6, parseInt(document.getElementById('set-plane-count').value || '1', 10) || 1))),
                airplane_speed: String(document.getElementById('set-plane-speed').value),
                airplane_size: document.getElementById('set-plane-size').value,
                airplane_path: document.getElementById('set-plane-path').value,
                airplane_color: document.getElementById('set-plane-color').value,
                airplane_accent_color: document.getElementById('set-plane-accent-color').value,
                airplane_wing_dot_enabled: document.getElementById('set-plane-wing-dot').checked ? '1' : '0',
                airplane_wing_dot_color: document.getElementById('set-plane-wing-color').value,
                airplane_trail: document.getElementById('set-plane-trail').checked ? '1' : '0',
                mobile_airplane_enabled: document.getElementById('set-mobile-plane-enabled').checked ? '1' : '0',
                mobile_airplane_vehicle: document.getElementById('set-mobile-plane-vehicle').value,
                mobile_airplane_count: String(Math.max(1, Math.min(6, parseInt(document.getElementById('set-mobile-plane-count').value || '1', 10) || 1))),
                mobile_airplane_speed: String(document.getElementById('set-mobile-plane-speed').value),
                mobile_airplane_size: document.getElementById('set-mobile-plane-size').value,
                mobile_airplane_path: document.getElementById('set-mobile-plane-path').value,
                mobile_airplane_color: document.getElementById('set-mobile-plane-color').value,
                mobile_airplane_accent_color: document.getElementById('set-mobile-plane-accent-color').value,
                mobile_airplane_wing_dot_enabled: document.getElementById('set-mobile-plane-wing-dot').checked ? '1' : '0',
                mobile_airplane_wing_dot_color: document.getElementById('set-mobile-plane-wing-color').value,
                mobile_airplane_trail: document.getElementById('set-mobile-plane-trail').checked ? '1' : '0',
                sec_show_events: document.getElementById('sec-show-events').checked ? '1' : '0',
                sec_show_offers: document.getElementById('sec-show-offers').checked ? '1' : '0',
                sec_show_destinations: document.getElementById('sec-show-destinations').checked ? '1' : '0',
                sec_show_packages: document.getElementById('sec-show-packages').checked ? '1' : '0',
                sec_show_reviews: document.getElementById('sec-show-reviews').checked ? '1' : '0',
                sec_show_newsletter: document.getElementById('sec-show-newsletter').checked ? '1' : '0',
                sec_show_faq: document.getElementById('sec-show-faq').checked ? '1' : '0',
                sec_show_contact: document.getElementById('sec-show-contact').checked ? '1' : '0',
            }, 'Banner, Animation & Section Visibility settings saved!');
            fb.textContent = r.message;
            fb.className = 'mb-2 text-xs font-semibold ' + (r.ok ? 'text-emerald-700' : 'text-rose-600');
            fb.classList.remove('hidden');
        });

        // Banner & Logo are selected exclusively via Media Gallery (openMediaTray) or URL.

        function previewFrontTheme() {
            const primary = document.getElementById('set-front-primary').value;
            const bg = document.getElementById('set-front-bg').value;
            const header = document.getElementById('set-front-header').value;
            const text = document.getElementById('set-front-text').value;
            const font = document.getElementById('set-front-font').value;
            const size = document.getElementById('set-front-font-size').value;

            document.getElementById('set-front-font-size-val').textContent = size + ' px';
            const card = document.getElementById('front-live-preview');
            if (card) {
                card.style.fontFamily = `'${font}', 'Hind Siliguri', ui-sans-serif, sans-serif`;
                card.style.fontSize = size + 'px';
                card.style.color = text;
                document.getElementById('flp-header').style.backgroundColor = header;
                document.getElementById('flp-header').style.fontSize = size + 'px';
                document.getElementById('flp-body').style.backgroundColor = bg;
                document.getElementById('flp-text').style.fontSize = size + 'px';
                document.getElementById('flp-btn').style.backgroundColor = primary;
            }
        }

        function previewAdminTheme() {
            const sidebar = document.getElementById('set-admin-sidebar').value;
            const sidebarText = document.getElementById('set-admin-sidebar-text').value;
            const bg = document.getElementById('set-admin-bg').value;
            const header = document.getElementById('set-admin-header').value;
            const text = document.getElementById('set-admin-text').value;
            const font = document.getElementById('set-admin-font').value;
            const size = document.getElementById('set-admin-font-size').value;

            document.getElementById('set-admin-font-size-val').textContent = size + ' px';
            document.documentElement.style.fontSize = size + 'px';
            document.getElementById('admin-sidebar').style.backgroundColor = sidebar;
            document.getElementById('admin-sidebar').style.color = sidebarText;
            document.getElementById('admin-workspace').style.backgroundColor = bg;
            document.getElementById('admin-topbar').style.backgroundColor = header;
            const shell = document.getElementById('admin-shell');
            shell.style.color = text;
            shell.style.fontFamily = `'${font}', 'Hind Siliguri', ui-sans-serif, sans-serif`;
            shell.style.fontSize = size + 'px';
        }

        function applyFrontPreset(primary, bg, header, text) {
            document.getElementById('set-front-primary').value = primary;
            document.getElementById('set-front-bg').value = bg;
            document.getElementById('set-front-header').value = header;
            document.getElementById('set-front-text').value = text;
            previewFrontTheme();
            window.TravelerToast('Frontend preset previewed! Click Save Site Settings to confirm.', 'success');
        }

        function applyAdminPreset(sidebar, sidebarText, bg, header, text) {
            document.getElementById('set-admin-sidebar').value = sidebar;
            document.getElementById('set-admin-sidebar-text').value = sidebarText;
            document.getElementById('set-admin-bg').value = bg;
            document.getElementById('set-admin-header').value = header;
            document.getElementById('set-admin-text').value = text;
            previewAdminTheme();
            window.TravelerToast('Admin preset previewed! Click Save Site Settings to confirm.', 'success');
        }

        document.getElementById('admin-site-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!adminSettingsLoaded) {
                await loadAdminSettings();
                if (!adminSettingsLoaded) {
                    window.TravelerToast?.('Please wait for settings to load before saving.', 'error');
                    return;
                }
            }
            const fb = document.getElementById('site-settings-feedback');
            const theme = document.getElementById('set-template').value;
            const adminSidebar = document.getElementById('set-admin-sidebar').value;
            const adminSidebarText = document.getElementById('set-admin-sidebar-text').value;
            const adminBg = document.getElementById('set-admin-bg').value;
            const adminHeader = document.getElementById('set-admin-header').value;
            const adminText = document.getElementById('set-admin-text').value;
            const adminFont = document.getElementById('set-admin-font').value;
            const adminFontSize = document.getElementById('set-admin-font-size').value;

            const r = await adminSubmit('/api/admin/settings', 'POST', {
                template_theme: theme,
                default_locale: document.getElementById('set-default-locale').value,
                show_demo_login: document.getElementById('set-show-demo-login').checked ? '1' : '0',
                site_name: document.getElementById('set-site-name').value.trim(),
                site_logo_url: document.getElementById('set-site-logo').value.trim(),
                site_favicon_url: document.getElementById('set-site-favicon').value.trim(),
                site_tagline: document.getElementById('set-site-tagline').value.trim(),
                contact_email: document.getElementById('set-contact-email').value.trim(),
                contact_phone: document.getElementById('set-contact-phone').value.trim(),
                whatsapp_number: document.getElementById('set-whatsapp').value.trim(),
                currency_symbol: document.getElementById('set-currency').value.trim(),
                contact_address: document.getElementById('set-address').value.trim(),
                footer_about: document.getElementById('set-footer-about').value.trim(),
                privacy_policy_html: document.getElementById('set-privacy-policy').value.trim(),
                cancel_tier1_days: document.getElementById('set-cancel-t1-days').value,
                cancel_tier1_percent: document.getElementById('set-cancel-t1-pct').value,
                cancel_tier2_days: document.getElementById('set-cancel-t2-days').value,
                cancel_tier2_percent: document.getElementById('set-cancel-t2-pct').value,
                cancel_tier3_percent: document.getElementById('set-cancel-t3-pct').value,
                terms_conditions_html: document.getElementById('set-terms-conditions').value.trim(),
                front_primary_color: document.getElementById('set-front-primary').value,
                front_bg_color: document.getElementById('set-front-bg').value,
                front_header_color: document.getElementById('set-front-header').value,
                front_text_color: document.getElementById('set-front-text').value,
                front_font_family: document.getElementById('set-front-font').value,
                front_font_size: document.getElementById('set-front-font-size').value,
                admin_sidebar_color: adminSidebar,
                admin_sidebar_text_color: adminSidebarText,
                admin_bg_color: adminBg,
                admin_header_color: adminHeader,
                admin_text_color: adminText,
                admin_font_family: adminFont,
                admin_font_size: adminFontSize,
                sslcommerz_sandbox: document.getElementById('set-ssl-sandbox').checked ? '1' : '0',
                sslcommerz_store_id: document.getElementById('set-ssl-store-id').value.trim(),
                sslcommerz_store_password: document.getElementById('set-ssl-store-password').value.trim(),
                bkash_sandbox: document.getElementById('set-bkash-sandbox').checked ? '1' : '0',
                bkash_username: document.getElementById('set-bkash-username').value.trim(),
                bkash_password: document.getElementById('set-bkash-password').value.trim(),
                bkash_app_key: document.getElementById('set-bkash-app-key').value.trim(),
                bkash_app_secret: document.getElementById('set-bkash-app-secret').value.trim(),
                google_client_id: document.getElementById('set-google-client-id').value.trim(),
                google_client_secret: document.getElementById('set-google-client-secret').value.trim(),
                google_redirect_uri: document.getElementById('set-google-redirect-uri').value.trim(),
            }, 'Site settings, .env integrations & themes updated!');
            if (r.ok) {
                document.documentElement.dataset.theme = theme;
                document.documentElement.style.fontSize = adminFontSize + 'px';
                document.getElementById('admin-sidebar').style.backgroundColor = adminSidebar;
                document.getElementById('admin-sidebar').style.color = adminSidebarText;
                document.getElementById('admin-workspace').style.backgroundColor = adminBg;
                document.getElementById('admin-topbar').style.backgroundColor = adminHeader;
                const shell = document.getElementById('admin-shell');
                shell.style.color = adminText;
                shell.style.fontFamily = `'${adminFont}', 'Hind Siliguri', ui-sans-serif, sans-serif`;
                shell.style.fontSize = `${adminFontSize}px`;
            }
            fb.textContent = r.message;
            fb.className = 'mb-2 text-xs font-semibold ' + (r.ok ? 'text-emerald-700' : 'text-rose-600');
            fb.classList.remove('hidden');
        });

        function switchSettingsSubtab(name) {
            if (!document.getElementById('settings-panel-' + name)) name = 'general';
            localStorage.setItem('traveler_admin_settings_subtab', name);
            document.querySelectorAll('.settings-subtab-panel').forEach((p) => p.classList.add('hidden'));
            document.getElementById('settings-panel-' + name)?.classList.remove('hidden');
            document.querySelectorAll('.settings-subtab-btn').forEach((btn) => {
                const active = btn.getAttribute('data-settings-tab') === name;
                btn.classList.toggle('bg-slate-900', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('hover:bg-slate-800', active);
                btn.classList.toggle('bg-stone-100', !active);
                btn.classList.toggle('text-slate-700', !active);
                btn.classList.toggle('hover:bg-stone-200', !active);
                btn.classList.toggle('hover:text-slate-900', !active);
            });
        }

        function initRichEditors() {
            const editors = [];
            document.querySelectorAll('textarea.rich-editor').forEach((ta) => {
                if (ta.dataset.richInit === '1') return;
                ta.dataset.richInit = '1';

                const wrap = document.createElement('div');
                wrap.className = 'mt-1 overflow-hidden rounded-xl border border-stone-200 bg-white';

                const toolbar = document.createElement('div');
                toolbar.className = 'flex flex-wrap items-center gap-1 border-b border-stone-200 bg-stone-50 px-2 py-1.5 text-[11px]';

                const tools = [
                    { label: 'B', title: 'Bold', cmd: 'bold', cls: 'font-bold' },
                    { label: 'I', title: 'Italic', cmd: 'italic', cls: 'italic' },
                    { label: 'U', title: 'Underline', cmd: 'underline', cls: 'underline' },
                    { label: 'H2', title: 'Heading 2', cmd: 'formatBlock', val: 'H2' },
                    { label: 'H3', title: 'Heading 3', cmd: 'formatBlock', val: 'H3' },
                    { label: '• List', title: 'Bullet List', cmd: 'insertUnorderedList' },
                    { label: '1. List', title: 'Numbered List', cmd: 'insertOrderedList' },
                    { label: 'Link', title: 'Insert Link', cmd: 'createLink' },
                    { label: 'Clear', title: 'Clear Formatting', cmd: 'removeFormat' },
                ];

                const area = document.createElement('div');
                area.contentEditable = 'true';
                area.className = 'min-h-[110px] max-h-64 overflow-y-auto px-3 py-2 text-xs leading-relaxed text-slate-800 outline-none [&_h2]:text-base [&_h2]:font-bold [&_h3]:text-sm [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-emerald-700 [&_a]:underline';
                area.innerHTML = ta.value || '';

                tools.forEach((t) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.title = t.title;
                    btn.textContent = t.label;
                    btn.className = `rounded-md px-2 py-0.5 text-slate-700 hover:bg-stone-200 ${t.cls || ''}`;
                    btn.addEventListener('mousedown', (e) => e.preventDefault());
                    btn.addEventListener('click', () => {
                        area.focus();
                        if (t.cmd === 'createLink') {
                            const url = window.prompt('Enter URL (https://...)');
                            if (url) document.execCommand('createLink', false, url);
                        } else if (t.val) {
                            document.execCommand(t.cmd, false, t.val);
                        } else {
                            document.execCommand(t.cmd, false, null);
                        }
                        ta.value = area.innerHTML;
                    });
                    toolbar.appendChild(btn);
                });

                area.addEventListener('input', () => {
                    ta.value = area.innerHTML;
                });

                ta.classList.add('hidden');
                ta.parentNode.insertBefore(wrap, ta);
                wrap.appendChild(toolbar);
                wrap.appendChild(area);
                wrap.appendChild(ta);

                editors.push({ ta, area });
            });

            window.syncRichEditors = () => {
                editors.forEach(({ ta, area }) => {
                    area.innerHTML = ta.value || '';
                });
            };
        }

        document.addEventListener('DOMContentLoaded', async () => {
            initRichEditors();

            // Admin Gallery & Tray Drag-and-Drop Uploaders
            const bindDropzone = (zoneId, inputId, isTray = false) => {
                const zone = document.getElementById(zoneId);
                const input = document.getElementById(inputId);
                if (!zone || !input) return;

                const handleFiles = async (fileList) => {
                    const files = Array.from(fileList || []);
                    if (!files.length) return;
                    const showFront = isTray ? true : Boolean(document.getElementById('gal-show-front')?.checked);
                    const uploaded = await uploadMediaFiles(files, showFront);
                    if (isTray && uploaded.length > 0) {
                        switchTrayTab('select');
                        selectTrayItem(uploaded[0].id);
                    }
                    input.value = '';
                };

                input.addEventListener('change', (e) => handleFiles(e.target.files));
                zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('border-emerald-500', 'bg-emerald-50/40'); });
                zone.addEventListener('dragleave', () => zone.classList.remove('border-emerald-500', 'bg-emerald-50/40'));
                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    zone.classList.remove('border-emerald-500', 'bg-emerald-50/40');
                    handleFiles(e.dataTransfer?.files);
                });
            };
            bindDropzone('gal-dropzone', 'gal-file-input', false);
            bindDropzone('tray-dropzone', 'tray-upload-input', true);

            const token = window.TravelerAuth.getToken();
            const user = window.TravelerAuth.getUser();

            if (!token || !user || user.role !== 'admin') {
                document.getElementById('admin-forbidden').classList.remove('hidden');
                return;
            }

            document.getElementById('admin-shell').classList.remove('hidden');

            const serverTab = @js($initialAdminTab ?? null);
            const pathTabMatch = window.location.pathname.match(/^\/admin\/([a-z0-9_-]+)$/i);
            const hashTabMatch = window.location.hash.match(/tab=([a-z0-9_-]+)/i);
            const restoredTab = serverTab || pathTabMatch?.[1] || hashTabMatch?.[1] || localStorage.getItem('traveler_admin_active_tab') || 'overview';
            switchAdminTab(restoredTab, false);
            const restoredSubtab = localStorage.getItem('traveler_admin_settings_subtab') || 'general';
            switchSettingsSubtab(restoredSubtab);
            document.getElementById('admin-user-badge').textContent = `Admin: ${user.name}`;
            const adminDropName = document.getElementById('admin-dropdown-user-name');
            const adminDropEmail = document.getElementById('admin-dropdown-user-email');
            if (adminDropName) adminDropName.textContent = user.name || user.username || 'Admin';
            if (adminDropEmail) adminDropEmail.textContent = user.email || '';

            const rawAdminAvatar = (user.effective_avatar_url || user.avatar_url || '').trim();
            const resolvedAdminAvatar = !rawAdminAvatar
                ? '/images/default-avatar.svg'
                : (/^(https?:\/\/|\/|data:)/i.test(rawAdminAvatar) ? rawAdminAvatar : '/' + rawAdminAvatar);
            const adminAvatarImg = document.getElementById('admin-avatar-img');
            const adminDropAvatarImg = document.getElementById('admin-dropdown-avatar-img');
            if (adminAvatarImg) adminAvatarImg.src = resolvedAdminAvatar;
            if (adminDropAvatarImg) adminDropAvatarImg.src = resolvedAdminAvatar;

            const adminAvatarBtn = document.getElementById('admin-avatar-btn');
            const adminDropdown = document.getElementById('admin-user-dropdown');
            adminAvatarBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = adminDropdown.classList.toggle('hidden');
                adminAvatarBtn.setAttribute('aria-expanded', String(!isHidden));
            });
            document.addEventListener('click', (e) => {
                if (adminDropdown && !adminDropdown.classList.contains('hidden') && !adminDropdown.contains(e.target) && !adminAvatarBtn?.contains(e.target)) {
                    adminDropdown.classList.add('hidden');
                    adminAvatarBtn?.setAttribute('aria-expanded', 'false');
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && adminDropdown && !adminDropdown.classList.contains('hidden')) {
                    adminDropdown.classList.add('hidden');
                    adminAvatarBtn?.setAttribute('aria-expanded', 'false');
                }
            });

            await Promise.allSettled([
                loadOverview(),
                loadAdminDestinations(),
                loadAdminPackages(),
                loadAdminBookings(),
                loadAdminEvents(),
                loadAdminPreBookings(),
                loadCancelledRefunds(),
                loadAdminTourists(),
                loadAdminWishlists(),
                loadAdminSubscribers(),
                loadAdminReviews(),
                loadAdminOffers(),
                loadPromoOptionsAndList(),
                loadAdminExpenses(),
                loadAdminNotices(),
                loadAdminInquiries(),
                loadAdminActivity(),
                loadAdminMedia(),
                loadAdminSettings(),
            ]);
        });
    </script>

    {{-- Interactive Bangla User Manual Flipbook Modal --}}
    @include('partials.manual-flipbook')
@endsection
