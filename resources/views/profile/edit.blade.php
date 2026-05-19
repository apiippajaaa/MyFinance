<x-main-layout :title="'Profile'">
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">Profil Saya</h2>
    </x-slot>

    <div class="py-6 md:py-12 max-w-7xl mx-auto sm:px-4 lg:px-8 grid gap-6 sm:grid-cols-1 md:grid-cols-2">

        {{-- Ganti Foto Profil --}}
        <div
            class="flex flex-col bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-slate-200 md:col-span-2">

            <div
                class="flex flex-col bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-slate-200">
                <div class="flex items-center p-4 bg-amber-50">
                    <span
                        class="w-12 h-12 flex items-center justify-center bg-amber-100 text-amber-600 rounded-full mr-3">
                        <i class="fa-solid fa-camera text-lg"></i>
                    </span>
                    <h3 class="text-lg font-semibold text-gray-800">Foto Profil</h3>
                </div>

                <div class="flex flex-col items-center px-6 pb-6 pt-4 space-y-4">
                    <!-- Preview Foto Profil -->
                    <div class="relative">
                        <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-profile.png') }}"
                            alt="Foto Profil"
                            class="w-28 h-28 rounded-full border-4 border-white shadow-md object-cover">
                    </div>

                    <!-- Form Upload -->
                    <form action="{{ route('profile.update-photo') }}" method="POST" enctype="multipart/form-data"
                        class="w-full text-center space-y-3">
                        @csrf
                        @method('patch')

                        <input type="file" name="photo" id="photo"
                            class="block w-full text-sm text-slate-600 border border-slate-300 rounded-lg cursor-pointer 
 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 
 file:bg-green-600 file:text-white hover:file:bg-green-700 transition"
                            accept="image/*">

                        <x-input-error :messages="$errors->get('photo')" class="mt-1" />

                        <div class="flex justify-center">
                            <x-primary-button class="px-4 py-2 rounded-lg">
                                <i class="fa-solid fa-upload mr-2"></i> Ganti Foto
                            </x-primary-button>
                        </div>
                    </form>

                    <!-- Tombol Hapus Foto -->
                    @if ($user->profile_photo)
                        <form action="{{ route('profile.delete-photo') }}" method="POST"
                            onsubmit="return confirm('Hapus foto profil Anda?')" class="flex justify-center">
                            @csrf
                            @method('delete')
                            <x-danger-button class="px-3 py-1 rounded-lg text-sm flex items-center gap-1">
                                <i class="fa-solid fa-trash"></i> Hapus Foto
                            </x-danger-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        {{-- Informasi Profil --}}
        <div
            class="flex flex-col bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-slate-200">
            <div class="flex items-center p-4 bg-blue-50">
                <span class="w-12 h-12 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full mr-3">
                    <i class="fa-solid fa-user text-lg"></i>
                </span>
                <h3 class="text-lg font-semibold text-gray-800">Informasi Profil</h3>
            </div>
            <div class="px-6 pb-6">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" value="Nama" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            :value="old('name', $user->name)" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                            :value="old('email', $user->email)" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button class="px-4 py-2 rounded-lg">Simpan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Ganti Password --}}
        <div
            class="flex flex-col bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-slate-200">
            <div class="flex items-center p-4 bg-green-50">
                <span class="w-12 h-12 flex items-center justify-center bg-green-100 text-green-600 rounded-full mr-3">
                    <i class="fa-solid fa-key text-lg"></i>
                </span>
                <h3 class="text-lg font-semibold text-gray-800">Ganti Password</h3>
            </div>
            <div class="px-6 pb-6">
                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="current_password" value="Password Saat Ini" />
                        <x-text-input id="current_password" name="current_password" type="password"
                            class="mt-1 block w-full" autocomplete="current-password" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Password Baru" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button class="px-4 py-2 rounded-lg">Simpan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Hapus Akun --}}
        <div
            class="flex flex-col bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-slate-200 md:col-span-2">
            <div class="flex items-center p-4 bg-red-50">
                <span class="w-12 h-12 flex items-center justify-center bg-red-100 text-red-600 rounded-full mr-3">
                    <i class="fa-solid fa-trash text-lg"></i>
                </span>
                <h3 class="text-lg font-semibold text-gray-800">Hapus Akun</h3>
            </div>
            <div class="px-6 pb-6">
                <p class="text-gray-600 mt-4 mb-6 text-center md:text-left">
                    Setelah akun Anda dihapus, semua data dan sumber daya terkait akan hilang permanen. Pastikan Anda
                    telah menyimpan data penting secara mandiri.
                </p>

                <div class="flex justify-center md:justify-end">
                    <x-danger-button x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                        class="bg-red-600 hover:bg-red-700 flex items-center gap-2 px-4 py-2 rounded-lg">
                        <i class="fa-solid fa-trash"></i>
                        Hapus Akun
                    </x-danger-button>
                </div>

                <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                    <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-4">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-exclamation-triangle text-yellow-500"></i>
                            Apakah Anda yakin ingin menghapus akun?
                        </h2>

                        <p class="text-gray-600">
                            Semua data akan hilang permanen. Masukkan kata sandi untuk mengonfirmasi penghapusan.
                        </p>

                        <div>
                            <x-input-label for="password" value="Kata Sandi" class="sr-only" />
                            <x-text-input id="password" name="password" type="password"
                                class="mt-1 block w-full md:w-3/4 rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500"
                                placeholder="Kata Sandi" />
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-sm" />
                        </div>

                        <div class="flex flex-col md:flex-row justify-center md:justify-end gap-3 mt-4">
                            <x-secondary-button x-on:click="$dispatch('close')"
                                class="px-4 py-2 rounded-lg w-full md:w-auto">Batal</x-secondary-button>
                            <x-danger-button class="px-4 py-2 rounded-lg flex items-center gap-2 w-full md:w-auto">
                                <i class="fa-solid fa-trash"></i>
                                Hapus Akun
                            </x-danger-button>
                        </div>
                    </form>
                </x-modal>
            </div>
        </div>

    </div>
</x-main-layout>
