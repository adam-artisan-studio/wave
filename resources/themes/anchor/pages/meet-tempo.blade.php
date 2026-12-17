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
            ['title' => 'One-click timer', 'description' => 'Start tracking a task with a single click.'],
            ['title' => 'Weekly report', 'description' => 'See where your hours went at the end of each week.'],
            ['title' => 'Project breakdown', 'description' => 'Compare the time spent on each of your projects.'],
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

    <section class="w-full py-16 md:py-24" aria-labelledby="features-heading">
        <x-container>
            <h2 id="features-heading" class="sr-only">Features</h2>

            <ul class="grid gap-10 md:grid-cols-3">
                @foreach($features as $feature)
                    <li>
                        <h3 class="text-xl font-bold tracking-tight text-zinc-900">{{ $feature['title'] }}</h3>
                        <p class="mt-3 text-base text-zinc-600">{{ $feature['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </section>

</x-layouts.marketing>
