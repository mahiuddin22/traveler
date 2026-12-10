@extends('layouts.app', ['title' => 'Gallery — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
        {{-- Editorial Gallery Hero Header --}}
        <div class="relative overflow-hidden rounded-3xl border border-stone-200 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 p-7 text-white shadow-lg sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-emerald-300 backdrop-blur-xs" data-i18n="gal_kicker">
                        Visual Stories
                    </span>
                    <h1 class="font-editorial mt-3 text-3xl font-bold tracking-tight text-white sm:text-5xl" data-i18n="nav_gallery">
                        Gallery
                    </h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-sm" data-i18n="gal_subtitle">
                        Curated travel photos and expedition videos from across Bangladesh.
                    </p>
                </div>

                <div class="inline-flex rounded-2xl border border-white/15 bg-white/10 p-1 text-xs font-semibold backdrop-blur-md">
                    <button type="button" onclick="filterGallery('all', this)" class="gal-filter-btn rounded-xl bg-white px-4 py-2 text-slate-900 shadow-xs transition" data-i18n="gal_all">All</button>
                    <button type="button" onclick="filterGallery('image', this)" class="gal-filter-btn rounded-xl px-4 py-2 text-slate-200 transition hover:text-white" data-i18n="gal_photos">Photos</button>
                    <button type="button" onclick="filterGallery('video', this)" class="gal-filter-btn rounded-xl px-4 py-2 text-slate-200 transition hover:text-white" data-i18n="gal_videos">Videos</button>
                </div>
            </div>
        </div>

        {{-- Aesthetic Masonry / Editorial Showcase Grid --}}
        <div id="frontend-gallery-grid" class="mt-8 columns-1 gap-5 space-y-5 sm:columns-2 lg:columns-3 xl:columns-4">
            @php
                $photoItems = [];
            @endphp
            @forelse ($mediaItems as $item)
                @php
                    $itemTitle = $item->title ?: $item->file_name;
                    $itemDesc = trim((string) ($item->description ?? ''));
                    if ($item->type !== 'video') {
                        $photoIdx = count($photoItems);
                        $photoItems[] = [
                            'url' => $item->url,
                            'title' => $itemTitle,
                            'desc' => $itemDesc,
                        ];
                    }
                @endphp
                <article class="gal-card group break-inside-avoid overflow-hidden rounded-3xl border border-stone-200/90 bg-white shadow-xs transition duration-300 hover:-translate-y-1 hover:shadow-xl" data-type="{{ $item->type }}">
                    @if ($item->type === 'video')
                        <div class="relative overflow-hidden bg-slate-950">
                            <video src="{{ $item->url }}" controls preload="metadata" class="aspect-[16/11] w-full object-cover"></video>
                            <span class="pointer-events-none absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-rose-600/95 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm">
                                ▶ Video
                            </span>
                        </div>
                    @else
                        <button type="button" onclick="openLightbox({{ $photoIdx }})" class="relative block w-full overflow-hidden bg-stone-100 text-left">
                            <img src="{{ $item->url }}" alt="{{ $itemTitle }}" class="w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>
                            <span class="pointer-events-none absolute right-3 bottom-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-xs text-slate-900 opacity-0 shadow-md backdrop-blur-xs transition duration-300 group-hover:opacity-100">
                                ⤢
                            </span>
                        </button>
                    @endif

                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-sm font-bold leading-snug text-slate-900">{{ $itemTitle }}</h2>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-700">{{ $item->type }}</span>
                        </div>
                        @if ($itemDesc !== '')
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $itemDesc }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-stone-200 bg-white p-12 text-center text-sm text-slate-500">
                    No photos or videos published in the gallery yet.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $mediaItems->links() }}
        </div>
    </section>

    {{-- Upgraded Photo Lightbox with Title, Description & Prev/Next --}}
    <div id="gal-lightbox" class="fixed inset-0 z-[9998] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-md" onclick="if(event.target === this) closeLightbox()">
        <div class="relative w-full max-w-4xl">
            <button type="button" onclick="closeLightbox()" class="absolute -top-11 right-0 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-white/25">✕ Close</button>
            <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">
                <img id="gal-lightbox-img" src="" alt="" class="max-h-[72vh] w-full bg-slate-950 object-contain">
                <button type="button" onclick="stepLightbox(-1)" class="absolute top-1/2 left-3 -translate-y-1/2 rounded-full bg-slate-950/70 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-600" aria-label="Previous photo">&larr;</button>
                <button type="button" onclick="stepLightbox(1)" class="absolute top-1/2 right-3 -translate-y-1/2 rounded-full bg-slate-950/70 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-600" aria-label="Next photo">&rarr;</button>
                <div class="border-t border-white/10 bg-slate-900/95 px-6 py-4 text-white">
                    <h3 id="gal-lightbox-title" class="text-sm font-bold sm:text-base"></h3>
                    <p id="gal-lightbox-desc" class="mt-1 hidden text-xs leading-relaxed text-slate-300"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const GALLERY_PHOTOS = @js($photoItems ?? []);
        let currentPhotoIdx = 0;

        function filterGallery(type, btn) {
            document.querySelectorAll('.gal-filter-btn').forEach((b) => {
                b.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                b.classList.add('text-slate-200');
            });
            btn.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
            btn.classList.remove('text-slate-200');

            document.querySelectorAll('.gal-card').forEach((card) => {
                card.classList.toggle('hidden', type !== 'all' && card.dataset.type !== type);
            });
        }

        function openLightbox(idx) {
            if (!GALLERY_PHOTOS.length) return;
            currentPhotoIdx = Math.max(0, Math.min(idx, GALLERY_PHOTOS.length - 1));
            const item = GALLERY_PHOTOS[currentPhotoIdx];
            document.getElementById('gal-lightbox-img').src = item.url;
            document.getElementById('gal-lightbox-title').textContent = item.title || '';
            const descEl = document.getElementById('gal-lightbox-desc');
            if (item.desc) {
                descEl.textContent = item.desc;
                descEl.classList.remove('hidden');
            } else {
                descEl.textContent = '';
                descEl.classList.add('hidden');
            }
            const lb = document.getElementById('gal-lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
        }

        function stepLightbox(delta) {
            if (!GALLERY_PHOTOS.length) return;
            const next = (currentPhotoIdx + delta + GALLERY_PHOTOS.length) % GALLERY_PHOTOS.length;
            openLightbox(next);
        }

        function closeLightbox() {
            const lb = document.getElementById('gal-lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
        }

        document.addEventListener('keydown', (e) => {
            const lb = document.getElementById('gal-lightbox');
            if (!lb || lb.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') stepLightbox(-1);
            if (e.key === 'ArrowRight') stepLightbox(1);
        });
    </script>
@endsection
