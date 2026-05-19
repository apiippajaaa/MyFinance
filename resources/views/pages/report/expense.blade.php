<x-main-layout title="Laporan Pengeluaran">

    <div class="space-y-6">

        {{-- Header --}}
        <div
            class="relative overflow-hidden rounded-[32px] border border-[#ffe1e1] bg-gradient-to-br from-[#fff8f8] via-[#ffffff] to-[#fff1f1] p-6 sm:p-7">

            {{-- Decorative Blur --}}
            <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#fecaca] opacity-40 blur-3xl"></div>

            <div class="relative">

                <div class="max-w-2xl">

                    <div
                        class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#fee2e2] bg-white/80 px-4 py-2 text-xs font-medium text-[#dc2626] backdrop-blur">

                        <span class="h-2 w-2 rounded-full bg-[#f87171]"></span>

                        Expense Report

                    </div>

                    <h1 class="text-[30px] font-semibold tracking-[-0.04em] text-[#7f1d1d] sm:text-[38px]">

                        Laporan Pengeluaran

                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#6b7280]">

                        Pantau seluruh pengeluaran dengan tampilan
                        yang lebih ringan, fokus, dan nyaman digunakan.

                    </p>

                </div>

            </div>

        </div>

        {{-- Filter --}}
        <form method="GET"
            class="flex flex-col gap-4 rounded-[28px] border border-[#ffe8e8] bg-white/80 p-5 shadow-[0_10px_30px_rgba(239,68,68,0.04)] backdrop-blur lg:flex-row lg:items-end lg:justify-between">

            <div class="grid flex-1 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Start Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#991b1b]">

                        Dari Tanggal

                    </label>

                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#fff5f5] px-4 text-sm text-[#7f1d1d] ring-1 ring-transparent transition focus:bg-white focus:ring-[#fca5a5]">

                </div>

                {{-- End Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#991b1b]">

                        Sampai Tanggal

                    </label>

                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#fff5f5] px-4 text-sm text-[#7f1d1d] ring-1 ring-transparent transition focus:bg-white focus:ring-[#fca5a5]">

                </div>

                {{-- Period --}}
                <div class="flex items-center rounded-2xl bg-[#fff7f7] px-4 py-3 text-sm text-[#dc2626]">

                    <div>

                        <p class="text-xs text-[#b28b8b]">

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
                    class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#ef4444] px-5 text-sm font-semibold text-white transition hover:bg-[#dc2626]">

                    <i class="fa-solid fa-filter text-xs"></i>

                    Terapkan

                </button>

                <a href="{{ route('reports.expense') }}"
                    class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#fff1f2] px-5 text-sm font-medium text-[#dc2626] transition hover:bg-[#ffe4e6]">

                    Reset

                </a>

            </div>

        </form>

        {{-- Summary --}}
        <div
            class="relative overflow-hidden rounded-[32px] border border-[#fecaca] bg-gradient-to-br from-[#ef4444] to-[#dc2626] p-6 text-white shadow-[0_20px_50px_rgba(239,68,68,0.18)]">

            <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <p class="text-sm text-red-100">

                        Total Pengeluaran

                    </p>

                    <h2 class="mt-2 text-[32px] font-semibold tracking-[-0.04em]">

                        Rp {{ number_format($totalExpense, 0, ',', '.') }}

                    </h2>

                </div>

                <div
                    class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-sm text-red-50 backdrop-blur">

                    <i class="fa-regular fa-calendar"></i>

                    {{ $startDate ? date('d M Y', strtotime($startDate)) : 'Awal' }}
                    —
                    {{ $endDate ? date('d M Y', strtotime($endDate)) : 'Sekarang' }}

                </div>

            </div>

        </div>

        {{-- Table --}}
        <div
            class="overflow-hidden rounded-[32px] border border-[#ffeaea] bg-white/80 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur">

            {{-- Table Header --}}
            <div
                class="flex flex-col gap-4 border-b border-[#fff1f1] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h3 class="text-lg font-semibold text-[#7f1d1d]">

                        Daftar Pengeluaran

                    </h3>

                    <p class="mt-1 text-sm text-gray-500">

                        Semua histori pengeluaran berdasarkan filter.

                    </p>

                </div>

                {{-- Export Dropdown --}}
                <div x-data="{ open: false }" class="relative">

                    <button @click="open = !open"
                        class="inline-flex h-11 items-center gap-2 rounded-2xl bg-[#fff5f5] px-4 text-sm font-medium text-[#b91c1c] transition hover:bg-[#ffeaea]">

                        <i class="fa-solid fa-download text-xs"></i>

                        Export

                        <i class="fa-solid fa-chevron-down text-[10px]"></i>

                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute right-0 z-10 mt-3 w-48 overflow-hidden rounded-2xl border border-[#ffe5e5] bg-white p-2 shadow-xl">

                        <a href="{{ route('expense.export.excel', request()->query()) }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm text-[#7f1d1d] transition hover:bg-[#fff5f5]">

                            <i class="fa-solid fa-file-excel text-green-500"></i>

                            Export Excel

                        </a>

                        <a href="{{ route('expense.export.pdf', request()->query()) }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm text-[#7f1d1d] transition hover:bg-[#fff5f5]">

                            <i class="fa-solid fa-file-pdf text-red-400"></i>

                            Export PDF

                        </a>

                    </div>

                </div>

            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto lg:block">

                <table class="min-w-full">

                    <thead class="border-b border-[#fff1f1] bg-[#fffafa]">

                        <tr>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#b0a4a4]">
                                Tanggal
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#b0a4a4]">
                                Kategori
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#b0a4a4]">
                                Akun
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#b0a4a4]">
                                Deskripsi
                            </th>

                            <th
                                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#b0a4a4]">
                                Jumlah
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $t)
                            <tr class="border-t border-[#fff3f3] transition hover:bg-[#fffafa]">

                                <td class="whitespace-nowrap px-6 py-5 text-sm font-medium text-[#7f1d1d]">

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

                                <td class="whitespace-nowrap px-6 py-5 text-right text-sm font-semibold text-[#dc2626]">

                                    - Rp {{ number_format($t->amount, 0, ',', '.') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div
                                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#fff5f5] text-[#fca5a5]">

                                            <i class="fa-regular fa-folder-open text-xl"></i>

                                        </div>

                                        <h3 class="text-lg font-semibold text-[#7f1d1d]">

                                            Belum ada pengeluaran

                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-gray-500">

                                            Data pengeluaran akan tampil di sini.

                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        <div>

            {{ $transactions->links() }}

        </div>

    </div>

</x-main-layout>
