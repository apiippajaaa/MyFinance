{{-- resources/views/auth/register.blade.php --}}

<x-guest-layout>

    <div class="mb-0">

        <div class="mb-4 inline-flex rounded-full bg-[#eef2ff] px-4 py-2 text-xs font-semibold text-[#4338ca]">

            Create Account

        </div>

        <h2 class="text-[32px] font-semibold leading-tight tracking-[-0.03em] text-[#111827]">

            Start your
            new journey

        </h2>

        <p class="mt-3 text-sm leading-6 text-gray-500">

            Create your account and start managing your finance experience.

        </p>

    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">

        @csrf

        <!-- Name -->
        <div>

            <x-input-label for="name" value="Full Name" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="name" type="text" name="name" :value="old('name')" required autocomplete="name"
                placeholder="Your Name"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />

        </div>

        <!-- Email -->
        <div>

            <x-input-label for="email" value="Email" class="mb-2 text-sm font-medium text-gray-700" />

            <x-text-input id="email" type="email" name="email" :value="old('email')" required
                autocomplete="username" placeholder="you@example.com"
                class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

        </div>

        <!-- Password -->
        <!-- Password Group -->
        <div class="grid gap-5 md:grid-cols-2">

            <!-- Password -->
            <div>

                <x-input-label for="password" value="Password" class="mb-2 text-sm font-medium text-gray-700" />

                <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="••••••••"
                    class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />

            </div>

            <!-- Confirm Password -->
            <div>

                <x-input-label for="password_confirmation" value="Confirm Password"
                    class="mb-2 text-sm font-medium text-gray-700" />

                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                    autocomplete="new-password" placeholder="••••••••"
                    class="h-14 w-full rounded-2xl border-0 bg-[#f5f7fb] px-5 text-sm ring-1 ring-transparent transition duration-200 focus:bg-white focus:ring-[#c7d2fe]" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

            </div>

        </div>

        <!-- Button -->
        <button type="submit"
            class="flex h-14 w-full items-center justify-center rounded-2xl bg-[#111827] text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-black">

            Create Account

        </button>

        <!-- Bottom -->
        <p class="text-center text-sm text-gray-500">

            Already have an account?

            <a href="{{ route('login') }}" class="font-semibold text-[#111827] hover:underline">

                Sign in

            </a>

        </p>

    </form>

</x-guest-layout>
