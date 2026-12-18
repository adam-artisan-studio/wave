<x-layouts.marketing>

    @php
        // Placeholder hero content. Leave the label or URL empty to hide the button.
        $heroCtaLabel = 'Get Started';
        $heroCtaUrl = route('register');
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
                <h2 class="text-5xl font-extrabold leading-none tracking-tight sm:text-7xl lg:text-8xl">Your bold headline goes here</h2>
                <p class="max-w-2xl mt-6 text-lg text-zinc-300 md:text-xl">Add one short supporting line that tells visitors why this matters.</p>

                <div class="flex flex-col items-start gap-5 mt-10 sm:flex-row sm:items-center">
                    @if(filled($heroCtaLabel) && filled($heroCtaUrl))
                        <x-button href="{{ $heroCtaUrl }}" tag="a" size="xl" color="gray" class="w-full sm:w-auto">{{ $heroCtaLabel }}</x-button>
                    @endif

                    <a href="{{ route('pricing') }}" wire:navigate class="text-sm font-semibold text-white underline rounded underline-offset-4 decoration-white/40 hover:decoration-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white">View pricing</a>
                </div>
            </div>
        </x-container>

    </section>

    <x-elements.back-button
        class="max-w-3xl mx-auto mt-4 md:mt-8"
        text="Return Back Home"
        :href="route('home')"
    />
    
    <article id="post-{{ $page['id'] }}" class="max-w-3xl px-5 mx-auto mb-32 prose prose-lg lg:prose-xl lg:px-0">

        <meta property="name" content="{{ $page['title'] }}">
        <meta property="author" typeof="Person" content="admin">
        <meta property="dateModified" content="{{ Carbon\Carbon::parse($page['updated_at'])->toIso8601String() }}">
        <meta property="datePublished" content="{{ Carbon\Carbon::parse($page['created_at'])->toIso8601String() }}">

        <div class="max-w-4xl mx-auto mt-6">

            <h1 class="flex flex-col leading-none">
                <span>{{ $page['title'] }}</span>
                {{-- <span class="mt-0 mt-10 text-base font-normal">Written on <time datetime="{{ Carbon\Carbon::parse($page->created_at)->toIso8601String() }}">{{ Carbon\Carbon::parse($page->created_at)->toFormattedDateString() }}</time>. Posted in <a href="{{ route('blog.category', $page->category->slug) }}" rel="category">{{ $page->category->name }}</a>.</span> --}}
            </h1>

        </div>

        @if($page['image'])
            <div class="relative">
                <img class="w-full h-auto rounded-lg" src="{{ Storage::disk(config('filament.default_filesystem_disk'))->url($page['image']) }}" alt="{{ $page['title'] }}">
            </div>
        @endif

        <div class="max-w-4xl mx-auto">
            {!! $page['body'] !!}
        </div>

    </article>

</x-layouts.marketing>
