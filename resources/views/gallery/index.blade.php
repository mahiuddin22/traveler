@extends('layouts.app', ['title' => 'Gallery — ' . ($siteSettings['site_name'] ?? 'Traveler')])

@section('content')
    <section class="w-full px-4 py-8 sm:px-6 lg:px-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand" data-i18n="gal_kicker">Visual Stories</span>
                <h1 class="font-editorial mt-1 text-3xl font-bold text-slate-900 sm:text-5xl" data-i18n="nav_gallery">Gallery</h1>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm" data-i18n="gal_subtitle">Curated travel photos and expedition videos from across Bangladesh.</p>
            </div>

            <div class="inline-flex rounded-2xl border border-stone-200 bg-white p-1 text-xs font-semibold shadow-2xs">
                <button type="button" onclick="filterGallery('all', this)" class="gal-filter-btn rounded-xl bg-slate-900 px-3.5 py-1.5 text-white transition" data-i18n="gal_all">All</button>
                <button type="button" onclick="filterGallery('image', this)" class="gal-filter-btn rounded-xl px-3.5 py-1.5 text-slate-600 transition hover:text-slate-900" data-i18n="gal_photos">Photos</button>
                <button type="button" onclick="filterGallery('video', this)" class="gal-filter-btn rounded-xl px-3.5 py-1.5 text-slate-600 transition hover:text-slate-900" data-i18n="gal_videos">Videos</button>
            </div>
        </div>

        <div id="frontend-gallery-grid" class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($mediaItems as $item)
                <article class="gal-card group overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xs transition hover:shadow-md" data-type="{{ $item->type }}">
                    @if ($item->type === 'video')
                        <div class="relative aspect-[16/10] bg-slate-950">
                            <video src="{{ $item->url }}" controls preload="metadata" class="h-full w-full object-cover"></video>
                            <span class="pointer-events-none absolute top-3 left-3 rounded-full bg-rose-600 px-2.5 py-0.5 text-[10px] font-bold uppercase text-white">Video</span>
                        </div>
                    @else
                        <button type="button" onclick="openLightbox('{{ $item->url }}', '{{ addslashes($item->title ?: $item->file_name) }}')" class="block w-full text-left">
                            <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                                <img src="{{ $item->url }}" alt="{{ $item->title ?: $item->file_name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                            </div>
                        </button>
                    @endif
                    <div class="flex items-center justify-between px-4 py-3 text-xs">
                        <p class="truncate font-semibold text-slate-900">{{ $item->title ?: $item->file_name }}</p>
                        <span class="shrink-0 rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-slate-500">{{ $item->type }}</span>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-stone-200 bg-white p-10 text-center text-sm text-slate-500">
                    No photos or videos published in the gallery yet.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $mediaItems->links() }}
        </div>
    </section>

    {{-- Photo Lightbox --}}
    <div id="gal-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4 backdrop-blur-sm" onclick="if(event.target === this) closeLightbox()">
        <div class="relative max-w-4xl w-full">
            <button type="button" onclick="closeLightbox()" class="absolute -top-10 right-0 rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white hover:bg-white/25">✕ Close</button>
            <img id="gal-lightbox-img" src="" alt="" class="max-h-[82vh] w-full rounded-2xl object-contain shadow-2xl">
            <p id="gal-lightbox-caption" class="mt-2 text-center text-xs font-medium text-slate-200"></p>
        </div>
    </div>

    <script>
        function filterGallery(type, btn) {
            document.querySelectorAll('.gal-filter-btn').forEach((b) => {
                b.classList.remove('bg-slate-900', 'text-white');
                b.classList.add('text-slate-600');
            });
            btn.classList.add('bg-slate-900', 'text-white');
            btn.classList.remove('text-slate-600');

            document.querySelectorAll('.gal-card').forEach((card) => {
                card.classList.toggle('hidden', type !== 'all' && card.dataset.type !== type);
            });
        }

        function openLightbox(url, caption) {
            document.getElementById('gal-lightbox-img').src = url;
            document.getElementById('gal-lightbox-caption').textContent = caption;
            const lb = document.getElementById('gal-lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
        }

        function closeLightbox() {
            const lb = document.getElementById('gal-lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
        }
    </script>
@endsection
