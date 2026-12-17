<?php
    use function Laravel\Folio\{name};
    name('changelogs');

    $logs = \Wave\Changelog::orderBy('created_at', 'desc')->paginate(10);

    // the newest release gets the brightest colour, older ones cycle through softer ones
    $newestColour = ['badge' => 'bg-fuchsia-600 text-white', 'dot' => 'bg-fuchsia-500 ring-4 ring-fuchsia-200 dark:ring-fuchsia-500/30'];
    $olderColours = [
        ['badge' => 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-300', 'dot' => 'bg-sky-400'],
        ['badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300', 'dot' => 'bg-emerald-400'],
        ['badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300', 'dot' => 'bg-amber-400'],
        ['badge' => 'bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-300', 'dot' => 'bg-rose-400'],
    ];

    $releases = $logs->getCollection()->values()->map(function ($changelog, $index) use ($logs, $newestColour, $olderColours) {
        $position = $logs->firstItem() - 1 + $index;
        $version = \Illuminate\Support\Str::match('/\d+(?:\.\d+)+/', $changelog->title);

        return [
            'log' => $changelog,
            'newest' => $position === 0,
            'version' => $version !== '' ? 'v' . $version : \Illuminate\Support\Str::limit($changelog->title, 24),
            'colour' => $position === 0 ? $newestColour : $olderColours[($position - 1) % count($olderColours)],
        ];
    });

    // use a dynamic layout based on whether or not the user is authenticated
    $layout = ((auth()->guest()) ? 'layouts.marketing' : 'layouts.app');
?>

<x-dynamic-component 
	:component="$layout"
>

    
    <x-app.container>
        <x-card class="lg:p-10">
            <x-app.heading
                title="Changelog"
                description="This is your application changelog where users can visit to stay in the loop about your latest updates and improvements."
            />

        @if($releases->isNotEmpty())
            <nav aria-label="Releases" class="flex flex-wrap gap-2 mt-5">
                @foreach($releases as $release)
                    <a href="#release-{{ $release['log']->id }}" class="px-2.5 py-1 text-xs font-semibold rounded-full no-underline hover:underline {{ $release['colour']['badge'] }}">{{ $release['version'] }}</a>
                @endforeach
            </nav>
        @endif

        <div class="max-w-full mt-8">
                @foreach($releases as $release)
                    @php $changelog = $release['log']; @endphp
                    <div id="release-{{ $changelog->id }}" class="relative pl-7 scroll-mt-24 lg:scroll-mt-5 {{ $loop->last ? '' : 'pb-10' }}">
                        @if(!$loop->last)
                            <span class="absolute left-[5px] w-px -bottom-2 bg-zinc-200 dark:bg-zinc-700 {{ $release['newest'] ? 'top-10' : 'top-5' }}" aria-hidden="true"></span>
                        @endif
                        <span class="absolute left-0 size-3 rounded-full {{ $release['newest'] ? 'top-7' : 'top-2' }} {{ $release['colour']['dot'] }}" aria-hidden="true"></span>

                        <div class="flex flex-col items-start space-y-3 lg:flex-row lg:space-y-0 lg:space-x-5 {{ $release['newest'] ? 'p-5 sm:p-6 border rounded-xl bg-fuchsia-50 border-fuchsia-200 dark:bg-fuchsia-500/10 dark:border-fuchsia-500/30' : '' }}">
                            <div class="flex flex-row items-center flex-shrink-0 gap-2 lg:flex-col lg:items-start">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $release['colour']['badge'] }}">{{ $release['version'] }}</span>
                                <div class="px-2 py-1 text-xs rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-600 dark:text-zinc-300">
                                    <time datetime="{{ Carbon\Carbon::parse($changelog->created_at)->toIso8601String() }}" class="ml-1">{{ Carbon\Carbon::parse($changelog->created_at)->toFormattedDateString() }}</time>
                                </div>
                            </div>
                            <div class="relative">
                                @if($release['newest'])
                                    <p class="mb-1 text-xs font-semibold tracking-wide uppercase text-fuchsia-700 dark:text-fuchsia-300">New release</p>
                                @endif
                                <a href="{{ route('changelog', ['changelog' => $changelog->id]) }}" class="font-medium text-zinc-900 no-underline hover:underline dark:text-zinc-100 {{ $release['newest'] ? 'text-2xl' : 'text-xl' }}" wire:navigate>{{ $changelog->title }}</a>
                                <div class="mx-auto mt-5 prose-sm prose dark:prose-invert text-zinc-600 dark:text-zinc-300">
                                    {!! $changelog->body !!}
                                </div>
                                @if(!$loop->last && !$release['newest'])
                                    <hr class="block mt-10 border-dashed border-zinc-200 dark:border-zinc-700">
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center mt-10">
                {{ $logs->links('theme::partials.pagination') }}
            </div>
        </x-card>

    </x-app.container>

</x-dynamic-component>