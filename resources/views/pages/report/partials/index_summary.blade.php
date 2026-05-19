{{-- ================= SUMMARY ================= --}}
<div class="grid gap-5 md:grid-cols-3">

    <div class="rounded-[28px] border border-[#dcfce7] bg-gradient-to-br from-[#f0fdf4] to-white p-5 shadow-sm">

        <p class="text-sm font-medium text-[#6b7280]">
            Pemasukan
        </p>

        <h2 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#16a34a] md:text-3xl">
            Rp {{ number_format($totalIncome, 0, ',', '.') }}
        </h2>

    </div>

    <div class="rounded-[28px] border border-[#fee2e2] bg-gradient-to-br from-[#fff5f5] to-white p-5 shadow-sm">

        <p class="text-sm font-medium text-[#6b7280]">
            Pengeluaran
        </p>

        <h2 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#ef4444] md:text-3xl">
            Rp {{ number_format($totalExpense, 0, ',', '.') }}
        </h2>

    </div>

    <div class="rounded-[28px] border border-[#dbeafe] bg-gradient-to-br from-[#eff6ff] to-white p-5 shadow-sm">

        <p class="text-sm font-medium text-[#6b7280]">
            Saldo Akhir
        </p>

        <h2 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#3b82f6] md:text-3xl">
            Rp {{ number_format($balance, 0, ',', '.') }}
        </h2>

    </div>

</div>
