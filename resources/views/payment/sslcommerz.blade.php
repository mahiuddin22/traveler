@extends('layouts.app', ['title' => 'SSLCommerz Payment — Traveler'])

@section('content')
    <section class="mx-auto max-w-lg px-4 py-12 sm:px-6">
        <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-xl">
            <div class="bg-gradient-to-r from-sky-700 via-blue-700 to-indigo-700 px-6 py-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="inline-block rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">SSLCommerz Gateway</span>
                        <h1 class="mt-1.5 text-lg font-bold">{{ $title }}</h1>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-sky-100">Payable Amount</span>
                        <p class="text-2xl font-extrabold">৳{{ number_format($amount) }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 p-6 text-xs">
                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 space-y-1.5">
                    <div class="flex justify-between"><span class="text-slate-500">Transaction ID</span><span class="font-mono font-bold text-slate-800">{{ $tranId }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Type</span><span class="font-semibold capitalize text-slate-800">{{ $type }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Traveler</span><span class="font-semibold text-slate-800">{{ $record->traveler_name }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Guests</span><span class="font-semibold text-slate-800">{{ $record->travelers_count }} person(s)</span></div>
                </div>

                <div>
                    <p class="mb-2 font-semibold text-slate-700">Select Payment Channel (Sandbox)</p>
                    <div class="grid grid-cols-4 gap-2 text-center font-semibold">
                        <div class="rounded-xl border-2 border-blue-600 bg-blue-50 py-2.5 text-blue-800">Card</div>
                        <div class="rounded-xl border border-stone-200 bg-white py-2.5 text-pink-700">bKash</div>
                        <div class="rounded-xl border border-stone-200 bg-white py-2.5 text-orange-700">Nagad</div>
                        <div class="rounded-xl border border-stone-200 bg-white py-2.5 text-purple-700">Rocket</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <form method="POST" action="{{ route('sslcommerz.cancel', ['type' => $type, 'id' => $record->id]) }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-stone-200 bg-white py-3 font-semibold text-slate-700 transition hover:bg-stone-100">
                            Cancel Payment
                        </button>
                    </form>
                    <form method="POST" action="{{ route('sslcommerz.success', ['type' => $type, 'id' => $record->id]) }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 py-3 font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                            Pay ৳{{ number_format($amount) }} Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
