{{-- Landing footer. Privacy Policy, Terms and Contact are placeholders until those pages exist. --}}
@php
    $focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:focus-visible:outline-blue-400';
@endphp

<footer class="border-t border-slate-200 bg-slate-50 dark:border-gray-700 dark:bg-gray-800/50">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 md:flex-row md:items-start md:justify-between">
            <div class="max-w-sm">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 rounded-lg {{ $focus }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12h4l2.5-6 4 12 2.5-6H21" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">VitalMetrics</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 dark:text-gray-300">
                    A personal health tracking and record organization app for blood pressure, weight and workouts.
                </p>
            </div>

            <nav aria-label="Footer" class="shrink-0">
                <ul class="flex flex-col gap-1 text-sm sm:flex-row sm:gap-8">
                    {{-- Placeholders: replace "#" with real routes when these pages are added --}}
                    <li><a href="#" class="inline-block whitespace-nowrap rounded py-1.5 font-medium text-slate-600 hover:text-blue-700 dark:text-gray-300 dark:hover:text-blue-400 {{ $focus }}">Privacy Policy</a></li>
                    <li><a href="#" class="inline-block whitespace-nowrap rounded py-1.5 font-medium text-slate-600 hover:text-blue-700 dark:text-gray-300 dark:hover:text-blue-400 {{ $focus }}">Terms of Service</a></li>
                    <li><a href="#" class="inline-block whitespace-nowrap rounded py-1.5 font-medium text-slate-600 hover:text-blue-700 dark:text-gray-300 dark:hover:text-blue-400 {{ $focus }}">Contact</a></li>
                </ul>
            </nav>
        </div>

        <div class="mt-10 border-t border-slate-200 pt-6 text-sm text-slate-500 dark:border-gray-700 dark:text-gray-400">
            <p>&copy; {{ date('Y') }} VitalMetrics. All rights reserved.</p>
            <p class="mt-2 max-w-2xl">VitalMetrics does not provide medical advice, diagnosis or treatment. Talk to a healthcare professional about your health.</p>
        </div>
    </div>
</footer>
