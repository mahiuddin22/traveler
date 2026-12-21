@extends('layouts.app', ['title' => $package->title . ' — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    @php
        $activeOffer = $package->limitedOffers->first();
        $avgRating = round((float) ($package->reviews_avg_rating ?? 5), 1);
        $revCount = (int) ($package->reviews_count ?? $package->reviews->count());
        $gallery = is_array($package->gallery) && count($package->gallery) > 0 ? $package->gallery : [$package->image_url];
        $itinerary = is_array($package->itinerary) ? $package->itinerary : [];
        $inclusions = is_array($package->inclusions) ? $package->inclusions : [];
        $exclusions = is_array($package->exclusions) ? $package->exclusions : [];
    @endphp

    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}#packages" data-i18n="pkg_back" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-emerald-700">
                &larr; Back to all packages
            </a>
            <button type="button" onclick="togglePackageWishlist({{ (int) $package->id }}, this)" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-rose-300 hover:text-rose-600">
                <span>♡</span>
                <span data-i18n="lbl_save_wishlist">Save to Wishlist</span>
            </button>
        </div>

        <div class="mt-5 grid gap-8 lg:grid-cols-12">
            {{-- Package Overview & Full Details --}}
            <div class="space-y-8 lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs">
                    <div class="relative aspect-[16/9] bg-stone-100">
                        <img id="pkg-main-img" src="{{ $package->image_url }}" alt="{{ $package->title }}" class="h-full w-full object-cover">
                        @if ($activeOffer)
                            <span class="absolute top-4 left-4 rounded-full bg-rose-600 px-3.5 py-1 text-xs font-bold text-white shadow-md">
                                🔥 {{ $activeOffer->badge_text }} ({{ (int) $activeOffer->discount_percent }}% OFF)
                            </span>
                        @endif
                    </div>

                    @if (count($gallery) > 1)
                        <div class="flex gap-2.5 overflow-x-auto border-b border-stone-100 bg-stone-50 p-3">
                            @foreach ($gallery as $img)
                                <button type="button" onclick="document.getElementById('pkg-main-img').src='{{ $img }}'" class="h-16 w-24 shrink-0 overflow-hidden rounded-xl border border-stone-200 transition hover:opacity-80">
                                    <img src="{{ $img }}" alt="Gallery" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium text-slate-500">
                            <span class="rounded-full bg-brand-soft px-3 py-1 font-semibold text-brand">{{ $package->destination->name ?? 'Bangladesh' }}</span>
                            <span>{{ $package->duration_days }} Days / {{ max(1, $package->duration_days - 1) }} Nights</span>
                            <span>· Max {{ $package->max_travelers }} travelers</span>
                            @if ($package->location)
                                <span>· 📍 {{ $package->location }}</span>
                            @endif
                            <span class="ml-auto font-bold text-amber-600">★ {{ number_format($avgRating, 1) }} ({{ $revCount }} reviews)</span>
                        </div>

                        <h1 class="font-editorial mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl">{{ $package->title }}</h1>
                        @php
                            $pkgContent = $package->full_description ?: $package->short_description;
                            $isHtmlPkg = $pkgContent !== strip_tags((string) $pkgContent);
                        @endphp
                        <div class="rich-content mt-4 space-y-2 text-sm leading-relaxed text-slate-700 sm:text-base [&_h2]:text-xl [&_h2]:font-bold [&_h3]:text-lg [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-emerald-700 [&_a]:underline">
                            @if ($isHtmlPkg)
                                {!! $pkgContent !!}
                            @else
                                {!! nl2br(e($pkgContent)) !!}
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Day-by-Day Itinerary --}}
                @if (count($itinerary) > 0)
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs sm:p-8">
                        <h2 data-i18n="pkg_itinerary" class="font-editorial text-2xl font-bold text-slate-900 sm:text-3xl">Day-by-Day Itinerary</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($itinerary as $item)
                                <div class="rounded-2xl border border-stone-100 bg-stone-50 p-4">
                                    <div class="flex items-center gap-2.5">
                                        <span class="btn-brand rounded-lg px-2.5 py-1 text-[11px] font-bold">{{ $item['day'] ?? 'Day' }}</span>
                                        <h3 class="text-sm font-bold text-slate-900">{{ $item['title'] ?? '' }}</h3>
                                    </div>
                                    <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $item['detail'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Inclusions & Exclusions --}}
                @if (count($inclusions) > 0 || count($exclusions) > 0)
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="rounded-3xl border border-emerald-200 bg-emerald-50/50 p-6">
                            <h3 data-i18n="pkg_included" class="text-sm font-bold text-emerald-900">✓ What's Included</h3>
                            <ul class="mt-3 space-y-2 text-xs text-emerald-800">
                                @foreach ($inclusions as $inc)
                                    <li class="flex items-start gap-2"><span>•</span><span>{{ $inc }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="rounded-3xl border border-rose-200 bg-rose-50/40 p-6">
                            <h3 data-i18n="pkg_excluded" class="text-sm font-bold text-rose-900">✕ What's Excluded</h3>
                            <ul class="mt-3 space-y-2 text-xs text-rose-800">
                                @foreach ($exclusions as $exc)
                                    <li class="flex items-start gap-2"><span>•</span><span>{{ $exc }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Package Reviews & Rating Form --}}
                <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 data-i18n="pkg_reviews_title" class="font-editorial text-2xl font-bold text-slate-900 sm:text-3xl">Tourist Reviews &amp; Ratings</h2>
                            <p class="text-xs text-slate-500">Average {{ number_format($avgRating, 1) }} out of 5 based on {{ $revCount }} reviews</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($package->reviews as $rev)
                            <div class="rounded-2xl border border-stone-100 bg-stone-50 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <span class="btn-brand inline-flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold">
                                            {{ strtoupper(substr($rev->reviewer_name ?? 'T', 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $rev->reviewer_name ?? 'Traveler' }}</p>
                                            @if ($rev->highlight_tag)
                                                <span class="text-[10px] font-semibold text-brand">✦ {{ $rev->highlight_tag }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-600">★ {{ $rev->rating }}.0</span>
                                </div>
                                <p class="mt-2.5 text-xs leading-relaxed text-slate-600">{{ $rev->comment }}</p>
                                @if ($rev->photo_url)
                                    <img src="{{ $rev->photo_url }}" alt="Review photo" class="mt-3 h-36 w-56 rounded-xl object-cover">
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">No reviews yet for this package. Be the first to share your experience!</p>
                        @endforelse
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 text-xs">
                        <div>
                            <p class="font-bold text-slate-900">Have you traveled on this package?</p>
                            <p class="text-slate-500">You can rate &amp; share your tour experience once after your tour date from your Dashboard.</p>
                        </div>
                        <a href="/dashboard#rate-tour" class="btn-brand shrink-0 rounded-xl px-4 py-2 font-semibold transition">Rate in My Dashboard &rarr;</a>
                    </div>
                </div>
            </div>

            {{-- Sticky Checkout Card --}}
            <div class="lg:col-span-4">
                <div class="sticky top-20 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="flex items-baseline justify-between border-b border-stone-100 pb-4">
                        <div>
                            <p data-i18n="pkg_checkout" class="text-xs font-semibold uppercase tracking-wider text-brand">Package Checkout</p>
                            <p class="mt-0.5 text-3xl font-bold text-slate-900">{{ $siteSettings['currency_symbol'] ?? '৳' }}{{ number_format((float) $package->price_per_person) }}</p>
                        </div>
                        <span data-i18n="pkg_per_person" class="text-xs text-slate-500">per person</span>
                    </div>

                    @if ($activeOffer)
                        <div class="mt-3 rounded-2xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800">
                            <strong>Limited Offer Active:</strong> {{ $activeOffer->title }} ({{ (int) $activeOffer->discount_percent }}% off!)
                        </div>
                    @endif

                    @php
                        $runningEvents = $package->tourEvents ?? collect();
                        $currency = $siteSettings['currency_symbol'] ?? '৳';
                    @endphp

                    @if ($runningEvents->isNotEmpty())
                        <div class="mt-5 space-y-3">
                            <p data-i18n="pkg_running_events" class="text-xs font-bold uppercase tracking-wider text-emerald-700">
                                Active Tour Events ({{ $runningEvents->count() }})
                            </p>
                            @foreach ($runningEvents as $ev)
                                @php
                                    $booked = (int) ($ev->booked_travelers ?? 0);
                                    $remaining = max(0, (int) $ev->total_seats - $booked);
                                @endphp
                                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-3.5 text-xs">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-bold text-slate-900">{{ $ev->title }}</p>
                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $remaining > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $remaining > 0 ? $remaining.' left' : 'Full' }}
                                        </span>
                                    </div>
                                    <p class="mt-1 font-mono text-[11px] text-emerald-800">📅 {{ optional($ev->starts_at)->format('d M Y, h:i A') }}</p>
                                    @if (!empty($ev->meeting_point))
                                        <p class="mt-0.5 text-[11px] text-slate-500">📍 {{ $ev->meeting_point }}</p>
                                    @endif
                                    <div class="mt-3 flex items-center justify-between border-t border-emerald-200/70 pt-2.5">
                                        <span class="font-bold text-slate-900">{{ $currency }}{{ number_format((float) $ev->price_per_person) }}</span>
                                        <a href="{{ route('events.show', $ev->slug) }}" data-i18n="ev_view_book" class="btn-brand rounded-xl px-3.5 py-1.5 text-xs font-semibold shadow-2xs transition">
                                            View &amp; Book &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 text-xs">
                            <p data-i18n="pkg_prebook_title" class="text-sm font-bold text-emerald-900">✨ New Batch Opening Soon — Priority Pre-Book</p>
                            <p data-i18n="pkg_prebook_desc" class="mt-1 leading-relaxed text-emerald-800">
                                Our next curated departure for this destination is being scheduled! Pre-book now to lock your priority seat &amp; get notified first.
                            </p>
                            <form id="prebook-form" class="mt-4 space-y-2.5">
                                <div>
                                    <label data-i18n="ct_name_label" class="block font-semibold text-slate-700">Full Name *</label>
                                    <input id="pb-name" type="text" required placeholder="Your full name" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label data-i18n="ct_phone_label" class="block font-semibold text-slate-700">Phone</label>
                                        <input id="pb-phone" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500">
                                    </div>
                                    <div>
                                        <label data-i18n="search_guests_label" class="block font-semibold text-slate-700">Guests</label>
                                        <input id="pb-travelers" type="number" min="1" max="50" value="2" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-emerald-500">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label data-i18n="ct_email_label" class="block font-semibold text-slate-700">Email</label>
                                        <input id="pb-email" type="email" placeholder="you@example.com" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500">
                                    </div>
                                    <div>
                                        <label data-i18n="lbl_preferred_date" class="block font-semibold text-slate-700">Preferred Date</label>
                                        <input id="pb-date" type="date" min="{{ date('Y-m-d') }}" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500">
                                    </div>
                                </div>
                                <div>
                                    <label data-i18n="pay_method_label" class="block font-semibold text-slate-700">Payment Method</label>
                                    <div class="mt-1 grid grid-cols-1 gap-2">
                                        <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2 transition has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50">
                                            <span class="flex items-center gap-2">
                                                <input type="radio" name="pb_payment_method" value="bkash" checked class="accent-pink-600">
                                                <span class="font-bold text-pink-700">bKash</span>
                                            </span>
                                            <span class="text-[10px] font-medium text-pink-600">bKash Wallet</span>
                                        </label>
                                        <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50">
                                            <span class="flex items-center gap-2">
                                                <input type="radio" name="pb_payment_method" value="cash" class="accent-emerald-600">
                                                <span data-i18n="pay_cash" class="font-bold text-slate-800">Pay Cash</span>
                                            </span>
                                            <span class="text-[10px] font-medium text-slate-500">On Arrival</span>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <textarea id="pb-notes" rows="2" placeholder="Any preference or question..." class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500"></textarea>
                                </div>
                                <p id="pb-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>
                                <button type="submit" data-i18n="pkg_prebook_btn" class="btn-brand w-full rounded-xl py-2.5 text-xs font-semibold shadow-xs transition">
                                    Reserve Priority Pre-Booking &rarr;
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script>
        const PKG_ID = {{ (int) $package->id }};
        const PKG_SLUG = @js($package->slug);
        const PKG_PRICE = {{ (float) $package->price_per_person }};
        let checkoutDiscount = 0;

        function handleTravelersChange() {
            const code = document.getElementById('checkout-promo').value.trim();
            if (code) {
                validateCheckoutPromo();
            } else {
                updateCheckoutTotals();

            // Log package view for Admin User Activity Tracking
            const viewHeaders = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const tk = window.TravelerAuth?.getToken();
            if (tk) viewHeaders['Authorization'] = 'Bearer ' + tk;
            fetch('/api/activity/track', {
                method: 'POST',
                headers: viewHeaders,
                body: JSON.stringify({
                    event: 'package_view',
                    package_id: PKG_ID,
                    package_title: @js($package->title),
                }),
            }).catch(() => {});
            }
        }

        function updateCheckoutTotals() {
            const count = Math.max(1, parseInt(document.getElementById('checkout-travelers').value || 1, 10));
            const subtotal = PKG_PRICE * count;
            const total = Math.max(0, subtotal - checkoutDiscount);
            document.getElementById('checkout-subtotal').textContent = '৳' + subtotal.toLocaleString();
            document.getElementById('checkout-discount').textContent = '-৳' + checkoutDiscount.toLocaleString();
            document.getElementById('checkout-total').textContent = '৳' + total.toLocaleString();
        }

        function showCheckoutFeedback(msg, isError = false) {
            const el = document.getElementById('checkout-feedback');
            el.textContent = msg;
            el.className = 'rounded-xl px-3 py-2 text-xs ' + (isError ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700');
        }

        async function validateCheckoutPromo() {
            const code = document.getElementById('checkout-promo').value.trim();
            if (!code) return;

            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const token = window.TravelerAuth.getToken();
            if (token) headers['Authorization'] = 'Bearer ' + token;

            const res = await fetch('/api/promos/validate', {
                method: 'POST',
                headers,
                body: JSON.stringify({
                    code,
                    package_id: PKG_ID,
                    travelers_count: Number(document.getElementById('checkout-travelers').value || 1)
                })
            });
            const json = await res.json();
            if (!json.success) {
                checkoutDiscount = 0;
                updateCheckoutTotals();

            // Log package view for Admin User Activity Tracking
            const viewHeaders = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const tk = window.TravelerAuth?.getToken();
            if (tk) viewHeaders['Authorization'] = 'Bearer ' + tk;
            fetch('/api/activity/track', {
                method: 'POST',
                headers: viewHeaders,
                body: JSON.stringify({
                    event: 'package_view',
                    package_id: PKG_ID,
                    package_title: @js($package->title),
                }),
            }).catch(() => {});
                showCheckoutFeedback(json.message || 'Invalid promo code.', true);
                return;
            }
            checkoutDiscount = Number(json.data.discount_amount || 0);
            updateCheckoutTotals();

            // Log package view for Admin User Activity Tracking
            const viewHeaders = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const tk = window.TravelerAuth?.getToken();
            if (tk) viewHeaders['Authorization'] = 'Bearer ' + tk;
            fetch('/api/activity/track', {
                method: 'POST',
                headers: viewHeaders,
                body: JSON.stringify({
                    event: 'package_view',
                    package_id: PKG_ID,
                    package_title: @js($package->title),
                }),
            }).catch(() => {});
            showCheckoutFeedback(json.message);
        }

        async function togglePackageWishlist(pkgId, btn) {
            const token = window.TravelerAuth.getToken();
            if (!token) {
                window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
                return;
            }
            const res = await fetch('/api/wishlists/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ package_id: pkgId }),
            });
            const json = await res.json();
            if (res.ok && json.data) {
                btn.innerHTML = json.data.wishlisted ? '<span>♥</span><span>Saved in Wishlist</span>' : '<span>♡</span><span>Save to Wishlist</span>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const urlDate = new URLSearchParams(window.location.search).get('date');
            const dateInput = document.getElementById('checkout-date');
            if (urlDate && /^\d{4}-\d{2}-\d{2}$/.test(urlDate) && dateInput && (!dateInput.min || urlDate >= dateInput.min)) {
                dateInput.value = urlDate;
            }

            const intended = window.TravelerAuth.consumeIntendedCheckout(PKG_SLUG);
            if (intended) {
                if (intended.travelers_count) document.getElementById('checkout-travelers').value = intended.travelers_count;
                if (intended.preferred_date) document.getElementById('checkout-date').value = intended.preferred_date;
            }

            const user = window.TravelerAuth.getUser();
            if (user) {
                if (user.name) {
                    const cn = document.getElementById('checkout-name');
                    const pn = document.getElementById('pb-name');
                    if (cn) cn.value = user.name;
                    if (pn) pn.value = user.name;
                }
                if (user.email) {
                    const pe = document.getElementById('pb-email');
                    if (pe) pe.value = user.email;
                }
                if (user.phone) {
                    const cp = document.getElementById('checkout-phone');
                    const pp = document.getElementById('pb-phone');
                    if (cp) cp.value = user.phone;
                    if (pp) pp.value = user.phone;
                }
            }

            document.getElementById('prebook-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fb = document.getElementById('pb-feedback');
                const count = Math.max(1, parseInt(document.getElementById('pb-travelers').value || '1', 10));
                const paymentMethod = document.querySelector('input[name="pb_payment_method"]:checked')?.value || 'cash';
                const isGateway = paymentMethod === 'bkash';
                const estimatedTotal = PKG_PRICE * count;

                if (window.TravelerConfirmBooking) {
                    const confirmed = await window.TravelerConfirmBooking({
                        badge: 'Priority Pre-Booking',
                        title: 'Confirm Your Booking',
                        itemName: @js($package->title),
                        traveler: document.getElementById('pb-name').value.trim(),
                        date: document.getElementById('pb-date').value || 'Flexible',
                        guests: count + ' person(s)',
                        paymentLabel: isGateway ? 'bKash (Online)' : 'Pay Cash',
                        totalLabel: 'Estimated Total',
                        totalText: '৳' + estimatedTotal.toLocaleString(),
                        note: isGateway
                            ? 'You will be redirected to bKash to complete your payment.'
                            : 'Your priority pre-booking will be reserved. Pay cash on arrival.',
                        confirmText: isGateway ? 'Proceed to bKash Payment' : 'Confirm Pre-Booking',
                    });
                    if (!confirmed) return;
                }

                const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                const tk = window.TravelerAuth?.getToken();
                if (tk) headers['Authorization'] = 'Bearer ' + tk;
                try {
                    const res = await fetch('/api/prebookings', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({
                            package_id: PKG_ID,
                            traveler_name: document.getElementById('pb-name').value.trim(),
                            traveler_email: document.getElementById('pb-email').value.trim() || null,
                            traveler_phone: document.getElementById('pb-phone').value.trim() || null,
                            preferred_date: document.getElementById('pb-date').value || null,
                            travelers_count: count,
                            payment_method: paymentMethod,
                            notes: document.getElementById('pb-notes').value.trim() || null,
                        }),
                    });
                    const json = await res.json();
                    if (!res.ok || !json.success) {
                        fb.textContent = json.message || 'Could not submit pre-booking.';
                        fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                        fb.classList.remove('hidden');
                        return;
                    }
                    if (json.data?.payment_url) {
                        window.location.href = json.data.payment_url;
                        return;
                    }
                    fb.textContent = json.message || 'Priority pre-booking submitted!';
                    fb.className = 'rounded-xl bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-900';
                    fb.classList.remove('hidden');
                    window.TravelerToast?.('Priority pre-booking reserved!', 'success');
                    document.getElementById('prebook-form').reset();
                } catch {
                    fb.textContent = 'Network error. Please try again.';
                    fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                    fb.classList.remove('hidden');
                }
            });

            updateCheckoutTotals();

            // Log package view for Admin User Activity Tracking
            const viewHeaders = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const tk = window.TravelerAuth?.getToken();
            if (tk) viewHeaders['Authorization'] = 'Bearer ' + tk;
            fetch('/api/activity/track', {
                method: 'POST',
                headers: viewHeaders,
                body: JSON.stringify({
                    event: 'package_view',
                    package_id: PKG_ID,
                    package_title: @js($package->title),
                }),
            }).catch(() => {});

            document.getElementById('pkg-review-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const token = window.TravelerAuth.getToken();
                const user = window.TravelerAuth.getUser();
                const fb = document.getElementById('pkg-rev-feedback');
                const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                if (token) headers['Authorization'] = 'Bearer ' + token;

                const res = await fetch('/api/v1/reviews', {
                    method: 'POST',
                    headers,
                    body: JSON.stringify({
                        package_id: PKG_ID,
                        rating: Number(document.getElementById('pkg-rev-rating').value),
                        highlight_tag: document.getElementById('pkg-rev-highlight').value.trim() || null,
                        photo_url: document.getElementById('pkg-rev-photo').value.trim() || null,
                        comment: document.getElementById('pkg-rev-comment').value.trim(),
                        reviewer_name: user?.name || 'Guest Traveler',
                    }),
                });
                const json = await res.json();
                const msg = res.ok ? 'Review submitted!' : (json.message || 'Could not submit review.');
                window.TravelerToast(msg, res.ok ? 'success' : 'error');
                fb.textContent = msg;
                fb.className = 'text-xs font-semibold ' + (res.ok ? 'text-emerald-700' : 'text-rose-600');
                fb.classList.remove('hidden');
                if (res.ok) setTimeout(() => window.location.reload(), 800);
            });
        });

        document.getElementById('checkout-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!window.TravelerAuth.isLoggedIn()) {
                window.TravelerAuth.saveIntendedCheckout({
                    slug: PKG_SLUG,
                    travelers_count: Number(document.getElementById('checkout-travelers').value || 1),
                    preferred_date: document.getElementById('checkout-date').value
                });
                window.location.href = '/login?redirect=' + encodeURIComponent('/packages/' + PKG_SLUG);
                return;
            }

            const token = window.TravelerAuth.getToken();
            const res = await fetch('/api/bookings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    package_id: PKG_ID,
                    traveler_name: document.getElementById('checkout-name').value.trim(),
                    traveler_phone: document.getElementById('checkout-phone').value.trim() || null,
                    travel_date: document.getElementById('checkout-date').value,
                    travelers_count: Number(document.getElementById('checkout-travelers').value || 1),
                    promo_code: document.getElementById('checkout-promo').value.trim() || null
                })
            });
            const json = await res.json();
            if (!json.success) {
                window.TravelerToast(json.message || 'Could not complete booking.', 'error');
                showCheckoutFeedback(json.message || 'Could not complete booking.', true);
                return;
            }
            const okMsg = `Booking ${json.data.booking_code || ('#' + json.data.id)} confirmed! Final total: ৳${Number(json.data.final_total).toLocaleString()}`;
            window.TravelerToast(okMsg, 'success');
            showCheckoutFeedback(okMsg);
        });
    </script>
@endsection
