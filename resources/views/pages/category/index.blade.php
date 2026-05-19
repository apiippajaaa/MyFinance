<x-main-layout title="Kategori Transaksi">

    <div class="mx-auto max-w-7xl space-y-10">

        <!-- Header -->
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between md:items-center">

            <div>

                <h1 class="mt-2 text-[32px] font-semibold tracking-[-0.04em] text-[#0f172a] sm:text-[40px]">
                    Kategori Transaksi
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-[#64748b]">
                    Kelola kategori pemasukan dan pengeluaran dengan tampilan yang lebih bersih,
                    ringan, dan nyaman digunakan.
                </p>

            </div>

            <a href="{{ route('categories.create') }}"
                class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#2563eb] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8]">

                <i class="fa-solid fa-plus text-xs"></i>

                Tambah Kategori

            </a>

        </div>

        <!-- Flash Message -->
        @if (session('success'))
            <div
                class="flex items-start gap-3 rounded-[24px] bg-[#f0fdf4] px-5 py-4 text-sm text-[#166534] ring-1 ring-[#bbf7d0]">

                <i class="fa-solid fa-circle-check mt-0.5"></i>

                <span>{{ session('success') }}</span>

            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-start gap-3 rounded-[24px] bg-[#fef2f2] px-5 py-4 text-sm text-[#b91c1c] ring-1 ring-[#fecaca]">

                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>

                <span>{{ session('error') }}</span>

            </div>
        @endif

        <!-- Content -->
        @if ($categories->count())

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

                @foreach ($categories as $category)
                    <div
                        class="group relative overflow-hidden rounded-[30px] bg-white/80 p-6 shadow-[0_10px_35px_rgba(15,23,42,0.04)] ring-1 ring-[#e9eefb] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_45px_rgba(37,99,235,0.08)]">

                        <!-- Glow -->
                        <div class="absolute right-0 top-0 h-32 w-32 rounded-full blur-3xl opacity-20"
                            style="background-color: {{ $category->color ?? '#dbeafe' }}">
                        </div>

                        <div class="relative">

                            <!-- Top -->
                            <div class="flex items-start justify-between gap-4">

                                <div class="flex items-center gap-4">

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white shadow-sm"
                                        style="background-color: {{ $category->color ?? '#94a3b8' }}">

                                        <i class="{{ $category->icon ?: 'fa-solid fa-layer-group' }} text-lg"></i>

                                    </div>

                                    <div>

                                        <h2 class="text-lg font-semibold text-[#0f172a]">
                                            {{ $category->name }}
                                        </h2>

                                        <div class="mt-2 flex flex-wrap items-center gap-2">

                                            <span
                                                class="inline-flex items-center rounded-full bg-[#f8fafc] px-3 py-1 text-xs font-medium text-[#475569] ring-1 ring-[#e2e8f0]">

                                                <i
                                                    class="fa-solid {{ $category->type === 'income' ? 'fa-arrow-trend-up text-emerald-500' : 'fa-arrow-trend-down text-rose-500' }} mr-2 text-[10px]"></i>

                                                {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}

                                            </span>

                                            @if ($category->user_id)
                                                <span
                                                    class="inline-flex items-center rounded-full bg-[#eff6ff] px-3 py-1 text-xs font-medium text-[#2563eb] ring-1 ring-[#dbeafe]">

                                                    <i class="fa-solid fa-user mr-2 text-[10px]"></i>

                                                    Pribadi

                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center rounded-full bg-[#f8fafc] px-3 py-1 text-xs font-medium text-[#64748b] ring-1 ring-[#e2e8f0]">

                                                    <i class="fa-solid fa-globe mr-2 text-[10px]"></i>

                                                    Global

                                                </span>
                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- Bottom -->
                            <div class="mt-8 flex items-center justify-between border-t border-[#eef2ff] pt-5">

                                <div class="flex items-center gap-2 text-sm text-[#94a3b8]">

                                    <span class="h-3 w-3 rounded-full border border-white shadow-sm"
                                        style="background-color: {{ $category->color ?? '#cbd5e1' }}"></span>

                                    {{ $category->color ?? 'Default' }}

                                </div>

                                @if ($category->user_id === auth()->id())
                                    <div class="flex items-center gap-4">

                                        <a href="{{ route('categories.edit', $category) }}"
                                            class="inline-flex items-center gap-2 text-sm font-medium text-[#2563eb] transition hover:text-[#1d4ed8]">

                                            <i class="fa-solid fa-pen-to-square text-xs"></i>

                                            Edit

                                        </a>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 text-sm font-medium text-[#ef4444] transition hover:text-[#dc2626]">

                                                <i class="fa-solid fa-trash-can text-xs"></i>

                                                Hapus

                                            </button>

                                        </form>

                                    </div>
                                @else
                                    <div class="text-sm italic text-[#94a3b8]">
                                        Tidak dapat diedit
                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div
                class="flex flex-col items-center justify-center rounded-[32px] bg-white/80 px-6 py-20 text-center ring-1 ring-[#e9eefb]">

                <div
                    class="flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f8fafc] text-[#94a3b8] ring-1 ring-[#e2e8f0]">

                    <i class="fa-solid fa-layer-group text-xl"></i>

                </div>

                <h2 class="mt-6 text-xl font-semibold text-[#0f172a]">
                    Belum Ada Kategori
                </h2>

                <p class="mt-3 max-w-md text-sm leading-7 text-[#64748b]">
                    Tambahkan kategori baru untuk mulai mengelola pemasukan dan pengeluaran Anda dengan lebih rapi.
                </p>

                <a href="{{ route('categories.create') }}"
                    class="mt-8 inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#2563eb] px-5 text-sm font-semibold text-white transition hover:bg-[#1d4ed8]">

                    <i class="fa-solid fa-plus text-xs"></i>

                    Tambah Kategori

                </a>

            </div>

        @endif

    </div>

</x-main-layout>
