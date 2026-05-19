<!-- Pemasukan & Pengeluaran Terbaru -->
<div class="grid gap-6 lg:grid-cols-2">

    @foreach ([['title' => '10 Pemasukan Terbaru', 'data' => $latestIncome, 'color' => 'green', 'route' => 'reports.income', 'sign' => '+', 'icon' => 'fa-arrow-trend-up'], ['title' => '10 Pengeluaran Terbaru', 'data' => $latestExpense, 'color' => 'red', 'route' => 'reports.expense', 'sign' => '-', 'icon' => 'fa-arrow-trend-down']] as $section)
        <div
            class="overflow-hidden rounded-[30px] border border-[#e8eef9] bg-white/80 shadow-[0_10px_35px_rgba(15,23,42,0.04)] backdrop-blur-xl">

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-[#eef2ff] px-5 py-5 sm:px-6">

                <div class="flex items-center gap-3">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl 
                        {{ $section['color'] === 'green' ? 'bg-green-50 text-green-500' : 'bg-red-50 text-red-400' }}">

                        <i class="fa-solid {{ $section['icon'] }}"></i>

                    </div>

                    <div>

                        <h3 class="text-base font-semibold text-[#111827]">
                            {{ $section['title'] }}
                        </h3>

                        <p class="mt-1 text-xs text-[#94a3b8]">
                            Aktivitas transaksi terbaru
                        </p>

                    </div>

                </div>

                <a href="{{ route($section['route']) }}"
                    class="hidden sm:inline-flex items-center gap-2 rounded-2xl bg-[#f8fafc] px-4 py-2 text-xs font-medium text-[#64748b] transition hover:bg-[#eef2ff]">

                    Lihat Semua

                    <i class="fa-solid fa-arrow-right text-[10px]"></i>

                </a>

            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-[#fafcff]">

                        <tr>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Tanggal
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Kategori
                            </th>

                            <th
                                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                                Jumlah
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($section['data'] as $item)
                            <tr class="border-t border-[#f1f5f9] transition hover:bg-[#fafcff]">

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-[#475569]">

                                    {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div
                                            class="h-2.5 w-2.5 rounded-full 
                                            {{ $section['color'] === 'green' ? 'bg-green-400' : 'bg-red-400' }}">
                                        </div>

                                        <span class="text-sm font-medium text-[#334155]">

                                            {{ $item->category->name ?? $item->custom_category_name }}

                                        </span>

                                    </div>

                                </td>

                                <td
                                    class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold 
                                    {{ $section['color'] === 'green' ? 'text-green-600' : 'text-red-500' }}">

                                    {{ $section['sign'] }}Rp
                                    {{ number_format($item->amount, 0, ',', '.') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="px-6 py-14 text-center">

                                    <div class="mx-auto flex max-w-xs flex-col items-center">

                                        <div
                                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#f8fafc] text-[#cbd5e1]">

                                            <i class="fa-regular fa-folder-open text-xl"></i>

                                        </div>

                                        <h3 class="text-base font-semibold text-[#111827]">
                                            Tidak ada data
                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-[#94a3b8]">
                                            Belum ada transaksi terbaru saat ini.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Mobile Cards -->
            <div class="space-y-3 p-4 md:hidden">

                @forelse($section['data'] as $item)
                    <div class="rounded-[24px] border border-[#eef2ff] bg-[#fcfdff] p-4">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <p class="text-sm font-semibold text-[#111827]">

                                    {{ $item->category->name ?? $item->custom_category_name }}

                                </p>

                                <p class="mt-1 text-xs text-[#94a3b8]">

                                    {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}

                                </p>

                            </div>

                            <div
                                class="text-sm font-semibold 
                                {{ $section['color'] === 'green' ? 'text-green-600' : 'text-red-500' }}">

                                {{ $section['sign'] }}Rp
                                {{ number_format($item->amount, 0, ',', '.') }}

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-[24px] border border-[#eef2ff] bg-white px-5 py-12 text-center">

                        <div
                            class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-3xl bg-[#f8fafc] text-[#cbd5e1]">

                            <i class="fa-regular fa-folder-open text-lg"></i>

                        </div>

                        <h3 class="text-base font-semibold text-[#111827]">
                            Tidak ada data
                        </h3>

                        <p class="mt-2 text-sm text-[#94a3b8]">
                            Belum ada transaksi terbaru.
                        </p>

                    </div>
                @endforelse

                <a href="{{ route($section['route']) }}"
                    class="flex items-center justify-center gap-2 rounded-2xl bg-[#f8fafc] px-4 py-3 text-sm font-medium text-[#64748b] transition hover:bg-[#eef2ff]">

                    Lihat Semua

                    <i class="fa-solid fa-arrow-right text-[11px]"></i>

                </a>

            </div>

        </div>
    @endforeach

</div>
