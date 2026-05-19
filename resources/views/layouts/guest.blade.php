{{-- resources/views/layouts/guest.blade.php --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyFinance') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen overflow-x-hidden bg-[#fafafa] text-[#111111] antialiased">

    <!-- Background -->
    <div class="fixed inset-0 -z-10 overflow-hidden">

        <!-- Soft Gradient -->
        <div
            class="absolute left-[-120px] top-[-120px] h-[300px] w-[300px] rounded-full bg-[#dbeafe] opacity-60 blur-3xl">
        </div>

        <div
            class="absolute bottom-[-140px] right-[-140px] h-[320px] w-[320px] rounded-full bg-[#fef3c7] opacity-60 blur-3xl">
        </div>

    </div>

    <main class="relative min-h-screen">

        <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-6 lg:px-10">

            <!-- Navbar -->
            <header class="flex items-center justify-between">

                <a href="/" class="inline-flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#111111] text-white">

                        <x-logo class="h-5 w-5" />

                    </div>

                    <div>

                        <h1 class="text-sm font-semibold tracking-tight">
                            MyFinance
                        </h1>

                        <p class="text-xs text-gray-400">
                            Minimal Finance Platform
                        </p>

                    </div>

                </a>

                <div
                    class="hidden rounded-full border border-black/5 bg-white px-4 py-2 text-xs font-medium text-gray-500 shadow-sm sm:block">

                    Clean • Minimal • Focused

                </div>

            </header>

            <!-- Content -->
            <div class="flex flex-1 items-center py-14 lg:py-0">

                <div class="grid w-full items-center gap-16 lg:grid-cols-[1fr_440px]">

                    <!-- Left -->
                    <div class="max-w-2xl">

                        <div
                            class="mb-5 inline-flex rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#111111] shadow-sm ring-1 ring-black/5">

                            Modern Financial Workspace

                        </div>

                        <h2
                            class="max-w-xl text-[52px] font-semibold leading-[0.95] tracking-[-0.06em] text-[#111111] sm:text-[68px]">

                            Finance
                            made
                            simpler.

                        </h2>

                        <p class="mt-8 max-w-md text-[15px] leading-7 text-gray-500">

                            Designed for people who prefer
                            clarity over complexity.
                            Clean experience with modern workflow.

                        </p>

                    </div>

                    <!-- Form -->
                    <div class="relative w-full">

                        {{ $slot }}

                    </div>

                </div>

            </div>

        </div>

    </main>

</body>

</html>
