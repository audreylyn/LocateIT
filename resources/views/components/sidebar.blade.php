@props(['active' => ''])

<div id="hs-sidebar-content-push-to-mini-sidebar" class="hs-overlay [--auto-close:lg] hs-overlay-minified:w-13 lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 w-64 hs-overlay-open:translate-x-0 -translate-x-full transition-all duration-300 transform h-full hidden overflow-x-hidden fixed top-0 start-0 bottom-0 z-60 bg-white border-e border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 antialiased" role="dialog" tabindex="-1" aria-label="Sidebar">
    <div class="relative flex flex-col h-full max-h-full ">
        <header class="py-5 px-4 flex justify-between items-center gap-x-3">
            <a class="text-center flex-none inline-flex items-center gap-x-3 font-semibold text-2xl tracking-tight text-gray-900 focus:outline-hidden hover:opacity-80 transition-colors duration-200 dark:text-white hs-overlay-minified:hidden" href="{{ route('admin.dashboard') }}" aria-label="Brand">
                <img src="https://upload.wikimedia.org/wikipedia/en/a/a3/PamantasanNgLungsodNgValenzuelaLogo.png" alt="Logo" class="size-8 rounded-full shadow-sm dark:invert" loading="lazy" />
                <span class="tracking-tight">LOCATE IT</span>
            </a>

            <div class="hidden lg:block">
                <button type="button" class="flex justify-center items-center flex-none gap-x-3 size-9 text-sm text-gray-600 rounded-full border border-transparent hover:bg-gray-50 hover:border-gray-200 transition-all duration-200 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700 dark:hover:text-neutral-200 dark:focus:text-neutral-200" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-sidebar-content-push-to-mini-sidebar" aria-label="Minify navigation" data-hs-overlay-minifier="#hs-sidebar-content-push-to-mini-sidebar">
                    <svg class="hidden hs-overlay-minified:block shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M15 3v18" />
                        <path d="m8 9 3 3-3 3" />
                    </svg>
                    <svg class="hs-overlay-minified:hidden shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M15 3v18" />
                        <path d="m10 15-3-3 3-3" />
                    </svg>
                    <span class="sr-only">Navigation Toggle</span>
                </button>
            </div>
        </header>

        <nav class="h-full overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
            <div class="pb-0 px-3 w-full flex flex-col flex-wrap">
                <ul class="space-y-1.5">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="group min-h-[40px] w-full flex items-center gap-x-3.5 py-2.5 px-3 text-sm rounded-md transition-colors focus:outline-hidden {{ $active === 'dashboard' ? 'bg-[#344D6D] text-white hover:bg-[#344D6D] focus:bg-[#344D6D] dark:bg-[#344D6D] dark:text-white' : 'text-gray-700 hover:bg-gray-50 focus:bg-gray-50 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 2H2.66667C2.29848 2 2 2.29848 2 2.66667V7.33333C2 7.70152 2.29848 8 2.66667 8H6C6.36819 8 6.66667 7.70152 6.66667 7.33333V2.66667C6.66667 2.29848 6.36819 2 6 2Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.3335 2H10.0002C9.63197 2 9.3335 2.29848 9.3335 2.66667V4.66667C9.3335 5.03486 9.63197 5.33333 10.0002 5.33333H13.3335C13.7017 5.33333 14.0002 5.03486 14.0002 4.66667V2.66667C14.0002 2.29848 13.7017 2 13.3335 2Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.3335 8H10.0002C9.63197 8 9.3335 8.29848 9.3335 8.66667V13.3333C9.3335 13.7015 9.63197 14 10.0002 14H13.3335C13.7017 14 14.0002 13.7015 14.0002 13.3333V8.66667C14.0002 8.29848 13.7017 8 13.3335 8Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6 10.6667H2.66667C2.29848 10.6667 2 10.9651 2 11.3333V13.3333C2 13.7015 2.29848 14 2.66667 14H6C6.36819 14 6.66667 13.7015 6.66667 13.3333V11.3333C6.66667 10.9651 6.36819 10.6667 6 10.6667Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="hs-overlay-minified:hidden">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.equipment-management') }}" class="group min-h-[40px] w-full flex items-center gap-x-3.5 py-2.5 px-3 text-sm rounded-md transition-colors focus:outline-hidden {{ $active === 'equipment-management' ? 'bg-[#344D6D] text-white hover:bg-[#344D6D] focus:bg-[#344D6D] dark:bg-[#344D6D] dark:text-white' : 'text-gray-700 hover:bg-gray-50 focus:bg-gray-50 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.33333 14.4867C7.53603 14.6037 7.76595 14.6653 8 14.6653C8.23405 14.6653 8.46397 14.6037 8.66667 14.4867L13.3333 11.82C13.5358 11.7031 13.704 11.535 13.821 11.3326C13.938 11.1301 13.9998 10.9005 14 10.6667V5.33335C13.9998 5.09953 13.938 4.86989 13.821 4.66746C13.704 4.46503 13.5358 4.29692 13.3333 4.18002L8.66667 1.51335C8.46397 1.39633 8.23405 1.33472 8 1.33472C7.76595 1.33472 7.53603 1.39633 7.33333 1.51335L2.66667 4.18002C2.46418 4.29692 2.29599 4.46503 2.17897 4.66746C2.06196 4.86989 2.00024 5.09953 2 5.33335V10.6667C2.00024 10.9005 2.06196 11.1301 2.17897 11.3326C2.29599 11.535 2.46418 11.7031 2.66667 11.82L7.33333 14.4867Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 14.6667V8" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2.19995 4.66663L7.33528 7.82263C7.5375 7.93891 7.76669 8.00011 7.99995 8.00011C8.23322 8.00011 8.4624 7.93891 8.66462 7.82263L13.8 4.66663" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5 2.84668L11 6.28001" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="hs-overlay-minified:hidden">Equipment Management</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.computer-labs') }}" class="group min-h-[40px] w-full flex items-center gap-x-3.5 py-2.5 px-3 text-sm rounded-md transition-colors focus:outline-hidden {{ $active === 'computer-labs' ? 'bg-[#344D6D] text-white hover:bg-[#344D6D] focus:bg-[#344D6D] dark:bg-[#344D6D] dark:text-white' : 'text-gray-700 hover:bg-gray-50 focus:bg-gray-50 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.3335 2H2.66683C1.93045 2 1.3335 2.59695 1.3335 3.33333V10C1.3335 10.7364 1.93045 11.3333 2.66683 11.3333H13.3335C14.0699 11.3333 14.6668 10.7364 14.6668 10V3.33333C14.6668 2.59695 14.0699 2 13.3335 2Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.3335 14H10.6668" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 11.3333V14" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="hs-overlay-minified:hidden">Computer Labs</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.equipment-reports') }}" class="group min-h-[40px] w-full flex items-center gap-x-3.5 py-2.5 px-3 text-sm rounded-md transition-colors focus:outline-hidden {{ $active === 'equipment-reports' ? 'bg-[#344D6D] text-white hover:bg-[#344D6D] focus:bg-[#344D6D] dark:bg-[#344D6D] dark:text-white' : 'text-gray-700 hover:bg-gray-50 focus:bg-gray-50 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
                            <svg class="size-4" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.80088 3.86909C8.67873 3.99371 8.61031 4.16126 8.61031 4.33576C8.61031 4.51026 8.67873 4.67781 8.80088 4.80243L9.86755 5.86909C9.99217 5.99125 10.1597 6.05967 10.3342 6.05967C10.5087 6.05967 10.6763 5.99125 10.8009 5.86909L13.3142 3.35576C13.6494 4.09655 13.7509 4.92192 13.6052 5.72186C13.4594 6.5218 13.0734 7.25832 12.4984 7.83328C11.9234 8.40824 11.1869 8.79432 10.387 8.94007C9.58704 9.08582 8.76167 8.98432 8.02088 8.6491L3.41421 13.2558C3.149 13.521 2.78929 13.67 2.41421 13.67C2.03914 13.67 1.67943 13.521 1.41421 13.2558C1.149 12.9905 1 12.6308 1 12.2558C1 11.8807 1.149 11.521 1.41421 11.2558L6.02088 6.6491C5.68566 5.9083 5.58416 5.08294 5.72991 4.283C5.87566 3.48306 6.26174 2.74653 6.83669 2.17158C7.41165 1.59662 8.14818 1.21054 8.94812 1.06479C9.74806 0.919038 10.5734 1.02054 11.3142 1.35576L8.80755 3.86243L8.80088 3.86909Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="hs-overlay-minified:hidden">Equipment Reports</span>
                        </a>
                    </li>

                    <!-- Optional future items
          <li>
            <a href="#" class="min-h-[36px] w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 {{ $active === 'transfer' ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
              <img src="{{ asset('icons/equipmentManagement.svg') }}" alt="Transfer Icon" class="size-4 dark:invert" loading="lazy" />
              <span class="hs-overlay-minified:hidden">Transfer</span>
            </a>
          </li>
          <li>
            <a href="#" class="min-h-[36px] w-full flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 {{ $active === 'borrow' ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white' : 'text-gray-800 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700' }}">
              <img src="{{ asset('icons/equipmentManagement.svg') }}" alt="Borrow Icon" class="size-4 dark:invert" loading="lazy" />
              <span class="hs-overlay-minified:hidden">Borrow</span>
            </a>
          </li>
          -->
                </ul>
            </div>
        </nav>
    </div>
</div>