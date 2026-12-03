{{-- Landing "How It Works". This is a real sequence, so the steps are numbered. --}}
@php
    $steps = [
        [
            'title' => 'Create an Account',
            'text' => 'Register with your email address and confirm it using the verification email you receive.',
        ],
        [
            'title' => 'Record Your Health',
            'text' => 'Add blood pressure readings, weight entries and workouts whenever you have something to log.',
        ],
        [
            'title' => 'Monitor Your Progress',
            'text' => 'Check your dashboard for your latest numbers, recent activity and weekly progress, and revisit your full history in each tracker.',
        ],
    ];
@endphp

<section id="how-it-works" class="scroll-mt-20 bg-white py-14 dark:bg-gray-900 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">How It Works</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-gray-300">Get from sign-up to your first logged record in three steps.</p>
        </div>

        <ol class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($steps as $step)
                {{-- Below lg the number sits beside the text; from lg up it stacks above it --}}
                <li class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:block">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-600 text-base font-bold text-white">{{ $loop->iteration }}</span>
                    <div class="lg:mt-5">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 leading-relaxed text-slate-600 dark:text-gray-300">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
