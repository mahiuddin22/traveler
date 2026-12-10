@extends('layouts.app')

@section('title', 'Search Tours & Events — '.($siteSettings['site_name'] ?? 'Traveler'))

@section('content')
    @php
        $currency = $siteSettings['currency_symbol'] ?? '৳';
    @endphp
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-8 sm:px-6 lg:px-10">
        {{-- Top Search Refinement Bar --}}
        <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p data-i18n="sr_eyebrow" class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">Live Event &amp; Package Search</p>
                    <h1 data-i18n="sr_title" class="font-editorial text-2xl font-bold text-slate-900 sm:text-3xl">Search Results</h1>
                </div>
                <a href="{{ route('home') }}" data-i18n="back_home" class="rounded-full border border-stone-200 px-4 py-1.5 text-xs font-semibold text-slate-700 hover:bg-stone-50">Back to Home</a>
            </div>

            <form action="{{ route('search') }}" method="GET" class="grid items-end gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="sr-date" class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                        <span>📅</span>
                        <span data-i18n="search_date_label">Event / Travel Date</span>
                    </label>
                    <input id="sr-date" name="date" type="text" readonly autocomplete="off" placeholder="YYYY-MM-DD" value="{{ $date }}" class="mt-1.5 w-full cursor-pointer rounded-2xl border-2 border-emerald-500/40 bg-emerald-50/40 px-3.5 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-emerald-600 focus:bg-white">
                </div>
                <div class="md:col-span-4">
                    <label for="sr-q" data-i18n="search_place_label" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Package, Event or Place</label>
                    <input id="sr-q" name="q" type="search" value="{{ $q }}" data-i18n-placeholder="search_place_ph" placeholder="Search Cox’s Bazar, Sajek, Sundarbans..." class="mt-1.5 w-full rounded-2xl border border-stone-200 bg-stone-50/60 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                </div>
                <div class="md:col-span-2">
                    <label for="sr-guests" data-i18n="search_guests_label" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500">Guests</label>
                    <input id="sr-guests" name="guests" type="number" min="1" max="50" value="{{ $guests }}" class="mt-1.5 w-full rounded-2xl border border-stone-200 bg-stone-50/60 px-3.5 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                </div>
                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" data-i18n="search_btn" class="btn-brand flex-1 rounded-2xl px-4 py-2.5 text-sm font-semibold shadow-sm transition">Search</button>
                    <a href="{{ route('search') }}" data-i18n="search_clear" class="inline-flex items-center justify-center rounded-2xl border border-stone-200 px-3 py-2.5 text-xs font-semibold text-slate-600 hover:bg-stone-100">Reset</a>
                </div>
            </form>
        </section>

        {{-- Matching Tour Events --}}
        <section>
            <div class="flex items-end justify-between">
                <div>
                    <span data-i18n="sec_events_eyebrow" class="text-xs font-bold uppercase tracking-widest text-emerald-700">Scheduled Departures</span>
                    <h2 class="font-editorial mt-1 text-2xl font-bold text-slate-900 sm:text-3xl">
                        <span data-i18n="sr_matching_events">Matching Tour Events</span>
                        <span class="text-base font-normal text-slate-400">({{ $events->count() }})</span>
                    </h2>
                </div>
            </div>

            @if ($events->isEmpty())
                <div class="mt-4 rounded-2xl border border-stone-200 bg-white p-6 text-center text-xs text-slate-500" data-i18n="sr_no_events">
                    No scheduled tour events matched your filter. Check matching packages below or try another date.
                </div>
            @else
                <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($events as $ev)
                        @php
                            $booked = (int) ($ev->booked_travelers ?? 0);
                            $remaining = max(0, (int) $ev->total_seats - $booked);
                        @endphp
                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-md">
                            <div class="relative aspect-[16/10] bg-stone-100">
                                <img src="{{ $ev->cover_image_url ?: ($ev->package->image_url ?? '') }}" alt="{{ $ev->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                <span class="absolute top-3 left-3 rounded-full bg-emerald-700 px-3 py-1 text-[11px] font-bold text-white shadow-sm">
                                    📅 {{ optional($ev->starts_at)->format('d M Y, h:i A') }}
                                </span>
                                <span class="absolute top-3 right-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-slate-800">
                                    {{ $remaining }} seats left
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <p class="text-[11px] font-semibold text-emerald-700">{{ $ev->package->title ?? '' }}</p>
                                <h3 class="mt-1 text-base font-bold text-slate-900">{{ $ev->title }}</h3>
                                @if (!empty($ev->meeting_point))
                                    <p class="mt-1.5 text-xs text-slate-500">📍 {{ $ev->meeting_point }}</p>
                                @endif
                                <div class="mt-auto flex items-center justify-between border-t border-stone-100 pt-4">
                                    <p class="text-base font-bold text-slate-900">{{ $currency }}{{ number_format((float) $ev->price_per_person) }}</p>
                                    <a href="{{ route('events.show', $ev->slug) }}" data-i18n="ev_view_book" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold">View &amp; Book</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Matching Packages --}}
        <section>
            <h2 class="font-editorial text-2xl font-bold text-slate-900 sm:text-3xl">
                <span data-i18n="sr_matching_packages">Matching Tour Packages</span>
                <span class="text-base font-normal text-slate-400">({{ $packages->count() }})</span>
            </h2>
            @if ($packages->isEmpty())
                <div class="mt-4 rounded-2xl border border-stone-200 bg-white p-6 text-center text-xs text-slate-500" data-i18n="search_no_results">
                    No packages matched your search. Try clearing filters.
                </div>
            @else
                <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($packages as $package)
                        @php
                            $pkgEvent = ($package->tourEvents ?? collect())->first();
                        @endphp
                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-md">
                            <div class="relative aspect-[16/10] bg-stone-100">
                                <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                <span class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-800">{{ $package->destination->name ?? 'Bangladesh' }}</span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-base font-bold text-slate-900">{{ $package->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $package->short_description }}</p>
                                <div class="mt-auto flex items-center justify-between border-t border-stone-100 pt-4">
                                    <p class="text-base font-bold text-slate-900">{{ $currency }}{{ number_format((float) $package->price_per_person) }}</p>
                                    @if ($pkgEvent)
                                        <a href="{{ route('events.show', $pkgEvent->slug) }}" data-i18n="ev_view_book" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold">View &amp; Book</a>
                                    @else
                                        <a href="{{ route('packages.show', $package->slug) }}" data-i18n="pkg_view_features" class="rounded-xl border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-stone-50">View Features</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.jQuery && jQuery.fn.datepicker) {
                jQuery('#sr-date').datepicker({
                    dateFormat: 'yy-mm-dd',
                    minDate: 0,
                    changeMonth: true,
                    changeYear: true,
                });
            }
        });
    </script>
@endsection
