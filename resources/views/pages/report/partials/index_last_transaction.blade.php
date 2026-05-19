{{-- ================= LAST TRANSACTIONS ================= --}}
<div
    class="overflow-hidden rounded-[32px] border border-[#dbeafe] bg-white/90 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur-xl">

    <div class="flex items-center justify-between border-b border-[#eef2ff] px-5 py-5">

        <div>

            <h3 class="text-lg font-semibold text-[#0f172a]">
                10 Transaksi Terakhir
            </h3>

            <p class="mt-1 text-sm text-[#64748b]">
                Aktivitas transaksi terbaru.
            </p>

        </div>

        <a href="{{ route('reports.transactions') }}"
            class="inline-flex items-center gap-2 rounded-2xl bg-[#eff6ff] px-4 py-2 text-sm font-medium text-[#3b82f6] transition hover:bg-[#dbeafe]">

            Lihat Semua

            <i class="fa-solid fa-arrow-right text-xs"></i>

        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-[#f8fbff]">

                <tr>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                        Tanggal
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                        Kategori
                    </th>

                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                        Jumlah
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($latestTransactions as $item)
                    <tr class="border-t border-[#eef2ff] transition hover:bg-[#f8fbff]">

                        <td class="whitespace-nowrap px-6 py-5 text-sm text-[#475569]">
                            {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}
                        </td>

                        <td class="px-6 py-5 text-sm text-[#0f172a]">
                            {{ $item->category->name ?? $item->custom_category_name }}
                        </td>

                        <td
                            class="whitespace-nowrap px-6 py-5 text-right text-sm font-semibold {{ $item->type == 'income' ? 'text-green-600' : 'text-red-500' }}">

                            {{ $item->type == 'income' ? '+' : '-' }}Rp
                            {{ number_format($item->amount, 0, ',', '.') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="px-6 py-16 text-center">

                            <div class="flex flex-col items-center">

                                <div
                                    class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#eff6ff] text-[#93c5fd]">

                                    <i class="fa-regular fa-folder-open text-xl"></i>

                                </div>

                                <h3 class="text-lg font-semibold text-[#0f172a]">
                                    Belum ada transaksi
                                </h3>

                            </div>

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>
