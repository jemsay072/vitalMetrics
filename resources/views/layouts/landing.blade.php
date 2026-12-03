<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="motion-safe:scroll-smooth dark:[color-scheme:dark]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Single source for the page title and description. A child view may override either one with
             @section('title', '...') or @section('description', '...'). The same values feed <title>, the meta
             description, Open Graph and Twitter Card so they cannot contradict each other. Inline sections are
             already escaped by Blade, so the values are printed as-is. --}}
        @php
            $metaTitle = $__env->yieldContent('title') ?: 'VitalMetrics | Track Blood Pressure, Weight and Workouts';
            $metaDescription = $__env->yieldContent('description') ?: 'VitalMetrics is a personal health tracking app. Log blood pressure, weight and workouts and see your latest numbers and weekly progress on one dashboard.';
            $metaUrl = url('/'); // application root; shared by the canonical link and og:url
        @endphp

        <title>{{ $metaTitle }}</title>
        <meta name="description" content="{{ $metaDescription }}">
        <link rel="canonical" href="{{ $metaUrl }}">

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="VitalMetrics">
        <meta property="og:title" content="{{ $metaTitle }}">
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta property="og:url" content="{{ $metaUrl }}">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $metaTitle }}">
        <meta name="twitter:description" content="{{ $metaDescription }}">

        <!-- Theme: runs before first paint. Guests have no saved database preference, so this page
             remembers the visitor's choice in localStorage. It defaults to light and only adds the same
             "dark" class on <html> that layouts/app.blade.php uses for signed-in users. -->
        <script>
            (function () {
                try {
                    if (localStorage.getItem('vitalmetrics-theme') === 'dark') {
                        document.documentElement.classList.add('dark');
                    }
                } catch (e) { /* storage unavailable: stay in light mode */ }
            })();
        </script>

        <!-- Fonts (same source as layouts/guest.blade.php) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts (Alpine is started in resources/js/app.js) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-slate-900 antialiased dark:bg-gray-900 dark:text-gray-100">
        <a href="#main"
           class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-blue-700 focus:shadow-lg dark:focus:bg-gray-800 dark:focus:text-blue-300">
            Skip to main content
        </a>

        <x-landing.navbar />

        <main id="main">
            @yield('content')
        </main>

        <x-landing.footer />
    </body>
</html>
