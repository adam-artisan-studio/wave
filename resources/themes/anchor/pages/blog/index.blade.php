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
        <div class="relative pt-6">
            <x-marketing.elements.heading
                title="Discover Our Articles"
                description="Check out some of our latest blog posts below."
                align="left"
            />
            
            <ul class="flex flex-wrap gap-2 justify-start items-center mt-5 w-full md:justify-center md:mt-7">
                <li>
                    <a href="{{ route('blog') }}" wire:navigate aria-current="page" class="inline-flex items-center px-4 h-8 text-xs font-medium text-white whitespace-nowrap rounded-full border bg-zinc-800 border-zinc-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2">View All</a>
                </li>
                @foreach(\Wave\Category::getAllCached() as $cat)
                    <li>
                        <a href="{{ route('blog.category', ['category' => $cat]) }}" wire:navigate class="inline-flex items-center px-4 h-8 text-xs font-medium whitespace-nowrap rounded-full border transition-colors bg-zinc-100 border-zinc-200 text-zinc-600 hover:bg-zinc-800 hover:border-zinc-800 hover:text-white focus-visible:bg-zinc-800 focus-visible:border-zinc-800 focus-visible:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-800 focus-visible:ring-offset-2">{{ $cat->name }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="grid gap-5 mx-auto mt-5 md:mt-10 sm:grid-cols-2 lg:grid-cols-3">
                @include('theme::partials.blog.posts-loop', ['posts' => $posts])
            </div>
        </div>

        <div class="flex justify-center my-10">
            {{ $posts->links('theme::partials.pagination') }}
        </div>

    </x-container>
</x-layouts.marketing>
