<x-main-layout>

    <div class="mx-auto max-w-5xl space-y-6">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-[30px] font-semibold tracking-[-0.03em] text-slate-900">
                    Edit Transaksi
                </h1>

                <p class="mt-2 text-sm leading-7 text-slate-500">
                    Edit pemasukan, pengeluaran, maupun transfer.
                </p>

            </div>

            <a href="{{ route('transactions.index') }}"
                class="inline-flex items-center gap-2 self-start text-sm font-medium text-slate-500 transition hover:text-slate-900">

                <i class="fa-solid fa-arrow-left text-xs"></i>

                Kembali

            </a>

        </div>

        <!-- Form -->
        <div
            class="overflow-hidden rounded-[32px] border border-[#e9eefb] bg-white/80 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur-xl">

            <form action="{{ route('transactions.update', $transaction) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-8 p-5 sm:p-7">

                    <!-- Grid -->
                    <div class="grid gap-5 md:grid-cols-2">

                        <!-- Type -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-[#475569]">
                                Jenis Transaksi
                            </label>

                            <select id="type" name="type"
                                class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                                <option value="income"
                                    {{ old('type', $transaction->type) === 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>

                                <option value="expense"
                                    {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>

                                <option value="transfer"
                                    {{ old('type', $transaction->type) === 'transfer' ? 'selected' : '' }}>
                                    Transfer
                                </option>

                            </select>

                            @error('type')
                                <p class="mt-2 text-sm text-rose-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- Main Account -->
                        <div>

                            <div class="mb-2 flex items-center justify-between">

                                <label class="text-sm font-medium text-[#475569]">
                                    Akun Utama
                                </label>

                                <a href="{{ route('accounts.index') }}"
                                    class="text-sm font-medium text-[#3b82f6] hover:text-[#2563eb]">

                                    Buat Baru

                                </a>

                            </div>

                            <select name="account_id"
                                class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}"
                                        {{ old('account_id', $transaction->account_id) == $acc->id ? 'selected' : '' }}>

                                        {{ $acc->name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('account_id')
                                <p class="mt-2 text-sm text-rose-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- Related Account -->
                        <div id="related_account_wrapper"
                            class="{{ old('type', $transaction->type) === 'transfer' ? '' : 'hidden' }}">

                            <div class="mb-2 flex items-center justify-between">

                                <label class="text-sm font-medium text-[#475569]">
                                    Akun Tujuan
                                </label>

                                <a href="{{ route('accounts.index') }}"
                                    class="text-sm font-medium text-[#3b82f6] hover:text-[#2563eb]">

                                    Buat Baru

                                </a>

                            </div>

                            <select name="related_account_id"
                                class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                                <option value="">
                                    -- Pilih Akun Tujuan --
                                </option>

                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}"
                                        {{ old('related_account_id', $transaction->related_account_id) == $acc->id ? 'selected' : '' }}>

                                        {{ $acc->name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('related_account_id')
                                <p class="mt-2 text-sm text-rose-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- Date -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-[#475569]">
                                Tanggal
                            </label>

                            <input type="date" name="date"
                                value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                                class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            @error('date')
                                <p class="mt-2 text-sm text-rose-500">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                    <!-- Category -->
                    <div>

                        <div class="mb-2 flex items-center justify-between">

                            <label class="text-sm font-medium text-[#475569]">
                                Kategori
                            </label>

                            <a href="{{ route('categories.index') }}"
                                class="text-sm font-medium text-[#3b82f6] hover:text-[#2563eb]">

                                Buat Baru

                            </a>

                        </div>

                        <select id="category_id" name="category_id"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $transaction->category_id) == $cat->id ? 'selected' : '' }}>

                                    {{ $cat->name }}

                                </option>
                            @endforeach

                            <option value="other"
                                {{ old('category_id') == 'other' || (!old('category_id') && $transaction->category_id === null && $transaction->custom_category_name) ? 'selected' : '' }}>

                                Lainnya...

                            </option>

                        </select>

                        @error('category_id')
                            <p class="mt-2 text-sm text-rose-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Custom Category -->
                    <div id="custom_category_wrapper"
                        class="{{ old('category_id') == 'other' || (!old('category_id') && $transaction->category_id === null && $transaction->custom_category_name) ? '' : 'hidden' }}">

                        <label class="mb-2 block text-sm font-medium text-[#475569]">
                            Kategori Baru
                        </label>

                        <input type="text" name="custom_category"
                            value="{{ old('custom_category', $transaction->custom_category_name) }}"
                            placeholder="Contoh: Bonus freelance"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                        @error('custom_category')
                            <p class="mt-2 text-sm text-rose-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Amount -->
                    <div>

                        <label class="mb-2 block text-sm font-medium text-[#475569]">
                            Nominal (Rp)
                        </label>

                        <input type="number" name="amount" value="{{ old('amount', (int) $transaction->amount) }}"
                            placeholder="Masukkan nominal transaksi"
                            class="h-13 w-full rounded-2xl border-0 bg-[#f8fafc] px-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">

                        @error('amount')
                            <p class="mt-2 text-sm text-rose-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Description -->
                    <div>

                        <label class="mb-2 block text-sm font-medium text-[#475569]">
                            Deskripsi
                        </label>

                        <textarea name="description" rows="5" placeholder="Tambahkan catatan transaksi..."
                            class="w-full resize-none rounded-3xl border-0 bg-[#f8fafc] px-4 py-4 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-[#bfdbfe]">{{ old('description', $transaction->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-rose-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

                <!-- Footer -->
                <div
                    class="flex flex-col-reverse gap-3 border-t border-[#eef2ff] px-5 py-5 sm:flex-row sm:justify-end sm:px-7">

                    <a href="{{ route('transactions.index') }}"
                        class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#f8fafc] px-5 text-sm font-medium text-[#475569] ring-1 ring-[#e2e8f0] transition hover:bg-[#f1f5f9]">

                        Batal

                    </a>

                    <button type="submit"
                        class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-[#2563eb] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8]">

                        <i class="fa-solid fa-floppy-disk text-xs"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Script -->
    <script>
        const typeSelect = document.getElementById('type');
        const relatedAccountWrapper = document.getElementById('related_account_wrapper');
        const categorySelect = document.getElementById('category_id');
        const customCategoryWrapper = document.getElementById('custom_category_wrapper');

        typeSelect.addEventListener('change', () => {
            relatedAccountWrapper.classList.toggle(
                'hidden',
                typeSelect.value !== 'transfer'
            );
        });

        categorySelect.addEventListener('change', () => {
            customCategoryWrapper.classList.toggle(
                'hidden',
                categorySelect.value !== 'other'
            );
        });
    </script>

</x-main-layout>
