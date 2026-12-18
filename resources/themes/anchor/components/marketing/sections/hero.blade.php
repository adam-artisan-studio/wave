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
                <style>
                    @media (prefers-reduced-motion: no-preference) {
                        .hero-wave {
                            animation: hero-wave-roll var(--wave-duration) linear infinite;
                        }
                    }
                    @keyframes hero-wave-roll {
                        to { transform: translateX(calc(-1 * var(--wave-length))); }
                    }
                </style>
                <defs>
                    <clipPath id="hero-wave-clip">
                        <circle cx="200" cy="200" r="200" />
                    </clipPath>
                    <linearGradient id="hero-wave-1" x1="0" y1="145" x2="0" y2="245" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#d9f0fb" />
                        <stop offset="0.45" stop-color="#b5ddf2" />
                        <stop offset="1" stop-color="#8fc8e7" />
                    </linearGradient>
                    <linearGradient id="hero-wave-2" x1="0" y1="185" x2="0" y2="295" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#98d0ec" />
                        <stop offset="0.45" stop-color="#6fb8df" />
                        <stop offset="1" stop-color="#4e9cc8" />
                    </linearGradient>
                    <linearGradient id="hero-wave-3" x1="0" y1="237" x2="0" y2="340" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#4ba8d6" />
                        <stop offset="0.45" stop-color="#2b8cc0" />
                        <stop offset="1" stop-color="#1d709f" />
                    </linearGradient>
                    <linearGradient id="hero-wave-4" x1="0" y1="284" x2="0" y2="380" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#2580ae" />
                        <stop offset="0.45" stop-color="#14628f" />
                        <stop offset="1" stop-color="#0e4c72" />
                    </linearGradient>
                    <linearGradient id="hero-wave-5" x1="0" y1="331" x2="0" y2="400" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#175a86" />
                        <stop offset="0.45" stop-color="#0a3d62" />
                        <stop offset="1" stop-color="#072c48" />
                    </linearGradient>
                    <filter id="hero-wave-shadow" x="-5%" y="-20%" width="110%" height="140%">
                        <feDropShadow dx="0" dy="-5" stdDeviation="7" flood-color="#072c48" flood-opacity="0.28" />
                    </filter>
                </defs>
                <g clip-path="url(#hero-wave-clip)">
                    <rect width="400" height="400" fill="#eaf5fc" />
                    <circle cx="285" cy="95" r="38" fill="#ffffff" />
                    <g filter="none" stroke="#ffffff" stroke-width="2">
                        <path class="hero-wave" style="--wave-length: 280px; --wave-duration: 40s;" d="M-20 172q70 -54 140 0t140 0t140 0t140 0t140 0V400H-20Z" fill="url(#hero-wave-1)" stroke-opacity="0.7" filter="url(#hero-wave-shadow)" />
                        <path class="hero-wave" style="--wave-length: 260px; --wave-duration: 34s; animation-direction: reverse;" d="M-150 218q65 70 130 0t130 0t130 0t130 0t130 0t130 0t130 0V400H-150Z" fill="url(#hero-wave-2)" stroke-opacity="0.45" filter="url(#hero-wave-shadow)" />
                        <path class="hero-wave" style="--wave-length: 300px; --wave-duration: 30s;" d="M-60 268q75 -62 150 0t150 0t150 0t150 0t150 0t150 0V400H-60Z" fill="url(#hero-wave-3)" stroke-opacity="0.35" filter="url(#hero-wave-shadow)" />
                        <path class="hero-wave" style="--wave-length: 270px; --wave-duration: 25s; animation-direction: reverse;" d="M-190 312q67.5 56 135 0t135 0t135 0t135 0t135 0t135 0t135 0V400H-190Z" fill="url(#hero-wave-4)" stroke-opacity="0.25" filter="url(#hero-wave-shadow)" />
                        <path class="hero-wave" style="--wave-length: 240px; --wave-duration: 21s;" d="M-90 355q60 -48 120 0t120 0t120 0t120 0t120 0t120 0t120 0V400H-90Z" fill="url(#hero-wave-5)" stroke-opacity="0.2" filter="url(#hero-wave-shadow)" />
                    </g>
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