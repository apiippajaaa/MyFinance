<x-main-layout :title="'Dashboard'">

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <!-- Total Balance -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-wallet text-blue-600 text-lg"></i>
                </div>

                <div class="min-w-0">
                    <h3 class="text-sm font-medium text-slate-500">
                        Total Saldo
                    </h3>
                    <p class="text-xl md:text-2xl font-semibold text-slate-900 mt-1 truncate">
                        Rp {{ number_format($total_balance, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Income -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-arrow-trend-up text-green-600 text-lg"></i>
                </div>

                <div class="min-w-0">
                    <h3 class="text-sm font-medium text-slate-500">
                        Total Pemasukan Bulan Ini
                    </h3>
                    <p class="text-xl md:text-2xl font-semibold text-slate-900 mt-1 truncate">
                        Rp {{ number_format($income_this_month, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Expense -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-arrow-trend-down text-red-600 text-lg"></i>
                </div>

                <div class="min-w-0">
                    <h3 class="text-sm font-medium text-slate-500">
                        Total Pengeluaran Bulan Ini
                    </h3>
                    <p class="text-xl md:text-2xl font-semibold text-slate-900 mt-1 truncate">
                        Rp {{ number_format($expense_this_month, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 md:p-6 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base md:text-lg font-semibold text-slate-900 flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-chart-column text-blue-600"></i>
                </div>
                Grafik Keuangan 6 Bulan Terakhir
            </h2>
        </div>

        <div class="overflow-x-auto">
            <div class="min-w-[800px]">
                <canvas id="financeChart" class="w-[800px] h-[320px]"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 md:p-6 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base md:text-lg font-semibold text-slate-900 flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-receipt text-blue-600"></i>
                </div>
                Transaksi Terbaru
            </h2>

            <a href="/transactions" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-500">
                        <th class="py-3 px-3 font-medium">Tanggal</th>
                        <th class="py-3 px-3 font-medium">Deskripsi</th>
                        <th class="py-3 px-3 font-medium">Akun</th>
                        <th class="py-3 px-3 font-medium">Kategori</th>
                        <th class="py-3 px-3 text-right font-medium">Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recent_transactions as $trx)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-3 px-3 whitespace-nowrap">
                                {{ $trx->date->format('d M Y') }}
                            </td>

                            <td class="py-3 px-3">
                                {{ $trx->description }}
                            </td>

                            <td class="py-3 px-3">
                                {{ $trx->account->name }}
                            </td>

                            <td class="py-3 px-3">
                                {{ $trx->category?->name ?? ($trx->custom_category_name ?? '-') }}
                            </td>

                            <td
                                class="py-3 px-3 text-right font-semibold whitespace-nowrap
                                {{ $trx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $trx->type === 'income' ? '+' : '-' }}Rp
                                {{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chart_labels),
                datasets: [{
                        label: 'Pemasukan',
                        data: @json($chart_income),
                        backgroundColor: 'rgba(34, 197, 94, 0.75)',
                        borderColor: '#16a34a',
                        borderWidth: 1,
                        borderRadius: 8,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chart_expense),
                        backgroundColor: 'rgba(239, 68, 68, 0.75)',
                        borderColor: '#dc2626',
                        borderWidth: 1,
                        borderRadius: 8,
                    }
                ]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 16,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed.y;
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: false,
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12
                            },
                            callback: (value) => 'Rp ' + value.toLocaleString()
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    }
                }
            }
        });
    </script>

</x-main-layout>
