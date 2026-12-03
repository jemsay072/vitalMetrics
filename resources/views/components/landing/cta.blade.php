{{-- Landing call-to-action --}}
@php
    $focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white';
@endphp

<section id="get-started" class="scroll-mt-20 bg-white pb-14 dark:bg-gray-900 sm:pb-20 lg:pb-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-blue-600 px-6 py-14 text-center shadow-lg shadow-blue-200 dark:bg-blue-700 dark:shadow-none sm:px-12">
            <h2 class="mx-auto max-w-2xl text-3xl font-bold tracking-tight text-white sm:text-4xl">Start Your Health Tracking Journey Today.</h2>
            <p class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-blue-100">
                Create an account to begin logging, or sign in to pick up where you left off.
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-base font-semibold text-blue-700 shadow-sm transition-colors hover:bg-blue-50 {{ $focus }}">Get Started</a>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-blue-300 px-6 py-3 text-base font-semibold text-white transition-colors hover:bg-blue-500 dark:hover:bg-blue-600 {{ $focus }}">Sign In</a>
            </div>
        </div>
    </div>
</section>
