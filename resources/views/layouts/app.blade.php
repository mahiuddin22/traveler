<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Traveler — Curated Journeys Across Bangladesh' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen bg-stone-50 text-slate-800 antialiased selection:bg-emerald-200 selection:text-emerald-950" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
    <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-sm">
                    T
                </span>
                <div class="min-w-0">
                    <span class="block truncate text-base font-bold tracking-tight text-slate-900">Traveler</span>
                    <span class="hidden truncate text-[11px] font-medium text-slate-500 sm:block">Lightweight &amp; API-First</span>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('home') }}#destinations" class="transition hover:text-emerald-700">Destinations</a>
                <a href="{{ route('home') }}#packages" class="transition hover:text-emerald-700">Packages</a>
                <a href="{{ route('home') }}#reviews" class="transition hover:text-emerald-700">Reviews</a>
                <a href="/api/v1/health" target="_blank" class="rounded-full border border-stone-200 px-3 py-1 text-xs font-semibold text-slate-600 transition hover:border-emerald-300 hover:text-emerald-700">
                    API v1
                </a>
            </nav>

            {{-- Top-right Auth State (375px mobile, 768px tablet, 1280px+ desktop) --}}
            <div class="relative flex shrink-0 items-center gap-2">
                <a
                    id="header-login-btn"
                    href="{{ route('login') }}"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                >
                    Login
                </a>

                <div id="header-user-menu" class="relative hidden">
                    <button
                        id="header-avatar-btn"
                        type="button"
                        aria-expanded="false"
                        aria-haspopup="true"
                        class="flex items-center gap-2 rounded-full border border-stone-200 bg-white p-1 pr-2.5 text-left transition hover:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                    >
                        <img
                            id="header-avatar-img"
                            src=""
                            alt="User avatar"
                            class="hidden h-7 w-7 rounded-full object-cover"
                        >
                        <span
                            id="header-avatar-initials"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white"
                        >
                            U
                        </span>
                        <span id="header-user-name" class="hidden max-w-[110px] truncate text-xs font-semibold text-slate-800 sm:inline">
                            Traveler
                        </span>
                        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div
                        id="header-user-dropdown"
                        class="absolute right-0 mt-2 hidden w-56 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-stone-200 bg-white p-1.5 shadow-lg ring-1 ring-black/5"
                        role="menu"
                    >
                        <div class="border-b border-stone-100 px-3 py-2">
                            <p id="dropdown-user-name" class="truncate text-xs font-bold text-slate-900">Traveler</p>
                            <p id="dropdown-user-email" class="truncate text-[11px] text-slate-500"></p>
                        </div>
                        <a href="/dashboard" class="mt-1 flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                            My Dashboard
                        </a>
                        <a href="/dashboard#profile" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                            Edit Profile
                        </a>
                        <a href="/dashboard#history" class="flex items-center rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-stone-50 hover:text-emerald-700" role="menuitem">
                            Tour History
                        </a>
                        <a id="dropdown-admin-link" href="/admin" class="hidden items-center rounded-xl px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50" role="menuitem">
                            Admin Panel
                        </a>
                        <div class="my-1 border-t border-stone-100"></div>
                        <button
                            id="header-logout-btn"
                            type="button"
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

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-slate-500 sm:flex-row sm:px-6">
            <p>&copy; {{ date('Y') }} Traveler. Built with Laravel, Tailwind CSS &amp; API-first architecture.</p>
            <div class="flex items-center gap-4">
                <span>Promo Codes: <strong class="font-semibold text-emerald-700">WELCOME10</strong> · <strong class="font-semibold text-emerald-700">TRAVEL500</strong></span>
            </div>
        </div>
    </footer>

    <script>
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
                this.renderHeader();
            },

            clearSession() {
                localStorage.removeItem(this.TOKEN_KEY);
                localStorage.removeItem(this.USER_KEY);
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
                    userMenu.classList.remove('hidden');

                    if (adminLinkEl) {
                        adminLinkEl.classList.toggle('hidden', user.role !== 'admin');
                        adminLinkEl.classList.toggle('flex', user.role === 'admin');
                    }

                    userNameEl.textContent = user.name || user.username || 'Traveler';
                    dropNameEl.textContent = user.name || user.username || 'Traveler';
                    dropEmailEl.textContent = user.email || '';

                    if (user.avatar_url) {
                        avatarImg.src = user.avatar_url;
                        avatarImg.classList.remove('hidden');
                        avatarInitials.classList.add('hidden');
                    } else {
                        avatarImg.classList.add('hidden');
                        avatarInitials.classList.remove('hidden');
                        avatarInitials.textContent = this.getInitials(user.name || user.username).toUpperCase();
                    }
                } else {
                    loginBtn.classList.remove('hidden');
                    userMenu.classList.add('hidden');
                }
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.TravelerAuth.renderHeader();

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

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && dropdown && !dropdown.classList.contains('hidden')) {
                    dropdown.classList.add('hidden');
                    avatarBtn?.setAttribute('aria-expanded', 'false');
                }
            });

            logoutBtn?.addEventListener('click', () => {
                window.TravelerAuth.clearSession();
                dropdown?.classList.add('hidden');
                window.location.href = '/';
            });
        });
    </script>
</body>
</html>
