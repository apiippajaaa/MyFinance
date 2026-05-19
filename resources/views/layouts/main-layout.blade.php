<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/layout/MainLayout.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://kit.fontawesome.com/97363d67ed.js" crossorigin="anonymous"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

</head>

<body class="h-screen overflow-hidden bg-[#f6f7fb] font-inter text-[#111827] antialiased">

    <!-- Background -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">

        <div
            class="absolute left-[-120px] top-[-120px] h-[280px] w-[280px] rounded-full bg-[#dbeafe] opacity-70 blur-3xl">
        </div>

        <div
            class="absolute bottom-[-120px] right-[-120px] h-[280px] w-[280px] rounded-full bg-[#ede9fe] opacity-70 blur-3xl">
        </div>

    </div>

    <!-- Sidebar -->
    @include('layouts.components.sidebar')

    <!-- Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-black/20 backdrop-blur-sm md:hidden">
    </div>

    <!-- Main -->
    <div class="flex h-screen flex-col transition-all duration-300 md:pl-[290px]">

        <!-- Navbar -->
        @include('layouts.components.navbar')

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-7">

            <div
                class="min-h-full rounded-[32px] border border-white/60 bg-white/70 p-5 shadow-[0_20px_80px_rgba(15,23,42,0.05)] backdrop-blur-xl md:p-7">

                {{ $slot }}

            </div>

        </main>

    </div>

    @include('layouts.components.modal')

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">

        @csrf

    </form>

</body>

</html>
