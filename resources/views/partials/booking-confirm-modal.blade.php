{{-- Smooth & Elegant Animated Booking / Pre-Booking Confirmation Popup --}}
<div id="booking-confirm-modal"
     class="fixed inset-0 z-[100] hidden items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="bcm-title"
     aria-hidden="true">

    <div id="bcm-backdrop" class="fixed inset-0 bg-slate-950/60 opacity-0 backdrop-blur-sm transition-opacity duration-300"></div>

    <div id="bcm-card"
         class="relative z-10 w-full max-w-md scale-95 translate-y-3 overflow-hidden rounded-3xl border border-stone-200/90 bg-white opacity-0 shadow-2xl transition-all duration-300 ease-out">

        <div class="bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-600 px-6 py-5 text-white">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-lg shadow-inner backdrop-blur-xs">
                        ✈️
                    </span>
                    <div>
                        <span id="bcm-badge" class="inline-block rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">Booking Review</span>
                        <h3 id="bcm-title" class="mt-0.5 text-base font-bold leading-snug">Confirm Your Reservation</h3>
                    </div>
                </div>
                <button type="button" id="bcm-close-x" class="rounded-xl p-1.5 text-white/80 transition hover:bg-white/15 hover:text-white" aria-label="Close">
                    ✕
                </button>
            </div>
        </div>

        <div class="space-y-4 p-6 text-xs">
            <div class="rounded-2xl border border-stone-200 bg-stone-50/90 p-4 space-y-2.5">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-slate-500">Tour / Package</span>
                    <span id="bcm-item-name" class="text-right font-bold text-slate-900">—</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500">Traveler</span>
                    <span id="bcm-traveler" class="font-semibold text-slate-800">—</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500">Travel Date</span>
                    <span id="bcm-date" class="font-semibold text-slate-800">—</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500">Guests</span>
                    <span id="bcm-guests" class="font-semibold text-slate-800">—</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500">Payment Method</span>
                    <span id="bcm-payment" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">—</span>
                </div>

                <div class="border-t border-stone-200 pt-2.5 space-y-1">
                    <div id="bcm-discount-row" class="hidden flex items-center justify-between text-emerald-700">
                        <span>Discount</span>
                        <span id="bcm-discount" class="font-semibold">-৳0</span>
                    </div>
                    <div class="flex items-center justify-between text-sm font-extrabold text-slate-900">
                        <span id="bcm-total-label">Total Payable</span>
                        <span id="bcm-total" class="text-emerald-700">৳0</span>
                    </div>
                </div>
            </div>

            <p id="bcm-note" class="text-[11px] leading-relaxed text-slate-500 text-center">
                Please review your details carefully before confirming.
            </p>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <button type="button" id="bcm-cancel-btn" class="rounded-xl border border-stone-200 bg-white py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-stone-100">
                    Edit Details
                </button>
                <button type="button" id="bcm-confirm-btn" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:opacity-60">
                    <span id="bcm-confirm-text">Confirm &amp; Proceed</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    window.TravelerConfirmBooking = function (opts) {
        return new Promise((resolve) => {
            const modal = document.getElementById('booking-confirm-modal');
            const backdrop = document.getElementById('bcm-backdrop');
            const card = document.getElementById('bcm-card');
            const confirmBtn = document.getElementById('bcm-confirm-btn');
            const cancelBtn = document.getElementById('bcm-cancel-btn');
            const closeX = document.getElementById('bcm-close-x');

            if (!modal || !confirmBtn) {
                resolve(true);
                return;
            }

            document.getElementById('bcm-badge').textContent = opts.badge || 'Booking Review';
            document.getElementById('bcm-title').textContent = opts.title || 'Confirm Your Reservation';
            document.getElementById('bcm-item-name').textContent = opts.itemName || '—';
            document.getElementById('bcm-traveler').textContent = opts.traveler || '—';
            document.getElementById('bcm-date').textContent = opts.date || 'Flexible';
            document.getElementById('bcm-guests').textContent = opts.guests || '1';
            document.getElementById('bcm-payment').textContent = opts.paymentLabel || 'Pay Cash';
            document.getElementById('bcm-total-label').textContent = opts.totalLabel || 'Total Payable';
            document.getElementById('bcm-total').textContent = opts.totalText || '৳0';
            document.getElementById('bcm-note').textContent = opts.note || 'Please review your details carefully before confirming.';
            document.getElementById('bcm-confirm-text').textContent = opts.confirmText || 'Confirm & Proceed';

            const discRow = document.getElementById('bcm-discount-row');
            if (opts.discountText) {
                document.getElementById('bcm-discount').textContent = opts.discountText;
                discRow.classList.remove('hidden');
            } else {
                discRow.classList.add('hidden');
            }

            confirmBtn.disabled = false;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');

            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
                card.classList.remove('scale-95', 'translate-y-3', 'opacity-0');
                card.classList.add('scale-100', 'translate-y-0', 'opacity-100');
            });

            const cleanup = (accepted) => {
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                card.classList.remove('scale-100', 'translate-y-0', 'opacity-100');
                card.classList.add('scale-95', 'translate-y-3', 'opacity-0');
                modal.setAttribute('aria-hidden', 'true');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    resolve(accepted);
                }, 260);
            };

            const onConfirm = () => {
                confirmBtn.disabled = true;
                cleanup(true);
            };
            const onCancel = () => cleanup(false);

            confirmBtn.onclick = onConfirm;
            cancelBtn.onclick = onCancel;
            closeX.onclick = onCancel;
            backdrop.onclick = onCancel;
        });
    };
</script>
