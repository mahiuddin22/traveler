@extends('layouts.app', ['title' => 'Login — Traveler'])

@section('content')
    <section class="mx-auto max-w-md px-4 py-10 sm:px-6 sm:py-16">
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-600 text-base font-bold text-white shadow-xs">
                    T
                </span>
                <h1 data-i18n="auth_welcome" class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Welcome back</h1>
                <p id="auth-subtitle" data-i18n="auth_subtitle" class="mt-1 text-xs text-slate-500">Sign in to continue your booking or manage trips.</p>
            </div>

            <div class="mt-6 grid grid-cols-2 rounded-2xl bg-stone-100 p-1 text-xs font-semibold">
                <button id="tab-login" type="button" data-i18n="btn_sign_in" onclick="switchAuthTab('login')" class="rounded-xl bg-white py-2 text-slate-900 shadow-xs transition">
                    Sign In
                </button>
                <button id="tab-register" type="button" data-i18n="btn_create_account" onclick="switchAuthTab('register')" class="rounded-xl py-2 text-slate-500 transition hover:text-slate-900">
                    Create Account
                </button>
            </div>

            <p id="auth-alert" class="mt-4 hidden rounded-2xl px-3.5 py-2.5 text-xs"></p>
            <div id="resend-verification-wrap" class="mt-2 hidden text-center">
                <button id="resend-verification-btn" type="button" class="text-xs font-semibold text-emerald-700 underline hover:text-emerald-800">
                    Resend verification email
                </button>
            </div>

            {{-- Login Form --}}
            <form id="login-form" class="mt-5 space-y-4">
                <div>
                    <label for="login-identifier" data-i18n="lbl_identifier" class="block text-xs font-medium text-slate-700">Email (or Admin Username)</label>
                    <input
                        id="login-identifier"
                        type="text"
                        required
                        autocomplete="username"
                        placeholder="arafat@traveler.test"
                        class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="login-password" data-i18n="lbl_password" class="block text-xs font-medium text-slate-700">Password</label>
                    <input
                        id="login-password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <button type="submit" data-i18n="btn_sign_in" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    Sign In
                </button>
            </form>

            {{-- Register Form --}}
            <form id="register-form" class="mt-5 hidden space-y-4">
                <div>
                    <label for="reg-name" data-i18n="lbl_full_name" class="block text-xs font-medium text-slate-700">Full Name</label>
                    <input id="reg-name" type="text" required placeholder="Arafat Rahman" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label for="reg-email" data-i18n="lbl_email" class="block text-xs font-medium text-slate-700">Email</label>
                    <input id="reg-email" type="email" required placeholder="you@example.com" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label for="reg-phone" data-i18n="lbl_phone" class="block text-xs font-medium text-slate-700">Phone (Optional)</label>
                    <input id="reg-phone" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label for="reg-password" data-i18n="lbl_password" class="block text-xs font-medium text-slate-700">Password</label>
                    <input id="reg-password" type="password" required minlength="6" placeholder="At least 6 characters" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <button type="submit" data-i18n="btn_create_account" class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    Create Account
                </button>
            </form>

            {{-- Tourist-Only Google Sign-In --}}
            <div class="mt-5">
                <div class="relative flex items-center justify-center">
                    <div class="w-full border-t border-stone-200"></div>
                    <span class="bg-white px-3 text-[11px] font-medium uppercase tracking-wider text-slate-400">or</span>
                    <div class="w-full border-t border-stone-200"></div>
                </div>
                <a
                    id="google-login-btn"
                    href="{{ route('auth.google') }}"
                    class="mt-4 flex w-full items-center justify-center gap-2.5 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-emerald-300 hover:bg-stone-50"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                    </svg>
                    <span data-i18n="btn_google_signin">Continue with Google</span>
                </a>
                <p data-i18n="google_tourist_only" class="mt-2 text-center text-[11px] text-slate-400">
                    Google sign-in is available for tourist accounts only.
                </p>
            </div>

            @if (($siteSettings['show_demo_login'] ?? '1') === '1')
                <div id="demo-login-box" class="mt-5 rounded-2xl border border-stone-200 bg-stone-50/80 p-3.5">
                    <p class="text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500">One-Click Demo Access</p>
                    <div class="mt-2.5 grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            onclick="loginWithDemo('arafat@traveler.test', 'password')"
                            class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100"
                        >
                            Demo User
                        </button>
                        <button
                            type="button"
                            onclick="loginWithDemo('admin@traveler.test', 'password')"
                            class="rounded-xl border border-slate-300 bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-slate-800"
                        >
                            Demo Admin
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <script>
        function getSafeRedirectTarget(user = null) {
            const params = new URLSearchParams(window.location.search);
            const target = params.get('redirect');
            if (target && target.startsWith('/') && !target.startsWith('//')) {
                return target;
            }
            const activeUser = user || window.TravelerAuth?.getUser?.();
            if (activeUser && activeUser.role === 'admin') {
                return '/admin';
            }
            return '/';
        }

        function switchAuthTab(tab) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const alertEl = document.getElementById('auth-alert');
            const demoBox = document.getElementById('demo-login-box');

            alertEl.classList.add('hidden');

            if (tab === 'register') {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                demoBox?.classList.add('hidden');
                tabRegister.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                tabRegister.classList.remove('text-slate-500');
                tabLogin.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                tabLogin.classList.add('text-slate-500');
            } else {
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                demoBox?.classList.remove('hidden');
                tabLogin.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                tabLogin.classList.remove('text-slate-500');
                tabRegister.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                tabRegister.classList.add('text-slate-500');
            }
        }

        function showAuthAlert(message, isError = true) {
            const el = document.getElementById('auth-alert');
            el.textContent = message;
            el.className = 'mt-4 rounded-2xl px-3.5 py-2.5 text-xs ' + (isError ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const googleBtn = document.getElementById('google-login-btn');
            if (googleBtn && params.get('redirect')) {
                googleBtn.href = "{{ route('auth.google') }}?redirect=" + encodeURIComponent(getSafeRedirectTarget());
            }
            if (params.get('verified') === '1') {
                showAuthAlert('Email verified successfully! You can now sign in.', false);
            } else if (params.get('google_error')) {
                showAuthAlert(params.get('google_error'), true);
            } else if ("{{ session('google_error') }}") {
                showAuthAlert("{{ session('google_error') }}", true);
            }
            if (params.get('redirect')) {
                document.getElementById('auth-subtitle').textContent = 'Please sign in to complete your package checkout.';
            }

            if (window.TravelerAuth.isLoggedIn()) {
                window.location.href = getSafeRedirectTarget();
            }
        });

        function loginWithDemo(identifier, password) {
            switchAuthTab('login');
            document.getElementById('login-identifier').value = identifier;
            document.getElementById('login-password').value = password;
            document.getElementById('login-form')?.requestSubmit();
        }

        let pendingVerificationEmail = '';

        document.getElementById('resend-verification-btn')?.addEventListener('click', async () => {
            const email = pendingVerificationEmail || document.getElementById('login-identifier').value.trim();
            if (!email) return;
            const res = await fetch('/api/auth/resend-verification', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email })
            });
            const json = await res.json();
            showAuthAlert(json.message || 'Verification email sent.', !json.success);
        });

        document.getElementById('login-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            document.getElementById('resend-verification-wrap')?.classList.add('hidden');
            const res = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    identifier: document.getElementById('login-identifier').value.trim(),
                    password: document.getElementById('login-password').value
                })
            });
            const json = await res.json();
            if (!json.success) {
                showAuthAlert(json.message || 'Sign in failed.');
                if (json.data?.requires_verification) {
                    pendingVerificationEmail = json.data.email || '';
                    document.getElementById('resend-verification-wrap')?.classList.remove('hidden');
                }
                return;
            }
            window.TravelerAuth.setSession(json.data.token, json.data.user);
            showAuthAlert('Signed in! Redirecting...', false);
            window.location.href = getSafeRedirectTarget(json.data.user);
        });

        document.getElementById('register-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('reg-email').value.trim();
            const res = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    name: document.getElementById('reg-name').value.trim(),
                    email,
                    phone: document.getElementById('reg-phone').value.trim() || null,
                    password: document.getElementById('reg-password').value
                })
            });
            const json = await res.json();
            if (!json.success) {
                showAuthAlert(json.message || 'Registration failed.');
                return;
            }
            if (json.data?.requires_verification) {
                pendingVerificationEmail = email;
                switchAuthTab('login');
                document.getElementById('login-identifier').value = email;
                showAuthAlert(json.message || 'Account created! Please check your email to verify your account before signing in.', false);
                document.getElementById('resend-verification-wrap')?.classList.remove('hidden');
                return;
            }
            window.TravelerAuth.setSession(json.data.token, json.data.user);
            showAuthAlert('Account created! Redirecting...', false);
            window.location.href = getSafeRedirectTarget();
        });
    </script>
@endsection
