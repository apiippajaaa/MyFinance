<x-main-layout title="Laporan Keuangan">

    <div class="space-y-6">

        <!-- Hero -->
        <div class="relative overflow-hidden rounded-[32px] border border-[#ece9ff] bg-[#fcfbff] p-6 sm:p-8">

            <!-- Blur -->
            <div class="absolute right-[-80px] top-[-80px] h-40 w-40 rounded-full bg-[#ede9fe] opacity-60 blur-3xl">
            </div>

            <div class="absolute bottom-[-90px] left-[-90px] h-44 w-44 rounded-full bg-[#e0f2fe] opacity-50 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    <p class="mb-2 text-sm font-medium text-[#8b95a7]">

                        Financial Overview

                    </p>

                    <h1 class="text-[30px] font-semibold tracking-[-0.04em] text-[#1f2937] sm:text-[38px]">

                        Laporan Keuangan

                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#6b7280]">

                        Pantau pemasukan, pengeluaran, dan aktivitas keuangan
                        dengan tampilan yang lebih ringan dan mudah dipahami.

                    </p>

                </div>

            </div>

        </div>

        <!-- Summary -->
        @include('pages.report.partials.index_summary')

        <!-- Daily Chart -->
        <div
            class="rounded-[32px] border border-[#eef2ff] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl sm:p-6">

            @include('pages.report.partials.index_daily_chart')

        </div>

        <!-- Bottom Grid -->
        <div class="grid gap-6 lg:grid-cols-2">

            <div
                class="rounded-[32px] border border-[#eef2ff] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl sm:p-6">

                @include('pages.report.partials.index_category_chart')

            </div>

            <div
                class="rounded-[32px] border border-[#eef2ff] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl sm:p-6">

                @include('pages.report.partials.index_last_transaction')

            </div>

        </div>

        <!-- Last Income Expense -->
        <div
            class="rounded-[32px] border border-[#eef2ff] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl sm:p-6">

            @include('pages.report.partials.index_last_income_expense')

        </div>

    </div>

    @vite(['resources/js/chart.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');

        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyTrends->pluck('day')) !!},
                datasets: [{
                        label: 'Pemasukan',
                        data: {!! json_encode($dailyTrends->pluck('income')) !!},
                        backgroundColor: '#86efac',
                        borderRadius: 14,
                        borderSkipped: false
                    },
                    {
                        label: 'Pengeluaran',
                        data: {!! json_encode($dailyTrends->pluck('expense')) !!},
                        backgroundColor: '#f9a8d4',
                        borderRadius: 14,
                        borderSkipped: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            color: '#6b7280'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6'
                        },
                        ticks: {
                            color: '#9ca3af',
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    }
                }
            }
        });

        const categoryCtx = document.getElementById('categoryChart').getContext('2d');

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryReport->pluck('category.name')) !!},
                datasets: [{
                    data: {!! json_encode($categoryReport->pluck('total')) !!},
                    borderWidth: 0,
                    backgroundColor: [
                        '#c4b5fd',
                        '#93c5fd',
                        '#f9a8d4',
                        '#86efac',
                        '#fde68a',
                        '#fdba74'
                    ]
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            color: '#6b7280'
                        }
                    }
                }
            }
        });
    </script>

</x-main-layout>
