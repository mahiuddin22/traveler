{{--
  ==============================================================================
  User Manual Flipbook Modal Partial - Traveler
  ==============================================================================
  Features:
  - Vanilla JS + pdf.js (CDN) + StPageFlip (CDN)
  - Realistic 3D book flip physics with hard covers and dynamic shadows
  - 2-page spread on desktop, 1-page portrait on mobile
  - Lazy PDF page rendering on canvas with high-DPI scaling
  - Single Bangla User Manual PDF source (manual-bn.pdf)
  - Full client-side i18n support via window.TravelerI18n (all UI text except PDF)
  - Keyboard controls (Left/Right arrows to flip, Esc to close)
  ==============================================================================
--}}

@php
    $manualPdfVersion = is_file(public_path('manual-bn.pdf')) ? filemtime(public_path('manual-bn.pdf')) : time();
    $manualPdfUrl = asset('manual-bn.pdf') . '?v=' . $manualPdfVersion;
@endphp

<div id="manual-flipbook-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center overflow-hidden p-0.5 transition-all duration-300 sm:p-1.5"
     role="dialog"
     aria-modal="true"
     aria-labelledby="manual-modal-title"
     aria-hidden="true"
     data-pdf-url="{{ $manualPdfUrl }}">

    <!-- Backdrop with Blur -->
    <div id="manual-modal-backdrop"
         class="fixed inset-0 bg-black/60 opacity-0 backdrop-blur-sm transition-opacity duration-300"
         aria-hidden="true"></div>

    <!-- Centered Modal Card Container -->
    <div id="manual-modal-container"
         class="relative z-10 flex h-[97vh] max-h-[98vh] w-full max-w-[99vw] scale-95 flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white opacity-0 shadow-2xl transition-all duration-300 2xl:max-w-[1880px]">

        <!-- 1. Top Header Toolbar -->
        <header class="flex shrink-0 items-center justify-between border-b border-slate-200/80 bg-slate-50/90 px-4 py-2.5 sm:px-6">
            <!-- Left: Icon & Title -->
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-600 shadow-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 id="manual-modal-title" class="text-sm font-bold leading-tight text-slate-900 sm:text-base">
                            <span data-i18n="manual_modal_title">User Manual</span> &bull; {{ $siteSettings['site_name'] ?? 'Traveler' }}
                        </h2>
                    </div>
                    <p data-i18n="manual_modal_subtitle" class="hidden text-[11px] text-slate-500 sm:block">
                        Interactive 3D Flipbook &amp; Operations Guide
                    </p>
                </div>
            </div>

            <!-- Center: Page Counter Pill -->
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-xs sm:flex">
                    <span id="flipbook-page-counter" data-i18n="manual_loading" class="tabular-nums">Loading...</span>
                </div>
            </div>

            <!-- Right: Download & Close Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ $manualPdfUrl }}"
                   download="{{ Str::slug($siteSettings['site_name'] ?? 'Traveler', '_') }}_User_Manual_BN.pdf"
                   id="manual-download-btn"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1 sm:px-3.5 sm:py-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span data-i18n="manual_download_pdf" class="hidden md:inline">Download PDF</span>
                </a>

                <button type="button"
                        id="manual-modal-close-btn"
                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition-colors hover:bg-slate-200 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-400"
                        aria-label="Close User Manual">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </header>

        <!-- 2. Book Display Viewport Area -->
        <main class="relative flex min-h-0 flex-1 items-center justify-center overflow-hidden bg-slate-100/70 p-1 sm:p-2">

            <!-- Overall Loading Spinner State with Progress Bar -->
            <div id="manual-flipbook-loader" class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-white/95 px-4 backdrop-blur-xs transition-opacity duration-300">
                <div class="flex w-full max-w-xs flex-col items-center text-center">
                    <div class="relative mb-3 h-12 w-12">
                        <div class="h-12 w-12 rounded-full border-4 border-slate-200"></div>
                        <div class="absolute top-0 left-0 h-12 w-12 animate-spin rounded-full border-4 border-emerald-500 border-t-transparent"></div>
                    </div>
                    <p id="manual-loader-status" data-i18n="manual_preparing" class="mb-2.5 text-sm font-semibold text-slate-700">Preparing Bangla manual...</p>
                    <div class="mb-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-200 shadow-inner">
                        <div id="modal-loader-progress-bar" class="h-full rounded-full bg-emerald-500 transition-all duration-150 ease-out" style="width: 0%;"></div>
                    </div>
                    <span id="modal-loader-progress-pct" class="text-xs font-bold text-slate-600 tabular-nums">0%</span>
                </div>
            </div>

            <!-- On-Screen Left Navigation Arrow (Previous) -->
            <button type="button"
                    id="manual-nav-prev-btn"
                    class="absolute left-2 z-30 flex h-9 w-9 items-center justify-center rounded-full border border-slate-200/90 bg-white/95 text-slate-700 shadow-md transition-all hover:scale-105 hover:bg-white hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 disabled:pointer-events-none disabled:opacity-20 sm:left-4 sm:h-11 sm:w-11"
                    aria-label="Previous Page">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Flipbook Container -->
            <div class="relative flex h-full w-full items-center justify-center overflow-hidden">
                <div id="manual-flipbook" class="mx-auto opacity-0 shadow-2xl transition-opacity duration-300"></div>
            </div>

            <!-- On-Screen Right Navigation Arrow (Next) -->
            <button type="button"
                    id="manual-nav-next-btn"
                    class="absolute right-2 z-30 flex h-9 w-9 items-center justify-center rounded-full border border-slate-200/90 bg-white/95 text-slate-700 shadow-md transition-all hover:scale-105 hover:bg-white hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 disabled:pointer-events-none disabled:opacity-20 sm:right-4 sm:h-11 sm:w-11"
                    aria-label="Next Page">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </main>

        <!-- 3. Bottom Status & Navigation Footer -->
        <footer class="flex shrink-0 items-center justify-between border-t border-slate-200/80 bg-white px-4 py-2.5 text-xs text-slate-500 sm:px-6">
            <!-- Left Hint -->
            <div class="hidden items-center gap-1.5 text-[11px] text-slate-400 sm:flex">
                <kbd class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600">&#8592;</kbd>
                <kbd class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600">&#8594;</kbd>
                <span data-i18n="manual_to_flip">to flip</span>
                <span class="mx-1">&bull;</span>
                <kbd class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600">Esc</kbd>
                <span data-i18n="manual_to_close">to close</span>
            </div>

            <!-- Center: Subtle Progress Indicator -->
            <div class="flex flex-1 items-center justify-center gap-2 sm:flex-initial">
                <span data-i18n="manual_progress" class="hidden text-[11px] font-medium text-slate-400 sm:inline">Progress</span>
                <div class="h-1.5 w-36 overflow-hidden rounded-full border border-slate-200/60 bg-slate-100 sm:w-48">
                    <div id="flipbook-progress-fill" class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: 10%;"></div>
                </div>
                <span id="flipbook-progress-pct" class="text-[11px] font-bold text-slate-600 tabular-nums">10%</span>
            </div>

            <!-- Right: Quick Jump Buttons -->
            <div class="flex items-center gap-1">
                <button type="button"
                        id="flip-to-start-btn"
                        data-i18n="manual_cover_btn"
                        class="rounded px-2 py-1 text-[11px] font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-emerald-600">
                    Cover
                </button>
                <span class="text-slate-300">&bull;</span>
                <button type="button"
                        id="flip-to-end-btn"
                        data-i18n="manual_end_btn"
                        class="rounded px-2 py-1 text-[11px] font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-emerald-600">
                    End
                </button>
            </div>
        </footer>
    </div>
