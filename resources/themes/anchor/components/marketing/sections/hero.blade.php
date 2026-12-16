<section class="flex relative top-0 flex-col justify-center items-center -mt-24 w-full min-h-screen bg-white lg:min-h-screen">
    <div class="flex flex-col flex-1 gap-6 justify-between items-center px-8 pt-32 mx-auto w-full max-w-2xl text-left md:px-12 xl:px-20 lg:pt-32 lg:pb-16 lg:max-w-7xl lg:flex-row">
        <div class="w-full lg:w-1/2">
            <h1 class="text-6xl font-bold tracking-tighter text-left sm:text-7xl md:text-[84px] sm:text-center lg:text-left text-[#0a3d62] text-balance">
                <span class="block origin-left lg:scale-90 text-nowrap">Ship in Days</span> <span class="pr-4 text-transparent bg-clip-text bg-gradient-to-b from-[#0a3d62] to-[#1b7fb5]">Not Weeks</span>
            </h1>
            <p class="mx-auto mt-5 text-lg font-normal text-left md:text-xl sm:max-w-md lg:ml-0 lg:max-w-sm sm:text-center lg:text-left text-zinc-500">
                Customize this to highlight your product’s unique selling points<span class="hidden sm:inline"> and features</span>.
            </p>
            <div class="flex flex-col gap-3 justify-center items-center mx-auto mt-8 md:gap-2 lg:justify-start md:ml-0 md:flex-row">
                <x-button size="lg" class="w-full lg:w-auto !bg-[#0a3d62] !text-white hover:!bg-[#072c48]">Primary Button</x-button>
                <x-button size="lg" color="secondary" class="w-full lg:w-auto !bg-white !text-[#0a3d62] !border-2 !border-solid !border-[#0a3d62] !ring-0 hover:!bg-[#eaf5fc]">Secondary Button</x-button>
            </div>
        </div>
        <div class="flex justify-center items-center mt-12 w-full lg:w-1/2 lg:mt-0">
            <svg role="img" aria-label="Layered ocean waves" class="relative w-full h-auto lg:scale-110 xl:translate-x-6" style="max-width:450px;" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <clipPath id="hero-wave-clip">
                        <circle cx="200" cy="200" r="200" />
                    </clipPath>
                </defs>
                <g clip-path="url(#hero-wave-clip)">
                    <rect width="400" height="400" fill="#eaf5fc" />
                    <circle cx="285" cy="95" r="38" fill="#ffffff" />
                    <path d="M0 175C50 140 100 140 150 170S260 205 310 170S375 140 400 150V400H0Z" fill="#b5ddf2" />
                    <path d="M0 220C45 250 100 245 145 210C195 170 250 175 290 215S365 245 400 220V400H0Z" fill="#6fb8df" />
                    <path d="M0 270C40 235 95 230 140 260S240 305 295 265C335 237 375 245 400 260V400H0Z" fill="#2b8cc0" />
                    <path d="M0 310C55 340 105 330 155 305S260 280 305 315S375 340 400 320V400H0Z" fill="#14628f" />
                    <path d="M0 355C50 325 110 325 165 350S280 380 330 355S385 335 400 345V400H0Z" fill="#0a3d62" />
                </g>
            </svg>
        </div>
    </div>
    <div class="flex flex-shrink-0 items-center w-full bg-white">
        <div class="grid grid-cols-1 gap-6 px-8 py-10 mx-auto w-full max-w-7xl md:px-12 xl:px-20 lg:grid-cols-3">
            <div class="p-8 text-center rounded-2xl bg-[#eaf5fc]">
                <x-phosphor-star class="mx-auto size-14 text-[#0a3d62]" />
                <h3 class="mt-4 text-2xl font-semibold text-[#0a3d62]">
                    Key Feature
                </h3>
                <p class="mt-2 text-sm font-medium text-zinc-600">
                    Why might users be interested in using your product. <span class="hidden lg:inline">Tell them more here.</span>
                </p>
            </div>
            <div class="p-8 text-center rounded-2xl bg-[#eaf5fc]">
                <x-phosphor-lightning class="mx-auto size-14 text-[#0a3d62]" />
                <h3 class="mt-4 text-2xl font-semibold text-[#0a3d62]">Pain Points</h3>
                <p class="mt-2 text-sm text-zinc-600">
                    What are some pain points that your SaaS aims to solve? <span class="hidden lg:inline">Explain here.</span>
                </p>
            </div>
            <div class="p-8 text-center rounded-2xl bg-[#eaf5fc]">
                <x-phosphor-trophy class="mx-auto size-14 text-[#0a3d62]" />
                <h3 class="mt-4 text-2xl font-semibold text-[#0a3d62]">Unique Advantage</h3>
                <p class="mt-2 text-sm text-zinc-600">
                    Explain your unique advantage over others in the market.
                </p>
            </div>
        </div>
    </div>
</section>