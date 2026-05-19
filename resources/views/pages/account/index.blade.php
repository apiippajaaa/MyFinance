<x-main-layout title="Akun Keuangan">

    <div class="mx-auto max-w-6xl space-y-6">

        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <h1 class="mt-1 text-[30px] font-semibold tracking-[-0.03em] text-[#0f172a]">
                    Akun Keuangan
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-7 text-[#64748b]">
                    Kelola seluruh akun keuangan dengan tampilan yang lebih ringan,
                    bersih, dan mudah dipantau.
                </p>

            </div>

            <a href="{{ route('accounts.create') }}"
                class="inline-flex h-12 items-center justify-center rounded-2xl bg-[#2563eb] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8]">

                <i class="fa-solid fa-plus mr-2 text-xs"></i>

                Tambah Akun

            </a>

        </div>

        <!-- Alert -->
        @if (session('success'))
            <div
                class="flex items-start gap-3 rounded-3xl border border-[#dcfce7] bg-[#f0fdf4] px-5 py-4 text-sm text-[#166534]">

                <i class="fa-solid fa-circle-check mt-0.5"></i>

                <span>{{ session('success') }}</span>

            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-start gap-3 rounded-3xl border border-[#fee2e2] bg-[#fff1f2] px-5 py-4 text-sm text-[#be123c]">

                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>

                <span>{{ session('error') }}</span>

            </div>
        @endif

        <!-- Desktop -->
        <div
            class="hidden overflow-hidden rounded-[32px] border border-[#e9eefb] bg-white/80 shadow-[0_10px_40px_rgba(15,23,42,0.04)] backdrop-blur-xl md:block">

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead>

                        <tr class="border-b border-[#eef2ff] bg-[#f8fafc] text-[#64748b]">

                            <th class="px-6 py-4 text-left font-medium">
                                Nama Akun
                            </th>

                            <th class="px-6 py-4 text-left font-medium">
                                Jenis
                            </th>

                            <th class="px-6 py-4 text-left font-medium">
                                Saldo
                            </th>

                            <th class="px-6 py-4 text-right font-medium">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($account as $acc)
                            <tr class="border-b border-[#f1f5f9] transition last:border-0 hover:bg-[#fafcff]">

                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-3">

                                        <div
                                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#3b82f6]">

                                            <i class="fa-solid fa-wallet text-sm"></i>

                                        </div>

                                        <div>

                                            <h3 class="font-medium text-[#0f172a]">
                                                {{ $acc->name }}
                                            </h3>

                                            <p class="mt-1 text-xs capitalize text-[#94a3b8]">
                                                {{ $acc->type }}
                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="px-6 py-5">

                                    <span
                                        class="inline-flex rounded-full bg-[#f8fafc] px-3 py-1 text-xs font-medium capitalize text-[#475569] ring-1 ring-[#e2e8f0]">

                                        {{ $acc->type }}

                                    </span>

                                </td>

                                <td class="px-6 py-5 font-semibold text-[#0f172a]">

                                    Rp {{ number_format($acc->balance, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-5">

                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('accounts.edit', $acc) }}"
                                            class="inline-flex h-10 items-center justify-center rounded-2xl bg-[#eff6ff] px-4 text-sm font-medium text-[#2563eb] transition hover:bg-[#dbeafe]">

                                            Edit

                                        </a>

                                        <button type="button"
                                            onclick="confirmDelete('{{ route('accounts.destroy', $acc) }}', '{{ $acc->name }}', {{ $acc->balance }})"
                                            class="inline-flex h-10 items-center justify-center rounded-2xl bg-[#fff1f2] px-4 text-sm font-medium text-[#e11d48] transition hover:bg-[#ffe4e6]">

                                            Hapus

                                        </button>

                                    </div>

                                </td>

                            </tr>
                        @empty
                            <tr>

                                <td colspan="4" class="px-6 py-14 text-center">

                                    <div class="flex flex-col items-center">

                                        <div
                                            class="flex h-16 w-16 items-center justify-center rounded-full bg-[#f8fafc] text-[#94a3b8]">

                                            <i class="fa-solid fa-wallet text-xl"></i>

                                        </div>

                                        <h3 class="mt-4 text-base font-semibold text-[#0f172a]">
                                            Belum ada akun
                                        </h3>

                                        <p class="mt-1 text-sm text-[#94a3b8]">
                                            Tambahkan akun keuangan pertama Anda.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Mobile -->
        <div class="space-y-4 md:hidden">

            @forelse ($account as $acc)
                <div
                    class="rounded-[28px] border border-[#e9eefb] bg-white/80 p-5 shadow-[0_10px_30px_rgba(15,23,42,0.04)] backdrop-blur-xl">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex items-start gap-3">

                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eff6ff] text-[#3b82f6]">

                                <i class="fa-solid fa-wallet text-sm"></i>

                            </div>

                            <div>

                                <h3 class="font-semibold text-[#0f172a]">
                                    {{ $acc->name }}
                                </h3>

                                <p class="mt-1 text-sm capitalize text-[#94a3b8]">
                                    {{ $acc->type }}
                                </p>

                            </div>

                        </div>

                        <span
                            class="rounded-full bg-[#f8fafc] px-3 py-1 text-xs font-medium capitalize text-[#475569] ring-1 ring-[#e2e8f0]">

                            {{ $acc->type }}

                        </span>

                    </div>

                    <div class="mt-5">

                        <p class="text-xs uppercase tracking-wide text-[#94a3b8]">
                            Saldo
                        </p>

                        <h2 class="mt-1 text-2xl font-semibold tracking-[-0.03em] text-[#0f172a]">

                            Rp {{ number_format($acc->balance, 0, ',', '.') }}

                        </h2>

                    </div>

                    <div class="mt-5 flex gap-3">

                        <a href="{{ route('accounts.edit', $acc) }}"
                            class="inline-flex h-11 flex-1 items-center justify-center rounded-2xl bg-[#eff6ff] text-sm font-medium text-[#2563eb] transition hover:bg-[#dbeafe]">

                            Edit

                        </a>

                        <button type="button"
                            onclick="confirmDelete('{{ route('accounts.destroy', $acc) }}', '{{ $acc->name }}', {{ $acc->balance }})"
                            class="inline-flex h-11 flex-1 items-center justify-center rounded-2xl bg-[#fff1f2] text-sm font-medium text-[#e11d48] transition hover:bg-[#ffe4e6]">

                            Hapus

                        </button>

                    </div>

                </div>
            @empty
                <div
                    class="rounded-[28px] border border-[#e9eefb] bg-white/80 px-6 py-14 text-center shadow-[0_10px_30px_rgba(15,23,42,0.04)]">

                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#f8fafc] text-[#94a3b8]">

                        <i class="fa-solid fa-wallet text-xl"></i>

                    </div>

                    <h3 class="mt-4 text-base font-semibold text-[#0f172a]">
                        Belum ada akun
                    </h3>

                    <p class="mt-1 text-sm text-[#94a3b8]">
                        Tambahkan akun keuangan pertama Anda.
                    </p>

                </div>
            @endforelse

        </div>

    </div>

    <!-- Delete Modal -->
    <div id="deleteModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0f172a]/40 px-4 backdrop-blur-sm">

        <div
            class="w-full max-w-md rounded-[32px] border border-[#eef2ff] bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.12)]">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#fff1f2] text-[#e11d48]">

                <i class="fa-solid fa-trash"></i>

            </div>

            <div class="mt-5 text-center">

                <h2 class="text-xl font-semibold text-[#0f172a]">
                    Hapus Akun
                </h2>

                <p class="mt-2 text-sm leading-7 text-[#64748b]">
                    Anda yakin ingin menghapus akun
                    <strong id="accountName"></strong>?
                    Pastikan saldo akun sudah Rp 0 sebelum dihapus.
                </p>

            </div>

            <form id="deleteForm" method="POST" class="mt-6 flex gap-3">

                @csrf
                @method('DELETE')

                <button type="button" onclick="closeModal('deleteModal')"
                    class="inline-flex h-12 flex-1 items-center justify-center rounded-2xl bg-[#f8fafc] text-sm font-medium text-[#475569] ring-1 ring-[#e2e8f0] transition hover:bg-[#f1f5f9]">

                    Batal

                </button>

                <button type="submit"
                    class="inline-flex h-12 flex-1 items-center justify-center rounded-2xl bg-[#ef4444] text-sm font-semibold text-white transition hover:bg-[#dc2626]">

                    Ya, Hapus

                </button>

            </form>

        </div>

    </div>

    <!-- Warning Modal -->
    <div id="warningModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0f172a]/40 px-4 backdrop-blur-sm">

        <div
            class="w-full max-w-md rounded-[32px] border border-[#eef2ff] bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.12)]">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#fff7ed] text-[#f97316]">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <div class="mt-5 text-center">

                <h2 class="text-xl font-semibold text-[#0f172a]">
                    Tidak Dapat Menghapus
                </h2>

                <p class="mt-2 text-sm leading-7 text-[#64748b]">

                    Akun <strong id="warnAccountName"></strong>
                    masih memiliki saldo sebesar

                    <strong id="warnBalance" class="text-[#0f172a]"></strong>.

                    Silakan kosongkan saldo terlebih dahulu melalui transaksi.

                </p>

            </div>

            <button onclick="closeModal('warningModal')"
                class="mt-6 inline-flex h-12 w-full items-center justify-center rounded-2xl bg-[#0f172a] text-sm font-semibold text-white transition hover:bg-[#1e293b]">

                Mengerti

            </button>

        </div>

    </div>

    <script>
        function confirmDelete(action, name, balance) {

            if (balance > 0) {

                document.getElementById('warnAccountName').textContent = name;

                document.getElementById('warnBalance').textContent =
                    'Rp ' + balance.toLocaleString('id-ID');

                document.getElementById('warningModal').classList.remove('hidden');

                document.getElementById('warningModal').classList.add('flex');

                return;
            }

            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const accName = document.getElementById('accountName');

            accName.textContent = name;
            form.action = action;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {

            const modal = document.getElementById(id);

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</x-main-layout>
