@extends('layouts.app', ['title' => $destination->name . ' — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    @php
        $rawGallery = is_array($destination->gallery) ? array_values(array_filter($destination->gallery)) : [];
        if ($destination->image_url && !in_array($destination->image_url, $rawGallery, true)) {
            array_unshift($rawGallery, $destination->image_url);
        }
        $slides = count($rawGallery) > 0 ? $rawGallery : ['https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=85'];
    @endphp

    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        <a href="{{ route('home') }}#destinations" data-i18n="back_destinations" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-emerald-700">
            &larr; Back to all destinations
        </a>

        {{-- Auto-Sliding Multi-Image Hero Slider --}}
        <div class="mt-5 overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">
            <div class="relative aspect-[21/9] min-h-[260px] overflow-hidden bg-slate-900">
                @foreach ($slides as $idx => $imgUrl)
                    <img
                        src="{{ $imgUrl }}"
                        alt="{{ $destination->name }} slide {{ $idx + 1 }}"
                        class="dest-slide absolute inset-0 h-full w-full object-cover transition-opacity duration-700 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                    >
                @endforeach
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/30 to-transparent"></div>

                @if (count($slides) > 1)
                    <button type="button" onclick="moveDestSlide(-1)" aria-label="Previous image" class="absolute top-1/2 left-4 z-10 -translate-y-1/2 rounded-full bg-white/85 px-3 py-1.5 text-xs font-bold text-slate-900 shadow-md backdrop-blur-sm transition hover:bg-white">&larr;</button>
                    <button type="button" onclick="moveDestSlide(1)" aria-label="Next image" class="absolute top-1/2 right-4 z-10 -translate-y-1/2 rounded-full bg-white/85 px-3 py-1.5 text-xs font-bold text-slate-900 shadow-md backdrop-blur-sm transition hover:bg-white">&rarr;</button>

                    <div class="absolute right-6 bottom-6 z-10 flex items-center gap-1.5">
                        @foreach ($slides as $idx => $imgUrl)
                            <button type="button" onclick="goToDestSlide({{ $idx }})" class="dest-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/50' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="absolute bottom-6 left-6 right-24 z-10 text-white sm:bottom-8 sm:left-8">
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                        {{ $destination->division }}, {{ $destination->country ?? 'Bangladesh' }}
                    </span>
                    <h1 class="font-editorial mt-3 text-4xl font-bold sm:text-5xl">{{ $destination->name }}</h1>
                    <p class="mt-2 max-w-2xl text-xs text-slate-200 sm:text-sm">{{ $destination->summary }}</p>
                </div>
            </div>

            {{-- Multi-Image Thumbnail Strip (just like Package Details) --}}
            @if (count($slides) > 1)
                <div class="flex gap-2.5 overflow-x-auto border-b border-stone-100 bg-stone-50 p-3">
                    @foreach ($slides as $idx => $imgUrl)
                        <button type="button" onclick="goToDestSlide({{ $idx }})" class="dest-thumb h-16 w-24 shrink-0 overflow-hidden rounded-xl border-2 transition hover:opacity-90 {{ $idx === 0 ? 'border-emerald-600' : 'border-stone-200' }}">
                            <img src="{{ $imgUrl }}" alt="Thumbnail {{ $idx + 1 }}" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Full Destination Description (Rich Text Supported) --}}
            <div class="p-6 sm:p-8">
                <h2 class="font-editorial text-2xl font-bold text-slate-900" data-i18n="about_destination">About {{ $destination->name }}</h2>
                @php
                    $destContent = $destination->full_description ?: $destination->summary;
                    $isHtmlDest = $destContent !== strip_tags((string) $destContent);
                @endphp
                <div class="rich-content mt-3 space-y-2 text-sm leading-relaxed text-slate-700 sm:text-base [&_h2]:text-xl [&_h2]:font-bold [&_h3]:text-lg [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-emerald-700 [&_a]:underline">
                    @if ($isHtmlDest)
                        {!! $destContent !!}
                    @else
                        {!! nl2br(e($destContent)) !!}
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="font-editorial text-3xl font-bold text-slate-900"><span data-i18n="available_packages_in">Available Packages in</span> {{ $destination->name }}</h2>
            <p class="mt-1 text-xs text-slate-500" data-i18n="click_package_hint">Click any package to inspect full itinerary, inclusions, ratings &amp; instant booking.</p>

            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($destination->packages as $package)
                    @php
                        $avgRating = round((float) ($package->reviews_avg_rating ?? 5), 1);
                        $revCount = (int) ($package->reviews_count ?? 0);
                    @endphp
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-lg">
                        <a href="{{ route('packages.show', $package->slug) }}" class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                            <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $package->duration_days }} Days · Max {{ $package->max_travelers }} guests</span>
                                <span class="font-semibold text-amber-600">★ {{ number_format($avgRating, 1) }} ({{ $revCount }})</span>
                            </div>
                            <a href="{{ route('packages.show', $package->slug) }}" class="mt-2 block">
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand">{{ $package->title }}</h3>
                            </a>
                            <p class="mt-1.5 flex-1 text-xs leading-relaxed text-slate-500">{{ $package->short_description }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-stone-100 pt-4">
                                <p class="text-base font-bold text-slate-900">{{ $siteSettings['currency_symbol'] ?? '৳' }}{{ number_format((float) $package->price_per_person) }}</p>
                                <a href="{{ route('packages.show', $package->slug) }}" data-i18n="view_details" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold">Package Details &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No active packages for this destination right now.</p>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        let destSlideIdx = 0;
        const destSlides = document.querySelectorAll('.dest-slide');
        const destDots = document.querySelectorAll('.dest-dot');
        const destThumbs = document.querySelectorAll('.dest-thumb');

        function renderDestSlide(nextIdx) {
            if (destSlides.length <= 1) return;
            destSlides[destSlideIdx].classList.remove('opacity-100');
            destSlides[destSlideIdx].classList.add('opacity-0', 'pointer-events-none');
            if (destDots[destSlideIdx]) {
                destDots[destSlideIdx].classList.remove('w-6', 'bg-white');
                destDots[destSlideIdx].classList.add('w-2', 'bg-white/50');
            }
            if (destThumbs[destSlideIdx]) {
                destThumbs[destSlideIdx].classList.remove('border-emerald-600');
                destThumbs[destSlideIdx].classList.add('border-stone-200');
            }

            destSlideIdx = (nextIdx + destSlides.length) % destSlides.length;

            destSlides[destSlideIdx].classList.add('opacity-100');
            destSlides[destSlideIdx].classList.remove('opacity-0', 'pointer-events-none');
            if (destDots[destSlideIdx]) {
                destDots[destSlideIdx].classList.add('w-6', 'bg-white');
                destDots[destSlideIdx].classList.remove('w-2', 'bg-white/50');
            }
            if (destThumbs[destSlideIdx]) {
                destThumbs[destSlideIdx].classList.add('border-emerald-600');
                destThumbs[destSlideIdx].classList.remove('border-stone-200');
            }
        }

        function moveDestSlide(dir) {
            renderDestSlide(destSlideIdx + dir);
        }

        function goToDestSlide(idx) {
            renderDestSlide(idx);
        }

        if (destSlides.length > 1) {
            setInterval(() => moveDestSlide(1), 3800);
        }
    </script>
@endsection
