<x-main-layout title="Tambah Kategori">

    <div class="mx-auto max-w-3xl">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <h1 class="mt-2 text-[32px] font-semibold tracking-[-0.04em] text-[#0f172a] sm:text-[38px]">
                    Tambah Kategori
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-[#64748b]">
                    Buat kategori baru untuk membantu mengelola transaksi pemasukan maupun pengeluaran dengan lebih
                    rapi.
                </p>

            </div>

            <a href="{{ route('categories.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#3b82f6] transition hover:text-[#2563eb]">

                <i class="fa-solid fa-arrow-left text-xs"></i>

                Kembali

            </a>

        </div>

        <!-- Form -->
        <form action="{{ route('categories.store') }}" method="POST" class="mt-10 space-y-8 relative"
            x-data="{
                color: '{{ old('color', '#3b82f6') }}',
                showPicker: false,
                preset: ['#3b82f6', '#6366f1', '#8b5cf6', '#ec4899', '#ef4444', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#64748b'],
                selectedIcon: '{{ old('icon') }}'
            }" @click.outside="showPicker = false">

            @csrf

            <!-- Name -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Nama Kategori
                </label>

                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="Contoh: Gaji, Makan, Transportasi"
                    class="h-14 w-full rounded-2xl border-0 bg-[#f8fafc] px-5 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition placeholder:text-[#94a3b8] focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                    required>

                @error('name')
                    <p class="mt-2 text-sm text-[#ef4444]">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Type -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Jenis Kategori
                </label>

                <div class="relative">

                    <select name="type"
                        class="h-14 w-full appearance-none rounded-2xl border-0 bg-[#f8fafc] px-5 pr-12 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                        required>

                        <option value="" disabled {{ old('type') ? '' : 'selected' }}>
                            Pilih Jenis
                        </option>

                        <option value="income" @selected(old('type') === 'income')>
                            Pemasukan
                        </option>

                        <option value="expense" @selected(old('type') === 'expense')>
                            Pengeluaran
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-5 flex items-center text-[#94a3b8]">

                        <i class="fa-solid fa-chevron-down text-xs"></i>

                    </div>

                </div>

                @error('type')
                    <p class="mt-2 text-sm text-[#ef4444]">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Color -->
            <div class="relative">

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Warna
                </label>

                <input type="hidden" name="color" x-model="color">

                <button type="button" @click.stop="showPicker = !showPicker"
                    class="flex h-14 w-full items-center gap-4 rounded-2xl bg-[#f8fafc] px-5 text-left ring-1 ring-[#e2e8f0] transition hover:bg-white">

                    <div class="h-7 w-7 rounded-full border border-white shadow-sm" :style="{ backgroundColor: color }">
                    </div>

                    <span class="text-sm text-[#475569]" x-text="color"></span>

                    <i class="fa-solid fa-chevron-down ml-auto text-xs text-[#94a3b8]"></i>

                </button>

                <!-- Picker -->
                <div x-show="showPicker" x-transition
                    class="absolute left-0 top-[calc(100%+14px)] z-50 w-full rounded-[28px] bg-white p-5 shadow-[0_20px_60px_rgba(15,23,42,0.12)] ring-1 ring-[#e2e8f0]">

                    <div class="grid grid-cols-5 gap-3">

                        <template x-for="presetColor in preset" :key="presetColor">

                            <button type="button"
                                class="h-11 w-11 rounded-full border border-white shadow-sm transition hover:scale-105"
                                :style="{ backgroundColor: presetColor }"
                                @click="color = presetColor; showPicker = false">
                            </button>

                        </template>

                    </div>

                    <div class="mt-5 flex items-center gap-3 rounded-2xl bg-[#f8fafc] px-4 py-3">

                        <input type="color" x-model="color"
                            class="h-10 w-10 cursor-pointer rounded-full border-0 bg-transparent p-0" @click.stop>

                        <div>

                            <p class="text-sm font-medium text-[#0f172a]">
                                Custom Color
                            </p>

                            <p class="text-xs text-[#94a3b8]">
                                Pilih warna sesuai kebutuhan
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Icons -->
            <div>

                <label class="mb-4 block text-sm font-medium text-[#475569]">
                    Ikon
                </label>

                <input type="hidden" name="icon" x-model="selectedIcon">

                @php
                    $icons = [
                        'fa-solid fa-wallet',
                        'fa-solid fa-utensils',
                        'fa-solid fa-car',
                        'fa-solid fa-house',
                        'fa-solid fa-gift',
                        'fa-solid fa-briefcase',
                        'fa-solid fa-money-bill-wave',
                        'fa-solid fa-heart',
                        'fa-solid fa-plane',
                        'fa-solid fa-book',
                        'fa-solid fa-music',
                        'fa-solid fa-bag-shopping',
                        'fa-solid fa-graduation-cap',
                        'fa-solid fa-lightbulb',
                        'fa-solid fa-hand-holding-heart',
                        'fa-solid fa-gamepad',
                        'fa-solid fa-tree',
                        'fa-solid fa-laptop',
                        'fa-solid fa-mobile-screen',
                        'fa-solid fa-bus',
                        'fa-solid fa-stethoscope',
                        'fa-solid fa-cart-shopping',
                        'fa-solid fa-piggy-bank',
                        'fa-solid fa-fire',
                    ];
                @endphp

                <div class="grid grid-cols-4 gap-3 sm:grid-cols-6">

                    @foreach ($icons as $icon)
                        <button type="button" @click="selectedIcon = '{{ $icon }}'"
                            :class="selectedIcon === '{{ $icon }}'
                                ?
                                'bg-[#eff6ff] text-[#2563eb] ring-2 ring-[#bfdbfe]' :
                                'bg-[#f8fafc] text-[#64748b] ring-1 ring-[#e2e8f0]'"
                            class="flex h-14 items-center justify-center rounded-2xl transition hover:bg-white">

                            <i class="{{ $icon }} text-lg"></i>

                        </button>
                    @endforeach

                </div>

                <div x-show="selectedIcon"
                    class="mt-5 flex items-center gap-3 rounded-2xl bg-[#f8fbff] px-4 py-4 ring-1 ring-[#e0ecff]">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#2563eb]">

                        <i :class="selectedIcon"></i>

                    </div>

                    <div>

                        <p class="text-sm font-medium text-[#0f172a]">
                            Ikon Dipilih
                        </p>

                        <p class="text-xs text-[#94a3b8]" x-text="selectedIcon"></p>

                    </div>

                </div>

                @error('icon')
                    <p class="mt-2 text-sm text-[#ef4444]">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">

                <a href="{{ route('categories.index') }}"
                    class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#f8fafc] px-5 text-sm font-medium text-[#475569] ring-1 ring-[#e2e8f0] transition hover:bg-[#f1f5f9]">

                    Batal

                </a>

                <button type="submit"
                    class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#2563eb] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8]">

                    <i class="fa-solid fa-floppy-disk text-xs"></i>

                    Simpan Kategori

                </button>

            </div>

        </form>

    </div>

</x-main-layout>
