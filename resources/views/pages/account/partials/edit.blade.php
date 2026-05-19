{{-- EDIT ACCOUNT --}}
<x-main-layout title="Edit Akun">

    <div class="mx-auto max-w-3xl">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <p class="text-sm font-medium tracking-wide text-[#94a3b8]">
                    ACCOUNT
                </p>

                <h1 class="mt-2 text-[32px] font-semibold tracking-[-0.04em] text-[#0f172a] sm:text-[38px]">
                    Edit Akun
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-[#64748b]">
                    Perbarui informasi akun keuangan dengan tampilan yang lebih ringan dan nyaman digunakan.
                </p>

            </div>

            <a href="{{ route('accounts.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#3b82f6] transition hover:text-[#2563eb]">

                <i class="fa-solid fa-arrow-left text-xs"></i>

                Kembali

            </a>

        </div>

        <!-- Form -->
        <form action="{{ route('accounts.update', $account->id) }}" method="POST" class="mt-10 space-y-8">

            @csrf
            @method('PUT')

            <!-- Name -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Nama Akun
                </label>

                <div class="relative">

                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-5 text-[#94a3b8]">

                        <i class="fa-solid fa-wallet text-sm"></i>

                    </div>

                    <input type="text" name="name" value="{{ old('name', $account->name) }}"
                        placeholder="Contoh: BCA, Dana, Dompet"
                        class="h-14 w-full rounded-2xl border-0 bg-[#f8fafc] pl-12 pr-5 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition placeholder:text-[#94a3b8] focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                        required>

                </div>

            </div>

            <!-- Type -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Jenis Akun
                </label>

                <div class="relative">

                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-5 text-[#94a3b8]">

                        <i class="fa-solid fa-building-columns text-sm"></i>

                    </div>

                    <select name="type"
                        class="h-14 w-full appearance-none rounded-2xl border-0 bg-[#f8fafc] pl-12 pr-12 text-sm text-[#0f172a] ring-1 ring-[#e2e8f0] transition focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]"
                        required>

                        <option value="cash" {{ $account->type == 'cash' ? 'selected' : '' }}>
                            Kas
                        </option>

                        <option value="bank" {{ $account->type == 'bank' ? 'selected' : '' }}>
                            Bank
                        </option>

                        <option value="ewallet" {{ $account->type == 'ewallet' ? 'selected' : '' }}>
                            E-Wallet
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-5 text-[#94a3b8]">

                        <i class="fa-solid fa-chevron-down text-xs"></i>

                    </div>

                </div>

            </div>

            <!-- Description -->
            <div>

                <label class="mb-3 block text-sm font-medium text-[#475569]">
                    Deskripsi
                </label>

                <div class="relative">

                    <div class="pointer-events-none absolute left-5 top-5 text-[#94a3b8]">

                        <i class="fa-solid fa-align-left text-sm"></i>

                    </div>

                    <textarea name="description" rows="5" placeholder="Tambahkan catatan singkat mengenai akun ini..."
                        class="w-full resize-none rounded-[28px] border-0 bg-[#f8fafc] py-4 pl-12 pr-5 text-sm leading-7 text-[#0f172a] ring-1 ring-[#e2e8f0] transition placeholder:text-[#94a3b8] focus:bg-white focus:ring-2 focus:ring-[#bfdbfe]">{{ old('description', $account->description) }}</textarea>

                </div>

            </div>

            <!-- Info -->
            <div class="flex gap-4 rounded-[28px] bg-[#f8fbff] px-5 py-5 ring-1 ring-[#e0ecff]">

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#3b82f6]">

                    <i class="fa-solid fa-circle-info text-sm"></i>

                </div>

                <div class="text-sm leading-7 text-[#64748b]">

                    Saldo akun tidak diubah melalui halaman ini.
                    Untuk menambah atau mengurangi saldo, gunakan menu
                    <span class="font-semibold text-[#0f172a]">Transaksi</span>.

                </div>

            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">

                <a href="{{ route('accounts.index') }}"
                    class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#f8fafc] px-5 text-sm font-medium text-[#475569] ring-1 ring-[#e2e8f0] transition hover:bg-[#f1f5f9]">

                    <i class="fa-solid fa-xmark mr-2 text-xs"></i>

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

</x-main-layout>
