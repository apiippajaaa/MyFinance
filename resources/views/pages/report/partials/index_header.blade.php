{{-- ================= HEADER ================= --}}
<div class="space-y-5">

    <div
        class="relative overflow-hidden rounded-[32px] border border-[#dbeafe] bg-gradient-to-br from-[#f8fbff] via-white to-[#f1f7ff] p-6 sm:p-8">

        {{-- Blur --}}
        <div class="absolute right-[-70px] top-[-70px] h-36 w-36 rounded-full bg-[#bfdbfe] opacity-40 blur-3xl">
        </div>

        <div class="absolute bottom-[-80px] left-[-80px] h-40 w-40 rounded-full bg-[#dbeafe] opacity-40 blur-3xl">
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

            <div class="max-w-2xl">

                <div
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#dbeafe] bg-white/80 px-4 py-2 text-xs font-semibold text-[#3b82f6]">

                    <span class="h-2 w-2 rounded-full bg-[#60a5fa]"></span>

                    Financial Report

                </div>

                <h1 class="text-[30px] font-semibold tracking-[-0.04em] text-[#0f172a] sm:text-[38px]">

                    Laporan Keuangan

                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-[#64748b]">

                    Pantau arus kas, pemasukan, dan pengeluaran
                    dengan tampilan yang lebih clean, ringan, dan nyaman.

                </p>

            </div>

        </div>

    </div>

    {{-- Filter --}}
    <form method="GET"
        class="grid gap-4 rounded-[28px] border border-[#e2e8f0] bg-white/90 p-4 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl lg:grid-cols-5">

        {{-- Account --}}
        <div class="lg:col-span-2">
            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                Akun
            </label>

            <select name="account_id"
                class="h-12 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-transparent transition focus:bg-white focus:ring-[#bfdbfe]">

                <option value="">Semua Akun</option>

                @foreach ($accounts as $acc)
                    <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>
                        {{ $acc->name }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Start Date --}}
        <div>
            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                Dari
            </label>

            <input type="date" name="start_date" value="{{ $startDate }}"
                class="h-12 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-transparent transition focus:bg-white focus:ring-[#bfdbfe]">
        </div>

        {{-- End Date --}}
        <div>
            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#94a3b8]">
                Sampai
            </label>

            <input type="date" name="end_date" value="{{ $endDate }}"
                class="h-12 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-transparent transition focus:bg-white focus:ring-[#bfdbfe]">
        </div>

        {{-- Actions --}}
        <div class="flex gap-3 lg:items-end">

            <button type="submit"
                class="flex h-12 flex-1 items-center justify-center gap-2 rounded-2xl bg-[#3b82f6] px-5 text-sm font-semibold text-white transition hover:bg-[#2563eb]">

                <i class="fa-solid fa-filter text-xs"></i>

                Terapkan

            </button>

            <a href="{{ route('reports.index') }}"
                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#3b82f6] transition hover:bg-[#dbeafe]">

                <i class="fa-solid fa-rotate-left text-sm"></i>

            </a>

        </div>

    </form>

</div>
