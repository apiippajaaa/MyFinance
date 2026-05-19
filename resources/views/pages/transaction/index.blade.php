<x-main-layout title="Daftar Transaksi">

    <div class="space-y-6">

        <!-- Hero -->
        <div
            class="relative overflow-hidden rounded-[34px] border border-[#ebe7ff] bg-gradient-to-br from-[#faf7ff] via-[#fffefe] to-[#eef6ff] p-6 sm:p-8">

            <!-- Blur -->


            <div
                class="flex flex-col gap-5 rounded-[32px] border border-white/60 bg-gradient-to-br  lg:flex-row lg:items-center lg:justify-between">

                <div>


                    <h1 class="text-[32px] font-semibold tracking-[-0.04em] text-[#111827]">

                        Daftar Transaksi

                    </h1>

                    <p class="mt-2 max-w-lg text-sm leading-6 text-gray-500">

                        Kelola pemasukan, pengeluaran, dan transfer
                        dengan pengalaman yang lebih clean dan fokus.

                    </p>

                </div>

                <a href="{{ route('transactions.create') }}"
                    class="inline-flex h-14 items-center justify-center gap-3 rounded-2xl bg-[#9277f2] px-6 text-sm font-semibold text-white transition  hover:bg-[#a78bfa]">

                    <i class="fa-solid fa-plus text-xs"></i>

                    Tambah Transaksi

                </a>

            </div>

        </div>

        <!-- Filter -->
        <form method="GET"
            class="rounded-[30px] border border-[#ede9fe] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.03)] backdrop-blur-xl">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

                <!-- Account -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#6b7280]">

                        Akun

                    </label>

                    <select name="account_id"
                        class="h-14 w-full rounded-2xl border-0 bg-[#f8f7ff] px-4 text-sm text-[#111827] ring-1 ring-transparent transition focus:bg-white focus:ring-[#c4b5fd]">

                        <option value="">
                            Semua Akun
                        </option>

                        @foreach ($accounts as $acc)
                            <option value="{{ $acc->id }}"
                                {{ request('account_id') == $acc->id ? 'selected' : '' }}>

                                {{ $acc->name }}

                            </option>
                        @endforeach

                    </select>

                </div>

                <!-- Type -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#6b7280]">

                        Tipe

                    </label>

                    <select name="type"
                        class="h-14 w-full rounded-2xl border-0 bg-[#f8f7ff] px-4 text-sm text-[#111827] ring-1 ring-transparent transition focus:bg-white focus:ring-[#c4b5fd]">

                        <option value="">
                            Semua
                        </option>

                        <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>

                            Pemasukan

                        </option>

                        <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>

                            Pengeluaran

                        </option>

                        <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>

                            Transfer

                        </option>

                    </select>

                </div>

                <!-- Start -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#6b7280]">

                        Dari

                    </label>

                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="h-14 w-full rounded-2xl border-0 bg-[#f8f7ff] px-4 text-sm text-[#111827] ring-1 ring-transparent transition focus:bg-white focus:ring-[#c4b5fd]">

                </div>

                <!-- End -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-[#6b7280]">

                        Sampai

                    </label>

                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="h-14 w-full rounded-2xl border-0 bg-[#f8f7ff] px-4 text-sm text-[#111827] ring-1 ring-transparent transition focus:bg-white focus:ring-[#c4b5fd]">

                </div>

                <!-- Button -->
                <div class="flex items-end">

                    <button type="submit"
                        class="flex h-14 w-full items-center justify-center gap-2 rounded-2xl bg-[#ede9fe] text-sm font-semibold text-[#6d5ef3] transition hover:bg-[#ddd6fe]">

                        <i class="fa-solid fa-sliders text-xs"></i>

                        Terapkan

                    </button>

                </div>

            </div>

        </form>

        <!-- Content -->
        <div
            class="overflow-hidden rounded-[30px] border border-[#ede9fe] bg-white/80 shadow-[0_10px_30px_rgba(15,23,42,0.03)] backdrop-blur-xl">

            <!-- Desktop -->
            <div class="hidden overflow-x-auto xl:block">

                <table class="min-w-full">

                    <thead class="border-b border-[#f1efff] bg-[#faf9ff]">

                        <tr>

                            <th
                                class="px-6 py-5 text-left text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Tanggal
                            </th>

                            <th
                                class="px-6 py-5 text-left text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Akun
                            </th>

                            <th
                                class="px-6 py-5 text-left text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Kategori
                            </th>

                            <th
                                class="px-6 py-5 text-left text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Tipe
                            </th>

                            <th
                                class="px-6 py-5 text-right text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Jumlah
                            </th>

                            <th
                                class="px-6 py-5 text-center text-xs font-semibold uppercase tracking-wider text-[#9ca3af]">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $trx)
                            <tr class="border-t border-[#f5f3ff] transition hover:bg-[#fcfbff]">

                                <td class="whitespace-nowrap px-6 py-5 text-sm font-medium text-[#1f2937]">

                                    {{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}

                                </td>

                                <td class="px-6 py-5 text-sm text-[#6b7280]">

                                    {{ $trx->account->name ?? '-' }}

                                </td>

                                <td class="px-6 py-5 text-sm text-[#6b7280]">

                                    {{ $trx->category->name ?? ($trx->custom_category_name ?? '-') }}

                                </td>

                                <td class="px-6 py-5">

                                    @if ($trx->type === 'income')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-[#ecfdf5] px-3 py-1.5 text-xs font-semibold text-[#059669]">

                                            <i class="fa-solid fa-arrow-trend-up text-[10px]"></i>

                                            Pemasukan

                                        </span>
                                    @elseif ($trx->type === 'expense')
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-[#fef2f2] px-3 py-1.5 text-xs font-semibold text-[#ef4444]">

                                            <i class="fa-solid fa-arrow-trend-down text-[10px]"></i>

                                            Pengeluaran

                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-[#eef2ff] px-3 py-1.5 text-xs font-semibold text-[#6366f1]">

                                            <i class="fa-solid fa-right-left text-[10px]"></i>

                                            Transfer

                                        </span>
                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-right text-sm font-semibold">

                                    @if ($trx->type === 'income')
                                        <span class="text-[#059669]">

                                            + Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                        </span>
                                    @elseif ($trx->type === 'expense')
                                        <span class="text-[#ef4444]">

                                            - Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                        </span>
                                    @else
                                        <span class="text-[#6366f1]">

                                            Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-5">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('transactions.edit', $trx) }}"
                                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#f5f3ff] text-[#7c6ee6] transition hover:bg-[#ede9fe]">

                                            <i class="fa-solid fa-pen text-xs"></i>

                                        </a>

                                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                                            onsubmit="return confirm('Hapus transaksi ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#fff1f2] text-[#ef4444] transition hover:bg-[#ffe4e6]">

                                                <i class="fa-solid fa-trash text-xs"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-20 text-center">

                                    <div class="mx-auto max-w-sm">

                                        <div
                                            class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-[24px] bg-[#f5f3ff] text-[#8b7cf6]">

                                            <i class="fa-regular fa-folder-open text-xl"></i>

                                        </div>

                                        <h3 class="text-lg font-semibold text-[#111827]">

                                            Belum ada transaksi

                                        </h3>

                                        <p class="mt-2 text-sm leading-6 text-[#6b7280]">

                                            Semua aktivitas transaksi
                                            akan muncul di halaman ini.

                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Mobile -->
            <div class="space-y-4 p-4 xl:hidden">

                @forelse ($transactions as $trx)
                    <div class="rounded-[28px] border border-[#f1efff] bg-gradient-to-br from-white to-[#faf8ff] p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <p class="text-sm font-semibold text-[#111827]">

                                    {{ $trx->category->name ?? ($trx->custom_category_name ?? '-') }}

                                </p>

                                <p class="mt-1 text-xs text-[#9ca3af]">

                                    {{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}

                                </p>

                            </div>

                            @if ($trx->type === 'income')
                                <span class="rounded-full bg-[#ecfdf5] px-3 py-1 text-xs font-semibold text-[#059669]">

                                    Income

                                </span>
                            @elseif ($trx->type === 'expense')
                                <span class="rounded-full bg-[#fef2f2] px-3 py-1 text-xs font-semibold text-[#ef4444]">

                                    Expense

                                </span>
                            @else
                                <span class="rounded-full bg-[#eef2ff] px-3 py-1 text-xs font-semibold text-[#6366f1]">

                                    Transfer

                                </span>
                            @endif

                        </div>

                        <div class="mt-5 flex items-end justify-between gap-4">

                            <div>

                                <p class="text-xs text-[#9ca3af]">

                                    Akun

                                </p>

                                <p class="mt-1 text-sm font-medium text-[#111827]">

                                    {{ $trx->account->name ?? '-' }}

                                </p>

                            </div>

                            <div class="text-right text-lg font-semibold">

                                @if ($trx->type === 'income')
                                    <span class="text-[#059669]">

                                        + Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                    </span>
                                @elseif ($trx->type === 'expense')
                                    <span class="text-[#ef4444]">

                                        - Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                    </span>
                                @else
                                    <span class="text-[#6366f1]">

                                        Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                    </span>
                                @endif

                            </div>

                        </div>

                        <div class="mt-5 flex items-center gap-2">

                            <a href="{{ route('transactions.edit', $trx) }}"
                                class="flex flex-1 items-center justify-center rounded-2xl bg-[#f5f3ff] px-4 py-3 text-sm font-medium text-[#6d5ef3]">

                                Edit

                            </a>

                            <form action="{{ route('transactions.destroy', $trx) }}" method="POST" class="flex-1"
                                onsubmit="return confirm('Hapus transaksi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="w-full rounded-2xl bg-[#fff1f2] px-4 py-3 text-sm font-medium text-[#ef4444]">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <div class="rounded-[30px] border border-[#f1efff] bg-white px-6 py-16 text-center">

                        <div
                            class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-[24px] bg-[#f5f3ff] text-[#8b7cf6]">

                            <i class="fa-regular fa-folder-open text-xl"></i>

                        </div>

                        <h3 class="text-lg font-semibold text-[#111827]">

                            Belum ada transaksi

                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#6b7280]">

                            Data transaksi akan tampil di sini.

                        </p>

                    </div>
                @endforelse

            </div>

        </div>

        <!-- Pagination -->
        <div class="pt-1">

            {{ $transactions->links() }}

        </div>

    </div>

</x-main-layout>
