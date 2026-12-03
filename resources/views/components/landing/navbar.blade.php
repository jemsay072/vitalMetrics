{{--
    Landing navbar with theme toggle.
    Anchors use route('landing') so they also work if another public page reuses this layout.
    The mobile menu follows the same Alpine pattern as layouts/navigation.blade.php.
    Theme: toggles the "dark" class on <html> (same class layouts/app.blade.php uses) and remembers
    the choice in localStorage under "vitalmetrics-theme". Icons switch with CSS (dark:) so they always
    match the active theme.
--}}
@php
    $links = [
        'Home' => route('landing') . '#home',
        'Features' => route('landing') . '#features',
        'How It Works' => route('landing') . '#how-it-works',
        'About' => route('landing') . '#about',
    ];

    $focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:focus-visible:outline-blue-400';
@endphp

<header x-data="{ open: false, dark: document.documentElement.classList.contains('dark'), toggleTheme() { this.dark = ! this.dark; document.documentElement.classList.toggle('dark', this.dark); try { localStorage.setItem('vitalmetrics-theme', this.dark ? 'dark' : 'light'); } catch (e) { } } }"
        class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-gray-700 dark:bg-gray-900/90">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8" aria-label="Main">
        {{-- Logo / name --}}
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 rounded-lg {{ $focus }}">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12h4l2.5-6 4 12 2.5-6H21" />
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">VitalMetrics</span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 lg:flex">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="rounded text-sm font-medium text-slate-600 transition-colors hover:text-blue-700 dark:text-gray-300 dark:hover:text-blue-400 {{ $focus }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="flex items-center gap-1 sm:gap-2">
            {{-- Theme toggle (visible on every screen size) --}}
            <button type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-slate-600 transition-colors hover:bg-slate-100 dark:text-gray-300 dark:hover:bg-gray-800 {{ $focus }}"
                    @click="toggleTheme()"
                    :aria-pressed="dark.toString()"
                    :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'"
                    :title="dark ? 'Switch to light mode' : 'Switch to dark mode'"
                    aria-label="Toggle dark mode">
                {{-- Moon: shown in light mode --}}
                <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                </svg>
                {{-- Sun: shown in dark mode --}}
                <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                </svg>
            </button>

            {{-- Desktop actions --}}
            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-100 dark:text-gray-200 dark:hover:bg-gray-800 {{ $focus }}">Sign In</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 {{ $focus }}">Get Started</a>
            </div>

            {{-- Mobile menu button --}}
            <button type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100 dark:text-gray-300 dark:hover:bg-gray-800 lg:hidden {{ $focus }}"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Toggle navigation menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div id="mobile-menu" :class="{'block': open, 'hidden': ! open}" class="hidden max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain border-t border-slate-200 bg-white dark:border-gray-700 dark:bg-gray-900 lg:hidden">
        <div class="space-y-1 px-4 py-4 sm:px-6">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" @click="open = false" class="block rounded-lg px-3 py-2.5 text-base font-medium text-slate-700 hover:bg-slate-50 dark:text-gray-200 dark:hover:bg-gray-800 {{ $focus }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="flex flex-col gap-3 border-t border-slate-100 px-4 py-4 dark:border-gray-700 sm:px-6">
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800 {{ $focus }}">Sign In</a>
            <a href="{{ route('register') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-blue-700 {{ $focus }}">Get Started</a>
        </div>
    </div>
</header>
