{{-- resources/views/auth/login.blade.php --}}

<x-guest-layout>

    <div class="mb-8">

        <div class="mb-4 inline-flex rounded-full bg-[#eef2ff] px-4 py-2 text-xs font-semibold text-[#4338ca]">

            Selamat Datang Kembali

        </div>

        <h2 class="text-[32px] font-semibold leading-tight tracking-[-0.03em] text-[#111827]">

            Masuk ke
            akun Anda

        </h2>

        <p class="mt-3 text-sm leading-6 text-gray-500">

            Lanjutkan mengelola aktivitas dan catatan keuangan Anda.

        </p>

    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">

        @csrf

        <!-- Email -->
        <div>

            <x-input-label for="email" value="Email" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                autocomplete="username" placeholder="nama@contoh.com"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

        </div>

        <!-- Password -->
        <div>

            <div class="mb-2 flex items-center justify-between">

                <x-input-label for="password" value="Kata Sandi" class="text-sm font-medium text-gray-700" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-xs font-medium text-gray-500 transition hover:text-black">

                        Lupa kata sandi?

                    </a>
                @endif

            </div>

            <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="••••••••"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>

        <!-- Remember -->
        <label class="flex items-center gap-3">

            <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#111827] focus:ring-[#111827]">

            <span class="text-sm text-gray-500">

                Tetap masuk

            </span>

        </label>

        <!-- Button -->
        <button type="submit"
            class="flex h-14 w-full items-center justify-center rounded-2xl bg-[#111827] text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-black">

            Masuk

        </button>

        <!-- Bottom -->
        <p class="text-center text-sm text-gray-500">

            Belum punya akun?

            <a href="{{ route('register') }}" class="font-semibold text-[#111827] hover:underline">

                Buat akun

            </a>

        </p>

    </form>

</x-guest-layout>
