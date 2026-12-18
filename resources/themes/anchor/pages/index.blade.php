<?php
    use function Laravel\Folio\{name};
    name('home');
?>

<x-layouts.marketing
    :seo="[
        'title'         => setting('site.title', 'Laravel Wave'),
        'description'   => setting('site.description', 'Software as a Service Starter Kit'),
        'image'         => url('/og_image.png'),
        'type'          => 'website'
    ]"
>
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300..800&display=swap">
        <style>
            body, body .font-sans {
                font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            }
        </style>
        
        <x-marketing.sections.hero />
        
        <div class="bg-[#f3f9fd] [&_.size-12]:bg-white">
            <x-container class="py-12 sm:py-24">
                <x-marketing.sections.features />
            </x-container>
        </div>

        <div class="bg-white">
            <x-container class="py-12 sm:py-24">
                <x-marketing.sections.testimonials />
            </x-container>
        </div>
        
        <div class="bg-[#f3f9fd]">
            <x-container class="py-12 sm:py-24">
                <x-marketing.sections.pricing-ocean />
            </x-container>
        </div>

</x-layouts.marketing>
