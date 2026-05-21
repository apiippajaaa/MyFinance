{{-- resources/views/auth/forgot-password.blade.php --}}

<x-guest-layout>

    <div class="mb-8">

        <div class="mb-4 inline-flex rounded-full bg-[#fef3c7] px-4 py-2 text-xs font-semibold text-[#92400e]">

            Pemulihan Kata Sandi

        </div>

        <h2 class="text-[32px] font-semibold leading-tight tracking-[-0.03em] text-[#111827]">

            Reset kata
            sandi Anda

        </h2>

        <p class="mt-3 text-sm leading-6 text-gray-500">

            Kami akan mengirimkan tautan reset kata sandi ke email Anda.

        </p>

    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">

        @csrf

        <div>

            <x-input-label for="email" value="Email" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                placeholder="nama@contoh.com"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

        </div>

        <button type="submit"
            class="flex h-14 w-full items-center justify-center rounded-2xl bg-[#111827] text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-black">

            Kirim Tautan Reset

        </button>

    </form>

</x-guest-layout>
