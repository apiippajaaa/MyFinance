{{-- ================= PIE CHART ================= --}}
<div
    class="overflow-hidden rounded-[32px] border border-[#dbeafe] bg-white/90 p-5 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur-xl sm:p-6">

    <div class="mb-6 flex items-center justify-between gap-4">

        <div>

            <h3 class="text-lg font-semibold text-[#0f172a]">
                Pengeluaran per Kategori
            </h3>

            <p class="mt-1 text-sm text-[#64748b]">
                Distribusi pengeluaran berdasarkan kategori transaksi.
            </p>

        </div>

        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#3b82f6]">

            <i class="fa-solid fa-chart-pie"></i>

        </div>

    </div>

    @if (!empty($categoryReport) && $categoryReport->count() > 0)
        <div class="flex items-center justify-center h-[350px]">
            <canvas id="categoryChart" class="w-full h-full"></canvas>
        </div>
    @else
        <div class="flex h-[350px] flex-col items-center justify-center text-center">

            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-[#eff6ff] text-[#93c5fd]">

                <i class="fa-solid fa-chart-pie text-xl"></i>

            </div>

            <h3 class="text-lg font-semibold text-[#0f172a]">
                Belum ada data kategori
            </h3>

            <p class="mt-2 max-w-sm text-sm leading-6 text-[#64748b]">
                Data pengeluaran kategori akan tampil di sini.
            </p>

        </div>
    @endif

</div>
