<x-guest-layout>

    <div class="mb-8">

        <div class="mb-4 inline-flex rounded-full bg-[#eef2ff] px-4 py-2 text-xs font-semibold text-[#4338ca]">

            Reset Kata Sandi

        </div>

        <h2 class="text-[32px] font-semibold leading-tight tracking-[-0.03em] text-[#111827]">

            Buat kata sandi baru

        </h2>

        <p class="mt-3 text-sm leading-6 text-gray-500">

            Gunakan kata sandi baru untuk kembali mengakses akun Anda.

        </p>

    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">

        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>

            <x-input-label for="email" value="Email" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus
                autocomplete="username" placeholder="nama@contoh.com"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

        </div>

        <!-- Password -->
        <div>

            <x-input-label for="password" value="Kata Sandi Baru" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="••••••••"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>

        <!-- Confirm Password -->
        <div>

            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi"
                class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" placeholder="••••••••"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

        </div>

        <button type="submit"
            class="flex h-14 w-full items-center justify-center rounded-2xl bg-[#111827] text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-black">

            Reset Kata Sandi

        </button>

    </form>

</x-guest-layout>