</div>

{{-- External Libraries: pdf.js + StPageFlip --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>

<script>
(function() {
    'use strict';

    const modal = document.getElementById('manual-flipbook-modal');
    if (!modal) return;

    const backdrop = document.getElementById('manual-modal-backdrop');
    const container = document.getElementById('manual-modal-container');
    const closeBtn = document.getElementById('manual-modal-close-btn');
    const prevBtn = document.getElementById('manual-nav-prev-btn');
    const nextBtn = document.getElementById('manual-nav-next-btn');
    const pageCounter = document.getElementById('flipbook-page-counter');
    const progressFill = document.getElementById('flipbook-progress-fill');
    const progressPct = document.getElementById('flipbook-progress-pct');
    const flipbookMount = document.getElementById('manual-flipbook');
    const loader = document.getElementById('manual-flipbook-loader');
    const loaderStatus = document.getElementById('manual-loader-status');
    const modalLoaderProgressBar = document.getElementById('modal-loader-progress-bar');
    const modalLoaderProgressPct = document.getElementById('modal-loader-progress-pct');
    const toStartBtn = document.getElementById('flip-to-start-btn');
    const toEndBtn = document.getElementById('flip-to-end-btn');

    const t = (key, fallback) => (window.TravelerI18n ? window.TravelerI18n.t(key, fallback) : fallback);

    function updateModalLoadingProgress(percent) {
        const p = Math.max(0, Math.min(100, Math.round(percent)));
        if (modalLoaderProgressBar) modalLoaderProgressBar.style.width = p + '%';
        if (modalLoaderProgressPct) modalLoaderProgressPct.textContent = p + '%';
    }

    const pdfUrl = modal.getAttribute('data-pdf-url') || '{{ asset('manual-bn.pdf') }}';

    if (window.pdfjsLib) {
        try {
            const workerCdn = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            const blob = new Blob([`importScripts("${workerCdn}");`], { type: 'application/javascript' });
            window.pdfjsLib.GlobalWorkerOptions.workerSrc = URL.createObjectURL(blob);
        } catch (e) {
            window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }
    }

    let pdfDoc = null;
    let pageFlipInstance = null;
    let isOpen = false;
    let totalPages = 0;
    let currentPageIndex = 0;
    let renderedPages = new Set();
    let renderingPages = new Set();
    let previouslyFocusedElement = null;

    function openModal() {
        if (isOpen) return;
        isOpen = true;
        previouslyFocusedElement = document.activeElement;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        });

        setTimeout(() => closeBtn.focus(), 100);

        if (!pdfDoc) {
            initPdfAndFlipbook();
        } else if (pageFlipInstance) {
            updatePageFlipSize();
        }
    }

    function closeModal() {
        if (!isOpen) return;
        isOpen = false;

        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');

        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (previouslyFocusedElement && typeof previouslyFocusedElement.focus === 'function') {
                previouslyFocusedElement.focus();
            }
        }, 300);
    }

    window.openManualModal = openModal;
    window.closeManualModal = closeModal;

    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-open-manual], #open-manual-btn');
        if (trigger) {
            e.preventDefault();
            openModal();
        }
    });

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', function(e) {
        if (!isOpen) return;

        if (e.key === 'Escape') {
            e.preventDefault();
            closeModal();
            return;
        }
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            if (pageFlipInstance) pageFlipInstance.flipPrev();
            return;
        }
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            if (pageFlipInstance) pageFlipInstance.flipNext();
            return;
        }
        if (e.key === 'Tab') {
            const focusables = container.querySelectorAll(
                'button:not([disabled]), [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
            );
            if (focusables.length === 0) return;
            const firstElement = focusables[0];
            const lastElement = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === firstElement) {
                e.preventDefault();
                lastElement.focus();
            } else if (!e.shiftKey && document.activeElement === lastElement) {
                e.preventDefault();
                firstElement.focus();
            }
        }
    });

    async function initPdfAndFlipbook() {
        try {
            loader.style.display = 'flex';
            loader.style.opacity = '1';
            updateModalLoadingProgress(5);
            if (loaderStatus) {
                loaderStatus.textContent = t('manual_preparing', 'Preparing Bangla manual...');
            }

            if (!window.pdfjsLib) {
                throw new Error('PDF.js library could not be loaded.');
            }

            const loadingTask = window.pdfjsLib.getDocument({
                url: pdfUrl,
                cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
                cMapPacked: true
            });

            loadingTask.onProgress = function(data) {
                if (data.total > 0) {
                    const fetchPct = Math.round((data.loaded / data.total) * 35);
                    updateModalLoadingProgress(fetchPct);
                }
            };

            pdfDoc = await loadingTask.promise;
            totalPages = pdfDoc.numPages;

            if (totalPages === 0) {
                throw new Error('PDF contains 0 pages.');
            }

            updateModalLoadingProgress(35);
            buildPageElements(totalPages);
            setupPageFlip();

            for (let i = 1; i <= totalPages; i++) {
                await renderPage(i);
                const renderPct = 35 + Math.round((i / totalPages) * 65);
                updateModalLoadingProgress(renderPct);
            }

            updateModalLoadingProgress(100);
            await new Promise(resolve => setTimeout(resolve, 150));

            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
                flipbookMount.style.opacity = '1';
            }, 200);

            updateCounters(0);
        } catch (err) {
            console.error('Error loading User Manual PDF:', err);
            loader.innerHTML = `
                <div class="max-w-md p-6 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 data-i18n="manual_load_error_title" class="mb-1 text-base font-bold text-slate-800">
                        ${t('manual_load_error_title', 'Could not load the manual')}
                    </h3>
                    <p data-i18n="manual_load_error_desc" class="mb-4 text-xs text-slate-500">
                        ${t('manual_load_error_desc', 'The manual PDF is currently unavailable. Please try downloading or reloading.')}
                    </p>
                    <div class="flex items-center justify-center gap-2">
                        <a href="${pdfUrl}" download="Traveler_User_Manual_BN.pdf" data-i18n="manual_direct_download" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-emerald-700">
                            ${t('manual_direct_download', 'Download Directly')}
                        </a>
                        <button type="button" onclick="location.reload()" data-i18n="manual_reload" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-300">
                            ${t('manual_reload', 'Reload')}
                        </button>
                    </div>
                </div>
            `;
        }
    }

    function buildPageElements(numPages) {
        flipbookMount.innerHTML = '';
        const pageLabel = t('manual_page_label', 'Page');

        for (let i = 1; i <= numPages; i++) {
            const pageDiv = document.createElement('div');
            pageDiv.className = 'flip-page relative select-none overflow-hidden bg-white shadow-md';
            pageDiv.setAttribute('data-page', i.toString());
            pageDiv.setAttribute('data-density', (i === 1 || i === numPages) ? 'hard' : 'soft');

            const skeleton = document.createElement('div');
            skeleton.className = 'page-skeleton absolute inset-0 flex flex-col items-center justify-center bg-slate-50 p-4 text-slate-400 transition-opacity';
            skeleton.innerHTML = `
                <div class="mb-2 h-6 w-6 animate-spin rounded-full border-2 border-emerald-500 border-t-transparent"></div>
                <span class="text-[10px] font-medium text-slate-500">${pageLabel} ${i}</span>
            `;

            const canvas = document.createElement('canvas');
            canvas.className = 'page-canvas block h-full w-full';
            canvas.style.display = 'block';
            canvas.style.width = '100%';
            canvas.style.height = '100%';

            pageDiv.appendChild(skeleton);
            pageDiv.appendChild(canvas);
            flipbookMount.appendChild(pageDiv);
        }
    }

    function setupPageFlip() {
        const PageFlipClass = window.St?.PageFlip || window.PageFlip;
        if (!PageFlipClass) {
            throw new Error('StPageFlip library not loaded.');
        }

        const mainEl = container.querySelector('main');
        const availH = mainEl ? Math.max(460, mainEl.clientHeight - 12) : 820;
        const availW = mainEl ? Math.max(320, (mainEl.clientWidth - 96) / 2) : 600;

        let pageH = Math.floor(availH);
        let pageW = Math.floor(pageH * (210 / 297));

        if (window.innerWidth >= 768 && pageW > availW) {
            pageW = Math.floor(availW);
            pageH = Math.floor(pageW * (297 / 210));
        } else if (window.innerWidth < 768) {
            const mobileAvailW = mainEl ? (mainEl.clientWidth - 36) : 360;
            if (pageW > mobileAvailW) {
                pageW = Math.floor(mobileAvailW);
                pageH = Math.floor(pageW * (297 / 210));
            }
        }

        pageFlipInstance = new PageFlipClass(flipbookMount, {
            width: pageW,
            height: pageH,
            size: 'fixed',
            minWidth: 280,
            maxWidth: 960,
            minHeight: 400,
            maxHeight: 1350,
            drawShadow: true,
            maxShadowOpacity: 0.45,
            showCover: true,
            usePortrait: true,
            startPage: 0,
            flippingTime: 650,
            useMouseEvents: true,
            swipeDistance: 25,
            clickEventForward: true
        });

        const pages = flipbookMount.querySelectorAll('.flip-page');
        pageFlipInstance.loadFromHTML(pages);

        pageFlipInstance.on('flip', (e) => {
            currentPageIndex = e.data;
            updateCounters(currentPageIndex);
            lazyRenderSurroundingPages(currentPageIndex);
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (pageFlipInstance) pageFlipInstance.flipPrev();
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            if (pageFlipInstance) pageFlipInstance.flipNext();
        });
    }
    if (toStartBtn) {
        toStartBtn.addEventListener('click', () => {
            if (pageFlipInstance) pageFlipInstance.flip(0);
        });
    }
    if (toEndBtn) {
        toEndBtn.addEventListener('click', () => {
            if (pageFlipInstance && totalPages > 0) pageFlipInstance.flip(totalPages - 1);
        });
    }

    function updatePageFlipSize() {
        if (!pageFlipInstance) return;
        try { pageFlipInstance.update(); } catch (e) {}
    }

    window.addEventListener('resize', debounce(() => {
        if (isOpen && pageFlipInstance) updatePageFlipSize();
    }, 200));

    async function renderPage(pageNum) {
        if (pageNum < 1 || pageNum > totalPages) return;
        if (renderedPages.has(pageNum) || renderingPages.has(pageNum)) return;

        renderingPages.add(pageNum);

        try {
            const page = await pdfDoc.getPage(pageNum);
            const pageEl = flipbookMount.querySelector(`.flip-page[data-page="${pageNum}"]`);
            if (!pageEl) return;

            const canvas = pageEl.querySelector('.page-canvas');
            const skeleton = pageEl.querySelector('.page-skeleton');
            const ctx = canvas.getContext('2d');

            const dpr = window.devicePixelRatio || 1;
            const targetScale = Math.max(2.5, Math.min(3.2, dpr * 2.0));
            const viewport = page.getViewport({ scale: targetScale });

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            await page.render({ canvasContext: ctx, viewport }).promise;

            renderedPages.add(pageNum);
            renderingPages.delete(pageNum);

            if (skeleton) {
                skeleton.style.opacity = '0';
                setTimeout(() => { skeleton.style.display = 'none'; }, 200);
            }
        } catch (err) {
            renderingPages.delete(pageNum);
            console.warn(`Error rendering manual page ${pageNum}:`, err);
        }
    }

    function lazyRenderSurroundingPages(pageIdx) {
        const p = pageIdx + 1;
        renderPage(p);
        renderPage(p + 1);
        renderPage(p + 2);
        renderPage(p - 1);
    }

    function updateCounters(pageIdx) {
        if (!pageFlipInstance || totalPages === 0) return;

        const isPortrait = pageFlipInstance.getOrientation() === 'portrait';
        const coverLbl = t('manual_cover_label', 'Cover');
        const backCoverLbl = t('manual_back_cover_label', 'Back Cover');
        const pageLbl = t('manual_page_label', 'Page');
        let displayText = '';

        if (pageIdx === 0) {
            displayText = `${coverLbl} (1 / ${totalPages})`;
        } else if (pageIdx === totalPages - 1) {
            displayText = `${backCoverLbl} (${totalPages} / ${totalPages})`;
        } else if (isPortrait) {
            displayText = `${pageLbl} ${pageIdx + 1} / ${totalPages}`;
        } else {
            const leftPage = pageIdx + 1;
            const rightPage = Math.min(pageIdx + 2, totalPages);
            displayText = `${pageLbl} ${leftPage}-${rightPage} / ${totalPages}`;
        }

        if (pageCounter) pageCounter.textContent = displayText;

        const progress = Math.min(100, Math.round(((pageIdx + 1) / totalPages) * 100));
        if (progressFill) progressFill.style.width = `${progress}%`;
        if (progressPct) progressPct.textContent = `${progress}%`;

        if (prevBtn) prevBtn.disabled = (pageIdx === 0);
        if (nextBtn) nextBtn.disabled = (pageIdx >= totalPages - 1);
    }

    function updateModalAriaAndDynamicText() {
        if (closeBtn) closeBtn.setAttribute('aria-label', t('manual_close', 'Close User Manual'));
        if (prevBtn) prevBtn.setAttribute('aria-label', t('manual_prev_page', 'Previous Page'));
        if (nextBtn) nextBtn.setAttribute('aria-label', t('manual_next_page', 'Next Page'));
        if (pageFlipInstance && totalPages > 0) {
            updateCounters(currentPageIndex);
        }
    }

    window.addEventListener('traveler:langchange', updateModalAriaAndDynamicText);
    updateModalAriaAndDynamicText();

    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
})();
</script>
