<x-main-layout>

    <div class="mx-auto max-w-5xl space-y-6">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-[30px] font-semibold tracking-[-0.03em] text-slate-900">
                    Tambah Transaksi
                </h1>

                <p class="mt-2 text-sm leading-7 text-slate-500">
                    Catat pemasukan, pengeluaran, maupun transfer.
                </p>

            </div>

            <a href="{{ route('transactions.index') }}"
                class="inline-flex items-center gap-2 self-start text-sm font-medium text-slate-500 transition hover:text-slate-900">

                <i class="fa-solid fa-arrow-left text-xs"></i>

                Kembali

            </a>

        </div>

        <!-- Form -->
        <form action="{{ route('transactions.store') }}" method="POST"
            class="overflow-hidden rounded-[32px] border border-[#e9eefb] bg-white shadow-[0_10px_40px_rgba(15,23,42,0.04)]">

            @csrf

            <!-- Content -->
            <div class="space-y-8 p-5 sm:p-7">


                <!-- Grid -->
                <div class="grid gap-5 md:grid-cols-2">

                    <!-- Date -->
                    <div>

                        <label class="mb-2 block text-sm font-medium text-slate-600">
                            Tanggal
                        </label>

                        <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                    </div>

                    <!-- Account -->
                    <div>

                        <div class="mb-2 flex items-center justify-between">

                            <label class="text-sm font-medium text-slate-600">
                                Akun
                            </label>

                            <a href="{{ route('accounts.index') }}"
                                class="text-sm font-medium text-blue-600 transition hover:text-blue-700">

                                Buat Baru

                            </a>

                        </div>

                        <select name="account_id"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            <option value="">
                                -- Pilih Akun --
                            </option>

                            @foreach ($accounts as $acc)
                                <option value="{{ $acc->id }}" @selected(old('account_id') == $acc->id)>

                                    {{ $acc->name }}
                                    (Rp {{ number_format($acc->balance, 0, ',', '.') }})
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <!-- Type -->
                    <div>

                        <label class="mb-2 block text-sm font-medium text-slate-600">
                            Jenis Transaksi
                        </label>

                        <select id="type" name="type"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            <option value="income" @selected(old('type') == 'income')>
                                Pemasukan
                            </option>

                            <option value="expense" @selected(old('type') == 'expense')>
                                Pengeluaran
                            </option>

                            <option value="transfer" @selected(old('type') == 'transfer')>
                                Transfer
                            </option>

                        </select>

                    </div>

                    <!-- Related Account -->
                    <div id="related-account" class="{{ old('type') == 'transfer' ? '' : 'hidden' }}">

                        <label class="mb-2 block text-sm font-medium text-slate-600">
                            Akun Tujuan
                        </label>

                        <select name="related_account_id"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            <option value="">
                                -- Pilih Akun Tujuan --
                            </option>

                            @foreach ($accounts as $acc)
                                <option value="{{ $acc->id }}" @selected(old('related_account_id') == $acc->id)>

                                    {{ $acc->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    <!-- Category -->
                    <div id="category-wrapper" class="{{ old('type') == 'transfer' ? 'hidden' : '' }}">

                        <div class="mb-2 flex items-center justify-between">

                            <label class="text-sm font-medium text-slate-600">
                                Kategori
                            </label>

                            <a href="{{ route('categories.index') }}"
                                class="text-sm font-medium text-blue-600 transition hover:text-blue-700">

                                Buat Baru

                            </a>

                        </div>

                        <select id="category_id" name="category_id"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" data-type="{{ $cat->type }}"
                                    @selected(old('category_id') == $cat->id)>

                                    {{ $cat->name }}

                                </option>
                            @endforeach

                            <option value="other">
                                Lainnya...
                            </option>

                        </select>

                    </div>

                </div>

                <!-- Custom Category -->
                <div id="custom-category-wrapper" class="{{ old('category_id') == 'other' ? '' : 'hidden' }}">

                    <label class="mb-2 block text-sm font-medium text-slate-600">
                        Nama Kategori Lainnya
                    </label>

                    <input type="text" name="custom_category_name" id="custom_category_name"
                        value="{{ old('custom_category_name') }}" placeholder="Contoh: Bonus freelance"
                        class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                </div>

                <!-- Amount -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-600">
                        Jumlah (Rp)
                    </label>

                    <input type="number" name="amount" value="{{ old('amount') }}"
                        placeholder="Masukkan nominal transaksi"
                        class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                </div>

                <!-- Description -->
                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-600">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="5" placeholder="Tambahkan catatan transaksi..."
                        class="w-full rounded-3xl border-0 bg-[#f8fafc] px-4 py-4 text-sm text-slate-900 ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe] resize-none">{{ old('description') }}</textarea>

                </div>

            </div>

            <!-- Footer -->
            <div
                class="flex flex-col-reverse gap-3 border-t border-[#eef2ff] px-5 py-5 sm:flex-row sm:justify-end sm:px-7">

                <a href="{{ route('transactions.index') }}"
                    class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#f8fafc] px-5 text-sm font-medium text-slate-600 ring-1 ring-[#e2e8f0] transition hover:bg-slate-100">

                    Batal

                </a>

                <button type="submit"
                    class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-blue-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                    <i class="fa-solid fa-floppy-disk text-xs"></i>

                    Simpan Transaksi

                </button>

            </div>

            <input type="hidden" name="transfer_category" id="transfer_category" value="">

        </form>

    </div>

</x-main-layout>
