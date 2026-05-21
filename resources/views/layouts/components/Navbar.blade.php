{{-- NAVBAR --}}

<header class="sticky top-0 z-20 border-b border-[#eef2f7] bg-white/90 backdrop-blur-xl">

    <div class="flex h-[74px] items-center justify-between px-4 md:px-7">

        <!-- Left -->
        <div class="flex items-center gap-3">

            <!-- Mobile Button -->
            <button @click="sidebarOpen = true"
                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#e5e7eb] bg-white text-[#0f172a] transition hover:bg-[#f8fafc] md:hidden">

                <i class="fa-solid fa-bars text-sm"></i>

            </button>

            @php
                $pageTitle = match (true) {
                    request()->is('transactions*') => 'Transaksi',
                    request()->is('reports*') => 'Laporan',
                    request()->is('accounts*') => 'Akun',
                    request()->is('categories*') => 'Kategori',
                    default => $title ?? 'Dashboard',
                };
            @endphp

            <h1 class="text-[20px] font-semibold tracking-[-0.03em] text-[#0f172a]">

                {{ $pageTitle }}

            </h1>

        </div>

        <!-- Right -->
        <div class="flex items-center">

            <!-- Profile -->
            <div x-data="{ open: false }" class="relative">

                <button @click="open = !open"
                    class="flex items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-[#f8fafc]">

                    <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile"
                        class="h-10 w-10 rounded-2xl object-cover">

                    <div class="hidden text-left sm:block">

                        <p class="text-sm font-semibold leading-none text-[#0f172a]">

                            {{ auth()->user()->name }}

                        </p>

                        <p class="mt-1 text-xs text-[#94a3b8]">

                            {{ auth()->user()->email }}

                        </p>

                    </div>

                    <i class="fa-solid fa-chevron-down text-[11px] text-[#94a3b8]"></i>

                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.outside="open = false" x-transition x-cloak
                    class="absolute right-0 mt-3 w-60 overflow-hidden rounded-2xl border border-[#eef2f7] bg-white shadow-[0_12px_40px_rgba(15,23,42,0.06)]">

                    <div class="p-2">

                        <a href="/profile"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                {{ request()->is('profile') ? 'bg-[#eef2ff] text-[#4f46e5] font-medium' : 'text-[#475569] hover:bg-[#f8fafc]' }}">

                            <i class="fa-regular fa-user text-sm"></i>

                            Profil

                        </a>

                        <a href="/accounts"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                {{ request()->is('accounts*') ? 'bg-[#eef2ff] text-[#4f46e5] font-medium' : 'text-[#475569] hover:bg-[#f8fafc]' }}">

                            <i class="fa-regular fa-credit-card text-sm"></i>

                            Akun Keuangan

                        </a>

                        <a href="/categories"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
                {{ request()->is('categories*') ? 'bg-[#eef2ff] text-[#4f46e5] font-medium' : 'text-[#475569] hover:bg-[#f8fafc]' }}">

                            <i class="fa-regular fa-folder text-sm"></i>

                            Kategori

                        </a>

                        <div class="my-2 h-px bg-[#eef2f7]"></div>

                        <button
                            @click.prevent="
                    $dispatch('open-modal', { 
                        title: 'Logout Confirmation',
                        message: 'Are you sure you want to logout?',
                        confirmAction: () => document.getElementById('logout-form').submit()
                    })
                "
                            class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm text-red-500 transition hover:bg-red-50">

                            <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>

                            Logout

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>
