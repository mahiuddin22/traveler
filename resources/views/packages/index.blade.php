@extends('layouts.app', ['title' => 'All Tour Packages — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
        <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 p-7 text-white shadow-lg sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span data-i18n="sec_all_inclusive" class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-emerald-300">
                        All-Inclusive Journeys
                    </span>
                    <h1 data-i18n="sec_curated_packages" class="font-editorial mt-3 text-3xl font-bold tracking-tight text-white sm:text-5xl">
                        Curated Tour Packages
                    </h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-sm">
                        Browse all curated tour packages with full itineraries, inclusions, verified ratings, and instant booking.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                    &larr; Back to Home
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($packages as $package)
                @php
                    $avgRating = round((float) ($package->reviews_avg_rating ?? 5), 1);
                    $revCount = (int) ($package->reviews_count ?? 0);
                    $nextPkgEvent = ($package->tourEvents ?? collect())->first();
                @endphp
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-lg">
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
                            <h2 class="text-lg font-bold text-slate-900 transition group-hover:text-brand">{{ $package->title }}</h2>
                        </a>
                        <p class="mt-1.5 line-clamp-2 flex-1 text-xs leading-relaxed text-slate-500">{{ $package->short_description }}</p>

                        <div class="mt-3">
                            @if ($nextPkgEvent)
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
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
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-stone-200 bg-white p-12 text-center text-sm text-slate-500">
                    No active tour packages available right now.
                </div>
            @endforelse
        </div>

        @if ($packages->hasPages())
            <div class="mt-8">
                {{ $packages->links() }}
            </div>
        @endif
    </section>
@endsection
