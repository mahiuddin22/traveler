@extends('layouts.app', ['title' => 'Upcoming Tour Events — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-gradient-to-br from-emerald-950 via-slate-900 to-slate-950 p-7 text-white shadow-lg sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span data-i18n="sec_events_eyebrow" class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-emerald-300">
                        Scheduled Group Departures
                    </span>
                    <h1 data-i18n="sec_events_title" class="font-editorial mt-3 text-3xl font-bold tracking-tight text-white sm:text-5xl">
                        Upcoming Tour Events
                    </h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-sm">
                        Join our scheduled group departures with fixed dates, guaranteed seats, and experienced tour leads.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                    &larr; Back to Home
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($tourEvents as $ev)
                @php
                    $booked = (int) ($ev->booked_travelers ?? 0);
                    $remaining = max(0, (int) $ev->total_seats - $booked);
                    $currency = $siteSettings['currency_symbol'] ?? '৳';
                @endphp
                <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-lg">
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
                            <h2 class="line-clamp-1 text-base font-bold text-slate-900 transition group-hover:text-brand">{{ $ev->title }}</h2>
                        </a>
                        <p class="mt-1.5 line-clamp-1 text-xs text-slate-500">
                            {{ !empty($ev->meeting_point) ? '📍 ' . $ev->meeting_point : 'Scheduled group departure' }}
                        </p>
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
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-stone-200 bg-white p-12 text-center text-sm text-slate-500">
                    No upcoming tour events scheduled right now.
                </div>
            @endforelse
        </div>

        @if ($tourEvents->hasPages())
            <div class="mt-8">
                {{ $tourEvents->links() }}
            </div>
        @endif
    </section>
@endsection
