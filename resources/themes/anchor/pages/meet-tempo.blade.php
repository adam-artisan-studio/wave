<?php

use function Laravel\Folio\name;

name('meet-tempo');

?>

<x-layouts.marketing>

    @php
        // Placeholder hero content. Leave the label or URL empty to hide the button.
        $heroCtaLabel = 'Get Started';
        $heroCtaUrl = route('register');

        // Placeholder feature content.
        $features = [
            ['title' => 'One-click timer', 'description' => 'Start tracking a task with a single click.', 'illustration' => 'timer', 'background' => 'bg-blue-50'],
            ['title' => 'Weekly report', 'description' => 'See where your hours went at the end of each week.', 'illustration' => 'week', 'background' => 'bg-emerald-50'],
            ['title' => 'Project breakdown', 'description' => 'Compare the time spent on each of your projects.', 'illustration' => 'projects', 'background' => 'bg-violet-50'],
        ];

        // Sample figures drawn in the illustrations.
        $weekHours = ['Mon' => 6.5, 'Tue' => 7, 'Wed' => 8, 'Thu' => 5.5, 'Fri' => 6, 'Sat' => 2, 'Sun' => 0];
        $projects = [
            ['name' => 'Website redesign', 'hours' => 16, 'share' => 46, 'color' => 'bg-indigo-600'],
            ['name' => 'Mobile app', 'hours' => 10, 'share' => 29, 'color' => 'bg-sky-500'],
            ['name' => 'Client support', 'hours' => 6, 'share' => 17, 'color' => 'bg-emerald-500'],
            ['name' => 'Admin', 'hours' => 3, 'share' => 8, 'color' => 'bg-amber-400'],
        ];
    @endphp

    <style>
        @keyframes hero-fade-up {
            from { opacity: 0; transform: translateY(1.5rem); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-fade-up {
            animation: hero-fade-up 0.8s ease-out both;
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-fade-up {
                animation: none;
            }
        }
    </style>

    <section class="relative flex items-center w-full overflow-hidden text-white min-h-[36rem] md:min-h-[80vh] bg-gradient-to-br from-zinc-950 via-slate-900 to-indigo-950">

        <div class="absolute pointer-events-none select-none -right-1/4 -bottom-6 w-[150%] md:-right-32 md:bottom-auto md:top-1/2 md:-translate-y-1/2 md:w-4/5 opacity-10" aria-hidden="true">
            <x-logo class="w-full h-auto !text-white"></x-logo>
        </div>

        <x-container class="relative w-full pt-24 pb-16 md:pb-24">
            <div class="max-w-4xl hero-fade-up">
                <h1 class="text-5xl font-extrabold leading-none tracking-tight sm:text-7xl lg:text-8xl">Meet Tempo</h1>
                <p class="max-w-2xl mt-6 text-lg text-zinc-300 md:text-xl">Tempo is a time-tracking app that shows you where your hours go.</p>

                <div class="flex flex-col items-start gap-5 mt-10 sm:flex-row sm:items-center">
                    @if(filled($heroCtaLabel) && filled($heroCtaUrl))
                        <x-button href="{{ $heroCtaUrl }}" tag="a" size="xl" color="gray" class="w-full sm:w-auto">{{ $heroCtaLabel }}</x-button>
                    @endif

                    <a href="{{ route('pricing') }}" wire:navigate class="text-sm font-semibold text-white underline rounded underline-offset-4 decoration-white/40 hover:decoration-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white">View pricing</a>
                </div>
            </div>
        </x-container>

    </section>

    <section class="w-full" aria-labelledby="features-heading">
        <h2 id="features-heading" class="sr-only">Features</h2>

            <ul>
                @foreach($features as $feature)
                    <li class="w-full py-16 md:py-24 {{ $feature['background'] }}">
                        <x-container class="grid items-center gap-8 md:grid-cols-2 md:gap-16">
                        <div class="{{ $loop->even ? 'md:order-2' : '' }}">
                            <h3 class="text-2xl font-bold tracking-tight text-zinc-900 md:text-3xl">{{ $feature['title'] }}</h3>
                            <p class="mt-3 text-base text-zinc-600 md:text-lg">{{ $feature['description'] }}</p>
                        </div>

                        <div class="flex items-center justify-center w-full p-6 border rounded-2xl min-h-[20rem] bg-zinc-50 border-zinc-200 md:p-10">
                            @if($feature['illustration'] === 'timer')
                                <div
                                    x-data="{
                                        seconds: 5047,
                                        interval: null,
                                        init() { this.interval = setInterval(() => this.seconds++, 1000) },
                                        destroy() { clearInterval(this.interval) },
                                        get time() {
                                            return [Math.floor(this.seconds / 3600), Math.floor(this.seconds / 60) % 60, this.seconds % 60].map(part => String(part).padStart(2, '0')).join(':');
                                        }
                                    }"
                                    role="img"
                                    aria-label="A running timer for a task"
                                    class="w-full max-w-sm p-6 text-center bg-white border shadow-sm rounded-xl border-zinc-200"
                                >
                                    <div class="flex items-center justify-center gap-2 text-sm font-semibold text-zinc-600">
                                        <span class="w-2 h-2 bg-red-500 rounded-full motion-safe:animate-pulse"></span>
                                        <span>Homepage design</span>
                                    </div>
                                    <p class="mt-4 text-5xl font-extrabold tracking-tight tabular-nums text-zinc-900" x-text="time">01:24:07</p>
                                    <span class="inline-flex items-center justify-center mt-6 text-white bg-indigo-600 rounded-full w-14 h-14">
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12" rx="2" /></svg>
                                    </span>
                                </div>
                            @elseif($feature['illustration'] === 'week')
                                <div role="img" aria-label="A chart of hours tracked on each day of a week, 35 in total" class="w-full max-w-sm p-6 bg-white border shadow-sm rounded-xl border-zinc-200">
                                    <div class="flex items-baseline justify-between">
                                        <span class="text-sm font-semibold text-zinc-600">This week</span>
                                        <span class="text-2xl font-extrabold text-zinc-900">{{ array_sum($weekHours) }}h</span>
                                    </div>
                                    <div class="flex items-end gap-2 mt-6">
                                        @foreach($weekHours as $day => $hours)
                                            <div class="flex flex-col items-center flex-1 gap-2">
                                                <span class="text-xs tabular-nums text-zinc-500">{{ $hours }}</span>
                                                <span class="w-full rounded-t {{ $hours > 0 ? 'bg-indigo-600' : 'bg-zinc-200' }}" style="height: {{ max($hours * 1.25, 0.25) }}rem"></span>
                                                <span class="text-xs font-medium text-zinc-600">{{ $day }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div role="img" aria-label="Time split across projects: {{ collect($projects)->map(fn ($project) => $project['name'].' '.$project['share'].'%')->join(', ') }}" class="w-full max-w-sm p-6 bg-white border shadow-sm rounded-xl border-zinc-200">
                                    <span class="text-sm font-semibold text-zinc-600">Time by project</span>
                                    <div class="flex w-full h-4 mt-4 overflow-hidden rounded-full">
                                        @foreach($projects as $project)
                                            <span class="h-full {{ $project['color'] }}" style="width: {{ $project['share'] }}%"></span>
                                        @endforeach
                                    </div>
                                    <div class="mt-6 space-y-3">
                                        @foreach($projects as $project)
                                            <div class="flex items-center gap-3 text-sm">
                                                <span class="flex-shrink-0 w-3 h-3 rounded-full {{ $project['color'] }}"></span>
                                                <span class="flex-1 font-medium text-zinc-900">{{ $project['name'] }}</span>
                                                <span class="tabular-nums text-zinc-500">{{ $project['hours'] }}h</span>
                                                <span class="w-10 font-semibold text-right tabular-nums text-zinc-900">{{ $project['share'] }}%</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </x-container>
                    </li>
                @endforeach
            </ul>
    </section>

</x-layouts.marketing>
