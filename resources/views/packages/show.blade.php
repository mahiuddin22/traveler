@extends('layouts.app', ['title' => $package->title . ' — Traveler'])

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        <a href="{{ route('home') }}#packages" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-emerald-700">
            &larr; Back to packages
        </a>

        <div class="mt-5 grid gap-8 lg:grid-cols-12">
            {{-- Package Overview --}}
            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs">
                    <div class="aspect-[16/10] bg-stone-100">
                        <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="h-full w-full object-cover">
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 font-semibold text-emerald-700">{{ $package->destination->name ?? 'Bangladesh' }}</span>
                            <span>{{ $package->duration_days }} Days</span>
                            <span>· Max {{ $package->max_travelers }} travelers</span>
                        </div>
                        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $package->title }}</h1>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $package->short_description }}</p>
                    </div>
                </div>
            </div>

            {{-- Checkout Card --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-baseline justify-between border-b border-stone-100 pb-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Package Checkout</p>
                            <p class="mt-0.5 text-2xl font-bold text-slate-900">৳{{ number_format((float) $package->price_per_person) }}</p>
                        </div>
                        <span class="text-xs text-slate-500">per person</span>
                    </div>

                    <form id="checkout-form" class="mt-4 space-y-3.5">
                        <div>
                            <label for="checkout-name" class="block text-xs font-medium text-slate-700">Full Name</label>
                            <input id="checkout-name" type="text" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="checkout-phone" class="block text-xs font-medium text-slate-700">Phone</label>
                                <input id="checkout-phone" type="text" placeholder="+8801..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label for="checkout-travelers" class="block text-xs font-medium text-slate-700">Travelers</label>
                                <input id="checkout-travelers" type="number" value="1" min="1" max="{{ (int) $package->max_travelers }}" required oninput="handleTravelersChange()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label for="checkout-date" class="block text-xs font-medium text-slate-700">Preferred Travel Date</label>
                            <input id="checkout-date" type="date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                        </div>

                        <div>
                            <label for="checkout-promo" class="block text-xs font-medium text-slate-700">Promo Code</label>
                            <div class="mt-1 flex gap-2">
                                <input id="checkout-promo" type="text" placeholder="WELCOME10" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm uppercase outline-none focus:border-emerald-500">
                                <button type="button" onclick="validateCheckoutPromo()" class="shrink-0 rounded-xl bg-stone-100 px-3.5 text-xs font-semibold text-slate-700 transition hover:bg-stone-200">
                                    Apply
                                </button>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-stone-50 p-3.5 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span id="checkout-subtotal">৳0</span>
                            </div>
                            <div class="mt-1 flex justify-between text-emerald-700">
                                <span>Discount</span>
                                <span id="checkout-discount">-৳0</span>
                            </div>
                            <div class="mt-2 flex justify-between border-t border-stone-200 pt-2 text-sm font-bold text-slate-900">
                                <span>Final Total</span>
                                <span id="checkout-total">৳0</span>
                            </div>
                        </div>

                        <p id="checkout-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                        <button type="submit" class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                            Confirm &amp; Book
                        </button>
                    </form>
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
                showCheckoutFeedback(json.message || 'Invalid promo code.', true);
                return;
            }
            checkoutDiscount = Number(json.data.discount_amount || 0);
            updateCheckoutTotals();
            showCheckoutFeedback(json.message);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const intended = window.TravelerAuth.consumeIntendedCheckout(PKG_SLUG);
            if (intended) {
                if (intended.travelers_count) {
                    document.getElementById('checkout-travelers').value = intended.travelers_count;
                }
                if (intended.preferred_date) {
                    document.getElementById('checkout-date').value = intended.preferred_date;
                }
            }

            const user = window.TravelerAuth.getUser();
            if (user) {
                if (user.name) document.getElementById('checkout-name').value = user.name;
                if (user.phone) document.getElementById('checkout-phone').value = user.phone;
            }

            updateCheckoutTotals();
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
                showCheckoutFeedback(json.message || 'Could not complete booking.', true);
                return;
            }
            showCheckoutFeedback(`Booking ${json.data.booking_code || ('#' + json.data.id)} confirmed! Final total: ৳${Number(json.data.final_total).toLocaleString()}`);
        });
    </script>
@endsection
