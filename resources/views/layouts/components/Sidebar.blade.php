{{-- SIDEBAR --}}

<aside x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40 flex w-[290px] flex-col border-r border-white/50 bg-white/80 px-5 py-5 backdrop-blur-2xl transition-all duration-300">

    <!-- Header -->
    <div class="flex items-center justify-between">

        <a href="/" class="flex items-center gap-3">

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef2ff] text-[#6366f1]">

                <x-logo class="h-5 w-5" />

            </div>

            <div>

                <h2 class="text-sm font-semibold tracking-tight text-[#111827]">

                    MyFinance

                </h2>

                <p class="text-xs text-gray-400">

                    Solusi Keuangan Tanpa Ribet

                </p>

            </div>

        </a>

        <button @click="sidebarOpen = false"
            class="flex h-10 w-10 items-center justify-center rounded-xl text-gray-400 transition hover:bg-[#f3f4f6] hover:text-[#111827] md:hidden">

            <i class="fa-solid fa-xmark text-lg"></i>

        </button>

    </div>

    <!-- Navigation -->
    <nav class="mt-10 flex-1 space-y-2 overflow-y-auto">

        @php
            $menus = [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fa-solid fa-house',
                    'url' => 'dashboard',
                ],
                [
                    'label' => 'Transaksi',
                    'icon' => 'fa-solid fa-wallet',
                    'url' => 'transactions',
                ],
                [
                    'label' => 'Laporan',
                    'icon' => 'fa-solid fa-chart-simple',
                    'children' => [
                        ['label' => 'Semua Laporan', 'url' => '/reports'],
                        ['label' => 'Pemasukan', 'url' => '/reports/income'],
                        ['label' => 'Pengeluaran', 'url' => '/reports/expense'],
                        ['label' => 'Transaksi', 'url' => '/reports/transaction'],
                    ],
                ],
            ];
        @endphp

        @foreach ($menus as $menu)
            @php
                $isDropdown = isset($menu['children']);
                $activeChildUrl = $isDropdown
                    ? collect($menu['children'])->firstWhere(fn($child) => request()->is(ltrim($child['url'], '/')))
                    : null;
                $isOpen = $activeChildUrl ? 'true' : 'false';
            @endphp

            @if ($isDropdown)
                <div x-data="{ open: {{ $isOpen }} }" class="space-y-2">

                    <button @click="open = !open"
                        class="flex w-full items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium text-gray-600 transition hover:bg-[#f5f7fb] hover:text-[#111827]">

                        <span class="flex items-center gap-3">

                            <i class="{{ $menu['icon'] }} w-5 text-[#818cf8]"></i>

                            {{ $menu['label'] }}

                        </span>

                        <i :class="open ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"
                            class="text-[10px] text-gray-400 transition-all">
                        </i>

                    </button>

                    <div x-show="open" x-collapse class="space-y-1 pl-5">

                        @foreach ($menu['children'] as $child)
                            <a href="{{ $child['url'] }}"
                                class="flex items-center rounded-2xl px-4 py-2.5 text-sm transition
                                {{ request()->is(ltrim($child['url'], '/'))
                                    ? 'bg-[#eef2ff] text-[#4f46e5] font-semibold'
                                    : 'text-gray-500 hover:bg-[#f5f7fb] hover:text-[#111827]' }}">

                                {{ $child['label'] }}

                            </a>
                        @endforeach

                    </div>

                </div>
            @else
                <a href="/{{ $menu['url'] }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition
                    {{ request()->is($menu['url'] . '*')
                        ? 'bg-[#eef2ff] text-[#4f46e5]'
                        : 'text-gray-600 hover:bg-[#f5f7fb] hover:text-[#111827]' }}">

                    <i class="{{ $menu['icon'] }} w-5 text-[#818cf8]"></i>

                    {{ $menu['label'] }}

                </a>
            @endif
        @endforeach

    </nav>

    <!-- Footer -->


</aside>
