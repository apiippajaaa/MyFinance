{{-- MODAL --}}

<div x-data="{ show: false, title: '', message: '', confirmAction: null }" x-show="show" x-cloak x-transition
    @open-modal.window="
        show = true;
        title = $event.detail.title;
        message = $event.detail.message;
        confirmAction = $event.detail.confirmAction;
    "
    @keydown.escape.window="show = false">

    <!-- Overlay -->
    <div @click="show = false" class="fixed inset-0 z-40 bg-black/20 backdrop-blur-sm">
    </div>

    <!-- Modal -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-5">

        <div x-show="show" x-transition
            class="w-full max-w-md rounded-[32px] border border-white/60 bg-white/90 p-7 shadow-[0_30px_80px_rgba(15,23,42,0.12)] backdrop-blur-xl">

            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-500">

                <i class="fa-solid fa-arrow-right-from-bracket"></i>

            </div>

            <h2 class="text-xl font-semibold tracking-tight text-[#111827]" x-text="title">
            </h2>

            <p class="mt-3 text-sm leading-6 text-gray-500" x-text="message">
            </p>

            <div class="mt-8 flex items-center justify-end gap-3">

                <button @click="show = false"
                    class="rounded-2xl bg-[#f5f7fb] px-5 py-3 text-sm font-medium text-gray-600 transition hover:bg-[#eceff5]">

                    Cancel

                </button>

                <button @click="confirmAction(); show = false"
                    class="rounded-2xl bg-[#111827] px-5 py-3 text-sm font-semibold text-white transition hover:bg-black">

                    Continue

                </button>

            </div>

        </div>

    </div>

</div>
