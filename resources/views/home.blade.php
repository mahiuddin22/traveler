@extends('layouts.app')

@section('content')
    @if (! $dbReady)
        <div class="mx-auto mt-4 max-w-6xl px-4 sm:px-6">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                <strong>Preview Mode:</strong> Database tables are not migrated yet. Run <code class="rounded bg-amber-100 px-1.5 py-0.5 font-mono">php artisan migrate --seed</code> to enable live bookings and promo validation.
            </div>
        </div>
    @endif

    {{-- Hero Section --}}
    <section class="relative overflow-hidden py-14 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                        Curated Travel Experiences
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl sm:leading-[1.12]">
                        Discover calm hills, sea breezes, and effortless bookings.
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                        Lightweight, fast, and transparent tour packages across Bangladesh. Apply instant promo codes and book in seconds.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative flex-1">
                            <input
                                id="package-search"
                                type="search"
                                placeholder="Search Sajek, Cox's Bazar, Sylhet..."
                                class="w-full rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                            >
                        </div>
                        <a href="#packages" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                            Browse Packages
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-white p-3 shadow-sm">
                        <img
                            src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80"
                            alt="Scenic mountain valley"
                            class="h-64 w-full rounded-2xl object-cover sm:h-72"
                            loading="eager"
                        >
                        <div class="mt-3 flex items-center justify-between px-2 pb-1">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Most Loved</p>
                                <p class="text-sm font-semibold text-slate-900">Sajek Cloudscape 3D/2N</p>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                ৳6,500 / person
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Destinations --}}
    <section id="destinations" class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Featured Destinations</h2>
                <p class="mt-1 text-sm text-slate-500">Handpicked places designed for peaceful escapes.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($destinations as $destination)
                <article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="aspect-[4/3] overflow-hidden bg-stone-100">
                        <img
                            src="{{ $destination->image_url }}"
                            alt="{{ $destination->name }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            loading="lazy"
                        >
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-slate-900">{{ $destination->name }}</h3>
                            <span class="text-[11px] font-medium text-emerald-700">{{ $destination->division }}</span>
                        </div>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $destination->summary }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Packages --}}
    <section id="packages" class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Curated Tour Packages</h2>
                <p class="mt-1 text-sm text-slate-500">Transparent BDT pricing with instant promo code support.</p>
            </div>
        </div>

        <div id="packages-grid" class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)
                <article
                    class="package-card flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-md"
                    data-search="{{ strtolower($package->title . ' ' . ($package->destination->name ?? '') . ' ' . $package->short_description) }}"
                >
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img
                            src="{{ $package->image_url }}"
                            alt="{{ $package->title }}"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        >
                        <span class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-800 backdrop-blur-sm">
                            {{ $package->duration_days }} Days
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $package->destination->name ?? 'Bangladesh' }}</span>
                            @if ($package->reviews_avg_rating)
                                <span class="font-semibold text-amber-600">★ {{ number_format((float) $package->reviews_avg_rating, 1) }}</span>
                            @endif
                        </div>
                        <h3 class="mt-1.5 text-lg font-bold text-slate-900">{{ $package->title }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $package->short_description }}</p>

                        <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-4">
                            <div>
                                <span class="block text-[11px] text-slate-400">Per person</span>
                                <span class="text-lg font-bold text-slate-900">৳{{ number_format((float) $package->price_per_person) }}</span>
                            </div>
                            <button
                                type="button"
                                onclick="handlePackageBook({{ $package->id }}, @js($package->slug), @js($package->title), {{ (float) $package->price_per_person }})"
                                class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-700"
                            >
                                Book Now
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Reviews --}}
    <section id="reviews" class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Traveler Stories</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-2">
            @foreach ($reviews as $review)
                <blockquote class="rounded-2xl border border-stone-200 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-900">{{ $review->reviewer_name ?? $review->user?->name ?? 'Traveler' }}</span>
                        <span class="text-xs font-semibold text-amber-600">{{ str_repeat('★', (int) $review->rating) }}</span>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">“{{ $review->comment }}”</p>
                    <footer class="mt-3 text-xs text-slate-400">{{ $review->package->title ?? '' }}</footer>
                </blockquote>
            @endforeach
        </div>
    </section>

    {{-- Lightweight Booking & Promo Modal --}}
    <div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Quick Booking</p>
                    <h3 id="modal-package-title" class="mt-0.5 text-lg font-bold text-slate-900">Package</h3>
                </div>
                <button type="button" onclick="closeBookingModal()" class="rounded-lg p-1 text-slate-400 hover:bg-stone-100 hover:text-slate-700">✕</button>
            </div>

            <form id="booking-form" class="mt-4 space-y-3.5">
                <input type="hidden" id="booking-package-id">
                <input type="hidden" id="booking-price-per-person">

                <div>
                    <label class="block text-xs font-medium text-slate-700">Full Name</label>
                    <input type="text" id="traveler-name" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Phone</label>
                        <input type="text" id="traveler-phone" placeholder="+8801..." class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Travelers</label>
                        <input type="number" id="travelers-count" value="1" min="1" max="50" required oninput="recalculateTotal()" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Travel Date</label>
                        <input type="date" id="travel-date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Promo Code</label>
                        <div class="mt-1 flex gap-1.5">
                            <input type="text" id="promo-code" placeholder="WELCOME10" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm uppercase outline-none focus:border-emerald-500">
                            <button type="button" onclick="applyPromo()" class="rounded-xl bg-stone-100 px-3 text-xs font-semibold text-slate-700 hover:bg-stone-200">Apply</button>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-stone-50 p-3.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span id="summary-subtotal">৳0</span>
                    </div>
                    <div class="mt-1 flex justify-between text-emerald-700">
                        <span>Discount</span>
                        <span id="summary-discount">-৳0</span>
                    </div>
                    <div class="mt-2 flex justify-between border-t border-stone-200 pt-2 text-sm font-bold text-slate-900">
                        <span>Final Total</span>
                        <span id="summary-total">৳0</span>
                    </div>
                </div>

                <p id="booking-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Confirm Booking
                </button>
            </form>
        </div>
    </div>

    <script>
        let currentDiscount = 0;

        function handlePackageBook(packageId, slug, title, price) {
            const defaultDate = '{{ date('Y-m-d', strtotime('+7 days')) }}';
            if (!window.TravelerAuth || !window.TravelerAuth.isLoggedIn()) {
                window.TravelerAuth?.saveIntendedCheckout({
                    slug,
                    travelers_count: 1,
                    preferred_date: defaultDate
                });
                window.location.href = '/login?redirect=' + encodeURIComponent('/packages/' + slug);
                return;
            }
            window.location.href = '/packages/' + slug;
        }

        document.getElementById('package-search')?.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('.package-card').forEach((card) => {
                card.classList.toggle('hidden', q !== '' && !card.dataset.search.includes(q));
            });
        });

        function openBookingModal(packageId, title, price) {
            currentDiscount = 0;
            document.getElementById('booking-package-id').value = packageId;
            document.getElementById('booking-price-per-person').value = price;
            document.getElementById('modal-package-title').textContent = title;
            document.getElementById('promo-code').value = '';
            hideFeedback();
            recalculateTotal();
            const modal = document.getElementById('booking-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBookingModal() {
            const modal = document.getElementById('booking-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function recalculateTotal() {
            const price = parseFloat(document.getElementById('booking-price-per-person').value || 0);
            const count = Math.max(1, parseInt(document.getElementById('travelers-count').value || 1, 10));
            const subtotal = price * count;
            const total = Math.max(0, subtotal - currentDiscount);
            document.getElementById('summary-subtotal').textContent = '৳' + subtotal.toLocaleString();
            document.getElementById('summary-discount').textContent = '-৳' + currentDiscount.toLocaleString();
            document.getElementById('summary-total').textContent = '৳' + total.toLocaleString();
        }

        function showFeedback(message, isError = false) {
            const el = document.getElementById('booking-feedback');
            el.textContent = message;
            el.className = 'rounded-xl px-3 py-2 text-xs ' + (isError ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700');
        }

        function hideFeedback() {
            document.getElementById('booking-feedback').className = 'hidden';
        }

        async function applyPromo() {
            const code = document.getElementById('promo-code').value.trim();
            if (!code) return;
            const res = await fetch('/api/promos/validate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    code,
                    package_id: Number(document.getElementById('booking-package-id').value),
                    travelers_count: Number(document.getElementById('travelers-count').value || 1)
                })
            });
            const json = await res.json();
            if (!json.success) {
                currentDiscount = 0;
                recalculateTotal();
                showFeedback(json.message || 'Invalid promo code.', true);
                return;
            }
            currentDiscount = Number(json.data.discount_amount || 0);
            recalculateTotal();
            showFeedback(json.message);
        }

        document.getElementById('booking-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/api/v1/bookings', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    package_id: Number(document.getElementById('booking-package-id').value),
                    traveler_name: document.getElementById('traveler-name').value.trim(),
                    traveler_phone: document.getElementById('traveler-phone').value.trim() || null,
                    travel_date: document.getElementById('travel-date').value,
                    travelers_count: Number(document.getElementById('travelers-count').value || 1),
                    promo_code: document.getElementById('promo-code').value.trim() || null
                })
            });
            const json = await res.json();
            if (!json.success) {
                showFeedback(json.message || 'Could not complete booking.', true);
                return;
            }
            showFeedback(`Booking #${json.data.id} confirmed! Final total: ৳${Number(json.data.final_total).toLocaleString()}`);
        });
    </script>
@endsection
