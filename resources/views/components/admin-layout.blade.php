@props(['active' => '', 'title' => ''])

<div>
    <x-sidebar :active="$active" />

    <main id="content" class="transition-[padding] duration-300 lg:ps-64 hs-overlay-open:ps-64 hs-overlay-minified:ps-13">
        <header class="sticky top-0 z-40 bg-white border-b border-gray-200 dark:bg-neutral-900 dark:border-neutral-700">
            <div class="px-4 lg:px-6 py-4 flex items-center justify-between">
                <h1 class="text-xl font-semibold text-gray-800 dark:text-neutral-200">{{ $title }}</h1>
                <div class="inline-flex items-center gap-x-3">
                    <button type="button" class="inline-flex items-center justify-center size-9 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 focus:outline-hidden dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                    </button>

                    <div class="h-9">
                        <!-- Account Dropdown -->
                        <div class="hs-dropdown inline-flex [--strategy:absolute] [--auto-close:inside] [--placement:bottom-right] relative text-start">
                            <button id="hs-dnad" type="button" class="inline-flex items-center justify-center size-9 rounded-full border bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-500" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">

                                <span class="text-xs font-medium">AM</span>
                            </button>

                            <!-- Account Dropdown -->
                            <div class="hs-dropdown-menu hs-dropdown-open:opacity-100 w-60 transition-[opacity,margin] duration opacity-0 hidden z-20 bg-white border border-gray-200 rounded-xl shadow-xl dark:bg-neutral-900 dark:border-neutral-700" role="menu" aria-orientation="vertical" aria-labelledby="hs-dnad">
                                <div>
                                    <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-600 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" href="#">
                                        <svg class="shrink-0 mt-0.5 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                        Profile
                                    </a>
                                    <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-600 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" href="{{ url('/') }}">
                                        <svg class="shrink-0 mt-0.5 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m16 17 5-5-5-5" />
                                            <path d="M21 12H9" />
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        </svg>
                                        Log out
                                    </a>
                                </div>
                            </div>
                            <!-- End Account Dropdown -->
                        </div>
                        <!-- End Account Dropdown -->
                    </div>
                </div>
            </div>
        </header>

        <section class="px-4 lg:px-6 py-6">
            <div class="grid grid-cols-1 gap-6">
                {{ $slot }}
            </div>
        </section>
    </main>
</div>