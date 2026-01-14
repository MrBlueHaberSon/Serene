<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Serene · Donation Hero</title>

        {{-- This demo assumes Tailwind is already wired into your Laravel app. --}}
        {{-- In your real project, keep using your existing layout/app.blade.php and @vite pipeline. --}}
    </head>
    <body class="bg-slate-950 text-white">
        <x-donation-hero
            headline="Fuel real change—one joyful donation at a time."
            subheadline="Meet Serene the squirrel: a tiny mascot with big gratitude. Donate fast, track progress live, and see exactly what your gift unlocks."
            primary-cta-href="/donate"
            secondary-cta-href="#impact"
            :goal-amount="25000"
            :raised-amount="18740"
            :donor-count="1248"
        />

        <main id="impact" class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
                <h2 class="text-2xl font-semibold tracking-tight text-white">Impact (placeholder)</h2>
                <p class="mt-3 max-w-2xl text-slate-300">
                    Replace this section with your real impact breakdown, receipts, partner orgs, photos, or stories.
                </p>
            </div>
        </main>
    </body>
</html>
