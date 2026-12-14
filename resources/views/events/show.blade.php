@extends('layouts.app')

@php
    $pkg = $event->package;
    $booked = (int) ($event->booked_travelers ?? 0);
    $cancelled = (int) ($event->cancelled_travelers ?? 0);
    $remaining = max(0, (int) $event->total_seats - $booked);
    $price = (float) ($event->price_per_person > 0 ? $event->price_per_person : ($pkg->price_per_person ?? 0));
    $currency = $siteSettings['currency_symbol'] ?? '৳';
@endphp

@section('title', $event->title.' — '.($siteSettings['site_name'] ?? 'Traveler'))

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}#events" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:bg-stone-50">
                <span>&larr;</span>
                <span data-i18n="back_home">Back to Home</span>
            </a>
            @if ($pkg)
                <a href="{{ route('packages.show', $pkg->slug) }}" class="text-xs font-semibold text-brand hover:underline">
                    <span data-i18n="ev_view_base_pkg">View Base Package:</span> {{ $pkg->title }} &rarr;
                </a>
            @endif
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Left Event Details --}}
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs">
                    <div class="relative aspect-[16/9] bg-stone-100">
                        <img src="{{ $event->cover_image_url ?: ($pkg->image_url ?? '') }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                        <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                            <span class="rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm">
                                📅 {{ optional($event->starts_at)->format('d M Y, h:i A') }}
                            </span>
                            <span class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-bold text-slate-800 backdrop-blur-sm">
                                {{ $pkg->destination->name ?? 'Bangladesh' }}
                            </span>
                        </div>
                        <div class="absolute right-6 bottom-5 left-6 text-white">
                            <h1 class="font-editorial text-2xl font-bold leading-tight sm:text-4xl">{{ $event->title }}</h1>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 border-b border-stone-100 bg-stone-50/70 p-5 sm:grid-cols-4 text-xs">
                        <div class="rounded-2xl bg-white p-3 shadow-2xs">
                            <p data-i18n="ev_lbl_starts" class="text-[10px] font-bold uppercase text-slate-400">Starts At</p>
                            <p class="mt-1 font-bold text-slate-900">{{ optional($event->starts_at)->format('d M Y, h:i A') }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-3 shadow-2xs">
                            <p data-i18n="ev_lbl_ends" class="text-[10px] font-bold uppercase text-slate-400">Ends At</p>
                            <p class="mt-1 font-bold text-slate-900">{{ $event->ends_at ? $event->ends_at->format('d M Y, h:i A') : 'Flexible' }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-3 shadow-2xs">
                            <p data-i18n="ev_lbl_booked" class="text-[10px] font-bold uppercase text-slate-400">Booked / Seats</p>
                            <p class="mt-1 font-bold text-emerald-700">{{ $booked }} / {{ $event->total_seats }} <span class="font-normal text-slate-400">({{ $remaining }} left)</span></p>
                        </div>
                        <div class="rounded-2xl bg-white p-3 shadow-2xs">
                            <p data-i18n="ev_lbl_cancelled" class="text-[10px] font-bold uppercase text-slate-400">Cancelled</p>
                            <p class="mt-1 font-bold text-rose-600">{{ $cancelled }} <span data-i18n="ev_travelers_unit" class="font-normal text-slate-400">travelers</span></p>
                        </div>
                    </div>

                    <div class="space-y-5 p-6 sm:p-8">
                        @if (!empty($event->meeting_point))
                            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 text-xs">
                                <span class="text-lg">📍</span>
                                <div>
                                    <p data-i18n="ev_meeting_point" class="font-bold text-emerald-900">Reporting &amp; Meeting Point</p>
                                    <p class="mt-0.5 text-emerald-800">{{ $event->meeting_point }}</p>
                                </div>
                            </div>
                        @endif

                        <div>
                            <h2 data-i18n="ev_about_title" class="text-base font-bold text-slate-900">Event Overview &amp; Schedule</h2>
                            <div class="prose prose-slate mt-3 max-w-none text-sm leading-relaxed text-slate-600">
                                {!! $event->description ?: ($pkg->full_description ?: '<p>'.e($pkg->short_description ?? '').'</p>') !!}
                            </div>
                        </div>

                        @if ($pkg && !empty($pkg->itinerary))
                            <div class="border-t border-stone-100 pt-5">
                                <h3 data-i18n="pkg_itinerary" class="text-base font-bold text-slate-900">Tour Itinerary</h3>
                                <div class="mt-3 space-y-2.5">
                                    @foreach ($pkg->itinerary as $day)
                                        <div class="rounded-2xl border border-stone-200 bg-stone-50/70 p-3.5 text-xs">
                                            <p class="font-bold text-slate-900">{{ is_array($day) ? ($day['day'] ?? 'Day').': '.($day['title'] ?? '') : $day }}</p>
                                            @if (is_array($day) && !empty($day['details']))
                                                <p class="mt-1 text-slate-600">{{ $day['details'] }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Event Booking Card --}}
            <div class="lg:col-span-4">
                <div class="sticky top-20 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="flex items-baseline justify-between border-b border-stone-100 pb-4">
                        <div>
                            <span data-i18n="ev_price_per_person" class="text-xs text-slate-400">Event Fee / Person</span>
                            <p class="text-2xl font-bold text-slate-900">{{ $currency }}{{ number_format($price) }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $remaining > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                            {{ $remaining > 0 ? $remaining.' seats left' : 'Sold Out' }}
                        </span>
                    </div>

                    <form id="event-booking-form" class="mt-5 space-y-3.5 text-xs">
                        <div>
                            <label data-i18n="ev_lbl_travelers" class="block font-semibold text-slate-700">Number of Travelers</label>
                            <input id="ev-travelers" type="number" min="1" max="{{ max(1, $remaining) }}" value="1" oninput="updateEventTotals()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm font-semibold outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label data-i18n="ct_name_label" class="block font-semibold text-slate-700">Full Name *</label>
                            <input id="ev-name" type="text" required placeholder="Your full name" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 outline-none focus:border-emerald-500">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label data-i18n="ct_email_label" class="block font-semibold text-slate-700">Email</label>
                                <input id="ev-email" type="email" placeholder="you@example.com" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label data-i18n="ct_phone_label" class="block font-semibold text-slate-700">Phone</label>
                                <input id="ev-phone" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 outline-none focus:border-emerald-500">
                            </div>
                        </div>
                        <div>
                            <label data-i18n="ev_lbl_promo" class="block font-semibold text-slate-700">Promo Code (Optional)</label>
                            <div class="mt-1 flex gap-2">
                                <input id="ev-promo" type="text" placeholder="WELCOME10" class="w-full rounded-xl border border-stone-200 px-3 py-2 uppercase outline-none focus:border-emerald-500">
                                <button type="button" onclick="validateEventPromo()" data-i18n="btn_apply" class="rounded-xl bg-stone-900 px-3.5 py-2 font-semibold text-white hover:bg-emerald-700">Apply</button>
                            </div>
                            <p id="ev-promo-msg" class="mt-1 hidden text-[11px]"></p>
                        </div>
                        <div>
                            <label data-i18n="pay_method_label" class="block font-semibold text-slate-700">Payment Method</label>
                            <div class="mt-1.5 grid grid-cols-1 gap-2">
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2.5 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/70">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="ev_payment_method" value="sslcommerz" checked class="accent-emerald-600">
                                        <span class="font-bold text-slate-800">SSLCommerz</span>
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-500">Card / Nagad / Bank</span>
                                </label>
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2.5 transition has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50/70">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="ev_payment_method" value="bkash" class="accent-pink-600">
                                        <span class="font-bold text-pink-700">bKash</span>
                                    </span>
                                    <span class="text-[10px] font-medium text-pink-600">bKash Wallet</span>
                                </label>
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2.5 transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/70">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="ev_payment_method" value="cash" class="accent-emerald-600">
                                        <span data-i18n="pay_cash" class="font-bold text-slate-800">Pay Cash</span>
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-500">At Counter / Arrival</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label data-i18n="ev_lbl_notes" class="block font-semibold text-slate-700">Special Notes</label>
                            <textarea id="ev-notes" rows="2" placeholder="Pickup preference or dietary request..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 outline-none focus:border-emerald-500"></textarea>
                        </div>

                        <div class="space-y-1.5 rounded-2xl bg-stone-50 p-3.5 text-xs">
                            <div class="flex justify-between text-slate-500"><span data-i18n="ev_subtotal">Subtotal</span><span id="ev-subtotal">{{ $currency }}{{ number_format($price) }}</span></div>
                            <div class="flex justify-between text-emerald-700"><span data-i18n="ev_discount">Discount</span><span id="ev-discount">-{{ $currency }}0</span></div>
                            <div class="flex justify-between border-t border-stone-200 pt-1.5 text-sm font-bold text-slate-900"><span data-i18n="ev_total">Total</span><span id="ev-total">{{ $currency }}{{ number_format($price) }}</span></div>
                        </div>

                        @php
                            $t1d = $siteSettings['cancel_tier1_days'] ?? '7';
                            $t1p = $siteSettings['cancel_tier1_percent'] ?? '90';
                            $t2d = $siteSettings['cancel_tier2_days'] ?? '3';
                            $t2p = $siteSettings['cancel_tier2_percent'] ?? '50';
                            $t3p = $siteSettings['cancel_tier3_percent'] ?? '0';
                        @endphp
                        <div class="rounded-2xl border border-stone-200 bg-stone-50/90 p-3 text-[11px] text-slate-600">
                            <p data-i18n="ev_policy_title" class="font-bold text-slate-800">Cancellation &amp; Refund Policy</p>
                            <ul class="mt-1 list-disc space-y-0.5 pl-4">
                                <li>{{ $t1d }}+ days before departure: <strong>{{ $t1p }}% refund</strong></li>
                                <li>{{ $t2d }}–{{ max((int)$t2d, (int)$t1d - 1) }} days before departure: <strong>{{ $t2p }}% refund</strong></li>
                                <li>Under {{ $t2d }} days: <strong>{{ $t3p }}% refund</strong></li>
                            </ul>
                            <label class="mt-2.5 flex items-start gap-2 font-medium text-slate-800">
                                <input id="ev-agree-terms" type="checkbox" required class="mt-0.5 h-4 w-4 shrink-0 accent-emerald-600">
                                <span>
                                    <span data-i18n="ev_agree_prefix">I agree to the</span>
                                    <a href="{{ route('terms.conditions') }}" target="_blank" rel="noopener noreferrer" data-i18n="legal_terms_title" class="font-bold text-emerald-700 underline hover:text-emerald-900">Terms &amp; Conditions</a>
                                </span>
                            </label>
                        </div>

                        <p id="ev-booking-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                        <button id="ev-submit-btn" type="submit" @disabled($remaining <= 0) data-i18n="ev_btn_book" class="btn-brand w-full rounded-xl py-3 text-sm font-semibold shadow-xs transition disabled:opacity-50">
                            {{ $remaining > 0 ? 'Confirm & Book Event' : 'Event Sold Out' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const EV_ID = {{ (int) $event->id }};
        const EV_PKG_ID = {{ (int) $event->package_id }};
        const EV_DATE = @js(optional($event->starts_at)->format('Y-m-d') ?? date('Y-m-d'));
        const EV_PRICE = {{ $price }};
        const EV_CURR = @js($currency);
        let evDiscount = 0;

        function updateEventTotals() {
            const count = Math.max(1, parseInt(document.getElementById('ev-travelers').value || '1', 10));
            const sub = EV_PRICE * count;
            const total = Math.max(0, sub - evDiscount);
            document.getElementById('ev-subtotal').textContent = EV_CURR + sub.toLocaleString();
            document.getElementById('ev-discount').textContent = '-' + EV_CURR + evDiscount.toLocaleString();
            document.getElementById('ev-total').textContent = EV_CURR + total.toLocaleString();
        }

        async function validateEventPromo() {
            const code = document.getElementById('ev-promo').value.trim();
            const msg = document.getElementById('ev-promo-msg');
            if (!code) {
                evDiscount = 0;
                updateEventTotals();
                msg.classList.add('hidden');
                return;
            }
            try {
                const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                const tk = window.TravelerAuth?.getToken();
                if (tk) headers['Authorization'] = 'Bearer ' + tk;
                const res = await fetch('/api/promos/validate', {
                    method: 'POST',
                    headers,
                    body: JSON.stringify({
                        code,
                        package_id: EV_PKG_ID,
                        travelers_count: parseInt(document.getElementById('ev-travelers').value || '1', 10),
                    }),
                });
                const json = await res.json();
                if (res.status === 401) {
                    window.TravelerAuth?.clearSession();
                    redirectToLoginForBooking();
                    return;
                }
                if (!res.ok || !json.success) {
                    evDiscount = 0;
                    msg.textContent = json.message || 'Invalid promo code.';
                    msg.className = 'mt-1 text-[11px] text-rose-600';
                    msg.classList.remove('hidden');
                } else {
                    evDiscount = Number(json.data.discount_amount || 0);
                    msg.textContent = `Promo applied! Saved ${EV_CURR}${evDiscount.toLocaleString()}`;
                    msg.className = 'mt-1 text-[11px] font-semibold text-emerald-700';
                    msg.classList.remove('hidden');
                }
                updateEventTotals();
            } catch {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            const user = window.TravelerAuth?.getUser();
            if (user) {
                if (user.name) document.getElementById('ev-name').value = user.name;
                if (user.email) document.getElementById('ev-email').value = user.email;
                if (user.phone) document.getElementById('ev-phone').value = user.phone;
            }
            updateEventTotals();
        });

        function redirectToLoginForBooking() {
            const target = window.location.pathname + window.location.search;
            window.location.href = '/login?redirect=' + encodeURIComponent(target);
        }

        document.getElementById('ev-submit-btn')?.addEventListener('click', (e) => {
            if (!window.TravelerAuth?.isLoggedIn()) {
                e.preventDefault();
                redirectToLoginForBooking();
            }
        });

        document.getElementById('event-booking-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!window.TravelerAuth?.isLoggedIn()) {
                redirectToLoginForBooking();
                return;
            }
            const fb = document.getElementById('ev-booking-feedback');
            const agreed = document.getElementById('ev-agree-terms')?.checked;
            if (!agreed) {
                const msg = window.TravelerI18n?.t('ev_must_agree', 'Please agree to the Terms & Conditions before booking.') || 'Please agree to the Terms & Conditions before booking.';
                fb.textContent = msg;
                fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                fb.classList.remove('hidden');
                return;
            }
            const count = parseInt(document.getElementById('ev-travelers').value || '1', 10);
            const paymentMethod = document.querySelector('input[name="ev_payment_method"]:checked')?.value || 'cash';
            const sub = EV_PRICE * count;
            const total = Math.max(0, sub - evDiscount);

            const isGateway = paymentMethod === 'sslcommerz' || paymentMethod === 'bkash';
            const gatewayLabel = paymentMethod === 'bkash' ? 'bKash (Online)' : (paymentMethod === 'sslcommerz' ? 'SSLCommerz (Online)' : 'Pay Cash');
            const gatewayNote = paymentMethod === 'bkash'
                ? 'You will be redirected to bKash to complete your payment.'
                : (paymentMethod === 'sslcommerz'
                    ? 'You will be redirected to SSLCommerz to complete your payment.'
                    : 'Your seat will be reserved. Pay cash at check-in or counter.');

            const confirmed = await window.TravelerConfirmBooking({
                badge: 'Tour Event Booking',
                title: 'Confirm Your Booking',
                itemName: @js($event->title),
                traveler: document.getElementById('ev-name').value.trim(),
                date: EV_DATE,
                guests: count + ' person(s)',
                paymentLabel: gatewayLabel,
                discountText: evDiscount > 0 ? ('-' + EV_CURR + evDiscount.toLocaleString()) : '',
                totalLabel: 'Final Payable',
                totalText: EV_CURR + total.toLocaleString(),
                note: gatewayNote,
                confirmText: isGateway ? 'Proceed to Payment' : 'Confirm Booking',
            });
            if (!confirmed) return;

            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            const tk = window.TravelerAuth?.getToken();
            if (tk) headers['Authorization'] = 'Bearer ' + tk;

            try {
                const res = await fetch('/api/bookings', {
                    method: 'POST',
                    headers,
                    body: JSON.stringify({
                        package_id: EV_PKG_ID,
                        tour_event_id: EV_ID,
                        traveler_name: document.getElementById('ev-name').value.trim(),
                        traveler_email: document.getElementById('ev-email').value.trim() || null,
                        traveler_phone: document.getElementById('ev-phone').value.trim() || null,
                        travel_date: EV_DATE,
                        travelers_count: count,
                        promo_code: document.getElementById('ev-promo').value.trim() || null,
                        payment_method: paymentMethod,
                        notes: document.getElementById('ev-notes').value.trim() || null,
                        agreed_terms: true,
                    }),
                });
                const json = await res.json();
                if (res.status === 401) {
                    window.TravelerAuth?.clearSession();
                    redirectToLoginForBooking();
                    return;
                }
                if (!res.ok || !json.success) {
                    fb.textContent = json.message || 'Could not complete event booking.';
                    fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                    fb.classList.remove('hidden');
                    return;
                }
                if (json.data?.payment_url) {
                    window.location.href = json.data.payment_url;
                    return;
                }
                fb.textContent = `Booking confirmed! Code: ${json.data.booking_code}`;
                fb.className = 'rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800';
                fb.classList.remove('hidden');
                window.TravelerToast?.(`Event booked! Code: ${json.data.booking_code}`, 'success');
            } catch {
                fb.textContent = 'Network error. Please try again.';
                fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                fb.classList.remove('hidden');
            }
        });
    </script>
@endsection
