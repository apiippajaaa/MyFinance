@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-4 flex justify-center">
        <ul class="flex flex-wrap items-center justify-center gap-1 px-2">

            {{-- === DESKTOP MODE === --}}
            <div class="hidden sm:flex items-center gap-1">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-2 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                @endif

                @php
                    $current = $paginator->currentPage();
                    $last = $paginator->lastPage();
                @endphp

                {{-- First --}}
                @if ($current > 3)
                    <a href="{{ $paginator->url(1) }}"
                        class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm">1</a>
                    @if ($current > 4)
                        <span class="px-2 text-slate-400 text-sm">...</span>
                    @endif
                @endif

                {{-- Middle --}}
                @foreach (range(max(1, $current - 1), min($last, $current + 1)) as $i)
                    @if ($i == $current)
                        <span
                            class="px-3 py-2 rounded-lg bg-green-800 text-white font-semibold shadow-sm text-sm">{{ $i }}</span>
                    @else
                        <a href="{{ $paginator->url($i) }}"
                            class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm">{{ $i }}</a>
                    @endif
                @endforeach

                {{-- Last --}}
                @if ($current < $last - 2)
                    @if ($current < $last - 3)
                        <span class="px-2 text-slate-400 text-sm">...</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}"
                        class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm">{{ $last }}</a>
                @endif

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                @else
                    <span class="px-3 py-2 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </span>
                @endif
            </div>

            {{-- === MOBILE MODE (interaktif) === --}}
            <div class="flex sm:hidden items-center gap-2">
                {{-- Prev --}}
                @if ($paginator->onFirstPage())
                    <span class="px-2 py-1.5 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed text-xs">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="px-2 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Input Page --}}
                <div class="flex items-center text-sm text-slate-700">
                    <input id="pageInput" type="number" value="{{ $paginator->currentPage() }}" min="1"
                        max="{{ $paginator->lastPage() }}"
                        class="w-12 text-center border border-slate-200 rounded-lg focus:ring-1 focus:ring-slate-400 focus:border-slate-400 transition text-sm appearance-none" />
                    <span class="px-1 text-slate-500">/ {{ $paginator->lastPage() }}</span>
                </div>

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="px-2 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @else
                    <span class="px-2 py-1.5 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed text-xs">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                @endif
            </div>

        </ul>
    </nav>

    {{-- Script lompat halaman --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const input = document.getElementById("pageInput");
            const lastPage = parseInt(input.max);

            input.addEventListener("keypress", function(e) {
                if (e.key === "Enter") {
                    const val = parseInt(this.value);
                    if (val >= 1 && val <= lastPage) {
                        const baseUrl = "{{ $paginator->url(1) }}";
                        const url = baseUrl.replace("page=1", "page=" + val);
                        window.location.href = url;
                    } else {
                        alert("Halaman tidak valid! (1 - " + lastPage + ")");
                    }
                }
            });
        });
    </script>
@endif
