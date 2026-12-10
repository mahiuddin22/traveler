@extends('layouts.app')

@php
    $isPrivacy = ($type ?? 'privacy') === 'privacy';
    $pageTitle = $isPrivacy ? 'Privacy Policy' : 'Terms & Conditions';
    $i18nKey = $isPrivacy ? 'legal_privacy_title' : 'legal_terms_title';
    $bodyHtml = $isPrivacy
        ? ($siteSettings['privacy_policy_html'] ?? '')
        : ($siteSettings['terms_conditions_html'] ?? '');
@endphp

@section('title', $pageTitle.' — '.($siteSettings['site_name'] ?? 'Traveler'))

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-stone-50">
                <span>←</span>
                <span data-i18n="back_home">Back to Home</span>
            </a>
            <div class="flex items-center gap-2 text-xs font-semibold">
                <a href="{{ route('privacy.policy') }}"
                   data-i18n="legal_privacy_title"
                   class="rounded-full px-3.5 py-1.5 transition {{ $isPrivacy ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200' }}">
                    Privacy Policy
                </a>
                <a href="{{ route('terms.conditions') }}"
                   data-i18n="legal_terms_title"
                   class="rounded-full px-3.5 py-1.5 transition {{ ! $isPrivacy ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200' }}">
                    Terms &amp; Conditions
                </a>
            </div>
        </div>

        <article class="rounded-3xl border border-stone-200 bg-white p-8 shadow-sm sm:p-10">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700" data-i18n="legal_eyebrow">Legal &amp; Trust</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl" data-i18n="{{ $i18nKey }}">
                {{ $pageTitle }}
            </h1>
            <p class="mt-2 text-xs text-slate-400">
                <span data-i18n="legal_updated_note">Managed by</span> {{ $siteSettings['site_name'] ?? 'Traveler' }}
            </p>

            <div class="prose prose-slate mt-8 max-w-none space-y-4 text-sm leading-relaxed text-slate-700">
                {!! $bodyHtml !!}
            </div>
        </article>
    </div>
@endsection
