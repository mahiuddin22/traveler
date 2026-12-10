<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Denied — Traveler</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Hind+Siliguri:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-stone-50 p-4 text-slate-800" style="font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif;">
    <div class="w-full max-w-lg rounded-3xl border border-rose-200 bg-white p-8 text-center shadow-xl sm:p-10">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-50 text-3xl text-rose-600 ring-1 ring-rose-200">
            🔒
        </div>
        <p class="mt-5 text-xs font-bold uppercase tracking-widest text-rose-600">Error 403 · Access Denied</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl" style="font-family: 'Cormorant Garamond', 'Hind Siliguri', serif;">
            Restricted Area
        </h1>
        <p class="mt-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
            {{ $exception->getMessage() ?: 'You do not have permission to view this page. Please sign in with an authorized account.' }}
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <a href="/" class="rounded-2xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                ← Back to Home
            </a>
            <a href="/dashboard" class="rounded-2xl border border-stone-200 bg-stone-50 px-5 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-stone-100">
                My Dashboard
            </a>
            <a href="/login" class="rounded-2xl border border-stone-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-stone-100">
                Switch Account
            </a>
        </div>
    </div>
</body>
</html>
