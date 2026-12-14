@extends('layouts.app', ['title' => 'My Dashboard — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span data-i18n="dash_account" class="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand ring-1 ring-emerald-200">
                    Traveler Account
                </span>
                <h1 data-i18n="my_dashboard" class="font-editorial mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">My Dashboard</h1>
                <p data-i18n="dash_subtitle" class="mt-1 text-xs text-slate-500 sm:text-sm">Everything about your trips, wishlist, notices, promos, reviews, and profile.</p>
            </div>
            <a href="{{ route('home') }}#packages" data-i18n="btn_book_trip" class="btn-brand inline-flex items-center justify-center rounded-2xl px-5 py-2.5 text-xs font-semibold shadow-xs transition">
                + Book New Trip
            </a>
        </div>

        {{-- Organized User Panel Quick Navigation Bar --}}
        <nav class="mt-6 flex flex-wrap gap-2 rounded-2xl border border-stone-200 bg-white p-2 text-xs font-semibold shadow-2xs">
            <a href="#notices" data-i18n="dash_notice_board" class="rounded-xl bg-brand-soft px-3.5 py-2 text-brand transition hover:opacity-90">Official Notice Board</a>
            <a href="#history" data-i18n="dash_tour_history" class="rounded-xl px-3.5 py-2 text-slate-600 transition hover:bg-stone-100 hover:text-slate-900">Tour History &amp; Bookings</a>
            <a href="#wishlist" data-i18n="dash_wishlist_title" class="rounded-xl px-3.5 py-2 text-slate-600 transition hover:bg-stone-100 hover:text-slate-900">Saved Wishlist</a>
            <a href="#rate-tour" data-i18n="dash_rate_short" class="rounded-xl px-3.5 py-2 text-slate-600 transition hover:bg-stone-100 hover:text-slate-900">Rate Completed Tour</a>
            <a href="#my-inquiries" data-i18n="dash_inquiries_title" class="rounded-xl px-3.5 py-2 text-slate-600 transition hover:bg-stone-100 hover:text-slate-900">My Inquiries</a>
            <a href="#profile" data-i18n="dash_edit_profile" class="rounded-xl px-3.5 py-2 text-slate-600 transition hover:bg-stone-100 hover:text-slate-900">Edit Profile</a>
        </nav>

        {{-- Overview Cards --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p data-i18n="dash_total_trips" class="text-xs font-medium text-slate-500">Total Trips</p>
                <p id="stat-total-trips" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                <p class="mt-1 text-[11px] text-slate-400">All recorded bookings</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p data-i18n="dash_active_bookings" class="text-xs font-medium text-slate-500">Active Bookings</p>
                <p id="stat-active-bookings" class="mt-2 text-3xl font-bold text-brand">0</p>
                <p class="mt-1 text-[11px] text-slate-400">Pending &amp; confirmed</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p data-i18n="dash_completed_tours" class="text-xs font-medium text-slate-500">Completed Tours</p>
                <p id="stat-completed-trips" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                <p class="mt-1 text-[11px] text-slate-400">Finished journeys</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p data-i18n="dash_saved_wishlist" class="text-xs font-medium text-slate-500">Saved Wishlist</p>
                <p id="stat-wishlist-count" class="mt-2 text-3xl font-bold text-rose-600">0</p>
                <p class="mt-1 text-[11px] text-slate-400">Saved packages</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs">
                <p data-i18n="dash_available_promos" class="text-xs font-medium text-slate-500">Available Promos</p>
                <p id="stat-promos-count" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                <div id="dashboard-promos-list" class="mt-2 flex flex-wrap gap-1"></div>
            </div>
        </div>

        {{-- Dedicated Admin Notice Board --}}
        <div id="notices" class="mt-8 rounded-3xl border border-brand bg-brand-soft p-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p data-i18n="dash_notice_board" class="text-[11px] font-bold uppercase tracking-widest text-brand">Official Notice Board</p>
                    <h2 data-i18n="dash_announcements" class="font-editorial text-2xl font-bold text-slate-900">Announcements &amp; Travel Alerts</h2>
                </div>
            </div>
            <div id="dashboard-notices-list" class="mt-4 grid gap-3 md:grid-cols-2">
                <p class="text-xs text-slate-500">Loading notices...</p>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            {{-- Profile Edit & Photo Upload Section --}}
            <div id="profile" class="lg:col-span-4">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center gap-3.5">
                        <img
                            id="profile-avatar-preview"
                            src="/images/default-avatar.svg"
                            onerror="this.onerror=null;this.src='/images/default-avatar.svg';"
                            alt="Profile avatar"
                            class="h-14 w-14 rounded-2xl border border-stone-200 object-cover"
                        >
                        <div>
                            <h2 data-i18n="dash_edit_profile" class="text-lg font-bold text-slate-900">Edit Profile</h2>
                            <p class="text-xs text-slate-500">Upload photo, WhatsApp &amp; contact info.</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-2xl border border-dashed border-stone-200 bg-stone-50 p-3">
                        <label for="profile-photo-file" data-i18n="lbl_upload_photo" class="block text-xs font-semibold text-slate-700">Upload Profile Photo</label>
                        <input id="profile-photo-file" type="file" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-emerald-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-emerald-700">
                    </div>

                    <form id="profile-form" class="mt-4 space-y-3.5">
                        <div>
                            <label for="profile-name" data-i18n="lbl_full_name" class="block text-xs font-medium text-slate-700">Full Name</label>
                            <input id="profile-name" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm outline-none focus:border-emerald-500">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="profile-phone" data-i18n="lbl_phone" class="block text-xs font-medium text-slate-700">Phone</label>
                                <input id="profile-phone" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label for="profile-whatsapp" data-i18n="lbl_whatsapp" class="block text-xs font-medium text-slate-700">WhatsApp Number</label>
                                <input id="profile-whatsapp" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                            </div>
                        </div>
                        <div>
                            <label for="profile-avatar" data-i18n="lbl_avatar_url" class="block text-xs font-medium text-slate-700">Avatar URL (Optional)</label>
                            <input id="profile-avatar" type="text" placeholder="https://... (auto-uses Gmail/Default if empty)" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                        </div>
                        <p id="profile-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>
                        <button type="submit" data-i18n="btn_save_profile" class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Save Profile
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tour History & Bookings List --}}
            <div id="history" class="lg:col-span-8">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                    <h2 data-i18n="dash_tour_history" class="text-lg font-bold text-slate-900">Tour History &amp; Bookings</h2>
                    <p class="mt-1 text-xs text-slate-500">Your recent reservations and applied promo discounts.</p>

                    <div id="bookings-empty" class="mt-6 hidden rounded-2xl border border-dashed border-stone-200 p-8 text-center">
                        <p class="text-sm font-medium text-slate-600">No bookings yet.</p>
                        <a href="{{ route('home') }}#packages" class="btn-brand mt-3 inline-flex rounded-xl px-4 py-2 text-xs font-semibold">Explore Packages</a>
                    </div>

                    <div id="bookings-mobile-list" class="mt-5 space-y-3 md:hidden"></div>

                    <div id="bookings-table-wrap" class="mt-5 hidden overflow-x-auto md:block">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-stone-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th data-i18n="tbl_booking_code" class="pb-3 pr-3">Booking Code</th>
                                    <th data-i18n="tbl_package" class="pb-3 pr-3">Package</th>
                                    <th data-i18n="tbl_travel_date" class="pb-3 pr-3">Travel Date</th>
                                    <th data-i18n="tbl_travelers" class="pb-3 pr-3">Travelers</th>
                                    <th data-i18n="tbl_promo" class="pb-3 pr-3">Promo</th>
                                    <th data-i18n="tbl_final_total" class="pb-3 pr-3">Final Total</th>
                                    <th data-i18n="tbl_status" class="pb-3 pr-3">Status</th>
                                    <th class="pb-3 pr-3">Tour Details</th>
                                    <th class="pb-3">Payment</th>
                                </tr>
                            </thead>
                            <tbody id="bookings-table-body" class="divide-y divide-stone-100"></tbody>
                        </table>
                    </div>
                    <div id="bookings-pagination" class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs"></div>
                </div>
            </div>
        </div>

        {{-- Saved Wishlist, My Reviews & My Inquiries --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            <div id="wishlist" class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs lg:col-span-5">
                <h2 data-i18n="dash_wishlist_title" class="text-lg font-bold text-slate-900">Saved Wishlist</h2>
                <p class="mt-1 text-xs text-slate-500">Packages you bookmarked for your next escape.</p>
                <div id="dashboard-wishlist" class="mt-4 space-y-3">
                    <p class="text-xs text-slate-400">No saved packages yet.</p>
                </div>
            </div>

            <div id="rate-tour" class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs lg:col-span-4">
                <h2 data-i18n="dash_rate_title" class="text-lg font-bold text-slate-900">Rate Completed Tour &amp; Experience</h2>
                <p class="mt-1 text-[11px] text-slate-500">Available once per booked package after the tour date has passed. Submitted reviews cannot be edited or deleted.</p>

                <div id="rate-tour-empty" class="mt-4 hidden rounded-2xl border border-dashed border-stone-200 bg-stone-50 p-4 text-xs text-slate-500">
                    No eligible past-date tours pending review right now.
                </div>

                <form id="dashboard-review-form" class="mt-4 hidden space-y-2.5 text-xs">
                    <select id="dash-rev-pkg" required class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 outline-none"></select>
                    <div class="grid grid-cols-2 gap-2">
                        <select id="dash-rev-rating" required class="rounded-xl border border-stone-200 bg-white px-3 py-2 outline-none">
                            <option value="5">★★★★★ (5/5)</option>
                            <option value="4">★★★★☆ (4/5)</option>
                            <option value="3">★★★☆☆ (3/5)</option>
                            <option value="2">★★☆☆☆ (2/5)</option>
                            <option value="1">★☆☆☆☆ (1/5)</option>
                        </select>
                        <input id="dash-rev-tag" type="text" placeholder="Highlight (e.g. Sunrise)" class="rounded-xl border border-stone-200 px-3 py-2 outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <input id="dash-rev-photo" type="text" placeholder="Trip Photo URL (optional)" class="w-full rounded-xl border border-stone-200 px-3 py-2 outline-none">
                        <input id="dash-rev-photo-file" type="file" accept="image/*" class="block w-full text-[11px] text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-white hover:file:bg-emerald-700">
                    </div>
                    <textarea id="dash-rev-comment" rows="2" required placeholder="Share your tour experience..." class="w-full rounded-xl border border-stone-200 px-3 py-2 outline-none"></textarea>
                    <button type="submit" class="btn-brand w-full rounded-xl py-2 font-semibold">Submit One-Time Review</button>
                </form>

                <h3 class="mt-6 text-xs font-bold uppercase tracking-wider text-slate-400">My Submitted Reviews (Locked)</h3>
                <div id="dashboard-reviews" class="mt-2.5 space-y-2.5">
                    <p class="text-xs text-slate-400">No reviews posted yet.</p>
                </div>
            </div>

            <div id="my-inquiries" class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs lg:col-span-3">
                <h2 data-i18n="dash_inquiries_title" class="text-lg font-bold text-slate-900">My Inquiries</h2>
                <p class="mt-1 text-xs text-slate-500">Status of your contact requests.</p>
                <div id="dashboard-inquiries" class="mt-4 space-y-3">
                    <p class="text-xs text-slate-400">No inquiries submitted yet.</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function statusBadgeClass(status) {
            switch ((status || '').toLowerCase()) {
                case 'confirmed':
                case 'completed':
                    return 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200';
                case 'cancelled':
                    return 'bg-rose-50 text-rose-700 ring-1 ring-rose-200';
                default:
                    return 'bg-amber-50 text-amber-800 ring-1 ring-amber-200';
            }
        }

        function formatDate(iso) {
            return iso ? String(iso).slice(0, 10) : '—';
        }

        function renderDashBookingsPage(page) {
            const all = window._dashBookings || [];
            const perPage = 8;
            const totalPages = Math.max(1, Math.ceil(all.length / perPage));
            const cur = Math.min(Math.max(1, page), totalPages);
            const slice = all.slice((cur - 1) * perPage, cur * perPage);

            const mobileList = document.getElementById('bookings-mobile-list');
            const tableBody = document.getElementById('bookings-table-body');
            const pagerEl = document.getElementById('bookings-pagination');

            mobileList.innerHTML = slice.map((b) => {
                const canPay = b.payment_status !== 'paid' && b.status !== 'cancelled';
                const detailsUrl = b.tour_event?.slug
                    ? '/events/' + encodeURIComponent(b.tour_event.slug)
                    : (b.package?.slug ? '/packages/' + encodeURIComponent(b.package.slug) : '#');
                return `
                <div class="rounded-2xl border border-stone-200 p-4">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-bold text-slate-900">${escapeHtml(b.booking_code || ('TRV-' + b.id))}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ${statusBadgeClass(b.status)}">${escapeHtml(b.status)}</span>
                    </div>
                    <p class="mt-2 text-sm font-semibold text-slate-900">${escapeHtml(b.package?.title || 'Package')}</p>
                    <div class="mt-2 grid grid-cols-2 gap-1 text-xs text-slate-500">
                        <span>Date: ${formatDate(b.travel_date)}</span>
                        <span>Total: <strong>৳${Number(b.final_total).toLocaleString()}</strong></span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <a href="${detailsUrl}" class="rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">Tour Details &rarr;</a>
                        ${canPay ? `
                            <a href="/payment/bkash/checkout?type=booking&id=${b.id}" class="rounded-lg bg-pink-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-pink-700">Pay bKash</a>
                            <a href="/payment/sslcommerz/checkout?type=booking&id=${b.id}" class="rounded-lg bg-sky-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-sky-700">Pay SSLCommerz</a>
                        ` : `<span class="text-[11px] font-semibold text-emerald-700">Paid via ${escapeHtml(b.payment_method || 'gateway')}</span>`}
                    </div>
                </div>
            `}).join('');

            tableBody.innerHTML = slice.map((b) => {
                const canPay = b.payment_status !== 'paid' && b.status !== 'cancelled';
                const detailsUrl = b.tour_event?.slug
                    ? '/events/' + encodeURIComponent(b.tour_event.slug)
                    : (b.package?.slug ? '/packages/' + encodeURIComponent(b.package.slug) : '#');
                return `
                <tr>
                    <td class="py-3 pr-3 font-mono font-semibold text-slate-900">${escapeHtml(b.booking_code || ('TRV-' + b.id))}</td>
                    <td class="py-3 pr-3 font-medium text-slate-800">${escapeHtml(b.package?.title || 'Package')}</td>
                    <td class="py-3 pr-3 text-slate-600">${formatDate(b.travel_date)}</td>
                    <td class="py-3 pr-3 text-slate-600">${b.travelers_count}</td>
                    <td class="py-3 pr-3">${b.promo_code ? `<span class="rounded bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">${escapeHtml(b.promo_code)}</span>` : '—'}</td>
                    <td class="py-3 pr-3 font-bold text-slate-900">৳${Number(b.final_total).toLocaleString()}</td>
                    <td class="py-3 pr-3"><span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ${statusBadgeClass(b.status)}">${escapeHtml(b.status)}</span></td>
                    <td class="py-3 pr-3">
                        <a href="${detailsUrl}" class="inline-flex items-center whitespace-nowrap rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">Details &rarr;</a>
                    </td>
                    <td class="py-3">
                        ${canPay ? `
                            <div class="flex flex-wrap gap-1.5 whitespace-nowrap">
                                <a href="/payment/bkash/checkout?type=booking&id=${b.id}" class="rounded-lg bg-pink-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-pink-700">bKash</a>
                                <a href="/payment/sslcommerz/checkout?type=booking&id=${b.id}" class="rounded-lg bg-sky-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-sky-700">SSLCommerz</a>
                            </div>
                        ` : `<span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold capitalize text-emerald-700">${escapeHtml(b.payment_status || 'paid')}</span>`}
                    </td>
                </tr>
            `}).join('');

            if (pagerEl) {
                pagerEl.innerHTML = totalPages <= 1 ? '' : `
                    <span class="text-slate-500">Page ${cur} of ${totalPages} (${all.length} items)</span>
                    <div class="flex gap-1.5">
                        <button type="button" onclick="renderDashBookingsPage(${cur - 1})" ${cur <= 1 ? 'disabled' : ''} class="rounded-lg border border-stone-200 px-2.5 py-1 font-semibold disabled:opacity-40">Prev</button>
                        <button type="button" onclick="renderDashBookingsPage(${cur + 1})" ${cur >= totalPages ? 'disabled' : ''} class="rounded-lg border border-stone-200 px-2.5 py-1 font-semibold disabled:opacity-40">Next</button>
                    </div>
                `;
            }
        }

        function escapeHtml(str) {
            return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        async function removeWishlistItem(packageId) {
            const token = window.TravelerAuth.getToken();
            await fetch('/api/wishlists/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ package_id: packageId }),
            });
            loadDashboard();
        }

        async function loadDashboard() {
            const token = window.TravelerAuth.getToken();
            if (!token) {
                window.location.href = '/login?redirect=/dashboard';
                return;
            }

            const cachedUser = window.TravelerAuth.getUser();
            if (cachedUser) {
                document.getElementById('profile-name').value = cachedUser.name || '';
                document.getElementById('profile-phone').value = cachedUser.phone || '';
                document.getElementById('profile-whatsapp').value = cachedUser.whatsapp_number || '';
                document.getElementById('profile-avatar').value = cachedUser.avatar_url || '';
                document.getElementById('profile-avatar-preview').src = cachedUser.effective_avatar_url || cachedUser.avatar_url || '/images/default-avatar.svg';
            }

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
                document.getElementById('profile-whatsapp').value = meJson.data.user.whatsapp_number || '';
                document.getElementById('profile-avatar').value = meJson.data.user.avatar_url || '';
                document.getElementById('profile-avatar-preview').src = meJson.data.user.effective_avatar_url || meJson.data.user.avatar_url || '/images/default-avatar.svg';
            }

            const dashJson = await dashRes.json();
            if (!dashJson.success) return;

            const { overview, promos, bookings, wishlist, notices, my_reviews, reviewable_packages, inquiries } = dashJson.data;

            document.getElementById('stat-total-trips').textContent = overview.total_trips ?? 0;
            document.getElementById('stat-active-bookings').textContent = overview.active_bookings ?? 0;
            document.getElementById('stat-completed-trips').textContent = overview.completed_bookings ?? 0;
            document.getElementById('stat-wishlist-count').textContent = overview.wishlist_count ?? 0;
            document.getElementById('stat-promos-count').textContent = overview.available_promos_count ?? 0;

            document.getElementById('dashboard-promos-list').innerHTML = (promos || []).slice(0, 3).map((p) => {
                const label = p.discount_type === 'percent' ? `${Number(p.discount_value)}%` : `৳${Number(p.discount_value)}`;
                return `<span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">${escapeHtml(p.code)} (${label})</span>`;
            }).join('');

            // Notices
            const noticesEl = document.getElementById('dashboard-notices-list');
            noticesEl.innerHTML = (notices && notices.length)
                ? notices.map((n) => `
                    <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-900">${escapeHtml(n.title)}</span>
                            <span class="rounded-full bg-brand-soft px-2 py-0.5 text-[10px] font-bold uppercase text-brand">${escapeHtml(n.type)}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-600">${escapeHtml(n.message)}</p>
                    </div>
                `).join('')
                : '<p class="text-xs text-slate-500">No active notices from Admin.</p>';

            // Bookings
            const emptyEl = document.getElementById('bookings-empty');
            const mobileList = document.getElementById('bookings-mobile-list');
            const tableBody = document.getElementById('bookings-table-body');
            const tableWrap = document.getElementById('bookings-table-wrap');
            const pagerEl = document.getElementById('bookings-pagination');

            if (!bookings || bookings.length === 0) {
                emptyEl.classList.remove('hidden');
                mobileList.innerHTML = '';
                tableWrap.classList.add('hidden');
                if (pagerEl) pagerEl.innerHTML = '';
            } else {
                emptyEl.classList.add('hidden');
                tableWrap.classList.remove('hidden');
                window._dashBookings = bookings;
                renderDashBookingsPage(1);
            }

            // Wishlist
            const wishEl = document.getElementById('dashboard-wishlist');
            wishEl.innerHTML = (wishlist && wishlist.length)
                ? wishlist.map((w) => `
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-stone-200 p-3">
                        <div class="min-w-0">
                            <a href="/packages/${escapeHtml(w.package?.slug || '')}" class="block truncate text-xs font-bold text-slate-900 hover:text-brand">${escapeHtml(w.package?.title || 'Package')}</a>
                            <p class="text-[11px] text-slate-500">৳${Number(w.package?.price_per_person || 0).toLocaleString()} / person</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="/packages/${escapeHtml(w.package?.slug || '')}" class="btn-brand rounded-lg px-2.5 py-1 text-[11px] font-semibold">Book</a>
                            <button type="button" onclick="removeWishlistItem(${Number(w.package_id)})" class="rounded-lg border border-stone-200 px-2 py-1 text-[11px] text-rose-600 hover:bg-rose-50">Remove</button>
                        </div>
                    </div>
                `).join('')
                : '<p class="text-xs text-slate-400">No saved packages yet.</p>';

            // Reviewable Completed Past-Date Packages (One-time only)
            const revForm = document.getElementById('dashboard-review-form');
            const revEmpty = document.getElementById('rate-tour-empty');
            const revSelect = document.getElementById('dash-rev-pkg');
            if (reviewable_packages && reviewable_packages.length > 0) {
                revSelect.innerHTML = reviewable_packages.map((p) => `<option value="${p.id}">${escapeHtml(p.title)}</option>`).join('');
                revForm.classList.remove('hidden');
                revEmpty.classList.add('hidden');
            } else {
                revForm.classList.add('hidden');
                revEmpty.classList.remove('hidden');
            }

            // My Reviews (Locked — no edit/delete)
            const revEl = document.getElementById('dashboard-reviews');
            revEl.innerHTML = (my_reviews && my_reviews.length)
                ? my_reviews.map((r) => `
                    <div class="rounded-2xl border border-stone-200 p-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">${escapeHtml(r.package?.title || 'Package')}</span>
                            <span class="font-bold text-amber-600">★ ${r.rating}.0</span>
                        </div>
                        <p class="mt-1 text-slate-600">${escapeHtml(r.comment)}</p>
                    </div>
                `).join('')
                : '<p class="text-xs text-slate-400">No reviews posted yet.</p>';

            // My Inquiries
            const inqEl = document.getElementById('dashboard-inquiries');
            inqEl.innerHTML = (inquiries && inquiries.length)
                ? inquiries.map((q) => `
                    <div class="rounded-2xl border border-stone-200 p-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">${escapeHtml(q.subject || 'Inquiry')}</span>
                            <span class="rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-slate-700">${escapeHtml(q.status)}</span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-slate-500">${escapeHtml(q.message)}</p>
                    </div>
                `).join('')
                : '<p class="text-xs text-slate-400">No inquiries submitted yet.</p>';
        }

        document.getElementById('profile-photo-file')?.addEventListener('change', async (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const token = window.TravelerAuth.getToken();
            const fd = new FormData();
            fd.append('avatar', file);
            const res = await fetch('/api/auth/avatar', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                window.TravelerToast(json.message || 'Could not upload photo.', 'error');
                return;
            }
            window.TravelerAuth.setSession(token, json.data.user);
            document.getElementById('profile-avatar').value = json.data.user.avatar_url || '';
            document.getElementById('profile-avatar-preview').src = json.data.user.effective_avatar_url || '/images/default-avatar.svg';
            window.TravelerToast('Profile photo uploaded!', 'success');
        });

        document.getElementById('dash-rev-photo-file')?.addEventListener('change', async (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const token = window.TravelerAuth.getToken();
            const fd = new FormData();
            fd.append('image', file);
            fd.append('folder', 'reviews');
            const res = await fetch('/api/uploads/image', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                window.TravelerToast(json.message || 'Could not upload trip photo.', 'error');
                return;
            }
            document.getElementById('dash-rev-photo').value = json.data.url;
            window.TravelerToast('Trip photo uploaded!', 'success');
        });

        document.getElementById('dashboard-review-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = window.TravelerAuth.getToken();
            const res = await fetch('/api/v1/reviews', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({
                    package_id: Number(document.getElementById('dash-rev-pkg').value),
                    rating: Number(document.getElementById('dash-rev-rating').value),
                    highlight_tag: document.getElementById('dash-rev-tag').value.trim() || null,
                    photo_url: document.getElementById('dash-rev-photo').value.trim() || null,
                    comment: document.getElementById('dash-rev-comment').value.trim(),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                window.TravelerToast(json.message || 'Could not submit review.', 'error');
                return;
            }
            window.TravelerToast('Thank you! Your one-time tour review has been published.', 'success');
            e.target.reset();
            loadDashboard();
        });

        document.getElementById('profile-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = window.TravelerAuth.getToken();
            const feedback = document.getElementById('profile-feedback');

            const res = await fetch('/api/auth/me', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({
                    name: document.getElementById('profile-name').value.trim(),
                    phone: document.getElementById('profile-phone').value.trim() || null,
                    whatsapp_number: document.getElementById('profile-whatsapp').value.trim() || null,
                    avatar_url: document.getElementById('profile-avatar').value.trim() || null,
                }),
            });

            const json = await res.json();
            if (!json.success) {
                window.TravelerToast(json.message || 'Could not update profile.', 'error');
                feedback.textContent = json.message || 'Could not update profile.';
                feedback.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                return;
            }
            window.TravelerAuth.setSession(token, json.data.user);
            document.getElementById('profile-avatar-preview').src = json.data.user.effective_avatar_url || '/images/default-avatar.svg';
            window.TravelerToast(json.message || 'Profile updated successfully.', 'success');
            feedback.textContent = json.message || 'Profile updated successfully.';
            feedback.className = 'rounded-xl bg-emerald-50 px-3 py-2 text-xs text-emerald-700';
        });

        document.addEventListener('DOMContentLoaded', loadDashboard);
    </script>
@endsection
