<?php
    use function Laravel\Folio\{name};
    name('blog');

    $posts = \Wave\Post::published()->has('category')->with('category')->latest()->paginate(6);
?>

<x-layouts.marketing
    :seo="[
        'title' => 'Blog',
        'description' => 'Our Blog',
        'type' => 'website',
    ]"
>
    <x-container>
        <div class="relative pt-6" x-data="{ view: $persist('gallery').as('blog-view') }">
            <x-marketing.elements.heading
                title="Discover Our Articles"
                description="Check out some of our latest blog posts below."
                align="left"
            />
            
            <div class="flex gap-3 items-start mt-5 md:pl-20 md:mt-7">
            <ul class="flex flex-wrap flex-1 gap-2 justify-start items-center min-w-0 md:justify-center">
                <li>
                    <a href="{{ route('blog') }}" wire:navigate aria-current="page" class="inline-flex items-center px-4 h-8 text-xs font-medium text-white whitespace-nowrap rounded-full border bg-zinc-800 border-zinc-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2">View All</a>
                </li>
                @foreach(\Wave\Category::getAllCached() as $cat)
                    <li>
                        <a href="{{ route('blog.category', ['category' => $cat]) }}" wire:navigate class="inline-flex items-center px-4 h-8 text-xs font-medium whitespace-nowrap rounded-full border transition-colors bg-zinc-100 border-zinc-200 text-zinc-600 hover:bg-zinc-800 hover:border-zinc-800 hover:text-white focus-visible:bg-zinc-800 focus-visible:border-zinc-800 focus-visible:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2">{{ $cat->name }}</a>
                    </li>
                @endforeach
            </ul>
                <div class="flex gap-1 shrink-0" role="group" aria-label="Choose how posts are shown">
                    <button type="button" x-on:click="view = 'gallery'" :aria-pressed="(view !== 'list').toString()" :class="view !== 'list' ? 'bg-zinc-800 border-zinc-800 text-white' : 'bg-zinc-100 border-zinc-200 text-zinc-600 hover:bg-zinc-200'" class="inline-flex justify-center items-center w-8 h-8 rounded-full border transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2" aria-label="Gallery view" title="Gallery view">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" /></svg>
                    </button>
                    <button type="button" x-on:click="view = 'list'" :aria-pressed="(view === 'list').toString()" :class="view === 'list' ? 'bg-zinc-800 border-zinc-800 text-white' : 'bg-zinc-100 border-zinc-200 text-zinc-600 hover:bg-zinc-200'" class="inline-flex justify-center items-center w-8 h-8 rounded-full border transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2" aria-label="List view" title="List view">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01" /></svg>
                    </button>
                </div>
            </div>

            <div x-show="view !== 'list'" class="grid gap-5 mx-auto mt-5 md:mt-10 sm:grid-cols-2 lg:grid-cols-3">
                @include('theme::partials.blog.posts-loop', ['posts' => $posts])
            </div>

            <div x-show="view === 'list'" x-cloak class="mt-5 space-y-3 md:mt-10">
                @foreach($posts as $post)
                    <article class="flex relative gap-4 items-center p-3 bg-white rounded-2xl border border-zinc-200">
                        @if($post->image)
                            <img src="{{ $post->image() }}" alt="{{ $post->title }}" loading="lazy" class="object-cover w-20 h-14 rounded-lg shrink-0">
                        @else
                            <div class="w-20 h-14 rounded-lg bg-zinc-100 shrink-0" aria-hidden="true"></div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h2 class="text-sm font-semibold leading-6 truncate sm:text-base text-zinc-900">
                                <a href="{{ $post->link() }}" wire:navigate>
                                    <span class="absolute inset-0"></span>
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <div class="flex gap-x-3 items-center mt-1 text-xs">
                                <time datetime="{{ $post->created_at->toDateString() }}" class="text-zinc-500">{{ $post->created_at->format('M d, Y') }}</time>
                                <a href="/blog/{{ $post->category->slug }}" wire:navigate class="relative z-10 px-2 py-0.5 font-medium rounded-full text-zinc-600 bg-zinc-50 hover:bg-zinc-100">{{ $post->category->name }}</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="flex justify-center my-10">
            {{ $posts->links('theme::partials.pagination') }}
        </div>

    </x-container>
</x-layouts.marketing>
