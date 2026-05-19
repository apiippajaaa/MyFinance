<x-main-layout title="Edit Kategori">

    <div class="mx-auto max-w-3xl">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <h1 class="mt-2 text-[32px] font-semibold tracking-[-0.04em] text-[#0f172a] sm:text-[38px]">
                    Edit Kategori
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-[#64748b]">
                    Perbarui kategori transaksi dengan tampilan yang lebih clean, ringan, dan nyaman digunakan.
                </p>

            </div>

            <a href="{{ route('categories.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#3b82f6] transition hover:text-[#2563eb]">

                <i class="fa-solid fa-arrow-left text-xs"></i>

                Kembali

            </a>

        </div>

        <!-- Form -->
        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="mt-10 space-y-8 relative"
            x-data="{
                color: '{{ old('color', $category->color ?? '#3b82f6') }}',
                showPicker: false,
                preset: ['#0f172a', '#ef4444', '#f97316', '#eab308', '#22c55e', '#06b6d4', '#3b82f6', '#6366f1', '#a855f7', '#ec4899'],
                selectedIcon: '{{ old('icon', $category->icon) }}'
            }" @click.outside="showPicker = false">

            @csrf
            @method('PUT')

            <!-- Name -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Nama Kategori
                </label>

                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    placeholder="Contoh: Makanan, Gaji, Freelance"
                    class="h-14 w-full rounded-2xl border-0 bg-[#f8fafc] px-5 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition placeholder:text-[#94a3b8] focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                    required>

                @error('name')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Type -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Tipe
                </label>

                <div class="relative">

                    <select name="type"
                        class="h-14 w-full appearance-none rounded-2xl border-0 bg-[#f8fafc] px-5 pr-12 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                        required>

                        <option value="income" @selected(old('type', $category->type) === 'income')>
                            Pemasukan
                        </option>

                        <option value="expense" @selected(old('type', $category->type) === 'expense')>
                            Pengeluaran
                        </option>

                    </select>



                </div>

                @error('type')
                    <p class="mt-2 text-sm text-red-500">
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

                    <div class="h-8 w-8 rounded-full border border-white shadow-sm" :style="{ backgroundColor: color }">
                    </div>

                    <span class="text-sm text-[#475569]" x-text="color"></span>

                    <div class="ml-auto text-[#94a3b8]">

                        <i class="fa-solid fa-chevron-down text-xs"></i>

                    </div>

                </button>

                <!-- Picker -->
                <div x-show="showPicker" x-transition
                    class="absolute left-0 top-[78px] z-50 w-full rounded-[28px] bg-white p-5 shadow-[0_20px_60px_rgba(15,23,42,0.12)] ring-1 ring-[#e2e8f0]">

                    <div class="grid grid-cols-5 gap-3">

                        <template x-for="presetColor in preset" :key="presetColor">

                            <button type="button"
                                class="h-11 w-11 rounded-full border border-white shadow-sm transition hover:scale-105"
                                :style="{ backgroundColor: presetColor }"
                                @click="color = presetColor; showPicker = false">
                            </button>

                        </template>

                    </div>

                    <div class="mt-5 flex items-center gap-3">

                        <input type="color" x-model="color"
                            class="h-10 w-10 cursor-pointer overflow-hidden rounded-full border-0 bg-transparent p-0">

                        <p class="text-sm text-[#64748b]">
                            Pilih warna custom
                        </p>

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
                        'fa-solid fa-cart-shopping',
                        'fa-solid fa-car',
                        'fa-solid fa-house',
                        'fa-solid fa-briefcase',
                        'fa-solid fa-gift',
                        'fa-solid fa-plane',
                        'fa-solid fa-heart',
                        'fa-solid fa-graduation-cap',
                        'fa-solid fa-mobile-screen',
                        'fa-solid fa-laptop',
                        'fa-solid fa-bolt',
                        'fa-solid fa-gamepad',
                        'fa-solid fa-fire',
                        'fa-solid fa-piggy-bank',
                        'fa-solid fa-camera',
                        'fa-solid fa-shirt',
                        'fa-solid fa-book',
                        'fa-solid fa-music',
                    ];
                @endphp

                <div class="grid grid-cols-4 gap-3 sm:grid-cols-5">

                    @foreach ($icons as $icon)
                        <button type="button" @click="selectedIcon = '{{ $icon }}'"
                            :class="selectedIcon === '{{ $icon }}'
                                ?
                                'bg-[#eff6ff] text-[#2563eb] ring-[#bfdbfe]' :
                                'bg-[#f8fafc] text-[#64748b] ring-[#e2e8f0]'"
                            class="flex h-14 items-center justify-center rounded-2xl ring-1 transition hover:bg-white">

                            <i class="{{ $icon }} text-lg"></i>

                        </button>
                    @endforeach

                </div>

                <div x-show="selectedIcon"
                    class="mt-4 flex items-center gap-3 rounded-2xl bg-[#f8fafc] px-4 py-3 ring-1 ring-[#e2e8f0]">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl text-white"
                        :style="{ backgroundColor: color }">

                        <i :class="selectedIcon"></i>

                    </div>

                    <div>

                        <p class="text-sm font-medium text-[#0f172a]">
                            Preview Ikon
                        </p>

                        <p class="text-xs text-[#64748b]">
                            Ikon akan tampil pada kategori transaksi.
                        </p>

                    </div>

                </div>

                @error('icon')
                    <p class="mt-2 text-sm text-red-500">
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

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</x-main-layout>
