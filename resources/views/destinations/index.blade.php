@extends('layouts.app', ['title' => 'All Destinations — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-gradient-to-br from-emerald-950 via-slate-900 to-slate-950 p-7 text-white shadow-lg sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span data-i18n="sec_explore_bd" class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-emerald-300">
                        Explore Bangladesh
                    </span>
                    <h1 data-i18n="sec_featured_destinations" class="font-editorial mt-3 text-3xl font-bold tracking-tight text-white sm:text-5xl">
                        Featured Destinations
                    </h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-sm">
                        Handpicked scenic places across Bangladesh designed for peaceful escapes and guided expeditions.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                    &larr; Back to Home
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @forelse ($destinations as $destination)
                <a href="{{ route('destinations.show', $destination->slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="relative aspect-[4/3] overflow-hidden bg-stone-100">
                        <img
                            src="{{ $destination->image_url }}"
                            alt="{{ $destination->name }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            loading="lazy"
                        >
                        @if ($destination->is_featured)
                            <span class="absolute top-2.5 left-2.5 rounded-full bg-emerald-600 px-2.5 py-0.5 text-[10px] font-bold text-white shadow-xs">Featured</span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-semibold text-slate-900 group-hover:text-brand">{{ $destination->name }}</h2>
                            <span class="shrink-0 text-[11px] font-semibold text-brand">{{ $destination->division }}</span>
                        </div>
                        <p class="mt-1.5 line-clamp-2 flex-1 text-xs leading-relaxed text-slate-500">{{ $destination->summary }}</p>
                        <div class="mt-3 flex items-center justify-between border-t border-stone-100 pt-2.5 text-[11px]">
                            <span class="font-semibold text-brand" data-i18n="explore_packages">Explore Packages &rarr;</span>
                            <span class="text-slate-400">{{ (int) ($destination->packages_count ?? 0) }} package(s)</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-stone-200 bg-white p-12 text-center text-sm text-slate-500">
                    No destinations published yet.
                </div>
            @endforelse
        </div>

        @if ($destinations->hasPages())
            <div class="mt-8">
                {{ $destinations->links() }}
            </div>
        @endif
    </section>
@endsection
