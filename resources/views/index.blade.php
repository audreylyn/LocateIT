<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="antialiased">
    <main class="grid min-h-screen grid-cols-1 md:grid-cols-2">
        <section class="relative hidden md:block">
            <img
                src="/images/plv-bg-4.png"
                alt="plv-background"
                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-700 ease-in-out"
                id="bg-image"
                loading="lazy" />
        </section>

        <section class="flex items-center justify-center bg-gradient-to-b from-blue-500 to-blue-700 p-6">
            <div class="w-full max-w-md text-white">
                <header>
                    <h1
                        class="mb-10 text-center font-extrabold italic tracking-wide md:text-center text-[5.2rem]">
                        LOCATE IT
                    </h1>
                </header>

                <form method="GET" action="{{ route('admin.dashboard') }}" class="space-y-6">
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">Email Address</label>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input
                                type="email"
                                name="email"
                                placeholder="Enter email"
                                class="block w-full rounded-md border border-gray-300 bg-white py-3 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-500 
                                focus:border-blue-500 focus:ring focus:ring-blue-400 focus:ring-opacity-50 outline-none transition duration-200" />
                        </div>
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M2 18v3c0 .6.4 1 1 1h4v-3h3v-3h2l1.4-1.4a6.5 6.5 0 1 0-4-4Z"></path>
                                    <circle cx="16.5" cy="7.5" r=".5"></circle>
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                placeholder="Enter password"
                                class="py-3 pl-10 pr-4 block w-full rounded-md border border-gray-300 bg-white text-gray-900 text-sm placeholder-gray-500 focus:border-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-50 outline-none transition duration-200" />
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-green-500 px-4 py-3 text-sm font-semibold text-white transition-all hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Login
                        </button>
                    </div>
                </form>

                <div class="pointer-events-none absolute bottom-4 right-4 hidden gap-3 opacity-80 md:flex">
                    <img src="/images/logos.png" alt="logos" class="h-32 w-auto select-none" />
                </div>
            </div>
        </section>
    </main>
</body>

</html>