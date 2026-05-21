{{-- resources/views/auth/verify-email.blade.php --}}

<x-guest-layout>

    <div class="mb-8">

        <div class="mb-4 inline-flex rounded-full bg-[#eef2ff] px-4 py-2 text-xs font-semibold text-[#4338ca]">

            Verifikasi Email

        </div>

        <h2 class="text-[32px] font-semibold leading-tight tracking-[-0.03em] text-[#111827]">

            Periksa email Anda

        </h2>

        <p class="mt-3 text-sm leading-6 text-gray-500">

            Kami telah mengirimkan tautan verifikasi ke alamat email Anda.

        </p>

    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-2xl bg-green-50 px-4 py-3 text-sm text-green-700">

            Tautan verifikasi baru berhasil dikirim.

        </div>
    @endif

    <div class="space-y-4">

        <form method="POST" action="{{ route('verification.send') }}">

            @csrf

            <button type="submit"
                class="flex h-14 w-full items-center justify-center rounded-2xl bg-[#111827] text-sm font-semibold text-white transition hover:-translate-y-0.5">

                Kirim Ulang Email Verifikasi

            </button>

        </form>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                class="w-full text-center text-sm font-medium text-gray-500 transition hover:text-black">

                Keluar

            </button>

        </form>

    </div>

</x-guest-layout>
