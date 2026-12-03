{{--
    Landing hero.
    The dashboard preview is a hand-built illustration inspired by the user dashboard
    (latest readings, recent activity, weekly progress). All figures are sample data and labelled as such.
--}}
@php
    $focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:focus-visible:outline-blue-400';
@endphp

<section id="home" class="scroll-mt-20 bg-gradient-to-b from-sky-50 to-white dark:from-gray-800 dark:to-gray-900">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">

        {{-- Copy --}}
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-5xl lg:text-5xl xl:text-[3.25rem] lg:leading-[1.1]">
                Take Control of Your Health, One Record at a Time.
            </h1>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600 dark:text-gray-300">
                VitalMetrics is a personal health tracking app. Log your blood pressure, weight and workouts, then see your latest numbers and weekly progress on one dashboard.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-base font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 {{ $focus }}">Get Started</a>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-base font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 {{ $focus }}">Sign In</a>
            </div>

            <p class="mt-6 max-w-xl text-sm text-slate-500 dark:text-gray-400">
                VitalMetrics is a tracking and record-keeping tool. It does not diagnose conditions or replace advice from a healthcare professional.
            </p>
        </div>

        {{-- Dashboard preview (illustration, sample data) --}}
        <div class="w-full max-w-2xl lg:max-w-none">
            <div role="img" aria-label="Illustration of the VitalMetrics dashboard showing sample blood pressure, weight and workout data"
                 class="rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-200/70 dark:border-gray-700 dark:bg-gray-800 dark:shadow-none sm:p-6">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Your dashboard</p>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500 dark:bg-gray-700 dark:text-gray-300">Sample data</span>
                </div>

                {{-- Latest readings --}}
                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-2.5 shadow-sm dark:border-gray-700 dark:bg-gray-900/50 sm:p-4">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-xs font-medium text-slate-500 dark:text-gray-400">Blood pressure</p>
                        <p class="mt-0.5 text-lg font-bold text-slate-900 dark:text-white sm:text-2xl">111/75</p>
                        <p class="text-xs text-slate-500 dark:text-gray-400">mmHg</p>
                        <span class="mt-2 inline-block rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">Normal</span>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-2.5 shadow-sm dark:border-gray-700 dark:bg-gray-900/50 sm:p-4">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="3" />
                                <path d="M8.5 11a4.5 4.5 0 0 1 7 0" />
                                <path d="M12 11l1.5-2" />
                            </svg>
                        </div>
                        <p class="mt-3 text-xs font-medium text-slate-500 dark:text-gray-400">Weight</p>
                        <p class="mt-0.5 text-lg font-bold text-slate-900 dark:text-white sm:text-2xl">72.4</p>
                        <p class="text-xs text-slate-500 dark:text-gray-400">kg</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-2.5 shadow-sm dark:border-gray-700 dark:bg-gray-900/50 sm:p-4">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6.5 7v10M17.5 7v10M3.5 9.5v5M20.5 9.5v5M6.5 12h11" />
                            </svg>
                        </div>
                        <p class="mt-3 text-xs font-medium text-slate-500 dark:text-gray-400">Workout</p>
                        <p class="mt-0.5 text-lg font-bold text-slate-900 dark:text-white sm:text-2xl">30</p>
                        <p class="text-xs text-slate-500 dark:text-gray-400">mins</p>
                    </div>
                </div>

                {{-- Recent activity --}}
                <div class="mt-4 rounded-2xl border border-slate-200 dark:border-gray-700">
                    <p class="border-b border-slate-100 px-4 py-3 text-sm font-semibold text-slate-900 dark:border-gray-700 dark:text-white">Recent activity</p>
                    <ul class="divide-y divide-slate-100 dark:divide-gray-700">
                        <li class="flex items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-800 dark:text-gray-100">Walking</p>
                                <p class="text-xs text-slate-500 dark:text-gray-400">30 mins, 3 km</p>
                            </div>
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">Completed</span>
                        </li>
                        <li class="flex items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-800 dark:text-gray-100">Cycling</p>
                                <p class="text-xs text-slate-500 dark:text-gray-400">45 mins, 15 km</p>
                            </div>
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">Completed</span>
                        </li>
                        <li class="flex items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-800 dark:text-gray-100">Lifting</p>
                                <p class="text-xs text-slate-500 dark:text-gray-400">20 mins</p>
                            </div>
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">Completed</span>
                        </li>
                    </ul>
                </div>

                {{-- Weekly progress --}}
                <div class="mt-4 rounded-2xl border border-slate-200 p-4 dark:border-gray-700">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Weekly progress</p>
                    <div class="mt-3 space-y-3">
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-700 dark:text-gray-200">Blood pressure logs</span>
                                <span class="font-semibold text-blue-600 dark:text-blue-400">60%</span>
                            </div>
                            <div class="mt-1.5 h-2 rounded-full bg-slate-100 dark:bg-gray-700">
                                <div class="h-2 rounded-full bg-blue-500" style="width: 60%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-700 dark:text-gray-200">Workout target</span>
                                <span class="font-semibold text-teal-600 dark:text-teal-400">100%</span>
                            </div>
                            <div class="mt-1.5 h-2 rounded-full bg-slate-100 dark:bg-gray-700">
                                <div class="h-2 rounded-full bg-teal-500" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
