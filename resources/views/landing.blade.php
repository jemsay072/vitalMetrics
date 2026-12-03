@extends('layouts.landing')

@section('content')

    <x-landing.hero />

    {{-- About --}}
    <section id="about" class="scroll-mt-20 bg-white py-14 dark:bg-gray-900 sm:py-20 lg:py-24">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Your Health Records, Organized in One Place.</h2>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600 dark:text-gray-300">
                    VitalMetrics is a personal health tracking and record organization app. Instead of keeping blood pressure readings, weight entries and workouts in separate notes, you keep them together under one account and see how they add up on a dashboard.
                </p>
                <p class="mt-4 max-w-xl leading-relaxed text-slate-600 dark:text-gray-300">
                    It is a place to keep your own records. It is not a diagnostic tool and does not replace advice from a doctor or other healthcare professional.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
                <p class="text-base font-semibold text-slate-900 dark:text-white">What you can record</p>
                <ul class="mt-5 space-y-5">
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900 dark:text-white">Blood pressure</p>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-gray-300">Systolic, diastolic and pulse, with the time of each reading.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3" /><path d="M8.5 11a4.5 4.5 0 0 1 7 0" /><path d="M12 11l1.5-2" /></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900 dark:text-white">Weight</p>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-gray-300">Your weight with a measurement date and notes.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 7v10M17.5 7v10M3.5 9.5v5M20.5 9.5v5M6.5 12h11" /></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900 dark:text-white">Workouts</p>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-gray-300">Activity type, duration, distance, calories and steps.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <x-landing.features />

    <x-landing.how-it-works />

    {{-- Why VitalMetrics --}}
    @php
        $reasons = [
            [
                'title' => 'Organized health records',
                'text' => 'Blood pressure, weight and workouts sit side by side under one account instead of in separate notes.',
                'chip' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
                'icon' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" />',
            ],
            [
                'title' => 'Accessible tracking history',
                'text' => 'Search earlier entries and page through your history from each tracker.',
                'chip' => 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400',
                'icon' => '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />',
            ],
            [
                'title' => 'Light and Dark Mode',
                'text' => 'Use VitalMetrics in a light or dark theme, whichever is easier on your eyes.',
                'chip' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
                'icon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />',
            ],
            [
                'title' => 'CSV export',
                'text' => 'Download your records as CSV files so you can keep your own copy.',
                'chip' => 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400',
                'icon' => '<path d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14" />',
            ],
        ];
    @endphp

    <section id="why" class="scroll-mt-20 bg-slate-50 py-14 dark:bg-gray-800/50 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Why VitalMetrics</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-gray-300">Simple tools for keeping your health records in order.</p>
            </div>

            <ul class="mt-12 grid gap-x-12 gap-y-8 sm:grid-cols-2">
                @foreach ($reasons as $reason)
                    <li class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $reason['chip'] }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $reason['icon'] !!}</svg>
                        </span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $reason['title'] }}</h3>
                            <p class="mt-1 leading-relaxed text-slate-600 dark:text-gray-300">{{ $reason['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Privacy and security: only describes access controls that exist in the application --}}
    @php
        $protections = [
            [
                'title' => 'Sign in to access your records',
                'text' => 'The dashboard and trackers are only available after you sign in to your account.',
                'icon' => '<rect x="5" y="11" width="14" height="9" rx="2" /><path d="M8 11V8a4 4 0 0 1 8 0v3" />',
            ],
            [
                'title' => 'Verified email addresses',
                'text' => 'Accounts confirm their email address before using the dashboard and trackers.',
                'icon' => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />',
            ],
            [
                'title' => 'Role-based access',
                'text' => 'Accounts have roles with assigned permissions. Users and administrators work in separate areas, and each feature checks that the role allows it.',
                'icon' => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z" />',
            ],
            [
                'title' => 'Password reset by email',
                'text' => 'If you forget your password, you can request a reset link by email.',
                'icon' => '<circle cx="8" cy="15" r="3.5" /><path d="M10.5 12.5 19 4m-3 3 2.5 2.5" />',
            ],
        ];
    @endphp

    <section id="privacy" class="scroll-mt-20 bg-white py-14 dark:bg-gray-900 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Privacy and security</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-gray-300">How access to VitalMetrics works today.</p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ($protections as $item)
                    <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-gray-300">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50 p-6 dark:border-blue-500/20 dark:bg-blue-500/10">
                <p class="font-semibold text-slate-900 dark:text-white">A tracking tool, not a medical device</p>
                <p class="mt-1 text-sm leading-relaxed text-slate-700 dark:text-gray-300">
                    VitalMetrics does not diagnose conditions, and the labels shown on blood pressure readings are for reference only. For questions about your health, talk to a healthcare professional.
                </p>
            </div>
        </div>
    </section>

    <x-landing.cta />

@endsection
