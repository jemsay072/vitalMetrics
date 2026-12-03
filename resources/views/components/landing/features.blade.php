{{--
    Landing features. Only features confirmed in the application are listed.
    Icons are inline SVG (no new dependencies). Classes are written out in full so Tailwind can detect them.
--}}
@php
    $features = [
        [
            'title' => 'Blood Pressure Tracker',
            'text' => 'Record systolic, diastolic and pulse readings along with the time they were taken. Each reading is labelled Normal, Prehypertension or Hypertension for reference.',
            'chip' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
            'icon' => '<path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />',
        ],
        [
            'title' => 'Weight Tracker',
            'text' => 'Log your weight with a measurement date and notes, and look back at earlier entries whenever you need them.',
            'chip' => 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400',
            'icon' => '<rect x="4" y="4" width="16" height="16" rx="3" /><path d="M8.5 11a4.5 4.5 0 0 1 7 0" /><path d="M12 11l1.5-2" />',
        ],
        [
            'title' => 'Workout Tracker',
            'text' => 'Record treadmill, running, walking, cycling and lifting sessions with duration, distance, calories and steps where they apply.',
            'chip' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
            'icon' => '<path d="M6.5 7v10M17.5 7v10M3.5 9.5v5M20.5 9.5v5M6.5 12h11" />',
        ],
        [
            'title' => 'Personal Dashboard',
            'text' => 'See your latest blood pressure, weight and workout, your recent activities and your weekly progress in one place.',
            'chip' => 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400',
            'icon' => '<rect x="3.5" y="3.5" width="7" height="8" rx="1.5" /><rect x="13.5" y="3.5" width="7" height="5" rx="1.5" /><rect x="13.5" y="11.5" width="7" height="9" rx="1.5" /><rect x="3.5" y="14.5" width="7" height="6" rx="1.5" />',
        ],
        [
            'title' => 'CSV Export',
            'text' => 'Download your blood pressure, weight and workout records as CSV files to keep your own copy or share with others.',
            'chip' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
            'icon' => '<path d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14" />',
        ],
        [
            'title' => 'Account and Profile Management',
            'text' => 'Keep your profile details up to date and manage your account settings from your own profile page.',
            'chip' => 'bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400',
            'icon' => '<circle cx="12" cy="8" r="4" /><path d="M4 20c0-3.9 3.6-6 8-6s8 2.1 8 6" />',
        ],
    ];
@endphp

<section id="features" class="scroll-mt-20 bg-slate-50 py-14 dark:bg-gray-800/50 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Everything you need to log and review your health</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-gray-300">Three trackers, one dashboard and the account tools to go with them.</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $feature['chip'] }}">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $feature['icon'] !!}</svg>
                    </div>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                    <p class="mt-2 leading-relaxed text-slate-600 dark:text-gray-300">{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
