@extends('layouts.app', ['title' => 'Admin Panel — Traveler'])

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        {{-- Unauthorized / Non-admin Guard --}}
        <div id="admin-forbidden" class="hidden rounded-3xl border border-rose-200 bg-rose-50 p-8 text-center">
            <h1 class="text-xl font-bold text-rose-900">Admin Access Required</h1>
            <p class="mt-2 text-sm text-rose-700">Please sign in with an administrator account to manage promo codes.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-flex rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700">
                Back to Home
            </a>
        </div>

        <div id="admin-shell" class="hidden">
            {{-- Header --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">
                        Admin Console
                    </span>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Promo Codes &amp; User Targeting</h1>
                    <p class="mt-1 text-sm text-slate-500">Create general or user-specific discounts and send them directly via WhatsApp.</p>
                </div>
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                {{-- Create / Edit Promo Form --}}
                <div class="lg:col-span-4">
                    <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                        <div class="flex items-center justify-between">
                            <h2 id="promo-form-title" class="text-lg font-bold text-slate-900">Create Promo Code</h2>
                            <button id="promo-cancel-edit" type="button" onclick="resetPromoForm()" class="hidden text-xs font-semibold text-slate-500 hover:text-slate-900">
                                Cancel
                            </button>
                        </div>

                        <form id="promo-form" class="mt-4 space-y-3.5">
                            <input type="hidden" id="promo-edit-id">

                            <div>
                                <label for="promo-code" class="block text-xs font-medium text-slate-700">Promo Code</label>
                                <input id="promo-code" type="text" required placeholder="EID500" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm uppercase outline-none focus:border-emerald-500">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="promo-type" class="block text-xs font-medium text-slate-700">Discount Type</label>
                                    <select id="promo-type" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500">
                                        <option value="percent">Percent (%)</option>
                                        <option value="fixed_bdt">Fixed (৳ BDT)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="promo-value" class="block text-xs font-medium text-slate-700">Value</label>
                                    <input id="promo-value" type="number" step="0.01" min="0" required placeholder="10" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm outline-none focus:border-emerald-500">
                                </div>
                            </div>

                            <div>
                                <label for="promo-expires" class="block text-xs font-medium text-slate-700">Expiry Date (Optional)</label>
                                <input id="promo-expires" type="date" class="mt-1 w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm outline-none focus:border-emerald-500">
                            </div>

                            <div>
                                <label for="promo-package" class="block text-xs font-medium text-slate-700">Package (Optional)</label>
                                <select id="promo-package" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500">
                                    <option value="">All Packages</option>
                                </select>
                            </div>

                            <div>
                                <label for="promo-user" class="block text-xs font-medium text-slate-700">Target Specific User (Optional)</label>
                                <select id="promo-user" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500">
                                    <option value="">All Users (Public Promo)</option>
                                </select>
                            </div>

                            <label class="flex items-center gap-2 pt-1 text-xs font-medium text-slate-700">
                                <input id="promo-active" type="checkbox" checked class="h-4 w-4 rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                                Active immediately
                            </label>

                            <p id="promo-feedback" class="hidden rounded-xl px-3 py-2 text-xs"></p>

                            <button id="promo-submit-btn" type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                Create Promo
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Promo List --}}
                <div class="lg:col-span-8">
                    <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xs sm:p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">All Promo Codes</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Toggle status, edit, or share targeted promos via WhatsApp.</p>
                            </div>
                            <span id="promo-count-badge" class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-slate-700">0</span>
                        </div>

                        <div id="promos-empty" class="mt-6 hidden rounded-2xl border border-dashed border-stone-200 p-8 text-center text-sm text-slate-500">
                            No promo codes found. Create your first promo on the left.
                        </div>

                        {{-- Mobile Cards (375px) --}}
                        <div id="promos-mobile-list" class="mt-5 space-y-3 md:hidden"></div>

                        {{-- Tablet & Desktop Table (768px / 1280px+) --}}
                        <div id="promos-table-wrap" class="mt-5 hidden overflow-x-auto md:block">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-stone-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                        <th class="pb-3 pr-3">Code &amp; Discount</th>
                                        <th class="pb-3 pr-3">Target User</th>
                                        <th class="pb-3 pr-3">Scope &amp; Expiry</th>
                                        <th class="pb-3 pr-3">Status</th>
                                        <th class="pb-3 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="promos-table-body" class="divide-y divide-stone-100"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        let adminPromos = [];

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function formatDiscountLabel(promo) {
            return promo.discount_type === 'percent'
                ? `${Number(promo.discount_value)}% OFF`
                : `৳${Number(promo.discount_value).toLocaleString()} OFF`;
        }

        function normalizeWhatsAppPhone(phone) {
            let digits = String(phone || '').replace(/[^0-9]/g, '');
            if (digits.startsWith('01') && digits.length === 11) {
                digits = '88' + digits;
            }
            return digits;
        }

        function buildWhatsAppUrl(promo) {
            const user = promo.target_user;
            if (!user || !user.phone) return null;

            const digits = normalizeWhatsAppPhone(user.phone);
            if (!digits) return null;

            const discountText = promo.discount_type === 'percent'
                ? `${Number(promo.discount_value)}% off`
                : `৳${Number(promo.discount_value).toLocaleString()} BDT off`;

            const scopeText = promo.package?.title
                ? ` on "${promo.package.title}"`
                : ' on any Traveler tour package';

            const validityText = promo.expires_at
                ? ` Valid until ${String(promo.expires_at).slice(0, 10)}.`
                : ' Limited time offer.';

            const message = `Hi ${user.name}, here is your exclusive Traveler promo code: ${promo.code} (${discountText}${scopeText}).${validityText} Book now at ${window.location.origin}!`;

            return `https://wa.me/${digits}?text=${encodeURIComponent(message)}`;
        }

        function showPromoFeedback(message, isError = false) {
            const el = document.getElementById('promo-feedback');
            el.textContent = message;
            el.className = 'rounded-xl px-3 py-2 text-xs ' + (isError ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700');
        }

        function resetPromoForm() {
            document.getElementById('promo-edit-id').value = '';
            document.getElementById('promo-form').reset();
            document.getElementById('promo-active').checked = true;
            document.getElementById('promo-form-title').textContent = 'Create Promo Code';
            document.getElementById('promo-submit-btn').textContent = 'Create Promo';
            document.getElementById('promo-cancel-edit').classList.add('hidden');
            document.getElementById('promo-feedback').className = 'hidden';
        }

        function startEditPromo(id) {
            const promo = adminPromos.find((p) => p.id === id);
            if (!promo) return;

            document.getElementById('promo-edit-id').value = promo.id;
            document.getElementById('promo-code').value = promo.code;
            document.getElementById('promo-type').value = promo.discount_type;
            document.getElementById('promo-value').value = Number(promo.discount_value);
            document.getElementById('promo-expires').value = promo.expires_at ? String(promo.expires_at).slice(0, 10) : '';
            document.getElementById('promo-package').value = promo.package_id || '';
            document.getElementById('promo-user').value = promo.target_user_id || '';
            document.getElementById('promo-active').checked = Boolean(promo.is_active);

            document.getElementById('promo-form-title').textContent = `Edit ${promo.code}`;
            document.getElementById('promo-submit-btn').textContent = 'Update Promo';
            document.getElementById('promo-cancel-edit').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function togglePromo(id, currentActive) {
            const token = window.TravelerAuth.getToken();
            const res = await fetch(`/api/admin/promos/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({ is_active: !currentActive })
            });
            const json = await res.json();
            if (json.success) {
                await fetchAdminPromos();
            }
        }

        async function deletePromo(id, code) {
            if (!confirm(`Delete promo code ${code}?`)) return;
            const token = window.TravelerAuth.getToken();
            const res = await fetch(`/api/admin/promos/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });
            const json = await res.json();
            if (json.success) {
                await fetchAdminPromos();
            }
        }

        function renderPromos() {
            document.getElementById('promo-count-badge').textContent = `${adminPromos.length} total`;
            const emptyEl = document.getElementById('promos-empty');
            const mobileList = document.getElementById('promos-mobile-list');
            const tableBody = document.getElementById('promos-table-body');
            const tableWrap = document.getElementById('promos-table-wrap');

            if (adminPromos.length === 0) {
                emptyEl.classList.remove('hidden');
                mobileList.innerHTML = '';
                tableWrap.classList.add('hidden');
                return;
            }

            emptyEl.classList.add('hidden');
            tableWrap.classList.remove('hidden');

            mobileList.innerHTML = adminPromos.map((p) => {
                const waUrl = buildWhatsAppUrl(p);
                const userHtml = p.target_user
                    ? `<p class="font-semibold text-slate-800">${escapeHtml(p.target_user.name)}</p><p class="text-[11px] text-slate-500">${escapeHtml(p.target_user.phone || p.target_user.email)}</p>`
                    : `<span class="text-slate-400">All Users</span>`;
                const waBtn = waUrl
                    ? `<a href="${waUrl}" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg bg-emerald-600 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700">Send via WhatsApp</a>`
                    : '';

                return `
                    <div class="rounded-2xl border border-stone-200 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-sm font-bold text-slate-900">${escapeHtml(p.code)}</span>
                            <button type="button" onclick="togglePromo(${p.id}, ${Boolean(p.is_active)})" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${p.is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-stone-100 text-slate-500'}">
                                ${p.is_active ? 'Active' : 'Inactive'}
                            </button>
                        </div>
                        <p class="mt-1 text-xs font-semibold text-emerald-700">${formatDiscountLabel(p)}</p>
                        <div class="mt-2 text-xs">${userHtml}</div>
                        <p class="mt-1 text-[11px] text-slate-400">
                            ${escapeHtml(p.package?.title || 'All packages')} · ${p.expires_at ? 'Exp: ' + String(p.expires_at).slice(0, 10) : 'No expiry'}
                        </p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            ${waBtn}
                            <button type="button" onclick="startEditPromo(${p.id})" class="rounded-lg border border-stone-200 px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-stone-50">Edit</button>
                            <button type="button" onclick="deletePromo(${p.id}, '${escapeHtml(p.code)}')" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-[11px] font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                        </div>
                    </div>
                `;
            }).join('');

            tableBody.innerHTML = adminPromos.map((p) => {
                const waUrl = buildWhatsAppUrl(p);
                const userCell = p.target_user
                    ? `<div><p class="font-semibold text-slate-800">${escapeHtml(p.target_user.name)}</p><p class="text-[11px] text-slate-500">${escapeHtml(p.target_user.phone || p.target_user.email)}</p></div>`
                    : `<span class="text-slate-400">All Users</span>`;
                const waLink = waUrl
                    ? `<a href="${waUrl}" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-emerald-700">WhatsApp</a>`
                    : '';

                return `
                    <tr>
                        <td class="py-3 pr-3">
                            <span class="block font-mono font-bold text-slate-900">${escapeHtml(p.code)}</span>
                            <span class="text-[11px] font-semibold text-emerald-700">${formatDiscountLabel(p)}</span>
                        </td>
                        <td class="py-3 pr-3">${userCell}</td>
                        <td class="py-3 pr-3">
                            <span class="block text-slate-700">${escapeHtml(p.package?.title || 'All Packages')}</span>
                            <span class="text-[11px] text-slate-400">${p.expires_at ? 'Exp: ' + String(p.expires_at).slice(0, 10) : 'No expiry'}</span>
                        </td>
                        <td class="py-3 pr-3">
                            <button type="button" onclick="togglePromo(${p.id}, ${Boolean(p.is_active)})" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold transition ${p.is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-slate-500 hover:bg-stone-200'}">
                                ${p.is_active ? 'Active' : 'Inactive'}
                            </button>
                        </td>
                        <td class="py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                ${waLink}
                                <button type="button" onclick="startEditPromo(${p.id})" class="rounded-lg border border-stone-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:bg-stone-50">Edit</button>
                                <button type="button" onclick="deletePromo(${p.id}, '${escapeHtml(p.code)}')" class="rounded-lg border border-rose-200 px-2.5 py-1 text-[11px] font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function fetchAdminOptions() {
            const token = window.TravelerAuth.getToken();
            const res = await fetch('/api/admin/promos/options', {
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
            });
            const json = await res.json();
            if (!json.success) return;

            const pkgSelect = document.getElementById('promo-package');
            const userSelect = document.getElementById('promo-user');

            (json.data.packages || []).forEach((pkg) => {
                const opt = document.createElement('option');
                opt.value = pkg.id;
                opt.textContent = pkg.title;
                pkgSelect.appendChild(opt);
            });

            (json.data.users || []).forEach((u) => {
                const opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = `${u.name} (${u.phone || u.email})`;
                userSelect.appendChild(opt);
            });
        }

        async function fetchAdminPromos() {
            const token = window.TravelerAuth.getToken();
            const res = await fetch('/api/admin/promos', {
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
            });
            const json = await res.json();
            if (json.success) {
                adminPromos = json.data || [];
                renderPromos();
            }
        }

        document.getElementById('promo-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = window.TravelerAuth.getToken();
            const editId = document.getElementById('promo-edit-id').value;
            const url = editId ? `/api/admin/promos/${editId}` : '/api/admin/promos';
            const method = editId ? 'PATCH' : 'POST';

            const payload = {
                code: document.getElementById('promo-code').value.trim().toUpperCase(),
                discount_type: document.getElementById('promo-type').value,
                discount_value: Number(document.getElementById('promo-value').value),
                expires_at: document.getElementById('promo-expires').value || null,
                package_id: document.getElementById('promo-package').value ? Number(document.getElementById('promo-package').value) : null,
                target_user_id: document.getElementById('promo-user').value ? Number(document.getElementById('promo-user').value) : null,
                is_active: document.getElementById('promo-active').checked
            };

            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();
            if (!json.success) {
                showPromoFeedback(json.message || 'Could not save promo code.', true);
                return;
            }

            resetPromoForm();
            showPromoFeedback(json.message || 'Promo saved successfully.');
            await fetchAdminPromos();
        });

        document.addEventListener('DOMContentLoaded', async () => {
            const token = window.TravelerAuth.getToken();
            const user = window.TravelerAuth.getUser();

            if (!token || !user) {
                window.location.href = '/login?redirect=/admin';
                return;
            }

            if (user.role !== 'admin') {
                document.getElementById('admin-forbidden').classList.remove('hidden');
                return;
            }

            document.getElementById('admin-shell').classList.remove('hidden');
            await Promise.all([fetchAdminOptions(), fetchAdminPromos()]);
        });
    </script>
@endsection
