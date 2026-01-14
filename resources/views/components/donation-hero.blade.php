@props([
    'headline' => 'Turn small gifts into huge impact.',
    'subheadline' => 'A playful donation hub with real-time progress, crystal-clear goals, and a mascot that cheers every contribution.',
    'primaryCtaText' => 'Donate now',
    'primaryCtaHref' => '/donate',
    'secondaryCtaText' => 'See where it goes',
    'secondaryCtaHref' => '#impact',
    'goalAmount' => 25000,
    'raisedAmount' => 18740,
    'donorCount' => 1248,
])

@php
    $goalAmount = max(1, (int) $goalAmount);
    $raisedAmount = max(0, (int) $raisedAmount);
    $donorCount = max(0, (int) $donorCount);
    $progress = min(100, (int) round(($raisedAmount / $goalAmount) * 100));

    $fmt = fn (int $n) => number_format($n);
@endphp

<section class="relative overflow-hidden bg-slate-950">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-950 to-indigo-950"></div>
        <div class="absolute -top-40 left-1/2 h-[32rem] w-[32rem] -translate-x-1/2 rounded-full bg-[radial-gradient(circle_at_center,rgba(99,102,241,0.35),transparent_60%)] blur-2xl"></div>
        <div class="absolute -bottom-48 -left-24 h-[28rem] w-[28rem] rounded-full bg-[radial-gradient(circle_at_center,rgba(16,185,129,0.18),transparent_60%)] blur-2xl"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:36px_36px] opacity-40"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 py-16 sm:py-24 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-sm text-slate-200">
                    <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(16,185,129,0.15)]"></span>
                    <span class="font-medium">Live campaign</span>
                    <span class="text-slate-400">·</span>
                    <span class="text-slate-300">Every donation gets a cheer</span>
                </div>

                <h1 class="mt-6 text-balance text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    <span class="bg-gradient-to-r from-white via-indigo-100 to-emerald-100 bg-clip-text text-transparent">
                        {{ $headline }}
                    </span>
                </h1>

                <p class="mt-5 max-w-2xl text-pretty text-lg leading-7 text-slate-300">
                    {{ $subheadline }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ $primaryCtaHref }}"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 shadow-[0_0_0_1px_rgba(16,185,129,0.35),0_18px_50px_-18px_rgba(16,185,129,0.65)] transition hover:bg-emerald-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950"
                    >
                        {{ $primaryCtaText }}
                        <span class="ml-2 text-slate-900/80" aria-hidden="true">→</span>
                    </a>

                    <a
                        href="{{ $secondaryCtaHref }}"
                        class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950"
                    >
                        {{ $secondaryCtaText }}
                    </a>

                    <div class="sm:ml-2 text-sm text-slate-300">
                        <span class="font-semibold text-white">{{ $fmt($donorCount) }}</span>
                        donors ·
                        <span class="font-semibold text-white">{{ $progress }}%</span>
                        to goal
                    </div>
                </div>

                <div class="mt-10 rounded-2xl border border-white/10 bg-white/5 p-5 shadow-[0_1px_0_0_rgba(255,255,255,0.06)_inset]">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Raised</div>
                            <div class="mt-1 text-2xl font-semibold text-white">${{ $fmt($raisedAmount) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Goal</div>
                            <div class="mt-1 text-2xl font-semibold text-white">${{ $fmt($goalAmount) }}</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="h-3 w-full overflow-hidden rounded-full bg-slate-900/60 ring-1 ring-white/10">
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-emerald-400 via-indigo-400 to-emerald-300 shadow-[0_0_24px_rgba(99,102,241,0.35)]"
                                style="width: {{ $progress }}%"
                                role="progressbar"
                                aria-label="Donation progress"
                                aria-valuenow="{{ $progress }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-300">
                            <span>Next milestone: <span class="font-semibold text-white">${{ $fmt((int) ceil($goalAmount * 0.8)) }}</span></span>
                            <span class="inline-flex items-center gap-2">
                                <span class="inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
                                Fast, secure checkout
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-slate-900/40 px-3 py-1 text-xs font-semibold text-slate-200">Tax-deductible</span>
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-slate-900/40 px-3 py-1 text-xs font-semibold text-slate-200">Monthly option</span>
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-slate-900/40 px-3 py-1 text-xs font-semibold text-slate-200">Impact updates</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative rounded-3xl border border-white/10 bg-white/5 p-6 shadow-[0_1px_0_0_rgba(255,255,255,0.06)_inset]">
                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-indigo-500/20 blur-2xl"></div>
                    <div class="absolute -left-10 -bottom-10 h-32 w-32 rounded-full bg-emerald-500/10 blur-2xl"></div>

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-white">Mascot on duty</div>
                            <p class="mt-1 text-sm text-slate-300">
                                Meet <span class="font-semibold text-white">Serene</span> — the tiny squirrel who celebrates every gift with big gratitude.
                            </p>
                        </div>
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-slate-900/40 px-3 py-1 text-xs font-semibold text-slate-200">
                            “Thank you!” mode
                        </span>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Suggested</div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ([10, 25, 50, 100] as $amt)
                                    <a
                                        href="{{ $primaryCtaHref }}?amount={{ $amt }}"
                                        class="inline-flex items-center rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950"
                                    >
                                        ${{ $amt }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Today’s cheer</div>
                            <div class="mt-2 text-sm text-slate-200">
                                <span class="font-semibold text-white">“You’re powering warm meals.”</span>
                                <div class="mt-2 flex items-center gap-2 text-xs text-slate-400">
                                    <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                                    Updated moments ago
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="flex items-center gap-3">
                            <div class="relative h-16 w-16 shrink-0">
                                <svg viewBox="0 0 128 128" class="h-full w-full drop-shadow-[0_20px_45px_rgba(0,0,0,0.35)]" role="img" aria-label="Serene the squirrel mascot">
                                    <defs>
                                        <linearGradient id="fur" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0" stop-color="#FBBF24"/>
                                            <stop offset="1" stop-color="#F97316"/>
                                        </linearGradient>
                                        <linearGradient id="hoodie" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0" stop-color="#34D399"/>
                                            <stop offset="1" stop-color="#60A5FA"/>
                                        </linearGradient>
                                    </defs>

                                    <!-- Tail -->
                                    <path d="M98 72c12-10 16-27 7-40-8-11-23-14-35-7 10 2 18 9 21 18 3 9 1 20-7 29-6 7-15 11-24 12 14 6 29 3 38-12z" fill="url(#fur)" opacity=".95"/>
                                    <path d="M92 39c4 6 4 14-1 21" stroke="rgba(255,255,255,0.55)" stroke-width="6" stroke-linecap="round" opacity=".55"/>

                                    <!-- Body -->
                                    <path d="M32 74c0-20 15-36 35-36s35 16 35 36v18c0 16-16 28-35 28S32 108 32 92V74z" fill="url(#fur)"/>
                                    <path d="M40 74c0-16 12-28 27-28s27 12 27 28" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>

                                    <!-- Hoodie -->
                                    <path d="M38 78c6 6 16 10 29 10s23-4 29-10v16c0 12-13 22-29 22S38 106 38 94V78z" fill="url(#hoodie)"/>
                                    <path d="M52 88c0 6 6 11 15 11s15-5 15-11" fill="none" stroke="rgba(15,23,42,0.45)" stroke-width="5" stroke-linecap="round"/>

                                    <!-- Face -->
                                    <circle cx="56" cy="66" r="6" fill="#0F172A"/>
                                    <circle cx="78" cy="66" r="6" fill="#0F172A"/>
                                    <path d="M61 78c2 3 5 5 8 5s6-2 8-5" fill="none" stroke="#0F172A" stroke-width="5" stroke-linecap="round"/>
                                    <circle cx="50" cy="72" r="6" fill="rgba(251,113,133,0.35)"/>
                                    <circle cx="84" cy="72" r="6" fill="rgba(251,113,133,0.35)"/>

                                    <!-- Ears -->
                                    <path d="M44 54c-6-8-6-18 0-26 10 2 16 10 16 20" fill="url(#fur)"/>
                                    <path d="M90 54c6-8 6-18 0-26-10 2-16 10-16 20" fill="url(#fur)"/>
                                    <path d="M48 45c-2-4-2-8 0-12" stroke="rgba(255,255,255,0.55)" stroke-width="5" stroke-linecap="round" opacity=".7"/>
                                    <path d="M86 45c2-4 2-8 0-12" stroke="rgba(255,255,255,0.55)" stroke-width="5" stroke-linecap="round" opacity=".7"/>
                                </svg>
                                <span class="pointer-events-none absolute -bottom-1 -right-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-400 text-xs font-black text-slate-950 shadow-[0_10px_25px_-10px_rgba(16,185,129,0.9)]">
                                    +
                                </span>
                            </div>

                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-white">Instant thank-you note</div>
                                <p class="mt-1 text-sm text-slate-300">
                                    “You’re the reason this page exists. Seriously.”<span class="text-slate-400"> — Serene</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                        <div class="inline-flex items-center gap-2">
                            <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            Secure payments
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <span class="inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
                            Transparent reporting
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <span class="inline-flex h-2 w-2 rounded-full bg-rose-300"></span>
                            Cancel anytime
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
