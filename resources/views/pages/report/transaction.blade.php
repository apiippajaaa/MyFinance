<x-main-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div
            class="rounded-[32px] border border-[#dbeafe] bg-gradient-to-br from-[#f5f9ff] via-[#fafdff] to-[#eef6ff] p-6 sm:p-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                <div class="max-w-2xl">

                    <h1 class="text-[30px] font-semibold tracking-[-0.04em] text-[#172554] sm:text-[36px]">
                        Semua Transaksi
                    </h1>

                    <p class="mt-3 text-sm leading-7 text-[#64748b]">
                        Lihat seluruh riwayat pemasukan, pengeluaran,
                        dan transfer dalam tampilan yang lebih clean,
                        ringan, dan nyaman dipantau.
                    </p>

                </div>

                <div
                    class="inline-flex items-center gap-2 self-start rounded-2xl border border-[#dbeafe] bg-white/90 px-4 py-2 shadow-sm">

                    <div class="h-2.5 w-2.5 rounded-full bg-[#60a5fa]"></div>

                    <span class="text-sm font-medium text-[#475569]">
                        Total {{ $total }} transaksi
                    </span>

                </div>

            </div>

        </div>

        {{-- Filter Card --}}
        <form method="GET"
            class="rounded-[30px] border border-[#dbeafe] bg-white/90 p-5 shadow-[0_10px_35px_rgba(59,130,246,0.06)] backdrop-blur-xl">

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Start Date --}}
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                        Dari Tanggal
                    </label>

                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#f4f8ff] px-4 text-sm text-[#1e293b] ring-1 ring-transparent transition focus:bg-white focus:ring-[#93c5fd]">
                </div>

                {{-- End Date --}}
                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                        Sampai Tanggal
                    </label>

                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="h-12 w-full rounded-2xl border-0 bg-[#f4f8ff] px-4 text-sm text-[#1e293b] ring-1 ring-transparent transition focus:bg-white focus:ring-[#93c5fd]">
                </div>

                {{-- Apply --}}
                <button type="submit"
                    class="mt-auto flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#3b82f6] px-5 text-sm font-semibold text-white transition hover:bg-[#2563eb]">

                    <i class="fa-solid fa-filter text-xs"></i>

                    Terapkan

                </button>

                {{-- Reset --}}
                <a href="{{ route('reports.transactions') }}"
                    class="mt-auto flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#eff6ff] px-5 text-sm font-semibold text-[#3b82f6] transition hover:bg-[#dbeafe]">

                    <i class="fa-solid fa-rotate-left text-xs"></i>

                    Reset

                </a>

            </div>

        </form>

        {{-- Table Section --}}
        <div
            class="overflow-hidden rounded-[32px] border border-[#dbeafe] bg-white/90 shadow-[0_10px_40px_rgba(59,130,246,0.06)] backdrop-blur-xl">

            {{-- Top --}}
            <div
                class="flex flex-col gap-4 border-b border-[#e2e8f0] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h2 class="text-lg font-semibold text-[#0f172a]">
                        Daftar Transaksi
                    </h2>

                    <p class="mt-1 text-sm text-[#64748b]">
                        Aktivitas transaksi berdasarkan filter yang dipilih.
                    </p>

                </div>

                {{-- Dropdown --}}
                <div class="relative">

                    <button id="options-btn"
                        class="flex h-11 items-center gap-2 rounded-2xl bg-[#f4f8ff] px-4 text-sm font-medium text-[#475569] transition hover:bg-[#e0f2fe]">

                        <i class="fa-solid fa-ellipsis"></i>

                        Opsi

                    </button>

                    <div id="options-menu"
                        class="absolute right-0 z-10 mt-3 hidden w-52 overflow-hidden rounded-3xl border border-[#dbeafe] bg-white p-2 shadow-[0_20px_50px_rgba(59,130,246,0.10)]">

                        <a href="{{ route('transaction.export.excel', request()->query()) }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-[#475569] transition hover:bg-[#f4f8ff]">

                            <i class="fa-solid fa-file-excel text-green-500"></i>

                            Export Excel

                        </a>

                        <a href="{{ route('transaction.export.pdf', request()->query()) }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-[#475569] transition hover:bg-[#f4f8ff]">

                            <i class="fa-solid fa-file-pdf text-red-500"></i>

                            Export PDF

                        </a>

                    </div>

                </div>

                <script>
                    document.addEventListener('click', function(e) {
                        const btn = document.getElementById('options-btn');
                        const menu = document.getElementById('options-menu');

                        if (btn.contains(e.target)) {
                            menu.classList.toggle('hidden');
                        } else {
                            menu.classList.add('hidden');
                        }
                    });
                </script>

            </div>

            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto lg:block">

                <table class="min-w-full">

                    <thead class="border-b border-[#e2e8f0] bg-[#f8fbff]">

                        <tr>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Tanggal
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Tipe
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Kategori
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Akun
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Deskripsi
                            </th>

                            <th
                                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Jumlah
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $t)
                            <tr class="border-t border-[#eff6ff] transition hover:bg-[#f8fbff]">

                                <td class="whitespace-nowrap px-6 py-5 text-sm font-medium text-[#0f172a]">
                                    {{ \Carbon\Carbon::parse($t->date)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-5">

                                    @if ($t->type === 'income')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-600">

                                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i>

                                            Pemasukan

                                        </span>
                                    @elseif ($t->type === 'expense')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-500">

                                            <i class="fa-solid fa-arrow-trend-down text-[10px]"></i>

                                            Pengeluaran

                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600">

                                            <i class="fa-solid fa-right-left text-[10px]"></i>

                                            Transfer

                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-5 text-sm text-[#475569]">
                                    {{ $t->category->name ?? $t->custom_category_name }}
                                </td>

                                <td class="px-6 py-5 text-sm text-[#475569]">
                                    {{ $t->account->name }}
                                </td>

                                <td class="max-w-[260px] px-6 py-5 text-sm text-[#64748b]">
                                    {{ $t->description ?: '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-right text-sm font-semibold">

                                    @if ($t->type === 'income')
                                        <span class="text-green-600">
                                            +Rp {{ number_format($t->amount, 0, ',', '.') }}
                                        </span>
                                    @elseif ($t->type === 'expense')
                                        <span class="text-red-500">
                                            -Rp {{ number_format($t->amount, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-blue-600">
                                            Rp {{ number_format($t->amount, 0, ',', '.') }}
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div
                                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f4f8ff] text-[#94a3b8]">

                                            <i class="fa-regular fa-folder-open text-xl"></i>

                                        </div>

                                        <h3 class="text-lg font-semibold text-[#0f172a]">
                                            Belum ada transaksi
                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-[#64748b]">
                                            Data transaksi akan muncul di sini sesuai periode yang dipilih.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Mobile --}}
            <div class="space-y-4 p-4 lg:hidden">

                @forelse ($transactions as $t)
                    <div class="rounded-[28px] border border-[#dbeafe] bg-[#fcfeff] p-5">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-sm font-semibold text-[#0f172a]">
                                    {{ $t->category->name ?? $t->custom_category_name }}
                                </p>

                                <p class="mt-1 text-xs text-[#94a3b8]">
                                    {{ \Carbon\Carbon::parse($t->date)->format('d M Y') }}
                                </p>

                            </div>

                            @if ($t->type === 'income')
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                    Income
                                </span>
                            @elseif ($t->type === 'expense')
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-500">
                                    Expense
                                </span>
                            @else
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                    Transfer
                                </span>
                            @endif

                        </div>

                        <div class="mt-5 flex items-center justify-between">

                            <div>

                                <p class="text-xs text-[#94a3b8]">
                                    Akun
                                </p>

                                <p class="mt-1 text-sm font-medium text-[#0f172a]">
                                    {{ $t->account->name }}
                                </p>

                            </div>

                            <div class="text-right text-lg font-semibold">

                                @if ($t->type === 'income')
                                    <span class="text-green-600">
                                        +Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </span>
                                @elseif ($t->type === 'expense')
                                    <span class="text-red-500">
                                        -Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-blue-600">
                                        Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </span>
                                @endif

                            </div>

                        </div>

                        @if ($t->description)
                            <div class="mt-4 rounded-2xl bg-[#f4f8ff] px-4 py-3 text-sm text-[#64748b]">
                                {{ $t->description }}
                            </div>
                        @endif

                    </div>

                @empty

                    <div class="rounded-[28px] border border-[#dbeafe] bg-white px-6 py-14 text-center">

                        <div
                            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f4f8ff] text-[#94a3b8]">

                            <i class="fa-regular fa-folder-open text-xl"></i>

                        </div>

                        <h3 class="text-lg font-semibold text-[#0f172a]">
                            Belum ada transaksi
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#64748b]">
                            Tidak ada transaksi pada periode ini.
                        </p>

                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="border-t border-[#e2e8f0] px-5 py-4">

                {{ $transactions->links() }}

            </div>

        </div>

    </div>
</x-main-layout>
