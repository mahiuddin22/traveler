@extends('layouts.app', ['title' => 'My Dashboard — Traveler'])

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">
                    Traveler Account
                </span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Manage your profile, promo codes, and tour bookings.</p>
            </div>
            <a href="{{ route('home') }}#packages" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                + Book New Trip
            </a>
        </div>

        {{-- Overview Cards --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Total Trips</p>
                <p id="stat-total-trips" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                <p class="mt-1 text-xs text-slate-400">All recorded bookings</p>
            </div>

            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Active Bookings</p>
                <p id="stat-active-bookings" class="mt-2 text-3xl font-bold text-emerald-700">0</p>
                <p class="mt-1 text-xs text-slate-400">Pending &amp; confirmed trips</p>
            </div>

            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Available Promo Codes</p>
                <p id="stat-promos-count" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                <div id="dashboard-promos-list" class="mt-2 flex flex-wrap gap-1.5"></div>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            {{-- Profile Edit Section --}}
            <div id="profile" class="lg:col-span-4">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                    <h2 class="text-lg font-bold text-slate-900">Edit Profile</h2>
                    <p class="mt-1 text-xs text-slate-500">Update your display name, phone number, or avatar URL.</p>

                    <form id="profile-form" class="mt-5 space-y-4">
                        <div>
                            <label for="profile-name" class="block text-xs font-medium text-slate-700">Full Name</label>
                            <input
                                id="profile-name"
                                type="text"
                                required
                                class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                            >
                        </div>

                        <div>
                            <label for="profile-phone" class="block text-xs font-medium text-slate-700">Phone</label>
                            <input
                                id="profile-phone"
                                type="text"
                                placeholder="+88017..."
                                class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                            >
                        </div>

                        <div>
                            <label for="profile-avatar" class="block text-xs font-medium text-slate-700">Avatar URL</label>
                            <input
                                id="profile-avatar"
                                type="url"
                                placeholder="https://..."
                                class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                            >
                        </div>

                        <p id="profile-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                        <button type="submit" class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Save Profile
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tour History & Bookings List --}}
            <div id="history" class="lg:col-span-8">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Tour History &amp; Bookings</h2>
                            <p class="mt-1 text-xs text-slate-500">Your recent reservations and applied promo discounts.</p>
                        </div>
                    </div>

                    <div id="bookings-empty" class="mt-6 hidden rounded-2xl border border-dashed border-stone-200 p-8 text-center">
                        <p class="text-sm font-medium text-slate-600">No bookings yet.</p>
                        <a href="{{ route('home') }}#packages" class="mt-3 inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                            Explore Packages
                        </a>
                    </div>

                    {{-- Mobile Cards (375px) --}}
                    <div id="bookings-mobile-list" class="mt-5 space-y-3 md:hidden"></div>

                    {{-- Tablet & Desktop Table (768px / 1280px+) --}}
                    <div id="bookings-table-wrap" class="mt-5 hidden overflow-x-auto md:block">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-stone-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="pb-3 pr-3">Booking Code</th>
                                    <th class="pb-3 pr-3">Package</th>
                                    <th class="pb-3 pr-3">Travel Date</th>
                                    <th class="pb-3 pr-3">Travelers</th>
                                    <th class="pb-3 pr-3">Promo</th>
                                    <th class="pb-3 pr-3">Final Total</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody id="bookings-table-body" class="divide-y divide-stone-100"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function statusBadgeClass(status) {
            switch ((status || '').toLowerCase()) {
                case 'confirmed':
                    return 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200';
                case 'cancelled':
                    return 'bg-rose-50 text-rose-700 ring-1 ring-rose-200';
                default:
                    return 'bg-amber-50 text-amber-800 ring-1 ring-amber-200';
            }
        }

        function formatDate(iso) {
            if (!iso) return '—';
            return String(iso).slice(0, 10);
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        async function loadDashboard() {
            const token = window.TravelerAuth.getToken();
            if (!token) {
                window.location.href = '/login?redirect=/dashboard';
                return;
            }

            // Populate profile form from current cached user first
            const cachedUser = window.TravelerAuth.getUser();
            if (cachedUser) {
                document.getElementById('profile-name').value = cachedUser.name || '';
                document.getElementById('profile-phone').value = cachedUser.phone || '';
                document.getElementById('profile-avatar').value = cachedUser.avatar_url || '';
            }

            // Fetch fresh profile + dashboard data in parallel
            const [meRes, dashRes] = await Promise.all([
                fetch('/api/auth/me', { headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } }),
                fetch('/api/dashboard', { headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } }),
            ]);

            if (meRes.status === 401 || dashRes.status === 401) {
                window.TravelerAuth.clearSession();
                window.location.href = '/login?redirect=/dashboard';
                return;
            }

            const meJson = await meRes.json();
            if (meJson.success && meJson.data?.user) {
                window.TravelerAuth.setSession(token, meJson.data.user);
                document.getElementById('profile-name').value = meJson.data.user.name || '';
                document.getElementById('profile-phone').value = meJson.data.user.phone || '';
                document.getElementById('profile-avatar').value = meJson.data.user.avatar_url || '';
            }

            const dashJson = await dashRes.json();
            if (!dashJson.success) return;

            const { overview, promos, bookings } = dashJson.data;

            document.getElementById('stat-total-trips').textContent = overview.total_trips ?? 0;
            document.getElementById('stat-active-bookings').textContent = overview.active_bookings ?? 0;
            document.getElementById('stat-promos-count').textContent = overview.available_promos_count ?? 0;

            const promosList = document.getElementById('dashboard-promos-list');
            promosList.innerHTML = (promos || []).slice(0, 4).map((p) => {
                const label = p.discount_type === 'percent' ? `${Number(p.discount_value)}%` : `৳${Number(p.discount_value)}`;
                const personalTag = p.target_user_id ? ' · Personal' : '';
                return `<span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200">${escapeHtml(p.code)} (${label}${personalTag})</span>`;
            }).join('');

            const emptyEl = document.getElementById('bookings-empty');
            const mobileList = document.getElementById('bookings-mobile-list');
            const tableBody = document.getElementById('bookings-table-body');
            const tableWrap = document.getElementById('bookings-table-wrap');

            if (!bookings || bookings.length === 0) {
                emptyEl.classList.remove('hidden');
                mobileList.innerHTML = '';
                tableWrap.classList.add('hidden');
                return;
            }

            emptyEl.classList.add('hidden');

            mobileList.innerHTML = bookings.map((b) => {
                const code = escapeHtml(b.booking_code || ('TRV-' + String(b.id).padStart(6, '0')));
                const pkgTitle = escapeHtml(b.package?.title || 'Package');
                const promo = b.promo_code ? `<span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">${escapeHtml(b.promo_code)}</span>` : '<span class="text-slate-400">—</span>';
                return `
                    <div class="rounded-2xl border border-stone-200 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-slate-900">${code}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ${statusBadgeClass(b.status)}">${escapeHtml(b.status)}</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-slate-900">${pkgTitle}</p>
                        <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-500">
                            <span>Date: <strong class="text-slate-700">${formatDate(b.travel_date)}</strong></span>
                            <span>Travelers: <strong class="text-slate-700">${b.travelers_count}</strong></span>
                            <span>Promo: ${promo}</span>
                            <span>Total: <strong class="text-slate-900">৳${Number(b.final_total).toLocaleString()}</strong></span>
                        </div>
                    </div>
                `;
            }).join('');

            tableBody.innerHTML = bookings.map((b) => {
                const code = escapeHtml(b.booking_code || ('TRV-' + String(b.id).padStart(6, '0')));
                const pkgTitle = escapeHtml(b.package?.title || 'Package');
                const promo = b.promo_code ? `<span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">${escapeHtml(b.promo_code)}</span>` : '<span class="text-slate-400">—</span>';
                return `
                    <tr>
                        <td class="py-3 pr-3 font-mono font-semibold text-slate-900">${code}</td>
                        <td class="py-3 pr-3 font-medium text-slate-800">${pkgTitle}</td>
                        <td class="py-3 pr-3 text-slate-600">${formatDate(b.travel_date)}</td>
                        <td class="py-3 pr-3 text-slate-600">${b.travelers_count}</td>
                        <td class="py-3 pr-3">${promo}</td>
                        <td class="py-3 pr-3 font-bold text-slate-900">৳${Number(b.final_total).toLocaleString()}</td>
                        <td class="py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ${statusBadgeClass(b.status)}">${escapeHtml(b.status)}</span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        document.getElementById('profile-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = window.TravelerAuth.getToken();
            const feedback = document.getElementById('profile-feedback');

            const res = await fetch('/api/auth/me', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    name: document.getElementById('profile-name').value.trim(),
                    phone: document.getElementById('profile-phone').value.trim() || null,
                    avatar_url: document.getElementById('profile-avatar').value.trim() || null
                })
            });

            const json = await res.json();
            if (!json.success) {
                feedback.textContent = json.message || 'Could not update profile.';
                feedback.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                return;
            }

            window.TravelerAuth.setSession(token, json.data.user);
            feedback.textContent = json.message || 'Profile updated successfully.';
            feedback.className = 'rounded-xl bg-emerald-50 px-3 py-2 text-xs text-emerald-700';
        });

        document.addEventListener('DOMContentLoaded', loadDashboard);
    </script>
@endsection
