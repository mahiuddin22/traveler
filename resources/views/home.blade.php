@extends('layouts.app')

@section('content')
    @if (! $dbReady)
        <div class="w-full px-4 pt-4 sm:px-6 lg:px-10">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                <strong>Preview Mode:</strong> Database tables are not migrated yet. Run <code class="rounded bg-amber-100 px-1.5 py-0.5 font-mono">php artisan migrate --seed</code> to enable live bookings, wishlists, and admin persistence.
            </div>
        </div>
    @endif

    {{-- Full-Page Layout with Slim Persistent Quick-Info Sidebar --}}
    <div class="grid w-full gap-6 px-4 py-6 sm:px-6 lg:grid-cols-12 lg:px-10">
        {{-- Main Full-Page Content (10 cols on xl) --}}
        <div class="space-y-16 lg:col-span-9 xl:col-span-10">

            {{-- Admin-Controlled Hero Banner --}}
            @if (($siteSettings['banner_enabled'] ?? '1') === '1')
                <section class="relative z-30 rounded-3xl border border-stone-200 bg-slate-900 text-white shadow-lg">
                    <div class="absolute inset-0 overflow-hidden rounded-3xl">
                        <img
                            src="{{ $siteSettings['banner_image_url'] ?? 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=85' }}"
                            alt="Featured Travel Banner"
                            class="h-full w-full object-cover opacity-55"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/65 to-transparent"></div>
                    </div>

                    <div class="relative z-10 max-w-2xl px-6 py-14 sm:px-12 sm:py-20">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-emerald-200 backdrop-blur-sm ring-1 ring-white/25">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            {{ $siteSettings['banner_badge'] ?? 'Season Highlight · Winter 2026' }}
                        </span>
                        <h1 class="font-editorial mt-4 text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-6xl">
                            {{ $siteSettings['banner_title'] ?? "Above the clouds in Sajek, or sunset sails in Cox's Bazar." }}
                        </h1>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-200 sm:text-base">
                            {{ $siteSettings['banner_subtitle'] ?? 'Handcrafted itineraries, verified eco-resorts, transparent pricing, and 24/7 concierge support.' }}
                        </p>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <div class="relative flex-1">
                                <input
                                    id="package-search"
                                    type="search"
                                    autocomplete="off"
                                    data-i18n-placeholder="search_placeholder"
                                    placeholder="Search Sajek, Cox's Bazar, Sylhet, Bandarban..."
                                    class="w-full rounded-2xl border border-white/20 bg-white/95 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                                >
                                <div id="hero-search-dropdown" class="absolute right-0 left-0 top-full z-50 mt-2 hidden max-h-72 overflow-y-auto rounded-2xl border border-stone-200 bg-white p-1.5 text-slate-800 shadow-2xl"></div>
                            </div>
                            <a href="{{ $siteSettings['banner_cta_url'] ?? '#packages' }}" class="btn-brand inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold shadow-md transition">
                                {{ $siteSettings['banner_cta_text'] ?? 'Explore Curated Tours' }}
                            </a>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Aesthetic Menu-Aligned Search Bar (Calendar High Priority -> Dedicated Search Results Page) --}}
            <section class="relative z-20 mx-auto w-full rounded-3xl border border-emerald-200/80 bg-gradient-to-br from-white via-white to-emerald-50/40 p-5 shadow-lg backdrop-blur-md sm:p-6">
                <form id="home-search-form" action="{{ route('search') }}" method="GET" class="grid items-end gap-3.5 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <div class="flex items-center justify-between">
                            <label for="home-search-date" class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-lg bg-emerald-100 text-xs">📅</span>
                                <span data-i18n="search_date_label">Travel Date</span>
                            </label>
                            <div class="flex gap-1 text-[10px] font-semibold">
                                <button type="button" onclick="setQuickSearchDate(5)" class="rounded-full bg-emerald-100/80 px-2 py-0.5 text-emerald-800 hover:bg-emerald-200">+5d</button>
                                <button type="button" onclick="setQuickSearchDate(10)" class="rounded-full bg-emerald-100/80 px-2 py-0.5 text-emerald-800 hover:bg-emerald-200">+10d</button>
                            </div>
                        </div>
                        <div class="relative mt-1.5">
                            <input
                                id="home-search-date"
                                name="date"
                                type="text"
                                readonly
                                placeholder="YYYY-MM-DD"
                                autocomplete="off"
                                class="w-full cursor-pointer rounded-2xl border-2 border-emerald-500/50 bg-white px-4 py-3 pr-10 text-sm font-bold text-slate-900 shadow-2xs outline-none transition hover:border-emerald-500 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/15"
                            >
                            <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-emerald-600">📅</span>
                        </div>
                    </div>
                    <div class="relative md:col-span-4">
                        <label for="home-search-place" data-i18n="search_place_label" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Destination or Package
                        </label>
                        <input
                            id="home-search-place"
                            name="q"
                            type="search"
                            autocomplete="off"
                            data-i18n-placeholder="search_place_ph"
                            placeholder="Search Cox’s Bazar, Sajek, Sundarbans..."
                            class="mt-1.5 w-full rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-2xs outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        >
                        <div id="home-search-dropdown" class="absolute right-0 left-0 top-full z-50 mt-2 hidden max-h-72 overflow-y-auto rounded-2xl border border-stone-200 bg-white p-1.5 text-slate-800 shadow-2xl"></div>
                    </div>
                    <div class="md:col-span-2">
                        <label for="home-search-guests" data-i18n="search_guests_label" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Guests
                        </label>
                        <input
                            id="home-search-guests"
                            name="guests"
                            type="number"
                            min="1"
                            max="50"
                            value="1"
                            class="mt-1.5 w-full rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-2xs outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        >
                    </div>
                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit" data-i18n="search_btn" class="btn-brand flex-1 rounded-2xl px-4 py-3 text-sm font-semibold shadow-md transition hover:-translate-y-0.5">
                            Find Tours
                        </button>
                    </div>
                </form>
            </section>

            {{-- Upcoming Tour Events Section (Ordered by Date & Time, right below Search Bar) --}}
            @if (($siteSettings['sec_show_events'] ?? '1') === '1' && isset($tourEvents) && $tourEvents->count() > 0)
                <section id="events">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span data-i18n="sec_events_eyebrow" class="text-xs font-bold uppercase tracking-widest text-emerald-700">Scheduled Group Departures</span>
                            <h2 data-i18n="sec_events_title" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Upcoming Tour Events</h2>
                        </div>
                        <a href="{{ route('events.index') }}" data-i18n="view_all" class="btn-brand shrink-0 rounded-xl px-4 py-2 text-xs font-semibold shadow-2xs transition">View all &rarr;</a>
                    </div>

                    <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($tourEvents as $ev)
                            @php
                                $booked = (int) ($ev->booked_travelers ?? 0);
                                $remaining = max(0, (int) $ev->total_seats - $booked);
                                $currency = $siteSettings['currency_symbol'] ?? '৳';
                            @endphp
                            <article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-lg">
                                <a href="{{ route('events.show', $ev->slug) }}" class="relative aspect-[16/10] block overflow-hidden bg-stone-100">
                                    <img src="{{ $ev->cover_image_url ?: ($ev->package->image_url ?? '') }}" alt="{{ $ev->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                    <span class="absolute top-3 left-3 rounded-full bg-emerald-700 px-3 py-1 text-[11px] font-bold text-white shadow-sm">
                                        📅 {{ optional($ev->starts_at)->format('d M Y · h:i A') }}
                                    </span>
                                    <span class="absolute top-3 right-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-slate-800 shadow-2xs">
                                        {{ $remaining }} seats left
                                    </span>
                                </a>
                                <div class="flex flex-1 flex-col p-5">
                                    <p class="text-[11px] font-semibold text-emerald-700">{{ $ev->package->title ?? '' }}</p>
                                    <a href="{{ route('events.show', $ev->slug) }}" class="mt-1 block">
                                        <h3 class="text-base font-bold text-slate-900 transition group-hover:text-brand">{{ $ev->title }}</h3>
                                    </a>
                                    @if (!empty($ev->meeting_point))
                                        <p class="mt-1.5 text-xs text-slate-500">📍 {{ $ev->meeting_point }}</p>
                                    @endif
                                    <div class="mt-auto flex items-center justify-between border-t border-stone-100 pt-4">
                                        <div>
                                            <span class="text-[11px] text-slate-400">{{ $booked }} booked</span>
                                            <p class="text-base font-bold text-slate-900">{{ $currency }}{{ number_format((float) $ev->price_per_person) }}</p>
                                        </div>
                                        <a href="{{ route('events.show', $ev->slug) }}" data-i18n="ev_view_book" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold shadow-xs transition">
                                            View &amp; Book
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Limited-Time Offers Section (Right-to-Left Slider when multiple) --}}
            @if (($siteSettings['sec_show_offers'] ?? '1') === '1' && isset($limitedOffers) && $limitedOffers->count() > 0)
                <section id="offers">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span data-i18n="sec_flash_deals" class="text-xs font-bold uppercase tracking-widest text-rose-600">Flash Deals</span>
                            <h2 data-i18n="sec_limited_offers" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Limited-Time Offers</h2>
                        </div>
                        <div class="flex items-center gap-3">
                            <p class="hidden text-xs text-slate-500 sm:block">Exclusive time-bound discounts set by our travel curators.</p>
                            @if ($limitedOffers->count() > 1)
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="slideOffers(-1)" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-rose-200 bg-white text-xs text-rose-700 transition hover:bg-rose-50" aria-label="Previous offer">&larr;</button>
                                    <button type="button" onclick="slideOffers(1)" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-rose-200 bg-white text-xs text-rose-700 transition hover:bg-rose-50" aria-label="Next offer">&rarr;</button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div id="offers-slider" class="mt-5 {{ $limitedOffers->count() > 1 ? 'flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 scroll-smooth' : 'grid gap-5 md:grid-cols-2' }}" style="scrollbar-width: none;">
                        @foreach ($limitedOffers as $offer)
                            @php
                                $pkg = $offer->package;
                                $origPrice = (float) ($pkg->price_per_person ?? 0);
                                $discPrice = round($origPrice * (1 - ((float) $offer->discount_percent / 100)));
                                $offerNextEvent = $pkg?->tourEvents?->first();
                                $offerTargetUrl = $offerNextEvent ? route('events.show', $offerNextEvent->slug) : ($pkg ? route('packages.show', $pkg->slug) : '#');
                            @endphp
                            @if ($pkg)
                                <div class="{{ $limitedOffers->count() > 1 ? 'w-[92%] shrink-0 snap-start md:w-[49%]' : '' }} relative overflow-hidden rounded-3xl border border-rose-200 bg-gradient-to-br from-rose-50 via-white to-amber-50 p-5 shadow-xs transition hover:shadow-md">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                        <img src="{{ $pkg->image_url }}" alt="{{ $pkg->title }}" class="h-28 w-full shrink-0 rounded-2xl object-cover sm:w-32">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex rounded-full bg-rose-600 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                                    {{ $offer->badge_text }}
                                                </span>
                                                @if ($offerNextEvent)
                                                    <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">
                                                        📅 {{ optional($offerNextEvent->starts_at)->format('d M') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <h3 class="mt-2 truncate text-base font-bold text-slate-900">{{ $offer->title }}</h3>
                                            <p class="truncate text-xs text-slate-600">{{ $pkg->title }}</p>
                                            <div class="mt-2 flex items-baseline gap-2">
                                                <span class="text-lg font-bold text-rose-700">৳{{ number_format($discPrice) }}</span>
                                                <span class="text-xs text-slate-400 line-through">৳{{ number_format($origPrice) }}</span>
                                                <span class="text-[11px] font-semibold text-emerald-700">Save {{ (int) $offer->discount_percent }}%</span>
                                            </div>
                                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                                <span class="offer-countdown font-mono text-[11px] font-semibold text-rose-700" data-ends-at="{{ \Carbon\Carbon::parse($offer->ends_at)->toIso8601String() }}">
                                                    Calculating...
                                                </span>
                                                <a href="{{ $offerTargetUrl }}" class="rounded-xl bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-600">
                                                    {{ $offerNextEvent ? 'Grab Offer & Book →' : 'View Features →' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Featured Destinations --}}
            @if (($siteSettings['sec_show_destinations'] ?? '1') === '1')
            <section id="destinations">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span data-i18n="sec_explore_bd" class="text-xs font-bold uppercase tracking-widest text-brand">Explore Bangladesh</span>
                        <h2 data-i18n="sec_featured_destinations" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Featured Destinations</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <p class="hidden text-xs text-slate-500 sm:block">Handpicked places designed for peaceful escapes.</p>
                        <a href="{{ route('destinations.index') }}" data-i18n="view_all" class="btn-brand shrink-0 rounded-xl px-4 py-2 text-xs font-semibold shadow-2xs transition">View all &rarr;</a>
                    </div>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($destinations as $destination)
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="group block overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-md">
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
                                    <h3 class="font-semibold text-slate-900 group-hover:text-brand">{{ $destination->name }}</h3>
                                    <span class="text-[11px] font-semibold text-brand">{{ $destination->division }}</span>
                                </div>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $destination->summary }}</p>
                                <p data-i18n="explore_packages" class="mt-2.5 text-[11px] font-semibold text-brand">Explore Packages &rarr;</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- Curated Tour Packages --}}
            @if (($siteSettings['sec_show_packages'] ?? '1') === '1')
            <section id="packages">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span data-i18n="sec_all_inclusive" class="text-xs font-bold uppercase tracking-widest text-brand">All-Inclusive Journeys</span>
                        <h2 data-i18n="sec_curated_packages" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Curated Tour Packages</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <p class="hidden text-xs text-slate-500 sm:block">Click any package for full itinerary, inclusions, ratings &amp; instant booking.</p>
                        <a href="{{ route('packages.index') }}" data-i18n="view_all" class="btn-brand shrink-0 rounded-xl px-4 py-2 text-xs font-semibold shadow-2xs transition">View all &rarr;</a>
                    </div>
                </div>

                <div id="packages-grid" class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($packages as $package)
                        @php
                            $avgRating = round((float) ($package->reviews_avg_rating ?? 5), 1);
                            $revCount = (int) ($package->reviews_count ?? 0);
                            $nextPkgEvent = ($package->tourEvents ?? collect())->first();
                        @endphp
                        <article
                            class="package-card group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-lg"
                            data-search="{{ strtolower($package->title . ' ' . ($package->destination->name ?? '') . ' ' . $package->short_description) }}"
                            data-max-guests="{{ (int) $package->max_travelers }}"
                        >
                            <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                                <a href="{{ route('packages.show', $package->slug) }}" class="block h-full w-full">
                                    <img
                                        src="{{ $package->image_url }}"
                                        alt="{{ $package->title }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                </a>
                                <span class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-800 backdrop-blur-sm">
                                    {{ $package->destination->name ?? 'Bangladesh' }}
                                </span>
                                <button
                                    type="button"
                                    onclick="toggleWishlist({{ (int) $package->id }}, this)"
                                    title="Save to Wishlist"
                                    class="wishlist-btn absolute top-3 right-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow-xs backdrop-blur-sm transition hover:scale-110 hover:text-rose-600"
                                    data-package-id="{{ (int) $package->id }}"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>{{ $package->duration_days }} Days · Max {{ $package->max_travelers }} guests</span>
                                    <span class="inline-flex items-center gap-1 font-semibold text-amber-600">
                                        ★ {{ number_format($avgRating, 1) }}
                                        <span class="font-normal text-slate-400">({{ $revCount }})</span>
                                    </span>
                                </div>

                                <a href="{{ route('packages.show', $package->slug) }}" class="mt-2 block">
                                    <h3 class="text-lg font-bold text-slate-900 transition group-hover:text-brand">{{ $package->title }}</h3>
                                </a>
                                <p class="mt-1.5 line-clamp-2 flex-1 text-xs leading-relaxed text-slate-500">{{ $package->short_description }}</p>

                                <div class="mt-3">
                                    @if ($nextPkgEvent)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800 border border-emerald-200">
                                            📅 <span data-i18n="pkg_event_open">Event Open:</span> {{ optional($nextPkgEvent->starts_at)->format('d M Y') }}
                                        </span>
                                    @else
                                        <span data-i18n="pkg_features_only_badge" class="inline-flex items-center rounded-full bg-stone-100 px-2.5 py-1 text-[11px] font-medium text-slate-500">
                                            Feature Details Only
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-stone-100 pt-4">
                                    <div>
                                        <span class="text-[11px] text-slate-400">Starting from</span>
                                        <p class="text-base font-bold text-slate-900">{{ $siteSettings['currency_symbol'] ?? '৳' }}{{ number_format((float) $package->price_per_person) }}</p>
                                    </div>
                                    @if ($nextPkgEvent)
                                        <a href="{{ route('events.show', $nextPkgEvent->slug) }}" data-i18n="ev_view_book" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold shadow-xs transition">
                                            View &amp; Book
                                        </a>
                                    @else
                                        <a href="{{ route('packages.show', $package->slug) }}" data-i18n="pkg_view_features" class="rounded-xl border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-stone-50">
                                            View Features
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <p id="home-search-empty" data-i18n="search_no_results" class="mt-6 hidden rounded-2xl border border-stone-200 bg-white p-6 text-center text-sm text-slate-500">
                    No packages matched your search. Try clearing filters.
                </p>
            </section>
            @endif

            {{-- Tourist Reviews, Photos & Highlights Slider --}}
            @if (($siteSettings['sec_show_reviews'] ?? '1') === '1')
            <section id="reviews" class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span data-i18n="sec_verified_stories" class="text-xs font-bold uppercase tracking-widest text-brand">Verified Stories</span>
                        <h2 data-i18n="sec_tourist_reviews" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Tourist Highlights &amp; Reviews</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="slideReviews(-1)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-stone-200 text-slate-700 transition hover:bg-stone-100" aria-label="Previous review">&larr;</button>
                        <button type="button" onclick="slideReviews(1)" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-stone-200 text-slate-700 transition hover:bg-stone-100" aria-label="Next review">&rarr;</button>
                    </div>
                </div>

                <div id="reviews-slider" class="mt-6 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 scroll-smooth" style="scrollbar-width: none;">
                    @foreach ($reviews as $review)
                        <article class="w-[88%] shrink-0 snap-start overflow-hidden rounded-2xl border border-stone-200 bg-stone-50/70 sm:w-[48%] xl:w-[32%]">
                            @if (!empty($review->photo_url))
                                <div class="relative aspect-[16/9] overflow-hidden bg-stone-200">
                                    <img src="{{ $review->photo_url }}" alt="Traveler memory" class="h-full w-full object-cover" loading="lazy">
                                    @if (!empty($review->highlight_tag))
                                        <span class="absolute bottom-2.5 left-2.5 rounded-full bg-slate-950/75 px-3 py-1 text-[10px] font-semibold text-white backdrop-blur-sm">
                                            ✦ {{ $review->highlight_tag }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <div class="p-5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        @if (!empty($review->reviewer_avatar))
                                            <img src="{{ $review->reviewer_avatar }}" alt="{{ $review->reviewer_name }}" class="h-9 w-9 rounded-full object-cover">
                                        @else
                                            <span class="btn-brand inline-flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold">
                                                {{ strtoupper(substr($review->reviewer_name ?? 'T', 0, 1)) }}
                                            </span>
                                        @endif
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $review->reviewer_name ?? 'Traveler' }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $review->package->title ?? 'Tour Package' }}</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-600">
                                        ★ {{ $review->rating }}.0
                                    </span>
                                </div>
                                <p class="mt-3 text-xs leading-relaxed text-slate-600">“{{ $review->comment }}”</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Redirect to User Dashboard for Post-Tour Rating & Experience Sharing --}}
                <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 text-xs">
                    <div>
                        <p class="font-bold text-slate-900">Completed a tour with us?</p>
                        <p class="text-slate-500">Registered tourists can rate &amp; share their experience once per booked package after the tour date from their Dashboard.</p>
                    </div>
                    <a href="/dashboard#rate-tour" class="btn-brand shrink-0 rounded-xl px-4 py-2 font-semibold transition">Rate in My Dashboard &rarr;</a>
                </div>
            </section>
            @endif

            {{-- Newsletter Subscription Section --}}
            @if (($siteSettings['sec_show_newsletter'] ?? '1') === '1')
            <section id="newsletter" class="relative overflow-hidden rounded-3xl bg-slate-900 px-6 py-10 text-white sm:px-10">
                <div class="grid items-center gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-300">Travel Dispatch</span>
                        <h2 data-i18n="sec_newsletter_title" class="font-editorial mt-1 text-3xl font-bold sm:text-4xl">Subscribe to curated escapes &amp; secret flash deals.</h2>
                        <p class="mt-2 text-xs text-slate-300 sm:text-sm">Receive seasonal destination guides, early-bird promo codes, and limited-time offer alerts.</p>
                    </div>
                    <form id="main-newsletter-form" class="space-y-2.5 lg:col-span-5">
                        <div class="grid gap-2 sm:grid-cols-2">
                            <input id="nl-name" type="text" placeholder="Your Name" class="w-full rounded-xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-xs text-white placeholder:text-slate-300 outline-none focus:border-emerald-400">
                            <input id="nl-email" type="email" required placeholder="Email Address" class="w-full rounded-xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-xs text-white placeholder:text-slate-300 outline-none focus:border-emerald-400">
                        </div>
                        <button type="submit" data-i18n="btn_join_newsletter" class="btn-brand w-full rounded-xl py-2.5 text-xs font-semibold shadow-sm transition">
                            Join Newsletter
                        </button>
                        <p id="main-newsletter-feedback" class="hidden text-xs"></p>
                    </form>
                </div>
            </section>

            </section>
            @endif

            {{-- FAQ Section --}}
            @if (($siteSettings['sec_show_faq'] ?? '1') === '1')
            <section id="faq">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span data-i18n="sec_help_center" class="text-xs font-bold uppercase tracking-widest text-brand">Help Center</span>
                        <h2 data-i18n="sec_faq" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Frequently Asked Questions</h2>
                    </div>
                    <p class="text-xs text-slate-500">Everything you need to know before packing your bags.</p>
                </div>

                <div class="mt-6 grid gap-3 md:grid-cols-2">
                    @php
                        $faqs = [
                            ['q' => 'How do I book a package and apply a promo code?', 'a' => 'Click "View Details" on any tour package, choose your travel date and number of guests, enter a promo code like WELCOME10 or TRAVEL500, and click Confirm & Book.'],
                            ['q' => 'Can I customize a private or corporate group tour?', 'a' => 'Yes! Use the Contact & Custom Inquiry form below with your preferred destination, group size, dates, and budget range. Our concierge responds within 2 hours.'],
                            ['q' => 'What is your cancellation and refund policy?', 'a' => 'Cancellations made at least 7 days before departure receive a 90% refund or free date rescheduling. Within 3–6 days, 50% is refundable.'],
                            ['q' => 'Are Chander Gari, boat fees, and permits included?', 'a' => 'All core transport, local Chander Gari/boat charters, eco-resort stays, and entry permits listed in each package\'s Inclusions tab are 100% covered.'],
                            ['q' => 'How do Limited-Time Offers work?', 'a' => 'When an admin activates a flash offer on a package, the discounted price and live countdown appear automatically on the home page and package checkout.'],
                            ['q' => 'How can I rate and review a tour I completed?', 'a' => 'Sign in to your Traveler account, then submit your star rating, highlight tag, photo URL, and review directly from the Reviews section or Package Details page.'],
                        ];
                    @endphp
                    @foreach ($faqs as $idx => $faq)
                        <details class="group rounded-2xl border border-stone-200 bg-white p-4 shadow-xs" @if($idx === 0) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-slate-900">
                                <span>{{ $faq['q'] }}</span>
                                <span class="ml-3 text-slate-400 transition group-open:rotate-180">▾</span>
                            </summary>
                            <p class="mt-2.5 text-xs leading-relaxed text-slate-600">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            </section>
            @endif

            {{-- Contact & Custom Inquiry Form --}}
            @if (($siteSettings['sec_show_contact'] ?? '1') === '1')
            <section id="contact" class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="grid gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <span data-i18n="sec_get_in_touch" class="text-xs font-bold uppercase tracking-widest text-brand">Get In Touch</span>
                        <h2 data-i18n="sec_plan_journey" class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">Plan Your Custom Journey</h2>
                        <p class="mt-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Need a tailored honeymoon, family retreat, or corporate expedition? Share your preferences and our travel specialists will craft a custom proposal.
                        </p>

                        <div class="mt-6 space-y-3 text-xs text-slate-600">
                            <div class="rounded-2xl bg-stone-50 p-3.5">
                                <p class="font-semibold text-slate-900">Concierge Phone</p>
                                <p class="mt-0.5">{{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }}</p>
                            </div>
                            <div class="rounded-2xl bg-stone-50 p-3.5">
                                <p class="font-semibold text-slate-900">Email</p>
                                <p class="mt-0.5">{{ $siteSettings['contact_email'] ?? 'concierge@traveler.test' }}</p>
                            </div>
                            <div class="rounded-2xl bg-stone-50 p-3.5">
                                <p class="font-semibold text-slate-900">Office</p>
                                <p class="mt-0.5">{{ $siteSettings['contact_address'] ?? 'House 24, Road 11, Banani, Dhaka' }}</p>
                            </div>
                        </div>
                    </div>

                    <form id="contact-form" class="space-y-3.5 lg:col-span-7">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label data-i18n="ct_name_label" class="block text-xs font-medium text-slate-700">Full Name *</label>
                                <input id="ct-name" type="text" required placeholder="Your full name" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label data-i18n="ct_email_label" class="block text-xs font-medium text-slate-700">Email Address *</label>
                                <input id="ct-email" type="email" required placeholder="you@example.com" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label data-i18n="ct_phone_label" class="block text-xs font-medium text-slate-700">Phone</label>
                                <input id="ct-phone" type="text" placeholder="+88017..." class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label data-i18n="ct_dest_label" class="block text-xs font-medium text-slate-700">Destination Interest</label>
                                <input id="ct-dest" type="text" placeholder="Sajek / Bandarban" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label data-i18n="ct_date_label" class="block text-xs font-medium text-slate-700">Travel Date</label>
                                <input id="ct-date" type="date" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label data-i18n="ct_group_label" class="block text-xs font-medium text-slate-700">Group Size</label>
                                <input id="ct-group" type="number" min="1" value="2" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label data-i18n="ct_budget_label" class="block text-xs font-medium text-slate-700">Budget Range</label>
                                <select id="ct-budget" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs outline-none focus:border-emerald-500">
                                    <option value="৳5,000 - ৳8,000 / person">৳5,000 - ৳8,000 / person</option>
                                    <option value="৳8,000 - ৳15,000 / person">৳8,000 - ৳15,000 / person</option>
                                    <option value="৳15,000+ Luxury">৳15,000+ Luxury</option>
                                </select>
                            </div>
                            <div>
                                <label data-i18n="ct_subject_label" class="block text-xs font-medium text-slate-700">Subject</label>
                                <input id="ct-subject" type="text" placeholder="Custom Tour / Query" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label data-i18n="ct_message_label" class="block text-xs font-medium text-slate-700">Message &amp; Special Requests *</label>
                            <textarea id="ct-message" rows="3" required placeholder="Tell us about your ideal dates, hotel preferences, or questions..." class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs outline-none focus:border-emerald-500"></textarea>
                        </div>

                        <p id="contact-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                        <button type="submit" data-i18n="btn_send_inquiry" class="btn-brand w-full rounded-xl py-2.5 text-xs font-semibold shadow-xs transition">
                            Send Inquiry to Concierge
                        </button>
                    </form>
                </div>
            </section>
            @endif
        </div>

        {{-- Slim Persistent Desktop Right Sidebar: Independent Scroll + Notifications, Info & Quick Access --}}
        <aside class="space-y-4 lg:col-span-3 xl:col-span-2">
            <div class="space-y-4 lg:sticky lg:top-20 lg:max-h-[calc(100vh-5.5rem)] lg:overflow-y-auto lg:pr-1">
                {{-- Notifications Box in Sidebar (Sequential One-by-One + View All Link) --}}
                @php
                    $sidebarNotices = ($activeNotices ?? collect())->isNotEmpty() ? $activeNotices : ($notices ?? collect());
                @endphp
                <div class="notice-highlight-anim rounded-2xl border border-brand bg-brand-soft p-3.5 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-brand"><span class="bell-shake-anim">🔔</span> <span data-i18n="notifications_title">Notifications</span></p>
                        <a href="/dashboard#notices" data-i18n="view_all" class="text-[10px] font-semibold text-brand hover:underline">View all &rarr;</a>
                    </div>
                    <div class="notice-rotator mt-2.5 text-[11px]" data-interval="4000">
                        @forelse ($sidebarNotices as $idx => $notice)
                            <div class="notice-rotator-item rounded-xl bg-white/90 p-2.5 shadow-2xs transition-opacity duration-300 {{ $idx === 0 ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between gap-1">
                                    <p class="font-bold text-slate-900">{{ $notice->title }}</p>
                                    @if ($sidebarNotices->count() > 1)
                                        <span class="shrink-0 rounded bg-brand-soft px-1.5 py-0.5 text-[9px] font-bold text-brand">{{ $idx + 1 }}/{{ $sidebarNotices->count() }}</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 leading-snug text-slate-600">{{ $notice->message }}</p>
                            </div>
                        @empty
                            <p class="text-slate-500">No new notifications right now.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-white p-3.5 shadow-xs">
                    <p data-i18n="sb_quick_access" class="text-[10px] font-bold uppercase tracking-widest text-brand">Quick Access</p>
                    <div class="mt-2.5 space-y-1.5 text-[11px] font-medium">
                        <a href="#offers" class="flex items-center justify-between rounded-xl bg-rose-50 px-2.5 py-2 text-rose-700 transition hover:bg-rose-100">
                            <span data-i18n="nav_offers">🔥 Flash Offers</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="#packages" class="flex items-center justify-between rounded-xl bg-stone-50 px-2.5 py-2 text-slate-700 transition hover:bg-stone-100">
                            <span data-i18n="nav_packages">🧭 Packages</span>
                            <span>{{ $packages->count() }}</span>
                        </a>
                        <a href="#reviews" class="flex items-center justify-between rounded-xl bg-stone-50 px-2.5 py-2 text-slate-700 transition hover:bg-stone-100">
                            <span data-i18n="nav_reviews">★ Reviews</span>
                            <span>{{ $reviews->count() }}</span>
                        </a>
                        <a href="#faq" class="flex items-center justify-between rounded-xl bg-stone-50 px-2.5 py-2 text-slate-700 transition hover:bg-stone-100">
                            <span data-i18n="nav_faq">❓ FAQ</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="#contact" class="flex items-center justify-between rounded-xl bg-stone-50 px-2.5 py-2 text-slate-700 transition hover:bg-stone-100">
                            <span data-i18n="nav_contact">✉️ Contact</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-white p-3.5 shadow-xs">
                    <p data-i18n="sb_travel_info" class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Travel Info</p>
                    <div class="mt-2.5 space-y-2 text-[11px]">
                        <div class="flex items-center justify-between border-b border-stone-100 pb-1.5">
                            <span class="text-slate-500">Season</span>
                            <span class="font-semibold text-slate-900">Oct – Mar</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-stone-100 pb-1.5">
                            <span class="text-slate-500">Currency</span>
                            <span class="font-semibold text-slate-900">BDT ({{ $siteSettings['currency_symbol'] ?? '৳' }})</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-stone-100 pb-1.5">
                            <span class="text-slate-500">Helpline</span>
                            <span class="truncate font-semibold text-brand">{{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Promo</span>
                            <span class="rounded bg-brand-soft px-1.5 py-0.5 font-mono font-bold text-brand">WELCOME10</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-slate-900 p-3.5 text-white shadow-xs">
                    <p data-i18n="sb_member_hub" class="text-[10px] font-bold uppercase tracking-widest text-emerald-300">Member Hub</p>
                    <p data-i18n="sb_member_desc" class="mt-1.5 text-[11px] leading-relaxed text-slate-300">
                        Manage bookings, wishlists &amp; ratings.
                    </p>
                    <a href="/dashboard" data-i18n="my_dashboard" class="btn-brand mt-3 block w-full rounded-xl py-1.5 text-center text-[11px] font-semibold transition">
                        My Dashboard
                    </a>
                </div>

                @if (!empty($siteSettings['mobile_app_apk_url']))
                    <div id="pc-download-mobile-app-card" class="hidden lg:block rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-3.5 shadow-xs">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">📱 Mobile App</p>
                        <p class="mt-1 text-xs font-bold text-slate-900">Download Mobile App</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-600">
                            Get our Android app directly on your device.
                        </p>
                        @if (!empty($siteSettings['mobile_app_apk_name']) || !empty($siteSettings['mobile_app_apk_size']))
                            <p class="mt-1.5 truncate font-mono text-[10px] font-medium text-slate-500">
                                {{ $siteSettings['mobile_app_apk_name'] ?? 'app.apk' }}@if (!empty($siteSettings['mobile_app_apk_size'])) · {{ $siteSettings['mobile_app_apk_size'] }}@endif
                            </p>
                        @endif
                        <a
                            href="{{ $siteSettings['mobile_app_apk_url'] }}"
                            download="{{ $siteSettings['mobile_app_apk_name'] ?: 'traveler-app.apk' }}"
                            class="mt-2.5 flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 py-2 text-[11px] font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                        >
                            <span>⬇ Download APK</span>
                        </a>
                    </div>
                    <script>
                        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                            document.getElementById('pc-download-mobile-app-card')?.remove();
                        }
                    </script>
                @endif
            </div>
        </aside>
    </div>

    <script>
        // Package data for EN & BN live search dropdown suggestions
        @php
            $searchSuggestData = ($packages ?? collect())->map(function ($p) {
                $ev = ($p->tourEvents ?? collect())->first();
                return [
                    'id' => $p->id ?? 0,
                    'title' => $p->title ?? '',
                    'slug' => $p->slug ?? '',
                    'dest' => $p->destination->name ?? '',
                    'price' => (float) ($p->price_per_person ?? 0),
                    'img' => $p->image_url ?? '',
                    'url' => $ev ? route('events.show', $ev->slug) : route('packages.show', $p->slug),
                    'has_event' => (bool) $ev,
                    'event_date' => $ev ? optional($ev->starts_at)->format('d M Y') : '',
                ];
            })->values();
        @endphp
        const SEARCH_PACKAGES = @js($searchSuggestData);

        const BN_SEARCH_ALIASES = [
            ['sajek', 'সাজেক', 'রাঙামাটি', 'মেঘ'],
            ['cox', 'কক্সবাজার', 'সমুদ্র', 'ইনানী', 'সেন্টমার্টিন'],
            ['sylhet', 'সিলেট', 'রাতারগুল', 'জাফলং', 'চা'],
            ['bandarban', 'বান্দরবান', 'নীলগিরি', 'বগালেক'],
            ['sundarban', 'সুন্দরবন', 'ম্যানগ্রোভ', 'বাঘ'],
            ['rangamati', 'রাঙামাটি', 'কাপ্তাই'],
            ['saint martin', 'সেন্টমার্টিন', 'দ্বীপ'],
            ['kuakata', 'কুয়াকাটা', 'সূর্যোদয়'],
            ['tanguar', 'টাঙ্গুয়ার', 'হাওর', 'সুনামগঞ্জ'],
        ];

        function matchesPackageQuery(pkg, rawTerm) {
            const term = rawTerm.trim().toLowerCase();
            if (!term) return true;
            const hay = `${pkg.title} ${pkg.dest}`.toLowerCase();
            if (hay.includes(term)) return true;
            for (const group of BN_SEARCH_ALIASES) {
                if (group.some((kw) => term.includes(kw) || kw.includes(term))) {
                    if (group.some((kw) => hay.includes(kw))) return true;
                }
            }
            return false;
        }

        function bindLivePackageDropdown(inputId, dropdownId) {
            const input = document.getElementById(inputId);
            const box = document.getElementById(dropdownId);
            if (!input || !box) return;

            function render(term) {
                const trimmed = term.trim();
                if (!trimmed) {
                    box.classList.add('hidden');
                    box.innerHTML = '';
                    return;
                }
                const matches = SEARCH_PACKAGES.filter((p) => matchesPackageQuery(p, trimmed)).slice(0, 6);
                if (matches.length === 0) {
                    box.innerHTML = `<p class="px-3 py-2 text-xs text-slate-400">No matching packages found.</p>`;
                    box.classList.remove('hidden');
                    return;
                }
                box.innerHTML = matches.map((p) => `
                    <button type="button" class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-left transition hover:bg-emerald-50" data-pkg-title="${p.title.replace(/"/g, '&quot;')}" data-pkg-url="${p.url}">
                        <img src="${p.img}" alt="" class="h-10 w-12 shrink-0 rounded-lg object-cover bg-stone-100">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-bold text-slate-900">${p.title}</p>
                            <p class="truncate text-[11px] text-slate-500">${p.dest} · ৳${Number(p.price).toLocaleString()} ${p.has_event ? `<span class="ml-1 font-semibold text-emerald-700">· 📅 ${p.event_date}</span>` : ''}</p>
                        </div>
                        <span class="shrink-0 rounded-lg bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">${p.has_event ? 'Book' : 'View'}</span>
                    </button>
                `).join('');
                box.classList.remove('hidden');

                box.querySelectorAll('button[data-pkg-title]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const title = btn.getAttribute('data-pkg-title');
                        input.value = title;
                        box.classList.add('hidden');
                        document.querySelectorAll('.package-card').forEach((card) => {
                            const hay = card.dataset.search || '';
                            card.classList.toggle('hidden', !hay.includes(title.toLowerCase()));
                        });
                    });
                });
            }

            input.addEventListener('input', (e) => {
                const val = e.target.value;
                render(val);
                document.querySelectorAll('.package-card').forEach((card) => {
                    const hay = card.dataset.search || '';
                    const pkgObj = { title: hay, dest: hay };
                    card.classList.toggle('hidden', val.trim() !== '' && !matchesPackageQuery(pkgObj, val));
                });
            });

            input.addEventListener('focus', () => {
                if (input.value.trim() !== '') render(input.value);
            });

            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !box.contains(e.target)) {
                    box.classList.add('hidden');
                }
            });
        }

        // Quick-pick date chip helper + jQuery UI Datepicker
        function setQuickSearchDate(daysAhead) {
            const d = new Date();
            d.setDate(d.getDate() + daysAhead);
            const iso = d.toISOString().slice(0, 10);
            if (window.jQuery && $('#home-search-date').hasClass('hasDatepicker')) {
                $('#home-search-date').datepicker('setDate', d);
            } else {
                const el = document.getElementById('home-search-date');
                if (el) el.value = iso;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.jQuery && jQuery.fn.datepicker) {
                jQuery('#home-search-date').datepicker({
                    dateFormat: 'yy-mm-dd',
                    minDate: 0,
                    changeMonth: true,
                    changeYear: true,
                });
            }
            bindLivePackageDropdown('package-search', 'hero-search-dropdown');
            bindLivePackageDropdown('home-search-place', 'home-search-dropdown');
        });

        // Countdown timers for Limited-Time Offers
        function updateOfferCountdowns() {
            document.querySelectorAll('.offer-countdown').forEach((el) => {
                const end = new Date(el.dataset.endsAt).getTime();
                const diff = end - Date.now();
                if (isNaN(end) || diff <= 0) {
                    el.textContent = 'Offer Ended';
                    return;
                }
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                el.textContent = `Ends in ${d}d ${String(h).padStart(2, '0')}h ${String(m).padStart(2, '0')}m ${String(s).padStart(2, '0')}s`;
            });
        }
        updateOfferCountdowns();
        setInterval(updateOfferCountdowns, 1000);

        // Limited-Time Offers right-to-left slider
        function slideOffers(dir) {
            const slider = document.getElementById('offers-slider');
            if (!slider) return;
            const step = Math.max(320, Math.floor(slider.clientWidth * 0.52));
            if (dir > 0 && slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 10) {
                slider.scrollTo({ left: 0, behavior: 'smooth' });
            } else if (dir < 0 && slider.scrollLeft <= 10) {
                slider.scrollTo({ left: slider.scrollWidth, behavior: 'smooth' });
            } else {
                slider.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
        }

        (function initOffersAutoSlider() {
            const slider = document.getElementById('offers-slider');
            if (!slider || slider.children.length <= 1) return;
            let paused = false;
            slider.addEventListener('mouseenter', () => { paused = true; });
            slider.addEventListener('mouseleave', () => { paused = false; });
            slider.addEventListener('touchstart', () => { paused = true; }, { passive: true });
            slider.addEventListener('touchend', () => { paused = false; }, { passive: true });
            setInterval(() => {
                if (!paused) slideOffers(1);
            }, 3800);
        })();

        // Reviews slider
        function slideReviews(dir) {
            const slider = document.getElementById('reviews-slider');
            if (!slider) return;
            slider.scrollBy({ left: dir * 340, behavior: 'smooth' });
        }

        // Wishlist toggle
        async function toggleWishlist(packageId, btn) {
            const token = window.TravelerAuth?.getToken();
            if (!token) {
                window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
                return;
            }
            try {
                const res = await fetch('/api/wishlists/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token,
                    },
                    body: JSON.stringify({ package_id: packageId }),
                });
                const data = await res.json();
                if (res.ok && data.data) {
                    const svg = btn.querySelector('svg');
                    if (data.data.wishlisted) {
                        btn.classList.add('text-rose-600');
                        svg.setAttribute('fill', 'currentColor');
                    } else {
                        btn.classList.remove('text-rose-600');
                        svg.setAttribute('fill', 'none');
                    }
                }
            } catch {}
        }

        document.addEventListener('DOMContentLoaded', async () => {
            const user = window.TravelerAuth?.getUser();
            const token = window.TravelerAuth?.getToken();

            // Pre-fill review hint & contact form if logged in
            const hint = document.getElementById('review-auth-hint');
            if (hint) {
                hint.textContent = user ? `Signed in as ${user.name}` : 'Login recommended to link your profile';
            }
            if (user) {
                const ctName = document.getElementById('ct-name');
                const ctEmail = document.getElementById('ct-email');
                if (ctName && !ctName.value) ctName.value = user.name || '';
                if (ctEmail && !ctEmail.value) ctEmail.value = user.email || '';
            }

            // Load user's wishlist hearts
            if (token) {
                try {
                    const res = await fetch('/api/wishlists', {
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                    });
                    const data = await res.json();
                    if (res.ok && Array.isArray(data.data)) {
                        const ids = new Set(data.data.map((w) => Number(w.package_id)));
                        document.querySelectorAll('.wishlist-btn').forEach((btn) => {
                            if (ids.has(Number(btn.dataset.packageId))) {
                                btn.classList.add('text-rose-600');
                                btn.querySelector('svg')?.setAttribute('fill', 'currentColor');
                            }
                        });
                    }
                } catch {}
            }

            // Review submission
            document.getElementById('home-review-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fb = document.getElementById('home-review-feedback');
                const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                if (token) headers['Authorization'] = 'Bearer ' + token;

                const payload = {
                    package_id: Number(document.getElementById('rev-package-id').value),
                    rating: Number(document.getElementById('rev-rating').value),
                    highlight_tag: document.getElementById('rev-highlight').value.trim() || null,
                    photo_url: document.getElementById('rev-photo').value.trim() || null,
                    comment: document.getElementById('rev-comment').value.trim(),
                    reviewer_name: user?.name || 'Guest Traveler',
                };

                try {
                    const res = await fetch('/api/v1/reviews', { method: 'POST', headers, body: JSON.stringify(payload) });
                    const data = await res.json();
                    const msg = res.ok ? 'Thank you! Your rating & review has been published.' : (data.message || 'Could not submit review.');
                    window.TravelerToast(msg, res.ok ? 'success' : 'error');
                    fb.textContent = msg;
                    fb.className = 'mt-2 text-xs font-semibold ' + (res.ok ? 'text-emerald-700' : 'text-rose-600');
                    fb.classList.remove('hidden');
                    if (res.ok) setTimeout(() => window.location.reload(), 900);
                } catch {
                    window.TravelerToast('Network error submitting review.', 'error');
                    fb.textContent = 'Network error submitting review.';
                    fb.className = 'mt-2 text-xs font-semibold text-rose-600';
                    fb.classList.remove('hidden');
                }
            });

            // Main newsletter form
            document.getElementById('main-newsletter-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fb = document.getElementById('main-newsletter-feedback');
                try {
                    const res = await fetch('/api/newsletter/subscribe', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            name: document.getElementById('nl-name').value.trim() || null,
                            email: document.getElementById('nl-email').value.trim(),
                        }),
                    });
                    const data = await res.json();
                    window.TravelerToast(data.message || (res.ok ? 'Subscribed!' : 'Subscription failed.'), res.ok ? 'success' : 'error');
                    fb.textContent = data.message || 'Subscribed!';
                    fb.className = 'text-xs font-medium ' + (res.ok ? 'text-emerald-300' : 'text-rose-300');
                    fb.classList.remove('hidden');
                    if (res.ok) e.target.reset();
                } catch {}
            });

            // Contact inquiry form
            document.getElementById('contact-form')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fb = document.getElementById('contact-feedback');
                const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
                if (token) headers['Authorization'] = 'Bearer ' + token;

                try {
                    const res = await fetch('/api/contact', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({
                            name: document.getElementById('ct-name').value.trim(),
                            email: document.getElementById('ct-email').value.trim(),
                            phone: document.getElementById('ct-phone').value.trim() || null,
                            destination_interest: document.getElementById('ct-dest').value.trim() || null,
                            travel_date: document.getElementById('ct-date').value || null,
                            group_size: Number(document.getElementById('ct-group').value || 2),
                            budget_range: document.getElementById('ct-budget').value,
                            subject: document.getElementById('ct-subject').value.trim() || null,
                            message: document.getElementById('ct-message').value.trim(),
                        }),
                    });
                    const data = await res.json();
                    window.TravelerToast(data.message || (res.ok ? 'Inquiry submitted!' : 'Could not send inquiry.'), res.ok ? 'success' : 'error');
                    fb.textContent = data.message || 'Inquiry submitted!';
                    fb.className = 'rounded-xl px-3 py-2 text-xs ' + (res.ok ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-700');
                    fb.classList.remove('hidden');
                    if (res.ok) e.target.reset();
                } catch {
                    window.TravelerToast('Unable to send inquiry right now.', 'error');
                    fb.textContent = 'Unable to send inquiry right now.';
                    fb.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700';
                    fb.classList.remove('hidden');
                }
            });
        });
    </script>
@endsection
