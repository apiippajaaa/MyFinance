<x-main-layout title="Laporan Pemasukan">

    <div class="space-y-6">

        {{-- Header --}}
        {{-- Header --}}
        <div
            class="relative overflow-hidden rounded-[32px] border border-[#d9f3e4] bg-gradient-to-br from-[#f7fffa] via-[#ffffff] to-[#f1fff6] p-6 sm:p-7">

            {{-- Decorative Blur --}}
            <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#bbf7d0] opacity-40 blur-3xl"></div>

            <div class="relative">

                <div class="max-w-2xl">

                    <div
                        class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#dcfce7] bg-white/80 px-4 py-2 text-xs font-medium text-[#15803d] backdrop-blur">

                        <span class="h-2 w-2 rounded-full bg-[#4ade80]"></span>

                        Income Report

                    </div>

                    <h1 class="text-[30px] font-semibold tracking-[-0.04em] text-[#14532d] sm:text-[38px]">

                        Laporan Pemasukan

                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#6b7280]">

                        Pantau seluruh pemasukan dengan tampilan
                        yang lebih rapi, ringan, dan mudah dipahami.

                    </p>

                </div>

            </div>

        </div>

        {{-- Filter --}}
        <form method="GET"
            class="flex flex-col gap-4 rounded-[28px] border border-[#e5f7eb] bg-white/80 p-5 shadow-[0_10px_30px_rgba(34,197,94,0.04)] backdrop-blur lg:flex-row lg:items-end lg:justify-between">

            <div class="grid flex-1 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Start Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#166534]">

                        Dari Tanggal

                    </label>

                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#f4fbf6] px-4 text-sm text-[#14532d] ring-1 ring-transparent transition focus:bg-white focus:ring-[#86efac]">

                </div>

                {{-- End Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#166534]">

                        Sampai Tanggal

                    </label>

                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#f4fbf6] px-4 text-sm text-[#14532d] ring-1 ring-transparent transition focus:bg-white focus:ring-[#86efac]">

                </div>

                {{-- Period --}}
                <div class="flex items-center rounded-2xl bg-[#f7fff9] px-4 py-3 text-sm text-[#15803d]">

                    <div>

                        <p class="text-xs text-[#86a894]">

                            Periode

                        </p>

                        <p class="mt-1 font-medium">

                            {{ $startDate ? date('d M Y', strtotime($startDate)) : 'Awal' }}
                            —
                            {{ $endDate ? date('d M Y', strtotime($endDate)) : 'Sekarang' }}

                        </p>

                    </div>

                </div>

            </div>

            {{-- Actions --}}
            <div class="flex gap-3">

                <button type="submit"
                    class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#22c55e] px-5 text-sm font-semibold text-white transition hover:bg-[#16a34a]">

                    <i class="fa-solid fa-filter text-xs"></i>

                    Terapkan

                </button>

                <a href="{{ route('reports.income') }}"
                    class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#ecfdf3] px-5 text-sm font-medium text-[#15803d] transition hover:bg-[#dcfce7]">

                    Reset

                </a>

            </div>

        </form>

        {{-- Summary --}}
        <div
            class="relative overflow-hidden rounded-[32px] border border-[#dcfce7] bg-gradient-to-br from-[#22c55e] to-[#16a34a] p-6 text-white shadow-[0_20px_50px_rgba(34,197,94,0.18)]">

            <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <p class="text-sm text-green-100">

                        Total Pemasukan

                    </p>

                    <h2 class="mt-2 text-[32px] font-semibold tracking-[-0.04em]">

                        Rp {{ number_format($totalIncome, 0, ',', '.') }}

                    </h2>

                </div>

                <div
                    class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-sm text-green-50 backdrop-blur">

                    <i class="fa-regular fa-calendar"></i>

                    {{ $startDate ? date('d M Y', strtotime($startDate)) : 'Awal' }}
                    —
                    {{ $endDate ? date('d M Y', strtotime($endDate)) : 'Sekarang' }}

                </div>

            </div>

        </div>

        {{-- Table --}}
        <div
            class="overflow-hidden rounded-[32px] border border-[#e5f7eb] bg-white/80 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur">

            {{-- Table Header --}}
            <div
                class="flex flex-col gap-4 border-b border-[#eef7f1] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h3 class="text-lg font-semibold text-[#14532d]">

                        Daftar Pemasukan

                    </h3>

                    <p class="mt-1 text-sm text-gray-500">

                        Semua histori pemasukan berdasarkan filter.

                    </p>

                </div>

                {{-- Export Dropdown --}}
                <div x-data="{ open: false }" class="relative">

                    <button @click="open = !open"
                        class="inline-flex h-11 items-center gap-2 rounded-2xl bg-[#f4fbf6] px-4 text-sm font-medium text-[#166534] transition hover:bg-[#e8f8ee]">

                        <i class="fa-solid fa-download text-xs"></i>

                        Export

                        <i class="fa-solid fa-chevron-down text-[10px]"></i>

                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute right-0 z-10 mt-3 w-48 overflow-hidden rounded-2xl border border-[#ecfdf3] bg-white p-2 shadow-xl">

                        <a href="{{ route('income.export.excel', request()->query()) }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm text-[#166534] transition hover:bg-[#f4fbf6]">

                            <i class="fa-solid fa-file-excel text-green-500"></i>

                            Export Excel

                        </a>

                        <a href="{{ route('income.export.pdf', request()->query()) }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm text-[#166534] transition hover:bg-[#f4fbf6]">

                            <i class="fa-solid fa-file-pdf text-red-400"></i>

                            Export PDF

                        </a>

                    </div>

                </div>

            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto lg:block">

                <table class="min-w-full">

                    <thead class="border-b border-[#eef7f1] bg-[#fbfefc]">

                        <tr>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#9ca3af]">
                                Tanggal
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#9ca3af]">
                                Kategori
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#9ca3af]">
                                Akun
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#9ca3af]">
                                Deskripsi
                            </th>

                            <th
                                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#9ca3af]">
                                Jumlah
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $t)
                            <tr class="border-t border-[#f3f7f4] transition hover:bg-[#fbfefc]">

                                <td class="whitespace-nowrap px-6 py-5 text-sm font-medium text-[#14532d]">

                                    {{ date('d M Y', strtotime($t->date)) }}

                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">

                                    {{ $t->category->name ?? $t->custom_category_name }}

                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">

                                    {{ $t->account->name }}

                                </td>

                                <td class="px-6 py-5 text-sm text-gray-500">

                                    {{ $t->description ?? '-' }}

                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-right text-sm font-semibold text-[#16a34a]">

                                    + Rp {{ number_format($t->amount, 0, ',', '.') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div
                                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f4fbf6] text-[#86efac]">

                                            <i class="fa-regular fa-folder-open text-xl"></i>

                                        </div>

                                        <h3 class="text-lg font-semibold text-[#14532d]">

                                            Belum ada pemasukan

                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-gray-500">

                                            Data pemasukan akan tampil di sini.

                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Mobile Card --}}
            <div class="space-y-4 p-4 lg:hidden">

                @forelse ($transactions as $t)
                    <div class="rounded-[28px] border border-[#eef7f1] bg-[#fcfffd] p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <p class="text-sm font-semibold text-[#14532d]">

                                    {{ $t->category->name ?? $t->custom_category_name }}

                                </p>

                                <p class="mt-1 text-xs text-gray-400">

                                    {{ date('d M Y', strtotime($t->date)) }}

                                </p>

                            </div>

                            <span class="rounded-full bg-[#ecfdf3] px-3 py-1 text-xs font-semibold text-[#16a34a]">

                                Income

                            </span>

                        </div>

                        <div class="mt-5 flex items-end justify-between gap-4">

                            <div>

                                <p class="text-xs text-gray-400">

                                    Akun

                                </p>

                                <p class="mt-1 text-sm font-medium text-[#14532d]">

                                    {{ $t->account->name }}

                                </p>

                            </div>

                            <div class="text-right">

                                <p class="text-lg font-semibold text-[#16a34a]">

                                    + Rp {{ number_format($t->amount, 0, ',', '.') }}

                                </p>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-[28px] border border-[#eef7f1] bg-white px-6 py-14 text-center">

                        <div
                            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f4fbf6] text-[#86efac]">

                            <i class="fa-regular fa-folder-open text-xl"></i>

                        </div>

                        <h3 class="text-lg font-semibold text-[#14532d]">

                            Belum ada pemasukan

                        </h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">

                            Data pemasukan akan tampil di sini.

                        </p>

                    </div>
                @endforelse

            </div>

        </div>

        {{-- Pagination --}}
        <div>

            {{ $transactions->links() }}

        </div>

    </div>

</x-main-layout>
